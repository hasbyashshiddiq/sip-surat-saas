@extends('layouts.public')

@section('title', 'Fitur Utama — SIP Surat')

@section('public_content')
  <section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
      <div class="text-center max-w-3xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-wider text-royal-600">Modul Terpadu</span>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900 mt-2">
          Fitur Utama Operasional Persuratan Sekolah
        </h1>
        <p class="text-slate-600 mt-3 text-sm sm:text-base">
          Dirancang khusus untuk kebutuhan administrasi harian Staf Tata Usaha, Kepala Sekolah, dan Admin Sekolah.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <span class="inline-block px-3 py-1 rounded-lg bg-blue-50 text-navy-800 font-display font-bold text-xs">01 • AUTO-NUMBERING</span>
          <h2 class="font-display font-bold text-lg text-slate-900">Penomoran Surat Otomatis</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Format nomor surat menyesuaikan kode klasifikasi dinas (`421.5`, `421.3`, `421.7`, `421.8`), urutan surat sekolah, dan kode identitas sekolah secara otomatis.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <span class="inline-block px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-display font-bold text-xs">02 • KOP SURAT CUSTOM</span>
          <h2 class="font-display font-bold text-lg text-slate-900">Upload Kop atau Fallback Teks</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Unggah file gambar kop surat resmi sekolah Anda, atau biarkan sistem menyusun kop teks terstruktur otomatis dari data Instansi, NPSN, dan Alamat.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <span class="inline-block px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-display font-bold text-xs">03 • VALIDASI TTE KEPSEK</span>
          <h2 class="font-display font-bold text-lg text-slate-900">Tinjauan Split-Screen &amp; PIN</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Kepala Sekolah memeriksa pratinjau surat di sisi kiri dan mengesahkan dengan 6 digit PIN TTE di sisi kanan, lengkap dengan fitur pemulihan lupa PIN.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <span class="inline-block px-3 py-1 rounded-lg bg-amber-50 text-amber-800 font-display font-bold text-xs">04 • SURAT MASUK &amp; DISPOSISI</span>
          <h2 class="font-display font-bold text-lg text-slate-900">Agenda Masuk &amp; Disposisi</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Catat setiap surat masuk dari Dinas Pendidikan maupun mitra DUDI beserta tujuan disposisinya agar mudah dipantau staf terkait.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <span class="inline-block px-3 py-1 rounded-lg bg-blue-50 text-royal-700 font-display font-bold text-xs">05 • ARSIP &amp; CETAK A4</span>
          <h2 class="font-display font-bold text-lg text-slate-900">Lembar Cetak A4 Ber-TTE</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Setiap surat yang telah disahkan memiliki kode hash verifikasi dan siap dicetak atau disimpan ke PDF dalam format lembar resmi A4.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <span class="inline-block px-3 py-1 rounded-lg bg-slate-100 text-slate-800 font-display font-bold text-xs">06 • ISOLASI MULTI-SEKOLAH</span>
          <h2 class="font-display font-bold text-lg text-slate-900">Database Terpisah per Sekolah</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Setiap SMA dan SMK memiliki ruang kerja terisolasi berbasis `school_id` di SQLite sehingga data antar sekolah tidak pernah tercampur.
          </p>
        </div>
      </div>

      <div class="text-center pt-2">
        <a href="{{ route('pages.alur') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm transition">
          Pelajari Alur Kerja Penggunaan &rarr;
        </a>
      </div>
    </div>
  </section>
@endsection