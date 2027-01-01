<?php

namespace App\Http\Controllers;

use App\Mail\PaymentStatusMail;
use App\Mail\PaymentVerificationMail;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuperAdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'Semua');
        $methodFilter = (string) $request->query('method', 'Semua');

        $query = Payment::with('school')->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('payer_name', 'like', "%{$search}%")
                    ->orWhere('payer_email', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%")
                    ->orWhereHas('school', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($statusFilter !== 'Semua') {
            $query->where('status', $statusFilter);
        }

        if ($methodFilter !== 'Semua') {
            $query->where('payment_method', $methodFilter);
        }

        $payments = $query->paginate(12)->withQueryString();

        $pendingCount = Payment::where('status', 'Menunggu Verifikasi')->count();
        $approvedCount = Payment::where('status', 'Disetujui')->count();
        $verifiedEmailCount = Payment::whereNotNull('email_verified_at')->count();
        $totalRevenue = (int) Payment::where('status', 'Disetujui')->sum('amount');

        $schools = School::with(['users' => fn ($q) => $q->orderByRaw("CASE WHEN role = 'Admin Sekolah' THEN 0 ELSE 1 END")])
            ->orderBy('name')
            ->get();
        $setting = PaymentSetting::current();
        $activeTab = 'payments';

        return view('superadmin.payments', compact(
            'activeTab',
            'payments',
            'search',
            'statusFilter',
            'methodFilter',
            'pendingCount',
            'approvedCount',
            'verifiedEmailCount',
            'totalRevenue',
            'schools',
            'setting'
        ));
    }

    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'payer_name' => ['required', 'string', 'max:120'],
            'payer_email' => ['required', 'email', 'max:150'],
            'plan_name' => ['required', 'in:Paket Rintisan,Paket Sekolah Pro,Paket Sekolah Unggulan'],
            'cycle' => ['required', 'in:Harian,Bulanan,Tahunan'],
            'amount' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['required', 'in:QRIS,Transfer Bank,E-Wallet,Lainnya'],
            'payment_reference' => ['nullable', 'string', 'max:150'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'action_mode' => ['required', 'in:pending,approve'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $setting = PaymentSetting::current();
        $school = School::findOrFail($validated['school_id']);
        $amount = (isset($validated['amount']) && $validated['amount'] !== null && $validated['amount'] > 0)
            ? (int) $validated['amount']
            : $setting->priceFor($validated['plan_name'], $validated['cycle']);

        $proofPath = $request->hasFile('proof')
            ? $request->file('proof')->store('payment-proofs', 'public')
            : null;

        $payment = Payment::create([
            'invoice_number' => $this->generateInvoiceNumber(),
            'school_id' => $school->id,
            'user_id' => Auth::id(),
            'payer_name' => $validated['payer_name'],
            'payer_email' => $validated['payer_email'],
            'plan_name' => $validated['plan_name'],
            'cycle' => $validated['cycle'],
            'amount' => $amount,
            'payment_method' => $validated['payment_method'],
            'payment_reference' => $validated['payment_reference'] ?? null,
            'proof_path' => $proofPath,
            'status' => 'Menunggu Verifikasi',
            'verification_token' => Str::random(64),
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        if ($validated['action_mode'] === 'approve') {
            $this->activateFromPayment($payment, $validated['admin_note'] ?? 'Dicatat & disetujui langsung oleh Super Admin.');
            $mailSent = $this->sendStatusMailSafe($payment);

            return back()
                ->with('toast_title', 'Pembayaran Dicatat & Aktif')
                ->with('toast_body', $mailSent
                    ? "{$payment->invoice_number} disetujui, paket {$school->name} aktif, dan email kuitansi dikirim."
                    : "{$payment->invoice_number} disetujui & paket aktif (email gagal dikirim — cek konfigurasi SMTP/.env).");
        }

        $mailSent = $this->sendVerificationMailSafe($payment);

        return back()
            ->with('toast_title', 'Tagihan Dibuat')
            ->with('toast_body', $mailSent
                ? "{$payment->invoice_number} disimpan dan email verifikasi dikirim ke {$payment->payer_email}."
                : "{$payment->invoice_number} disimpan (email gagal dikirim — cek konfigurasi SMTP/.env).");
    }

    public function approve(Request $request, Payment $payment)
    {
        if ($payment->status === 'Disetujui') {
            return back()
                ->with('toast_title', 'Sudah Disetujui')
                ->with('toast_body', "Pembayaran {$payment->invoice_number} sudah diverifikasi sebelumnya.");
        }

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->activateFromPayment($payment, $validated['admin_note'] ?? $payment->admin_note);
        $mailSent = $this->sendStatusMailSafe($payment->fresh('school'));

        return back()
            ->with('toast_title', 'Pembayaran Disetujui')
            ->with('toast_body', $mailSent
                ? "{$payment->invoice_number} disetujui, paket aktif, dan email konfirmasi terkirim ke {$payment->payer_email}."
                : "{$payment->invoice_number} disetujui & paket aktif (email gagal terkirim — cek konfigurasi SMTP/.env).");
    }

    public function reject(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $payment->update([
            'status' => 'Ditolak',
            'verified_by' => Auth::user()->name,
            'verified_at' => now(),
            'admin_note' => $validated['admin_note'] ?: 'Bukti pembayaran belum sesuai atau belum masuk.',
        ]);

        $mailSent = $this->sendStatusMailSafe($payment->fresh('school'));

        return back()
            ->with('toast_title', 'Pembayaran Ditolak')
            ->with('toast_body', $mailSent
                ? "{$payment->invoice_number} ditolak dan email pemberitahuan terkirim ke {$payment->payer_email}."
                : "{$payment->invoice_number} ditolak (email gagal terkirim — cek konfigurasi SMTP/.env).");
    }

    public function resendEmail(Payment $payment)
    {
        if (!$payment->verification_token) {
            $payment->update(['verification_token' => Str::random(64)]);
        }

        $mailSent = $payment->status === 'Menunggu Verifikasi'
            ? $this->sendVerificationMailSafe($payment)
            : $this->sendStatusMailSafe($payment);

        return back()
            ->with('toast_title', $mailSent ? 'Email Terkirim' : 'Email Gagal Terkirim')
            ->with('toast_body', $mailSent
                ? "Email untuk {$payment->invoice_number} berhasil dikirim ke {$payment->payer_email}."
                : 'Gagal mengirim email. Periksa pengaturan MAIL_* di file .env Anda (atau lihat storage/logs/laravel.log).');
    }

    public function destroy(Payment $payment)
    {
        $invoice = $payment->invoice_number;

        if ($payment->proof_path) {
            Storage::disk('public')->delete($payment->proof_path);
        }

        $payment->delete();

        return back()
            ->with('toast_title', 'Transaksi Dihapus')
            ->with('toast_body', "Catatan pembayaran {$invoice} telah dihapus.");
    }

    public function export()
    {
        $filename = 'rekap-pembayaran-sip-surat-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No',
                'Invoice',
                'Sekolah',
                'Pengirim',
                'Email',
                'Email Terverifikasi',
                'Paket',
                'Siklus',
                'Nominal (Rp)',
                'Metode',
                'Referensi',
                'Status',
                'Diverifikasi Oleh',
                'Waktu Verifikasi',
                'Tanggal Pengajuan',
            ], ';');

            foreach (Payment::with('school')->latest()->get() as $idx => $row) {
                fputcsv($out, [
                    $idx + 1,
                    $row->invoice_number,
                    $row->school?->name ?? '-',
                    $row->payer_name,
                    $row->payer_email,
                    $row->isEmailVerified() ? 'Ya' : 'Belum',
                    $row->plan_name,
                    $row->cycle,
                    $row->amount,
                    $row->payment_method,
                    $row->payment_reference ?? '-',
                    $row->status,
                    $row->verified_by ?? '-',
                    $row->verified_at?->format('d/m/Y H:i') ?? '-',
                    $row->created_at?->format('d/m/Y H:i') ?? '-',
                ], ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function editSettings()
    {
        $setting = PaymentSetting::current();
        $prices = $setting->resolvedPrices();
        $activeTab = 'payment-settings';

        return view('superadmin.payment-settings', compact('activeTab', 'setting', 'prices'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'qris_image' => ['nullable', 'image', 'max:2048'],
            'remove_qris_image' => ['nullable', 'boolean'],
            'qris_merchant_name' => ['nullable', 'string', 'max:150'],
            'qris_nmid' => ['nullable', 'string', 'max:80'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:60'],
            'bank_account_name' => ['nullable', 'string', 'max:150'],
            'ewallet_name' => ['nullable', 'string', 'max:100'],
            'ewallet_number' => ['nullable', 'string', 'max:60'],
            'ewallet_account_name' => ['nullable', 'string', 'max:150'],
            'other_method_info' => ['nullable', 'string', 'max:500'],
            'verification_email' => ['required', 'email', 'max:150'],
            'payment_instructions' => ['nullable', 'string', 'max:1000'],
            'prices' => ['required', 'array'],
            'prices.*.Harian' => ['required', 'integer', 'min:0'],
            'prices.*.Bulanan' => ['required', 'integer', 'min:0'],
            'prices.*.Tahunan' => ['required', 'integer', 'min:0'],
        ]);

        $setting = PaymentSetting::current();

        if ($request->boolean('remove_qris_image') && $setting->qris_image_path) {
            Storage::disk('public')->delete($setting->qris_image_path);
            $setting->qris_image_path = null;
        }

        if ($request->hasFile('qris_image')) {
            if ($setting->qris_image_path) {
                Storage::disk('public')->delete($setting->qris_image_path);
            }
            $setting->qris_image_path = $request->file('qris_image')->store('qris', 'public');
        }

        $slugMap = [
            'rintisan' => 'Paket Rintisan',
            'pro' => 'Paket Sekolah Pro',
            'unggulan' => 'Paket Sekolah Unggulan',
        ];

        $planPrices = [];
        foreach ($slugMap as $slug => $planName) {
            $planPrices[$planName] = [
                'Harian' => (int) ($validated['prices'][$slug]['Harian'] ?? 0),
                'Bulanan' => (int) ($validated['prices'][$slug]['Bulanan'] ?? 0),
                'Tahunan' => (int) ($validated['prices'][$slug]['Tahunan'] ?? 0),
            ];
        }

        $setting->fill([
            'qris_merchant_name' => $validated['qris_merchant_name'] ?? null,
            'qris_nmid' => $validated['qris_nmid'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_account_number' => $validated['bank_account_number'] ?? null,
            'bank_account_name' => $validated['bank_account_name'] ?? null,
            'ewallet_name' => $validated['ewallet_name'] ?? null,
            'ewallet_number' => $validated['ewallet_number'] ?? null,
            'ewallet_account_name' => $validated['ewallet_account_name'] ?? null,
            'other_method_info' => $validated['other_method_info'] ?? null,
            'verification_email' => $validated['verification_email'],
            'payment_instructions' => $validated['payment_instructions'] ?? null,
            'plan_prices' => $planPrices,
        ])->save();

        return back()
            ->with('toast_title', 'Pengaturan Pembayaran Disimpan')
            ->with('toast_body', 'Data QRIS, rekening, email verifikasi, dan harga paket berhasil diperbarui.');
    }

    private function activateFromPayment(Payment $payment, ?string $note = null): void
    {
        DB::transaction(function () use ($payment, $note) {
            $school = $payment->school;

            $days = match ($payment->cycle) {
                'Harian' => 1,
                'Tahunan' => 365,
                default => 30,
            };

            $baseDate = ($school->expires_at && $school->expires_at->isFuture() && $school->plan_name === $payment->plan_name)
                ? $school->expires_at->copy()
                : now();

            $school->fill([
                'plan_name' => $payment->plan_name,
                'cycle' => $payment->cycle,
                'expires_at' => $baseDate->addDays($days),
                'is_active' => true,
            ])->save();

            $payment->update([
                'status' => 'Disetujui',
                'verified_by' => Auth::user()->name,
                'verified_at' => now(),
                'admin_note' => $note,
            ]);
        });
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $number = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Payment::where('invoice_number', $number)->exists());

        return $number;
    }

    private function sendVerificationMailSafe(Payment $payment): bool
    {
        try {
            Mail::to($payment->payer_email)->send(new PaymentVerificationMail($payment));
            return true;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email verifikasi pembayaran: ' . $e->getMessage());
            return false;
        }
    }

    private function sendStatusMailSafe(Payment $payment): bool
    {
        try {
            Mail::to($payment->payer_email)->send(new PaymentStatusMail($payment));
            return true;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email status pembayaran: ' . $e->getMessage());
            return false;
        }
    }
}