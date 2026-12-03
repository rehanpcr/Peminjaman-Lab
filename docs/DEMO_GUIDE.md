# Panduan demo akademik Ruang Kampus

Jalankan pada Laragon lokal menggunakan database demo dan seeder fasilitas sintetis. Gunakan terminal untuk membuat Admin dan aplikasi autentikator untuk enrollment. Buat akun User sintetis melalui menu Pengguna. Simpan kredensial di luar slide, screenshot, dan repository. Siapkan dua pengajuan pending dengan slot beririsan dan satu jadwal kosong. Pisahkan sesi User dan Admin dengan profil browser atau jendela privat.

| Langkah | Aksi | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Buka beranda sebagai tamu. | Preview fasilitas aktif tampil. |
| 2 | Masuk sebagai User. | Dasbor pribadi terbuka. |
| 3 | Cari fasilitas dan gunakan filter gedung. | Kartu berubah sesuai query. |
| 4 | Buka kalender dan pilih ruang. | Ketersediaan ruang tampil pada WIB. |
| 5 | Isi form valid dan konfirmasi. | Status menunggu persetujuan tampil. |
| 6 | Pakai slot yang sudah disetujui pada data demo. | Validasi server menolak bentrok. |
| 7 | Masuk sebagai Admin dan selesaikan 2FA. | Dasbor Admin tersedia setelah verifikasi. |
| 8 | Buka daftar pengajuan dan detail. | Data pengajuan dan histori tampil. |
| 9 | Setujui pengajuan pada slot kosong. | Status berubah menjadi disetujui. |
| 10 | Kembali ke sesi User dan lihat notifikasi. | Notifikasi keputusan dan status tampil. |
| 11 | Ajukan pembatalan booking mendatang. | Status pending batal, slot masih tertahan jika sebelumnya disetujui. |
| 12 | Putuskan pembatalan sebagai Admin. | Persetujuan melepaskan slot; penolakan mengembalikan status sebelumnya. |
| 13 | Edit fasilitas sintetis. | Perubahan tersimpan dan tampil pada katalog. |
| 14 | Tambah blokir pada slot kosong. | Kalender menandai blokir dan jadwal ditolak pada interval itu. |
| 15 | Buka laporan dan pilih periode. | Rekap berubah memakai data aktual. |
| 16 | Buka audit. | Aktivitas dicatat dan dapat ditinjau oleh Admin. |
| 17 | Buka viewport 390 × 980 dan drawer. | Navigasi mobile berfungsi, Escape menutup drawer dan fokus kembali. |
| 18 | Jelaskan kontrol keamanan. | Tunjukkan 2FA, akses berbasis role, proteksi konflik, histori dan audit. |

Katalog publik adalah preview beranda. Email reset perlu SMTP uji. Report tersedia melalui aplikasi tanpa endpoint ekspor. Demo loopback memakai data sintetis dan konfigurasi lokal.

## Verifikasi Phase 10

Gunakan akun dan data sintetis dalam lingkungan yang terisolasi. Untuk menunjukkan pemulihan akun, gunakan SMTP sink dan peragakan reset valid serta penolakan token bekas pakai tanpa menampilkan token. Tunjukkan hasil dua skenario paralel melalui laporan regresi MySQL. [Regresi](FINAL_REGRESSION_REPORT.md).
