# CampusBooking — Sistem Peminjaman Ruangan dan Laboratorium

CampusBooking adalah prototipe akademik untuk mengelola peminjaman fasilitas kampus. Pengguna dapat memeriksa ketersediaan ruangan, mengajukan peminjaman atau pembatalan, dan memantau keputusan melalui notifikasi.

## Fitur

| Pengguna | Administrator |
| --- | --- |
| Melihat katalog fasilitas dan kalender ketersediaan | Mengelola gedung, ruangan, laboratorium, dan jadwal blokir |
| Mengajukan peminjaman dan pembatalan | Menyetujui atau menolak peminjaman dan pembatalan |
| Melihat riwayat, notifikasi, dan profil pribadi | Mengelola akun pengguna, melihat laporan, dan meninjau audit log |

Aplikasi menggunakan Laravel 12, PHP 8.3, MySQL 8/InnoDB, Blade, Tailwind CSS 4, Alpine.js, Vite, FullCalendar, dan Chart.js. Laravel Fortify menangani autentikasi, termasuk TOTP wajib untuk administrator.

## Menjalankan di Laragon

Siapkan Laragon dengan PHP 8.3, ekstensi PDO MySQL, OpenSSL, mbstring dan intl, serta MySQL 8, Composer dan Node.js.

1. Klon repositori dan siapkan aplikasi.

   ```powershell
   git clone https://github.com/rehanpcr/Peminjaman-Lab.git
   Set-Location Peminjaman-Lab
   Copy-Item .env.example .env
   composer install
   php artisan key:generate
   npm ci
   npm run build
   ```

2. Buat database MySQL dan akun khusus aplikasi. Isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sesuai konfigurasi lokal. Atur `APP_URL` sesuai alamat yang akan dibuka di browser.

3. Jalankan migrasi dan buat administrator pertama. Seeder menambahkan gedung dan fasilitas fiktif. Perintah administrator meminta kata sandi secara interaktif.

   ```powershell
   php artisan migrate --seed
   php artisan campus:admin admin@example.test --name="Admin Demo"
   ```

4. Arahkan *document root* virtual host Laragon ke direktori `public`. Untuk memakai server PHP lokal, jalankan perintah berikut dan buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

   ```powershell
   php -S 127.0.0.1:8000 -t public
   ```

5. Masuk sebagai administrator, pindai kode QR dengan aplikasi autentikator, dan masukkan kode TOTP. Buka menu **Pengguna** untuk membuat akun pengguna demo.

Untuk virtual host HTTPS, gunakan URL HTTPS di `APP_URL` dan atur `APP_REQUIRE_HTTPS=true`. Pengiriman tautan reset kata sandi memerlukan konfigurasi SMTP. Mailer `array` bawaan menyimpan pesan hanya selama permintaan berlangsung.

## Pengujian

```powershell
php artisan test
php vendor/bin/phpstan analyse --memory-limit=512M
php vendor/bin/pint --test
composer audit --locked
npm audit
```

PHPUnit menggunakan SQLite in-memory secara bawaan dan memerlukan ekstensi PDO SQLite. Untuk menjalankan dua pengujian konkurensi, gunakan database MySQL khusus pengujian yang namanya berakhiran `_test`. Atur variabel lingkungan `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` untuk database tersebut. Suite pengujian menjalankan migrasi dan mereset skema pengujian.

### Menjalankan suite pada MySQL terisolasi

Buat schema kosong misalnya `campus_booking_test` pada MySQL 8 dengan InnoDB. Buat akun khusus pengujian dengan izin migrasi dan perubahan data hanya pada schema itu. Gunakan terminal PowerShell terpisah dari server aplikasi dan isi host serta port sesuai instance pengujian. Pastikan nama database dan akun efektif sudah benar sebelum menjalankan suite.

```powershell
$env:DB_CONNECTION = 'mysql'
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_DATABASE = 'campus_booking_test'
$env:DB_USERNAME = 'campus_booking_test'
$env:DB_URL = ''
$env:DB_PASSWORD = [System.Net.NetworkCredential]::new('', (Read-Host 'Kata sandi database pengujian' -AsSecureString)).Password
try { php vendor/bin/phpunit } finally { Remove-Item Env:DB_PASSWORD }
```

Suite MySQL membangun ulang skema tersebut. Gunakan database pengujian yang boleh dihapus dan periksa bahwa laporan menandai dua kasus `RoomConcurrencyTest` sebagai lulus.

## Operasi dan troubleshooting

- Jika aplikasi menampilkan error koneksi, periksa bahwa MySQL berjalan, port sesuai, PDO MySQL aktif, dan akun dapat mengakses database yang dipilih.
- Jika muncul error aset Vite, gunakan versi Node yang memenuhi syarat paket dan ulangi `npm ci` serta `npm run build`. Web root Laragon harus menunjuk ke `public`.
- Aktifkan HTTPS dengan sertifikat tepercaya sebelum membuka aplikasi di luar loopback. Simpan `.env`, kunci, dump dan log privat di luar web root. Pengguna runtime sebaiknya terpisah dari akun migrasi. Batasi grant audit menjadi SELECT dan INSERT.
- Untuk demo, ikuti [panduan data dan skenario sintetis](docs/DEMO_GUIDE.md). Laporan tersedia dalam aplikasi. Pengiriman email reset memerlukan SMTP yang dikonfigurasi.

## Dokumentasi

- [Matriks kebutuhan fungsional dan keamanan](docs/requirements.md)
- [Kontrol keamanan, verifikasi, dan panduan deployment](docs/security.md)
- [Penerimaan proyek dan status rilis](docs/FINAL_PROJECT_ACCEPTANCE_REPORT.md)

## Verifikasi Phase 10

Kandidat demo akademik telah diuji pada Chrome, Edge, Firefox dan MySQL 8. Lingkungan uji memverifikasi HTTPS dan pemulihan kata sandi melalui SMTP lokal. Lihat [penerimaan akhir](docs/FINAL_PROJECT_ACCEPTANCE_REPORT.md) dan [catatan rilis](docs/FINAL_RELEASE_NOTES.md).
