# Register remediasi

| ID | Severity | Jenis | Temuan dan dampak | Penyelesaian / bukti yang diperlukan | Status |
| --- | --- | --- | --- | --- | --- |
| QA-01 | Medium | Kesenjangan verifikasi | Belum ada pemeriksaan pasif OWASP ZAP atau ekuivalen yang lengkap. | Jalankan pemindaian pasif pada instance sintetis yang diotorisasi dan triase temuannya. | BLOCKED oleh ketersediaan alat |
| QA-02 | Medium | Kesiapan target | Sertifikat TLS, cookie Secure, grant audit append-only, retensi backup dan SMTP belum diverifikasi pada host produksi. | Uji target yang sah, cek konfigurasi tanpa mencatat secret, dan lakukan restore drill. | BLOCKED oleh belum adanya target |
| QA-03 | Low | Kompatibilitas | Chrome lulus pada audit utama dan Edge lulus smoke login. Firefox belum terverifikasi di mesin audit. | Ulangi alur utama lintas browser dengan data sintetis. | PARTIAL |
| QA-04 | Informational | Visual | Beberapa state individual dan fitur prototipe belum punya padanan, termasuk katalog publik penuh dan ekspor laporan. | Pertahankan cakupan route yang berlaku. Jika diperlukan fitur baru, sepakati route, data, kebijakan, dan pengujian sebelum mengubah backend. | PARTIAL |
| QA-05 | Informational | Dokumentasi | PRD lengkap dan System Specification berdiri sendiri belum tersimpan di repo. PRD asli tersedia dari lampiran proyek. | Selaraskan versi dokumen proyek dengan tim sebelum serah terima. | PARTIAL |
| QA-06 | Low | Visual | Proporsi form serta lokasi alert bentrok berbeda dari frame `3:383`. | Sesuaikan grid dan tempatkan alert validasi server dekat ringkasan. Jalankan ulang browser dan PHPUnit. | RESOLVED |

Severity di atas menunjukkan prioritas remediasi dan verifikasi. Audit ini tidak mengonfirmasi kerentanan baru Critical atau High. Perubahan backend memerlukan persetujuan terpisah dan pengujian regresi.

## Verifikasi Phase 10

Firefox, SMTP lokal, TLS loopback dan kontrol secret lokal telah diverifikasi. Gap matriks ditutup dengan 34 pasangan bukti dan tiga pengecualian. Verifikasi ZAP pasif dan kontrol operasional target produksi tetap terbuka. Dialog keputusan dan penonaktifan akun kini menyebut tindakan secara eksplisit. [Catatan rilis](FINAL_RELEASE_NOTES.md).
