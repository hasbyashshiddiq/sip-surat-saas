@extends('layouts.public')

@section('title', 'Alur Kerja — SIP Surat')

@section('public_content')
  <section class="py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
      <div class="text-center max-w-3xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-wider text-royal-600">Implementasi Cepat</span>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900 mt-2">
          3 Langkah Menggunakan SIP Surat di Sekolah
        </h1>
        <p class="text-slate-600 mt-3 text-sm sm:text-base">
          Mulai dari registrasi sekolah hingga pengesahan dokumen elektronik oleh Kepala Sekolah.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white rounded-2xl p-7 border border-slate-200 space-y-4">
          <div class="w-12 h-12 rounded-xl bg-navy-800 text-white font-display font-extrabold text-lg flex items-center justify-center">1</div>
          <h2 class="font-display font-bold text-lg text-slate-900">Daftar Sekolah &amp; Atur Kop</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Buka halaman pendaftaran, pilih paket Harian/Bulanan/Tahunan, lalu masukkan Nama SMA/SMK, NPSN, Instansi Induk, Alamat, serta unggah gambar kop surat resmi.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-7 border border-slate-200 space-y-4">
          <div class="w-12 h-12 rounded-xl bg-royal-600 text-white font-display font-extrabold text-lg flex items-center justify-center">2</div>
          <h2 class="font-display font-bold text-lg text-slate-900">Masuk Sesuai Peran</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Login sebagai <strong>Staf Tata Usaha</strong> untuk membuat draf &amp; nomor surat, <strong>Kepala Sekolah</strong> untuk validasi TTE, atau <strong>Admin Sekolah</strong> untuk pengaturan kop.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-7 border border-slate-200 space-y-4">
          <div class="w-12 h-12 rounded-xl bg-emerald-500 text-white font-display font-extrabold text-lg flex items-center justify-center">3</div>
          <h2 class="font-display font-bold text-lg text-slate-900">Sahkan TTE &amp; Cetak Arsip</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Kepala Sekolah memeriksa dokumen pada tampilan <em>split-screen</em>, memasukkan PIN TTE 6 digit, dan dokumen langsung masuk ke Arsip Surat siap cetak A4.
          </p>
        </div>
      </div>

      <div class="flex flex-wrap items-center justify-center gap-4">
        <a href="{{ route('pages.harga') }}" class="px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm transition">
          Lihat Paket &amp; Harga &rarr;
        </a>
        <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-navy-800 font-semibold text-sm transition">
          Uji Coba Akun Demo
        </a>
      </div>
    </div>
  </section>
@endsection