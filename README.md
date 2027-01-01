<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0B1120,50:1E3A8A,100:1D4ED8&height=230&section=header&text=SIP%20Surat&fontSize=64&fontColor=FFFFFF&fontAlignY=38&desc=Portal%20Multi-Sekolah%20%E2%80%A2%20Persuratan%20Digital%20%26%20Validasi%20TTE%20Terpadu&descSize=16&descAlignY=62&animation=fadeIn" width="100%" alt="SIP Surat — Portal Multi-Sekolah SMA / SMK" />

<p>
  <strong>Platform SaaS Manajemen Persuratan Resmi &amp; Validasi Tanda Tangan Elektronik (TTE) Berbasis Multi-Tenant</strong><br/>
  Dirancang untuk modernisasi tata kelola administrasi surat masuk, surat keluar, kop surat resmi, penomoran otomatis, pengesahan TTE berbasis PIN, dan verifikasi keaslian dokumen melalui kode QR bagi institusi SMA dan SMK.
</p>

<p>
  <a href="http://sipsuratsaas.ct.ws"><img src="https://img.shields.io/badge/LIVE_DEMO-sipsuratsaas.ct.ws-1D4ED8?style=for-the-badge&logo=googlechrome&logoColor=white&labelColor=0F172A" alt="Live Demo" /></a>
  <a href="#panduan-evaluasi-dosen-uas"><img src="https://img.shields.io/badge/EVALUASI-UAS_2026%2F2027-0F766E?style=for-the-badge&labelColor=0F172A" alt="UAS 2026/2027" /></a>
  <a href="#tim-pengembang--identitas-akademik"><img src="https://img.shields.io/badge/KELOMPOK_2-INFORMATIKA_5B-334155?style=for-the-badge&labelColor=0F172A" alt="Kelompok 2" /></a>
</p>

<p>
  <img src="https://img.shields.io/badge/Laravel-13.45.0-FF2D20?style=flat-square&logo=laravel&logoColor=white&labelColor=0F172A" alt="Laravel 13.45.0" />
  <img src="https://img.shields.io/badge/PHP-8.4.29-777BB4?style=flat-square&logo=php&logoColor=white&labelColor=0F172A" alt="PHP 8.4.29" />
  <img src="https://img.shields.io/badge/Frontend-Blade_%7C_Tailwind_%7C_Vite-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white&labelColor=0F172A" alt="Frontend Stack" />
  <img src="https://img.shields.io/badge/Data_Layer-SQLite_%7C_MySQL_Ready-2563EB?style=flat-square&logo=sqlite&logoColor=white&labelColor=0F172A" alt="Data Layer" />
  <img src="https://img.shields.io/badge/Architecture-Multi--Tenant_SaaS-475569?style=flat-square&labelColor=0F172A" alt="Multi-Tenant SaaS" />
  <img src="https://img.shields.io/badge/Deployment-Production_Active-10B981?style=flat-square&labelColor=0F172A" alt="Production Active" />
</p>

<p>
  <a href="#ringkasan-eksekutif">Ringkasan</a> &bull;
  <a href="#latar-belakang--solusi">Masalah &amp; Solusi</a> &bull;
  <a href="#kapabilitas-platform">Kapabilitas</a> &bull;
  <a href="#arsitektur-sistem--diagram-teknis">Arsitektur</a> &bull;
  <a href="#matriks-hak-akses-rbac">RBAC</a> &bull;
  <a href="#keputusan-rekayasa-adr">ADR</a> &bull;
  <a href="#keamanan--hardening-produksi">Keamanan</a> &bull;
  <a href="#instalasi--menjalankan-di-lokal">Instalasi</a> &bull;
  <a href="#panduan-evaluasi-dosen-uas">Panduan UAS</a> &bull;
  <a href="#tim-pengembang--identitas-akademik">Tim</a>
</p>

</div>

---

## Ringkasan Eksekutif

> [!NOTE]
> Repositori ini merupakan artefak resmi proyek **Ujian Akhir Semester (UAS)** mata kuliah **Pemrograman Berbasis Web** (Program Studi Teknik Informatika, Universitas Sebelas April) yang dikolaborasikan secara langsung dengan dosen pengampu, **Irfan Fadil, M.Kom**, serta telah dipublikasikan secara aktif di **[http://sipsuratsaas.ct.ws](http://sipsuratsaas.ct.ws)**.

**SIP Surat** adalah aplikasi web *multi-tenant* yang menyatukan seluruh siklus persuratan resmi sekolah menengah atas/kejuruan (SMA/SMK) dalam satu platform terintegrasi. Setiap institusi yang terdaftar memperoleh ruang kerja terpisah secara logis—mencakup identitas dan kop surat resmi, tata kelola surat masuk/keluar, penomoran otomatis, mekanisme pengesahan Tanda Tangan Elektronik (TTE) berbasis PIN oleh Kepala Sekolah, hingga verifikasi keaslian dokumen publik melalui pemindaian kode QR.

<table>
  <tr>
    <td width="25%" align="center">
      <h3>Multi-Tenant</h3>
      <p>Isolasi ruang kerja per sekolah dengan alur pendaftaran mandiri SMA/SMK baru.</p>
    </td>
    <td width="25%" align="center">
      <h3>Laravel 13.45</h3>
      <p>Dibangun di atas arsitektur MVC modern dengan runtime <strong>PHP 8.4.29</strong>.</p>
    </td>
    <td width="25%" align="center">
      <h3>TTE + Kode QR</h3>
      <p>Pengesahan dokumen berbasis PIN Kepala Sekolah &amp; validasi keaslian publik.</p>
    </td>
    <td width="25%" align="center">
      <h3>Live Production</h3>
      <p>Terpasang dan beroperasi aktif pada infrastruktur <em>shared hosting</em>.</p>
    </td>
  </tr>
</table>

---

## Daftar Isi

| No | Bagian | Ringkasan |
| :---: | :--- | :--- |
| 01 | [Latar Belakang &amp; Solusi](#latar-belakang--solusi) | Analisis kendala persuratan manual dan pemetaan solusi rekayasa |
| 02 | [Kapabilitas Platform](#kapabilitas-platform) | Enam pilar fungsionalitas utama aplikasi SIP Surat |
| 03 | [Arsitektur Sistem &amp; Diagram Teknis](#arsitektur-sistem--diagram-teknis) | Diagram arsitektur, isolasi tenant, *sequence*, dan *state lifecycle* |
| 04 | [Matriks Hak Akses (RBAC)](#matriks-hak-akses-rbac) | Pembagian kewenangan Super Admin, Admin Sekolah, Kepsek, TU &amp; Publik |
| 05 | [Tech Stack &amp; Spesifikasi Runtime](#tech-stack--spesifikasi-runtime) | Daftar teknologi, *engine* data, dan lingkungan eksekusi |
| 06 | [Keputusan Rekayasa (ADR)](#keputusan-rekayasa-adr) | Dokumentasi keputusan arsitektur utama beserta konsekuensi teknisnya |
| 07 | [Model Data Konseptual &amp; Environment](#model-data-konseptual--environment) | Gambaran entitas inti &amp; referensi kunci `.env` produksi |
| 08 | [Keamanan &amp; Hardening Produksi](#keamanan--hardening-produksi) | Postur keamanan, proteksi kredensial, dan *checklist* rilis |
| 09 | [Struktur Repositori &amp; Deployment](#struktur-repositori--deployment) | Tata letak kode sumber lokal dan pemisahan direktori di server |
| 10 | [Instalasi &amp; Menjalankan di Lokal](#instalasi--menjalankan-di-lokal) | Panduan langkah demi langkah (SQLite, MySQL, dan *troubleshooting*) |
| 11 | [Panduan Evaluasi Dosen (UAS)](#panduan-evaluasi-dosen-uas) | Skenario *smoke test* cepat untuk keperluan penilaian akademik |
| 12 | [Batasan Sistem &amp; Roadmap Pengembangan](#batasan-sistem--roadmap-pengembangan) | Refleksi keterbatasan versi rilis saat ini dan rencana iterasi |
| 13 | [Standar Kolaborasi &amp; Commit](#standar-kolaborasi--commit) | Konvensi *version control* dan alur kontribusi tim |
| 14 | [Tim Pengembang &amp; Identitas Akademik](#tim-pengembang--identitas-akademik) | Profil mata kuliah, dosen pengampu, dan anggota Kelompok 2 |

---

## Latar Belakang & Solusi

Pengelolaan persuratan resmi di lingkungan sekolah umumnya masih mengandalkan buku agenda fisik, penomoran manual, serta tanda tangan basah yang mengharuskan kehadiran fisik Kepala Sekolah. Pendekatan tersebut menimbulkan hambatan operasional, risiko duplikasi nomor, dan menyulitkan penerima untuk memastikan keaslian dokumen.

| Permasalahan Konvensional | Solusi pada SIP Surat | Dampak Operasional |
| :--- | :--- | :--- |
| Penomoran surat rentan ganda atau terlewat di buku agenda fisik | Agenda surat masuk/keluar terdigitalisasi dengan penomoran otomatis | Konsistensi arsip dan penelusuran riwayat lebih cepat |
| Pengesahan tertunda ketika Kepala Sekolah sedang dinas luar | Pengesahan TTE berbasis PIN melalui antarmuka web | Waktu penerbitan surat resmi lebih ringkas |
| Dokumen cetak mudah dipalsukan tanpa sarana verifikasi cepat | Verifikasi keaslian dokumen melalui kode QR | Meningkatkan kepercayaan pihak penerima/publik |
| Setiap sekolah membutuhkan aplikasi &amp; server terpisah | Arsitektur *multi-tenant* dengan ruang kerja terpisah per sekolah | Efisiensi biaya pemeliharaan dan kemudahan onboarding |
| Konfigurasi awal rumit pada sekolah dengan infrastruktur terbatas | Antarmuka web responsif berbasis *cloud* + dukungan SQLite ringan | Dapat diakses langsung lewat peramban lintas perangkat |

---

## Kapabilitas Platform

<table>
  <tr>
    <td width="50%" valign="top">
      <h3>01. Multi-Tenant &amp; Onboarding Mandiri</h3>
      <p>Satu instalasi melayani banyak institusi SMA/SMK dengan ruang kerja yang terisolasi per sekolah. Sekolah baru dapat melakukan registrasi mandiri langsung melalui tautan <strong>Daftarkan SMA / SMK Baru</strong> pada halaman autentikasi.</p>
    </td>
    <td width="50%" valign="top">
      <h3>02. Agenda &amp; Penomoran Otomatis</h3>
      <p>Manajemen siklus surat masuk dan surat keluar dalam satu pusat kendali. Sistem membantu standarisasi penomoran surat secara otomatis agar terhindar dari benturan nomor dan memudahkan pengarsipan jangka panjang.</p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <h3>03. Pengesahan TTE Berbasis PIN</h3>
      <p>Otorisasi penerbitan dokumen resmi dilakukan oleh Kepala Sekolah menggunakan mekanisme Tanda Tangan Elektronik berbasis PIN keamanan sebagai lapis validasi tambahan sebelum surat berstatus sah.</p>
    </td>
    <td width="50%" valign="top">
      <h3>04. Verifikasi Keaslian via Kode QR</h3>
      <p>Dokumen yang telah disahkan memuat kode QR verifikasi sehingga penerima, instansi tujuan, maupun publik dapat menguji keabsahan dokumen secara instan melalui pemindaian perangkat seluler.</p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <h3>05. Kop Surat &amp; Identitas Resmi Sekolah</h3>
      <p>Setiap ruang kerja sekolah mendukung pengelolaan identitas serta kop surat resmi tersendiri agar tampilan keluaran administrasi tetap sesuai dengan standar masing-masing institusi.</p>
    </td>
    <td width="50%" valign="top">
      <h3>06. Antarmuka Landscape SaaS &amp; Responsif</h3>
      <p>Halaman beranda dan login mengadopsi tata letak <em>landscape split-screen</em> minimalis bernuansa biru-navy, dilengkapi opsi <em>Ingat sesi masuk saya</em> serta widget informasi interaktif 2-tab.</p>
    </td>
  </tr>
</table>

---

## Arsitektur Sistem & Diagram Teknis

> [!TIP]
> Seluruh diagram di bawah dirender secara otomatis oleh **GitHub Mermaid** dan merepresentasikan **model arsitektur konseptual** aplikasi SIP Surat pada lingkungan produksi.

### 1. Arsitektur Aplikasi & Infrastruktur (High-Level)

```mermaid
flowchart TB
    subgraph ClientLayer["Lapisan Klien"]
        BR["Peramban Web<br/>(Desktop / Mobile)"]
        SC["Pemindai Kode QR<br/>(Penerima / Publik)"]
    end

    subgraph EdgeLayer["Document Root Publik (htdocs/)"]
        HT[".htaccess<br/>URL Rewrite Rules"]
        IDX["index.php<br/>Front Controller Entry"]
        AST["build/<br/>Aset CSS & JS Terkompilasi"]
    end

    subgraph CoreLayer["Inti Aplikasi Laravel 13 (htdocs/laravel_app/)"]
        RT["Routing Layer<br/>(routes/web.php)"]
        MW["Middleware Pipeline<br/>(Session, CSRF, Auth, Role)"]
        CT["Application Logic<br/>(Controllers & Services)"]
        VW["Presentation Layer<br/>(Blade + Tailwind CSS)"]
        STF["Storage Fallback<br/>(/storage/{path})"]
    end

    subgraph DataLayer["Persistensi & Penyimpanan"]
        ORM["Eloquent ORM"]
        DB[("Database<br/>SQLite (aktif) / MySQL (kompatibel)")]
        FS[("Filesystem Storage<br/>Unggahan, Sesi, Cache, Log")]
    end

    BR --> HT
    SC --> HT
    HT --> IDX
    BR --> AST
    IDX --> RT
    RT --> MW
    MW --> CT
    MW --> STF
    CT --> VW
    CT --> ORM
    ORM --> DB
    STF --> FS
    CT --> FS
```

### 2. Model Isolasi Multi-Tenant (Multi-Sekolah)

```mermaid
flowchart LR
    SA["Super Admin Platform<br/>Kontrol & Pemantauan Seluruh Tenant"]

    subgraph TenantA["Ruang Kerja Sekolah A"]
        A1["Admin Sekolah"]
        A2["Kepala Sekolah"]
        A3["Tata Usaha (TU)"]
        AD[("Arsip & Kop<br/>Sekolah A")]
    end

    subgraph TenantB["Ruang Kerja Sekolah B"]
        B1["Admin Sekolah"]
        B2["Kepala Sekolah"]
        B3["Tata Usaha (TU)"]
        BD[("Arsip & Kop<br/>Sekolah B")]
    end

    subgraph TenantN["Sekolah Baru (Self-Register)"]
        N1["Onboarding Tenant Baru"]
        ND[("Ruang Kerja<br/>Terisolasi")]
    end

    SA --> TenantA
    SA --> TenantB
    SA --> TenantN
    A1 --- AD
    A2 --- AD
    A3 --- AD
    B1 --- BD
    B2 --- BD
    B3 --- BD
    N1 --- ND
```

### 3. Sequence Diagram: Siklus Surat & Validasi TTE

```mermaid
sequenceDiagram
    autonumber
    actor TU as Tata Usaha (TU)
    actor KS as Kepala Sekolah
    participant APP as Aplikasi SIP Surat
    participant DB as Database (SQLite/MySQL)
    actor PB as Penerima / Publik

    TU->>APP: Input draf surat & minta penomoran otomatis
    APP->>DB: Simpan draf & catatan agenda surat
    DB-->>APP: Konfirmasi tersimpan
    APP-->>TU: Nomor surat & status menunggu pengesahan

    TU->>APP: Ajukan surat ke Kepala Sekolah
    KS->>APP: Tinjau isi surat & masukkan PIN TTE
    APP->>DB: Validasi otorisasi & PIN Kepala Sekolah

    alt PIN Valid
        DB-->>APP: Otorisasi diterima
        APP->>DB: Perbarui status sah & tautkan data kode QR
        APP-->>KS: Surat resmi berhasil disahkan (TTE + QR)
    else PIN Tidak Valid
        DB-->>APP: Otorisasi ditolak
        APP-->>KS: Tolak pengesahan & tampilkan pesan kesalahan
    end

    PB->>APP: Pindai kode QR pada dokumen surat
    APP->>DB: Periksa integritas status pengesahan dokumen
    DB-->>APP: Data validasi keaslian dokumen
    APP-->>PB: Tampilkan hasil verifikasi keaslian surat
```

### 4. State Diagram: Siklus Hidup Dokumen Surat

```mermaid
stateDiagram-v2
    [*] --> Draft : Input surat oleh TU
    Draft --> Diajukan : Kirim untuk validasi
    Diajukan --> Revisi : Perbaikan diperlukan
    Revisi --> Diajukan : Ajukan ulang
    Diajukan --> Disahkan : Validasi PIN TTE Kepsek
    Disahkan --> Terverifikasi : Kode QR diterbitkan & siap dipindai
    Terverifikasi --> Terarsip : Penyimpanan agenda resmi
    Terarsip --> [*]
```

---

## Matriks Hak Akses (RBAC)

Aplikasi menerapkan prinsip *least privilege* dengan memisahkan tanggung jawab antarperan di dalam sistem:

| Kapabilitas / Modul | Super Admin | Admin Sekolah | Kepala Sekolah | Tata Usaha (TU) | Publik / Penerima |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Memantau &amp; mengelola seluruh sekolah (tenant) | ✅ | — | — | — | — |
| Mengelola pengaturan &amp; kop surat resmi sekolah | — | ✅ | — | — | — |
| Mengelola akun pengguna internal sekolah | — | ✅ | — | — | — |
| Mengelola agenda surat masuk, keluar &amp; draf | — | — | — | ✅ | — |
| Mengesahkan surat dengan TTE berbasis PIN | — | — | ✅ | — | — |
| Mengakses halaman login &amp; pendaftaran sekolah baru | ✅ | ✅ | ✅ | ✅ | ✅ |
| Memverifikasi keaslian dokumen melalui kode QR | ✅ | ✅ | ✅ | ✅ | ✅ |

---

## Tech Stack & Spesifikasi Runtime

| Lapisan | Teknologi | Versi / Konfigurasi | Peran dalam Sistem |
| :--- | :--- | :--- | :--- |
| **Backend Framework** | Laravel | `13.45.0` | Arsitektur MVC, routing, middleware, validasi, &amp; Eloquent ORM |
| **Bahasa &amp; Runtime** | PHP | `8.4.29` | Eksekusi logika server &amp; antarmuka Blade |
| **Frontend &amp; Styling** | Blade, Tailwind CSS, Vite | Modern Build | Komponen UI responsif bergaya *landscape SaaS* |
| **Database (Default)** | SQLite | `DB_CONNECTION=sqlite` | Penyimpanan relasional ringan tanpa ketergantungan server DB eksternal |
| **Database (Opsional)** | MySQL | Kompatibel Penuh | Opsi migrasi skala besar melalui konfigurasi `.env` |
| **Session &amp; Cache** | Filesystem Driver | `file` / `sync` | Persistensi sesi, cache, dan eksekusi tugas sinkron di *shared hosting* |
| **Filesystem Publik** | Local Public Disk | `FILESYSTEM_DISK=public` | Pengelolaan berkas unggahan dengan route fallback `/storage/{path}` |
| **Produksi / Hosting** | InfinityFree | `sipsuratsaas.ct.ws` | Lingkungan *live deployment* publik untuk pengujian daring |
| **Version Control** | Git &amp; GitHub | Branch `main` | Pengelolaan versi kode, dokumentasi, &amp; kolaborasi dengan dosen |

---

## Keputusan Rekayasa (ADR)

Dokumentasi **Architecture Decision Records (ADR)** berikut merangkum keputusan teknis penting yang diambil selama perancangan dan *deployment* aplikasi beserta alasannya:

| ID | Keputusan Arsitektur | Alasan &amp; Pertimbangan Teknis | Konsekuensi / Mitigasi |
| :--- | :--- | :--- | :--- |
| **ADR-001** | **Pemisahan inti Laravel (`laravel_app/`) dari *document root* (`htdocs/`)** | Pada *shared hosting*, *document root* tidak dapat diarahkan ke sub-folder `public/`. Pemisahan ini mencegah file `.env`, `config/`, dan `database/` diakses langsung melalui URL. | Path `require` pada `htdocs/index.php` disesuaikan agar mengarah ke `./laravel_app/`. |
| **ADR-002** | **Route fallback `/storage/{path}` untuk aset unggahan** | Sebagian layanan *shared hosting* membatasi perintah `php artisan storage:link` dan pembuatan *symlink*. | Aset publik tetap dapat dilayani melalui route Laravel tanpa memerlukan hak akses *shell* penuh. |
| **ADR-003** | **Strategi database *dual-mode* (`SQLite` default, `MySQL` kompatibel)** | Ketika kredensial server MySQL eksternal di *shared hosting* mengalami kendala sinkronisasi (`1045 Access denied`), SQLite memungkinkan aplikasi tetap beroperasi stabil dengan zero-config sambil mempertahankan portabilitas penuh ke MySQL melalui Laravel migrations &amp; Eloquent. | File `database/database.sqlite` wajib dikecualikan dari repositori publik dan dicadangkan secara berkala. |
| **ADR-004** | **Driver `file` (session/cache) &amp; `sync` (queue)** | Lingkungan *shared hosting* gratis umumnya tidak menyediakan daemon Redis atau *process supervisor* untuk *background worker*. | Meniadakan ketergantungan layanan eksternal dan memastikan stabilitas *request-response* lintas halaman. |
| **ADR-005** | **Validasi TTE berbasis PIN &amp; verifikasi kode QR mandiri** | Menghindari ketergantungan biaya pada layanan OTP pihak ketiga (misalnya gateway pesan berbayar), sekaligus tetap memberikan lapis otorisasi Kepala Sekolah dan verifikasi publik. | Keamanan bergantung pada kerahasiaan PIN pengguna; pengembangan lanjut dapat ditingkatkan ke sertifikat kriptografi X.509. |

---

## Model Data Konseptual & Environment

### Gambaran Entitas Domain Konseptual

> *Catatan: Tabel berikut menggambarkan peran konseptual entitas data di dalam sistem persuratan multi-sekolah. Skema kolom presisi dapat ditinjau langsung pada direktori `database/migrations/`.*

| Entitas Konseptual | Peran Utama | Relasi Konseptual |
| :--- | :--- | :--- |
| **Sekolah / Tenant** | Menyimpan identitas sekolah, status ruang kerja, serta konfigurasi kop surat resmi | Memiliki banyak pengguna dan agenda surat |
| **Pengguna (`users`)** | Menyimpan akun login (email, kata sandi ter-hash, peran, serta keterikatan sekolah) | Terkait dengan satu ruang kerja sekolah (kecuali Super Admin) |
| **Agenda Surat** | Menyimpan catatan surat masuk dan surat keluar beserta nomor otomatis dan status dokumen | Dimiliki oleh tenant sekolah &amp; diproses oleh TU/Kepsek |
| **Validasi TTE &amp; QR** | Menandai riwayat pengesahan Kepala Sekolah dan rujukan verifikasi kode QR | Terhubung ke dokumen surat yang telah disahkan |

### Referensi Konfigurasi Environment (`.env`)

| Kunci | Contoh Nilai (Produksi Aman) | Keterangan |
| :--- | :--- | :--- |
| `APP_NAME` | `"SIP Surat"` | Nama aplikasi yang ditampilkan di antarmuka |
| `APP_ENV` | `production` | Menandakan lingkungan eksekusi (`local` / `production`) |
| `APP_KEY` | `base64:<generated-via-artisan>` | Kunci enkripsi aplikasi (dibuat via `php artisan key:generate`) |
| `APP_DEBUG` | `false` | Wajib `false` di produksi agar *stack trace* tidak terekspos |
| `APP_URL` | `http://sipsuratsaas.ct.ws` | URL dasar aplikasi |
| `APP_LOCALE` | `id` | Lokalisasi bahasa utama (Indonesia) |
| `DB_CONNECTION` | `sqlite` | Driver database aktif (`sqlite` atau `mysql`) |
| `SESSION_DRIVER` | `file` | Media penyimpanan sesi pengguna |
| `CACHE_STORE` | `file` | Media penyimpanan cache aplikasi |
| `QUEUE_CONNECTION` | `sync` | Eksekusi antrean tugas secara sinkron |
| `FILESYSTEM_DISK` | `public` | Disk default penyimpanan berkas unggahan |
| `MAIL_MAILER` | `log` | Penanganan email lokal tanpa gateway SMTP eksternal |

---

## Keamanan & Hardening Produksi

> [!IMPORTANT]
> Demi keamanan operasional, **file `.env`, file database `database/database.sqlite`, kata sandi produksi, serta skrip diagnostik sementara tidak boleh disimpan di dalam repositori publik**. Seluruh kredensial pengujian untuk keperluan penilaian UAS disampaikan secara terpisah melalui kanal pengumpulan resmi.

| Aspek Keamanan | Mekanisme / Kontrol yang Diterapkan | Status |
| :--- | :--- | :---: |
| **Manajemen Rahasia** | Pengecualian `.env`, `/vendor`, `/node_modules`, `database/database.sqlite`, dan arsip `*.zip` melalui `.gitignore` | Diterapkan |
| **Proteksi Error Produksi** | Rekomendasi ketat `APP_ENV=production` dan `APP_DEBUG=false` agar informasi internal server tidak bocor | Diterapkan |
| **Proteksi Kata Sandi** | Penyimpanan kata sandi berbasis *hashing* standar Laravel (bukan teks polos) &amp; pengecekan *case-sensitive* | Diterapkan |
| **Proteksi CSRF &amp; XSS** | Middleware proteksi *Cross-Site Request Forgery* &amp; *automatic escaping* bawaan template Blade | Diterapkan |
| **Pemisahan Akses (RBAC)** | Verifikasi sesi dan peran pengguna di sisi server untuk membatasi akses antarperan dan antar-tenant | Diterapkan |
| **Pembersihan Artefak Deploy** | Penghapusan file diagnostik sementara (`cek_db.php`, `cek_user.php`) dan route inisialisasi setelah selesai *deployment* | Diterapkan |
| **Integritas Pengesahan** | Otorisasi TTE Kepala Sekolah menggunakan PIN terpisah dari alur penyusunan draf oleh TU | Diterapkan |

---

## Struktur Repositori & Deployment

<details>
<summary><strong>1. Struktur Kode Sumber di Repositori GitHub</strong></summary>

```text
sip-surat-saas/
├── app/
│   ├── Http/                  # Controller, middleware, & validasi request
│   ├── Models/                # Model Eloquent aplikasi
│   └── Providers/             # Service provider aplikasi
├── bootstrap/                 # Bootstrap framework & cache konfigurasi
├── config/                    # Konfigurasi Laravel (app, auth, database, filesystems)
├── database/
│   ├── migrations/            # Definisi skema tabel database
│   └── seeders/               # Data awal / seeder pengujian lokal
├── public/                    # Entry point web lokal & hasil build Vite
├── resources/
│   ├── css/                   # Stylesheet Tailwind CSS
│   ├── js/                    # Kode JavaScript frontend
│   └── views/                 # Template antarmuka Blade
├── routes/
│   └── web.php                # Definisi rute web aplikasi
├── storage/                   # Penyimpanan lokal (log, cache, sesi, unggahan)
├── .env.example               # Template variabel environment
├── .gitignore                 # Daftar pengecualian file sensitif & dependensi
├── composer.json              # Daftar dependensi PHP / Laravel
├── package.json               # Daftar dependensi Node.js / Vite
└── README.md                  # Dokumentasi utama proyek
```

</details>

<details>
<summary><strong>2. Tata Letak Deployment Produksi (Shared Hosting / InfinityFree)</strong></summary>

```text
htdocs/
├── laravel_app/               # Kode inti Laravel (terpisah dari akses URL publik)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/              # Termasuk database.sqlite aktif di server
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/                # Dependensi Composer
│   └── .env                   # Konfigurasi produksi (tidak di-commit ke Git)
├── build/                     # Aset CSS/JS hasil kompilasi Vite
├── index.php                  # Entry point publik (path diarahkan ke ./laravel_app/)
└── .htaccess                  # Rewrite request ke index.php
```

</details>

---

## Instalasi & Menjalankan di Lokal

### Prasyarat Lingkungan

- **PHP** `>= 8.4` dengan ekstensi aktif: `pdo_sqlite` (atau `pdo_mysql`), `mbstring`, `openssl`, `fileinfo`, `ctype`, `xml`
- **Composer** (v2.x)
- **Node.js** &amp; **NPM**
- **Git**

### Langkah Cepat (Default SQLite)

```bash
# 1. Clone repositori
git clone [https://github.com/hasbyashshiddiq/sip-surat-saas.git](https://github.com/hasbyashshiddiq/sip-surat-saas.git)
cd sip-surat-saas

# 2. Install dependensi backend & frontend
composer install
npm install

# 3. Siapkan konfigurasi environment & kunci enkripsi
cp .env.example .env
php artisan key:generate

# 4. Buat berkas database SQLite kosong
#    (Windows PowerShell: New-Item database\database.sqlite -ItemType File)
touch database/database.sqlite

# 5. Jalankan migrasi & seeder awal
php artisan migrate --seed

# 6. Tautkan storage publik
php artisan storage:link

# 7. Build aset frontend & jalankan server pengembangan
npm run build
php artisan serve
```

Setelah server aktif, buka peramban dan akses **`http://127.0.0.1:8000`**.

<details>
<summary><strong>Opsi Alternatif: Menggunakan MySQL Lokal (XAMPP / Laragon)</strong></summary>

1. Buat database kosong baru melalui phpMyAdmin (misalnya `sip_surat`).
2. Perbarui blok database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sip_surat
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Bersihkan konfigurasi cache lalu jalankan ulang migrasi beserta seeder:
   ```bash
   php artisan config:clear
   php artisan migrate:fresh --seed
   ```

</details>

<details>
<summary><strong>Troubleshooting Umum</strong></summary>

| Gejala / Pesan Error | Penyebab Umum | Tindakan Perbaikan |
| :--- | :--- | :--- |
| `No application encryption key` | `APP_KEY` pada `.env` masih kosong | Jalankan `php artisan key:generate` lalu `php artisan config:clear`. |
| `Database file does not exist` | Berkas `database/database.sqlite` belum dibuat | Buat file kosong di lokasi tersebut lalu ulangi `php artisan migrate --seed`. |
| `SQLSTATE[HY000] [1045] Access denied` | Kredensial MySQL salah atau belum tersinkronisasi di server | Verifikasi host/user/password di `.env`, atau gunakan mode `DB_CONNECTION=sqlite`. |
| Tampilan CSS / JS berantakan | Aset Vite belum dikompilasi | Jalankan `npm install && npm run build` (atau `npm run dev` saat *development*). |
| Berkas unggahan tidak termuat | *Symlink* storage belum tersedia atau dibatasi hosting | Jalankan `php artisan storage:link` di lokal, atau pastikan fallback `/storage/{path}` aktif di produksi. |
| Pesan login ditolak padahal email benar | Perbedaan huruf besar/kecil pada kata sandi atau akun belum di-*seed* | Cek kembali penulisan *case-sensitive* password dan pastikan `database/seeders/DatabaseSeeder.php` sudah dijalankan. |

</details>

<details>
<summary><strong>Checklist Rilis Produksi (Post-Deploy Hardening)</strong></summary>

- [ ] `APP_ENV=production` dan `APP_DEBUG=false` telah diterapkan pada `.env` server.
- [ ] Seluruh skrip diagnostik sementara dan rute instalasi darurat telah dihapus dari server.
- [ ] Hak tulis (*write permission*) pada direktori `storage/` dan `bootstrap/cache/` (serta `database/` untuk SQLite) sudah aktif.
- [ ] Cadangan (*backup*) berkala file database produksi tersimpan di luar server publik.
- [ ] Repositori GitHub terverifikasi bersih dari file `.env` dan kredensial sensitif.

</details>

---

## Panduan Evaluasi Dosen (UAS)

Untuk mempermudah proses pemeriksaan dan pengujian fungsional oleh **Irfan Fadil, M.Kom**, berikut urutan *smoke test* ringkas yang dapat dilakukan langsung pada *live demo* maupun lingkungan lokal:

| Tahap | Skenario Pengujian | Titik Akses / Cara Uji | Ekspektasi Hasil |
| :---: | :--- | :--- | :--- |
| **1** | **Beranda &amp; Responsivitas** | Buka `http://sipsuratsaas.ct.ws` | Halaman beranda dan widget interaktif 2-tab tampil bersih dan responsif. |
| **2** | **Portal Login &amp; Onboarding** | Buka `http://sipsuratsaas.ct.ws/login` | Antarmuka login *landscape* tampil lengkap beserta opsi **Daftarkan SMA / SMK Baru**. |
| **3** | **Pengujian Multi-Peran** | Masuk sebagai akun Super Admin / Admin / Kepsek / TU | Setiap peran diarahkan ke ruang kerja sesuai batas kewenangan masing-masing. |
| **4** | **Siklus Surat &amp; Validasi TTE** | Buat draf surat, lalu lakukan pengesahan menggunakan PIN Kepala Sekolah | Status dokumen tervalidasi dan kode QR verifikasi dihasilkan. |
| **5** | **Verifikasi Kode QR Publik** | Pindai atau buka tautan verifikasi kode QR dokumen | Sistem menampilkan status keaslian dokumen yang sesuai. |

> [!WARNING]
> **Catatan Akses Akun Pengujian:** Kredensial akun demo/penilaian tidak dipublikasikan di dalam berkas `README.md` demi keamanan lingkungan produksi. Akun uji lokal dapat ditinjau melalui `database/seeders/DatabaseSeeder.php` setelah menjalankan `php artisan migrate --seed`, sementara kredensial *live demo* untuk penilaian disampaikan secara privat melalui jalur pengumpulan tugas.

---

## Batasan Sistem & Roadmap Pengembangan

### Batasan Versi Saat Ini (`v1.0` — Rilis UAS)

- **Protokol Transportasi:** Lingkungan demo aktif berjalan pada hosting gratis tanpa jaminan SLA enterprise dan konfigurasi SSL/HTTPS penuh berbayar.
- **Standar TTE:** Validasi elektronik saat ini menerapkan otorisasi PIN internal &amp; kode QR aplikasi, belum terintegrasi dengan sertifikat kriptografi X.509 dari Penyelenggara Sertifikasi Elektronik (PSrE / BSrE).
- **Keterbatasan *Shared Hosting*:** Mode SQLite dan driver `file`/`sync` optimal untuk beban skala demo dan sekolah tunggal/menengah, namun untuk trafik konkuren tinggi diperlukan migrasi infrastruktur.

### Roadmap Iterasi

- [x] **v1.0 (Selesai — UAS 2026/2027):** Arsitektur *multi-tenant*, autentikasi berbasis peran, agenda &amp; penomoran surat otomatis, pengesahan TTE berbasis PIN, verifikasi kode QR, dan *live deployment* publik.
- [ ] **v1.1 (Hardening &amp; Observabilitas):** Migrasi ke VPS dengan HTTPS/TLS penuh, basis data MySQL/PostgreSQL terkelola, serta pencatatan *audit trail* aktivitas ekspor PDF/CSV.
- [ ] **v1.2 (Automasi &amp; Notifikasi):** Aktivasi *background queue* (Redis/Supervisor) untuk pengiriman notifikasi email real-time pada setiap perubahan status surat.
- [ ] **v2.0 (Interoperabilitas &amp; Standarisasi):** Integrasi tanda tangan kriptografi X.509 / PSrE, REST API terdokumentasi (OpenAPI/Swagger), serta *automated test suite* (Pest/PHPUnit) via GitHub Actions CI.

---

## Standar Kolaborasi & Commit

Repositori ini mengikuti konvensi penulisan pesan commit berbasis **Conventional Commits** guna menjaga keterbacaan riwayat perubahan antar anggota tim dan dosen pengampu:

| Prefiks | Fungsi | Contoh Pesan Commit |
| :--- | :--- | :--- |
| `feat:` | Penambahan fitur atau modul baru | `feat: tambah alur verifikasi kode QR dokumen` |
| `fix:` | Perbaikan bug atau kesalahan logika | `fix: perbaiki validasi case-sensitive autentikasi` |
| `docs:` | Pembaruan dokumentasi (termasuk `README.md`) | `docs: lengkapi arsitektur dan panduan evaluasi UAS` |
| `refactor:` | Penataan ulang kode tanpa mengubah perilaku | `refactor: rapikan struktur rute dan konfigurasi` |
| `chore:` | Tugas pemeliharaan, dependensi, atau `.gitignore` | `chore: kecualikan file diagnostik sementara di gitignore` |

---

## Tim Pengembang & Identitas Akademik

<table>
  <tr>
    <th align="left" width="28%">Mata Kuliah</th>
    <td>Pemrograman Berbasis Web</td>
  </tr>
  <tr>
    <th align="left">Dosen Pengampu</th>
    <td><strong>Irfan Fadil, M.Kom</strong></td>
  </tr>
  <tr>
    <th align="left">Evaluasi</th>
    <td>Ujian Akhir Semester (UAS) — Tahun Akademik 2026 / 2027</td>
  </tr>
  <tr>
    <th align="left">Kelompok / Kelas</th>
    <td>Kelompok 2 &mdash; Informatika 5B</td>
  </tr>
  <tr>
    <th align="left">Program Studi / Institusi</th>
    <td>S1 Teknik Informatika &mdash; Universitas Sebelas April (UNSAP), Sumedang</td>
  </tr>
  <tr>
    <th align="left">Tautan Aplikasi</th>
    <td><a href="http://sipsuratsaas.ct.ws">http://sipsuratsaas.ct.ws</a></td>
  </tr>
</table>

### Daftar Anggota Kelompok 2

| No | Nama Lengkap | NIM | Afiliasi |
| :---: | :--- | :---: | :--- |
| 1 | Hasby Ash-Shiddiq | `240160121042` | Informatika 5B — UNSAP |
| 2 | Oki Hoeruman | `240160121045` | Informatika 5B — UNSAP |
| 3 | Muhamad Abdul Rokib | `240160121071` | Informatika 5B — UNSAP |
| 4 | M. Inzaghi Dliyaul Awliya Romedona | `240160121127` | Informatika 5B — UNSAP |
| 5 | Rama Widia Jaya Saputra | `240160121100` | Informatika 5B — UNSAP |

---

## Lisensi & Pernyataan Akademik

Repositori ini dikembangkan untuk keperluan akademik pada mata kuliah **Pemrograman Berbasis Web** di **Universitas Sebelas April (UNSAP)**. Hak cipta kode sumber dan rancangan dimiliki oleh **Kelompok 2 — Informatika 5B**. Penggunaan kembali, adaptasi, maupun distribusi kode di luar konteks evaluasi perkuliahan harap mencantumkan atribusi kepada tim pengembang.

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:1D4ED8,50:1E3A8A,100:0B1120&height=110&section=footer&text=Kelompok%202%20%E2%80%A2%20Informatika%205B%20%E2%80%A2%20UNSAP%202026%2F2027&fontSize=15&fontColor=E2E8F0&fontAlignY=68" width="100%" alt="Footer SIP Surat" />
