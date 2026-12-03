# Pengujian fungsional akhir

Audit memakai PRD asli dan matriks proyek `docs/requirements.md`. Seluruh 20 FR dipetakan pada [matriks akhir](FINAL_REQUIREMENTS_TRACEABILITY_MATRIX.md). Tidak ditemukan kegagalan pada cakupan FR mandatory yang diuji.

| Area | Bukti aktual |
| --- | --- |
| Akses User, catalog dan jadwal | Browser login, redirect route terproteksi, dashboard, pencarian fasilitas, kalender dan riwayat. PHPUnit mencakup filter, kontrak feed dan kepemilikan booking. |
| Booking User | Phase 6 browser mengirim booking valid. Audit akhir menolak overlap dan peserta di atas kapasitas pada form riil, menampilkan booking lampau tanpa aksi pembatalan, serta mengajukan pembatalan pada dua booking yang memenuhi syarat. |
| Akun dan notifikasi | Browser memperbarui profil dan logout. PHPUnit mencakup notifikasi setelah commit, akses hanya untuk penerima, dan akun nonaktif. |
| Admin dan keputusan | Browser menyelesaikan 2FA, mendapati konflik saat approval, menolak permintaan lain, menyetujui pembatalan dan menolak pembatalan dari status disetujui. Bukti sebelumnya juga mencakup approval valid. |
| Master data, laporan, audit | Browser memperbarui fasilitas, menyimpan blokir serta menonaktifkan dan mengaktifkan akun. PHPUnit mencakup CRUD yang berlaku, gedung, filter laporan, audit dan larangan edit/hapus log. |
| Paralel dan rollback | PHPUnit MySQL lulus termasuk dua kasus paralel, rollback dan konflik saat pembatalan pending. |

Ekspor laporan tidak tersedia pada route aplikasi. Pengujian SMTP delivery dan kombinasi input di luar skenario formal di atas belum dilakukan. Semua mutasi browser memakai database SQLite sintetis, terpisah dari database aktif.

## Verifikasi Phase 10

Firefox menjalankan alur User dan Admin, termasuk perubahan akun, 2FA, keputusan booking dan pembatalan. SMTP sink menerima dua pesan sintetis. Reset valid berhasil. Token tidak valid, kedaluwarsa dan bekas pakai ditolak. Respons untuk akun dikenal dan tidak dikenal sama. [Laporan browser](CROSS_BROWSER_TEST_REPORT.md).
