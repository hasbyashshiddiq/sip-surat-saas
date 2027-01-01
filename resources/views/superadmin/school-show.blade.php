@extends('layouts.app')

@section('title', 'Detail ' . $school->name . ' — Super Admin SIP Surat')

@section('content')
@php
  $isActive = (bool) ($school->is_active ?? true);
  $isExpired = $school->isExpired();
@endphp

<div class="min-h-screen flex bg-[#F8FAFC]">
  @include('superadmin._sidebar', ['activeTab' => 'dashboard'])

  <div class="flex-1 min-w-0 flex flex-col">
    <header class="no-print sticky top-0 z-20 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <a href="{{ route('superadmin.dashboard') }}" class="text-xs font-semibold text-royal-600 hover:underline shrink-0">&larr; Kembali</a>
        <span class="text-slate-300">/</span>
        <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate">{{ $school->name }}</h1>
      </div>

      @if (!$isActive)
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">Nonaktif (Suspend)</span>
      @elseif ($isExpired)
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 shrink-0">Kedaluwarsa</span>
      @else
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">Aktif</span>
      @endif
    </header>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      <!-- Ringkasan Statistik Surat Sekolah -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs text-slate-500 font-medium">Surat Draf</p>
          <p class="font-display font-bold text-2xl text-slate-900 mt-1">{{ $letterStats['draf'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs text-slate-500 font-medium">Menunggu TTE</p>
          <p class="font-display font-bold text-2xl text-amber-700 mt-1">{{ $letterStats['menunggu'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs text-slate-500 font-medium">Disahkan (TTE)</p>
          <p class="font-display font-bold text-2xl text-emerald-700 mt-1">{{ $letterStats['disahkan'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs text-slate-500 font-medium">Surat Masuk</p>
          <p class="font-display font-bold text-2xl text-royal-700 mt-1">{{ $letterStats['masuk'] }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Profil & Daftar Akun -->
        <div class="lg:col-span-7 space-y-6">
          <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
              <div>
                <span class="px-2 py-0.5 rounded bg-royal-50 text-royal-700 border border-royal-200 text-[10px] font-bold uppercase">{{ $school->level }}</span>
                <h2 class="font-display font-bold text-xl text-slate-900 mt-1.5">{{ $school->name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Terdaftar sejak {{ $school->created_at?->format('d M Y, H:i') }} WIB</p>
              </div>
              <span class="text-xs font-mono bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">NPSN: {{ $school->npsn ?: '-' }}</span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
              <div>
                <dt class="text-slate-500 text-xs">Instansi Induk / Yayasan</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $school->instansi ?: '-' }}</dd>
              </div>
              <div>
                <dt class="text-slate-500 text-xs">Alamat</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $school->alamat ?: '-' }}</dd>
              </div>
              <div>
                <dt class="text-slate-500 text-xs">Kuota Periode ({{ $school->cycle }})</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">
                  {{ $quotaLimit ? "{$usedQuota} / {$quotaLimit} Surat" : "{$usedQuota} Surat (Tanpa Batas)" }}
                </dd>
              </div>
              <div>
                <dt class="text-slate-500 text-xs">Status Kop &amp; Spesimen</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">
                  Kop: {{ $school->kop_image_path ? 'Sudah Upload' : 'Default' }} •
                  TTD: {{ $school->signature_path ? 'Ada' : 'Belum' }} •
                  Stempel: {{ $school->stamp_path ? 'Ada' : 'Belum' }}
                </dd>
              </div>
            </dl>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h3 class="font-display font-bold text-base text-slate-900">Akun Pengguna di {{ $school->name }} ({{ $members->count() }})</h3>
            <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl">
              @forelse ($members as $member)
                <div class="p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs sm:text-sm">
                  <div>
                    <p class="font-bold text-slate-900">{{ $member->name }}</p>
                    <p class="text-xs text-slate-500">{{ $member->email }} • {{ $member->position ?: $member->role }}</p>
                  </div>
                  <span class="w-fit px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-[11px] font-semibold">
                    {{ $member->role }}
                  </span>
                </div>
              @empty
                <p class="p-4 text-xs text-slate-500">Belum ada akun pengguna terdaftar.</p>
              @endforelse
            </div>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h3 class="font-display font-bold text-base text-slate-900">Aktivitas Surat Keluar Terbaru</h3>
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                    <th class="py-2.5 px-3">Nomor</th>
                    <th class="py-2.5 px-3">Perihal</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 px-3 text-right">Tanggal</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  @forelse ($recentLetters as $doc)
                    <tr>
                      <td class="py-2.5 px-3 font-mono font-semibold text-royal-700 whitespace-nowrap">{{ $doc->nomor }}</td>
                      <td class="py-2.5 px-3 text-slate-800">{{ $doc->perihal }}</td>
                      <td class="py-2.5 px-3 font-semibold whitespace-nowrap">{{ $doc->status }}</td>
                      <td class="py-2.5 px-3 text-right text-slate-500 whitespace-nowrap">{{ $doc->created_at?->format('d M Y') }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="py-5 text-center text-slate-500">Belum ada surat keluar.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Panel Kendali Paket & Akses -->
        <div class="lg:col-span-5 space-y-5">
          <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h3 class="font-display font-bold text-base text-slate-900">Kelola Paket &amp; Masa Aktif</h3>
            <form method="POST" action="{{ route('superadmin.schools.plan', $school) }}" class="space-y-3.5">
              @csrf @method('PUT')
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Paket Langganan</label>
                <select name="plan_name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                  <option value="Paket Rintisan" @selected($school->plan_name === 'Paket Rintisan')>Paket Rintisan</option>
                  <option value="Paket Sekolah Pro" @selected($school->plan_name === 'Paket Sekolah Pro')>Paket Sekolah Pro</option>
                  <option value="Paket Sekolah Unggulan" @selected($school->plan_name === 'Paket Sekolah Unggulan')>Paket Sekolah Unggulan</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Siklus Tagihan</label>
                <select name="cycle" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                  <option value="Harian" @selected($school->cycle === 'Harian')>Harian (+1 hari)</option>
                  <option value="Bulanan" @selected($school->cycle === 'Bulanan')>Bulanan (+30 hari)</option>
                  <option value="Tahunan" @selected($school->cycle === 'Tahunan')>Tahunan (+365 hari)</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Atur Tanggal Kedaluwarsa Manual (Opsional)</label>
                <input
                  type="date"
                  name="expires_at"
                  value="{{ old('expires_at', $school->expires_at?->format('Y-m-d')) }}"
                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"
                />
                <p class="text-[11px] text-slate-500 mt-1">Kosongkan bila ingin memperpanjang otomatis sesuai siklus di atas.</p>
              </div>
              <button type="submit" class="w-full py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs sm:text-sm font-semibold transition">
                Simpan Perubahan Paket
              </button>
            </form>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h3 class="font-display font-bold text-base text-slate-900">Kontrol Akses Sekolah</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
              Jika sekolah dinonaktifkan, seluruh akun internal sekolah tersebut tidak bisa mengakses ruang kerja sampai diaktifkan kembali.
            </p>
            <form method="POST" action="{{ route('superadmin.schools.toggle', $school) }}">
              @csrf @method('PATCH')
              <button
                type="submit"
                class="w-full py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition {{ $isActive ? 'bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-200' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}"
              >
                {{ $isActive ? 'Nonaktifkan (Suspend) Sekolah' : 'Aktifkan Kembali Sekolah' }}
              </button>
            </form>

            <form
              method="POST"
              action="{{ route('superadmin.schools.delete', $school) }}"
              data-name="{{ $school->name }}"
              onsubmit="return confirm('Hapus permanen ' + this.dataset.name + ' beserta seluruh akun dan suratnya? Tindakan ini tidak bisa dibatalkan.');"
              class="pt-3 border-t border-slate-100"
            >
              @csrf @method('DELETE')
              <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition">
                Hapus Sekolah Permanen
              </button>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
@endsection