@extends('layouts.app')

@section('title', 'Dashboard Super Admin — SIP Surat')

@section('content')
<div class="min-h-screen flex bg-[#F8FAFC]">
  @include('superadmin._sidebar', ['activeTab' => 'dashboard'])

  <div class="flex-1 min-w-0 flex flex-col">
    <!-- Top Header -->
    <header class="no-print sticky top-0 z-20 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate">Dashboard Super Admin</h1>
        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
          Super Admin
        </span>
      </div>

      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-royal-50 border border-royal-200 text-royal-700 font-display font-bold text-xs flex items-center justify-center">
          {{ auth()->user()->initials() }}
        </div>
        <div class="hidden sm:block leading-tight">
          <p class="text-xs sm:text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
          <p class="text-[11px] text-slate-500">Pengelola Platform</p>
        </div>
      </div>
    </header>

    <!-- Nav Mobile -->
    <div class="no-print lg:hidden bg-white border-b border-slate-200 px-4 py-2.5 flex items-center gap-2 overflow-x-auto">
      <a href="{{ route('superadmin.dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-navy-800 text-white">🏫 Sekolah Terdaftar</a>
      <a href="{{ route('superadmin.users') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">👥 Pengguna Lintas Sekolah</a>
      <form method="POST" action="{{ route('logout') }}" class="shrink-0">
        @csrf
        <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700">Keluar</button>
      </form>
    </div>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      <!-- Banner -->
      <div class="rounded-2xl bg-[#0F172A] text-white px-6 py-6 sm:px-8 sm:py-7 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-1.5">
          <h2 class="font-display font-bold text-xl sm:text-2xl tracking-tight">Monitoring Sekolah Terdaftar</h2>
          <p class="text-xs sm:text-sm text-slate-300">
            Pantau setiap sekolah yang mendaftar ke SIP Surat, status masa aktif paket, penggunaan surat, dan akun penggunanya.
          </p>
        </div>
        <div class="flex flex-wrap gap-2">
          <a href="{{ route('superadmin.users') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-xs font-semibold transition">
            Lihat Semua Akun ({{ $totalUsers }})
          </a>
          <a href="{{ route('superadmin.schools.export') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
            Export Rekap (.CSV)
          </a>
        </div>
      </div>

      <!-- KPI Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Total Sekolah Terdaftar</p>
          <p class="font-display font-bold text-2xl text-slate-900 mt-2">{{ $totalSchools }} Sekolah</p>
          <p class="text-xs text-slate-500 mt-2">{{ $totalUsers }} akun pengguna terdaftar</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Sekolah Aktif</p>
          <p class="font-display font-bold text-2xl text-emerald-700 mt-2">{{ $activeSchools }} Sekolah</p>
          <p class="text-xs text-slate-500 mt-2">{{ $expiredSchools }} kedaluwarsa • {{ $suspendedSchools }} nonaktif</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Pendaftar Bulan Ini</p>
          <p class="font-display font-bold text-2xl text-royal-700 mt-2">{{ $newThisMonth }} Sekolah</p>
          <p class="text-xs text-slate-500 mt-2">Periode {{ now()->format('M Y') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Total Surat Diproses</p>
          <p class="font-display font-bold text-2xl text-slate-900 mt-2">{{ $totalLetters }} Surat</p>
          <p class="text-xs text-slate-500 mt-2">Akumulasi seluruh sekolah</p>
        </div>
      </div>

      <!-- Tabel Sekolah Terdaftar -->
      <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <div>
            <h3 class="font-display font-bold text-base sm:text-lg text-slate-900">Daftar Sekolah</h3>
            <p class="text-xs text-slate-500">Diurutkan dari sekolah yang paling baru mendaftar.</p>
          </div>

          <form method="GET" action="{{ route('superadmin.dashboard') }}" class="flex flex-wrap items-center gap-2">
            <input
              type="text"
              name="q"
              value="{{ $search }}"
              placeholder="Cari nama, NPSN, atau email admin..."
              class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-royal-600"
            />
            <select name="level" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
              <option value="Semua" @selected($levelFilter === 'Semua')>Semua Jenjang</option>
              <option value="SMA" @selected($levelFilter === 'SMA')>SMA</option>
              <option value="SMK" @selected($levelFilter === 'SMK')>SMK</option>
            </select>
            <select name="plan" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
              <option value="Semua" @selected($planFilter === 'Semua')>Semua Paket</option>
              <option value="Paket Rintisan" @selected($planFilter === 'Paket Rintisan')>Paket Rintisan</option>
              <option value="Paket Sekolah Pro" @selected($planFilter === 'Paket Sekolah Pro')>Paket Sekolah Pro</option>
              <option value="Paket Sekolah Unggulan" @selected($planFilter === 'Paket Sekolah Unggulan')>Paket Sekolah Unggulan</option>
            </select>
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
              <option value="Semua" @selected($statusFilter === 'Semua')>Semua Status</option>
              <option value="Aktif" @selected($statusFilter === 'Aktif')>Aktif</option>
              <option value="Kedaluwarsa" @selected($statusFilter === 'Kedaluwarsa')>Kedaluwarsa</option>
              <option value="Nonaktif" @selected($statusFilter === 'Nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-xs font-semibold">Cari</button>
            @if ($search !== '' || $levelFilter !== 'Semua' || $planFilter !== 'Semua' || $statusFilter !== 'Semua')
              <a href="{{ route('superadmin.dashboard') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Reset</a>
            @endif
          </form>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
          <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th class="py-3 px-4">Sekolah &amp; NPSN</th>
                <th class="py-3 px-4">Admin Pendaftar</th>
                <th class="py-3 px-4">Paket &amp; Masa Aktif</th>
                <th class="py-3 px-4">Penggunaan</th>
                <th class="py-3 px-4">Tgl Daftar</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse ($schools as $school)
                @php
                  $admin = $school->users->firstWhere('role', 'Admin Sekolah') ?? $school->users->first();
                  $isActive = (bool) ($school->is_active ?? true);
                  $isExpired = $school->isExpired();
                @endphp
                <tr class="hover:bg-slate-50">
                  <td class="py-3.5 px-4">
                    <div class="flex items-center gap-2">
                      <a href="{{ route('superadmin.schools.show', $school) }}" class="font-bold text-slate-900 hover:text-royal-700">
                        {{ $school->name }}
                      </a>
                      <span class="px-1.5 py-0.5 rounded bg-royal-50 text-royal-700 border border-royal-200 text-[10px] font-bold">
                        {{ $school->level }}
                      </span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                      NPSN: <span class="font-mono">{{ $school->npsn ?: '-' }}</span>
                      @if ($school->instansi) • {{ $school->instansi }} @endif
                    </p>
                  </td>
                  <td class="py-3.5 px-4">
                    <p class="font-semibold text-slate-800">{{ $admin?->name ?? '-' }}</p>
                    <p class="text-[11px] text-slate-500">{{ $admin?->email ?? '-' }}</p>
                  </td>
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <p class="font-semibold text-slate-800">{{ $school->plan_name }}</p>
                    <p class="text-[11px] text-slate-500">
                      {{ $school->cycle }} • s/d {{ $school->expires_at?->format('d M Y') ?? '-' }}
                    </p>
                  </td>
                  <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                    <p><strong>{{ $school->users_count }}</strong> Akun</p>
                    <p class="text-[11px] text-slate-500">{{ $school->letters_count }} keluar • {{ $school->incoming_letters_count }} masuk</p>
                  </td>
                  <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                    {{ $school->created_at?->format('d M Y') }}
                    <span class="block text-[11px] text-slate-400">{{ $school->created_at?->format('H:i') }} WIB</span>
                  </td>
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    @if (!$isActive)
                      <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">Nonaktif</span>
                    @elseif ($isExpired)
                      <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Kedaluwarsa</span>
                    @else
                      <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                    @endif
                  </td>
                  <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                    <a href="{{ route('superadmin.schools.show', $school) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-royal-50 hover:bg-royal-100 text-royal-700 font-semibold text-xs transition">
                      Detail
                    </a>
                    <form method="POST" action="{{ route('superadmin.schools.toggle', $school) }}" class="inline">
                      @csrf @method('PATCH')
                      <button
                        type="submit"
                        class="px-3 py-1.5 rounded-lg font-semibold text-xs transition {{ $isActive ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}"
                      >
                        {{ $isActive ? 'Nonaktifkan' : 'Aktifkan' }}
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="py-8 text-center text-slate-500 text-xs">
                    Belum ada sekolah yang sesuai dengan pencarian/filter.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($schools->hasPages())
          <div class="pt-2">
            {{ $schools->links() }}
          </div>
        @endif
      </div>
    </main>
  </div>
</div>
@endsection