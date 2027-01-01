<?php

namespace App\Http\Controllers;

use App\Models\IncomingLetter;
use App\Models\Letter;
use App\Models\LetterAudit;
use App\Models\LetterStudent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class WorkspaceController extends Controller
{
    private function activeSchool()
    {
        $user = Auth::user();
        abort_if($user->role === 'Super Admin', 403, 'Akun Super Admin tidak mengakses aksi ruang kerja sekolah.');

        $school = $user->school;
        abort_if(!$school, 403, 'Akun tidak terhubung ke sekolah mana pun.');
        abort_if(isset($school->is_active) && !$school->is_active, 403, 'Akses sekolah Anda sedang dinonaktifkan oleh Super Admin.');

        return $school;
    }

    public function index(Request $request, string $page = 'dashboard')
    {
        $user = Auth::user();

        if ($user->role === 'Super Admin') {
            return redirect()->route('superadmin.dashboard');
        }

        $school = $user->school;

        if (!$school) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun tidak terhubung ke sekolah mana pun.',
            ]);
        }

        if (isset($school->is_active) && !$school->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akses sekolah Anda sedang dinonaktifkan oleh Super Admin. Silakan hubungi pengelola platform.',
            ]);
        }

        $activeTab = $page;
        $statusFilter = $request->query('status', 'Semua');

        $allLetters = $school->letters()->with(['students', 'audits'])->get();
        $incomingLetters = $school->incomingLetters()->get();
        $teamMembers = $school->users()->get();

        $filteredLetters = $statusFilter === 'Semua'
            ? $allLetters
            : $allLetters->where('status', $statusFilter)->values();

        $draftCount = $allLetters->where('status', 'Draf')->count();
        $waitingTteCount = $allLetters->where('status', 'Menunggu TTE')->count();
        $signedCount = $allLetters->where('status', 'Disahkan')->count();
        $totalArchive = $school->base_signed_archive + $signedCount;

        $selectedDocId = $request->query('doc');
        $selectedLetter = $allLetters->firstWhere('id', $selectedDocId)
            ?? $allLetters->firstWhere('status', 'Menunggu TTE')
            ?? $allLetters->first();

        $nextSeq = 101 + $allLetters->count();
        $defaultAutoNumber = "421.5/{$nextSeq}/{$school->shortCode()}/XII/2026";

        $quotaLimit = $school->quotaLimit();
        $usedQuota = $school->usedQuotaInPeriod();

        return view('workspace.index', compact(
            'user',
            'school',
            'activeTab',
            'statusFilter',
            'allLetters',
            'filteredLetters',
            'incomingLetters',
            'teamMembers',
            'draftCount',
            'waitingTteCount',
            'totalArchive',
            'selectedLetter',
            'nextSeq',
            'defaultAutoNumber',
            'quotaLimit',
            'usedQuota'
        ));
    }

    public function storeLetter(Request $request)
    {
        $user = Auth::user();
        $school = $this->activeSchool();

        // Cek masa aktif paket & kuota paket
        if ($school->isExpired()) {
            return back()->with('toast_title', 'Paket Kedaluwarsa')->with('toast_body', 'Masa aktif paket sekolah telah habis. Perbarui siklus paket di menu Pengaturan.');
        }

        $limit = $school->quotaLimit();
        if ($limit !== null && $school->usedQuotaInPeriod() >= $limit) {
            return back()->with('toast_title', 'Kuota Paket Tercapai')->with('toast_body', "Batas {$limit} surat ({$school->cycle}) pada {$school->plan_name} telah tercapai. Tingkatkan ke Paket Sekolah Pro.");
        }

        $validated = $request->validate([
            'jenis_raw' => ['required', 'string'],
            'template_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Draf,Menunggu TTE'],
            'perihal' => ['required', 'string', 'max:200'],
            'tujuan' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string'],
            'students' => ['nullable', 'array'],
            'students.*.nama' => ['nullable', 'string', 'max:120'],
            'students.*.nisn' => ['nullable', 'string', 'max:30'],
            'students.*.kelas' => ['nullable', 'string', 'max:80'],
        ]);

        [$jenisName, $kodeKlasifikasi] = array_pad(explode('|', $validated['jenis_raw']), 2, '421.5');
        $seq = 101 + $school->letters()->count();
        $nomor = "{$kodeKlasifikasi}/{$seq}/{$school->shortCode()}/XII/2026";

        $letter = Letter::create([
            'school_id' => $school->id,
            'user_id' => $user->id,
            'nomor' => $nomor,
            'jenis' => $jenisName,
            'template_type' => $validated['template_type'] ?: 'Manual / Umum',
            'perihal' => $validated['perihal'],
            'tujuan' => $validated['tujuan'],
            'status' => $validated['status'],
            'isi' => $validated['isi'],
        ]);

        // Simpan lampiran siswa kolektif jika diisi
        foreach ($request->input('students', []) as $row) {
            if (!empty(trim($row['nama'] ?? ''))) {
                LetterStudent::create([
                    'letter_id' => $letter->id,
                    'nama' => trim($row['nama']),
                    'nisn' => trim($row['nisn'] ?? ''),
                    'kelas' => trim($row['kelas'] ?? ''),
                ]);
            }
        }

        LetterAudit::create([
            'letter_id' => $letter->id,
            'actor_name' => $user->name,
            'actor_role' => $user->role,
            'action' => 'Surat Dibuat (' . $validated['status'] . ')',
            'note' => 'Template: ' . $letter->template_type,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('workspace.page', 'dashboard')
            ->with('toast_title', 'Surat Tersimpan')
            ->with('toast_body', "Nomor {$letter->nomor} berhasil dibuat di {$school->name}.");
    }

    public function editLetter(Letter $letter)
    {
        $user = Auth::user();
        $school = $this->activeSchool();
        abort_unless($letter->school_id === $school->id, 403);

        if (!in_array($user->role, ['Admin Sekolah', 'Staf Tata Usaha'], true)) {
            return redirect()
                ->route('workspace.page', 'status-surat')
                ->with('toast_title', 'Akses Terbatas')
                ->with('toast_body', 'Hanya Admin Sekolah atau Staf Tata Usaha yang dapat mengedit draf atau revisi surat.');
        }

        if ($letter->status !== 'Draf') {
            return redirect()
                ->route('workspace.page', 'status-surat')
                ->with('toast_title', 'Tidak Dapat Diedit')
                ->with('toast_body', "Surat {$letter->nomor} berstatus {$letter->status}. Hanya surat berstatus Draf / revisi yang dapat diedit.");
        }

        $letter->load(['students', 'audits']);
        $activeTab = 'status-surat';

        return view('workspace.edit', compact('user', 'school', 'letter', 'activeTab'));
    }

    public function updateLetter(Request $request, Letter $letter)
    {
        $user = Auth::user();
        $school = $this->activeSchool();
        abort_unless($letter->school_id === $school->id, 403);

        if (!in_array($user->role, ['Admin Sekolah', 'Staf Tata Usaha'], true)) {
            return redirect()
                ->route('workspace.page', 'status-surat')
                ->with('toast_title', 'Akses Terbatas')
                ->with('toast_body', 'Hanya Admin Sekolah atau Staf Tata Usaha yang dapat menyimpan perubahan surat.');
        }

        if ($letter->status !== 'Draf') {
            return redirect()
                ->route('workspace.page', 'status-surat')
                ->with('toast_title', 'Tidak Dapat Diedit')
                ->with('toast_body', "Surat {$letter->nomor} sudah berstatus {$letter->status} dan tidak dapat diubah kembali.");
        }

        $validated = $request->validate([
            'jenis_raw' => ['required', 'string'],
            'template_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Draf,Menunggu TTE'],
            'perihal' => ['required', 'string', 'max:200'],
            'tujuan' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string'],
            'students' => ['nullable', 'array'],
            'students.*.nama' => ['nullable', 'string', 'max:120'],
            'students.*.nisn' => ['nullable', 'string', 'max:30'],
            'students.*.kelas' => ['nullable', 'string', 'max:80'],
        ]);

        [$jenisName, $kodeKlasifikasi] = array_pad(explode('|', $validated['jenis_raw']), 2, '421.5');
        [, $restNomor] = array_pad(explode('/', $letter->nomor, 2), 2, '');
        $updatedNomor = $restNomor !== '' ? "{$kodeKlasifikasi}/{$restNomor}" : $letter->nomor;

        DB::transaction(function () use ($letter, $validated, $jenisName, $updatedNomor, $request, $user) {
            $letter->update([
                'nomor' => $updatedNomor,
                'jenis' => $jenisName,
                'template_type' => $validated['template_type'] ?: 'Manual / Umum',
                'perihal' => $validated['perihal'],
                'tujuan' => $validated['tujuan'],
                'status' => $validated['status'],
                'isi' => $validated['isi'],
            ]);

            // Perbarui lampiran siswa kolektif
            $letter->students()->delete();
            foreach ($request->input('students', []) as $row) {
                if (!empty(trim($row['nama'] ?? ''))) {
                    LetterStudent::create([
                        'letter_id' => $letter->id,
                        'nama' => trim($row['nama']),
                        'nisn' => trim($row['nisn'] ?? ''),
                        'kelas' => trim($row['kelas'] ?? ''),
                    ]);
                }
            }

            LetterAudit::create([
                'letter_id' => $letter->id,
                'actor_name' => $user->name,
                'actor_role' => $user->role,
                'action' => $validated['status'] === 'Menunggu TTE'
                    ? 'Revisi Disimpan & Diajukan Ulang ke TTE'
                    : 'Draf Surat Diperbarui',
                'note' => 'Template: ' . $letter->template_type,
                'ip_address' => $request->ip(),
            ]);
        });

        $toastTitle = $validated['status'] === 'Menunggu TTE'
            ? 'Revisi Diajukan ke TTE'
            : 'Perubahan Draf Disimpan';

        $toastBody = $validated['status'] === 'Menunggu TTE'
            ? "{$letter->nomor} berhasil diperbarui dan masuk kembali ke antrean TTE Kepala Sekolah."
            : "Perubahan pada draf {$letter->nomor} berhasil disimpan.";

        return redirect()
            ->route('workspace.page', 'status-surat')
            ->with('toast_title', $toastTitle)
            ->with('toast_body', $toastBody);
    }

    public function sendToTte(Request $request, Letter $letter)
    {
        $user = Auth::user();
        $school = $this->activeSchool();
        abort_unless($letter->school_id === $school->id, 403);

        if ($letter->status !== 'Draf') {
            return back()
                ->with('toast_title', 'Sudah Diproses')
                ->with('toast_body', "{$letter->nomor} berstatus {$letter->status} sehingga tidak dapat diajukan ulang.");
        }

        $letter->update(['status' => 'Menunggu TTE']);

        LetterAudit::create([
            'letter_id' => $letter->id,
            'actor_name' => $user->name,
            'actor_role' => $user->role,
            'action' => 'Diajukan ke Antrean TTE',
            'ip_address' => $request->ip(),
        ]);

        return back()
            ->with('toast_title', 'Diteruskan ke TTE')
            ->with('toast_body', "{$letter->nomor} masuk ke antrean pengesahan Kepala Sekolah.");
    }

    public function signTte(Request $request, Letter $letter)
    {
        $user = Auth::user();
        $school = $this->activeSchool();
        abort_unless($letter->school_id === $school->id, 403);

        // Penegakan Hak Akses: Hanya Kepala Sekolah yang berwenang mengesahkan TTE
        if ($user->role !== 'Kepala Sekolah') {
            return redirect()
                ->route('workspace.page', ['page' => 'validasi-tte', 'doc' => $letter->id])
                ->with('tte_error', "Akses Ditolak: Anda masuk sebagai {$user->role}. Pengesahan TTE hanya dapat dilakukan oleh akun Kepala Sekolah.");
        }

        $request->validate([
            'tte_pin' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        if (trim($request->tte_pin) !== $school->tte_pin) {
            return redirect()
                ->route('workspace.page', ['page' => 'validasi-tte', 'doc' => $letter->id])
                ->with('tte_error', 'PIN TTE Kepala Sekolah tidak sesuai. Silakan periksa kembali atau gunakan fitur Lupa PIN TTE.');
        }

        $hash = strtoupper(substr(hash('sha256', $school->id . '|' . $letter->nomor . '|' . now()), 0, 16));

        $letter->update([
            'status' => 'Disahkan',
            'catatan' => $request->catatan,
            'tte_hash' => $hash,
            'signed_by' => $user->name,
            'signed_at' => now(),
        ]);

        LetterAudit::create([
            'letter_id' => $letter->id,
            'actor_name' => $user->name,
            'actor_role' => $user->role,
            'action' => 'Disahkan dengan PIN TTE (Hash: ' . $hash . ')',
            'note' => $request->catatan,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('workspace.page', ['page' => 'validasi-tte', 'doc' => $letter->id])
            ->with('toast_title', 'Dokumen Disahkan TTE')
            ->with('toast_body', "{$letter->nomor} resmi disahkan dan memiliki QR Verifikasi publik.");
    }

    public function returnToTu(Request $request, Letter $letter)
    {
        $user = Auth::user();
        $school = $this->activeSchool();
        abort_unless($letter->school_id === $school->id, 403);

        $note = $request->input('catatan', 'Dikembalikan untuk revisi redaksi.');
        $letter->update([
            'status' => 'Draf',
            'catatan' => $note,
        ]);

        LetterAudit::create([
            'letter_id' => $letter->id,
            'actor_name' => $user->name,
            'actor_role' => $user->role,
            'action' => 'Dikembalikan ke Staf TU untuk Revisi',
            'note' => $note,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('workspace.page', ['page' => 'validasi-tte', 'doc' => $letter->id])
            ->with('toast_title', 'Dikembalikan ke Staf TU')
            ->with('toast_body', "{$letter->nomor} dikembalikan ke status Draf.");
    }

    public function resetTtePin(Request $request)
    {
        $user = Auth::user();
        $school = $this->activeSchool();

        if (!in_array($user->role, ['Kepala Sekolah', 'Admin Sekolah'], true)) {
            return back()->with('tte_error', 'Hanya Kepala Sekolah atau Admin Sekolah yang dapat mereset PIN TTE.');
        }

        $request->validate([
            'recovery_code' => ['required', 'string'],
            'new_pin' => ['required', 'regex:/^\d{6}$/'],
        ], [
            'new_pin.regex' => 'PIN TTE baru harus terdiri dari 6 digit angka.',
        ]);

        if (strtoupper(trim($request->recovery_code)) !== 'PULIH-TTE') {
            return back()->with('tte_error', 'Kode pemulihan salah. Gunakan kode verifikasi: PULIH-TTE');
        }

        $school->update(['tte_pin' => $request->new_pin]);

        return back()
            ->with('toast_title', 'PIN TTE Diperbarui')
            ->with('toast_body', "PIN TTE baru untuk {$school->name} berhasil disimpan.");
    }

    public function storeIncoming(Request $request)
    {
        $school = $this->activeSchool();

        $validated = $request->validate([
            'asal' => ['required', 'string', 'max:150'],
            'perihal' => ['required', 'string', 'max:200'],
            'disposisi' => ['required', 'string', 'max:200'],
            'disposition_status' => ['required', 'in:Belum Ditindaklanjuti,Diproses,Selesai'],
            'scan_pdf' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ]);

        $scanPath = $request->hasFile('scan_pdf')
            ? $request->file('scan_pdf')->store('surat-masuk', 'public')
            : null;

        IncomingLetter::create([
            'school_id' => $school->id,
            'asal' => $validated['asal'],
            'perihal' => $validated['perihal'],
            'tanggal_terima' => now()->format('d M Y, H:i') . ' WIB',
            'disposisi' => $validated['disposisi'],
            'disposition_status' => $validated['disposition_status'],
            'scan_pdf_path' => $scanPath,
        ]);

        return redirect()
            ->route('workspace.page', 'surat-masuk')
            ->with('toast_title', 'Surat Masuk Dicatat')
            ->with('toast_body', 'Agenda surat masuk beserta lampiran berhasil disimpan.');
    }

    public function updateIncomingStatus(Request $request, IncomingLetter $incomingLetter)
    {
        $school = $this->activeSchool();
        abort_unless($incomingLetter->school_id === $school->id, 403);

        $validated = $request->validate([
            'disposition_status' => ['required', 'in:Belum Ditindaklanjuti,Diproses,Selesai'],
        ]);

        $incomingLetter->update(['disposition_status' => $validated['disposition_status']]);

        return back()
            ->with('toast_title', 'Status Disposisi Diperbarui')
            ->with('toast_body', "Status tindak lanjut diubah menjadi {$validated['disposition_status']}.");
    }

    public function storeTeamUser(Request $request)
    {
        $actor = Auth::user();
        $school = $this->activeSchool();
        abort_unless($actor->role === 'Admin Sekolah', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'in:Staf Tata Usaha,Kepala Sekolah,Admin Sekolah'],
            'position' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'school_id' => $school->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'position' => $validated['position'] ?: $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('workspace.page', 'kelola-tim')
            ->with('toast_title', 'Akun Tim Ditambahkan')
            ->with('toast_body', "{$validated['name']} ({$validated['role']}) kini dapat login ke {$school->name}.");
    }

    public function deleteTeamUser(User $member)
    {
        $actor = Auth::user();
        $school = $this->activeSchool();
        abort_unless($actor->role === 'Admin Sekolah' && $member->school_id === $school->id, 403);

        if ($member->id === $actor->id) {
            return back()->with('toast_title', 'Tidak Diizinkan')->with('toast_body', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $member->delete();

        return back()
            ->with('toast_title', 'Akun Dihapus')
            ->with('toast_body', 'Akun pengguna internal sekolah telah dihapus.');
    }

    public function exportAgenda(string $type)
    {
        $school = $this->activeSchool();
        $filename = "buku-agenda-{$type}-" . strtolower($school->shortCode()) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($school, $type) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 agar Microsoft Excel membaca kolom & karakter Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            if ($type === 'masuk') {
                fputcsv($out, ['No', 'Asal Instansi', 'Perihal', 'Tanggal Terima', 'Disposisi', 'Status Tindak Lanjut'], ';');
                foreach ($school->incomingLetters()->get() as $idx => $row) {
                    fputcsv($out, [$idx + 1, $row->asal, $row->perihal, $row->tanggal_terima, $row->disposisi, $row->disposition_status], ';');
                }
            } else {
                fputcsv($out, ['No', 'Nomor Surat', 'Jenis', 'Perihal', 'Tujuan', 'Status', 'Kode TTE', 'Disahkan Oleh', 'Tanggal'], ';');
                foreach ($school->letters()->get() as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1,
                        $row->nomor,
                        $row->jenis,
                        $row->perihal,
                        $row->tujuan,
                        $row->status,
                        $row->tte_hash ?? '-',
                        $row->signed_by ?? '-',
                        $row->created_at->format('d/m/Y H:i'),
                    ], ';');
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->role === 'Admin Sekolah', 403);
        $school = $this->activeSchool();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'level' => ['required', 'in:SMA,SMK'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'instansi' => ['nullable', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'plan_name' => ['required', 'string', 'max:80'],
            'cycle' => ['required', 'in:Harian,Bulanan,Tahunan'],
            'kop_image' => ['nullable', 'image', 'max:2048'],
            'signature_image' => ['nullable', 'image', 'max:2048'],
            'stamp_image' => ['nullable', 'image', 'max:2048'],
            'remove_kop_image' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_kop_image') && $school->kop_image_path) {
            Storage::disk('public')->delete($school->kop_image_path);
            $school->kop_image_path = null;
        }

        if ($request->hasFile('kop_image')) {
            if ($school->kop_image_path) Storage::disk('public')->delete($school->kop_image_path);
            $school->kop_image_path = $request->file('kop_image')->store('kop', 'public');
        }

        if ($request->hasFile('signature_image')) {
            if ($school->signature_path) Storage::disk('public')->delete($school->signature_path);
            $school->signature_path = $request->file('signature_image')->store('tte', 'public');
        }

        if ($request->hasFile('stamp_image')) {
            if ($school->stamp_path) Storage::disk('public')->delete($school->stamp_path);
            $school->stamp_path = $request->file('stamp_image')->store('tte', 'public');
        }

        $days = match ($validated['cycle']) {
            'Harian' => 1,
            'Tahunan' => 365,
            default => 30,
        };

        $school->fill([
            'name' => $validated['name'],
            'level' => $validated['level'],
            'npsn' => $validated['npsn'],
            'instansi' => $validated['instansi'],
            'alamat' => $validated['alamat'],
            'plan_name' => $validated['plan_name'],
            'cycle' => $validated['cycle'],
            'expires_at' => now()->addDays($days),
        ])->save();

        return redirect()
            ->route('workspace.page', 'pengaturan')
            ->with('toast_title', 'Pengaturan Disimpan')
            ->with('toast_body', "Kop, spesimen TTD/stempel, dan paket {$school->name} diperbarui.");
    }

    public function printLetter(Letter $letter)
    {
        $school = $this->activeSchool();
        abort_unless($letter->school_id === $school->id, 403);
        $letter->load('students');

        return view('workspace.print', compact('school', 'letter'));
    }
}