# Catatan rilis · v1.0.0-academic

Ruang Kampus merupakan rilis demo akademik dengan autentikasi dan Admin 2FA, katalog, kalender, pengajuan dan pembatalan, pengelolaan master data, notifikasi, laporan serta audit log.

- Phase 10 melengkapi bukti visual individual, pengujian lintas browser, HTTPS loopback dan SMTP reset terisolasi.
- Dialog persetujuan/penolakan menyampaikan tindakan yang dipilih. Tindakan penolakan dan nonaktif menggunakan gaya destructive dari sistem desain. Import ikon dan CSS yang tidak terpakai dibersihkan.
- Dua tes konkurensi pada MySQL/InnoDB tetap lulus. Kontrol dan backend aplikasi dipertahankan.
- Katalog publik berisi preview. Laporan tersedia pada aplikasi. Popup tanggal/waktu menyesuaikan browser. ZAP tidak tersedia saat audit. Production readiness menunggu verifikasi host.

Pesan commit `Finalize Ruang Kampus academic release and QA evidence`. Tag rilis `v1.0.0-academic`. Rilis ini mencakup commit dan tag lokal. Publikasi remote dan deployment berada di luar cakupan otorisasi. [Laporan Phase 10](PHASE_10_COMPLETION_REPORT.md)
