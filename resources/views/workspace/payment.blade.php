@extends('layouts.app')

@section('title', 'Pembayaran & Paket ' . $school->name . ' — SIP Surat')

@section('content')
<div class="min-h-screen bg-[#F8FAFC]">
  <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
      <a href="{{ route('workspace.page', 'dashboard') }}" class="text-xs font-semibold text-royal-600 hover:underline shrink-0">&larr; Kembali ke Workspace</a>
      <span class="text-slate-300">/</span>
      <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate">Pembayaran &amp; Perpanjangan Paket</h1>
    </div>
    <span class="hidden sm:inline-flex px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">{{ $school->name }}</span>
  </header>

  <main class="max-w-6xl mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
    <!-- Status Paket Aktif -->
    <div class="rounded-2xl bg-[#0F172A] text-white p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Paket Saat Ini</p>
        <h2 class="font-display font-bold text-xl sm:text-2xl mt-1">{{ $school->plan_name }} <span class="text-sm font-normal text-slate-300">({{ $school->cycle }})</span></h2>
        <p class="text-xs text-slate-300 mt-1">Masa aktif s/d: <strong>{{ $school->expires_at?->format('d M Y') ?? '-' }}</strong></p>
      </div>
      <div class="text-xs text-slate-300 bg-slate-800/80 border border-slate-700 rounded-xl px-4 py-3 max-w-sm">
        {{ $setting->payment_instructions ?: 'Transfer sesuai nominal, unggah bukti pembayaran, lalu konfirmasi melalui tautan yang dikirim ke email Anda.' }}
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Form Konfirmasi Pembayaran -->
      <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        <div class="border-b border-slate-100 pb-3">
          <h3 class="font-display font-bold text-lg text-slate-900">Kirim Bukti Pembayaran</h3>
          <p class="text-xs text-slate-500 mt-0.5">Setelah mengirim, cek kotak masuk email Anda untuk klik tautan verifikasi.</p>
        </div>

        <form method="POST" action="{{ route('workspace.payments.submit') }}" enctype="multipart/form-data" class="space-y-4">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Paket</label>
              <select id="pay-plan" name="plan_name" onchange="updatePayAmount()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="Paket Rintisan" @selected($school->plan_name === 'Paket Rintisan')>Paket Rintisan</option>
                <option value="Paket Sekolah Pro" @selected($school->plan_name === 'Paket Sekolah Pro')>Paket Sekolah Pro</option>
                <option value="Paket Sekolah Unggulan" @selected($school->plan_name === 'Paket Sekolah Unggulan')>Paket Sekolah Unggulan</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Siklus Tagihan</label>
              <select id="pay-cycle" name="cycle" onchange="updatePayAmount()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="Harian" @selected($school->cycle === 'Harian')>Harian (+1 hari)</option>
                <option value="Bulanan" @selected($school->cycle === 'Bulanan')>Bulanan (+30 hari)</option>
                <option value="Tahunan" @selected($school->cycle === 'Tahunan')>Tahunan — Hemat 20% (+365 hari)</option>
              </select>
            </div>
          </div>

          <div class="rounded-xl bg-royal-50 border border-royal-200 px-4 py-3 flex items-center justify-between">
            <span class="text-xs font-semibold text-royal-800">Total Tagihan</span>
            <span id="pay-amount-display" class="font-display font-bold text-lg text-royal-700">Rp 0</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran</label>
              <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="QRIS">QRIS</option>
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="E-Wallet">E-Wallet</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">No. Referensi / Nama Pengirim</label>
              <input type="text" name="payment_reference" placeholder="Opsional (contoh: RRN / Nama Rek)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Email Verifikasi Pembayaran</label>
            <input type="email" name="payer_email" required value="{{ old('payer_email', $user->email) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            <p class="text-[11px] text-slate-500 mt-1">Tautan verifikasi &amp; bukti lunas resmi akan dikirim ke alamat email ini.</p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Bukti Bayar (JPG / PNG / PDF, maks. 4 MB)</label>
            <input type="file" name="proof" required accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700" />
          </div>

          <button type="submit" class="w-full py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold transition">
            Kirim Bukti &amp; Minta Verifikasi Email
          </button>
        </form>
      </div>

      <!-- Info QRIS & Rekening Tujuan -->
      <div class="lg:col-span-5 space-y-4">
        @if ($setting->qris_url)
          <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center space-y-3">
            <span class="px-2.5 py-1 rounded-full bg-royal-50 text-royal-700 text-[11px] font-bold">Scan QRIS</span>
            <img src="{{ $setting->qris_url }}" alt="QRIS SIP Surat" class="max-h-64 mx-auto rounded-xl border border-slate-200" />
            <p class="text-sm font-bold text-slate-900">{{ $setting->qris_merchant_name ?: 'SIP Surat' }}</p>
            @if ($setting->qris_nmid)
              <p class="text-xs font-mono text-slate-500">NMID: {{ $setting->qris_nmid }}</p>
            @endif
          </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 text-xs sm:text-sm">
          <h3 class="font-display font-bold text-sm text-slate-900">Rekening &amp; E-Wallet Resmi</h3>

          @if ($setting->bank_account_number)
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
              <p class="text-[11px] font-bold text-slate-500 uppercase">{{ $setting->bank_name ?: 'Transfer Bank' }}</p>
              <p class="font-mono font-bold text-base text-slate-900 mt-0.5">{{ $setting->bank_account_number }}</p>
              <p class="text-xs text-slate-600">a.n. {{ $setting->bank_account_name ?: '-' }}</p>
            </div>
          @endif

          @if ($setting->ewallet_number)
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
              <p class="text-[11px] font-bold text-slate-500 uppercase">{{ $setting->ewallet_name ?: 'E-Wallet' }}</p>
              <p class="font-mono font-bold text-base text-slate-900 mt-0.5">{{ $setting->ewallet_number }}</p>
              <p class="text-xs text-slate-600">a.n. {{ $setting->ewallet_account_name ?: '-' }}</p>
            </div>
          @endif

          @if ($setting->other_method_info)
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 whitespace-pre-line">
              {{ $setting->other_method_info }}
            </div>
          @endif

          @if (!$setting->qris_url && !$setting->bank_account_number && !$setting->ewallet_number && !$setting->other_method_info)
            <p class="text-xs text-slate-500">Super Admin belum menambahkan QRIS atau rekening tujuan. Hubungi {{ $setting->verification_email ?: 'pengelola SIP Surat' }}.</p>
          @endif
        </div>
      </div>
    </div>

    <!-- Riwayat Pembayaran Sekolah -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
      <h3 class="font-display font-bold text-base sm:text-lg text-slate-900">Riwayat Pembayaran {{ $school->name }}</h3>
      <div class="overflow-x-auto border border-slate-200 rounded-xl">
        <table class="w-full text-left border-collapse text-xs sm:text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
              <th class="py-3 px-4">Invoice</th>
              <th class="py-3 px-4">Paket &amp; Siklus</th>
              <th class="py-3 px-4">Nominal</th>
              <th class="py-3 px-4">Metode</th>
              <th class="py-3 px-4">Email</th>
              <th class="py-3 px-4">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($payments as $pay)
              <tr>
                <td class="py-3 px-4 font-mono text-xs font-bold text-royal-700">{{ $pay->invoice_number }}</td>
                <td class="py-3 px-4">{{ $pay->plan_name }} ({{ $pay->cycle }})</td>
                <td class="py-3 px-4 font-semibold">{{ $pay->formatted_amount }}</td>
                <td class="py-3 px-4">{{ $pay->payment_method }}</td>
                <td class="py-3 px-4">
                  @if ($pay->isEmailVerified())
                    <span class="text-xs font-semibold text-emerald-700">✓ Terverifikasi</span>
                  @else
                    <span class="text-xs font-semibold text-amber-700">Cek Email</span>
                  @endif
                </td>
                <td class="py-3 px-4">
                  @if ($pay->status === 'Disetujui')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                  @elseif ($pay->status === 'Ditolak')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                    @if ($pay->admin_note)
                      <p class="text-[11px] text-slate-500 mt-0.5">{{ $pay->admin_note }}</p>
                    @endif
                  @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Menunggu Verifikasi</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="py-6 text-center text-slate-500 text-xs">Belum ada riwayat pembayaran.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<script>
  const planPrices = @json($prices);

  function updatePayAmount() {
    const plan = document.getElementById('pay-plan').value;
    const cycle = document.getElementById('pay-cycle').value;
    const amount = (planPrices[plan] && planPrices[plan][cycle]) ? Number(planPrices[plan][cycle]) : 0;
    document.getElementById('pay-amount-display').textContent = 'Rp ' + amount.toLocaleString('id-ID');
  }

  updatePayAmount();
</script>
@endsection