@extends('layouts.app')

@section('title', 'Daftarkan Sekolah & Kop Surat — SIP Surat')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-4 sm:p-6 lg:p-8">
  <div class="max-w-6xl w-full bg-white rounded-3xl border border-slate-200/90 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">

    <!-- Panel Kiri (Landscape Ringkasan Aktivasi & Pratinjau Kop Live) -->
    <div class="lg:col-span-5 bg-gradient-to-br from-navy-800 via-navy-800 to-royal-700 text-white p-7 sm:p-9 flex flex-col justify-between space-y-6">
      <div class="space-y-3">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-white/90 hover:text-white text-xs font-semibold">
          <span>&larr; Kembali ke Beranda</span>
        </a>
        <span class="block w-fit px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold">
          Aktivasi Workspace Multi-Sekolah
        </span>
        <h1 class="font-display font-extrabold text-2xl leading-tight">
          Daftarkan SMA / SMK &amp; Kop Surat Resmi
        </h1>
        <p class="text-xs sm:text-sm text-blue-100 leading-relaxed">
          Setiap sekolah mendapatkan ruang kerja SQLite tersendiri, penomoran otomatis, kop surat khusus, serta PIN TTE Kepala Sekolah.
        </p>
      </div>

      <!-- Pratinjau Kop Surat Langsung -->
      <div class="rounded-2xl bg-white text-slate-900 p-4 shadow-md space-y-2">
        <p class="text-[10px] font-bold uppercase tracking-wider text-royal-600">Pratinjau Kop Surat Sekolah</p>
        <div id="reg-kop-preview" class="border-b-2 border-slate-900 pb-2.5 text-center">
          <p id="prev-instansi" class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Dinas Pendidikan Provinsi</p>
          <p id="prev-school" class="font-display font-extrabold text-sm text-slate-900 uppercase mt-0.5">Nama Sekolah SMA / SMK</p>
          <p id="prev-alamat" class="text-[10px] text-slate-500 mt-0.5">Alamat &amp; Kontak Sekolah</p>
        </div>
        <p class="text-[11px] text-slate-500">Jika gambar kop diunggah, gambar tersebut otomatis menggantikan kop teks di atas.</p>
      </div>
    </div>

    <!-- Panel Kanan (Form Pendaftaran Sekolah & Akun Pengelola) -->
    <div class="lg:col-span-7 p-7 sm:p-9">
      <div class="mb-5">
        <h2 class="font-display font-extrabold text-xl sm:text-2xl text-slate-900">Formulir Registrasi Sekolah</h2>
        <p class="text-xs text-slate-500 mt-1">Lengkapi data identitas sekolah dan akun administrator pertama.</p>
      </div>

      @if ($errors->any())
        <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800 space-y-1">
          @foreach ($errors->all() as $error)
            <p>• {{ $error }}</p>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sekolah</label>
            <input name="school_name" id="in-school" type="text" value="{{ old('school_name') }}" required oninput="syncKopPreview()" placeholder="Contoh: SMKN 2 Sumedang" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Jenjang</label>
            <select name="level" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-royal-600">
              <option value="SMA" @selected(old('level') === 'SMA')>SMA</option>
              <option value="SMK" @selected(old('level', 'SMK') === 'SMK')>SMK</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">NPSN</label>
            <input name="npsn" type="text" value="{{ old('npsn') }}" required placeholder="20208410" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Instansi Induk / Yayasan</label>
            <input name="instansi" id="in-instansi" type="text" value="{{ old('instansi', 'Dinas Pendidikan Provinsi Jawa Barat') }}" required oninput="syncKopPreview()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat &amp; Kontak Sekolah</label>
          <input name="alamat" id="in-alamat" type="text" value="{{ old('alamat') }}" required oninput="syncKopPreview()" placeholder="Jl. Raya ... • Telp. (0261) ..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Paket Langganan</label>
            <select name="plan_name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-royal-600">
              <option value="Paket Rintisan" @selected(old('plan_name', $selectedPlan) === 'Paket Rintisan')>Paket Rintisan</option>
              <option value="Paket Sekolah Pro" @selected(old('plan_name', $selectedPlan) === 'Paket Sekolah Pro')>Paket Sekolah Pro</option>
              <option value="Paket Sekolah Unggulan" @selected(old('plan_name', $selectedPlan) === 'Paket Sekolah Unggulan')>Paket Sekolah Unggulan</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Siklus Tagihan</label>
            <select name="cycle" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-royal-600">
              <option value="Harian" @selected(old('cycle', $selectedCycle) === 'Harian')>Harian</option>
              <option value="Bulanan" @selected(old('cycle', $selectedCycle) === 'Bulanan')>Bulanan</option>
              <option value="Tahunan" @selected(old('cycle', $selectedCycle) === 'Tahunan')>Tahunan</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Gambar Kop (Opsional)</label>
            <input name="kop_image" type="file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700" />
          </div>
        </div>

        <div class="pt-2 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Penanggung Jawab</label>
            <input name="name" type="text" value="{{ old('name') }}" required placeholder="Nama Lengkap" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Peran Akun</label>
            <select name="role" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-royal-600">
              <option value="Staf Tata Usaha">Staf Tata Usaha</option>
              <option value="Kepala Sekolah">Kepala Sekolah</option>
              <option value="Admin Sekolah">Admin Sekolah</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login</label>
            <input name="email" type="email" value="{{ old('email') }}" required placeholder="tu@sekolah.sch.id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
            <input name="password" type="password" required minlength="6" placeholder="Min. 6 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Sandi</label>
            <input name="password_confirmation" type="password" required minlength="6" placeholder="Ulangi sandi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600" />
          </div>
        </div>

        <div class="pt-1 flex flex-col sm:flex-row items-center justify-between gap-3">
          <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 hover:text-royal-600">Sudah punya akun? Masuk di sini</a>
          <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm shadow-sm transition">
            Daftarkan Sekolah &amp; Masuk
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function syncKopPreview() {
    document.getElementById('prev-school').textContent = document.getElementById('in-school').value.trim() || 'Nama Sekolah SMA / SMK';
    document.getElementById('prev-instansi').textContent = document.getElementById('in-instansi').value.trim() || 'Dinas Pendidikan Provinsi';
    document.getElementById('prev-alamat').textContent = document.getElementById('in-alamat').value.trim() || 'Alamat & Kontak Sekolah';
  }
</script>
@endsection