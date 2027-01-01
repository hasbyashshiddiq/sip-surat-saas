<?php

namespace App\Http\Controllers;

use App\Mail\PaymentAdminNotificationMail;
use App\Mail\PaymentVerificationMail;
use App\Models\Payment;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function schoolPage()
    {
        $user = Auth::user();
        if ($user->role === 'Super Admin') {
            return redirect()->route('superadmin.payments.index');
        }

        $school = $user->school;
        abort_if(!$school, 403, 'Akun tidak terhubung ke sekolah mana pun.');
        abort_unless($user->role === 'Admin Sekolah', 403, 'Menu pembayaran khusus untuk Admin Sekolah.');

        $setting = PaymentSetting::current();
        $prices = $setting->resolvedPrices();
        $payments = Payment::where('school_id', $school->id)->latest()->get();
        $activeTab = 'pembayaran';

        return view('workspace.payment', compact('user', 'school', 'setting', 'prices', 'payments', 'activeTab'));
    }

    public function submit(Request $request)
    {
        $user = Auth::user();
        $school = $user->school;
        abort_unless($user->role === 'Admin Sekolah' && $school, 403);

        $validated = $request->validate([
            'plan_name' => ['required', 'in:Paket Rintisan,Paket Sekolah Pro,Paket Sekolah Unggulan'],
            'cycle' => ['required', 'in:Harian,Bulanan,Tahunan'],
            'payment_method' => ['required', 'in:QRIS,Transfer Bank,E-Wallet,Lainnya'],
            'payer_email' => ['required', 'email', 'max:150'],
            'payment_reference' => ['nullable', 'string', 'max:150'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $setting = PaymentSetting::current();
        $amount = $setting->priceFor($validated['plan_name'], $validated['cycle']);
        $proofPath = $request->file('proof')->store('payment-proofs', 'public');

        do {
            $invoice = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Payment::where('invoice_number', $invoice)->exists());

        $payment = Payment::create([
            'invoice_number' => $invoice,
            'school_id' => $school->id,
            'user_id' => $user->id,
            'payer_name' => $user->name,
            'payer_email' => $validated['payer_email'],
            'plan_name' => $validated['plan_name'],
            'cycle' => $validated['cycle'],
            'amount' => $amount,
            'payment_method' => $validated['payment_method'],
            'payment_reference' => $validated['payment_reference'] ?? null,
            'proof_path' => $proofPath,
            'status' => 'Menunggu Verifikasi',
            'verification_token' => Str::random(64),
        ]);

        $schoolMailSent = false;
        try {
            Mail::to($payment->payer_email)->send(new PaymentVerificationMail($payment));
            $schoolMailSent = true;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email verifikasi ke sekolah: ' . $e->getMessage());
        }

        if (!empty($setting->verification_email)) {
            try {
                Mail::to($setting->verification_email)->send(new PaymentAdminNotificationMail($payment));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim notifikasi pembayaran ke Super Admin: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('workspace.payments')
            ->with('toast_title', 'Pembayaran Terkirim')
            ->with('toast_body', $schoolMailSent
                ? "Invoice {$payment->invoice_number} tersimpan. Buka email {$payment->payer_email} dan klik tautan verifikasi."
                : "Invoice {$payment->invoice_number} tersimpan. Menunggu verifikasi Super Admin (email belum terkirim — cek setting MAIL_* .env).");
    }

    public function verifyEmail(string $token)
    {
        $payment = Payment::with('school')->where('verification_token', $token)->first();

        if (!$payment) {
            return view('payments.verify-result', [
                'state' => 'invalid',
                'payment' => null,
            ]);
        }

        if ($payment->isEmailVerified()) {
            return view('payments.verify-result', [
                'state' => 'already',
                'payment' => $payment,
            ]);
        }

        $payment->update([
            'email_verified_at' => now(),
        ]);

        return view('payments.verify-result', [
            'state' => 'success',
            'payment' => $payment->fresh('school'),
        ]);
    }
}