@extends('layouts.public')

@section('title', 'Masalah & Solusi — SIP Surat')

@section('public_content')
  <section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
      <div class="text-center max-w-3xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-wider text-royal-600">Transformasi Tata Kelola</span>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900 mt-2">
          Perbandingan Administrasi Manual vs SIP Surat
        </h1>
        <p class="text-slate-600 mt-3 text-sm sm:text-base">
          Mengatasi hambatan pencatatan agenda manual, kop surat yang tercecer, dan keterlambatan tanda tangan pimpinan di SMA &amp; SMK.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="rounded-2xl bg-white border border-slate-200 p-7 sm:p-8 space-y-5">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold">✕</div>
            <div>
              <h2 class="font-display font-bold text-lg text-slate-900">Cara Manual Konvensional</h2>
              <p class="text-xs text-slate-500">Buku agenda fisik &amp; tanda tangan basah</p>
            </div>
          </div>

          <ul class="space-y-4 text-sm text-slate-600">
            <li class="flex items-start gap-3">
              <span class="text-rose-600 font-bold">✕</span>
              <span><strong>Nomor Surat Rawan Ganda:</strong> Pencatatan manual rentan selisih urutan nomor pada surat PKL, SKL, atau dispensasi kegiatan.</span>
            </li>
            <li class="flex items-start gap-3">
              <span class="text-rose-600 font-bold">✕</span>
              <span><strong>Kop Surat &amp; Arsip Tersebar:</strong> Dokumen tersimpan di banyak komputer/folder sehingga sulit ditelusuri kembali saat akreditasi.</span>
            </li>
            <li class="flex items-start gap-3">
              <span class="text-rose-600 font-bold">✕</span>
              <span><strong>Pengesahan Tertahan:</strong> Surat mendesak menunggu Kepala Sekolah kembali dari dinas luar untuk tanda tangan basah.</span>
            </li>
          </ul>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-navy-800 to-navy-900 text-white p-7 sm:p-8 space-y-5 shadow-lg">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 border border-emerald-400/30 flex items-center justify-center font-bold">✓</div>
            <div>
              <h2 class="font-display font-bold text-lg text-white">Dengan SIP Surat (Multi-Tenant)</h2>
              <p class="text-xs text-blue-200">Workspace SQLite terisolasi per SMA / SMK</p>
            </div>
          </div>

          <ul class="space-y-4 text-sm text-slate-100">
            <li class="flex items-start gap-3">
              <span class="text-emerald-400 font-bold">✓</span>
              <span><strong>Kop Surat Otomatis per Sekolah:</strong> Setiap SMA/SMK menyimpan gambar kop atau kop teks sendiri tanpa tertukar antar sekolah.</span>
            </li>
            <li class="flex items-start gap-3">
              <span class="text-emerald-400 font-bold">✓</span>
              <span><strong>Auto-Numbering &amp; Arsip Terpusat:</strong> Nomor surat terformat otomatis sesuai klasifikasi dinas dan seluruh status terekam rapi.</span>
            </li>
            <li class="flex items-start gap-3">
              <span class="text-emerald-400 font-bold">✓</span>
              <span><strong>Validasi Split-Screen &amp; PIN TTE:</strong> Kepala Sekolah meninjau dokumen ber-kop dan mengesahkan dengan PIN + kode verifikasi SHA-256.</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
        <a href="{{ route('pages.fitur') }}" class="px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm transition">
          Lihat Detail Fitur Utama &rarr;
        </a>
        <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-navy-800 font-semibold text-sm transition">
          Daftarkan Sekolah Anda
        </a>
      </div>
    </div>
  </section>
@endsection