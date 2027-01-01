<?php

namespace App\Http\Controllers;

use App\Models\IncomingLetter;
use App\Models\Letter;
use App\Models\LetterAudit;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('workspace.page', 'dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            $defaultPage = match ($user->role) {
                'Kepala Sekolah' => 'validasi-tte',
                'Admin Sekolah' => 'pengaturan',
                default => 'dashboard',
            };

            return redirect()
                ->route('workspace.page', $defaultPage)
                ->with('toast_title', 'Berhasil Masuk')
                ->with('toast_body', "Selamat datang, {$user->name} ({$user->role}).");
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai dengan akun sekolah terdaftar.'])
            ->onlyInput('email');
    }

    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('workspace.page', 'dashboard');
        }

        return view('auth.register', [
            'selectedPlan' => $request->query('plan', 'Paket Sekolah Pro'),
            'selectedCycle' => $request->query('cycle', 'Bulanan'),
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'level' => ['required', 'in:SMA,SMK'],
            'npsn' => ['required', 'string', 'max:30'],
            'instansi' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:255'],
            'plan_name' => ['required', 'string', 'max:80'],
            'cycle' => ['required', 'in:Harian,Bulanan,Tahunan'],
            'kop_image' => ['nullable', 'image', 'max:2048'],
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'in:Staf Tata Usaha,Kepala Sekolah,Admin Sekolah'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $kopPath = $request->hasFile('kop_image')
            ? $request->file('kop_image')->store('kop', 'public')
            : null;

        $days = match ($validated['cycle']) {
            'Harian' => 1,
            'Tahunan' => 365,
            default => 30,
        };

        $user = DB::transaction(function () use ($validated, $kopPath, $days, $request) {
            $school = School::create([
                'name' => $validated['school_name'],
                'level' => $validated['level'],
                'npsn' => $validated['npsn'],
                'instansi' => $validated['instansi'],
                'alamat' => $validated['alamat'],
                'kop_image_path' => $kopPath,
                'plan_name' => $validated['plan_name'],
                'cycle' => $validated['cycle'],
                'expires_at' => now()->addDays($days),
                'tte_pin' => '123456',
                'base_signed_archive' => 0,
            ]);

            $positionMap = [
                'Staf Tata Usaha' => 'Staf Senior Tata Usaha',
                'Kepala Sekolah' => 'Kepala Sekolah (Otorisasi TTE)',
                'Admin Sekolah' => 'Administrator Sekolah',
            ];

            $newUser = User::create([
                'school_id' => $school->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'position' => $positionMap[$validated['role']] ?? $validated['role'],
                'password' => Hash::make($validated['password']),
            ]);

            $letter = Letter::create([
                'school_id' => $school->id,
                'user_id' => $newUser->id,
                'nomor' => '421.5/101/' . $school->shortCode() . '/XII/2026',
                'jenis' => 'Surat Tugas / PKL',
                'template_type' => 'Manual / Umum',
                'perihal' => 'Surat Pengantar Koordinasi Administrasi Awal',
                'tujuan' => 'Dinas Pendidikan / Mitra Sekolah',
                'status' => 'Menunggu TTE',
                'isi' => "Surat perdana ruang kerja {$school->name} setelah aktivasi SIP Surat. Silakan tinjau dan sahkan menggunakan PIN TTE standar (123456).",
            ]);

            LetterAudit::create([
                'letter_id' => $letter->id,
                'actor_name' => $newUser->name,
                'actor_role' => $newUser->role,
                'action' => 'Aktivasi Workspace & Surat Perdana',
                'note' => 'Workspace sekolah terdaftar dengan paket ' . $school->plan_name,
                'ip_address' => $request->ip(),
            ]);

            IncomingLetter::create([
                'school_id' => $school->id,
                'asal' => $school->instansi,
                'perihal' => 'Aktivasi Sistem Informasi Persuratan & TTE Sekolah',
                'tanggal_terima' => now()->format('d M Y, H:i') . ' WIB',
                'disposisi' => 'Diteruskan ke Kepala Sekolah & Staf TU',
                'disposition_status' => 'Selesai',
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('workspace.page', 'dashboard')
            ->with('toast_title', 'Sekolah Terdaftar')
            ->with('toast_body', "Workspace {$user->school->name} aktif. PIN TTE awal: 123456.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}