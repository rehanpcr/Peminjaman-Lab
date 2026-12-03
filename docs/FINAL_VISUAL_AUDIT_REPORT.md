# Audit visual akhir

## Referensi dan cakupan

Ada 102 frame utama/varian pada inventaris dan 101 crop 1×. Selisihnya adalah `11:1295` Prototype · titik mulai, yaitu pengantar skenario tanpa padanan route produksi dan tanpa PNG section lokal. Matriks memetakan 64 frame ke screenshot layar atau state terdekat. Sebanyak 37 frame memiliki padanan atau referensi desain tetapi belum punya screenshot individual yang dipasangkan. Satu frame pengantar berada di luar tampilan aplikasi. Bukti terdiri dari 70 screenshot Phase 6, 35 screenshot audit Phase 7, 12 screenshot shell Phase 5 dan satu fixture status. [Matriks cakupan](FINAL_VISUAL_COVERAGE_MATRIX.md)

Perbandingan desktop memakai 1440 × 1024 dan memeriksa hero, panel login, sidebar, breadcrumb, grid dashboard, tabel, status, form, serta dialog. Variasi seperti filter tambahan, jumlah data, slot dan timeline mengikuti kontrak aplikasi. Susunan katalog penuh, grafik tambahan, preview fasilitas publik, dan keputusan yang berbeda menghasilkan perbedaan visual yang dicatat, bukan penggantian fungsi dengan data Figma.

Sebagai remediasi langsung berdasarkan frame konflik `3:383`, panel pengajuan desktop disesuaikan ke proporsi 668:410, pesan validasi server dipindah ke bawah ringkasan fasilitas, dan tombol utama mengikuti warna navy. Pada mobile, ringkasan dengan error tampil sebelum form. Validasi tetap dikirim oleh server. [Konflik Figma](figma/extracted/User%20Pages/3-383.png) · [Hasil browser](visual-verification/phase-7/booking-conflict.png)

## Responsive dan state

Chrome CDP memeriksa 22 route/konteks pada 1440 × 1024, 1280 × 800, 1024 × 768, 768 × 1024, 390 × 980, 375 × 812, dan 320 × 568. Total 154 pemeriksaan tanpa overflow dokumen. Tabel tetap dapat digulir dalam kontainernya. Edge headless meluluskan smoke login pada 1440, 390 dan 320 px. Firefox tidak tersedia untuk pemeriksaan ulang.

Tambahan bukti meliputi OTP salah, booking lampau, kapasitas invalid, overlap, konflik approval, penolakan, persetujuan dan penolakan pembatalan, aktivasi dan penonaktifan akun, fasilitas tersimpan, serta blokir tersimpan. State pengajuan valid, modal dan toggle kata sandi juga tercatat pada Phase 6. Loading sengaja tidak ditahan secara artifisial untuk screenshot. Sebagian state prototipe belum tersedia sebagai pasangan gambar satu-satu.

2FA, recovery, lupa/reset, gedung, kalender mandiri dan state tambahan dilaporkan sebagai **DESIGN_SYSTEM_ADAPTED**. Status visual akhir **PARTIAL** karena perbandingan state individual belum mencakup seluruh varian. Status responsive **PASS** pada cakupan browser yang diuji.

## Aksesibilitas

Inspeksi meliputi label, nama tombol, alert server, heading, teks badge, dan fokus yang terlihat. Bukti browser Phase 5 memeriksa fokus awal drawer, Escape dan pengembalian fokus. Dialog keputusan memakai dialog native dan submitter tetap dipertahankan. Sampel kontras hasil perhitungan sRGB berkisar 4,55:1 untuk teks muted pada latar, 5,17:1 untuk putih pada biru, 6,15:1 untuk badge pending, dan 6,80:1 untuk badge ditolak. axe-core dan pembaca layar tidak dijalankan pada audit ini. Tidak ada klaim kepatuhan WCAG penuh.

## Verifikasi Phase 10

98 node memiliki bukti aplikasi. Tiga crop dikecualikan dengan alasan per node, dan pengantar prototipe tidak memiliki crop. Tambahan 36 screenshot Firefox membawa total bukti aplikasi ke 154. Fidelity tetap PARTIAL karena variasi kontrol native, dialog operasional dan konten sintetis. [Matriks visual](FINAL_VISUAL_COVERAGE_MATRIX.md).
