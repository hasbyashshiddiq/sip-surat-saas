@extends('layouts.public')

@section('title', 'Verifikasi Keaslian TTE — SIP Surat')

@section('public_content')
  <section class="py-12 md:py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-8">
      <div class="text-center space-y-2">
        <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase">Portal Validasi Publik</span>
        <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900">Verifikasi Keaslian Tanda Tangan Elektronik</h1>
        <p class="text-xs sm:text-sm text-slate-600">Masukkan 16 karakter Kode Verifikasi TTE yang tertera pada lembar cetak surat atau pindai QR Code dokumen.</p>
      </div>

      <form method="GET" action="{{ route('verify.letter') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row gap-3">
        <input
          name="kode"
          type="text"
          value="{{ $queryHash }}"
          placeholder="Contoh: 8F4A2C91E0B74D12"
          required
          class="flex-1 px-4 py-3 rounded-xl border border-slate-300 font-mono text-sm uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-royal-600"
        />
        <button type="submit" class="px-6 py-3 rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm transition">
          Periksa Dokumen
        </button>
      </form>

      @if ($searched)
        @if ($letter)
          <div class="bg-white rounded-2xl border-2 border-emerald-500 p-6 sm:p-8 shadow-md space-y-5">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-4">
              <div>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">✓ DOKUMEN ASLI &amp; TERVERIFIKASI</span>
                <h2 class="font-display font-extrabold text-xl text-slate-900 mt-2">{{ $letter->school->name }}</h2>
                <p class="text-xs text-slate-500">{{ $letter->school->instansi }} • NPSN: {{ $letter->school->npsn }}</p>
              </div>
              <div class="text-right font-mono text-xs text-slate-600">
                <p>ID TTE</p>
                <p class="font-bold text-emerald-700">{{ $letter->tte_hash }}</p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
              <div>
                <p class="text-slate-500">Nomor Surat</p>
                <p class="font-mono font-bold text-slate-900">{{ $letter->nomor }}</p>
              </div>
              <div>
                <p class="text-slate-500">Jenis Surat</p>
                <p class="font-semibold text-slate-900">{{ $letter->jenis }}</p>
              </div>
              <div>
                <p class="text-slate-500">Perihal</p>
                <p class="font-semibold text-slate-900">{{ $letter->perihal }}</p>
              </div>
              <div>
                <p class="text-slate-500">Tujuan / Penerima</p>
                <p class="font-semibold text-slate-900">{{ $letter->tujuan }}</p>
              </div>
              <div>
                <p class="text-slate-500">Disahkan Oleh</p>
                <p class="font-bold text-slate-900">{{ $letter->signed_by }}</p>
              </div>
              <div>
                <p class="text-slate-500">Waktu Pengesahan TTE</p>
                <p class="font-semibold text-slate-900">{{ $letter->signed_at?->format('d F Y, H:i') }} WIB</p>
              </div>
            </div>

            @if ($letter->students->count() > 0)
              <div class="pt-3 border-t border-slate-100">
                <p class="text-xs font-bold text-slate-700 mb-2">Daftar Peserta Didik Tercantum ({{ $letter->students->count() }} Siswa):</p>
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                  <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200">
                      <tr>
                        <th class="py-2 px-3">No</th>
                        <th class="py-2 px-3">Nama Siswa</th>
                        <th class="py-2 px-3">NISN</th>
                        <th class="py-2 px-3">Kelas</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                      @foreach ($letter->students as $i => $st)
                        <tr>
                          <td class="py-2 px-3">{{ $i + 1 }}</td>
                          <td class="py-2 px-3 font-semibold">{{ $st->nama }}</td>
                          <td class="py-2 px-3 font-mono">{{ $st->nisn ?: '-' }}</td>
                          <td class="py-2 px-3">{{ $st->kelas ?: '-' }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            @endif
          </div>
        @else
          <div class="rounded-2xl bg-rose-50 border border-rose-200 p-6 text-center space-y-1">
            <p class="font-display font-bold text-base text-rose-800">✕ Kode Verifikasi Tidak Ditemukan</p>
            <p class="text-xs text-rose-700">Kode <code>{{ $queryHash }}</code> tidak terdaftar pada arsip dokumen TTE sah di sistem kami.</p>
          </div>
        @endif
      @endif
    </div>
  </section>
@endsection