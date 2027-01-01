@extends('layouts.app')

@section('title', 'Masuk — SIP Surat')

@section('content')
<div class="min-h-screen bg-[#F4F7FB] flex items-center justify-center p-4 sm:p-6 lg:p-8">
  <div class="w-full max-w-5xl bg-white rounded-3xl shadow-[0_20px_50px_-12px_rgba(15,23,42,0.12)] border border-slate-200/80 overflow-hidden grid grid-cols-1 md:grid-cols-2">

    <!-- Kolom Kiri -->
    <div class="bg-gradient-to-br from-[#0B236B] via-[#123696] to-[#1D4ED8] text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between gap-10">
      <div class="space-y-7">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium text-blue-100 hover:text-white transition">
          <span aria-hidden="true">&larr;</span>
          <span>Kembali ke Beranda</span>
        </a>

        <div class="space-y-4">
          <span class="inline-block px-3.5 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-semibold tracking-wide text-blue-50">
            Portal Multi-Sekolah SMA / SMK
          </span>

          <h1 class="font-display font-extrabold text-2xl sm:text-3xl lg:text-[34px] leading-tight tracking-tight text-white">
            Ruang Kerja Persuratan &amp; Validasi TTE Terpadu
          </h1>

          <p class="text-sm text-blue-100/90 leading-relaxed max-w-md">
            Masuk menggunakan akun sekolah Anda untuk mengelola agenda surat keluar, surat masuk, kop surat resmi, dan pengesahan TTE Kepala Sekolah.
          </p>
        </div>
      </div>

      <ul class="pt-6 border-t border-white/15 space-y-2.5 text-xs sm:text-sm text-blue-50/90">
        <li class="flex items-center gap-2.5">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
          <span>Penomoran dan agenda surat keluar/masuk otomatis</span>
        </li>
        <li class="flex items-center gap-2.5">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
          <span>Pengesahan TTE Kepala Sekolah berbasis PIN</span>
        </li>
        <li class="flex items-center gap-2.5">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
          <span>Verifikasi keaslian dokumen melalui kode QR</span>
        </li>
      </ul>
    </div>

    <!-- Kolom Kanan: Form Login -->
    <div class="bg-white p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
      <div class="w-full max-w-md mx-auto space-y-6">
        <div class="space-y-1.5">
          <h2 class="font-display font-extrabold text-2xl text-slate-900 tracking-tight">
            Masuk ke Akun Sekolah
          </h2>
          <p class="text-sm text-slate-500">
            Masukkan email resmi dan kata sandi pengguna sekolah Anda.
          </p>
        </div>

        @if (session('status'))
          <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800">
            {{ session('status') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
              <p class="font-medium">{{ $error }}</p>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
          @csrf

          <div class="space-y-1.5">
            <label for="email" class="block text-xs font-semibold text-slate-700">
              Email Sekolah / Pengguna
            </label>
            <input
              id="email"
              name="email"
              type="email"
              value="{{ old('email') }}"
              required
              autofocus
              autocomplete="email"
              placeholder="nama@sekolah.sch.id"
              class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition"
            />
          </div>

          <div class="space-y-1.5">
            <label for="password" class="block text-xs font-semibold text-slate-700">
              Kata Sandi
            </label>
            <input
              id="password"
              name="password"
              type="password"
              required
              autocomplete="current-password"
              placeholder="Masukkan kata sandi"
              class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition"
            />
          </div>

          <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none pt-0.5">
            <input
              id="remember"
              name="remember"
              type="checkbox"
              {{ old('remember') ? 'checked' : '' }}
              class="w-4 h-4 rounded border-slate-300 text-[#1A43A6] focus:ring-blue-600/30"
            />
            <span class="text-xs sm:text-sm text-slate-600">Ingat sesi masuk saya</span>
          </label>

          <button
            type="submit"
            class="w-full py-3.5 px-4 rounded-xl bg-[#1A3F9E] hover:bg-[#153380] text-white font-semibold text-sm shadow-sm transition"
          >
            Masuk ke Ruang Kerja
          </button>
        </form>

        <p class="text-center text-xs sm:text-sm text-slate-600 pt-2">
          Sekolah Anda belum terdaftar?
          <a href="{{ route('register') }}" class="font-bold text-[#1A3F9E] hover:underline">
            Daftarkan SMA / SMK Baru
          </a>
        </p>
      </div>
    </div>

  </div>
</div>
@endsection