@extends('layouts.app')

@section('title', 'Cetak Surat ' . $letter->nomor)

@section('content')
<style>
  @media print {
    .page-break { page-break-before: always; }
  }
</style>

<div class="min-h-screen bg-slate-100 py-8 px-4">
  <div class="no-print max-w-3xl mx-auto mb-4 flex items-center justify-between">
    <a href="{{ route('workspace.page', 'arsip-surat') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700">
      &larr; Kembali ke Workspace
    </a>
    <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-navy-800 text-white text-xs font-semibold shadow-sm">
      Cetak / Simpan PDF
    </button>
  </div>

  <!-- HALAMAN 1: SURAT UTAMA -->
  <div class="max-w-3xl mx-auto bg-white border border-slate-200 shadow-lg p-10 sm:p-14 space-y-6">
    @if ($school->kopUrl)
      <div class="kop-banner-box border-b-2 border-slate-900 pb-4">
        <img src="{{ $school->kopUrl }}" alt="Kop {{ $school->name }}" class="kop-banner-img" />
      </div>
    @else
      <div class="border-b-2 border-slate-900 pb-4 text-center">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-700">{{ $school->instansi }}</p>
        <h1 class="font-display font-extrabold text-xl text-slate-900 uppercase mt-0.5">{{ $school->name }}</h1>
        <p class="text-xs text-slate-600 mt-1">{{ $school->alamat }} • NPSN: {{ $school->npsn }}</p>
      </div>
    @endif

    <div class="flex justify-between text-xs sm:text-sm pt-2">
      <div class="space-y-1">
        <p><span class="inline-block w-20 font-semibold">Nomor</span>: {{ $letter->nomor }}</p>
        <p><span class="inline-block w-20 font-semibold">Lampiran</span>: {{ $letter->students->count() > 0 ? '1 (Satu) Berkas' : '-' }}</p>
        <p><span class="inline-block w-20 font-semibold">Perihal</span>: <strong>{{ $letter->perihal }}</strong></p>
      </div>
      <div class="text-right text-slate-600">
        <p>{{ $letter->created_at->format('d F Y') }}</p>
      </div>
    </div>

    <div class="text-xs sm:text-sm pt-2">
      <p>Kepada Yth.</p>
      <p class="font-semibold">{{ $letter->tujuan }}</p>
      <p>di Tempat</p>
    </div>

    <div class="text-xs sm:text-sm leading-relaxed space-y-3 text-slate-800 pt-2">
      <p>Dengan hormat,</p>
      <p class="whitespace-pre-line">{{ $letter->isi }}</p>
      <p>Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>
    </div>

    <!-- BLOK TANDA TANGAN, STEMPEL & QR VERIFIKASI -->
    <div class="pt-8 flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6">
      @if ($letter->status === 'Disahkan' && $letter->tte_hash)
        <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50/70">
          <div id="qrcode-box" class="bg-white p-1.5 rounded-lg border border-slate-200"></div>
          <div class="text-[11px] leading-snug text-slate-600">
            <p class="font-bold text-slate-900">Dokumen Sah TTE</p>
            <p class="font-mono text-emerald-700 font-semibold">{{ $letter->tte_hash }}</p>
            <p>Pindai QR untuk cek keaslian</p>
          </div>
        </div>
      @else
        <div></div>
      @endif

      <div class="w-72 text-xs space-y-2 relative">
        <p>Kepala {{ $school->name }},</p>

        @if ($letter->status === 'Disahkan')
          <div class="relative min-h-[84px] flex items-center">
            @if ($school->stampUrl)
              <img src="{{ $school->stampUrl }}" alt="Stempel" class="h-20 w-auto object-contain opacity-85 -mr-6 z-10" />
            @endif
            @if ($school->signatureUrl)
              <img src="{{ $school->signatureUrl }}" alt="TTD Kepsek" class="h-16 w-auto object-contain z-20" />
            @elseif (!$school->stampUrl)
              <div class="rounded-xl border border-emerald-300 bg-emerald-50/70 p-2.5 w-full">
                <p class="font-bold text-emerald-800">✓ DITANDATANGANI ELEKTRONIK</p>
                <p class="text-[11px] text-slate-600">{{ $letter->signed_at?->format('d/m/Y H:i') }} WIB</p>
              </div>
            @endif
          </div>
          <p class="font-bold underline pt-1">{{ $letter->signed_by }}</p>
        @else
          <div class="h-16 border border-dashed border-slate-300 rounded-lg flex items-center justify-center text-slate-400">
            [Belum Disahkan TTE]
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- HALAMAN 2: LAMPIRAN DAFTAR SISWA KOLEKTIF (JIKA ADA) -->
  @if ($letter->students->count() > 0)
    <div class="page-break max-w-3xl mx-auto mt-8 bg-white border border-slate-200 shadow-lg p-10 sm:p-14 space-y-5">
      <div class="border-b border-slate-300 pb-3 text-xs">
        <p class="font-bold uppercase text-slate-900">Lampiran Surat {{ $school->name }}</p>
        <p>Nomor: <span class="font-mono font-semibold">{{ $letter->nomor }}</span></p>
        <p>Perihal: {{ $letter->perihal }}</p>
      </div>

      <table class="w-full text-left border-collapse border border-slate-300 text-xs">
        <thead>
          <tr class="bg-slate-100">
            <th class="border border-slate-300 py-2 px-3 w-12">No</th>
            <th class="border border-slate-300 py-2 px-3">Nama Peserta Didik</th>
            <th class="border border-slate-300 py-2 px-3">NISN</th>
            <th class="border border-slate-300 py-2 px-3">Kelas / Kompetensi Keahlian</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($letter->students as $idx => $st)
            <tr>
              <td class="border border-slate-300 py-2 px-3 text-center">{{ $idx + 1 }}</td>
              <td class="border border-slate-300 py-2 px-3 font-semibold">{{ $st->nama }}</td>
              <td class="border border-slate-300 py-2 px-3 font-mono">{{ $st->nisn ?: '-' }}</td>
              <td class="border border-slate-300 py-2 px-3">{{ $st->kelas ?: '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

@if ($letter->status === 'Disahkan' && $letter->tte_hash)
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script>
    new QRCode(document.getElementById("qrcode-box"), {
      text: "{{ route('verify.letter', $letter->tte_hash) }}",
      width: 68,
      height: 68
    });
  </script>
@endif
@endsection