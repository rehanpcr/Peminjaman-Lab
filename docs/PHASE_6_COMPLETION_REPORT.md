# Laporan Phase 6 · Refactoring halaman Ruang Kampus

Phase 6 menerapkan presentasi baru pada halaman Laravel yang aktif dengan shared layout Phase 5. Refactoring mempertahankan route, middleware, konfigurasi keamanan, layanan, model, dan skema database.

## Cakupan

| Batch | Implementasi | Referensi utama |
| --- | --- | --- |
| A | Hero dan kartu fasilitas publik, panel autentikasi, validasi, toggle kata sandi, dan adaptasi 2FA, recovery, konfirmasi serta reset | `2:2`, `2:69`, `2:124`, `2:168`, `2:213`, `10:1173`, `10:1199` |
| B | Dashboard dan daftar peminjaman, katalog dengan pencarian dan filter existing, informasi fasilitas dalam kartu, navigasi ke jadwal, kalender mandiri | `3:26`, `3:160`, `10:1226`, `10:1275` |
| C | Pengajuan dua panel, ringkasan ruang dinamis, pemilih native, dialog konfirmasi, pesan server dan status detail setelah pengajuan | `3:278`, `3:383`, `3:488`, `3:593`, `3:1723`, `10:1320` |
| D | Riwayat, detail dan histori status, pembatalan, notifikasi dan profil | `3:698`, `3:809`, `3:1037`, `3:1098`, `3:1175`, `3:1244`, `3:1313`, `3:1382`, `3:1451`, `3:1520`, `3:1571` |
| E | Statistik Admin, antrean pengajuan dan pembatalan, review dan modal keputusan | `9:428`, `9:609`, `9:739`, `9:832`, `9:1195`, `9:1310` |
| F | Daftar dan form fasilitas, gedung, akun, jadwal blokir dan profil Admin | `9:1564`, `9:1876`, `9:1966`, `9:2326`, `9:2698`, `9:2948` |
| G | Ringkasan laporan, filter, audit baca-saja dan pagination existing | `9:3124`, `9:3281`, `10:1648`, `10:1823` |
| H | Dialog dengan focus trap native, error per field, skeleton kalender, tabel keyboard-scroll, tombol disabled dan layout mobile | Variasi dialog desktop/mobile dan adaptasi design system |

## Bukti dan perbedaan

- [Manifest](FIGMA_REFERENCE_MANIFEST.md) memetakan 102 frame. Sebanyak 101 PNG diekstrak pada resolusi asli. PNG section sumber dipertahankan.
- [Verifikasi visual](VISUAL_VERIFICATION_REPORT.md) dan [regresi fungsional serta keamanan](REGRESSION_TEST_REPORT.md) mencatat cakupan pengujian dan perbedaan yang masih ada.
- State dan struktur yang memakai PNG aktual adalah `FIGMA_REFERENCE_AVAILABLE`. Route tanpa frame seperti keamanan akun, 2FA, reset, gedung dan kalender mandiri memakai `DESIGN_SYSTEM_ADAPTED`. Pemilih date/time/room tetap native; tanggal/waktu diproses dengan field existing. Tidak ada klaim pixel-perfect.
- Backend belum memiliki halaman katalog publik terpisah, route detail fasilitas, unggah foto fasilitas, filter baru pada daftar master tertentu, atau endpoint ekspor laporan. Beranda menampilkan preview. Informasi fasilitas ditampilkan dalam kartu katalog. Pengelolaan blokir memakai daftar/kalender dan form dengan route yang sudah ada. Pengajuan dan pembatalan mengikuti redirect serta transisi aktual. Tidak ada tombol yang menampilkan preview keamanan atau hasil yang belum dihitung server.
- Daftar master mempertahankan aksi pengelolaan akun melalui formulir existing. Status berhasil dan gagal memakai flash message serta validasi existing. Penanda konflik tidak disimpulkan dari slot kosong di antarmuka.
- MySQL terisolasi belum dapat dijangkau, sehingga dua tes konkurensi tetap dilewati. Pemeriksaan tersebut merupakan pekerjaan tersisa untuk penerimaan keamanan akhir.

## File implementasi

- `resources/css/{app,pages}.css`, `resources/js/{app,calendar,charts}.js`
- `resources/views/{landing,dashboard,catalog,calendar}.blade.php`
- `resources/views/auth/{login,challenge,confirm,forgot,reset}.blade.php`
- `resources/views/bookings/{create,index,show}.blade.php`
- `resources/views/account/{notifications,profile}.blade.php`
- `resources/views/admin/{master,report,audit}.blade.php`
- `resources/views/components/{shell,field,booking-table,auth-panel,route-tabs,confirm-dialog}.blade.php`
- Dokumen dan PNG dalam `docs/figma/extracted/` dan `docs/visual-verification/phase-6/`

Untuk QA akhir, uji konkurensi pada MySQL yang terisolasi dan jalankan state browser yang belum tercakup, terutama penolakan/konflik, perubahan status akun, pengiriman reset melalui SMTP uji, dan pengujian keyboard lintas browser.
