# Kompatibilitas browser Phase 10

Pengujian dilakukan dengan Playwright pada Windows, PHP 8.3 dan SQLite sintetis yang khusus dipakai audit. Browser dan paket pengujian dipasang di direktori privat workspace. Dependency aplikasi tidak berubah.

| Browser | Versi | Viewport | Hasil |
| --- | --- | --- | --- |
| Firefox Playwright | 159.0 | 1440 × 1024, 390 × 980, 320 × 568 | 39 pemeriksaan responsive pada 13 route/konteks, tanpa overflow atau exception JavaScript yang teramati. |
| Chrome | 158.0.8127.37 | 390 × 980 | Login, toggle kata sandi, drawer dengan Escape, input ruang/tanggal/waktu, batal dialog dan notifikasi lulus. Bukti fase sebelumnya mencakup 154 pemeriksaan Chrome. |
| Microsoft Edge | 158.0.4370.45 | 390 × 980 | Smoke interaktif yang sama lulus. Fase sebelumnya mencakup smoke login desktop dan mobile. |

Alur Firefox mencakup login User, login Admin dan challenge 2FA dengan recovery sintetis, dasbor kedua peran, filter katalog, kalender, pengajuan, riwayat, pembatalan, keputusan Admin, akun, laporan dan audit. Kontrol tanggal/waktu dan ruang diuji melalui input native Firefox. Fokus drawer kembali ke pemicu setelah Escape. Modal batal dan konfirmasi mempertahankan submitter yang sesuai. Dropdown akun dan pesan flash diverifikasi.

Status **PASS** untuk cakupan demo. Popup native dapat berbeda bentuk antar platform. Pengujian ini tidak menyatakan semua versi browser/OS kompatibel maupun kepatuhan aksesibilitas penuh. [Screenshot Phase 10](visual-verification/phase-10/)
