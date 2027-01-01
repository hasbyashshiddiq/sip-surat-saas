@extends('layouts.app')

@section('title', 'Pengelola Pembayaran — Super Admin SIP Surat')

@section('content')
<div class="min-h-screen flex bg-[#F8FAFC]">
  @include('superadmin._sidebar', ['activeTab' => 'payments'])

  <div class="flex-1 min-w-0 flex flex-col">
    <header class="no-print sticky top-0 z-20 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate">Pengelola Pembayaran</h1>
        @if ($pendingCount > 0)
          <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
            {{ $pendingCount }} Menunggu Verifikasi
          </span>
        @endif
      </div>

      <div class="flex items-center gap-2">
        <a href="{{ route('superadmin.paymentSettings.edit') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold transition">
          Atur QRIS &amp; Harga
        </a>
        <a href="{{ route('superadmin.payments.export') }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
          Export CSV
        </a>
      </div>
    </header>

    <!-- Nav Mobile -->
    <div class="no-print lg:hidden bg-white border-b border-slate-200 px-4 py-2.5 flex items-center gap-2 overflow-x-auto">
      <a href="{{ route('superadmin.dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">🏫 Sekolah</a>
      <a href="{{ route('superadmin.payments.index') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-navy-800 text-white">💳 Pembayaran</a>
      <a href="{{ route('superadmin.paymentSettings.edit') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">🧾 QRIS &amp; Harga</a>
      <a href="{{ route('superadmin.users') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">👥 Pengguna</a>
    </div>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      <!-- Ringkasan -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Menunggu Verifikasi</p>
          <p class="font-display font-bold text-2xl text-amber-700 mt-2">{{ $pendingCount }} Transaksi</p>
          <p class="text-xs text-slate-500 mt-1">Perlu pengecekan bukti</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Pembayaran Disetujui</p>
          <p class="font-display font-bold text-2xl text-emerald-700 mt-2">{{ $approvedCount }} Transaksi</p>
          <p class="text-xs text-slate-500 mt-1">Paket telah diaktifkan</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Total Pendapatan Lunas</p>
          <p class="font-display font-bold text-2xl text-royal-700 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
          <p class="text-xs text-slate-500 mt-1">Akumulasi disetujui</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
          <p class="text-xs font-medium text-slate-500">Email Terverifikasi</p>
          <p class="font-display font-bold text-2xl text-slate-900 mt-2">{{ $verifiedEmailCount }} Transaksi</p>
          <p class="text-xs text-slate-500 mt-1">Terkonfirmasi pemilik email</p>
        </div>
      </div>

      <!-- Tambah Pembayaran Manual -->
      <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <button
          type="button"
          onclick="document.getElementById('manual-payment-form').classList.toggle('hidden')"
          class="w-full px-6 py-4 flex items-center justify-between text-left hover:bg-slate-50 transition"
        >
          <div>
            <p class="font-display font-bold text-sm sm:text-base text-slate-900">+ Catat Pembayaran Manual (Transfer / QRIS / Email)</p>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan bila sekolah mengirim bukti langsung ke email atau WhatsApp Anda.</p>
          </div>
          <span class="px-3 py-1 rounded-lg bg-royal-50 text-royal-700 text-xs font-semibold shrink-0">Buka Form</span>
        </button>

        <form id="manual-payment-form" method="POST" action="{{ route('superadmin.payments.manual') }}" enctype="multipart/form-data" class="hidden border-t border-slate-100 p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          @csrf
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Sekolah</label>
            <select id="manual-school" name="school_id" required onchange="fillManualAdmin()" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white">
              <option value="">-- Pilih Sekolah --</option>
              @foreach ($schools as $sch)
                @php $adm = $sch->users->firstWhere('role', 'Admin Sekolah') ?? $sch->users->first(); @endphp
                <option value="{{ $sch->id }}" data-name="{{ $adm?->name ?? '' }}" data-email="{{ $adm?->email ?? '' }}">
                  {{ $sch->name }}
                </option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pengirim</label>
            <input id="manual-name" type="text" name="payer_name" required placeholder="Nama Admin / Bendahara" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Email Verifikasi Sekolah</label>
            <input id="manual-email" type="email" name="payer_email" required placeholder="admin@sekolah.sch.id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran</label>
            <select name="payment_method" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white">
              <option value="QRIS">QRIS</option>
              <option value="Transfer Bank">Transfer Bank</option>
              <option value="E-Wallet">E-Wallet</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Paket</label>
            <select name="plan_name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white">
              <option value="Paket Rintisan">Paket Rintisan</option>
              <option value="Paket Sekolah Pro" selected>Paket Sekolah Pro</option>
              <option value="Paket Sekolah Unggulan">Paket Sekolah Unggulan</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Siklus</label>
            <select name="cycle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white">
              <option value="Harian">Harian</option>
              <option value="Bulanan" selected>Bulanan</option>
              <option value="Tahunan">Tahunan</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Kosongkan = Sesuai Harga)</label>
            <input type="number" name="amount" min="0" placeholder="Otomatis dari harga paket" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">No. Referensi (Opsional)</label>
            <input type="text" name="payment_reference" placeholder="Contoh: TRX-981273" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Bukti Pembayaran (JPG/PNG/PDF, Opsional)</label>
            <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tindakan Awal</label>
            <select name="action_mode" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white">
              <option value="pending">Simpan &amp; Kirim Email Verifikasi</option>
              <option value="approve">Langsung Setujui &amp; Kirim Kuitansi</option>
            </select>
          </div>
          <div class="flex items-end">
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs sm:text-sm font-semibold">
              Simpan Transaksi
            </button>
          </div>
        </form>
      </div>

      <!-- Filter & Tabel Pembayaran -->
      <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <div>
            <h2 class="font-display font-bold text-base sm:text-lg text-slate-900">Daftar Transaksi Pembayaran</h2>
            <p class="text-xs text-slate-500">Notifikasi pembayaran dikirim ke: <strong>{{ $setting->verification_email ?: '-' }}</strong></p>
          </div>

          <form method="GET" action="{{ route('superadmin.payments.index') }}" class="flex flex-wrap items-center gap-2">
            <input
              type="text"
              name="q"
              value="{{ $search }}"
              placeholder="Cari invoice, sekolah, email..."
              class="w-full sm:w-56 px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
            />
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
              <option value="Semua" @selected($statusFilter === 'Semua')>Semua Status</option>
              <option value="Menunggu Verifikasi" @selected($statusFilter === 'Menunggu Verifikasi')>Menunggu Verifikasi</option>
              <option value="Disetujui" @selected($statusFilter === 'Disetujui')>Disetujui</option>
              <option value="Ditolak" @selected($statusFilter === 'Ditolak')>Ditolak</option>
            </select>
            <select name="method" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
              <option value="Semua" @selected($methodFilter === 'Semua')>Semua Metode</option>
              <option value="QRIS" @selected($methodFilter === 'QRIS')>QRIS</option>
              <option value="Transfer Bank" @selected($methodFilter === 'Transfer Bank')>Transfer Bank</option>
              <option value="E-Wallet" @selected($methodFilter === 'E-Wallet')>E-Wallet</option>
              <option value="Lainnya" @selected($methodFilter === 'Lainnya')>Lainnya</option>
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-navy-800 text-white text-xs font-semibold">Cari</button>
          </form>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
          <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th class="py-3 px-4">Invoice &amp; Sekolah</th>
                <th class="py-3 px-4">Email Verifikasi</th>
                <th class="py-3 px-4">Paket &amp; Nominal</th>
                <th class="py-3 px-4">Metode &amp; Bukti</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Aksi Verifikasi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse ($payments as $pay)
                <tr class="hover:bg-slate-50 align-top">
                  <td class="py-3.5 px-4">
                    <p class="font-mono text-xs font-bold text-royal-700">{{ $pay->invoice_number }}</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $pay->school?->name ?? '-' }}</p>
                    <p class="text-[11px] text-slate-500">{{ $pay->payer_name }} • {{ $pay->created_at?->format('d M Y H:i') }}</p>
                  </td>
                  <td class="py-3.5 px-4">
                    <p class="text-xs font-medium text-slate-800">{{ $pay->payer_email }}</p>
                    @if ($pay->isEmailVerified())
                      <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        ✓ Email Terverifikasi
                      </span>
                    @else
                      <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        Menunggu Konfirmasi Email
                      </span>
                    @endif
                  </td>
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <p class="font-semibold text-slate-900">{{ $pay->plan_name }}</p>
                    <p class="text-[11px] text-slate-500">{{ $pay->cycle }}</p>
                    <p class="font-bold text-royal-700 text-xs mt-0.5">{{ $pay->formatted_amount }}</p>
                  </td>
                  <td class="py-3.5 px-4">
                    <p class="font-semibold text-slate-800 text-xs">{{ $pay->payment_method }}</p>
                    @if ($pay->payment_reference)
                      <p class="text-[11px] font-mono text-slate-500">Ref: {{ $pay->payment_reference }}</p>
                    @endif
                    @if ($pay->proof_url)
                      <a href="{{ $pay->proof_url }}" target="_blank" class="inline-block mt-1 text-xs font-semibold text-royal-600 hover:underline">
                        Lihat Bukti ↗
                      </a>
                    @else
                      <span class="text-[11px] text-slate-400">Tanpa file</span>
                    @endif
                  </td>
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    @if ($pay->status === 'Disetujui')
                      <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                      <p class="text-[10px] text-slate-500 mt-1">{{ $pay->verified_at?->format('d/m/Y H:i') }}</p>
                    @elseif ($pay->status === 'Ditolak')
                      <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                      @if ($pay->admin_note)
                        <p class="text-[10px] text-slate-500 mt-1 max-w-[160px] whitespace-normal">{{ $pay->admin_note }}</p>
                      @endif
                    @else
                      <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Menunggu Verifikasi</span>
                    @endif
                  </td>
                  <td class="py-3.5 px-4 text-right whitespace-nowrap">
                    <div class="inline-flex flex-wrap justify-end gap-1.5">
                      @if ($pay->status === 'Menunggu Verifikasi')
                        <form method="POST" action="{{ route('superadmin.payments.approve', $pay) }}" data-inv="{{ $pay->invoice_number }}" onsubmit="return confirm('Setujui pembayaran ' + this.dataset.inv + ' dan aktifkan paket sekolah?');">
                          @csrf @method('PATCH')
                          <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs">
                            Setujui
                          </button>
                        </form>
                        <form method="POST" action="{{ route('superadmin.payments.reject', $pay) }}" onsubmit="const note = prompt('Alasan penolakan (opsional):'); if (note === null) return false; this.querySelector('input[name=admin_note]').value = note; return true;">
                          @csrf @method('PATCH')
                          <input type="hidden" name="admin_note" value="" />
                          <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 font-semibold text-xs">
                            Tolak
                          </button>
                        </form>
                      @endif

                      <form method="POST" action="{{ route('superadmin.payments.resendEmail', $pay) }}">
                        @csrf
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-royal-50 hover:bg-royal-100 text-royal-700 font-semibold text-xs" title="Kirim ulang email verifikasi / status">
                          Kirim Email
                        </button>
                      </form>

                      <form method="POST" action="{{ route('superadmin.payments.destroy', $pay) }}" data-inv="{{ $pay->invoice_number }}" onsubmit="return confirm('Hapus catatan ' + this.dataset.inv + '?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs">
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="py-8 text-center text-slate-500 text-xs">Belum ada transaksi pembayaran tercatat.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($payments->hasPages())
          <div class="pt-2">{{ $payments->links() }}</div>
        @endif
      </div>
    </main>
  </div>
</div>

<script>
  function fillManualAdmin() {
    const sel = document.getElementById('manual-school');
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return;
    if (opt.dataset.name) document.getElementById('manual-name').value = opt.dataset.name;
    if (opt.dataset.email) document.getElementById('manual-email').value = opt.dataset.email;
  }
</script>
@endsection