@extends('layouts.public')

@section('title', 'SIP Surat — Platform Persuratan & TTE SMA / SMK')

@section('public_content')
  <section class="py-12 md:py-20 bg-gradient-to-b from-white via-[#F8FAFC] to-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200/80 text-navy-800 text-xs sm:text-sm font-semibold">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Platform Persuratan &amp; TTE Khusus SMA / SMK
          </div>

          <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-[44px] text-slate-900 leading-[1.18] tracking-tight">
            Digitalisasi Administrasi Surat &amp; Pengesahan <span class="text-royal-600">Tanda Tangan Elektronik</span> SMA &amp; SMK
          </h1>

          <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
            Kelola penomoran surat otomatis, surat PKL/Prakerin, SKL, dispensasi lomba, kop surat resmi per sekolah, serta validasi TTE Kepala Sekolah dalam satu ruang kerja sekolah yang rapi dan aman.
          </p>

          <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-2">
            <a href="{{ route('register') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm sm:text-base shadow-md shadow-blue-600/20 transition text-center">
              Daftar Sekolah &amp; Atur Kop &rarr;
            </a>
            <a href="{{ route('login') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-white hover:bg-slate-50 text-navy-800 border border-slate-200 font-semibold text-sm sm:text-base transition text-center">
              Masuk Workspace Sekolah
            </a>
          </div>

          <!-- Navigasi Cepat ke Halaman Detail -->
          <div class="pt-5 border-t border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 gap-3 text-left">
            <a href="{{ route('pages.masalah') }}" class="p-3 rounded-xl bg-white border border-slate-200/80 hover:border-royal-500 transition">
              <p class="font-display font-bold text-xs text-navy-800">Masalah &amp; Solusi &rarr;</p>
              <p class="text-[11px] text-slate-500 mt-0.5">Bandingkan alur kerja</p>
            </a>
            <a href="{{ route('pages.fitur') }}" class="p-3 rounded-xl bg-white border border-slate-200/80 hover:border-royal-500 transition">
              <p class="font-display font-bold text-xs text-navy-800">Fitur Utama &rarr;</p>
              <p class="text-[11px] text-slate-500 mt-0.5">Modul TU &amp; Kepsek</p>
            </a>
            <a href="{{ route('pages.alur') }}" class="p-3 rounded-xl bg-white border border-slate-200/80 hover:border-royal-500 transition">
              <p class="font-display font-bold text-xs text-navy-800">Alur Kerja &rarr;</p>
              <p class="text-[11px] text-slate-500 mt-0.5">3 tahap aktivasi</p>
            </a>
            <a href="{{ route('pages.harga') }}" class="p-3 rounded-xl bg-white border border-slate-200/80 hover:border-royal-500 transition">
              <p class="font-display font-bold text-xs text-navy-800">Paket &amp; Harga &rarr;</p>
              <p class="text-[11px] text-slate-500 mt-0.5">Harian s/d Tahunan</p>
            </a>
          </div>
        </div>

        <!-- Widget Interaktif: Coba Nomor & Surat + Cek Keaslian TTE -->
        <div class="lg:col-span-6">
          <div class="relative mx-auto max-w-xl bg-white rounded-2xl border border-slate-200/90 shadow-xl p-4 sm:p-5 space-y-4">

            <!-- Switcher Tab -->
            <div class="flex gap-1.5 p-1 rounded-xl bg-slate-100 border border-slate-200/70">
              <button
                id="hero-tab-sim"
                type="button"
                onclick="switchHeroTab('sim')"
                class="flex-1 py-2.5 px-3 rounded-lg bg-white text-navy-800 shadow-sm text-xs sm:text-sm font-bold transition"
              >
                Coba Nomor &amp; Surat
              </button>
              <button
                id="hero-tab-verify"
                type="button"
                onclick="switchHeroTab('verify')"
                class="flex-1 py-2.5 px-3 rounded-lg text-slate-500 hover:text-slate-800 text-xs sm:text-sm font-semibold transition"
              >
                Cek Keaslian TTE
              </button>
            </div>

            <!-- TAB 1: SIMULATOR SURAT OTOMATIS -->
            <div id="hero-panel-sim" class="space-y-4">
              <div class="space-y-3">
                <div>
                  <label for="hero-school-input" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                    Ketik Nama Sekolah Anda
                  </label>
                  <input
                    id="hero-school-input"
                    type="text"
                    maxlength="48"
                    oninput="updateHeroPreview()"
                    placeholder="Contoh: SMKN 1 Sumedang"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition"
                  />
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                  <button type="button" data-tpl-btn="pkl" onclick="selectHeroTpl('pkl')" class="py-1.5 px-2 rounded-lg bg-royal-600 text-white text-xs font-semibold transition">PKL</button>
                  <button type="button" data-tpl-btn="dispensasi" onclick="selectHeroTpl('dispensasi')" class="py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">Dispensasi</button>
                  <button type="button" data-tpl-btn="skl" onclick="selectHeroTpl('skl')" class="py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">SKL</button>
                  <button type="button" data-tpl-btn="undangan" onclick="selectHeroTpl('undangan')" class="py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">Undangan</button>
                </div>
              </div>

              <!-- Miniatur Kertas Surat A4 -->
              <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-3 sm:p-4">
                <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
                  <div class="border-b-2 border-slate-900 pb-2 text-center space-y-0.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Dinas Pendidikan</p>
                    <p id="hero-prev-school" class="font-display font-bold text-xs sm:text-sm uppercase text-slate-900 truncate">SMK Negeri Nusantara</p>
                    <p class="text-[10px] text-slate-500">Contoh Format Kop &amp; Dokumen Resmi A4</p>
                  </div>

                  <dl class="space-y-1 text-[11px] sm:text-xs">
                    <div class="flex items-start gap-2">
                      <dt class="w-12 shrink-0 text-slate-500 font-medium">Nomor</dt>
                      <dd id="hero-prev-nomor" class="font-mono font-semibold text-navy-800 break-all">421.5/101/SMK-NEGERI/XII/2026</dd>
                    </div>
                    <div class="flex items-start gap-2">
                      <dt class="w-12 shrink-0 text-slate-500 font-medium">Perihal</dt>
                      <dd id="hero-prev-perihal" class="font-semibold text-slate-900">Permohonan Penempatan PKL</dd>
                    </div>
                    <div class="flex items-start gap-2">
                      <dt class="w-12 shrink-0 text-slate-500 font-medium">Tujuan</dt>
                      <dd id="hero-prev-tujuan" class="text-slate-700">Pimpinan / HRD Instansi Mitra</dd>
                    </div>
                  </dl>

                  <p id="hero-prev-isi" class="pt-2.5 border-t border-slate-100 text-[11px] text-slate-600 leading-relaxed">
                    Dengan hormat, kami mengajukan permohonan penempatan Praktik Kerja Lapangan bagi peserta didik kami sesuai jadwal yang telah ditetapkan.
                  </p>

                  <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                      <div class="p-1 rounded-lg bg-slate-50 border border-slate-200 shrink-0">
                        <svg class="w-8 h-8 text-slate-900" viewBox="0 0 36 36" fill="currentColor" aria-hidden="true">
                          <rect x="2" y="2" width="10" height="10" rx="1.5" />
                          <rect x="4" y="4" width="6" height="6" rx="0.5" fill="#FFFFFF" />
                          <rect x="5.5" y="5.5" width="3" height="3" />
                          <rect x="24" y="2" width="10" height="10" rx="1.5" />
                          <rect x="26" y="4" width="6" height="6" rx="0.5" fill="#FFFFFF" />
                          <rect x="27.5" y="5.5" width="3" height="3" />
                          <rect x="2" y="24" width="10" height="10" rx="1.5" />
                          <rect x="4" y="26" width="6" height="6" rx="0.5" fill="#FFFFFF" />
                          <rect x="5.5" y="27.5" width="3" height="3" />
                          <rect x="15" y="3" width="3" height="3" />
                          <rect x="19" y="7" width="3" height="3" />
                          <rect x="15" y="15" width="3" height="3" />
                          <rect x="19" y="15" width="3" height="3" />
                          <rect x="27" y="15" width="3" height="3" />
                          <rect x="15" y="24" width="3" height="3" />
                          <rect x="24" y="24" width="3" height="3" />
                          <rect x="30" y="24" width="3" height="3" />
                          <rect x="19" y="28" width="3" height="3" />
                          <rect x="24" y="31" width="3" height="3" />
                        </svg>
                      </div>
                      <div class="leading-tight">
                        <p class="text-[11px] font-bold text-slate-900">QR Verifikasi</p>
                        <p class="text-[10px] text-slate-500">Siap cetak &amp; cek asli</p>
                      </div>
                    </div>

                    <div class="text-right leading-tight">
                      <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-600 text-[10px] font-bold">✓ Sah TTE</span>
                      <p class="text-[11px] font-semibold text-slate-900 mt-1">Kepala Sekolah</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- TAB 2: CEK KEASLIAN TTE -->
            <div id="hero-panel-verify" class="hidden space-y-4">
              <form onsubmit="submitHeroVerify(event)" class="space-y-3">
                <div>
                  <label for="hero-verify-code" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                    Kode Verifikasi Surat TTE
                  </label>
                  <input
                    id="hero-verify-code"
                    type="text"
                    placeholder="Masukkan kode verifikasi pada surat"
                    class="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-mono text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition"
                  />
                </div>

                <button
                  type="submit"
                  class="w-full py-3 px-4 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs sm:text-sm font-semibold transition"
                >
                  Periksa Keaslian Dokumen &rarr;
                </button>
              </form>

              <div class="rounded-xl bg-blue-50/70 border border-blue-200/70 p-4 space-y-1.5">
                <p class="text-xs font-bold text-navy-800">Untuk Orang Tua, Instansi Mitra &amp; Dinas</p>
                <p class="text-xs text-slate-600 leading-relaxed">
                  Pastikan surat fisik atau PDF dari sekolah benar-benar telah disahkan Kepala Sekolah secara elektronik tanpa perlu login.
                </p>
              </div>

              <div class="grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 px-2 py-3">
                  <p class="text-[11px] font-bold text-slate-900">Nomor Rapi</p>
                  <p class="text-[10px] text-slate-500 mt-0.5">Otomatis berurutan</p>
                </div>
                <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 px-2 py-3">
                  <p class="text-[11px] font-bold text-slate-900">PIN Kepsek</p>
                  <p class="text-[10px] text-slate-500 mt-0.5">Pengesahan aman</p>
                </div>
                <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 px-2 py-3">
                  <p class="text-[11px] font-bold text-slate-900">Cek Publik</p>
                  <p class="text-[10px] text-slate-500 mt-0.5">Via QR / kode</p>
                </div>
              </div>
            </div>

            <!-- Footer Ringkas Kartu -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
              <span class="text-slate-500">Siap pakai untuk Tata Usaha &amp; Kepsek</span>
              <a href="{{ route('verify.letter') }}" class="font-bold text-royal-600 hover:underline shrink-0">
                Halaman Cek QR &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    const heroTemplates = {
      pkl: {
        code: '421.5',
        perihal: 'Permohonan Penempatan PKL',
        tujuan: 'Pimpinan / HRD Instansi Mitra',
        isi: 'Dengan hormat, kami mengajukan permohonan penempatan Praktik Kerja Lapangan bagi peserta didik kami sesuai jadwal yang telah ditetapkan.'
      },
      dispensasi: {
        code: '421.7',
        perihal: 'Dispensasi Lomba Kompetensi Siswa',
        tujuan: 'Wakasek Kurikulum & Guru Pengajar',
        isi: 'Memberitahukan bahwa peserta didik pada lampiran surat ini ditugaskan mewakili sekolah dan dimohonkan dispensasi kegiatan belajar.'
      },
      skl: {
        code: '421.8',
        perihal: 'Surat Keterangan Siswa Aktif / Lulus',
        tujuan: 'Panitia Seleksi / Instansi Terkait',
        isi: 'Menerangkan dengan sesungguhnya bahwa peserta didik yang bersangkutan tercatat aktif / lulus sesuai arsip resmi sekolah.'
      },
      undangan: {
        code: '421.3',
        perihal: 'Undangan Rapat Orang Tua / Wali',
        tujuan: 'Orang Tua / Wali Peserta Didik',
        isi: 'Mengharap kehadiran Bapak/Ibu pada pertemuan koordinasi program pendidikan peserta didik di aula sekolah sesuai waktu terlampir.'
      }
    };

    let activeHeroTpl = 'pkl';

    function switchHeroTab(tab) {
      const isSim = tab === 'sim';
      document.getElementById('hero-panel-sim').classList.toggle('hidden', !isSim);
      document.getElementById('hero-panel-verify').classList.toggle('hidden', isSim);

      document.getElementById('hero-tab-sim').className = isSim
        ? 'flex-1 py-2.5 px-3 rounded-lg bg-white text-navy-800 shadow-sm text-xs sm:text-sm font-bold transition'
        : 'flex-1 py-2.5 px-3 rounded-lg text-slate-500 hover:text-slate-800 text-xs sm:text-sm font-semibold transition';

      document.getElementById('hero-tab-verify').className = !isSim
        ? 'flex-1 py-2.5 px-3 rounded-lg bg-white text-navy-800 shadow-sm text-xs sm:text-sm font-bold transition'
        : 'flex-1 py-2.5 px-3 rounded-lg text-slate-500 hover:text-slate-800 text-xs sm:text-sm font-semibold transition';
    }

    function selectHeroTpl(key) {
      activeHeroTpl = key;
      document.querySelectorAll('[data-tpl-btn]').forEach((btn) => {
        const active = btn.getAttribute('data-tpl-btn') === key;
        btn.className = active
          ? 'py-1.5 px-2 rounded-lg bg-royal-600 text-white text-xs font-semibold transition'
          : 'py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition';
      });
      updateHeroPreview();
    }

    function makeSchoolSlug(name) {
      const cleaned = (name || 'SMK NEGERI NUSANTARA')
        .toUpperCase()
        .replace(/[^A-Z0-9\s]/g, '')
        .trim();
      const parts = cleaned.split(/\s+/).filter(Boolean).slice(0, 2);
      return parts.join('-') || 'SEKOLAH';
    }

    function updateHeroPreview() {
      const tpl = heroTemplates[activeHeroTpl] || heroTemplates.pkl;
      const rawName = (document.getElementById('hero-school-input').value || '').trim();
      const displayName = rawName || 'SMK Negeri Nusantara';
      const slug = makeSchoolSlug(displayName);

      document.getElementById('hero-prev-school').textContent = displayName;
      document.getElementById('hero-prev-nomor').textContent = `${tpl.code}/101/${slug}/XII/2026`;
      document.getElementById('hero-prev-perihal').textContent = tpl.perihal;
      document.getElementById('hero-prev-tujuan').textContent = tpl.tujuan;
      document.getElementById('hero-prev-isi').textContent = tpl.isi;
    }

    function submitHeroVerify(e) {
      e.preventDefault();
      const base = @json(route('verify.letter')).replace(/\/+$/, '');
      const code = (document.getElementById('hero-verify-code').value || '').trim();
      window.location.href = code ? `${base}/${encodeURIComponent(code)}` : base;
    }
  </script>
@endsection