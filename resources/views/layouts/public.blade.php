@extends('layouts.app')

@section('content')
  <header class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-md border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 md:h-20">
        <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-navy-800 to-royal-600 flex items-center justify-center text-white shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h4m5-8v10a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h7l5 5z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 15l2 2 4-4" class="text-emerald-300" />
            </svg>
          </div>
          <div>
            <span class="font-display font-extrabold text-xl tracking-tight text-navy-800 block leading-none">SIP Surat</span>
            <span class="text-[11px] font-medium text-slate-500 tracking-wide">Persuratan &amp; TTE SMA / SMK</span>
          </div>
        </a>

        @php
          $publicMenus = [
            ['route' => 'landing', 'label' => 'Beranda'],
            ['route' => 'pages.masalah', 'label' => 'Masalah & Solusi'],
            ['route' => 'pages.fitur', 'label' => 'Fitur Utama'],
            ['route' => 'pages.alur', 'label' => 'Alur Kerja'],
            ['route' => 'pages.harga', 'label' => 'Paket & Harga'],
            ['route' => 'verify.letter', 'label' => 'Cek Keaslian TTE'],
          ];
        @endphp

        <nav class="hidden lg:flex items-center gap-5 text-sm font-medium">
          @foreach ($publicMenus as $menu)
            <a
              href="{{ route($menu['route']) }}"
              class="py-2 transition {{ request()->routeIs($menu['route']) ? 'text-royal-600 font-bold border-b-2 border-royal-600' : 'text-slate-600 hover:text-royal-600' }}"
            >
              {{ $menu['label'] }}
            </a>
          @endforeach
        </nav>

        <div class="hidden sm:flex items-center gap-3">
          @auth
            <a href="{{ route('workspace.page', 'dashboard') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-royal-600 hover:bg-royal-700 rounded-xl shadow-sm transition">
              Buka Workspace
            </a>
          @else
            <a href="{{ route('login') }}" class="px-4 py-2.5 text-sm font-semibold text-navy-800 hover:bg-slate-100 rounded-xl transition">Masuk</a>
            <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-royal-600 hover:bg-royal-700 rounded-xl shadow-sm transition">Daftar Sekolah</a>
          @endauth
        </div>

        <button type="button" onclick="document.getElementById('pub-mobile-nav').classList.toggle('hidden')" class="lg:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100">☰</button>
      </div>
    </div>

    <div id="pub-mobile-nav" class="hidden lg:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-5 space-y-1.5">
      @foreach ($publicMenus as $menu)
        <a href="{{ route($menu['route']) }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs($menu['route']) ? 'bg-royal-50 text-royal-700 font-bold' : 'text-slate-700' }}">
          {{ $menu['label'] }}
        </a>
      @endforeach
    </div>
  </header>

  <main class="min-h-[75vh]">
    @yield('public_content')
  </main>

  <footer class="bg-white border-t border-slate-200 text-slate-500 text-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="font-semibold text-slate-700">SIP Surat • Platform SaaS Persuratan &amp; TTE Multi-Sekolah SMA / SMK</p>
      <div class="flex flex-wrap items-center gap-4">
        <a href="{{ route('verify.letter') }}" class="hover:text-royal-600 font-semibold">Verifikasi QR / TTE</a>
        <a href="{{ route('pages.harga') }}" class="hover:text-royal-600">Paket &amp; Harga</a>
        <a href="{{ route('pages.faq') }}" class="hover:text-royal-600">FAQ</a>
        <a href="{{ route('login') }}" class="hover:text-royal-600 font-semibold">Login Sekolah</a>
      </div>
    </div>
  </footer>
@endsection