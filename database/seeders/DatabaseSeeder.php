<?php

namespace Database\Seeders;

use App\Models\IncomingLetter;
use App\Models\Letter;
use App\Models\LetterAudit;
use App\Models\LetterStudent;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $smkn = School::create([
            'name' => 'SMKN Situraja',
            'level' => 'SMK',
            'npsn' => '20208391',
            'instansi' => 'Dinas Pendidikan Provinsi Jawa Barat',
            'alamat' => 'Jl. Raya Situraja No. 112, Kabupaten Sumedang • Telp. (0261) 251144',
            'plan_name' => 'Paket Sekolah Pro',
            'cycle' => 'Bulanan',
            'expires_at' => now()->addDays(30),
            'tte_pin' => '123456',
            'base_signed_archive' => 142,
        ]);

        $tuSmkn = User::create([
            'school_id' => $smkn->id,
            'name' => 'Bapak Hendra Sutisna',
            'email' => 'tu@smknsituraja.sch.id',
            'role' => 'Staf Tata Usaha',
            'position' => 'Staf Senior Tata Usaha',
            'password' => Hash::make('password123'),
        ]);

        $kepsekSmkn = User::create([
            'school_id' => $smkn->id,
            'name' => 'Drs. H. Ahmad Hidayat, M.Pd.',
            'email' => 'kepsek@smknsituraja.sch.id',
            'role' => 'Kepala Sekolah',
            'position' => 'Kepala Sekolah (Otorisasi TTE)',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'school_id' => $smkn->id,
            'name' => 'Admin Sistem SMKN Situraja',
            'email' => 'admin@smknsituraja.sch.id',
            'role' => 'Admin Sekolah',
            'position' => 'Administrator Sekolah',
            'password' => Hash::make('password123'),
        ]);

        $l1 = Letter::create([
            'school_id' => $smkn->id,
            'user_id' => $tuSmkn->id,
            'nomor' => '421.5/101/SMKN-SITURAJA/XII/2026',
            'jenis' => 'Surat Tugas / PKL',
            'template_type' => 'Permohonan PKL / Prakerin',
            'perihal' => 'Permohonan Penempatan Praktik Kerja Lapangan (PKL)',
            'tujuan' => 'HRD PT Nusantara Karya',
            'status' => 'Menunggu TTE',
            'isi' => 'Dalam rangka pelaksanaan program Praktik Kerja Lapangan (PKL) peserta didik SMKN Situraja Tahun Ajaran 2026/2027, kami mengajukan permohonan penempatan praktik kerja bagi peserta didik sebagaimana tercantum pada lampiran surat ini.',
        ]);

        LetterStudent::insert([
            ['letter_id' => $l1->id, 'nama' => 'Rizky Pratama', 'nisn' => '0084910211', 'kelas' => 'XI TKJ 1', 'created_at' => now(), 'updated_at' => now()],
            ['letter_id' => $l1->id, 'nama' => 'Siti Nurhaliza', 'nisn' => '0084910212', 'kelas' => 'XI TKJ 1', 'created_at' => now(), 'updated_at' => now()],
            ['letter_id' => $l1->id, 'nama' => 'Dimas Saputra', 'nisn' => '0084910245', 'kelas' => 'XI RPL 2', 'created_at' => now(), 'updated_at' => now()],
        ]);

        LetterAudit::create([
            'letter_id' => $l1->id,
            'actor_name' => $tuSmkn->name,
            'actor_role' => $tuSmkn->role,
            'action' => 'Surat Dibuat & Diajukan ke TTE',
            'note' => 'Draf surat PKL beserta 3 siswa lampiran diajukan.',
            'ip_address' => '127.0.0.1',
        ]);

        $l2 = Letter::create([
            'school_id' => $smkn->id,
            'user_id' => $tuSmkn->id,
            'nomor' => '421.3/102/SMKN-SITURAJA/XII/2026',
            'jenis' => 'Undangan Dinas / Komite',
            'template_type' => 'Manual / Umum',
            'perihal' => 'Undangan Rapat Koordinasi Orang Tua & Komite Sekolah',
            'tujuan' => 'Orang Tua / Wali Murid Kelas XII',
            'status' => 'Disahkan',
            'isi' => 'Mengharap kehadiran Bapak/Ibu Orang Tua/Wali Murid pada rapat koordinasi persiapan Ujian Kompetensi Keahlian (UKK) dan kelulusan.',
            'catatan' => 'Disetujui dan disahkan.',
            'tte_hash' => '8F4A2C91E0B74D12',
            'signed_by' => $kepsekSmkn->name,
            'signed_at' => now()->subHours(3),
        ]);

        LetterAudit::create([
            'letter_id' => $l2->id,
            'actor_name' => $kepsekSmkn->name,
            'actor_role' => $kepsekSmkn->role,
            'action' => 'Disahkan dengan PIN TTE',
            'note' => 'Disetujui dan disahkan.',
            'ip_address' => '127.0.0.1',
        ]);

        IncomingLetter::create([
            'school_id' => $smkn->id,
            'asal' => 'Dinas Pendidikan Provinsi Jawa Barat',
            'perihal' => 'Edaran Tertib Administrasi Persuratan & Arsip Sekolah',
            'tanggal_terima' => 'Hari ini, 08:30 WIB',
            'disposisi' => 'Diteruskan ke Kepala Sekolah & Staf TU',
            'disposition_status' => 'Diproses',
        ]);

        // Sekolah kedua untuk bukti isolasi multi-tenant
        $sman = School::create([
            'name' => 'SMAN 1 Sumedang',
            'level' => 'SMA',
            'npsn' => '20208355',
            'instansi' => 'Dinas Pendidikan Provinsi Jawa Barat',
            'alamat' => 'Jl. Prabu Geusan Ulun No. 41, Sumedang • Telp. (0261) 201055',
            'plan_name' => 'Paket Sekolah Unggulan',
            'cycle' => 'Tahunan',
            'expires_at' => now()->addDays(365),
            'tte_pin' => '123456',
            'base_signed_archive' => 185,
        ]);

        User::create([
            'school_id' => $sman->id,
            'name' => 'Ibu Ratna Dewi, S.Pd., M.M.',
            'email' => 'kepsek@sman1sumedang.sch.id',
            'role' => 'Kepala Sekolah',
            'position' => 'Kepala Sekolah (Otorisasi TTE)',
            'password' => Hash::make('password123'),
        ]);
    }
}