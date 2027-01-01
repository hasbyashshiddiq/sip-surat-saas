# SIP Surat — Portal Multi-Sekolah SMA / SMK

Aplikasi web SaaS persuratan digital dan validasi Tanda Tangan Elektronik (TTE) berbasis *multi-tenant* untuk jenjang SMA/SMK.

- **Live Demo:** http://sipsuratsaas.ct.ws
- **Stack:** `Laravel 13.45.0` · `PHP 8.4.29` · `Blade` · `Tailwind CSS` · `Vite` · `SQLite / MySQL`
- **Keperluan:** Proyek UAS **Pemrograman Berbasis Web** — **Irfan Fadil, M.Kom**

> [!NOTE]
> Repositori ini merupakan dokumentasi dan kode sumber proyek **Ujian Akhir Semester (UAS)** Tahun Akademik 2026/2027 oleh **Kelompok 2 — Informatika 5B**, Universitas Sebelas April (UNSAP).

---

## Fitur Utama

| Fitur | Ringkasan |
| :--- | :--- |
| **Multi-Sekolah (Multi-Tenant)** | Ruang kerja data terpisah per sekolah dengan pendaftaran mandiri (**Daftarkan SMA / SMK Baru**). |
| **Agenda & Penomoran Otomatis** | Pencatatan surat masuk dan surat keluar terstruktur untuk mencegah duplikasi nomor. |
| **Kop Surat Resmi** | Pengaturan identitas dan kop surat khusus untuk masing-masing sekolah. |
| **Pengesahan TTE Berbasis PIN** | Validasi dokumen resmi oleh Kepala Sekolah menggunakan PIN otorisasi. |
| **Verifikasi Kode QR** | Pemeriksaan keaslian surat yang sudah disahkan melalui pemindaian kode QR publik. |
| **Antarmuka Responsif** | Beranda dan halaman login *landscape* dengan widget interaktif 2-tab. |

---

## Alur Kerja Sistem

```mermaid
flowchart LR
    A[Tata Usaha] -->|Draf & Nomor Otomatis| B[Agenda Surat]
    B -->|Ajukan| C[Kepala Sekolah]
    C -->|Validasi PIN TTE| D[Dokumen Sah + Kode QR]
    D -->|Pindai QR| E[Verifikasi Publik]
```

---

## Matriks Hak Akses

| Kewenangan | Super Admin | Admin Sekolah | Kepsek | TU | Publik |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Kelola daftar sekolah / tenant | ✅ | — | — | — | — |
| Kelola pengaturan, kop surat & pengguna sekolah | — | ✅ | — | — | — |
| Kelola agenda surat masuk, keluar & draf | — | — | — | ✅ | — |
| Pengesahan surat (TTE berbasis PIN) | — | — | ✅ | — | — |
| Verifikasi keaslian dokumen via kode QR | ✅ | ✅ | ✅ | ✅ | ✅ |

---

## Instalasi Lokal

**Prasyarat:** PHP >= 8.4 (`pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`), Composer, Node.js & NPM.

```bash
git clone [https://github.com/hasbyashshiddiq/sip-surat-saas.git](https://github.com/hasbyashshiddiq/sip-surat-saas.git)
cd sip-surat-saas

composer install && npm install
cp .env.example .env
php artisan key:generate

# Siapkan SQLite (Windows PowerShell: New-Item database\database.sqlite -ItemType File)
touch database/database.sqlite

php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Akses aplikasi di `http://127.0.0.1:8000`.

<details>
<summary><strong>Alternatif menggunakan MySQL lokal</strong></summary>

Buat database baru (misalnya `sip_surat`), ubah `DB_CONNECTION=mysql` serta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu jalankan:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

</details>

---

## Arsitektur Deployment & Keamanan

Pada hosting produksi **InfinityFree** (`sipsuratsaas.ct.ws`), direktori inti aplikasi dipisahkan dari *document root* agar konfigurasi sensitif tidak dapat diakses lewat URL:

```text
htdocs/
├── laravel_app/    # Inti Laravel (app, config, database, routes, vendor, .env)
├── build/          # Hasil kompilasi aset Vite
├── index.php       # Entry point diarahkan ke ./laravel_app/
└── .htaccess       # Aturan URL rewrite
```

- **Aset unggahan:** Dilayani melalui route fallback `/storage/{path}` karena batasan *symlink* di *shared hosting*.
- **Mode database:** Berjalan stabil dengan `SQLite` sebagai default produksi dan tetap kompatibel penuh dengan `MySQL`.
- **Keamanan:** File `.env`, `database/database.sqlite`, `/vendor`, `/node_modules`, serta skrip diagnostik sementara dikecualikan dari repositori. Mode produksi menggunakan `APP_ENV=production` dan `APP_DEBUG=false`.

---

## Panduan Pengujian Dosen (UAS)

1. Buka **beranda** di `http://sipsuratsaas.ct.ws` untuk meninjau tata letak dan widget interaktif 2-tab.
2. Buka **`/login`** untuk menguji halaman masuk *landscape* atau pendaftaran sekolah baru.
3. Masuk menggunakan akun pengujian (peran Super Admin / Admin / Kepsek / TU) untuk menguji batas hak akses.
4. Uji pembuatan draf surat, pengesahan TTE berbasis PIN, lalu verifikasi keaslian melalui kode QR.

> [!IMPORTANT]
> Demi keamanan server aktif, kredensial akun *live demo* tidak dicantumkan secara terbuka di repositori ini dan disampaikan terpisah bersama pengumpulan tugas. Untuk pengujian lokal, akun awal dapat dilihat di `database/seeders/DatabaseSeeder.php`.

---

## Batasan & Pengembangan Lanjut

- Versi ini berjalan di *shared hosting* gratis tanpa SLA produksi dan sertifikat SSL/TLS enterprise.
- Validasi TTE menggunakan PIN internal & kode QR aplikasi (belum terintegrasi sertifikat X.509 / PSrE).
- Rencana pengembangan: migrasi ke VPS + HTTPS, PostgreSQL/MySQL terkelola, notifikasi email berbasis *queue*, dan *automated testing*.

---

## Tim Pengembang — Kelompok 2

- **Mata Kuliah:** Pemrograman Berbasis Web
- **Dosen Pengampu:** Irfan Fadil, M.Kom
- **Kelas / Prodi:** Informatika 5B — Teknik Informatika, Universitas Sebelas April (UNSAP)

| No | Nama Lengkap | NIM |
| :---: | :--- | :---: |
| 1 | Hasby Ash-Shiddiq | `240160121042` |
| 2 | Oki Hoeruman | `240160121045` |
| 3 | Muhamad Abdul Rokib | `240160121071` |
| 4 | M. Inzaghi Dliyaul Awliya Romedona | `240160121127` |
| 5 | Rama Widia Jaya Saputra | `240160121100` |
