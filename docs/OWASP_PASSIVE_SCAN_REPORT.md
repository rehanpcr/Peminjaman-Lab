# Pemeriksaan keamanan pasif

**OWASP ZAP — BLOCKED.** Executable ZAP dan Java tidak tersedia pada pemeriksaan tool lokal. Audit melakukan pemeriksaan HTTP pasif manual terhadap origin loopback HTTPS yang diisolasi. Tidak ada active scan atau lalu lintas ke sistem kampus/produksi.

| Pemeriksaan | Observasi | Klasifikasi |
| --- | --- | --- |
| Sertifikat HTTPS | Klien memverifikasi sertifikat dan nama localhost menggunakan trust khusus fixture. Login merespons HTTP 200. | Informational |
| Header | HSTS, CSP, X-Frame-Options DENY, nosniff dan Cache-Control no-store hadir pada respons login. | Informational |
| Cookie | Cookie sesi HTTPS memakai Secure, HttpOnly dan SameSite=Lax. Nilai cookie diproses di memori. | Informational |
| Mixed content | HTML login yang diperiksa tidak merujuk subresource HTTP. | Informational |
| Pengungkapan | Respons login tidak memuat marker konfigurasi yang diperiksa. Config dan file rahasia berada di luar public root. Test error server terpisah memverifikasi pesan generik. | Informational |
| Perlindungan akses | Tamu yang meminta audit Admin dialihkan ke login. Uji role dan ownership dilakukan oleh PHPUnit serta browser sintetis. | Informational |
| SMTP dan reset | Dua pesan sintetis diterima sink loopback. Token, cookie dan kata sandi tidak dicatat. | Informational |
| Cakupan scanner | Hasil scanner ZAP dan klasifikasi alert ZAP belum tersedia. | Environment limitation |

Tidak ada confirmed vulnerability yang muncul dalam pemeriksaan pasif terbatas ini. Untuk melanjutkan, pasang ZAP Windows sesuai petunjuk resmi serta Java 17 atau lebih baru. Jalankan browser melalui ZAP hanya terhadap instance loopback sintetis. Gunakan lalu lintas normal dan tunggu antrean passive scan selesai. Simpan temuan yang sudah disanitasi. [Unduhan resmi ZAP](https://www.zaproxy.org/download/) · [Dokumentasi pemindaian pasif](https://www.zaproxy.org/docs/desktop/start/features/pscan/)
