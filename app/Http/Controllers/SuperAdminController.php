<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterAudit;
use App\Models\LetterStudent;
use App\Models\School;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuperAdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $levelFilter = (string) $request->query('level', 'Semua');
        $planFilter = (string) $request->query('plan', 'Semua');
        $statusFilter = (string) $request->query('status', 'Semua');

        $query = School::query()
            ->withCount(['letters', 'incomingLetters', 'users'])
            ->with([
                'users' => fn ($q) => $q
                    ->orderByRaw("CASE WHEN role = 'Admin Sekolah' THEN 0 ELSE 1 END")
                    ->orderBy('id'),
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('npsn', 'like', "%{$search}%")
                    ->orWhere('instansi', 'like', "%{$search}%")
                    ->orWhereHas('users', function ($uq) use ($search) {
                        $uq->where('email', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($levelFilter !== 'Semua') {
            $query->where('level', $levelFilter);
        }

        if ($planFilter !== 'Semua') {
            $query->where('plan_name', $planFilter);
        }

        if ($statusFilter === 'Aktif') {
            $query->where('is_active', true)
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()));
        } elseif ($statusFilter === 'Kedaluwarsa') {
            $query->where('is_active', true)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now());
        } elseif ($statusFilter === 'Nonaktif') {
            $query->where('is_active', false);
        }

        $schools = $query->latest()->paginate(10)->withQueryString();

        $totalSchools = School::count();
        $activeSchools = School::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->count();
        $expiredSchools = School::where('is_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->count();
        $suspendedSchools = School::where('is_active', false)->count();
        $newThisMonth = School::where('created_at', '>=', now()->startOfMonth())->count();
        $totalLetters = Letter::count();
        $totalUsers = User::where('role', '!=', 'Super Admin')->count();

        $activeTab = 'dashboard';

        return view('superadmin.dashboard', compact(
            'activeTab',
            'schools',
            'search',
            'levelFilter',
            'planFilter',
            'statusFilter',
            'totalSchools',
            'activeSchools',
            'expiredSchools',
            'suspendedSchools',
            'newThisMonth',
            'totalLetters',
            'totalUsers'
        ));
    }

    public function showSchool(School $school)
    {
        $school->loadCount(['letters', 'incomingLetters', 'users']);

        $members = $school->users()
            ->orderByRaw("CASE WHEN role = 'Admin Sekolah' THEN 0 WHEN role = 'Kepala Sekolah' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        $statusCounts = $school->letters()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $letterStats = [
            'draf' => (int) ($statusCounts['Draf'] ?? 0),
            'menunggu' => (int) ($statusCounts['Menunggu TTE'] ?? 0),
            'disahkan' => (int) ($statusCounts['Disahkan'] ?? 0),
            'masuk' => (int) $school->incoming_letters_count,
        ];

        $recentLetters = $school->letters()->latest()->take(10)->get();
        $quotaLimit = $school->quotaLimit();
        $usedQuota = $school->usedQuotaInPeriod();
        $activeTab = 'dashboard';

        return view('superadmin.school-show', compact(
            'activeTab',
            'school',
            'members',
            'letterStats',
            'recentLetters',
            'quotaLimit',
            'usedQuota'
        ));
    }

    public function toggleStatus(School $school)
    {
        $school->is_active = !($school->is_active ?? true);
        $school->save();

        $label = $school->is_active ? 'diaktifkan kembali' : 'dinonaktifkan (suspend)';

        return back()
            ->with('toast_title', $school->is_active ? 'Sekolah Diaktifkan' : 'Sekolah Dinonaktifkan')
            ->with('toast_body', "{$school->name} berhasil {$label}.");
    }

    public function updatePlan(Request $request, School $school)
    {
        $validated = $request->validate([
            'plan_name' => ['required', 'in:Paket Rintisan,Paket Sekolah Pro,Paket Sekolah Unggulan'],
            'cycle' => ['required', 'in:Harian,Bulanan,Tahunan'],
            'expires_at' => ['nullable', 'date'],
        ]);

        if (!empty($validated['expires_at'])) {
            $newExpiry = Carbon::parse($validated['expires_at'])->endOfDay();
        } else {
            $days = match ($validated['cycle']) {
                'Harian' => 1,
                'Tahunan' => 365,
                default => 30,
            };
            $baseDate = ($school->expires_at && $school->expires_at->isFuture())
                ? $school->expires_at->copy()
                : now();
            $newExpiry = $baseDate->addDays($days);
        }

        $school->fill([
            'plan_name' => $validated['plan_name'],
            'cycle' => $validated['cycle'],
            'expires_at' => $newExpiry,
        ])->save();

        return back()
            ->with('toast_title', 'Paket Sekolah Diperbarui')
            ->with('toast_body', "{$school->name} kini memakai {$school->plan_name} ({$school->cycle}) aktif s/d {$newExpiry->format('d M Y')}.");
    }

    public function deleteSchool(School $school)
    {
        $schoolName = $school->name;

        DB::transaction(function () use ($school) {
            $letterIds = $school->letters()->pluck('id');
            if ($letterIds->isNotEmpty()) {
                LetterStudent::whereIn('letter_id', $letterIds)->delete();
                LetterAudit::whereIn('letter_id', $letterIds)->delete();
                $school->letters()->delete();
            }

            foreach ($school->incomingLetters()->get() as $incoming) {
                if ($incoming->scan_pdf_path) {
                    Storage::disk('public')->delete($incoming->scan_pdf_path);
                }
            }
            $school->incomingLetters()->delete();

            foreach (['kop_image_path', 'signature_path', 'stamp_path'] as $col) {
                if ($school->$col) {
                    Storage::disk('public')->delete($school->$col);
                }
            }

            $school->users()->delete();
            $school->delete();
        });

        return redirect()
            ->route('superadmin.dashboard')
            ->with('toast_title', 'Sekolah Dihapus')
            ->with('toast_body', "Data {$schoolName} beserta seluruh akun dan suratnya telah dihapus.");
    }

    public function exportSchools()
    {
        $filename = 'rekap-sekolah-terdaftar-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No',
                'Nama Sekolah',
                'Jenjang',
                'NPSN',
                'Instansi',
                'Nama Admin',
                'Email Admin',
                'Paket',
                'Siklus',
                'Masa Aktif',
                'Status',
                'Jumlah Akun',
                'Surat Keluar',
                'Surat Masuk',
                'Tanggal Daftar',
            ], ';');

            $schools = School::withCount(['letters', 'incomingLetters', 'users'])
                ->with(['users' => fn ($q) => $q->orderByRaw("CASE WHEN role = 'Admin Sekolah' THEN 0 ELSE 1 END")->orderBy('id')])
                ->latest()
                ->get();

            foreach ($schools as $idx => $school) {
                $admin = $school->users->firstWhere('role', 'Admin Sekolah') ?? $school->users->first();
                $status = !($school->is_active ?? true)
                    ? 'Nonaktif'
                    : ($school->isExpired() ? 'Kedaluwarsa' : 'Aktif');

                fputcsv($out, [
                    $idx + 1,
                    $school->name,
                    $school->level,
                    $school->npsn ?? '-',
                    $school->instansi ?? '-',
                    $admin?->name ?? '-',
                    $admin?->email ?? '-',
                    $school->plan_name,
                    $school->cycle,
                    $school->expires_at?->format('d/m/Y') ?? '-',
                    $status,
                    $school->users_count,
                    $school->letters_count,
                    $school->incoming_letters_count,
                    $school->created_at?->format('d/m/Y H:i') ?? '-',
                ], ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function users(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = (string) $request->query('role', 'Semua');

        $query = User::with('school')
            ->where('role', '!=', 'Super Admin');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('school', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($roleFilter !== 'Semua') {
            $query->where('role', $roleFilter);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $activeTab = 'users';

        return view('superadmin.users', compact('activeTab', 'users', 'search', 'roleFilter'));
    }
}