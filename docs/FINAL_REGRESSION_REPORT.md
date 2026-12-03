# Regresi akhir

| Pemeriksaan | Lulus | Gagal | Dilewati | Bukti |
| --- | ---: | ---: | ---: | --- |
| Baseline SQLite | 15 | 0 | 2 | 224 asersi |
| Audit SQLite in-memory | 15 | 0 | 2 | 224 asersi, sesuai baseline |
| Audit MySQL 8.0.30/InnoDB | 17 | 0 | 0 | 240 asersi, dua tes paralel dibuktikan |
| Vite build | 1 | 0 | 0 | Produksi build selesai |
| Composer audit / npm audit | 2 | 0 | 0 | Tidak ada advisory Composer; npm melaporkan nol vulnerability |
| Larastan / Pint | 2 | 0 | 0 | Analisis dan style lulus |

Chrome CDP memeriksa 22 route/konteks pada tujuh viewport, menghasilkan 154 pemeriksaan. Tidak ada overflow dokumen atau error JavaScript yang tercatat. Pengujian fitur serta browser tidak memakai database aplikasi aktif.

Setelah remediasi tampilan konflik, browser Chrome menjalankan kembali 154 pemeriksaan dengan hasil yang sama. Smoke Edge pada login lulus di lebar 1440, 390, dan 320 px.

Pengukuran NFR-01 dilakukan pada satu instance PHP 8.3 dengan SQLite sintetis berisi enam fasilitas. Browser melakukan lima request berautentikasi secara berurutan untuk pencarian katalog dan mengukur waktu sampai body selesai dengan `performance.now()`. Semua HTTP 200, 131–148 ms, di bawah target PRD 3 detik untuk dataset uji ini. Pengukuran lokal ini tidak mewakili beban produksi.

Dump demo sintetis dipulihkan pada schema MySQL baru, menghasilkan 6 ruangan, 5 catatan migrasi, dan 0 akun. Hak runtime demo diperiksa untuk audit dan history, masing-masing INSERT/SELECT. Backup skala produksi dan target operasional dipisahkan.

## Verifikasi Phase 10

MySQL 8.0.30/InnoDB menjalankan 17 tes dan 240 asersi, termasuk kedua skenario paralel. SQLite menjalankan 15 tes dan 224 asersi dengan dua skip khusus MySQL. Vite, Pint, Larastan, Chrome/Edge smoke dan Firefox E2E lulus. [Cakupan browser](CROSS_BROWSER_TEST_REPORT.md).
