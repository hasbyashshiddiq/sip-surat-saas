<div align="center">

<sub><strong>PORTAL MULTI-SEKOLAH &middot; SMA / SMK</strong></sub>

<h1>SIP Surat</h1>

<p>
  <strong>Ruang Kerja Persuratan Digital &amp; Validasi TTE Terpadu</strong><br/>
  Platform SaaS <em>multi-tenant</em> untuk mengelola surat masuk, surat keluar, penomoran otomatis,<br/>
  kop surat resmi, pengesahan TTE berbasis PIN, dan verifikasi kode QR dalam satu sistem.
</p>

<p>
  <img src="https://img.shields.io/badge/Laravel-13.45.0-FF2D20?style=flat-square&logo=laravel&logoColor=white&labelColor=0F172A" alt="Laravel 13.45.0" />
  <img src="https://img.shields.io/badge/PHP-8.4.29-777BB4?style=flat-square&logo=php&logoColor=white&labelColor=0F172A" alt="PHP 8.4.29" />
  <img src="https://img.shields.io/badge/UI-Blade_%7C_Tailwind_%7C_Vite-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white&labelColor=0F172A" alt="Frontend Stack" />
  <img src="https://img.shields.io/badge/Database-SQLite_%7C_MySQL-3B82F6?style=flat-square&logo=sqlite&logoColor=white&labelColor=0F172A" alt="Database" />
  <img src="https://img.shields.io/badge/Status-Live_Production-10B981?style=flat-square&labelColor=0F172A" alt="Live Production" />
</p>

<p>
  <a href="http://sipsuratsaas.ct.ws"><kbd>&nbsp;Live Demo&nbsp;</kbd></a>&nbsp;&nbsp;
  <a href="http://sipsuratsaas.ct.ws/login"><kbd>&nbsp;Portal Login&nbsp;</kbd></a>&nbsp;&nbsp;
  <a href="#06--panduan-evaluasi-uas"><kbd>&nbsp;Panduan Evaluasi UAS&nbsp;</kbd></a>
</p>

<sub>
  <a href="#01--fitur-utama">Fitur</a> &nbsp;&middot;&nbsp;
  <a href="#02--arsitektur--alur-sistem">Arsitektur</a> &nbsp;&middot;&nbsp;
  <a href="#03--matriks-hak-akses-rbac">Hak Akses</a> &nbsp;&middot;&nbsp;
  <a href="#04--stack--deployment">Deployment</a> &nbsp;&middot;&nbsp;
  <a href="#05--instalasi-lokal">Instalasi</a> &nbsp;&middot;&nbsp;
  <a href="#07--tim-pengembang">Tim</a>
</sub>

</div>

<br/>

<table width="100%">
  <tr>
    <td width="25%" align="center">
      <strong>Multi-Tenant</strong><br/>
      <sub>Isolasi ruang kerja<br/>per institusi sekolah</sub>
    </td>
    <td width="25%" align="center">
      <strong>Laravel 13.45</strong><br/>
      <sub>Arsitektur MVC modern<br/>di runtime PHP 8.4.29</sub>
    </td>
    <td width="25%" align="center">
      <strong>TTE + Kode QR</strong><br/>
      <sub>Validasi PIN Kepsek<br/>&amp; cek keaslian publik</sub>
    </td>
    <td width="25%" align="center">
      <strong>UAS 2026 / 2027</strong><br/>
      <sub>Pemrograman Berbasis Web<br/>Irfan Fadil, M.Kom</sub>
    </td>
  </tr>
</table>

> [!NOTE]
> Proyek **Ujian Akhir Semester (UAS)** oleh **Kelompok 2 — Informatika 5B**, Universitas Sebelas April (UNSAP). Sistem telah dipublikasikan secara aktif di **[http://sipsuratsaas.ct.ws](http://sipsuratsaas.ct.ws)**.

---

## 01 &middot; Fitur Utama

<table width="100%">
  <tr>
    <td width="50%" valign="top">
      <sub><code>01</code></sub>
      <h3>Multi-Sekolah (Multi-Tenant)</h3>
      <p>Satu aplikasi melayani banyak SMA/SMK dengan ruang kerja terpisah per sekolah. Institusi baru dapat mendaftar mandiri lewat menu <strong>Daftarkan SMA / SMK Baru</strong> di halaman login.</p>
    </td>
    <td width="50%" valign="top">
      <sub><code>02</code></sub>
      <h3>Agenda &amp; Penomoran Otomatis</h3>
      <p>Pencatatan surat masuk dan surat keluar terpusat dengan mekanisme penomoran otomatis untuk mencegah duplikasi nomor dan mempermudah penelusuran arsip.</p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <sub><code>03</code></sub>
      <h3>Pengesahan TTE Berbasis PIN</h3>
      <p>Kepala Sekolah meninjau draf surat dan memberikan pengesahan elektronik menggunakan PIN keamanan khusus sebelum dokumen resmi diterbitkan.</p>
    </td>
    <td width="50%" valign="top">
      <sub><code>04</code></sub>
      <h3>Verifikasi Keaslian via Kode QR</h3>
      <p>Setiap dokumen sah memuat kode QR yang memungkinkan penerima maupun publik memeriksa keabsahan surat secara instan tanpa proses manual.</p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <sub><code>05</code></sub>
      <h3>Kop Surat &amp; Identitas Resmi</h3>
      <p>Pengaturan identitas instansi dan kop surat resmi tersimpan terpisah per tenant agar format administrasi tiap sekolah tetap sesuai standar.</p>
    </td>
    <td width="50%" valign="top">
      <sub><code>06</code></sub>
      <h3>Antarmuka SaaS Landscape</h3>
      <p>Beranda dan halaman login mengadopsi desain <em>split-screen</em> minimalis bernuansa biru-navy, dilengkapi opsi <em>Ingat sesi masuk saya</em> dan widget interaktif 2-tab.</p>
    </td>
  </tr>
</table>

---

## 02 &middot; Arsitektur & Alur Sistem

### Arsitektur Eksekusi & Deployment

```mermaid
flowchart LR
    U["Peramban / Pemindai QR"] --> H["htdocs/<br/>index.php · .htaccess · build/"]
    H --> L["htdocs/laravel_app/<br/>Routes · Middleware · Controllers · Blade"]
    L --> DB[("Database<br/>SQLite aktif / MySQL ready")]
    L --> FS[("Storage Publik<br/>Fallback /storage/{path}")]
```

### Alur Pengesahan TTE & Verifikasi Publik

```mermaid
sequenceDiagram
    autonumber
    actor TU as Tata Usaha
    actor KS as Kepala Sekolah
    participant APP as SIP Surat
    actor PB as Penerima / Publik

    TU->>APP: Buat draf & nomor surat otomatis
    TU->>APP: Ajukan pengesahan surat
    KS->>APP: Validasi dokumen dengan PIN TTE
    alt PIN Valid
        APP-->>KS: Dokumen disahkan + kode QR diterbitkan
        PB->>APP: Pindai kode QR pada dokumen
        APP-->>PB: Status keaslian dokumen terverifikasi
    else PIN Ditolak
        APP-->>KS: Pengesahan dibatalkan (pesan kesalahan)
    end
```

---

## 03 &middot; Matriks Hak Akses (RBAC)

| Kewenangan / Modul | Super Admin | Admin Sekolah | Kepala Sekolah | Tata Usaha | Publik |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Memantau &amp; mengelola daftar sekolah / tenant | **&#10003;** | &middot; | &middot; | &middot; | &middot; |
| Mengelola pengaturan sekolah &amp; kop surat resmi | &middot; | **&#10003;** | &middot; | &middot; | &middot; |
| Mengelola akun pengguna internal sekolah | &middot; | **&#10003;** | &middot; | &middot; | &middot; |
| Mengelola agenda surat masuk, keluar &amp; draf | &middot; | &middot; | &middot; | **&#10003;** | &middot; |
| Pengesahan surat (TTE berbasis PIN) | &middot; | &middot; | **&#10003;** | &middot; | &middot; |
| Pendaftaran mandiri sekolah baru | &middot; | &middot; | &middot; | &middot; | **&#10003;** |
| Verifikasi keaslian dokumen via kode QR | **&#10003;** | **&#10003;** | **&#10003;** | **&#10003;** | **&#10003;** |

---

## 04 &middot; Stack & Deployment

| Lapisan | Teknologi / Konfigurasi | Peran |
| :--- | :--- | :--- |
| **Backend** | `Laravel 13.45.0` &middot; `PHP 8.4.29` | Arsitektur MVC, autentikasi, validasi, &amp; Eloquent ORM |
| **Frontend** | `Blade` &middot; `Tailwind CSS` &middot; `Vite` | Antarmuka responsif dan *bundling* aset produksi |
| **Database** | `SQLite` *(aktif)* &middot; `MySQL` *(kompatibel)* | Portabilitas *dual-mode* melalui konfigurasi `.env` |
| **Runtime Driver** | `SESSION=file` &middot; `CACHE=file` &middot; `QUEUE=sync` | Stabil di *shared hosting* tanpa Redis / *worker daemon* |
| **Hosting** | InfinityFree (`sipsuratsaas.ct.ws`) | Lingkungan *live deployment* publik |

```text
htdocs/
├── laravel_app/        # Inti Laravel (app, config, database, routes, vendor, .env)
├── build/              # Hasil kompilasi aset frontend (Vite)
├── index.php           # Entry point publik (path diarahkan ke ./laravel_app/)
└── .htaccess           # Aturan URL rewrite ke front controller
```

**Keputusan Teknis & Keamanan:**
- **Isolasi konfigurasi:** Memisahkan `laravel_app/` dari *document root* agar `.env` dan database tidak terekspos lewat URL.
- **Fallback aset unggahan:** Route `/storage/{path}` menggantikan ketergantungan *symlink* pada *shared hosting*.
- **Kebersihan repositori:** `.env`, `database/database.sqlite`, `/vendor`, `/node_modules`, dan skrip diagnostik sementara dikecualikan lewat `.gitignore`. Mode produksi memakai `APP_ENV=production` dan `APP_DEBUG=false`.

---

## 05 &middot; Instalasi Lokal

**Prasyarat:** `PHP >= 8.4` (`pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`), `Composer`, `Node.js` &amp; `NPM`.

```bash
git clone [https://github.com/hasbyashshiddiq/sip-surat-saas.git](https://github.com/hasbyashshiddiq/sip-surat-saas.git)
cd sip-surat-saas

composer install && npm install
cp .env.example .env
php artisan key:generate

# Buat database SQLite (PowerShell: New-Item database\database.sqlite -ItemType File)
touch database/database.sqlite

php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka **`http://127.0.0.1:8000`** pada peramban.

<details>
<summary><strong>Alternatif: Menggunakan MySQL Lokal</strong></summary>

<br/>

Buat database kosong baru (misalnya `sip_surat`), sesuaikan konfigurasi `.env` ke `DB_CONNECTION=mysql` lengkap dengan host, port, nama database, username, dan password, lalu jalankan:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

</details>

<details>
<summary><strong>Troubleshooting Cepat &amp; Batasan Rilis</strong></summary>

<br/>

| Kendala / Batasan | Solusi / Keterangan |
| :--- | :--- |
| `No application encryption key` | Jalankan `php artisan key:generate` lalu `php artisan config:clear`. |
| `Database file does not exist` | Buat berkas kosong `database/database.sqlite`, lalu jalankan ulang migrasi. |
| CSS / JS belum termuat | Jalankan `npm install && npm run build` (atau `npm run dev` saat pengembangan). |
| Login ditolak padahal email benar | Kata sandi bersifat *case-sensitive*; cek ulang akun di `database/seeders/DatabaseSeeder.php`. |
| Batasan versi rilis saat ini | Berjalan di *shared hosting* gratis tanpa SLA/SSL enterprise; validasi TTE memakai PIN internal &amp; QR (belum sertifikat X.509 / PSrE). |

</details>

---

## 06 &middot; Panduan Evaluasi UAS

| No | Skenario Uji | Akses | Ekspektasi Hasil |
| :---: | :--- | :--- | :--- |
| `01` | Beranda &amp; UI | `http://sipsuratsaas.ct.ws` | Halaman beranda dan widget interaktif 2-tab tampil responsif. |
| `02` | Login &amp; Onboarding | `http://sipsuratsaas.ct.ws/login` | Form login *landscape* tampil beserta tautan **Daftarkan SMA / SMK Baru**. |
| `03` | Isolasi Peran (RBAC) | Akun Super Admin / Admin / Kepsek / TU | Setiap peran diarahkan ke ruang kerja sesuai batas kewenangannya. |
| `04` | TTE &amp; Verifikasi QR | Menu Surat &amp; Kode QR | Draf surat dapat disahkan dengan PIN Kepsek dan diverifikasi melalui QR. |

> [!IMPORTANT]
> **Keamanan Kredensial:** Akun *live demo* produksi tidak dipublikasikan di dalam repositori ini dan disampaikan terpisah melalui jalur pengumpulan tugas. Akun pengujian lokal dapat dilihat pada `database/seeders/DatabaseSeeder.php` setelah menjalankan migrasi dan *seeder*.

---

## 07 &middot; Tim Pengembang

<table width="100%">
  <tr>
    <th align="left" width="28%">Mata Kuliah</th>
    <td>Pemrograman Berbasis Web</td>
  </tr>
  <tr>
    <th align="left">Dosen Pengampu</th>
    <td><strong>Irfan Fadil, M.Kom</strong></td>
  </tr>
  <tr>
    <th align="left">Kelompok / Kelas</th>
    <td>Kelompok 2 &mdash; Informatika 5B</td>
  </tr>
  <tr>
    <th align="left">Program Studi / Kampus</th>
    <td>S1 Teknik Informatika &mdash; Universitas Sebelas April (UNSAP), Sumedang</td>
  </tr>
  <tr>
    <th align="left">Evaluasi</th>
    <td>Ujian Akhir Semester (UAS) &mdash; Tahun Akademik 2026 / 2027</td>
  </tr>
</table>

| No | Nama Lengkap | NIM |
| :---: | :--- | :---: |
| `01` | Hasby Ash-Shiddiq | `240160121042` |
| `02` | Oki Hoeruman | `240160121045` |
| `03` | Muhamad Abdul Rokib | `240160121071` |
| `04` | M. Inzaghi Dliyaul Awliya Romedona | `240160121127` |
| `05` | Rama Widia Jaya Saputra | `240160121100` |

<br/>

<div align="center">
  <sub><strong>SIP Surat</strong> &middot; Kelompok 2 &middot; Informatika 5B &middot; Universitas Sebelas April (UNSAP) &middot; 2026/2027</sub>
</div>
