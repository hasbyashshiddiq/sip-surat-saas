<div align="center">

<h1>SIP Surat — Portal Multi-Sekolah SMA / SMK</h1>

<p>
  <strong>Platform SaaS Persuratan Digital &amp; Validasi Tanda Tangan Elektronik (TTE) Terpadu</strong><br/>
  Kelola surat masuk, surat keluar, penomoran otomatis, kop surat resmi, pengesahan TTE berbasis PIN, dan verifikasi kode QR dalam satu ruang kerja multi-sekolah.
</p>

<p>
  <a href="http://sipsuratsaas.ct.ws">
    <img src="https://img.shields.io/badge/Live_Demo-sipsuratsaas.ct.ws-1D4ED8?style=for-the-badge&labelColor=0F172A" alt="Live Demo" />
  </a>
  <a href="#tim-pengembang--identitas-akademik">
    <img src="https://img.shields.io/badge/Kelompok_2-Informatika_5B-334155?style=for-the-badge&labelColor=0F172A" alt="Kelompok 2" />
  </a>
</p>

<p>
  <img src="https://img.shields.io/badge/Laravel-13.45.0-FF2D20?style=flat-square&logo=laravel&logoColor=white&labelColor=0F172A" alt="Laravel 13.45.0" />
  <img src="https://img.shields.io/badge/PHP-8.4.29-777BB4?style=flat-square&logo=php&logoColor=white&labelColor=0F172A" alt="PHP 8.4.29" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-UI-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white&labelColor=0F172A" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/Database-SQLite_%7C_MySQL-3B82F6?style=flat-square&logo=sqlite&logoColor=white&labelColor=0F172A" alt="Database" />
  <img src="https://img.shields.io/badge/Status-Active_Deployment-10B981?style=flat-square&labelColor=0F172A" alt="Status" />
</p>

<p>
  <a href="#tentang-aplikasi">Tentang</a> ·
  <a href="#fitur-utama">Fitur</a> ·
  <a href="#arsitektur--alur-kerja">Arsitektur</a> ·
  <a href="#matriks-hak-akses">Hak Akses</a> ·
  <a href="#tech-stack">Tech Stack</a> ·
  <a href="#instalasi-lokal">Instalasi</a> ·
  <a href="#deployment-shared-hosting">Deployment</a> ·
  <a href="#tim-pengembang--identitas-akademik">Tim</a>
</p>

</div>

---

## Tentang Aplikasi

> **SIP Surat** adalah aplikasi web berbasis *multi-tenant* (multi-sekolah) yang dirancang untuk mendigitalisasi alur administrasi persuratan resmi di lingkungan SMA dan SMK. Setiap sekolah memperoleh ruang kerja terpisah—lengkap dengan pengaturan kop surat, penomoran otomatis, dan validasi Tanda Tangan Elektronik (TTE) Kepala Sekolah yang dapat diverifikasi keasliannya oleh publik melalui kode QR.

Aplikasi ini dikembangkan untuk memenuhi proyek mata kuliah **Pemrograman Berbasis Web** di Program Studi Teknik Informatika, Universitas Sebelas April (UNSAP), sekaligus telah dipublikasikan secara daring pada server produksi di **[http://sipsuratsaas.ct.ws](http://sipsuratsaas.ct.ws)**.

<!--
=================================================================
PREVIEW ANTARMUKA (Opsional — Aktifkan setelah menambah screenshot)
1. Buat folder: docs/screenshots/
2. Simpan screenshot: beranda.png, login.png, dashboard.png
3. Hapus tanda komentar HTML ini agar gambar tampil di GitHub
=================================================================

## Preview Antarmuka

| Beranda & Widget Interaktif | Halaman Masuk (Landscape) | Dashboard Ruang Kerja |
| :---: | :---: | :---: |
| <img src="docs/screenshots/beranda.png" alt="Beranda SIP Surat" width="100%" /> | <img src="docs/screenshots/login.png" alt="Login SIP Surat" width="100%" /> | <img src="docs/screenshots/dashboard.png" alt="Dashboard SIP Surat" width="100%" /> |
-->

---

## Fitur Utama

<table>
  <tr>
    <td width="50%" valign="top">
      <h3>Arsitektur Multi-Sekolah (Multi-Tenant)</h3>
      <p>Mendukung banyak institusi SMA/SMK dalam satu aplikasi. Sekolah baru dapat mendaftar mandiri melalui menu <strong>Daftarkan SMA / SMK Baru</strong> di halaman login dengan ruang kerja data yang terpisah per sekolah.</p>
    </td>
    <td width="50%" valign="top">
      <h3>Agenda &amp; Penomoran Otomatis</h3>
      <p>Pencatatan terstruktur untuk surat masuk dan surat keluar dilengkapi mekanisme penomoran surat otomatis guna meminimalkan risiko duplikasi nomor dan kesalahan arsip.</p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <h3>Pengesahan TTE Berbasis PIN</h3>
      <p>Kepala Sekolah dapat memeriksa draf surat dan mengesahkannya secara elektronik menggunakan PIN otorisasi khusus sebelum dokumen diterbitkan sebagai surat resmi.</p>
    </td>
    <td width="50%" valign="top">
      <h3>Verifikasi Keaslian via Kode QR</h3>
      <p>Setiap dokumen yang telah disahkan dilengkapi kode QR sehingga pihak penerima maupun publik dapat memvalidasi keaslian surat secara cepat.</p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <h3>Manajemen Kop Surat &amp; Peran</h3>
      <p>Pengaturan identitas dan kop surat resmi per sekolah, dipadukan dengan pemisahan hak akses ketat untuk Super Admin, Admin Sekolah, Kepala Sekolah, dan Tata Usaha (TU).</p>
    </td>
    <td width="50%" valign="top">
      <h3>Antarmuka Modern &amp; Responsif</h3>
      <p>Halaman beranda dan login bergaya <em>landscape SaaS</em> yang bersih dan responsif lintas perangkat, dilengkapi widget interaktif 2-tab.</p>
    </td>
  </tr>
</table>

---

## Arsitektur & Alur Kerja

### 1. Alur Penerbitan & Validasi Surat

```mermaid
flowchart LR
    A["Tata Usaha"] -->|"1. Buat draf & nomor otomatis"| B["Agenda Surat"]
    B -->|"2. Ajukan pengesahan"| C["Kepala Sekolah"]
    C -->|"3. Validasi TTE berbasis PIN"| D["Dokumen Resmi + Kode QR"]
    D -->|"4. Distribusi"| E["Penerima / Publik"]
    E -->|"5. Pindai QR"| F["Verifikasi Keaslian"]
```

### 2. Konsep Isolasi Multi-Sekolah

```mermaid
flowchart TB
    SA["Super Admin<br/>Pemantauan & Manajemen Seluruh Sekolah"]
    SA --> S1["Tenant Sekolah A<br/>Ruang Kerja & Arsip Terpisah"]
    SA --> S2["Tenant Sekolah B<br/>Ruang Kerja & Arsip Terpisah"]
    S1 --> S1R["Admin Sekolah · Kepala Sekolah · Tata Usaha"]
    S2 --> S2R["Admin Sekolah · Kepala Sekolah · Tata Usaha"]
```

---

## Matriks Hak Akses

| Modul / Kewenangan | Super Admin | Admin Sekolah | Kepala Sekolah | Tata Usaha (TU) |
| :--- | :---: | :---: | :---: | :---: |
| Memantau & mengelola daftar sekolah/tenant | ✅ | — | — | — |
| Mengelola pengaturan sekolah & kop surat resmi | — | ✅ | — | — |
| Mengelola akun pengguna internal sekolah | — | ✅ | — | — |
| Mengelola agenda surat masuk, keluar & draf | — | — | — | ✅ |
| Mengesahkan surat dengan TTE berbasis PIN | — | — | ✅ | — |
| Verifikasi keaslian dokumen melalui kode QR | ✅ | ✅ | ✅ | ✅ |

> *Catatan: Verifikasi keaslian surat melalui kode QR juga dapat diakses oleh pihak penerima/publik sesuai tautan dokumen yang tertera.*

---

## Tech Stack

| Kategori | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend** | Laravel `13.45.0` · PHP `8.4.29` | Framework MVC, routing, autentikasi, ORM Eloquent, & migrasi |
| **Frontend** | Blade Template · Tailwind CSS · Vite | Antarmuka responsif, komponen modular, dan build aset modern |
| **Database** | SQLite *(default)* · MySQL *(kompatibel)* | Penyimpanan ringan tanpa overhead untuk lokal & shared hosting |
| **Deployment** | InfinityFree | Hosting produksi aktif pada domain `sipsuratsaas.ct.ws` |
| **Version Control** | Git & GitHub | Kolaborasi kode sumber dan dokumentasi repositori |

---

## Struktur Direktori Proyek

```text
sip-surat-saas/
├── app/
│   ├── Http/                # Controller, middleware & request validation
│   ├── Models/              # Model Eloquent (entitas pengguna, sekolah, surat, dll.)
│   └── Providers/           # Service provider aplikasi
├── bootstrap/               # Inisialisasi framework & cache konfigurasi
├── config/                  # Konfigurasi aplikasi, database, session & filesystem
├── database/
│   ├── migrations/          # Skema tabel database
│   └── seeders/             # Data awal / akun pengujian lokal
├── public/                  # Entry point web (index.php, .htaccess, hasil build aset)
├── resources/
│   ├── css/                 # Stylesheet Tailwind CSS
│   ├── js/                  # Script frontend (Vite)
│   └── views/               # Template Blade (beranda, login, dashboard, surat, dll.)
├── routes/
│   └── web.php              # Definisi rute web aplikasi
├── storage/                 # Log, cache, session & file unggahan lokal
├── .env.example             # Template konfigurasi environment
├── composer.json            # Dependensi PHP / Laravel
├── package.json             # Dependensi Node.js / Vite
└── README.md                # Dokumentasi proyek
```

---

## Instalasi Lokal

### Prasyarat

- **PHP** `>= 8.4` dengan ekstensi `pdo_sqlite` (atau `pdo_mysql`), `mbstring`, `openssl`, `fileinfo`, `ctype`, `xml`
- **Composer**
- **Node.js** & **NPM**
- **Git**

### Langkah Menjalankan di Komputer Lokal

1. **Clone repositori**
   ```bash
   git clone [https://github.com/hasbyashshiddiq/sip-surat-saas.git](https://github.com/hasbyashshiddiq/sip-surat-saas.git)
   cd sip-surat-saas
   ```

2. **Install dependensi backend dan frontend**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi environment & buat application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan database SQLite**

   Pastikan baris `DB_CONNECTION=sqlite` aktif di file `.env`, lalu buat file database kosong:

   - **macOS / Linux / Git Bash:**
     ```bash
     touch database/database.sqlite
     ```
   - **Windows PowerShell:**
     ```powershell
     New-Item database\database.sqlite -ItemType File
     ```

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage publik**
   ```bash
   php artisan storage:link
   ```

7. **Build aset frontend & jalankan server lokal**
   ```bash
   npm run build
   php artisan serve
   ```

   Akses aplikasi melalui browser di **`http://127.0.0.1:8000`**.

<details>
<summary><strong>Alternatif: Menggunakan MySQL Lokal (XAMPP / Laragon)</strong></summary>

1. Buat database kosong di phpMyAdmin (misalnya `sip_surat`).
2. Sesuaikan konfigurasi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sip_surat
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan ulang migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```

</details>

<details>
<summary><strong>Troubleshooting Umum</strong></summary>

| Kendala | Solusi Cepat |
| :--- | :--- |
| Error `No application encryption key` | Jalankan `php artisan key:generate` lalu `php artisan config:clear`. |
| File `database.sqlite` tidak ditemukan | Buat ulang file kosong di `database/database.sqlite`, lalu jalankan `php artisan migrate --seed`. |
| Tampilan CSS/JS tidak termuat | Pastikan sudah menjalankan `npm install && npm run build` (atau `npm run dev` saat pengembangan). |
| Gambar / file unggahan tidak muncul | Pastikan `php artisan storage:link` sudah dijalankan dan `FILESYSTEM_DISK=public`. |

</details>

---

## Deployment Shared Hosting

Pada lingkungan produksi **InfinityFree** (`sipsuratsaas.ct.ws`), aplikasi disusun dengan pemisahan direktori inti Laravel dan *document root* agar file konfigurasi tidak terekspos langsung ke publik:

```text
htdocs/
├── laravel_app/             # Kode inti Laravel (app, config, database, resources, routes, vendor, .env)
├── build/                   # Aset frontend hasil kompilasi Vite
├── index.php                # Entry point publik (path diarahkan ke ./laravel_app/)
└── .htaccess                # Aturan URL rewrite ke index.php
```

**Catatan teknis & keamanan produksi:**
- Karena beberapa layanan shared hosting membatasi pembuatan *symlink*, file unggahan publik dilayani melalui mekanisme route fallback `/storage/{path}`.
- Mode produksi menggunakan `APP_ENV=production` dan `APP_DEBUG=false`.
- File sensitif (`.env`, `database/database.sqlite`), folder dependensi (`/vendor`, `/node_modules`), serta skrip diagnostik/deployment sementara tidak disertakan di repositori publik.

---

## Akses Pengujian & Keamanan

Demi menjaga keamanan aplikasi produksi, **kredensial akun produksi dan konfigurasi `.env` tidak dicantumkan secara terbuka** di repositori ini.

- **Uji coba mandiri (Live Demo):** Buka [`http://sipsuratsaas.ct.ws/login`](http://sipsuratsaas.ct.ws/login) lalu gunakan tautan **Daftarkan SMA / SMK Baru** untuk membuat ruang kerja sekolah baru.
- **Pengujian lokal:** Setelah menjalankan `php artisan migrate --seed`, periksa definisi akun pengujian pada file `database/seeders/DatabaseSeeder.php`.
- **Keperluan penilaian akademik:** Kredensial akun pengujian dapat disampaikan secara terpisah melalui kanal pengumpulan tugas resmi.

---

## Tim Pengembang & Identitas Akademik

<table>
  <tr>
    <th align="left">Mata Kuliah</th>
    <td>Pemrograman Berbasis Web</td>
  </tr>
  <tr>
    <th align="left">Dosen Pengampu</th>
    <td>Irfan Fadil, M.Kom</td>
  </tr>
  <tr>
    <th align="left">Kelompok / Kelas</th>
    <td>Kelompok 2 — Informatika 5B</td>
  </tr>
  <tr>
    <th align="left">Program Studi</th>
    <td>Teknik Informatika — Universitas Sebelas April (UNSAP)</td>
  </tr>
  <tr>
    <th align="left">Tahun Akademik</th>
    <td>2026 / 2027</td>
  </tr>
</table>

### Anggota Kelompok 2

| No | Nama Lengkap | NIM |
| :---: | :--- | :---: |
| 1 | Hasby Ash-Shiddiq | `240160121042` |
| 2 | Oki Hoeruman | `240160121045` |
| 3 | Muhamad Abdul Rokib | `240160121071` |
| 4 | M. Inzaghi Dliyaul Awliya Romedona | `240160121127` |
| 5 | Rama Widia Jaya Saputra | `240160121100` |

---

<div align="center">
  <p>Dikembangkan oleh <strong>Kelompok 2 — Informatika 5B</strong><br/>Program Studi Teknik Informatika · Universitas Sebelas April (UNSAP)</p>
</div>
