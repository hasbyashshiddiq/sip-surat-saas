@extends('layouts.app')

@section('title', 'Workspace ' . $school->name . ' — SIP Surat')

@section('content')
@php
  $navItems = [
    ['key' => 'dashboard', 'icon' => '🏠', 'label' => 'Dashboard'],
    ['key' => 'buat-surat', 'icon' => '✍️', 'label' => 'Buat Surat'],
    ['key' => 'status-surat', 'icon' => '🕒', 'label' => 'Status Surat', 'badge' => $waitingTteCount],
    ['key' => 'validasi-tte', 'icon' => '🛡️', 'label' => 'Validasi & TTE Kepsek', 'tag' => 'PIN'],
    ['key' => 'surat-masuk', 'icon' => '📥', 'label' => 'Surat Masuk & Disposisi'],
    ['key' => 'arsip-surat', 'icon' => '🗄️', 'label' => 'Arsip Surat'],
  ];

  if ($user->role === 'Admin Sekolah') {
    $navItems[] = ['key' => 'kelola-tim', 'icon' => '👥', 'label' => 'Kelola Tim Sekolah'];
    $navItems[] = ['key' => 'pengaturan', 'icon' => '⚙️', 'label' => 'Pengaturan & Kop Surat'];
  }
@endphp

<div class="min-h-screen flex">

  <!-- SIDEBAR KIRI -->
  <aside class="no-print w-64 bg-[#0F172A] text-slate-200 hidden lg:flex lg:flex-col lg:justify-between lg:shrink-0 border-r border-slate-800">
    <div class="p-4 space-y-6">
      <a href="{{ route('landing') }}" class="flex items-center gap-3 px-1 pt-1">
        <div class="w-9 h-9 rounded-lg bg-royal-600 text-white font-display font-extrabold text-base flex items-center justify-center">S</div>
        <div>
          <p class="font-display font-bold text-white text-base leading-none">SIP Surat</p>
          <p class="text-[11px] text-slate-400 mt-1">Persuratan &amp; TTE</p>
        </div>
      </a>

      <nav class="space-y-1 text-sm font-medium">
        @foreach ($navItems as $item)
          <a
            href="{{ route('workspace.page', $item['key']) }}"
            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ $activeTab === $item['key'] ? 'bg-royal-600/20 text-white font-semibold border border-royal-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}"
          >
            <span class="flex items-center gap-3">
              <span>{{ $item['icon'] }}</span>
              <span>{{ $item['label'] }}</span>
            </span>
            @if (!empty($item['badge']))
              <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-500/20 text-amber-300">{{ $item['badge'] }}</span>
            @endif
            @if (!empty($item['tag']))
              <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-md bg-emerald-500/20 text-emerald-300">{{ $item['tag'] }}</span>
            @endif
          </a>
        @endforeach

        @if ($user->role === 'Admin Sekolah')
          <a
            href="{{ route('workspace.payments') }}"
            class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ $activeTab === 'pembayaran' ? 'bg-royal-600/20 text-white font-semibold border border-royal-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}"
          >
            <span>💳</span>
            <span>Pembayaran &amp; Paket</span>
          </a>
        @endif
      </nav>
    </div>

    <div class="p-4 border-t border-slate-800 space-y-3 bg-slate-950/60">
      <div class="rounded-xl bg-slate-800/80 border border-slate-700/80 p-3 space-y-1">
        <div class="flex items-center justify-between gap-2">
          <span class="text-[10px] font-bold uppercase tracking-wider text-royal-400">{{ $school->level }}</span>
          <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300">{{ $school->cycle }}</span>
        </div>
        <p class="text-xs font-bold text-white truncate">{{ $school->name }}</p>
        <p class="text-[11px] text-slate-400 truncate">{{ $school->plan_name }}</p>
        @if ($school->expires_at)
          <p class="text-[10px] text-slate-400">Aktif s/d {{ $school->expires_at->format('d M Y') }}</p>
        @endif
      </div>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-600/20 hover:bg-rose-600/30 border border-rose-500/30 text-rose-200 text-xs font-semibold transition">
          Keluar (Logout)
        </button>
      </form>
    </div>
  </aside>

  <!-- AREA KANAN -->
  <div class="flex-1 min-w-0 flex flex-col">

    <!-- TOP HEADER -->
    <header class="no-print sticky top-0 z-20 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate">
          {{ collect($navItems)->firstWhere('key', $activeTab)['label'] ?? 'Dashboard' }}
        </h1>
        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200/80">
          {{ $user->role }}
        </span>
      </div>

      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-royal-50 border border-royal-200 text-royal-700 font-display font-bold text-xs flex items-center justify-center">
          {{ $user->initials() }}
        </div>
        <div class="hidden sm:block leading-tight">
          <p class="text-xs sm:text-sm font-bold text-slate-900">{{ $user->name }}</p>
          <p class="text-[11px] text-slate-500">{{ $school->name }}</p>
        </div>
      </div>
    </header>

    <!-- NAVIGASI MOBILE -->
    <div class="no-print lg:hidden bg-white border-b border-slate-200 px-4 py-2.5 flex items-center gap-2 overflow-x-auto">
      @foreach ($navItems as $item)
        <a href="{{ route('workspace.page', $item['key']) }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold {{ $activeTab === $item['key'] ? 'bg-navy-800 text-white' : 'bg-slate-100 text-slate-700' }}">
          {{ $item['icon'] }} {{ $item['label'] }}
        </a>
      @endforeach
      @if ($user->role === 'Admin Sekolah')
        <a href="{{ route('workspace.payments') }}" class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold {{ $activeTab === 'pembayaran' ? 'bg-navy-800 text-white' : 'bg-slate-100 text-slate-700' }}">
          💳 Pembayaran &amp; Paket
        </a>
      @endif
    </div>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">

      <!-- 1. DASHBOARD -->
      @if ($activeTab === 'dashboard')
        <div class="rounded-2xl bg-[#0F172A] text-white px-6 py-6 sm:px-8 sm:py-7 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="space-y-1.5">
            <h2 class="font-display font-bold text-xl sm:text-2xl tracking-tight">Selamat Datang Kembali, {{ $user->name }}! 👋</h2>
            <p class="text-xs sm:text-sm text-slate-300">
              Ruang kerja <strong>{{ $school->name }}</strong> ({{ $school->level }} • NPSN {{ $school->npsn ?? '-' }}) •
              Kuota {{ $school->cycle }}: <strong>{{ $quotaLimit ? "{$usedQuota} / {$quotaLimit} Surat" : "{$usedQuota} Surat (Tanpa Batas)" }}</strong>
            </p>
          </div>
          <div class="flex flex-wrap gap-2">
            <a href="{{ route('workspace.page', 'buat-surat') }}" class="px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold">+ Buat Surat Baru</a>
            <a href="{{ route('agenda.export', 'keluar') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Export Agenda (.CSV)</a>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
          <a href="{{ route('workspace.page', 'surat-masuk') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-royal-500/50 transition">
            <p class="text-xs font-medium text-slate-500">Surat Masuk Tercatat</p>
            <p class="font-display font-bold text-2xl text-slate-900 mt-2">{{ $incomingLetters->count() }} Surat</p>
            <p class="text-xs text-slate-600 mt-2">Agenda masuk sekolah</p>
          </a>
          <a href="{{ route('workspace.page', ['page' => 'status-surat', 'status' => 'Draf']) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-royal-500/50 transition">
            <p class="text-xs font-medium text-slate-500">Draf Diproses Staf</p>
            <p class="font-display font-bold text-2xl text-slate-900 mt-2">{{ $draftCount }} Draf</p>
            <p class="text-xs text-slate-500 mt-2">Dalam penyusunan</p>
          </a>
          <a href="{{ route('workspace.page', 'validasi-tte') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-amber-500/50 transition">
            <p class="text-xs font-medium text-slate-500">Menunggu TTE Kepsek</p>
            <p class="font-display font-bold text-2xl text-slate-900 mt-2">{{ $waitingTteCount }} Dokumen</p>
            <p class="text-xs text-amber-700 mt-2">Antrean verifikasi PIN</p>
          </a>
          <a href="{{ route('workspace.page', 'arsip-surat') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-emerald-500/50 transition">
            <p class="text-xs font-medium text-slate-500">Arsip Ber-TTE Sah</p>
            <p class="font-display font-bold text-2xl text-slate-900 mt-2">{{ $totalArchive }} Surat</p>
            <p class="text-xs text-emerald-700 mt-2">✓ Tersimpan aman</p>
          </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
          <div class="flex items-center justify-between">
            <h3 class="font-display font-bold text-base sm:text-lg text-slate-900">Ringkasan Surat {{ $school->name }}</h3>
            <a href="{{ route('workspace.page', 'status-surat') }}" class="text-xs font-semibold text-royal-600 hover:underline">Lihat Semua &rarr;</a>
          </div>

          <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-4">Nomor Surat</th>
                  <th class="py-3 px-4">Perihal</th>
                  <th class="py-3 px-4">Lampiran</th>
                  <th class="py-3 px-4">Status</th>
                  <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @forelse ($allLetters as $item)
                  <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono text-xs font-semibold text-royal-700 whitespace-nowrap">{{ $item->nomor }}</td>
                    <td class="py-3 px-4 font-medium text-slate-900">{{ $item->perihal }}</td>
                    <td class="py-3 px-4 text-xs text-slate-600">{{ $item->students->count() > 0 ? $item->students->count() . ' Siswa' : '-' }}</td>
                    <td class="py-3 px-4 whitespace-nowrap">
                      @if ($item->status === 'Disahkan')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Disahkan</span>
                      @elseif ($item->status === 'Menunggu TTE')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Menunggu TTE</span>
                      @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">Draf</span>
                      @endif
                    </td>
                    <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                      @if ($item->status === 'Draf')
                        @if (in_array($user->role, ['Admin Sekolah', 'Staf Tata Usaha'], true))
                          <a href="{{ route('letters.edit', $item) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 font-semibold text-xs transition">Edit</a>
                        @endif
                        <form method="POST" action="{{ route('letters.sendTte', $item) }}" class="inline">
                          @csrf @method('PATCH')
                          <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold text-xs">Kirim TTE</button>
                        </form>
                      @elseif ($item->status === 'Menunggu TTE')
                        <a href="{{ route('workspace.page', ['page' => 'validasi-tte', 'doc' => $item->id]) }}" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs">Sahkan TTE</a>
                      @endif
                      <a href="{{ route('letters.print', $item) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs">Cetak</a>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="py-6 text-center text-slate-500 text-xs">Belum ada surat pada sekolah ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      @endif

      <!-- 2. BUAT SURAT (BANK TEMPLATE SMA/SMK + LAMPIRAN SISWA KOLEKTIF) -->
      @if ($activeTab === 'buat-surat')
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7">
          <div class="border-b border-slate-100 pb-4 mb-6">
            <h2 class="font-display font-bold text-lg sm:text-xl text-slate-900">Buat Surat Keluar Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan Bank Template SMA/SMK untuk menyusun redaksi dinas secara otomatis beserta lampiran daftar siswa.</p>
          </div>

          <form method="POST" action="{{ route('letters.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            @csrf
            <div class="lg:col-span-7 space-y-4">
              <div class="p-4 rounded-xl bg-royal-50 border border-royal-200 flex items-center justify-between">
                <div>
                  <p class="text-[11px] font-bold uppercase tracking-wider text-royal-700">Estimasi Nomor Surat Otomatis</p>
                  <p id="auto-num-display" class="font-mono font-bold text-sm text-slate-900 mt-0.5">{{ $defaultAutoNumber }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-white text-royal-700 border border-royal-200 text-xs font-semibold">Auto</span>
              </div>

              <!-- Bank Template Surat SMA/SMK -->
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                <label class="block text-xs font-bold text-slate-800">Bank Template Surat Resmi SMA / SMK</label>
                <div class="flex flex-col sm:flex-row gap-2">
                  <select id="template-picker" name="template_type" class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white">
                    <option value="Manual / Umum">Manual / Umum (Tulis Sendiri)</option>
                    <option value="Permohonan PKL / Prakerin">Template: Permohonan PKL / Prakerin</option>
                    <option value="Surat Dispensasi Lomba">Template: Surat Dispensasi Lomba / Kegiatan</option>
                    <option value="Surat Keterangan Siswa Aktif / SKL">Template: Surat Keterangan Siswa Aktif / SKL</option>
                    <option value="Surat Panggilan Orang Tua">Template: Surat Panggilan Orang Tua / Wali</option>
                  </select>
                  <button type="button" onclick="applyLetterTemplate()" class="px-4 py-2 rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-xs font-semibold shrink-0">
                    Isi Redaksi Otomatis
                  </button>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis &amp; Kode Klasifikasi</label>
                  <select id="jenis-select" name="jenis_raw" onchange="updateCreatePreview()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="Surat Tugas / PKL|421.5">Surat Tugas / PKL (421.5)</option>
                    <option value="Undangan Dinas / Komite|421.3">Undangan Dinas / Komite (421.3)</option>
                    <option value="Surat Dispensasi Lomba|421.7">Surat Dispensasi Lomba (421.7)</option>
                    <option value="Surat Keterangan / SKL|421.8">Surat Keterangan / SKL (421.8)</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Awal</label>
                  <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="Draf">Simpan sebagai Draf</option>
                    <option value="Menunggu TTE" selected>Langsung Ajukan TTE Kepsek</option>
                  </select>
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Perihal Surat</label>
                <input id="in-perihal" name="perihal" type="text" required oninput="updateCreatePreview()" placeholder="Contoh: Permohonan Penempatan PKL Kelas XI" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tujuan / Instansi</label>
                <input id="in-tujuan" name="tujuan" type="text" required oninput="updateCreatePreview()" placeholder="Contoh: HRD PT Nusantara Karya" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Isi Pokok Surat</label>
                <textarea id="in-isi" name="isi" rows="4" required oninput="updateCreatePreview()" placeholder="Tuliskan isi pokok surat atau klik 'Isi Redaksi Otomatis'..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
              </div>

              <!-- Lampiran Daftar Siswa Kolektif -->
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                  <div>
                    <p class="text-xs font-bold text-slate-800">Lampiran Daftar Siswa Kolektif (Opsional)</p>
                    <p class="text-[11px] text-slate-500">Otomatis dicetak sebagai tabel halaman ke-2 untuk surat PKL / dispensasi lomba.</p>
                  </div>
                  <button type="button" onclick="addStudentRow()" class="px-3 py-1.5 rounded-lg bg-royal-600 text-white text-xs font-semibold">+ Tambah Siswa</button>
                </div>
                <div id="students-container" class="space-y-2"></div>
              </div>

              <button type="submit" class="px-5 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm transition">
                Simpan Surat ke Database
              </button>
            </div>

            <!-- Live Pratinjau -->
            <div class="lg:col-span-5 rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-3 h-fit">
              <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pratinjau Dokumen Ber-Kop {{ $school->name }}</p>
              <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                @if ($school->kopUrl)
                  <div class="kop-banner-box border-b-2 border-slate-900 pb-3">
                    <img src="{{ $school->kopUrl }}" alt="Kop {{ $school->name }}" class="kop-banner-img" />
                  </div>
                @else
                  <div class="border-b-2 border-slate-900 pb-3 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">{{ $school->instansi }}</p>
                    <h4 class="font-display font-extrabold text-base text-slate-900 uppercase">{{ $school->name }}</h4>
                    <p class="text-[11px] text-slate-500">{{ $school->alamat }} • NPSN: {{ $school->npsn }}</p>
                  </div>
                @endif

                <div class="space-y-1 text-xs">
                  <p><span class="font-semibold text-slate-600">Nomor:</span> <span id="prev-nomor" class="font-mono font-semibold text-royal-700">{{ $defaultAutoNumber }}</span></p>
                  <p><span class="font-semibold text-slate-600">Perihal:</span> <span id="prev-perihal" class="font-semibold text-slate-900">-</span></p>
                  <p><span class="font-semibold text-slate-600">Tujuan:</span> <span id="prev-tujuan" class="text-slate-700">-</span></p>
                </div>

                <p id="prev-isi" class="pt-3 border-t border-slate-100 text-xs text-slate-600 leading-relaxed whitespace-pre-line">Isi pokok surat akan tampil di sini...</p>
              </div>
            </div>
          </form>
        </div>

        <script>
          let studentIdx = 0;
          function addStudentRow() {
            const box = document.getElementById('students-container');
            const div = document.createElement('div');
            div.className = 'grid grid-cols-12 gap-2 items-center';
            div.innerHTML = `
              <input name="students[${studentIdx}][nama]" type="text" placeholder="Nama Siswa" class="col-span-5 px-2.5 py-2 rounded-lg border border-slate-300 bg-white text-xs" />
              <input name="students[${studentIdx}][nisn]" type="text" placeholder="NISN" class="col-span-3 px-2.5 py-2 rounded-lg border border-slate-300 bg-white text-xs font-mono" />
              <input name="students[${studentIdx}][kelas]" type="text" placeholder="Kelas / Jurusan" class="col-span-3 px-2.5 py-2 rounded-lg border border-slate-300 bg-white text-xs" />
              <button type="button" onclick="this.parentElement.remove()" class="col-span-1 text-rose-600 font-bold text-xs">✕</button>
            `;
            box.appendChild(div);
            studentIdx++;
          }

          function applyLetterTemplate() {
            const tpl = document.getElementById('template-picker').value;
            const schoolName = "{{ $school->name }}";
            const presets = {
              'Permohonan PKL / Prakerin': {
                jenis: 'Surat Tugas / PKL|421.5',
                perihal: 'Permohonan Penempatan Praktik Kerja Lapangan (PKL)',
                tujuan: 'Pimpinan / HRD Instansi Mitra DUDI',
                isi: `Sehubungan dengan pelaksanaan kurikulum Merdeka dan program Praktik Kerja Lapangan (PKL) peserta didik ${schoolName} Tahun Ajaran 2026/2027, kami mengajukan permohonan penempatan praktik kerja bagi peserta didik sebagaimana tercantum pada lampiran surat ini selama periode yang telah dijadwalkan.`
              },
              'Surat Dispensasi Lomba': {
                jenis: 'Surat Dispensasi Lomba|421.7',
                perihal: 'Permohonan Dispensasi Mengikuti Lomba / Kegiatan Akademik',
                tujuan: 'Wakasek Kurikulum & Bapak/Ibu Guru Pengajar',
                isi: `Diberitahukan bahwa peserta didik ${schoolName} yang namanya tercantum pada lampiran surat ini ditugaskan untuk mewakili sekolah dalam ajang kompetisi/kegiatan resmi. Sehubungan dengan hal tersebut, kami memohonkan dispensasi tidak mengikuti kegiatan belajar mengajar pada tanggal pelaksanaan kegiatan.`
              },
              'Surat Keterangan Siswa Aktif / SKL': {
                jenis: 'Surat Keterangan / SKL|421.8',
                perihal: 'Surat Keterangan Peserta Didik Aktif',
                tujuan: 'Panitia Seleksi / Instansi Terkait',
                isi: `Kepala ${schoolName} menerangkan dengan sesungguhnya bahwa peserta didik yang namanya tercantum pada surat/lampiran ini adalah benar peserta didik aktif terdaftar pada Tahun Ajaran 2026/2027 dan berkelakuan baik.`
              },
              'Surat Panggilan Orang Tua': {
                jenis: 'Undangan Dinas / Komite|421.3',
                perihal: 'Undangan Pertemuan Orang Tua / Wali Peserta Didik',
                tujuan: 'Bapak/Ibu Orang Tua / Wali Peserta Didik',
                isi: `Dalam rangka pembinaan akademik dan koordinasi program pendidikan peserta didik ${schoolName}, kami mengharap kehadiran Bapak/Ibu Orang Tua/Wali murid di ruang Bimbingan Konseling / Aula sekolah sesuai jadwal yang ditentukan.`
              }
            };

            if (presets[tpl]) {
              document.getElementById('jenis-select').value = presets[tpl].jenis;
              document.getElementById('in-perihal').value = presets[tpl].perihal;
              document.getElementById('in-tujuan').value = presets[tpl].tujuan;
              document.getElementById('in-isi').value = presets[tpl].isi;
              updateCreatePreview();
            }
          }

          function updateCreatePreview() {
            const raw = document.getElementById('jenis-select').value;
            const code = raw.split('|')[1] || '421.5';
            const nomor = `${code}/{{ $nextSeq }}/{{ $school->shortCode() }}/XII/2026`;
            document.getElementById('auto-num-display').textContent = nomor;
            document.getElementById('prev-nomor').textContent = nomor;
            document.getElementById('prev-perihal').textContent = document.getElementById('in-perihal').value.trim() || '-';
            document.getElementById('prev-tujuan').textContent = document.getElementById('in-tujuan').value.trim() || '-';
            document.getElementById('prev-isi').textContent = document.getElementById('in-isi').value.trim() || 'Isi pokok surat akan tampil di sini...';
          }
        </script>
      @endif

      <!-- 3. STATUS SURAT -->
      @if ($activeTab === 'status-surat')
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h2 class="font-display font-bold text-lg text-slate-900">Buku Agenda &amp; Status Surat Keluar</h2>
              <p class="text-xs text-slate-500">Filter surat atau unduh rekap Buku Agenda Surat Keluar dalam format Excel/CSV.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              @foreach (['Semua', 'Draf', 'Menunggu TTE', 'Disahkan'] as $st)
                <a href="{{ route('workspace.page', ['page' => 'status-surat', 'status' => $st]) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ $statusFilter === $st ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                  {{ $st }}
                </a>
              @endforeach
              <a href="{{ route('agenda.export', 'keluar') }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                Unduh CSV
              </a>
            </div>
          </div>

          <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-4">Nomor Surat</th>
                  <th class="py-3 px-4">Perihal &amp; Template</th>
                  <th class="py-3 px-4">Tujuan</th>
                  <th class="py-3 px-4">Status</th>
                  <th class="py-3 px-4 text-right">Tindakan</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @forelse ($filteredLetters as $item)
                  <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono text-xs font-semibold text-royal-700 whitespace-nowrap">{{ $item->nomor }}</td>
                    <td class="py-3 px-4">
                      <p class="font-semibold text-slate-900">{{ $item->perihal }}</p>
                      <p class="text-[11px] text-slate-500">{{ $item->template_type }}</p>
                      @if ($item->status === 'Draf' && !empty($item->catatan))
                        <p class="text-[11px] font-semibold text-amber-700 mt-1">⚠ Catatan revisi: {{ \Illuminate\Support\Str::limit($item->catatan, 80) }}</p>
                      @endif
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-600">{{ $item->tujuan }}</td>
                    <td class="py-3 px-4 whitespace-nowrap">
                      @if ($item->status === 'Disahkan')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Disahkan</span>
                      @elseif ($item->status === 'Menunggu TTE')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Menunggu TTE</span>
                      @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">Draf</span>
                      @endif
                    </td>
                    <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                      @if ($item->status === 'Draf' && in_array($user->role, ['Admin Sekolah', 'Staf Tata Usaha'], true))
                        <a
                          href="{{ route('letters.edit', $item) }}"
                          class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 font-semibold text-xs transition"
                        >
                          Edit Surat
                        </a>
                      @endif
                      <a href="{{ route('workspace.page', ['page' => 'validasi-tte', 'doc' => $item->id]) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-royal-50 hover:bg-royal-100 text-royal-700 font-semibold text-xs transition">Panel TTE &amp; Audit</a>
                      <a href="{{ route('letters.print', $item) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">Cetak</a>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="py-6 text-center text-slate-500 text-xs">Tidak ada surat pada status ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      @endif

      <!-- 4. VALIDASI & TTE KEPSEK + JEJAK AUDIT -->
      @if ($activeTab === 'validasi-tte')
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Otorisasi Pimpinan Sekolah</span>
              <h2 class="font-display font-bold text-lg sm:text-xl text-slate-900">Validasi &amp; Pengesahan TTE Kepala Sekolah</h2>
            </div>

            <form method="GET" action="{{ route('workspace.page', 'validasi-tte') }}" class="flex items-center gap-2">
              <select name="doc" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white font-medium">
                @foreach ($allLetters as $doc)
                  <option value="{{ $doc->id }}" @selected($selectedLetter && $selectedLetter->id === $doc->id)>
                    {{ $doc->nomor }} — {{ $doc->perihal }} ({{ $doc->status }})
                  </option>
                @endforeach
              </select>
            </form>
          </div>

          @if ($selectedLetter)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
              <!-- Kiri: Pratinjau Dokumen & Lampiran -->
              <div class="lg:col-span-7 space-y-4">
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-4">
                  <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pratinjau Dokumen</span>
                    <a href="{{ route('letters.print', $selectedLetter) }}" target="_blank" class="text-xs font-semibold text-royal-600 hover:underline">Buka Halaman Cetak A4 ↗</a>
                  </div>

                  <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    @if ($school->kopUrl)
                      <div class="kop-banner-box border-b-2 border-slate-900 pb-3">
                        <img src="{{ $school->kopUrl }}" alt="Kop {{ $school->name }}" class="kop-banner-img" />
                      </div>
                    @else
                      <div class="border-b-2 border-slate-900 pb-3 text-center">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">{{ $school->instansi }}</p>
                        <h4 class="font-display font-extrabold text-base text-slate-900 uppercase">{{ $school->name }}</h4>
                        <p class="text-[11px] text-slate-500">{{ $school->alamat }} • NPSN: {{ $school->npsn }}</p>
                      </div>
                    @endif

                    <div class="space-y-1 text-xs sm:text-sm">
                      <p><span class="font-semibold text-slate-600">Nomor:</span> <span class="font-mono font-semibold">{{ $selectedLetter->nomor }}</span></p>
                      <p><span class="font-semibold text-slate-600">Perihal:</span> <span class="font-semibold">{{ $selectedLetter->perihal }}</span></p>
                      <p><span class="font-semibold text-slate-600">Tujuan:</span> {{ $selectedLetter->tujuan }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-700 leading-relaxed space-y-2">
                      <p>Dengan hormat,</p>
                      <p class="whitespace-pre-line">{{ $selectedLetter->isi }}</p>
                    </div>

                    @if ($selectedLetter->students->count() > 0)
                      <div class="pt-3 border-t border-slate-100">
                        <p class="text-xs font-bold text-slate-700 mb-1.5">Lampiran Peserta Didik ({{ $selectedLetter->students->count() }} Siswa):</p>
                        <ul class="text-xs text-slate-600 list-disc pl-5 space-y-0.5">
                          @foreach ($selectedLetter->students as $st)
                            <li>{{ $st->nama }} (NISN: {{ $st->nisn ?: '-' }} • {{ $st->kelas ?: '-' }})</li>
                          @endforeach
                        </ul>
                      </div>
                    @endif

                    @if ($selectedLetter->status === 'Disahkan')
                      <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3.5 text-xs text-emerald-900 flex items-center justify-between gap-3">
                        <div>
                          <p class="font-bold">✓ Sah dengan Tanda Tangan Elektronik (TTE)</p>
                          <p class="mt-0.5">Oleh {{ $selectedLetter->signed_by }} • {{ $selectedLetter->signed_at?->format('d M Y H:i') }} WIB</p>
                          <a href="{{ route('verify.letter', $selectedLetter->tte_hash) }}" target="_blank" class="font-mono text-[11px] text-royal-700 underline mt-0.5 inline-block">
                            Link Verifikasi Publik: {{ $selectedLetter->tte_hash }} ↗
                          </a>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-mono text-[11px] font-bold">TERVERIFIKASI</span>
                      </div>
                    @endif
                  </div>
                </div>

                <!-- Log Jejak Audit (Audit Trail) -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-3">
                  <h3 class="font-display font-bold text-xs uppercase tracking-wider text-slate-600">Jejak Audit Dokumen (Audit Trail)</h3>
                  <div class="space-y-2 text-xs">
                    @foreach ($selectedLetter->audits as $log)
                      <div class="bg-white rounded-xl border border-slate-200/80 p-3 flex items-start justify-between gap-3">
                        <div>
                          <p class="font-bold text-slate-900">{{ $log->action }}</p>
                          <p class="text-slate-600 mt-0.5">Oleh <strong>{{ $log->actor_name }}</strong> ({{ $log->actor_role }})</p>
                          @if ($log->note)
                            <p class="text-slate-500 italic mt-0.5">"{{ $log->note }}"</p>
                          @endif
                        </div>
                        <span class="text-[11px] text-slate-400 shrink-0">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>

              <!-- Kanan: Panel PIN TTE -->
              <div class="lg:col-span-5 space-y-5">
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-4">
                  <h3 class="font-display font-bold text-base text-slate-900">Tindakan &amp; Konfirmasi PIN TTE</h3>

                  @if ($user->role !== 'Kepala Sekolah')
                    <div class="rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-3 text-xs text-amber-900">
                      Anda masuk sebagai <strong>{{ $user->role }}</strong>. Hanya akun <strong>Kepala Sekolah</strong> yang berwenang mengesahkan TTE.
                    </div>
                  @endif

                  @if (session('tte_error'))
                    <div class="rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs font-semibold text-rose-800">
                      {{ session('tte_error') }}
                    </div>
                  @endif

                  <form method="POST" action="{{ route('letters.signTte', $selectedLetter) }}" class="space-y-4">
                    @csrf
                    <div>
                      <label for="catatan-tte" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Disposisi / Pengesahan</label>
                      <textarea id="catatan-tte" name="catatan" rows="2" placeholder="Catatan pimpinan (opsional)..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm">{{ $selectedLetter->catatan }}</textarea>
                    </div>

                    <div>
                      <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold text-slate-700">PIN TTE Kepala Sekolah (6 Digit)</label>
                        <button type="button" onclick="document.getElementById('reset-pin-box').classList.toggle('hidden')" class="text-xs font-semibold text-royal-600 hover:underline">
                          Lupa PIN TTE?
                        </button>
                      </div>
                      <input name="tte_pin" type="password" maxlength="6" required placeholder="Masukkan 6 digit PIN TTE" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-mono tracking-widest" />
                      <p class="text-[11px] text-slate-500 mt-1">PIN bawaan awal: <code class="font-mono font-bold">123456</code></p>
                    </div>

                    <button type="submit" @disabled($user->role !== 'Kepala Sekolah') class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-semibold text-xs sm:text-sm transition">
                      Konfirmasi &amp; Sahkan TTE
                    </button>
                  </form>

                  <form
                    method="POST"
                    action="{{ route('letters.returnTu', $selectedLetter) }}"
                    onsubmit="this.querySelector('input[name=catatan]').value = document.getElementById('catatan-tte').value.trim() || 'Dikembalikan untuk revisi redaksi.'"
                  >
                    @csrf @method('PATCH')
                    <input type="hidden" name="catatan" value="" />
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-semibold text-xs transition">
                      Kembalikan ke Staf TU untuk Revisi
                    </button>
                  </form>
                </div>

                <div id="reset-pin-box" class="hidden rounded-2xl bg-blue-50/70 border border-blue-200 p-5 space-y-3">
                  <h4 class="font-display font-bold text-sm text-navy-800">Pemulihan &amp; Reset PIN TTE</h4>
                  <form method="POST" action="{{ route('tte.resetPin') }}" class="space-y-3">
                    @csrf
                    <div>
                      <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Verifikasi (Gunakan: PULIH-TTE)</label>
                      <input name="recovery_code" type="text" required placeholder="PULIH-TTE" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-mono" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-700 mb-1">PIN TTE Baru (6 Digit Angka)</label>
                      <input name="new_pin" type="password" maxlength="6" required placeholder="654321" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-mono tracking-widest" />
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-xs font-semibold">
                      Simpan PIN TTE Baru
                    </button>
                  </form>
                </div>
              </div>
            </div>
          @endif
        </div>
      @endif

      <!-- 5. SURAT MASUK & DISPOSISI + SCAN PDF -->
      @if ($activeTab === 'surat-masuk')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 h-fit space-y-4">
            <h2 class="font-display font-bold text-base text-slate-900">Catat Surat Masuk Baru</h2>
            <form method="POST" action="{{ route('incoming.store') }}" enctype="multipart/form-data" class="space-y-3.5">
              @csrf
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Asal Instansi / Pengirim</label>
                <input name="asal" type="text" required placeholder="Contoh: Dinas Pendidikan Provinsi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Perihal Surat Masuk</label>
                <input name="perihal" type="text" required placeholder="Contoh: Edaran Akreditasi Sekolah" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tujuan Disposisi</label>
                <input name="disposisi" type="text" required placeholder="Contoh: Diteruskan ke Waka Kurikulum" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Tindak Lanjut</label>
                <select name="disposition_status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white">
                  <option value="Belum Ditindaklanjuti">Belum Ditindaklanjuti</option>
                  <option value="Diproses">Diproses</option>
                  <option value="Selesai">Selesai</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Scan PDF / Gambar (Opsional)</label>
                <input name="scan_pdf" type="file" accept=".pdf,image/*" class="block w-full text-xs text-slate-600 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700" />
              </div>
              <button type="submit" class="w-full py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs sm:text-sm font-semibold">
                Simpan Agenda Masuk
              </button>
            </form>
          </div>

          <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
              <h2 class="font-display font-bold text-base sm:text-lg text-slate-900">Agenda Surat Masuk &amp; Disposisi</h2>
              <a href="{{ route('agenda.export', 'masuk') }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                Export CSV Masuk
              </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              @forelse ($incomingLetters as $inc)
                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-2.5">
                  <div class="flex items-center justify-between text-[11px] text-slate-500">
                    <span class="font-semibold text-royal-700">{{ $inc->asal }}</span>
                    <span>{{ $inc->tanggal_terima }}</span>
                  </div>
                  <h3 class="font-display font-bold text-sm text-slate-900">{{ $inc->perihal }}</h3>
                  <p class="text-xs text-slate-600"><strong>Disposisi:</strong> {{ $inc->disposisi }}</p>

                  @if ($inc->scanUrl)
                    <a href="{{ $inc->scanUrl }}" target="_blank" class="inline-block text-xs font-semibold text-royal-600 hover:underline">📄 Lihat Scan Lampiran ↗</a>
                  @endif

                  <form method="POST" action="{{ route('incoming.status', $inc) }}" class="pt-2 border-t border-slate-200/70 flex items-center justify-between gap-2">
                    @csrf @method('PATCH')
                    <select name="disposition_status" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold">
                      <option value="Belum Ditindaklanjuti" @selected($inc->disposition_status === 'Belum Ditindaklanjuti')>Belum Ditindaklanjuti</option>
                      <option value="Diproses" @selected($inc->disposition_status === 'Diproses')>Diproses</option>
                      <option value="Selesai" @selected($inc->disposition_status === 'Selesai')>Selesai</option>
                    </select>
                    <span class="text-[11px] text-slate-400">Auto-simpan</span>
                  </form>
                </div>
              @empty
                <p class="text-xs text-slate-500">Belum ada surat masuk tercatat.</p>
              @endforelse
            </div>
          </div>
        </div>
      @endif

      <!-- 6. ARSIP SURAT -->
      @if ($activeTab === 'arsip-surat')
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="font-display font-bold text-lg text-slate-900">Arsip Surat Ber-TTE Sah ({{ $school->name }})</h2>
              <p class="text-xs text-slate-500">Klik dokumen untuk mencetak lembar resmi A4 beserta QR Verifikasi dan lampiran siswa.</p>
            </div>
            <a href="{{ route('agenda.export', 'keluar') }}" class="px-4 py-2 rounded-xl bg-navy-800 text-white text-xs font-semibold">Unduh Buku Agenda (.CSV)</a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($allLetters->where('status', 'Disahkan') as $doc)
              <a href="{{ route('letters.print', $doc) }}" target="_blank" class="rounded-2xl border border-emerald-200 bg-emerald-50/40 hover:bg-emerald-50 p-4 space-y-2 transition">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-mono text-xs font-bold text-emerald-800">{{ $doc->nomor }}</span>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white">TTE + QR</span>
                </div>
                <h3 class="font-display font-bold text-sm text-slate-900">{{ $doc->perihal }}</h3>
                <p class="text-xs text-slate-600">Tujuan: {{ $doc->tujuan }}</p>
                <p class="font-mono text-[11px] text-slate-500">Hash: {{ $doc->tte_hash }}</p>
              </a>
            @empty
              <p class="text-xs text-slate-500 col-span-full">Belum ada surat yang disahkan TTE pada workspace ini.</p>
            @endforelse
          </div>
        </div>
      @endif

      <!-- 7. KELOLA TIM INTERNAL SEKOLAH (KHUSUS ADMIN SEKOLAH) -->
      @if ($activeTab === 'kelola-tim' && $user->role === 'Admin Sekolah')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 h-fit space-y-4">
            <h2 class="font-display font-bold text-base text-slate-900">Tambah Akun Internal {{ $school->name }}</h2>
            <form method="POST" action="{{ route('team.store') }}" class="space-y-3.5">
              @csrf
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                <input name="name" type="text" required placeholder="Contoh: Drs. Budi Santoso" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login</label>
                <input name="email" type="email" required placeholder="waka@sekolah.sch.id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Peran Sistem</label>
                <select name="role" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                  <option value="Staf Tata Usaha">Staf Tata Usaha</option>
                  <option value="Kepala Sekolah">Kepala Sekolah (Otorisasi TTE)</option>
                  <option value="Admin Sekolah">Admin Sekolah</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan / Unit (Opsional)</label>
                <input name="position" type="text" placeholder="Contoh: Wakasek Bidang Hubin" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Awal</label>
                <input name="password" type="password" required minlength="6" value="password123" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>
              <button type="submit" class="w-full py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold">
                Simpan Akun Pengguna
              </button>
            </form>
          </div>

          <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-display font-bold text-base sm:text-lg text-slate-900">Daftar Akun Pengguna {{ $school->name }}</h2>
            <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl">
              @foreach ($teamMembers as $member)
                <div class="p-4 flex items-center justify-between gap-3">
                  <div>
                    <p class="font-bold text-sm text-slate-900">{{ $member->name }}</p>
                    <p class="text-xs text-slate-500">{{ $member->email }} • <strong>{{ $member->role }}</strong> ({{ $member->position }})</p>
                  </div>
                  @if ($member->id !== $user->id)
                    <form method="POST" action="{{ route('team.delete', $member) }}">
                      @csrf @method('DELETE')
                      <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">Hapus</button>
                    </form>
                  @else
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">Akun Aktif</span>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endif

      <!-- 8. PENGATURAN KOP, SPESIMEN TTD & STEMPEL (KHUSUS ADMIN SEKOLAH) -->
      @if ($activeTab === 'pengaturan' && $user->role === 'Admin Sekolah')
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 space-y-6">
          <div class="border-b border-slate-100 pb-4">
            <h2 class="font-display font-bold text-lg sm:text-xl text-slate-900">Pengaturan Kop Surat, Spesimen TTD &amp; Paket</h2>
            <p class="text-xs text-slate-500 mt-0.5">Unggah gambar kop surat, spesimen tanda tangan Kepala Sekolah, dan stempel sekolah (PNG transparan).</p>
          </div>

          <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            @csrf
            <div class="lg:col-span-7 space-y-4">
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="sm:col-span-2">
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sekolah</label>
                  <input name="name" type="text" value="{{ $school->name }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Jenjang</label>
                  <select name="level" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="SMA" @selected($school->level === 'SMA')>SMA</option>
                    <option value="SMK" @selected($school->level === 'SMK')>SMK</option>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">NPSN</label>
                  <input name="npsn" type="text" value="{{ $school->npsn }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Instansi Induk / Yayasan</label>
                  <input name="instansi" type="text" value="{{ $school->instansi }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap &amp; Kontak Sekolah</label>
                <input name="alamat" type="text" value="{{ $school->alamat }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Paket Langganan</label>
                  <select name="plan_name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="Paket Rintisan" @selected($school->plan_name === 'Paket Rintisan')>Paket Rintisan</option>
                    <option value="Paket Sekolah Pro" @selected($school->plan_name === 'Paket Sekolah Pro')>Paket Sekolah Pro</option>
                    <option value="Paket Sekolah Unggulan" @selected($school->plan_name === 'Paket Sekolah Unggulan')>Paket Sekolah Unggulan</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Siklus Tagihan</label>
                  <select name="cycle" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="Harian" @selected($school->cycle === 'Harian')>Harian</option>
                    <option value="Bulanan" @selected($school->cycle === 'Bulanan')>Bulanan</option>
                    <option value="Tahunan" @selected($school->cycle === 'Tahunan')>Tahunan (Hemat 20%)</option>
                  </select>
                </div>
              </div>

              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">1. Gambar Kop Surat Resmi</label>
                  <input name="kop_image" type="file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700" />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                  <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">2. Spesimen TTD Kepsek (PNG)</label>
                    <input name="signature_image" type="file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">3. Stempel Sekolah (PNG)</label>
                    <input name="stamp_image" type="file" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700" />
                  </div>
                </div>
              </div>

              <button type="submit" class="px-5 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs sm:text-sm font-semibold">
                Simpan Pengaturan Sekolah
              </button>
            </div>

            <!-- Pratinjau Kop, Stempel & TTD -->
            <div class="lg:col-span-5 rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-4">
              <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pratinjau Kop &amp; Spesimen Aktif</p>
              <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                @if ($school->kopUrl)
                  <div class="kop-banner-box border-b-2 border-slate-900 pb-3">
                    <img src="{{ $school->kopUrl }}" alt="Kop {{ $school->name }}" class="kop-banner-img" />
                  </div>
                @else
                  <div class="border-b-2 border-slate-900 pb-3 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">{{ $school->instansi }}</p>
                    <h4 class="font-display font-extrabold text-base text-slate-900 uppercase">{{ $school->name }}</h4>
                    <p class="text-[11px] text-slate-500">{{ $school->alamat }} • NPSN: {{ $school->npsn }}</p>
                  </div>
                @endif

                <div class="pt-2 flex items-center justify-end gap-3">
                  @if ($school->stampUrl)
                    <img src="{{ $school->stampUrl }}" alt="Stempel" class="h-16 w-auto object-contain" />
                  @endif
                  @if ($school->signatureUrl)
                    <img src="{{ $school->signatureUrl }}" alt="TTD" class="h-14 w-auto object-contain" />
                  @endif
                </div>
              </div>
            </div>
          </form>
        </div>
      @endif

    </main>
  </div>
</div>
@endsection