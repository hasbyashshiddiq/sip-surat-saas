@extends('layouts.app')

@section('title', 'Edit Draf Surat — ' . $letter->nomor)

@section('content')
@php
  $currentKode = explode('/', $letter->nomor, 2)[0] ?? '421.5';
  $presetJenis = [
    ['label' => 'Permohonan PKL / Prakerin', 'kode' => '421.5'],
    ['label' => 'Surat Dispensasi Lomba', 'kode' => '421.7'],
    ['label' => 'Surat Undangan / Dinas', 'kode' => '421.3'],
    ['label' => 'Surat Keterangan Lulus / Siswa', 'kode' => '421.8'],
  ];
  $currentJenisRaw = $letter->jenis . '|' . $currentKode;
  $hasPreset = collect($presetJenis)->contains(fn ($opt) => ($opt['label'] . '|' . $opt['kode']) === $currentJenisRaw);
  $selectedJenisRaw = old('jenis_raw', $currentJenisRaw);

  $initialStudents = old('students', $letter->students->map(fn ($s) => [
    'nama' => $s->nama,
    'nisn' => $s->nisn,
    'kelas' => $s->kelas,
  ])->values()->toArray());

  $initials = collect(explode(' ', trim($user->name)))
    ->filter()
    ->take(2)
    ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
    ->implode('');

  $sidebarMenus = [
    ['page' => 'dashboard', 'label' => 'Dashboard', 'icon' => '🏠'],
    ['page' => 'buat-surat', 'label' => 'Buat Surat', 'icon' => '✍️'],
    ['page' => 'status-surat', 'label' => 'Status Surat', 'icon' => '🕒'],
    ['page' => 'validasi-tte', 'label' => 'Validasi & TTE Kepsek', 'icon' => '🛡️', 'badge' => 'PIN'],
    ['page' => 'surat-masuk', 'label' => 'Surat Masuk & Disposisi', 'icon' => '📥'],
    ['page' => 'arsip-surat', 'label' => 'Arsip Surat', 'icon' => '🗂️'],
    ['page' => 'kelola-tim', 'label' => 'Kelola Tim Sekolah', 'icon' => '👥'],
    ['page' => 'pengaturan', 'label' => 'Pengaturan & Kop Surat', 'icon' => '⚙️'],
  ];
@endphp

<div class="min-h-screen flex bg-[#F8FAFC]">
  <!-- Sidebar -->
  <aside id="edit-sidebar" class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-[#0F172A] text-slate-200 min-h-screen sticky top-0 h-screen justify-between">
    <div class="flex flex-col flex-1 overflow-y-auto">
      <div class="p-5 flex items-center gap-3 border-b border-slate-800/80">
        <div class="w-10 h-10 rounded-xl bg-royal-600 flex items-center justify-center text-white font-display font-extrabold text-lg shadow-sm">
          S
        </div>
        <div>
          <p class="font-display font-extrabold text-base text-white leading-tight">SIP Surat</p>
          <p class="text-[11px] text-slate-400">Persuratan &amp; TTE</p>
        </div>
      </div>

      <nav class="p-3.5 space-y-1 text-sm font-medium">
        @foreach ($sidebarMenus as $menu)
          <a
            href="{{ route('workspace.page', $menu['page']) }}"
            class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition {{ $menu['page'] === 'status-surat' ? 'bg-slate-800 text-white font-semibold border border-blue-500/30 shadow-sm' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
          >
            <span class="flex items-center gap-2.5">
              <span>{{ $menu['icon'] }}</span>
              <span>{{ $menu['label'] }}</span>
            </span>
            @if (!empty($menu['badge']))
              <span class="px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] font-bold">{{ $menu['badge'] }}</span>
            @endif
          </a>
        @endforeach
      </nav>
    </div>

    <div class="p-3.5 border-t border-slate-800/80">
      <div class="rounded-2xl bg-slate-800/70 border border-slate-700/80 p-3.5 space-y-1">
        <div class="flex items-center justify-between text-[10px] font-bold">
          <span class="text-blue-300 uppercase">{{ $school->level }}</span>
          <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300">{{ $school->cycle }}</span>
        </div>
        <p class="font-display font-bold text-xs text-white truncate">{{ $school->name }}</p>
        <p class="text-[11px] text-slate-400 truncate">{{ $school->plan_name }}</p>
      </div>
    </div>
  </aside>

  <!-- Konten Utama -->
  <div class="flex-1 flex flex-col min-w-0">
    <!-- Topbar -->
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <button type="button" onclick="document.getElementById('edit-sidebar').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">☰</button>
        <h1 class="font-display font-extrabold text-lg sm:text-xl text-slate-900 truncate">Edit Surat (Draf / Revisi)</h1>
        <span class="hidden sm:inline-block px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold">
          {{ $user->role }}
        </span>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div class="w-9 h-9 rounded-full bg-royal-50 border border-royal-100 text-navy-800 font-bold text-xs flex items-center justify-center">
          {{ $initials ?: 'U' }}
        </div>
        <div class="hidden sm:block text-left leading-tight">
          <p class="text-xs font-bold text-slate-900">{{ $user->name }}</p>
          <p class="text-[11px] text-slate-500">{{ $school->name }}</p>
        </div>
      </div>
    </header>

    <!-- Isi Halaman -->
    <main class="p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <a href="{{ route('workspace.page', 'status-surat') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-royal-600 hover:underline">
            &larr; Kembali ke Status Surat
          </a>
          <h2 class="font-display font-extrabold text-xl text-slate-900 mt-1">
            Perbarui Surat <span class="font-mono text-royal-600">{{ $letter->nomor }}</span>
          </h2>
          <p class="text-xs text-slate-500 mt-0.5">Edit isi surat atau daftar lampiran siswa, lalu simpan sebagai draf atau ajukan ulang ke Kepala Sekolah.</p>
        </div>
        <span class="w-fit px-3 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
          Status Saat Ini: {{ $letter->status }}
        </span>
      </div>

      <!-- Banner Catatan Revisi dari Kepala Sekolah -->
      @if (!empty($letter->catatan))
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 flex items-start gap-3">
          <span class="text-lg leading-none">⚠️</span>
          <div class="text-xs space-y-1">
            <p class="font-bold text-amber-900">Catatan Revisi / Pengembalian dari Kepala Sekolah:</p>
            <p class="text-amber-800 leading-relaxed whitespace-pre-line">{{ $letter->catatan }}</p>
          </div>
        </div>
      @endif

      <!-- Error Validasi -->
      @if ($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800 space-y-1">
          @foreach ($errors->all() as $error)
            <p>• {{ $error }}</p>
          @endforeach
        </div>
      @endif

      <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Form Edit Surat -->
        <form method="POST" action="{{ route('letters.update', $letter) }}" class="xl:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-5">
          @csrf
          @method('PUT')

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="jenis_raw" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis &amp; Kode Klasifikasi</label>
              <select
                id="jenis_raw"
                name="jenis_raw"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-royal-600"
              >
                @if (!$hasPreset)
                  <option value="{{ $currentJenisRaw }}" @selected($selectedJenisRaw === $currentJenisRaw)>
                    {{ $letter->jenis }} ({{ $currentKode }})
                  </option>
                @endif
                @foreach ($presetJenis as $opt)
                  @php $val = $opt['label'] . '|' . $opt['kode']; @endphp
                  <option value="{{ $val }}" @selected($selectedJenisRaw === $val)>
                    {{ $opt['label'] }} ({{ $opt['kode'] }})
                  </option>
                @endforeach
              </select>
            </div>

            <div>
              <label for="template_type" class="block text-xs font-semibold text-slate-700 mb-1.5">Label Template Surat</label>
              <input
                id="template_type"
                name="template_type"
                type="text"
                value="{{ old('template_type', $letter->template_type) }}"
                placeholder="Contoh: Permohonan PKL / Prakerin"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600"
              />
            </div>
          </div>

          <div>
            <label for="perihal" class="block text-xs font-semibold text-slate-700 mb-1.5">Perihal Surat</label>
            <input
              id="perihal"
              name="perihal"
              type="text"
              value="{{ old('perihal', $letter->perihal) }}"
              required
              oninput="syncPreview()"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600"
            />
          </div>

          <div>
            <label for="tujuan" class="block text-xs font-semibold text-slate-700 mb-1.5">Tujuan / Penerima Surat</label>
            <input
              id="tujuan"
              name="tujuan"
              type="text"
              value="{{ old('tujuan', $letter->tujuan) }}"
              required
              oninput="syncPreview()"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-royal-600"
            />
          </div>

          <div>
            <label for="isi" class="block text-xs font-semibold text-slate-700 mb-1.5">Isi Redaksi Surat</label>
            <textarea
              id="isi"
              name="isi"
              rows="8"
              required
              oninput="syncPreview()"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-royal-600"
            >{{ old('isi', $letter->isi) }}</textarea>
          </div>

          <!-- Lampiran Siswa Kolektif -->
          <div class="pt-4 border-t border-slate-100 space-y-3">
            <div class="flex items-center justify-between gap-2">
              <div>
                <h3 class="font-display font-bold text-sm text-slate-900">Lampiran Daftar Siswa (Opsional)</h3>
                <p class="text-[11px] text-slate-500">Isi atau ubah daftar siswa untuk surat PKL / dispensasi lomba kolektif.</p>
              </div>
              <button
                type="button"
                onclick="addStudentRow()"
                class="px-3 py-1.5 rounded-lg bg-royal-50 hover:bg-royal-100 text-royal-700 text-xs font-semibold transition shrink-0"
              >
                + Tambah Siswa
              </button>
            </div>

            <div id="students-container" class="space-y-2">
              @foreach ($initialStudents as $idx => $st)
                <div data-student-row class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-slate-50 p-2.5 rounded-xl border border-slate-200/80">
                  <input
                    type="text"
                    name="students[{{ $idx }}][nama]"
                    value="{{ $st['nama'] ?? '' }}"
                    placeholder="Nama Lengkap Siswa"
                    oninput="syncStudentPreview()"
                    class="sm:col-span-5 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-royal-600"
                  />
                  <input
                    type="text"
                    name="students[{{ $idx }}][nisn]"
                    value="{{ $st['nisn'] ?? '' }}"
                    placeholder="NISN"
                    oninput="syncStudentPreview()"
                    class="sm:col-span-3 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-mono focus:outline-none focus:ring-2 focus:ring-royal-600"
                  />
                  <input
                    type="text"
                    name="students[{{ $idx }}][kelas]"
                    value="{{ $st['kelas'] ?? '' }}"
                    placeholder="Kelas"
                    oninput="syncStudentPreview()"
                    class="sm:col-span-3 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-royal-600"
                  />
                  <button
                    type="button"
                    onclick="removeStudentRow(this)"
                    class="sm:col-span-1 py-2 px-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition"
                    title="Hapus baris"
                  >
                    ✕
                  </button>
                </div>
              @endforeach
            </div>
          </div>

          <!-- Tombol Aksi -->
          <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <a href="{{ route('workspace.page', 'status-surat') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold text-center transition">
              Batal
            </a>

            <div class="flex flex-col sm:flex-row gap-2.5">
              <button
                type="submit"
                name="status"
                value="Draf"
                class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold transition"
              >
                Simpan Perubahan (Draf)
              </button>
              <button
                type="submit"
                name="status"
                value="Menunggu TTE"
                class="px-5 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold shadow-sm transition"
              >
                Simpan &amp; Ajukan Ulang ke TTE
              </button>
            </div>
          </div>
        </form>

        <!-- Kolom Kanan: Live Preview Surat -->
        <div class="xl:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-4 sticky top-24">
          <div class="flex items-center justify-between">
            <p class="text-xs font-bold uppercase tracking-wider text-royal-600">Pratinjau Dokumen Langsung</p>
            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-[11px]">{{ $letter->nomor }}</span>
          </div>

          <div class="border border-slate-200 rounded-xl p-5 bg-white space-y-4 text-xs text-slate-800">
            <!-- Kop Surat -->
            <div class="border-b-2 border-slate-900 pb-3 text-center">
              @if ($school->kop_image_path)
                <div class="kop-banner-box">
                  <img src="{{ asset('storage/' . $school->kop_image_path) }}" alt="Kop {{ $school->name }}" class="kop-banner-img" />
                </div>
              @else
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-600">{{ $school->instansi }}</p>
                <p class="font-display font-extrabold text-sm text-slate-900 uppercase mt-0.5">{{ $school->name }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">NPSN: {{ $school->npsn ?: '-' }} • {{ $school->alamat }}</p>
              @endif
            </div>

            <!-- Metadata -->
            <div class="space-y-1">
              <p><span class="text-slate-500 inline-block w-16">Nomor</span>: <span id="prev-nomor" class="font-mono font-semibold">{{ $letter->nomor }}</span></p>
              <p><span class="text-slate-500 inline-block w-16">Perihal</span>: <strong id="prev-perihal">{{ old('perihal', $letter->perihal) }}</strong></p>
              <p><span class="text-slate-500 inline-block w-16">Kepada</span>: <span id="prev-tujuan">{{ old('tujuan', $letter->tujuan) }}</span></p>
            </div>

            <!-- Isi -->
            <div id="prev-isi" class="pt-2 border-t border-slate-100 whitespace-pre-line leading-relaxed text-slate-700">{{ old('isi', $letter->isi) }}</div>

            <!-- Lampiran Siswa -->
            <div id="prev-students-wrap" class="pt-3 border-t border-slate-100 hidden">
              <p class="font-bold text-[11px] text-slate-700 mb-1.5">Lampiran Daftar Peserta Didik:</p>
              <div class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-left text-[11px]">
                  <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                      <th class="py-1.5 px-2">No</th>
                      <th class="py-1.5 px-2">Nama</th>
                      <th class="py-1.5 px-2">NISN</th>
                      <th class="py-1.5 px-2">Kelas</th>
                    </tr>
                  </thead>
                  <tbody id="prev-students-body" class="divide-y divide-slate-100"></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

<script>
  let studentIdx = {{ count($initialStudents) }};
  const baseNomorRest = @json(explode('/', $letter->nomor, 2)[1] ?? '');

  function syncPreview() {
    document.getElementById('prev-perihal').textContent = document.getElementById('perihal').value;
    document.getElementById('prev-tujuan').textContent = document.getElementById('tujuan').value;
    document.getElementById('prev-isi').textContent = document.getElementById('isi').value;

    const jenisRaw = document.getElementById('jenis_raw').value || '';
    const parts = jenisRaw.split('|');
    const kode = parts[1] || '421.5';
    if (baseNomorRest) {
      document.getElementById('prev-nomor').textContent = `${kode}/${baseNomorRest}`;
    }
  }

  function addStudentRow() {
    const container = document.getElementById('students-container');
    const row = document.createElement('div');
    row.setAttribute('data-student-row', '');
    row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-slate-50 p-2.5 rounded-xl border border-slate-200/80';

    const idx = studentIdx++;

    const nama = document.createElement('input');
    nama.type = 'text';
    nama.name = `students[${idx}][nama]`;
    nama.placeholder = 'Nama Lengkap Siswa';
    nama.className = 'sm:col-span-5 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-royal-600';
    nama.addEventListener('input', syncStudentPreview);

    const nisn = document.createElement('input');
    nisn.type = 'text';
    nisn.name = `students[${idx}][nisn]`;
    nisn.placeholder = 'NISN';
    nisn.className = 'sm:col-span-3 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-mono focus:outline-none focus:ring-2 focus:ring-royal-600';
    nisn.addEventListener('input', syncStudentPreview);

    const kelas = document.createElement('input');
    kelas.type = 'text';
    kelas.name = `students[${idx}][kelas]`;
    kelas.placeholder = 'Kelas';
    kelas.className = 'sm:col-span-3 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-royal-600';
    kelas.addEventListener('input', syncStudentPreview);

    const del = document.createElement('button');
    del.type = 'button';
    del.textContent = '✕';
    del.title = 'Hapus baris';
    del.className = 'sm:col-span-1 py-2 px-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition';
    del.addEventListener('click', () => removeStudentRow(del));

    row.append(nama, nisn, kelas, del);
    container.appendChild(row);
    syncStudentPreview();
  }

  function removeStudentRow(btn) {
    btn.closest('[data-student-row]')?.remove();
    syncStudentPreview();
  }

  function syncStudentPreview() {
    const rows = document.querySelectorAll('#students-container [data-student-row]');
    const tbody = document.getElementById('prev-students-body');
    const wrap = document.getElementById('prev-students-wrap');
    tbody.innerHTML = '';

    let no = 1;
    rows.forEach((row) => {
      const inputs = row.querySelectorAll('input');
      const nama = (inputs[0]?.value || '').trim();
      const nisn = (inputs[1]?.value || '').trim();
      const kelas = (inputs[2]?.value || '').trim();
      if (!nama) return;

      const tr = document.createElement('tr');
      [String(no++), nama, nisn || '-', kelas || '-'].forEach((val, colIdx) => {
        const td = document.createElement('td');
        td.className = colIdx === 2 ? 'py-1.5 px-2 font-mono' : (colIdx === 1 ? 'py-1.5 px-2 font-semibold' : 'py-1.5 px-2');
        td.textContent = val;
        tr.appendChild(td);
      });
      tbody.appendChild(tr);
    });

    wrap.classList.toggle('hidden', no === 1);
  }

  document.getElementById('jenis_raw').addEventListener('change', syncPreview);
  syncPreview();
  syncStudentPreview();
</script>
@endsection