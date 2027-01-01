@extends('layouts.app')

@section('title', 'QRIS & Harga Paket — Super Admin SIP Surat')

@section('content')
@php
  $planRows = [
    ['slug' => 'rintisan', 'name' => 'Paket Rintisan', 'desc' => 'Maks. 300 surat / bulan'],
    ['slug' => 'pro', 'name' => 'Paket Sekolah Pro', 'desc' => 'Surat masuk & keluar tanpa batas'],
    ['slug' => 'unggulan', 'name' => 'Paket Sekolah Unggulan', 'desc' => 'Multi-jurusan & pendampingan dinas'],
  ];
@endphp

<div class="min-h-screen flex bg-[#F8FAFC]">
  @include('superadmin._sidebar', ['activeTab' => 'payment-settings'])

  <div class="flex-1 min-w-0 flex flex-col">
    <header class="no-print sticky top-0 z-20 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate">QRIS, Metode Pembayaran &amp; Harga Paket</h1>
      <a href="{{ route('superadmin.payments.index') }}" class="text-xs font-semibold text-royal-600 hover:underline">&larr; Daftar Pembayaran</a>
    </header>

    <div class="no-print lg:hidden bg-white border-b border-slate-200 px-4 py-2.5 flex items-center gap-2 overflow-x-auto">
      <a href="{{ route('superadmin.dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">🏫 Sekolah</a>
      <a href="{{ route('superadmin.payments.index') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">💳 Pembayaran</a>
      <a href="{{ route('superadmin.paymentSettings.edit') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-navy-800 text-white">🧾 QRIS &amp; Harga</a>
      <a href="{{ route('superadmin.users') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">👥 Pengguna</a>
    </div>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
      <form method="POST" action="{{ route('superadmin.paymentSettings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. QRIS & Email Verifikasi -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
              <h2 class="font-display font-bold text-base text-slate-900">Pengaturan QRIS &amp; Email Verifikasi</h2>
              <p class="text-xs text-slate-500 mt-0.5">QRIS dan instruksi ini otomatis tampil di halaman pembayaran Admin Sekolah.</p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Email Tujuan Notifikasi Verifikasi Pembayaran</label>
              <input type="email" name="verification_email" required value="{{ old('verification_email', $setting->verification_email) }}" placeholder="keuangan@sipsurat.sch.id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              <p class="text-[11px] text-slate-500 mt-1">Setiap ada sekolah mengirim bukti pembayaran, notifikasi dikirim ke email ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Merchant QRIS</label>
                <input type="text" name="qris_merchant_name" value="{{ old('qris_merchant_name', $setting->qris_merchant_name) }}" placeholder="SIP Surat Indonesia" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">NMID (Opsional)</label>
                <input type="text" name="qris_nmid" value="{{ old('qris_nmid', $setting->qris_nmid) }}" placeholder="ID1020000000000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono" />
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Gambar QRIS (JPG / PNG)</label>
              <input type="file" name="qris_image" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700" />
              @if ($setting->qris_image_path)
                <label class="inline-flex items-center gap-2 mt-2 text-xs text-rose-600 font-medium">
                  <input type="checkbox" name="remove_qris_image" value="1" class="rounded border-slate-300" />
                  Hapus gambar QRIS saat ini
                </label>
              @endif
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Instruksi Pembayaran untuk Sekolah</label>
              <textarea name="payment_instructions" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('payment_instructions', $setting->payment_instructions) }}</textarea>
            </div>
          </div>

          <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 flex flex-col items-center justify-center text-center space-y-3">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pratinjau QRIS Aktif</p>
            @if ($setting->qris_url)
              <div class="p-3 rounded-2xl border border-slate-200 bg-slate-50">
                <img src="{{ $setting->qris_url }}" alt="QRIS SIP Surat" class="max-h-64 w-auto rounded-xl object-contain" />
              </div>
              <p class="text-sm font-bold text-slate-900">{{ $setting->qris_merchant_name ?: 'Merchant SIP Surat' }}</p>
              @if ($setting->qris_nmid)
                <p class="text-xs font-mono text-slate-500">NMID: {{ $setting->qris_nmid }}</p>
              @endif
            @else
              <div class="w-full py-12 px-6 rounded-2xl border-2 border-dashed border-slate-200 text-slate-400 text-xs">
                Belum ada gambar QRIS diunggah.<br>Upload gambar QRIS statis di sebelah kiri.
              </div>
            @endif
          </div>
        </div>

        <!-- 2. Transfer Bank, E-Wallet & Metode Lain -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
          <div class="border-b border-slate-100 pb-3">
            <h2 class="font-display font-bold text-base text-slate-900">Metode Pembayaran Alternatif</h2>
            <p class="text-xs text-slate-500 mt-0.5">Opsional — tampilkan nomor rekening bank, e-wallet, atau instruksi pembayaran lain.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Bank</label>
              <input type="text" name="bank_name" value="{{ old('bank_name', $setting->bank_name) }}" placeholder="BCA / BRI / BJB / Mandiri" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">No. Rekening</label>
              <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $setting->bank_account_number) }}" placeholder="1234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Atas Nama Rekening</label>
              <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $setting->bank_account_name) }}" placeholder="PT / Nama Pemilik" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Nama E-Wallet</label>
              <input type="text" name="ewallet_name" value="{{ old('ewallet_name', $setting->ewallet_name) }}" placeholder="DANA / GoPay / OVO" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor E-Wallet</label>
              <input type="text" name="ewallet_number" value="{{ old('ewallet_number', $setting->ewallet_number) }}" placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Atas Nama E-Wallet</label>
              <input type="text" name="ewallet_account_name" value="{{ old('ewallet_account_name', $setting->ewallet_account_name) }}" placeholder="Nama Pemilik Akun" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
          </div>

          <div class="pt-2 border-t border-slate-100">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Info Metode Lainnya (Virtual Account / Tunai / dll.)</label>
            <textarea name="other_method_info" rows="2" placeholder="Opsional..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('other_method_info', $setting->other_method_info) }}</textarea>
          </div>
        </div>

        <!-- 3. Harga Paket -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
          <div class="border-b border-slate-100 pb-3">
            <h2 class="font-display font-bold text-base text-slate-900">Daftar Harga Paket (Rupiah)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Nilai ini menjadi acuan otomatis saat sekolah memilih paket &amp; siklus tagihan.</p>
          </div>

          <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-4">Nama Paket</th>
                  <th class="py-3 px-4">Harian (Rp)</th>
                  <th class="py-3 px-4">Bulanan (Rp)</th>
                  <th class="py-3 px-4">Tahunan — Hemat 20% (Rp)</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @foreach ($planRows as $row)
                  <tr>
                    <td class="py-3 px-4">
                      <p class="font-bold text-slate-900">{{ $row['name'] }}</p>
                      <p class="text-[11px] text-slate-500">{{ $row['desc'] }}</p>
                    </td>
                    <td class="py-3 px-4">
                      <input type="number" min="0" required name="prices[{{ $row['slug'] }}][Harian]" value="{{ old("prices.{$row['slug']}.Harian", $prices[$row['name']]['Harian']) }}" class="w-36 px-3 py-2 rounded-xl border border-slate-300 text-sm font-mono" />
                    </td>
                    <td class="py-3 px-4">
                      <input type="number" min="0" required name="prices[{{ $row['slug'] }}][Bulanan]" value="{{ old("prices.{$row['slug']}.Bulanan", $prices[$row['name']]['Bulanan']) }}" class="w-36 px-3 py-2 rounded-xl border border-slate-300 text-sm font-mono" />
                    </td>
                    <td class="py-3 px-4">
                      <input type="number" min="0" required name="prices[{{ $row['slug'] }}][Tahunan]" value="{{ old("prices.{$row['slug']}.Tahunan", $prices[$row['name']]['Tahunan']) }}" class="w-40 px-3 py-2 rounded-xl border border-slate-300 text-sm font-mono" />
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <div class="flex justify-end">
          <button type="submit" class="px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold transition">
            Simpan Pengaturan Pembayaran
          </button>
        </div>
      </form>
    </main>
  </div>
</div>
@endsection