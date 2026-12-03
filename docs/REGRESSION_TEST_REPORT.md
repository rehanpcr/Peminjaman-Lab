# Pengujian regresi

| Pemeriksaan | Baseline | Setelah Phase 4 |
| --- | --- | --- |
| CampusBookingTest dan AccountSecurityTest dalam SQLite in-memory | Lulus | Lulus |
| Jumlah tes yang dijalankan dan asersi | 15 lulus, 224 asersi | 15 lulus, 224 asersi |
| RoomConcurrencyTest | 2 dilewati | 2 dilewati |
| Vite production build | Tidak dijalankan pada baseline | Lulus |
| git diff --check | Tidak ada perubahan tracked | Lulus |

Suite berjalan dengan PHP 8.3.37, PHPUnit 11.5.58, SQLite `:memory:` dan DB_URL kosong. Fixture menggunakan skema sementara. Database aplikasi dan sumber pengujian tidak diubah. Tidak ditemukan regresi pada cakupan suite. Interaksi browser per halaman, console pada route autentikasi, dan konkurensi MySQL belum diverifikasi ulang dalam fase ini.

## Phase 5

- Vite build dan pemeriksaan whitespace Git lulus. Suite fungsional dan keamanan SQLite kembali menghasilkan 15 lulus dan 224 asersi, sama dengan baseline.
- Browser memakai database SQLite terisolasi. Login User, login Admin dengan challenge 2FA dan kode pemulihan sintetis, menu sesuai peran, state aktif, penghitung notifikasi, dropdown profil/notifikasi, dan logout melalui form dengan CSRF lulus. User biasa menerima HTTP 403 pada laporan Admin.
- Menu mobile mengikuti pengujian fokus awal, Escape dan pengembalian fokus, `aria-expanded`, resize ke desktop, serta lebar dokumen pada 390 px. Pemeriksaan akhir tidak mencatat exception JavaScript atau `console.error`.
- Pemeriksaan awal menemukan overflow sementara saat perubahan viewport. Dropdown kini ditutup pada perubahan breakpoint, dan pemeriksaan lebar dilakukan setelah layout stabil. Fixture notifikasi awal juga diperbaiki agar memakai kontrak data aplikasi. Pengujian browser akhir lulus.
- Konfigurasi kredensial MySQL pengujian lokal tersedia, tetapi listener terisolasi di `127.0.0.1:33306` tidak dapat dijangkau. Dua tes konkurensi dilewati. Tidak ada reset database aplikasi.

## Phase 6

- Build Vite dan suite PHP 8.3.37 dijalankan setelah setiap batch A–H. Hasil akhir sama dengan baseline: 15 tes lulus, 224 asersi, 2 tes MySQL dilewati. Pengujian existing mencakup otorisasi, CSRF, siklus status, penolakan, bentrok, notifikasi, reset dan integritas audit. Git diff tidak memuat perubahan pada `app`, `routes`, `database` atau `config`.
- Browser memverifikasi kredensial salah, toggle visibilitas, login User, 2FA Admin melalui kode pemulihan sintetis, pengiriman booking melalui dialog, permintaan pembatalan, dan keputusan setuju melalui tombol asli. Ia juga membuka katalog, kalender, riwayat, detail, notifikasi, profil, daftar/form master data, laporan dan audit.
- Pemeriksaan browser awal menemukan overflow pada halaman buat blokir di 390 px. Grid form dipecah menjadi satu kolom untuk viewport kecil, lalu browser sweep untuk F–H, build dan tes PHPUnit lulus. Tidak ada error konsol JavaScript teramati pada sweep akhir untuk F–H.
- Pengiriman email SMTP, seluruh kombinasi state browser prototipe, dan konkurensi MySQL belum diuji ulang. Listener test MySQL masih tidak terjangkau dan database aplikasi aktif tidak dipakai.
