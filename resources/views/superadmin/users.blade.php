@extends('layouts.app')

@section('title', 'Pengguna Lintas Sekolah — Super Admin SIP Surat')

@section('content')
<div class="min-h-screen flex bg-[#F8FAFC]">
  @include('superadmin._sidebar', ['activeTab' => 'users'])

  <div class="flex-1 min-w-0 flex flex-col">
    <header class="no-print sticky top-0 z-20 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate">Pengguna Lintas Sekolah</h1>
      </div>
      <a href="{{ route('superadmin.dashboard') }}" class="text-xs font-semibold text-royal-600 hover:underline">&larr; Daftar Sekolah</a>
    </header>

    <div class="no-print lg:hidden bg-white border-b border-slate-200 px-4 py-2.5 flex items-center gap-2 overflow-x-auto">
      <a href="{{ route('superadmin.dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">🏫 Sekolah Terdaftar</a>
      <a href="{{ route('superadmin.users') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-navy-800 text-white">👥 Pengguna Lintas Sekolah</a>
      <form method="POST" action="{{ route('logout') }}" class="shrink-0">
        @csrf
        <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700">Keluar</button>
      </form>
    </div>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 space-y-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div>
            <h2 class="font-display font-bold text-lg text-slate-900">Semua Akun Pengguna Sekolah</h2>
            <p class="text-xs text-slate-500">Daftar Admin Sekolah, Kepala Sekolah, dan Staf Tata Usaha dari seluruh tenant terdaftar.</p>
          </div>

          <form method="GET" action="{{ route('superadmin.users') }}" class="flex flex-wrap items-center gap-2">
            <input
              type="text"
              name="q"
              value="{{ $search }}"
              placeholder="Cari nama, email, atau sekolah..."
              class="w-full sm:w-60 px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
            />
            <select name="role" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
              <option value="Semua" @selected($roleFilter === 'Semua')>Semua Peran</option>
              <option value="Admin Sekolah" @selected($roleFilter === 'Admin Sekolah')>Admin Sekolah</option>
              <option value="Kepala Sekolah" @selected($roleFilter === 'Kepala Sekolah')>Kepala Sekolah</option>
              <option value="Staf Tata Usaha" @selected($roleFilter === 'Staf Tata Usaha')>Staf Tata Usaha</option>
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-xs font-semibold">Cari</button>
          </form>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
          <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th class="py-3 px-4">Nama &amp; Email</th>
                <th class="py-3 px-4">Sekolah</th>
                <th class="py-3 px-4">Peran</th>
                <th class="py-3 px-4">Jabatan</th>
                <th class="py-3 px-4 text-right">Terdaftar</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse ($users as $member)
                <tr class="hover:bg-slate-50">
                  <td class="py-3 px-4">
                    <p class="font-bold text-slate-900">{{ $member->name }}</p>
                    <p class="text-[11px] text-slate-500">{{ $member->email }}</p>
                  </td>
                  <td class="py-3 px-4">
                    @if ($member->school)
                      <a href="{{ route('superadmin.schools.show', $member->school) }}" class="font-semibold text-royal-700 hover:underline">
                        {{ $member->school->name }}
                      </a>
                    @else
                      <span class="text-slate-400">-</span>
                    @endif
                  </td>
                  <td class="py-3 px-4 whitespace-nowrap">
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold">
                      {{ $member->role }}
                    </span>
                  </td>
                  <td class="py-3 px-4 text-xs text-slate-600">{{ $member->position ?: '-' }}</td>
                  <td class="py-3 px-4 text-right text-xs text-slate-500 whitespace-nowrap">{{ $member->created_at?->format('d M Y') }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-500 text-xs">Tidak ada akun pengguna yang cocok.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($users->hasPages())
          <div class="pt-2">
            {{ $users->links() }}
          </div>
        @endif
      </div>
    </main>
  </div>
</div>
@endsection