@extends('layouts.app')

@section('title', 'Verifikasi Email Pembayaran — SIP Surat')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-7 text-center space-y-4">
    @if ($state === 'success')
      <div class="w-12 h-12 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl font-bold">✓</div>
      <h1 class="font-display font-bold text-xl text-slate-900">Email Pembayaran Terverifikasi</h1>
      <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
        Terima kasih. Konfirmasi email untuk invoice <strong class="font-mono">{{ $payment->invoice_number }}</strong> ({{ $payment->school?->name }}) sudah diterima. Super Admin akan segera memverifikasi bukti pembayaran dan mengaktifkan paket Anda.
      </p>
    @elseif ($state === 'already')
      <div class="w-12 h-12 mx-auto rounded-full bg-royal-100 text-royal-700 flex items-center justify-center text-2xl font-bold">i</div>
      <h1 class="font-display font-bold text-xl text-slate-900">Sudah Pernah Diverifikasi</h1>
      <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
        Email untuk invoice <strong class="font-mono">{{ $payment->invoice_number }}</strong> sudah terverifikasi sebelumnya. Status saat ini: <strong>{{ $payment->status }}</strong>.
      </p>
    @else
      <div class="w-12 h-12 mx-auto rounded-full bg-rose-100 text-rose-700 flex items-center justify-center text-2xl font-bold">✕</div>
      <h1 class="font-display font-bold text-xl text-slate-900">Tautan Tidak Valid</h1>
      <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
        Tautan verifikasi pembayaran tidak ditemukan atau sudah tidak berlaku. Silakan minta kirim ulang email dari dashboard.
      </p>
    @endif

    <div class="pt-2">
      <a href="{{ route('login') }}" class="inline-block px-5 py-2.5 rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-xs sm:text-sm font-semibold">
        Masuk ke SIP Surat
      </a>
    </div>
  </div>
</div>
@endsection