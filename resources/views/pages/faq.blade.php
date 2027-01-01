@extends('layouts.public')

@section('title', 'FAQ — SIP Surat')

@section('public_content')
  <section class="py-12 md:py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
      <div class="text-center">
        <span class="text-xs font-bold uppercase tracking-wider text-royal-600">Pusat Bantuan</span>
        <h1 class="font-display font-extrabold text-3xl text-slate-900 mt-2">Pertanyaan Umum Pihak Sekolah</h1>
      </div>

      <div class="space-y-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-6">
          <h2 class="font-display font-bold text-base text-slate-900">1. Bagaimana kop surat masing-masing SMA/SMK disesuaikan saat mendaftar?</h2>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Saat pendaftaran sekolah maupun di menu Pengaturan &amp; Kop Surat pada dashboard, pihak sekolah dapat mengisi Nama Sekolah, Jenjang (SMA/SMK), NPSN, Instansi Induk/Yayasan, Alamat &amp; Kontak, serta mengunggah gambar kop surat. Jika gambar kop belum diunggah, sistem otomatis menyusun kop surat resmi berbasis teks.
          </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6">
          <h2 class="font-display font-bold text-base text-slate-900">2. Apakah data antar sekolah saling tertukar?</h2>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Tidak. Setiap sekolah disimpan dengan `school_id` terpisah di database SQLite sehingga kop surat, paket aktif, surat masuk/keluar, dan arsipnya sepenuhnya terisolasi per sekolah.
          </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6">
          <h2 class="font-display font-bold text-base text-slate-900">3. Apa yang terjadi jika Kepala Sekolah lupa PIN TTE?</h2>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Pada halaman Validasi &amp; Pengesahan TTE Kepala Sekolah tersedia tombol <strong>Lupa PIN TTE?</strong> untuk melakukan verifikasi pemulihan (`PULIH-TTE`) dan menetapkan PIN TTE baru secara langsung.
          </p>
        </div>
      </div>

      <div class="text-center">
        <a href="{{ route('register') }}" class="inline-block px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm transition">
          Daftarkan Sekolah Sekarang
        </a>
      </div>
    </div>
  </section>
@endsection