# SIP Surat — Portal Multi-Sekolah SMA / SMK

Aplikasi web SaaS persuratan digital dan validasi Tanda Tangan Elektronik (TTE) berbasis multi-sekolah untuk jenjang SMA/SMK. Aplikasi ini mendukung pengelolaan surat masuk, surat keluar, kop surat resmi, penomoran otomatis, pengesahan TTE berbasis PIN, serta verifikasi keaslian dokumen melalui kode QR.

- **Live Demo:** http://sipsuratsaas.ct.ws
- **Repositori:** https://github.com/hasbyashshiddiq/sip-surat-saas

## Fitur Utama

- **Arsitektur Multi-Sekolah (Multi-Tenant):** Pendaftaran akun SMA/SMK baru secara mandiri dengan ruang kerja terpisah per sekolah.
- **Agenda & Penomoran Otomatis:** Pencatatan surat masuk dan surat keluar lengkap dengan penomoran otomatis dan kop surat resmi.
- **Pengesahan TTE Kepala Sekolah:** Validasi dan tanda tangan elektronik surat menggunakan PIN Kepala Sekolah.
- **Verifikasi Kode QR:** Pemeriksaan keaslian dokumen yang telah disahkan melalui pemindaian kode QR.
- **Manajemen Peran Pengguna:** Pemisahan hak akses untuk Super Admin, Admin Sekolah, Kepala Sekolah, dan Tata Usaha (TU).
- **Antarmuka Modern & Responsif:** Halaman beranda dan login landscape yang dilengkapi widget interaktif 2-tab.

## Tech Stack

- **Backend:** Laravel 13 (`13.45.0`), PHP `8.4`
- **Frontend:** Blade Template, Tailwind CSS, Vite
- **Database:** SQLite (default lokal & deployment ringan) / kompatibel dengan MySQL
- **Deployment:** InfinityFree (`sipsuratsaas.ct.ws`)

## Struktur Peran Pengguna

| Peran | Fungsi Utama |
| --- | --- |
| Super Admin | Memantau dan mengelola seluruh sekolah/tenant terdaftar |
| Admin Sekolah | Mengelola pengaturan sekolah, kop surat, dan pengguna |
| Kepala Sekolah | Memeriksa dan mengesahkan surat dengan TTE berbasis PIN |
| Tata Usaha (TU) | Mengelola agenda surat masuk, surat keluar, dan draf surat |

## Instalasi & Menjalankan di Lokal

### Prasyarat
- PHP >= 8.4 (ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- Node.js & NPM

### Langkah Instalasi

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

3. **Salin file environment & buat application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan database (SQLite)**
   Pastikan `DB_CONNECTION=sqlite` di file `.env`, lalu buat file database kosong jika belum ada:
   ```bash
   touch database/database.sqlite
   ```
   *(Pengguna Windows PowerShell dapat menjalankan: `New-Item database\database.sqlite -ItemType File`)*

5. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Tautkan storage publik**
   ```bash
   php artisan storage:link
   ```

7. **Build aset frontend & jalankan server lokal**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`.

## Catatan Deployment (Shared Hosting / InfinityFree)

- Kode inti Laravel ditempatkan di `htdocs/laravel_app/`, sedangkan isi folder `public/` berada di `htdocs/` dengan penyesuaian path pada `index.php` dan rewrite pada `.htaccess`.
- File unggahan publik dilayani melalui route fallback `/storage/{path}` karena batasan symlink pada shared hosting.
- Pada produksi, pastikan `APP_ENV=production`, `APP_DEBUG=false`, dan tidak ada file skrip diagnostik sementara di folder publik.

## Akun Uji Coba

Untuk alasan keamanan, kredensial produksi tidak ditulis secara terbuka di repositori ini.
- **Pendaftaran baru:** Gunakan tombol **Daftarkan SMA / SMK Baru** di halaman `/login`.
- **Lokal:** Periksa akun bawaan pada `database/seeders/DatabaseSeeder.php` setelah menjalankan `php artisan migrate --seed`.
- **Penilaian dosen:** Kredensial akun pengujian dapat dikirimkan terpisah bersama pengumpulan tugas jika diperlukan.

## Tim Pengembang (Kelompok 2)

- **Kelas:** Informatika 5B
- **Program Studi:** Teknik Informatika — Universitas Sebelas April (UNSAP)
- **Mata Kuliah:** Pemrograman Berbasis Web
- **Dosen Pengampu:** Irfan Fadil, M.Kom

| No | Nama | NIM |
| --- | --- | --- |
| 1 | Hasby Ash-Shiddiq | 240160121042 |
| 2 | Oki Hoeruman | 240160121045 |
| 3 | Muhamad Abdul Rokib | 240160121071 |
| 4 | M. Inzaghi Dliyaul Awliya Romedona | 240160121127 |
| 5 | Rama Widia Jaya Saputra | 240160121100 |
