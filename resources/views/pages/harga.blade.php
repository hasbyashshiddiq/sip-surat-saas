@extends('layouts.public')

@section('title', 'Paket & Harga — SIP Surat')

@section('public_content')
  <section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="text-xs font-bold uppercase tracking-wider text-royal-600">Paket Berlangganan Khusus SMA &amp; SMK</span>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900 mt-2">
          Fleksibel Sesuai Kebutuhan Administrasi Sekolah
        </h1>
        <p class="text-slate-600 mt-2 text-sm sm:text-base">
          Pilih siklus tagihan Harian, Bulanan, atau Tahunan (hemat 20%), lalu klik pilih paket untuk melanjutkan ke halaman pendaftaran.
        </p>

        <div class="mt-6 inline-flex flex-wrap items-center justify-center gap-1 p-1.5 rounded-2xl bg-white border border-slate-200 shadow-2xs">
          <button id="btn-daily" type="button" onclick="setBillingCycle('Harian')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-600">Tagihan Harian</button>
          <button id="btn-monthly" type="button" onclick="setBillingCycle('Bulanan')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition bg-navy-800 text-white">Tagihan Bulanan</button>
          <button id="btn-yearly" type="button" onclick="setBillingCycle('Tahunan')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-600 flex items-center gap-1.5">
            <span>Tagihan Tahunan</span>
            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">Hemat 20%</span>
          </button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">
        <!-- Rintisan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-7 flex flex-col justify-between">
          <div>
            <h2 class="font-display font-bold text-xl text-slate-900">Paket Rintisan</h2>
            <div class="my-5 pb-5 border-b border-slate-100">
              <span class="text-sm font-semibold text-slate-500">Rp</span>
              <span id="price-rintisan" class="font-display font-extrabold text-3xl text-slate-900">199.000</span>
              <span id="unit-rintisan" class="text-xs text-slate-500">/bulan</span>
            </div>
            <ul class="space-y-2.5 text-sm text-slate-600">
              <li id="quota-rintisan">✓ Maksimal <strong>300 surat / bulan</strong></li>
              <li>✓ Kop surat khusus per sekolah (gambar / teks)</li>
              <li>✓ Penomoran surat otomatis &amp; cetak PDF</li>
            </ul>
          </div>
          <a id="link-rintisan" href="{{ route('register', ['plan' => 'Paket Rintisan', 'cycle' => 'Bulanan']) }}" class="mt-8 block text-center py-3 px-4 rounded-xl border-2 border-navy-800 text-navy-800 hover:bg-navy-800 hover:text-white font-semibold text-sm transition">
            Pilih Paket Rintisan
          </a>
        </div>

        <!-- Pro -->
        <div class="bg-white rounded-2xl border-2 border-royal-600 p-7 flex flex-col justify-between shadow-xl relative">
          <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-navy-800 text-white text-xs font-bold uppercase">Paling Populer</span>
          <div>
            <h2 class="font-display font-bold text-xl text-navy-800">Paket Sekolah Pro</h2>
            <div class="my-5 pb-5 border-b border-slate-100">
              <span class="text-sm font-semibold text-slate-500">Rp</span>
              <span id="price-pro" class="font-display font-extrabold text-3xl text-navy-800">399.000</span>
              <span id="unit-pro" class="text-xs text-slate-500">/bulan</span>
            </div>
            <ul class="space-y-2.5 text-sm text-slate-700">
              <li id="quota-pro">✓ <strong>Surat masuk &amp; keluar tanpa batas</strong></li>
              <li>✓ Kop surat custom + fallback otomatis</li>
              <li>✓ <strong>Validasi TTE PIN + Pemulihan Lupa PIN</strong></li>
              <li>✓ Multi-peran (Staf TU, Kepsek, Admin)</li>
            </ul>
          </div>
          <a id="link-pro" href="{{ route('register', ['plan' => 'Paket Sekolah Pro', 'cycle' => 'Bulanan']) }}" class="mt-8 block text-center py-3.5 px-4 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm shadow-md transition">
            Pilih Paket Sekolah Pro
          </a>
        </div>

        <!-- Unggulan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-7 flex flex-col justify-between">
          <div>
            <h2 class="font-display font-bold text-xl text-slate-900">Paket Sekolah Unggulan</h2>
            <div class="my-5 pb-5 border-b border-slate-100">
              <span class="text-sm font-semibold text-slate-500">Rp</span>
              <span id="price-unggulan" class="font-display font-extrabold text-3xl text-slate-900">699.000</span>
              <span id="unit-unggulan" class="text-xs text-slate-500">/bulan</span>
            </div>
            <ul class="space-y-2.5 text-sm text-slate-600">
              <li>✓ <strong>Semua fitur lengkap Paket Sekolah Pro</strong></li>
              <li>✓ Kapasitas arsip &amp; disposisi banyak jurusan</li>
              <li>✓ Pendampingan format penomoran &amp; kop dinas</li>
            </ul>
          </div>
          <a id="link-unggulan" href="{{ route('register', ['plan' => 'Paket Sekolah Unggulan', 'cycle' => 'Bulanan']) }}" class="mt-8 block text-center py-3 px-4 rounded-xl border-2 border-navy-800 text-navy-800 hover:bg-navy-800 hover:text-white font-semibold text-sm transition">
            Pilih Paket Sekolah Unggulan
          </a>
        </div>
      </div>
    </div>
  </section>

  <script>
    const PRICING = {
      Harian: { unit: '/hari', rintisan: '10.000', pro: '20.000', unggulan: '35.000', qR: '✓ Maksimal <strong>25 surat / hari</strong>', qP: '✓ <strong>Surat masuk &amp; keluar tanpa batas harian</strong>' },
      Bulanan: { unit: '/bulan', rintisan: '199.000', pro: '399.000', unggulan: '699.000', qR: '✓ Maksimal <strong>300 surat / bulan</strong>', qP: '✓ <strong>Surat masuk &amp; keluar tanpa batas</strong>' },
      Tahunan: { unit: '/tahun', rintisan: '1.908.000', pro: '3.828.000', unggulan: '6.708.000', qR: '✓ Maksimal <strong>3.600 surat / tahun</strong>', qP: '✓ <strong>Surat masuk &amp; keluar tanpa batas setahun</strong>' },
    };

    function setBillingCycle(cycle) {
      const p = PRICING[cycle];
      ['Harian', 'Bulanan', 'Tahunan'].forEach((c) => {
        const el = document.getElementById('btn-' + (c === 'Harian' ? 'daily' : c === 'Bulanan' ? 'monthly' : 'yearly'));
        el.className = c === cycle
          ? 'px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition bg-navy-800 text-white'
          : 'px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-600';
      });
      document.getElementById('price-rintisan').textContent = p.rintisan;
      document.getElementById('unit-rintisan').textContent = p.unit;
      document.getElementById('quota-rintisan').innerHTML = p.qR;

      document.getElementById('price-pro').textContent = p.pro;
      document.getElementById('unit-pro').textContent = p.unit;
      document.getElementById('quota-pro').innerHTML = p.qP;

      document.getElementById('price-unggulan').textContent = p.unggulan;
      document.getElementById('unit-unggulan').textContent = p.unit;

      const baseReg = "{{ route('register') }}";
      document.getElementById('link-rintisan').href = `${baseReg}?plan=${encodeURIComponent('Paket Rintisan')}&cycle=${cycle}`;
      document.getElementById('link-pro').href = `${baseReg}?plan=${encodeURIComponent('Paket Sekolah Pro')}&cycle=${cycle}`;
      document.getElementById('link-unggulan').href = `${baseReg}?plan=${encodeURIComponent('Paket Sekolah Unggulan')}&cycle=${cycle}`;
    }
  </script>
@endsection