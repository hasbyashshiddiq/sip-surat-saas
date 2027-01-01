@php
  $pendingPaymentsCount = \App\Models\Payment::where('status', 'Menunggu Verifikasi')->count();

  $superNav = [
    ['key' => 'dashboard', 'route' => 'superadmin.dashboard', 'icon' => '🏫', 'label' => 'Sekolah Terdaftar'],
    ['key' => 'payments', 'route' => 'superadmin.payments.index', 'icon' => '💳', 'label' => 'Pembayaran & Verifikasi', 'badge' => $pendingPaymentsCount],
    ['key' => 'payment-settings', 'route' => 'superadmin.paymentSettings.edit', 'icon' => '🧾', 'label' => 'QRIS & Harga Paket'],
    ['key' => 'users', 'route' => 'superadmin.users', 'icon' => '👥', 'label' => 'Pengguna Lintas Sekolah'],
  ];
@endphp

<aside class="no-print w-64 bg-[#0F172A] text-slate-200 hidden lg:flex lg:flex-col lg:justify-between lg:shrink-0 border-r border-slate-800 sticky top-0 h-screen">
  <div class="p-4 space-y-6">
    <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 px-1 pt-1">
      <div class="w-9 h-9 rounded-lg bg-royal-600 text-white font-display font-extrabold text-base flex items-center justify-center">S</div>
      <div>
        <p class="font-display font-bold text-white text-base leading-none">SIP Surat</p>
        <p class="text-[11px] text-emerald-400 font-semibold mt-1">Super Admin Panel</p>
      </div>
    </a>

    <nav class="space-y-1 text-sm font-medium">
      @foreach ($superNav as $item)
        <a
          href="{{ route($item['route']) }}"
          class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition {{ ($activeTab ?? 'dashboard') === $item['key'] ? 'bg-royal-600/20 text-white font-semibold border border-royal-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}"
        >
          <span class="flex items-center gap-3 min-w-0">
            <span>{{ $item['icon'] }}</span>
            <span class="truncate">{{ $item['label'] }}</span>
          </span>
          @if (!empty($item['badge']))
            <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-500/20 text-amber-300 shrink-0">{{ $item['badge'] }}</span>
          @endif
        </a>
      @endforeach
    </nav>
  </div>

  <div class="p-4 border-t border-slate-800 space-y-3 bg-slate-950/60">
    <div class="rounded-xl bg-slate-800/80 border border-slate-700/80 p-3 space-y-1">
      <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">Platform Owner</span>
      <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
      <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</p>
    </div>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-600/20 hover:bg-rose-600/30 border border-rose-500/30 text-rose-200 text-xs font-semibold transition">
        Keluar (Logout)
      </button>
    </form>
  </div>
</aside>