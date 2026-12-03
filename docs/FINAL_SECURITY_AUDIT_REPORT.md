# Audit keamanan akhir

Audit terbatas pada source Laravel, suite existing, pemeriksaan konfigurasi nonrahasia, dan lingkungan lokal sintetis. Tidak ada pengujian aktif terhadap layanan kampus atau produksi. OWASP ZAP tidak ditemukan pada pemeriksaan tool lokal, sehingga hasil pemindaian ZAP tidak tersedia.

| Area | Metode | Bukti dan batas cakupan |
| --- | --- | --- |
| Autentikasi, 2FA, session, pemulihan | PHPUnit AccountSecurityTest, inspeksi Fortify dan AccountSecurity | Login, logout, sesi, rate limit, enrollment Admin, penolakan OTP dan replay recovery, serta reset satu kali tercakup. SMTP dan expiry reset pada deployment belum dibuktikan ulang. |
| Otorisasi dan ownership | PHPUnit CampusBookingTest, inspeksi Policies, middleware dan route | Akses Admin, objek milik pengguna lain dan keputusan pembatalan ditolak server pada kasus suite. Pembatasan UI bukan kontrol keamanan. |
| Validasi, output dan CSRF | FormRequest, Blade, query builder, PHPUnit | State tidak dikenal, tanggal invalid, proteksi role/status, escaping dan penolakan request tanpa CSRF pada suite. Binding parameter diperiksa pada query bersangkutan. Tidak ada klaim cakupan payload ekstensif. |
| Integritas jadwal | PHPUnit pada MySQL 8.0.30/InnoDB, akun dan schema khusus pengujian | Dua uji paralel lulus, mencakup dua approval bersamaan dan approval bersamaan dengan blokir. Suite juga mencakup rollback, slot berdampingan dan penahanan slot pada pembatalan tertunda. |
| Audit dan minimisasi | Inspeksi AuditLogService, model, route, scope dan suite | Model audit menolak mutasi yang diuji, history dan kontrol transaksi terverifikasi, route audit tidak membuka edit/hapus. Grant produksi belum dikonfirmasi. |
| HTTPS dan konfigurasi | PHPUnit, inspeksi config dan pemeriksaan ignore Git | Pemeriksaan header/cookie dan kontrak HTTPS pada suite. Lingkungan aktif lokal HTTP memakai pengecualian konfigurasi lokal. Verifikasi sertifikat dan cookie di deployment masih diperlukan. |

Tidak ada kerentanan Critical atau High yang terkonfirmasi dalam cakupan pemeriksaan ini. Composer audit melaporkan nihil advisory pada lockfile, npm audit melaporkan nol vulnerability, dan Larastan serta Pint lulus. Hasil tersebut terbatas pada cakupan alat dan waktu pengujian. [Register remediasi](REMEDIATION_REGISTER.md) memuat bukti yang masih diperlukan untuk penerimaan.

GET pasif ke login lokal mengembalikan HTTP 200, CSP, frame deny, nosniff, referrer policy, cookie sesi HttpOnly dan SameSite Lax. Secure tidak diaktifkan pada HTTP loopback lokal. Query grant pada instance demo yang terisolasi menunjukkan INSERT dan SELECT pada audit serta histori status. Tidak ada isi cookie, token atau kredensial yang dicatat.

## Verifikasi Phase 10

TLS loopback tervalidasi dengan CA uji. Pemeriksaan manual mencatat CSP, HSTS, proteksi framing dan cookie Secure, HttpOnly, SameSite=Lax. Composer dan npm melaporkan nol advisori. ZAP pasif BLOCKED karena ZAP dan Java tidak tersedia. [Bukti dan batas pemeriksaan pasif](OWASP_PASSIVE_SCAN_REPORT.md).
