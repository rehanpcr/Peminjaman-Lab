# Rencana refactoring UI Ruang Kampus

Fase 1 selesai melalui inspeksi repositori dan `php artisan route:list`. Fase 2 terverifikasi untuk struktur, dimensi, palet, serta konteks dan screenshot komponen Status. Figma MCP menolak konteks frame lain yang dicoba karena batas panggilan paket Starter. Fase 3 memetakan frame dari metadata ke route yang ada. Detail perubahan visual per layar perlu dikonfirmasi dari konteks dan screenshot masing-masing. Dokumen ini merupakan satu-satunya perubahan.

## Fase 1 · Inventaris Laravel

- Laravel 12 dengan PHP 8.3 sebagai target proyek, MySQL 8/InnoDB, Eloquent, Blade, Tailwind CSS v4, Vite dan Alpine CSP. Inter Variable, Lucide, FullCalendar + Luxon (`Asia/Jakarta`), dan Chart.js berjalan melalui aset Vite.
- `CampusController` menyediakan landing, dashboard berdasarkan peran, katalog, kalender dan feed JSON, laporan serta audit. `BookingController` menangani daftar, pembuatan, detail dan transisi peminjaman. `MasterDataController` menangani gedung, ruangan, blokir dan akun. `AccountController` menangani profil, keamanan, enrollment dan notifikasi. Fortify menangani login, logout, challenge OTP/recovery, konfirmasi kata sandi dan reset.
- Model `User`, `Building`, `Room`, `Booking`, `BlockedSchedule`, `BookingHistory` dan `AuditLog`. Gedung memiliki ruangan. Ruangan memiliki booking dan blokir. Booking dimiliki pengguna dan punya histori status. Notifikasi menggunakan database Laravel.
- `BookingService` menangani state machine dan notifikasi setelah commit. `AvailabilityService` menangani overlap dan penguncian ruangan. `FacilityService` memakai transaksi dan kunci terkait ruangan. `AuditLogService` mencatat event dengan metadata terbatas.
- `AccountSecurity`, `ConfirmedAdmin`, `SecurityHeaders`, `auth`, `auth.session` dan gate Admin melindungi akses. `BookingPolicy`, `AdminPolicy`, `UserPolicy` dan `NotificationPolicy` mengatur otorisasi. Validasi melalui BookingRequest, MasterDataRequest, ProfileRequest dan validasi query di controller. Kontrol lain meliputi CSRF, escaping Blade, Eloquent berparameter, rate limiting, Argon2id, session binding 2FA, CSP, HTTPS produksi dan audit append-only.
- Shell Blade tunggal melayani navbar publik, sidebar User/Admin, topbar, keamanan enrollment dan pesan validasi. Komponen reusable `field`, `status` dan `booking-table`. CSS di `resources/css/app.css` dan `campus.css`, dengan breakpoint eksisting 850 dan 560 px. `app.js` menangani Alpine, ikon, konfirmasi browser dan submit loading. `calendar.js` dan `charts.js` dimuat dinamis. `welcome.blade.php` adalah template starter tanpa route aktif.
- Route UI dan aksi tercantum di bawah. Endpoint internal Fortify tambahan mencakup `password.confirmation`, `two-factor.qr-code`, `two-factor.secret-key` dan `two-factor.recovery-codes`. AccountSecurity menolak endpoint langsung pengungkapan QR, secret dan recovery. `/up` dan `storage.local`/ `storage.local.upload` adalah endpoint framework, di luar pemetaan layar.

## Fase 2 · Bukti Figma

Satu halaman **Ruang Kampus** `0:1` dengan tujuh section. Daftar di bawah mencakup semua 102 frame langsung di dalam section. Inventaris layer frame bersarang mengikuti lampiran tabel di dokumen ini. [File Figma](https://www.figma.com/design/5XjdCu92WMR9dQPiZx4tch/?node-id=0-1)

- Fondasi `1:147`, palet `1:155`, tipografi `1:207`. Variabel Warna yang dikembalikan MCP meliputi navy `#1E3A8A`, blue `#2563EB`, bg `#F8FAFC`, white `#FFFFFF`, border `#E2E8F0`, ink `#0F172A`, muted `#64748B`, green `#16A34A`, amber `#D97706`, red `#DC2626`, pale `#EFF6FF`, dark `#142658`.
- Spesimen tipografi Inter 32 Bold (`1:208`), 20 Semi Bold (`1:209`), 14 Regular (`1:210`), 12 Medium (`1:211`). Fondasi mencatat desktop 1440 × 1024, grid 12 kolom dan gutter 24 px (`1:212`), serta mobile 390 px, margin 20 px dan satu kolom (`1:213`). Ini ukuran referensi, breakpoint antara keduanya belum terverifikasi.
- Navbar desktop publik 1440 × 106 pada `2:3`; identitas RK berukuran 178 × 40 pada `2:4`. Dashboard User memakai sidebar 248 px pada `3:27`, bilah atas 72 px pada `3:54` dan area kerja 1192 px pada `3:53`. Cabang Admin dan navigasi mobile punya frame masing-masing. Konfirmasi desktop 510 px, mobile 350 px. Radius, shadow, dan perilaku transisi antarviewport per komponen masih menunggu konteks.
- Empat varian tombol tinggi 42 px, primary `1:216`, secondary `1:218`, danger `1:220`, quiet `1:222`. Input `1:255` 280 × 43, item navigasi `1:257` 215 × 41, pemilih `11:1348` 260 × 43, kartu ringkasan `11:1352` 250 × 119, notifikasi informasi `11:1357` 330 × 67. Tabel muncul pada layar riwayat, daftar pengajuan, laporan dan audit. Pemilih ruang, waktu dan tanggal memiliki frame tersendiri.
- Screenshot dan konteks **Status** `1:224` mengonfirmasi badge 28 px berbentuk pil dengan titik dan teks. Kuning untuk menunggu persetujuan `1:225`, hijau untuk disetujui `1:228`, tersedia `1:243` dan aktif `1:249`, merah untuk ditolak `1:231` dan jadwal terblokir `1:240`, oranye untuk menunggu pembatalan `1:234`, abu kebiruan untuk dibatalkan `1:237`, tidak tersedia `1:246` dan nonaktif `1:252`. Konteks menyertakan lima aset SVG titik. Monogram RK muncul pada metadata fondasi `1:149`. Inventaris definitif ikon dan gambar lain memerlukan konteks layar terkait.
- State yang tampak pada nama frame meliputi kredensial salah, kata sandi terlihat, konflik jadwal, pengajuan terkirim, hasil keputusan, konfirmasi modal, serta penyimpanan profil/fasilitas dan perubahan status akun. State hover, focus, loading, disabled dan empty perlu diperiksa pada konteks komponen. Dashboard User `3:26` dan Admin `9:428` terpisah di Figma. Aplikasi memakai satu route dan Blade dengan data sesuai peran.

## Fase 3 · Padanan, komponen, dan risiko

Path Blade di bawah relatif ke `resources/views` dan berakhiran `.blade.php`. Semua layar aktif memakai `components/shell`. Kode padanan merujuk ke tabel ini. Aksi POST/PATCH/DELETE tetap memakai route dan kebijakan yang ada.

| Kode | Route dan URL | Blade / komponen | Perubahan visual yang ditinjau dan risiko |
| --- | --- | --- | --- |
| H | `home` GET `/` | `landing`, shell publik, kartu fasilitas | Navbar, hero, proses dan kartu. Pertahankan data fasilitas publik yang aman. |
| G | Kandidat tanpa route publik mandiri | `landing` menampilkan fasilitas, `catalog` perlu login | Katalog publik `2:69` memerlukan keputusan untuk route dan cakupan data. Jangan membuka route internal. |
| L | `login`, `login.store` GET/POST `/login` | `auth/login`, shell publik, field | Panel split, error dan toggle password lokal. Pertahankan CSRF, email, pesan generik dan redirect challenge. |
| D | `dashboard` GET `/dashboard` | `dashboard`, kartu metrik, status, booking-table, Chart.js | Tata kartu dan grafik per peran. Data User tetap milik sendiri. |
| C | `catalog` GET `/fasilitas`; `calendar` GET `/kalender`; `calendar.events` GET `/kalender/events` | `catalog`, `calendar`, field, kartu, FullCalendar | Tampilan gabungan Figma adalah kandidat komposisi UI; pertahankan kedua URL, filter, query string, WIB dan feed tanpa detail pribadi. |
| B | `bookings.create` GET `/peminjaman/baru`; `bookings.store` POST `/peminjaman` | `bookings/create`, field, pemilih/konfirmasi | State form, konflik dan konfirmasi. Pertahankan nama field, CSRF, room ID, old input dan redirect aktual ke detail. |
| I | `bookings.index` GET `/peminjaman` | `bookings/index`, booking-table, status | Riwayat User dan daftar Admin; filter, pagination dan cakupan peran tetap berlaku. |
| S | `bookings.show` GET `/peminjaman/{booking}` | `bookings/show`, field, status, histori | Detail berdasarkan status dan waktu. Jangan membuat route per state atau memberi akses lintas pemilik. |
| X | `bookings.cancel` POST `/peminjaman/{booking}/pembatalan` | Form dalam `bookings/show`, field | Form/konfirmasi pada detail tanpa route GET baru. Alasan, pemilik dan syarat waktu wajib. |
| N | `notifications` GET `/notifikasi`; `notifications.read` POST `/notifikasi/{notification}` | `account/notifications`, kartu/list | Status baca, pagination dan pengalihan ke booking. Jangan ubah POST menjadi GET. |
| P | `profile`, `profile.update` GET/PATCH `/profil` | `account/profile`, field, flash | Pisahkan tampilan data dan kata sandi. Field prototipe di luar kontrak input perlu persetujuan backend. |
| A | `bookings.decide` POST `/admin/peminjaman/{booking}/keputusan` | `bookings/show`, field, status, konfirmasi | Submitter approve/reject, alasan penolakan, gate Admin dan recheck bentrok. |
| J | `cancellations` GET `/admin/pembatalan` | `bookings/index`, booking-table, status | Daftar pembatalan dengan filter dan pagination. |
| K | `cancellations.decide` POST `/admin/pembatalan/{booking}/keputusan` | `bookings/show`, field, status, konfirmasi | Hasil penolakan mengikuti status sebelumnya; jangan menjadikan label prototipe sebagai logika transisi. |
| F | `admin.rooms.{index,create,edit,store,update}`, basis `/admin/ruangan` | `admin/master`, field, tabel | Daftar dan form fasilitas tetap memakai relasi gedung serta validasi kapasitas dan status. |
| T | `admin.blocks.{index,create,edit,store,update,destroy}`, basis `/admin/blokir` | `admin/master`, field, tabel | Kandidat tampilan kalender blokir. Data feed yang ada harus dinilai kecukupannya sebelum meminta backend baru. |
| U | `admin.accounts.{index,create,edit,store,update,reset}`, basis `/admin/pengguna` | `admin/master`, field, tabel | Konfirmasi aktivasi/nonaktif memakai aksi update saat ini; pertahankan reset, daftar role User dan pembatalan sesi akun nonaktif. |
| R | `reports` GET `/admin/laporan` | `admin/report`, booking-table, status | Tata filter, statistik, tabel dan pagination. Cek setiap aksi ekspor prototipe terhadap kontrak aplikasi sebelum implementasi. |
| Q | `audit` GET `/admin/audit` | `admin/audit`, field, tabel | Filter dan pagination audit; tetap baca saja dan tanpa metadata sensitif tambahan. |
| M | Navigasi lintas route | `components/shell`, Alpine CSP | Menu mobile User dan Admin dengan fokus, Escape, dan `aria-expanded`. Aksi logout tetap POST. |

Route resource memakai GET basis untuk index, GET `/baru` untuk create, GET/PATCH `/{record}` untuk edit/update dan POST basis untuk store. Akun memakai `{account}`, reset akun POST `/{account}/reset` dan blokir memakai DELETE `/{block}`.

### Celah cakupan yang terlihat dari metadata

- Figma tanpa layar produksi mandiri yang padan. Katalog publik `2:69` punya padanan parsial di beranda, dan starter prototype `11:1295` berfungsi sebagai navigasi desain. Pemilih, modal dan state hasil dipetakan ke layar/aksi yang sudah ada.
- Aplikasi tanpa frame khusus yang teridentifikasi. Challenge 2FA `two-factor.login` (`auth/challenge`), konfirmasi password `password.confirm` (`auth/confirm`), lupa dan reset `password.request`/`password.reset` (`auth/forgot`, `auth/reset`), pengaturan 2FA `security`/`security.enrollment` (`account/security`, `account/enrollment`), CRUD gedung `admin.buildings.{index,create,edit,store,update}` (`admin/master`), dan kalender mandiri `calendar` yang terwakili secara tematik oleh katalog dan kalender blokir. Pembuatan/edit akun tetap tersedia meski frame akun yang teridentifikasi menampilkan daftar dan perubahan status.
- Aksi auth yang dipertahankan. `logout`, `two-factor.login.store`, `password.confirm.store`, `password.email`, `password.update`, `two-factor.enable`, `two-factor.confirm`, `two-factor.disable`, dan `two-factor.regenerate-recovery-codes`.

## Inventaris frame utama dan varian

### Design System · `1:146`

| Frame Figma | Node | Dimensi px | Padanan |
| --- | --- | --- | --- |
| Fondasi visual | `1:147` | 1200 × 841 | Referensi desain |

### Components and Variants · `1:214`

| Frame Figma | Node | Dimensi px | Padanan |
| --- | --- | --- | --- |
| Tombol | `1:215` | 572 × 80 | Referensi desain |
| Status | `1:224` | 462 × 272 | Referensi desain |

### Interactive Prototype · `1:260`

| Frame Figma | Node | Dimensi px | Padanan |
| --- | --- | --- | --- |
| Prototype · titik mulai | `11:1295` | 1200 × 665 | Referensi desain |

### Public Pages · `1:261`

| Frame Figma | Node | Dimensi px | Padanan |
| --- | --- | --- | --- |
| home \| 01 · Beranda publik | `2:2` | 1440 × 1024 | H |
| publicCatalog \| 01 · Fasilitas publik | `2:69` | 1440 × 1024 | G |
| login \| 02 · Masuk | `2:124` | 1440 × 1024 | L |
| loginError \| 02 · Kredensial tidak sesuai | `2:168` | 1440 × 1024 | L |
| loginVisible \| 02 · Kata sandi terlihat | `2:213` | 1440 × 1024 | L |

### User Pages · `1:262`

| Frame Figma | Node | Dimensi px | Padanan |
| --- | --- | --- | --- |
| uDash \| 03 · Dasbor pengguna | `3:26` | 1440 × 1024 | D |
| catalog \| 04 · Fasilitas dan jadwal | `3:160` | 1440 × 1024 | C |
| apply \| 05 · Form pengajuan Lab Komputer B-204 | `3:278` | 1440 × 1024 | B |
| conflict \| 05 · Validasi bentrok | `3:383` | 1440 × 1024 | B |
| applyClass \| 05 · Form pengajuan Ruang Kelas A-103 | `3:488` | 1440 × 1024 | B |
| applySeminar \| 05 · Form pengajuan Ruang Seminar C-301 | `3:593` | 1440 × 1024 | B |
| history \| 06 · Riwayat | `3:698` | 1440 × 1024 | I |
| submitted \| 06 · Menunggu Persetujuan | `3:809` | 1440 × 1024 | I/S |
| historyCancelled \| 06 · Dibatalkan | `3:926` | 1440 × 1024 | I |
| notice \| 06 · Notifikasi | `3:1037` | 1440 × 1024 | N |
| detail \| 06 · Detail / Disetujui | `3:1098` | 1440 × 1024 | S |
| rejected \| 06 · Detail / Ditolak | `3:1175` | 1440 × 1024 | S |
| pendingDetail \| 06 · Detail / Menunggu Persetujuan | `3:1244` | 1440 × 1024 | S |
| cancelWaiting \| 06 · Detail / Menunggu Pembatalan | `3:1313` | 1440 × 1024 | S |
| cancelled \| 06 · Detail / Dibatalkan | `3:1382` | 1440 × 1024 | S |
| oldDetail \| 06 · Detail / Peminjaman lampau | `3:1451` | 1440 × 1024 | S |
| cancelForm \| 06 · Form pembatalan | `3:1520` | 1440 × 1024 | X |
| profile \| 11 · Profil pengguna | `3:1571` | 1440 × 1024 | P |
| profileSaved \| 11 · Profil pengguna tersimpan | `3:1644` | 1440 × 1024 | P |
| submitModal \| Modal konfirmasi | `3:1723` | 510 × 174 | B |
| submitClass \| Modal konfirmasi | `3:1731` | 510 × 174 | B |
| submitSeminar \| Modal konfirmasi | `3:1739` | 510 × 174 | B |
| cancelModal \| Modal konfirmasi | `3:1747` | 510 × 191 | X |
| classSent \| 05 · Pengajuan terkirim | `3:1755` | 1440 × 1024 | B/S |
| seminarSent \| 05 · Pengajuan terkirim | `3:1803` | 1440 × 1024 | B/S |
| pickRoom \| Pemilih | `11:1360` | 330 × 262 | B/C |
| pickTime \| Pemilih | `11:1370` | 330 × 211 | B/C |
| pickDate \| Pemilih tanggal | `11:1378` | 330 × 315 | B/C |

### Admin Pages · `1:263`

| Frame Figma | Node | Dimensi px | Padanan |
| --- | --- | --- | --- |
| aDash \| 07 · Dasbor Admin | `9:428` | 1440 × 1024 | D |
| requests \| 08 · Daftar pengajuan | `9:609` | 1440 × 1024 | I |
| review \| 08 · Detail pengajuan | `9:739` | 1440 × 1024 | S/A |
| reviewConflict \| 08 · Jadwal bentrok | `9:832` | 1440 × 1024 | S/A |
| acceptedAdmin \| 08 · Disetujui | `9:925` | 1440 × 1024 | S/A |
| deniedAdmin \| 08 · Ditolak | `9:1015` | 1440 × 1024 | S/A |
| deniedConflict \| 08 · Ditolak | `9:1105` | 1440 × 1024 | S/A |
| cRequests \| 09 · Permintaan pembatalan | `9:1195` | 1440 × 1024 | J |
| cReview \| 09 · Detail pembatalan | `9:1310` | 1440 × 1024 | S/K |
| aCancelled \| 09 · Dibatalkan | `9:1396` | 1440 × 1024 | S/K |
| cancelDenied \| 09 · Disetujui | `9:1480` | 1440 × 1024 | S/K |
| facilities \| 10 · Data fasilitas | `9:1564` | 1440 × 1024 | F |
| facilitySaved \| 10 · Fasilitas tersimpan | `9:1717` | 1440 × 1024 | F |
| newFacility \| 10 · Tambah Fasilitas | `9:1876` | 1440 × 1024 | F |
| editFacility0 \| 10 · Edit Fasilitas | `9:1966` | 1440 × 1024 | F |
| editFacility1 \| 10 · Edit Fasilitas | `9:2056` | 1440 × 1024 | F |
| editFacility2 \| 10 · Edit Fasilitas | `9:2146` | 1440 × 1024 | F |
| editFacility3 \| 10 · Edit Fasilitas | `9:2236` | 1440 × 1024 | F |
| blocks \| 10 · Kalender blokir | `9:2326` | 1440 × 1024 | T |
| blocksSaved \| 10 · Jadwal terblokir | `9:2509` | 1440 × 1024 | T |
| accounts \| 11 · Akun pengguna | `9:2698` | 1440 × 1024 | U |
| accountUpdated \| 11 · Status akun berubah | `9:2820` | 1440 × 1024 | U |
| adminProfile \| 11 · Profil Admin | `9:2948` | 1440 × 1024 | P |
| adminProfileSaved \| 11 · Profil Admin tersimpan | `9:3033` | 1440 × 1024 | P |
| reports \| 12 · Laporan | `9:3124` | 1440 × 1024 | R |
| audit \| 12 · Audit Log | `9:3281` | 1440 × 1024 | Q |
| approveModal \| Modal konfirmasi | `9:3394` | 510 × 174 | A |
| denyModal \| Modal konfirmasi | `9:3402` | 510 × 174 | A |
| approveCModal \| Modal konfirmasi | `9:3410` | 510 × 174 | K |
| denyCModal \| Modal konfirmasi | `9:3418` | 510 × 174 | K |
| deactivateModal \| Modal konfirmasi | `9:3426` | 510 × 174 | U |
| activateModal \| Modal konfirmasi | `9:3434` | 510 × 174 | U |
| denyConflictModal \| Modal konfirmasi | `9:3442` | 510 × 174 | A |

### Responsive Web · 390 px · `10:1172`

| Frame Figma | Node | Dimensi px | Padanan |
| --- | --- | --- | --- |
| mHome \| Ruang untuk kegiatan kampus Anda | `10:1173` | 390 × 980 | H |
| mLogin \| Masuk ke akun | `10:1199` | 390 × 980 | L |
| mUDash \| Dasbor Pengguna | `10:1226` | 390 × 980 | D |
| mCatalog \| Fasilitas dan Jadwal | `10:1275` | 390 × 980 | C |
| mApply \| Ajukan Peminjaman | `10:1320` | 390 × 980 | B |
| mHistory \| Riwayat Peminjaman | `10:1373` | 390 × 980 | I |
| mSubmitted \| Riwayat Peminjaman | `10:1406` | 390 × 980 | I/S |
| mCancelledHistory \| Riwayat Peminjaman | `10:1439` | 390 × 980 | I |
| mADash \| Dasbor Admin | `10:1472` | 390 × 980 | D |
| mRequests \| Pengajuan Peminjaman | `10:1523` | 390 × 980 | I |
| mCancelAdmin \| Permintaan Pembatalan | `10:1564` | 390 × 980 | J |
| mFacilities \| Pengelolaan Fasilitas | `10:1594` | 390 × 980 | F |
| mAccounts \| Pengelolaan Pengguna | `10:1622` | 390 × 980 | U |
| mReports \| Laporan Peminjaman | `10:1648` | 390 × 980 | R |
| mDetail \| Detail Peminjaman | `10:1688` | 390 × 980 | S |
| mCancelForm \| Ajukan Pembatalan | `10:1717` | 390 × 980 | X |
| mPendingDetail \| Detail Peminjaman | `10:1738` | 390 × 980 | S |
| mCancelWaiting \| Detail Peminjaman | `10:1759` | 390 × 980 | S |
| mCancelled \| Detail Peminjaman | `10:1780` | 390 × 980 | S |
| mNotice \| Notifikasi | `10:1801` | 390 × 980 | N |
| mAudit \| Audit Log | `10:1823` | 390 × 980 | Q |
| mBlock \| Blokir Jadwal | `10:1851` | 390 × 980 | T |
| mEdit \| Data Fasilitas | `10:1887` | 390 × 980 | F |
| mProfile \| Profil | `10:1922` | 390 × 980 | P |
| mUserMenu \| Navigasi User | `10:1964` | 390 × 980 | M |
| mAdminMenu \| Navigasi Admin | `10:1989` | 390 × 980 | M |
| mSend \| Modal responsif | `10:2022` | 350 × 174 | B |
| mSendCancel \| Modal responsif | `10:2030` | 350 × 174 | X |
| mApprove \| Modal responsif | `10:2038` | 350 × 174 | A |
| mDeny \| Modal responsif | `10:2046` | 350 × 174 | A |
| mApproveCancel \| Modal responsif | `10:2054` | 350 × 174 | K |
| mDenyCancel \| Modal responsif | `10:2062` | 350 × 174 | K |

## Urutan implementasi setelah persetujuan

1. Lengkapi design context dan screenshot untuk semua frame, komponen dan state yang akan diimplementasikan. Catat layout, ukuran, auto-layout, radius, shadow, token dan aset asli, serta verifikasi kecukupan data untuk kandidat layar baru.
2. Buat token CSS/Tailwind terpusat dan rapikan shell publik, User dan Admin. Gunakan kembali komponen Blade yang ada dan ekstrak tombol, kartu, modal atau pemilih bila berulang. Dialog mempertahankan fokus dan submitter, serta dapat ditutup dengan Escape.
3. Kerjakan autentikasi dan publik, lalu User dan Admin per modul. Gunakan data database dan pertahankan route, methods, CSRF, input, validasi, filter, pagination, serta aturan backend. Bahas setiap kebutuhan backend sebelum mengerjakannya.
4. Jalankan build dan ambil screenshot Playwright pada 1440 × 1024 dan 390 × 980, serta ukuran modal sesuai metadata. Bandingkan dengan screenshot per frame, uji lebar antara keduanya, keyboard, scroll tabel dan state error/empty/loading. Gunakan data sintetis pengujian untuk menyiapkan state melalui alur aplikasi.
5. Jalankan `CampusBookingTest`, `AccountSecurityTest`, dan `RoomConcurrencyTest` dengan MySQL khusus pengujian untuk kasus konkurensi. Catat per modul hasil build, perbedaan visual, interaksi dan hasil regresi. Belum ada implementasi atau verifikasi pascarefactor pada fase ini.

## Lampiran · Inventaris frame bersarang

Di bawah ini nama dan node ID semua frame turunan per frame utama. Simbol komponen fondasi dicatat terpisah di Fase 2.

- `1:147` Fondasi visual
  - `1:148` Identitas · `1:149` Monogram · `1:151` Ruang Kampus · `1:155` Palet · `1:157` Utama · `1:158` navy · `1:162` blue · `1:166` bg · `1:170` white · `1:174` border · `1:178` ink · `1:182` muted · `1:186` Pendukung · `1:187` green · `1:191` amber · `1:195` red · `1:199` pale · `1:203` dark · `1:207` Tipografi

- `1:215` Tombol

- `1:224` Status

- `11:1295` Prototype · titik mulai
  - `11:1296` Identitas · `11:1297` Monogram · `11:1299` Ruang Kampus · `11:1304` Mulai · `11:1311` Skenario · `11:1312` 01 · Pengajuan User · `11:1314` Mulai · `11:1317` Urutan · `11:1320` Validasi · `11:1323` 02 · Keputusan Admin · `11:1325` Mulai · `11:1328` Urutan · `11:1331` 03 · Pembatalan · `11:1333` Mulai · `11:1336` Admin · `11:1339` Urutan · `11:1342` Peran dalam prototipe · `11:1343` Pemberitahuan · `11:1344` Frame

- `2:2` home | 01 · Beranda publik
  - `2:3` Navbar · `2:4` Identitas · `2:5` Monogram · `2:7` Ruang Kampus · `2:10` Navigasi publik · `2:15` Isi beranda · `2:16` Hero · `2:17` Pesan utama · `2:18` Konteks · `2:19` Frame · `2:27` Katalog · `2:30` Kartu · `2:31` Lab Komputer B-204 · `2:38` Ruang Kelas A-103 · `2:45` Ruang Seminar C-301 · `2:52` Tahapan · `2:54` Pilih fasilitas · `2:55` Nomor · `2:58` Ajukan jadwal · `2:59` Nomor · `2:62` Pantau persetujuan · `2:63` Nomor · `2:66` Footer

- `2:69` publicCatalog | 01 · Fasilitas publik
  - `2:70` Navbar · `2:71` Identitas · `2:72` Monogram · `2:74` Ruang Kampus · `2:77` Navigasi publik · `2:82` Katalog · `2:83` Judul · `2:86` Filter · `2:87` Pencarian · `2:91` Gedung · `2:95` Kapasitas · `2:99` Kartu · `2:100` Lab Komputer B-204 · `2:107` Ruang Kelas A-103 · `2:114` Ruang Seminar C-301 · `2:121` Footer

- `2:124` login | 02 · Masuk
  - `2:125` Navbar · `2:126` Identitas · `2:127` Monogram · `2:129` Ruang Kampus · `2:132` Navigasi publik · `2:137` Area login · `2:138` Panel pengantar · `2:139` Konteks · `2:140` Frame · `2:146` Masuk ke akun · `2:149` Identitas akun · `2:153` Kata sandi · `2:154` Kata sandi · `2:158` LINK:loginVisible · `2:162` Akun demonstrasi · `2:164` Skenario

- `2:168` loginError | 02 · Kredensial tidak sesuai
  - `2:169` Navbar · `2:170` Identitas · `2:171` Monogram · `2:173` Ruang Kampus · `2:176` Navigasi publik · `2:181` Area login · `2:182` Panel pengantar · `2:183` Konteks · `2:184` Frame · `2:190` Masuk ke akun · `2:193` Identitas akun · `2:197` Kata sandi · `2:198` Kata sandi · `2:202` LINK:loginVisible · `2:207` Akun demonstrasi · `2:209` Skenario

- `2:213` loginVisible | 02 · Kata sandi terlihat
  - `2:214` Navbar · `2:215` Identitas · `2:216` Monogram · `2:218` Ruang Kampus · `2:221` Navigasi publik · `2:226` Area login · `2:227` Panel pengantar · `2:228` Konteks · `2:229` Frame · `2:235` Masuk ke akun · `2:238` Identitas akun · `2:242` Kata sandi · `2:243` Kata sandi · `2:247` LINK:login · `2:251` Akun demonstrasi · `2:253` Skenario

- `3:26` uDash | 03 · Dasbor pengguna
  - `3:27` Sidebar · `3:28` Identitas · `3:29` Monogram · `3:31` Ruang Kampus · `3:53` Area kerja · `3:54` Bilah atas · `3:56` Akun · `3:57` LINK:notice · `3:59` Avatar · `3:62` Konten · `3:63` Judul dan aksi · `3:64` Judul · `3:69` Ringkasan · `3:70` Total peminjaman · `3:71` Ikon · `3:72` Frame · `3:77` Menunggu persetujuan · `3:78` Ikon · `3:79` Frame · `3:84` Disetujui · `3:85` Ikon · `3:86` Frame · `3:91` Ditolak · `3:92` Ikon · `3:93` Frame · `3:98` Tabel / Daftar peminjaman · `3:100` Tabel · `3:101` Kepala tabel · `3:102` Sel · `3:104` Sel · `3:106` Sel · `3:108` Sel · `3:110` Sel · `3:112` Baris tabel · `3:113` Sel · `3:115` Sel · `3:117` Sel · `3:119` Sel · `3:123` Sel · `3:125` Baris tabel · `3:126` Sel · `3:128` Sel · `3:130` Sel · `3:132` Sel · `3:136` Sel · `3:138` Baris tabel · `3:139` Sel · `3:141` Sel · `3:143` Sel · `3:145` Sel · `3:149` Sel · `3:151` Paginasi · `3:155` Notifikasi terbaru · `3:156` Judul

- `3:160` catalog | 04 · Fasilitas dan jadwal
  - `3:161` Sidebar · `3:162` Identitas · `3:163` Monogram · `3:165` Ruang Kampus · `3:187` Area kerja · `3:188` Bilah atas · `3:190` Akun · `3:191` LINK:notice · `3:193` Avatar · `3:196` Konten · `3:197` Judul · `3:200` Filter · `3:201` Pencarian · `3:205` Gedung · `3:209` Ruangan · `3:213` Tanggal · `3:217` Kapasitas · `3:221` Hasil · `3:222` Lab Komputer B-204 · `3:229` Ruang Kelas A-103 · `3:236` Ruang Seminar C-301 · `3:243` Ketersediaan jadwal · `3:244` Jadwal · `3:247` Jam · `3:248` 08.00–09.00 · `3:253` 09.00–11.00 · `3:258` 11.00–13.00 · `3:263` 13.00–15.00 · `3:268` Legenda

- `3:278` apply | 05 · Form pengajuan Lab Komputer B-204
  - `3:279` Sidebar · `3:280` Identitas · `3:281` Monogram · `3:283` Ruang Kampus · `3:305` Area kerja · `3:306` Bilah atas · `3:308` Akun · `3:309` LINK:notice · `3:311` Avatar · `3:314` Konten · `3:315` Judul · `3:318` Form dan ringkasan · `3:319` Data pengajuan · `3:321` Pemohon · `3:322` Nama pemohon · `3:326` Identitas akun · `3:330` Ruangan · `3:334` Waktu · `3:335` Tanggal peminjaman · `3:339` Jam mulai · `3:343` Jam selesai · `3:347` Keperluan · `3:349` Area teks · `3:351` Jumlah peserta · `3:355` Tindakan · `3:360` Ringkasan · `3:361` Fasilitas pilihan · `3:363` Ruangan · `3:366` Lokasi · `3:369` Kapasitas · `3:372` Jadwal · `3:377` Slot tersedia · `3:378` Pemberitahuan · `3:379` Frame

- `3:383` conflict | 05 · Validasi bentrok
  - `3:384` Sidebar · `3:385` Identitas · `3:386` Monogram · `3:388` Ruang Kampus · `3:410` Area kerja · `3:411` Bilah atas · `3:413` Akun · `3:414` LINK:notice · `3:416` Avatar · `3:419` Konten · `3:420` Judul · `3:423` Form dan ringkasan · `3:424` Data pengajuan · `3:426` Pemohon · `3:427` Nama pemohon · `3:431` Identitas akun · `3:435` Ruangan · `3:439` Waktu · `3:440` Tanggal peminjaman · `3:444` Jam mulai · `3:448` Jam selesai · `3:452` Keperluan · `3:454` Area teks · `3:456` Jumlah peserta · `3:460` Tindakan · `3:465` Ringkasan · `3:466` Fasilitas pilihan · `3:468` Ruangan · `3:471` Lokasi · `3:474` Kapasitas · `3:477` Jadwal · `3:482` Jadwal bentrok · `3:483` Pemberitahuan · `3:484` Frame

- `3:488` applyClass | 05 · Form pengajuan Ruang Kelas A-103
  - `3:489` Sidebar · `3:490` Identitas · `3:491` Monogram · `3:493` Ruang Kampus · `3:515` Area kerja · `3:516` Bilah atas · `3:518` Akun · `3:519` LINK:notice · `3:521` Avatar · `3:524` Konten · `3:525` Judul · `3:528` Form dan ringkasan · `3:529` Data pengajuan · `3:531` Pemohon · `3:532` Nama pemohon · `3:536` Identitas akun · `3:540` Ruangan · `3:544` Waktu · `3:545` Tanggal peminjaman · `3:549` Jam mulai · `3:553` Jam selesai · `3:557` Keperluan · `3:559` Area teks · `3:561` Jumlah peserta · `3:565` Tindakan · `3:570` Ringkasan · `3:571` Fasilitas pilihan · `3:573` Ruangan · `3:576` Lokasi · `3:579` Kapasitas · `3:582` Jadwal · `3:587` Slot tersedia · `3:588` Pemberitahuan · `3:589` Frame

- `3:593` applySeminar | 05 · Form pengajuan Ruang Seminar C-301
  - `3:594` Sidebar · `3:595` Identitas · `3:596` Monogram · `3:598` Ruang Kampus · `3:620` Area kerja · `3:621` Bilah atas · `3:623` Akun · `3:624` LINK:notice · `3:626` Avatar · `3:629` Konten · `3:630` Judul · `3:633` Form dan ringkasan · `3:634` Data pengajuan · `3:636` Pemohon · `3:637` Nama pemohon · `3:641` Identitas akun · `3:645` Ruangan · `3:649` Waktu · `3:650` Tanggal peminjaman · `3:654` Jam mulai · `3:658` Jam selesai · `3:662` Keperluan · `3:664` Area teks · `3:666` Jumlah peserta · `3:670` Tindakan · `3:675` Ringkasan · `3:676` Fasilitas pilihan · `3:678` Ruangan · `3:681` Lokasi · `3:684` Kapasitas · `3:687` Jadwal · `3:692` Slot tersedia · `3:693` Pemberitahuan · `3:694` Frame

- `3:698` history | 06 · Riwayat
  - `3:699` Sidebar · `3:700` Identitas · `3:701` Monogram · `3:703` Ruang Kampus · `3:725` Area kerja · `3:726` Bilah atas · `3:728` Akun · `3:729` LINK:notice · `3:731` Avatar · `3:734` Konten · `3:735` Judul · `3:738` Tab · `3:743` Filter riwayat · `3:744` Status · `3:748` Periode · `3:752` Tabel / Daftar peminjaman · `3:754` Tabel · `3:755` Kepala tabel · `3:756` Sel · `3:758` Sel · `3:760` Sel · `3:762` Sel · `3:764` Sel · `3:766` Baris tabel · `3:767` Sel · `3:769` Sel · `3:771` Sel · `3:773` Sel · `3:777` Sel · `3:779` Baris tabel · `3:780` Sel · `3:782` Sel · `3:784` Sel · `3:786` Sel · `3:790` Sel · `3:792` Baris tabel · `3:793` Sel · `3:795` Sel · `3:797` Sel · `3:799` Sel · `3:803` Sel · `3:805` Paginasi

- `3:809` submitted | 06 · Menunggu Persetujuan
  - `3:810` Sidebar · `3:811` Identitas · `3:812` Monogram · `3:814` Ruang Kampus · `3:836` Area kerja · `3:837` Bilah atas · `3:839` Akun · `3:840` LINK:notice · `3:842` Avatar · `3:845` Konten · `3:846` Judul · `3:849` Tab · `3:854` Pengajuan berhasil dikirim · `3:855` Pemberitahuan · `3:856` Frame · `3:860` Filter riwayat · `3:861` Status · `3:865` Periode · `3:869` Tabel / Daftar peminjaman · `3:871` Tabel · `3:872` Kepala tabel · `3:873` Sel · `3:875` Sel · `3:877` Sel · `3:879` Sel · `3:881` Sel · `3:883` Baris tabel · `3:884` Sel · `3:886` Sel · `3:888` Sel · `3:890` Sel · `3:894` Sel · `3:896` Baris tabel · `3:897` Sel · `3:899` Sel · `3:901` Sel · `3:903` Sel · `3:907` Sel · `3:909` Baris tabel · `3:910` Sel · `3:912` Sel · `3:914` Sel · `3:916` Sel · `3:920` Sel · `3:922` Paginasi

- `3:926` historyCancelled | 06 · Dibatalkan
  - `3:927` Sidebar · `3:928` Identitas · `3:929` Monogram · `3:931` Ruang Kampus · `3:953` Area kerja · `3:954` Bilah atas · `3:956` Akun · `3:957` LINK:notice · `3:959` Avatar · `3:962` Konten · `3:963` Judul · `3:966` Tab · `3:971` Filter riwayat · `3:972` Status · `3:976` Periode · `3:980` Tabel / Daftar peminjaman · `3:982` Tabel · `3:983` Kepala tabel · `3:984` Sel · `3:986` Sel · `3:988` Sel · `3:990` Sel · `3:992` Sel · `3:994` Baris tabel · `3:995` Sel · `3:997` Sel · `3:999` Sel · `3:1001` Sel · `3:1005` Sel · `3:1007` Baris tabel · `3:1008` Sel · `3:1010` Sel · `3:1012` Sel · `3:1014` Sel · `3:1018` Sel · `3:1020` Baris tabel · `3:1021` Sel · `3:1023` Sel · `3:1025` Sel · `3:1027` Sel · `3:1031` Sel · `3:1033` Paginasi

- `3:1037` notice | 06 · Notifikasi
  - `3:1038` Sidebar · `3:1039` Identitas · `3:1040` Monogram · `3:1042` Ruang Kampus · `3:1064` Area kerja · `3:1065` Bilah atas · `3:1067` Akun · `3:1068` LINK:notice · `3:1070` Avatar · `3:1073` Konten · `3:1074` Judul · `3:1077` Tab · `3:1082` Peminjaman disetujui · `3:1083` Notifikasi · `3:1084` Frame · `3:1090` Pengajuan ditolak · `3:1091` Notifikasi · `3:1092` Frame

- `3:1098` detail | 06 · Detail / Disetujui
  - `3:1099` Sidebar · `3:1100` Identitas · `3:1101` Monogram · `3:1103` Ruang Kampus · `3:1125` Area kerja · `3:1126` Bilah atas · `3:1128` Akun · `3:1129` LINK:notice · `3:1131` Avatar · `3:1134` Konten · `3:1135` Judul · `3:1139` Informasi · `3:1140` Informasi peminjaman · `3:1142` Fasilitas · `3:1145` Jadwal · `3:1148` Pemohon · `3:1151` Keperluan · `3:1154` Jumlah peserta · `3:1157` Status pengajuan · `3:1159` Status saat ini · `3:1164` Keterangan · `3:1167` Pengambilan kunci melalui Security · `3:1168` Pemberitahuan · `3:1169` Frame

- `3:1175` rejected | 06 · Detail / Ditolak
  - `3:1176` Sidebar · `3:1177` Identitas · `3:1178` Monogram · `3:1180` Ruang Kampus · `3:1202` Area kerja · `3:1203` Bilah atas · `3:1205` Akun · `3:1206` LINK:notice · `3:1208` Avatar · `3:1211` Konten · `3:1212` Judul · `3:1216` Informasi · `3:1217` Informasi peminjaman · `3:1219` Fasilitas · `3:1222` Jadwal · `3:1225` Pemohon · `3:1228` Keperluan · `3:1231` Jumlah peserta · `3:1234` Status pengajuan · `3:1236` Status saat ini · `3:1241` Keterangan

- `3:1244` pendingDetail | 06 · Detail / Menunggu Persetujuan
  - `3:1245` Sidebar · `3:1246` Identitas · `3:1247` Monogram · `3:1249` Ruang Kampus · `3:1271` Area kerja · `3:1272` Bilah atas · `3:1274` Akun · `3:1275` LINK:notice · `3:1277` Avatar · `3:1280` Konten · `3:1281` Judul · `3:1285` Informasi · `3:1286` Informasi peminjaman · `3:1288` Fasilitas · `3:1291` Jadwal · `3:1294` Pemohon · `3:1297` Keperluan · `3:1300` Jumlah peserta · `3:1303` Status pengajuan · `3:1305` Status saat ini · `3:1310` Keterangan

- `3:1313` cancelWaiting | 06 · Detail / Menunggu Pembatalan
  - `3:1314` Sidebar · `3:1315` Identitas · `3:1316` Monogram · `3:1318` Ruang Kampus · `3:1340` Area kerja · `3:1341` Bilah atas · `3:1343` Akun · `3:1344` LINK:notice · `3:1346` Avatar · `3:1349` Konten · `3:1350` Judul · `3:1354` Informasi · `3:1355` Informasi peminjaman · `3:1357` Fasilitas · `3:1360` Jadwal · `3:1363` Pemohon · `3:1366` Keperluan · `3:1369` Jumlah peserta · `3:1372` Status pengajuan · `3:1374` Status saat ini · `3:1379` Keterangan

- `3:1382` cancelled | 06 · Detail / Dibatalkan
  - `3:1383` Sidebar · `3:1384` Identitas · `3:1385` Monogram · `3:1387` Ruang Kampus · `3:1409` Area kerja · `3:1410` Bilah atas · `3:1412` Akun · `3:1413` LINK:notice · `3:1415` Avatar · `3:1418` Konten · `3:1419` Judul · `3:1423` Informasi · `3:1424` Informasi peminjaman · `3:1426` Fasilitas · `3:1429` Jadwal · `3:1432` Pemohon · `3:1435` Keperluan · `3:1438` Jumlah peserta · `3:1441` Status pengajuan · `3:1443` Status saat ini · `3:1448` Keterangan

- `3:1451` oldDetail | 06 · Detail / Peminjaman lampau
  - `3:1452` Sidebar · `3:1453` Identitas · `3:1454` Monogram · `3:1456` Ruang Kampus · `3:1478` Area kerja · `3:1479` Bilah atas · `3:1481` Akun · `3:1482` LINK:notice · `3:1484` Avatar · `3:1487` Konten · `3:1488` Judul · `3:1492` Informasi · `3:1493` Informasi peminjaman · `3:1495` Fasilitas · `3:1498` Jadwal · `3:1501` Pemohon · `3:1504` Keperluan · `3:1507` Jumlah peserta · `3:1510` Status pengajuan · `3:1512` Status saat ini · `3:1517` Keterangan

- `3:1520` cancelForm | 06 · Form pembatalan
  - `3:1521` Sidebar · `3:1522` Identitas · `3:1523` Monogram · `3:1525` Ruang Kampus · `3:1547` Area kerja · `3:1548` Bilah atas · `3:1550` Akun · `3:1551` LINK:notice · `3:1553` Avatar · `3:1556` Konten · `3:1557` Judul · `3:1560` Alasan pembatalan · `3:1562` Alasan · `3:1564` Area teks · `3:1566` Tindakan

- `3:1571` profile | 11 · Profil pengguna
  - `3:1572` Sidebar · `3:1573` Identitas · `3:1574` Monogram · `3:1576` Ruang Kampus · `3:1598` Area kerja · `3:1599` Bilah atas · `3:1601` Akun · `3:1602` LINK:notice · `3:1604` Avatar · `3:1607` Konten · `3:1608` Judul · `3:1611` Profil dan keamanan · `3:1612` Informasi profil · `3:1614` Nama pengguna · `3:1618` Identitas akun · `3:1622` Peran akun · `3:1628` Kata sandi · `3:1630` Kata sandi saat ini · `3:1634` Kata sandi baru · `3:1638` Konfirmasi kata sandi

- `3:1644` profileSaved | 11 · Profil pengguna tersimpan
  - `3:1645` Sidebar · `3:1646` Identitas · `3:1647` Monogram · `3:1649` Ruang Kampus · `3:1671` Area kerja · `3:1672` Bilah atas · `3:1674` Akun · `3:1675` LINK:notice · `3:1677` Avatar · `3:1680` Konten · `3:1681` Judul · `3:1684` Perubahan disimpan · `3:1685` Pemberitahuan · `3:1686` Frame · `3:1690` Profil dan keamanan · `3:1691` Informasi profil · `3:1693` Nama pengguna · `3:1697` Identitas akun · `3:1701` Peran akun · `3:1707` Kata sandi · `3:1709` Kata sandi saat ini · `3:1713` Kata sandi baru · `3:1717` Konfirmasi kata sandi

- `3:1723` submitModal | Modal konfirmasi
  - `3:1726` Tindakan

- `3:1731` submitClass | Modal konfirmasi
  - `3:1734` Tindakan

- `3:1739` submitSeminar | Modal konfirmasi
  - `3:1742` Tindakan

- `3:1747` cancelModal | Modal konfirmasi
  - `3:1750` Tindakan

- `3:1755` classSent | 05 · Pengajuan terkirim
  - `3:1756` Sidebar · `3:1757` Identitas · `3:1758` Monogram · `3:1760` Ruang Kampus · `3:1782` Area kerja · `3:1783` Bilah atas · `3:1785` Akun · `3:1786` LINK:notice · `3:1788` Avatar · `3:1791` Konten · `3:1792` Judul · `3:1795` Menunggu Persetujuan · `3:1796` Pemberitahuan · `3:1797` Frame

- `3:1803` seminarSent | 05 · Pengajuan terkirim
  - `3:1804` Sidebar · `3:1805` Identitas · `3:1806` Monogram · `3:1808` Ruang Kampus · `3:1830` Area kerja · `3:1831` Bilah atas · `3:1833` Akun · `3:1834` LINK:notice · `3:1836` Avatar · `3:1839` Konten · `3:1840` Judul · `3:1843` Menunggu Persetujuan · `3:1844` Pemberitahuan · `3:1845` Frame

- `11:1360` pickRoom | Pemilih

- `11:1370` pickTime | Pemilih

- `11:1378` pickDate | Pemilih tanggal
  - `11:1379` Bulan · `11:1381` Frame · `11:1383` Hari · `11:1384` Sn · `11:1386` Sl · `11:1388` Rb · `11:1390` Km · `11:1392` Jm · `11:1394` Sb · `11:1396` Mg · `11:1398` Pekan · `11:1399` Tanggal · `11:1401` Tanggal · `11:1403` LINK:~close · `11:1405` Tanggal · `11:1407` Tanggal · `11:1409` Tanggal · `11:1411` Tanggal · `11:1413` Pekan · `11:1414` Tanggal · `11:1416` Tanggal · `11:1418` Tanggal · `11:1420` Tanggal · `11:1422` Tanggal · `11:1424` Tanggal · `11:1426` Tanggal · `11:1428` Pekan · `11:1429` Tanggal · `11:1431` Tanggal · `11:1433` Tanggal · `11:1435` Tanggal · `11:1437` Tanggal · `11:1439` Tanggal · `11:1441` Tanggal · `11:1443` Pekan · `11:1444` Tanggal · `11:1446` Tanggal · `11:1448` Tanggal · `11:1450` Tanggal · `11:1452` Tanggal · `11:1454` Tanggal · `11:1456` Tanggal · `11:1458` Pekan · `11:1459` Tanggal · `11:1461` Tanggal · `11:1463` Tanggal · `11:1465` Tanggal · `11:1467` Tanggal · `11:1469` Tanggal · `11:1471` Tanggal

- `9:428` aDash | 07 · Dasbor Admin
  - `9:429` Sidebar · `9:430` Identitas · `9:431` Monogram · `9:433` Ruang Kampus · `9:467` Area kerja · `9:468` Bilah atas · `9:470` Akun · `9:471` LINK:requests · `9:473` Avatar · `9:476` Konten · `9:477` Judul dan aksi · `9:478` Judul · `9:483` Statistik · `9:484` Total fasilitas · `9:485` Ikon · `9:486` Frame · `9:491` Total peminjaman · `9:492` Ikon · `9:493` Frame · `9:498` Menunggu persetujuan · `9:499` Ikon · `9:500` Frame · `9:505` Disetujui · `9:506` Ikon · `9:507` Frame · `9:512` Permintaan pembatalan · `9:513` Ikon · `9:514` Frame · `9:519` Statistik peminjaman · `9:520` Judul · `9:523` Diagram batang · `9:524` Jun · `9:528` Jul · `9:532` Agu · `9:536` Sep · `9:540` Okt · `9:544` Nov · `9:548` Tabel / Pengajuan terbaru · `9:550` Tabel · `9:551` Kepala tabel · `9:552` Sel · `9:554` Sel · `9:556` Sel · `9:558` Sel · `9:560` Sel · `9:562` Sel · `9:564` Baris tabel · `9:565` Sel · `9:567` Sel · `9:569` Sel · `9:571` Sel · `9:573` Sel · `9:577` Sel · `9:579` Baris tabel · `9:580` Sel · `9:582` Sel · `9:584` Sel · `9:586` Sel · `9:588` Sel · `9:592` Sel · `9:594` Baris tabel · `9:595` Sel · `9:597` Sel · `9:599` Sel · `9:601` Sel · `9:603` Sel · `9:607` Sel

- `9:609` requests | 08 · Daftar pengajuan
  - `9:610` Sidebar · `9:611` Identitas · `9:612` Monogram · `9:614` Ruang Kampus · `9:648` Area kerja · `9:649` Bilah atas · `9:651` Akun · `9:652` LINK:requests · `9:654` Avatar · `9:657` Konten · `9:658` Judul · `9:661` Filter · `9:662` Pencarian · `9:666` Status · `9:670` Periode · `9:674` Tabel / Daftar pengajuan · `9:676` Tabel · `9:677` Kepala tabel · `9:678` Sel · `9:680` Sel · `9:682` Sel · `9:684` Sel · `9:686` Sel · `9:688` Sel · `9:690` Baris tabel · `9:691` Sel · `9:693` Sel · `9:695` Sel · `9:697` Sel · `9:699` Sel · `9:703` Sel · `9:705` Baris tabel · `9:706` Sel · `9:708` Sel · `9:710` Sel · `9:712` Sel · `9:714` Sel · `9:718` Sel · `9:720` Baris tabel · `9:721` Sel · `9:723` Sel · `9:725` Sel · `9:727` Sel · `9:729` Sel · `9:733` Sel · `9:735` Paginasi

- `9:739` review | 08 · Detail pengajuan
  - `9:740` Sidebar · `9:741` Identitas · `9:742` Monogram · `9:744` Ruang Kampus · `9:778` Area kerja · `9:779` Bilah atas · `9:781` Akun · `9:782` LINK:requests · `9:784` Avatar · `9:787` Konten · `9:788` Judul · `9:792` Tinjauan · `9:793` Data pengajuan · `9:795` Pemohon · `9:798` Fasilitas · `9:801` Jadwal · `9:804` Keperluan · `9:807` Jumlah peserta · `9:810` Status · `9:815` Keputusan · `9:817` Jadwal tersedia · `9:818` Pemberitahuan · `9:819` Frame · `9:823` Catatan keputusan · `9:825` Area teks · `9:827` Tindakan

- `9:832` reviewConflict | 08 · Jadwal bentrok
  - `9:833` Sidebar · `9:834` Identitas · `9:835` Monogram · `9:837` Ruang Kampus · `9:871` Area kerja · `9:872` Bilah atas · `9:874` Akun · `9:875` LINK:requests · `9:877` Avatar · `9:880` Konten · `9:881` Judul · `9:885` Tinjauan · `9:886` Data pengajuan · `9:888` Pemohon · `9:891` Fasilitas · `9:894` Jadwal · `9:897` Keperluan · `9:900` Jumlah peserta · `9:903` Status · `9:908` Keputusan · `9:910` Jadwal bentrok · `9:911` Pemberitahuan · `9:912` Frame · `9:916` Catatan keputusan · `9:918` Area teks · `9:920` Tindakan

- `9:925` acceptedAdmin | 08 · Disetujui
  - `9:926` Sidebar · `9:927` Identitas · `9:928` Monogram · `9:930` Ruang Kampus · `9:964` Area kerja · `9:965` Bilah atas · `9:967` Akun · `9:968` LINK:requests · `9:970` Avatar · `9:973` Konten · `9:974` Judul · `9:978` Tinjauan · `9:979` Data pengajuan · `9:981` Pemohon · `9:984` Fasilitas · `9:987` Jadwal · `9:990` Keperluan · `9:993` Jumlah peserta · `9:996` Status · `9:1001` Keputusan · `9:1003` Jadwal tersedia · `9:1004` Pemberitahuan · `9:1005` Frame · `9:1009` Catatan keputusan · `9:1011` Area teks

- `9:1015` deniedAdmin | 08 · Ditolak
  - `9:1016` Sidebar · `9:1017` Identitas · `9:1018` Monogram · `9:1020` Ruang Kampus · `9:1054` Area kerja · `9:1055` Bilah atas · `9:1057` Akun · `9:1058` LINK:requests · `9:1060` Avatar · `9:1063` Konten · `9:1064` Judul · `9:1068` Tinjauan · `9:1069` Data pengajuan · `9:1071` Pemohon · `9:1074` Fasilitas · `9:1077` Jadwal · `9:1080` Keperluan · `9:1083` Jumlah peserta · `9:1086` Status · `9:1091` Keputusan · `9:1093` Jadwal tersedia · `9:1094` Pemberitahuan · `9:1095` Frame · `9:1099` Catatan keputusan · `9:1101` Area teks

- `9:1105` deniedConflict | 08 · Ditolak
  - `9:1106` Sidebar · `9:1107` Identitas · `9:1108` Monogram · `9:1110` Ruang Kampus · `9:1144` Area kerja · `9:1145` Bilah atas · `9:1147` Akun · `9:1148` LINK:requests · `9:1150` Avatar · `9:1153` Konten · `9:1154` Judul · `9:1158` Tinjauan · `9:1159` Data pengajuan · `9:1161` Pemohon · `9:1164` Fasilitas · `9:1167` Jadwal · `9:1170` Keperluan · `9:1173` Jumlah peserta · `9:1176` Status · `9:1181` Keputusan · `9:1183` Jadwal bentrok · `9:1184` Pemberitahuan · `9:1185` Frame · `9:1189` Catatan keputusan · `9:1191` Area teks

- `9:1195` cRequests | 09 · Permintaan pembatalan
  - `9:1196` Sidebar · `9:1197` Identitas · `9:1198` Monogram · `9:1200` Ruang Kampus · `9:1234` Area kerja · `9:1235` Bilah atas · `9:1237` Akun · `9:1238` LINK:requests · `9:1240` Avatar · `9:1243` Konten · `9:1244` Judul · `9:1247` Filter · `9:1248` Pencarian · `9:1252` Status · `9:1256` Periode · `9:1260` Tabel / Daftar permintaan · `9:1262` Tabel · `9:1263` Kepala tabel · `9:1264` Sel · `9:1266` Sel · `9:1268` Sel · `9:1270` Sel · `9:1272` Sel · `9:1274` Sel · `9:1276` Baris tabel · `9:1277` Sel · `9:1279` Sel · `9:1281` Sel · `9:1283` Sel · `9:1285` Sel · `9:1289` Sel · `9:1291` Baris tabel · `9:1292` Sel · `9:1294` Sel · `9:1296` Sel · `9:1298` Sel · `9:1300` Sel · `9:1304` Sel · `9:1306` Paginasi

- `9:1310` cReview | 09 · Detail pembatalan
  - `9:1311` Sidebar · `9:1312` Identitas · `9:1313` Monogram · `9:1315` Ruang Kampus · `9:1349` Area kerja · `9:1350` Bilah atas · `9:1352` Akun · `9:1353` LINK:requests · `9:1355` Avatar · `9:1358` Konten · `9:1359` Judul · `9:1363` Permintaan · `9:1364` Data peminjaman · `9:1366` Pemohon · `9:1369` Jadwal · `9:1372` Status sebelum pembatalan · `9:1377` Alasan pemohon · `9:1380` Status saat ini · `9:1385` Keputusan · `9:1387` Catatan keputusan · `9:1389` Area teks · `9:1391` Tindakan

- `9:1396` aCancelled | 09 · Dibatalkan
  - `9:1397` Sidebar · `9:1398` Identitas · `9:1399` Monogram · `9:1401` Ruang Kampus · `9:1435` Area kerja · `9:1436` Bilah atas · `9:1438` Akun · `9:1439` LINK:requests · `9:1441` Avatar · `9:1444` Konten · `9:1445` Judul · `9:1449` Permintaan · `9:1450` Data peminjaman · `9:1452` Pemohon · `9:1455` Jadwal · `9:1458` Status sebelum pembatalan · `9:1463` Alasan pemohon · `9:1466` Status saat ini · `9:1471` Keputusan · `9:1473` Catatan keputusan · `9:1475` Area teks · `9:1477` Tindakan

- `9:1480` cancelDenied | 09 · Disetujui
  - `9:1481` Sidebar · `9:1482` Identitas · `9:1483` Monogram · `9:1485` Ruang Kampus · `9:1519` Area kerja · `9:1520` Bilah atas · `9:1522` Akun · `9:1523` LINK:requests · `9:1525` Avatar · `9:1528` Konten · `9:1529` Judul · `9:1533` Permintaan · `9:1534` Data peminjaman · `9:1536` Pemohon · `9:1539` Jadwal · `9:1542` Status sebelum pembatalan · `9:1547` Alasan pemohon · `9:1550` Status saat ini · `9:1555` Keputusan · `9:1557` Catatan keputusan · `9:1559` Area teks · `9:1561` Tindakan

- `9:1564` facilities | 10 · Data fasilitas
  - `9:1565` Sidebar · `9:1566` Identitas · `9:1567` Monogram · `9:1569` Ruang Kampus · `9:1603` Area kerja · `9:1604` Bilah atas · `9:1606` Akun · `9:1607` LINK:requests · `9:1609` Avatar · `9:1612` Konten · `9:1613` Judul dan aksi · `9:1614` Judul · `9:1619` Tab · `9:1624` Filter · `9:1625` Pencarian · `9:1629` Gedung · `9:1633` Status · `9:1637` Tabel / Daftar fasilitas · `9:1639` Tabel · `9:1640` Kepala tabel · `9:1641` Sel · `9:1643` Sel · `9:1645` Sel · `9:1647` Sel · `9:1649` Sel · `9:1651` Sel · `9:1653` Baris tabel · `9:1654` Sel · `9:1656` Sel · `9:1658` Sel · `9:1660` Sel · `9:1662` Sel · `9:1666` Sel · `9:1668` Baris tabel · `9:1669` Sel · `9:1671` Sel · `9:1673` Sel · `9:1675` Sel · `9:1677` Sel · `9:1681` Sel · `9:1683` Baris tabel · `9:1684` Sel · `9:1686` Sel · `9:1688` Sel · `9:1690` Sel · `9:1692` Sel · `9:1696` Sel · `9:1698` Baris tabel · `9:1699` Sel · `9:1701` Sel · `9:1703` Sel · `9:1705` Sel · `9:1707` Sel · `9:1711` Sel · `9:1713` Paginasi

- `9:1717` facilitySaved | 10 · Fasilitas tersimpan
  - `9:1718` Sidebar · `9:1719` Identitas · `9:1720` Monogram · `9:1722` Ruang Kampus · `9:1756` Area kerja · `9:1757` Bilah atas · `9:1759` Akun · `9:1760` LINK:requests · `9:1762` Avatar · `9:1765` Konten · `9:1766` Judul dan aksi · `9:1767` Judul · `9:1772` Tab · `9:1777` Data fasilitas disimpan · `9:1778` Pemberitahuan · `9:1779` Frame · `9:1783` Filter · `9:1784` Pencarian · `9:1788` Gedung · `9:1792` Status · `9:1796` Tabel / Daftar fasilitas · `9:1798` Tabel · `9:1799` Kepala tabel · `9:1800` Sel · `9:1802` Sel · `9:1804` Sel · `9:1806` Sel · `9:1808` Sel · `9:1810` Sel · `9:1812` Baris tabel · `9:1813` Sel · `9:1815` Sel · `9:1817` Sel · `9:1819` Sel · `9:1821` Sel · `9:1825` Sel · `9:1827` Baris tabel · `9:1828` Sel · `9:1830` Sel · `9:1832` Sel · `9:1834` Sel · `9:1836` Sel · `9:1840` Sel · `9:1842` Baris tabel · `9:1843` Sel · `9:1845` Sel · `9:1847` Sel · `9:1849` Sel · `9:1851` Sel · `9:1855` Sel · `9:1857` Baris tabel · `9:1858` Sel · `9:1860` Sel · `9:1862` Sel · `9:1864` Sel · `9:1866` Sel · `9:1870` Sel · `9:1872` Paginasi

- `9:1876` newFacility | 10 · Tambah Fasilitas
  - `9:1877` Sidebar · `9:1878` Identitas · `9:1879` Monogram · `9:1881` Ruang Kampus · `9:1915` Area kerja · `9:1916` Bilah atas · `9:1918` Akun · `9:1919` LINK:requests · `9:1921` Avatar · `9:1924` Konten · `9:1925` Judul · `9:1928` Tab · `9:1933` Data fasilitas · `9:1935` Lokasi · `9:1936` Gedung · `9:1940` Nama ruangan · `9:1944` Detail · `9:1945` Kapasitas · `9:1949` Jenis fasilitas · `9:1953` Status · `9:1957` Foto ilustrasi · `9:1961` Tindakan

- `9:1966` editFacility0 | 10 · Edit Fasilitas
  - `9:1967` Sidebar · `9:1968` Identitas · `9:1969` Monogram · `9:1971` Ruang Kampus · `9:2005` Area kerja · `9:2006` Bilah atas · `9:2008` Akun · `9:2009` LINK:requests · `9:2011` Avatar · `9:2014` Konten · `9:2015` Judul · `9:2018` Tab · `9:2023` Data fasilitas · `9:2025` Lokasi · `9:2026` Gedung · `9:2030` Nama ruangan · `9:2034` Detail · `9:2035` Kapasitas · `9:2039` Jenis fasilitas · `9:2043` Status · `9:2047` Foto ilustrasi · `9:2051` Tindakan

- `9:2056` editFacility1 | 10 · Edit Fasilitas
  - `9:2057` Sidebar · `9:2058` Identitas · `9:2059` Monogram · `9:2061` Ruang Kampus · `9:2095` Area kerja · `9:2096` Bilah atas · `9:2098` Akun · `9:2099` LINK:requests · `9:2101` Avatar · `9:2104` Konten · `9:2105` Judul · `9:2108` Tab · `9:2113` Data fasilitas · `9:2115` Lokasi · `9:2116` Gedung · `9:2120` Nama ruangan · `9:2124` Detail · `9:2125` Kapasitas · `9:2129` Jenis fasilitas · `9:2133` Status · `9:2137` Foto ilustrasi · `9:2141` Tindakan

- `9:2146` editFacility2 | 10 · Edit Fasilitas
  - `9:2147` Sidebar · `9:2148` Identitas · `9:2149` Monogram · `9:2151` Ruang Kampus · `9:2185` Area kerja · `9:2186` Bilah atas · `9:2188` Akun · `9:2189` LINK:requests · `9:2191` Avatar · `9:2194` Konten · `9:2195` Judul · `9:2198` Tab · `9:2203` Data fasilitas · `9:2205` Lokasi · `9:2206` Gedung · `9:2210` Nama ruangan · `9:2214` Detail · `9:2215` Kapasitas · `9:2219` Jenis fasilitas · `9:2223` Status · `9:2227` Foto ilustrasi · `9:2231` Tindakan

- `9:2236` editFacility3 | 10 · Edit Fasilitas
  - `9:2237` Sidebar · `9:2238` Identitas · `9:2239` Monogram · `9:2241` Ruang Kampus · `9:2275` Area kerja · `9:2276` Bilah atas · `9:2278` Akun · `9:2279` LINK:requests · `9:2281` Avatar · `9:2284` Konten · `9:2285` Judul · `9:2288` Tab · `9:2293` Data fasilitas · `9:2295` Lokasi · `9:2296` Gedung · `9:2300` Nama ruangan · `9:2304` Detail · `9:2305` Kapasitas · `9:2309` Jenis fasilitas · `9:2313` Status · `9:2317` Foto ilustrasi · `9:2321` Tindakan

- `9:2326` blocks | 10 · Kalender blokir
  - `9:2327` Sidebar · `9:2328` Identitas · `9:2329` Monogram · `9:2331` Ruang Kampus · `9:2365` Area kerja · `9:2366` Bilah atas · `9:2368` Akun · `9:2369` LINK:requests · `9:2371` Avatar · `9:2374` Konten · `9:2375` Judul · `9:2378` Tab · `9:2383` Kalender dan form · `9:2384` Kalender pemblokiran · `9:2385` Bulan · `9:2387` Frame · `9:2389` Hari · `9:2390` Sen · `9:2392` Sel · `9:2394` Rab · `9:2396` Kam · `9:2398` Jum · `9:2400` Sab · `9:2402` Min · `9:2404` Pekan · `9:2405` 30 · `9:2407` 1 · `9:2409` 2 · `9:2411` 3 · `9:2413` 4 · `9:2415` 5 · `9:2417` 6 · `9:2419` Pekan · `9:2420` 7 · `9:2422` 8 · `9:2424` 9 · `9:2426` 10 · `9:2428` 11 · `9:2430` 12 · `9:2432` 13 · `9:2434` Pekan · `9:2435` 14 · `9:2437` 15 · `9:2439` 16 · `9:2441` 17 · `9:2443` 18 · `9:2445` 19 · `9:2447` 20 · `9:2449` Pekan · `9:2450` 21 · `9:2452` 22 · `9:2454` 23 · `9:2456` 24 · `9:2458` 25 · `9:2460` 26 · `9:2462` 27 · `9:2464` Pekan · `9:2465` 28 · `9:2467` 29 · `9:2469` 30 · `9:2471` 31 · `9:2473` 1 · `9:2475` 2 · `9:2477` 3 · `9:2479` Legenda · `9:2484` Form pemblokiran · `9:2486` Fasilitas · `9:2490` Tanggal · `9:2494` Waktu · `9:2495` Jam mulai · `9:2499` Jam selesai · `9:2503` Alasan · `9:2505` Area teks

- `9:2509` blocksSaved | 10 · Jadwal terblokir
  - `9:2510` Sidebar · `9:2511` Identitas · `9:2512` Monogram · `9:2514` Ruang Kampus · `9:2548` Area kerja · `9:2549` Bilah atas · `9:2551` Akun · `9:2552` LINK:requests · `9:2554` Avatar · `9:2557` Konten · `9:2558` Judul · `9:2561` Tab · `9:2566` Jadwal diblokir · `9:2567` Pemberitahuan · `9:2568` Frame · `9:2572` Kalender dan form · `9:2573` Kalender pemblokiran · `9:2574` Bulan · `9:2576` Frame · `9:2578` Hari · `9:2579` Sen · `9:2581` Sel · `9:2583` Rab · `9:2585` Kam · `9:2587` Jum · `9:2589` Sab · `9:2591` Min · `9:2593` Pekan · `9:2594` 30 · `9:2596` 1 · `9:2598` 2 · `9:2600` 3 · `9:2602` 4 · `9:2604` 5 · `9:2606` 6 · `9:2608` Pekan · `9:2609` 7 · `9:2611` 8 · `9:2613` 9 · `9:2615` 10 · `9:2617` 11 · `9:2619` 12 · `9:2621` 13 · `9:2623` Pekan · `9:2624` 14 · `9:2626` 15 · `9:2628` 16 · `9:2630` 17 · `9:2632` 18 · `9:2634` 19 · `9:2636` 20 · `9:2638` Pekan · `9:2639` 21 · `9:2641` 22 · `9:2643` 23 · `9:2645` 24 · `9:2647` 25 · `9:2649` 26 · `9:2651` 27 · `9:2653` Pekan · `9:2654` 28 · `9:2656` 29 · `9:2658` 30 · `9:2660` 31 · `9:2662` 1 · `9:2664` 2 · `9:2666` 3 · `9:2668` Legenda · `9:2673` Form pemblokiran · `9:2675` Fasilitas · `9:2679` Tanggal · `9:2683` Waktu · `9:2684` Jam mulai · `9:2688` Jam selesai · `9:2692` Alasan · `9:2694` Area teks

- `9:2698` accounts | 11 · Akun pengguna
  - `9:2699` Sidebar · `9:2700` Identitas · `9:2701` Monogram · `9:2703` Ruang Kampus · `9:2737` Area kerja · `9:2738` Bilah atas · `9:2740` Akun · `9:2741` LINK:requests · `9:2743` Avatar · `9:2746` Konten · `9:2747` Judul · `9:2750` Filter · `9:2751` Pencarian · `9:2755` Peran · `9:2759` Status · `9:2763` Tabel / Daftar akun · `9:2765` Tabel · `9:2766` Kepala tabel · `9:2767` Sel · `9:2769` Sel · `9:2771` Sel · `9:2773` Sel · `9:2775` Sel · `9:2777` Baris tabel · `9:2778` Sel · `9:2780` Sel · `9:2782` Sel · `9:2784` Sel · `9:2788` Sel · `9:2790` Baris tabel · `9:2791` Sel · `9:2793` Sel · `9:2795` Sel · `9:2797` Sel · `9:2801` Sel · `9:2803` Baris tabel · `9:2804` Sel · `9:2806` Sel · `9:2808` Sel · `9:2810` Sel · `9:2814` Sel · `9:2816` Paginasi

- `9:2820` accountUpdated | 11 · Status akun berubah
  - `9:2821` Sidebar · `9:2822` Identitas · `9:2823` Monogram · `9:2825` Ruang Kampus · `9:2859` Area kerja · `9:2860` Bilah atas · `9:2862` Akun · `9:2863` LINK:requests · `9:2865` Avatar · `9:2868` Konten · `9:2869` Judul · `9:2872` Status akun diperbarui · `9:2873` Pemberitahuan · `9:2874` Frame · `9:2878` Filter · `9:2879` Pencarian · `9:2883` Peran · `9:2887` Status · `9:2891` Tabel / Daftar akun · `9:2893` Tabel · `9:2894` Kepala tabel · `9:2895` Sel · `9:2897` Sel · `9:2899` Sel · `9:2901` Sel · `9:2903` Sel · `9:2905` Baris tabel · `9:2906` Sel · `9:2908` Sel · `9:2910` Sel · `9:2912` Sel · `9:2916` Sel · `9:2918` Baris tabel · `9:2919` Sel · `9:2921` Sel · `9:2923` Sel · `9:2925` Sel · `9:2929` Sel · `9:2931` Baris tabel · `9:2932` Sel · `9:2934` Sel · `9:2936` Sel · `9:2938` Sel · `9:2942` Sel · `9:2944` Paginasi

- `9:2948` adminProfile | 11 · Profil Admin
  - `9:2949` Sidebar · `9:2950` Identitas · `9:2951` Monogram · `9:2953` Ruang Kampus · `9:2987` Area kerja · `9:2988` Bilah atas · `9:2990` Akun · `9:2991` LINK:requests · `9:2993` Avatar · `9:2996` Konten · `9:2997` Judul · `9:3000` Profil · `9:3001` Akun Admin · `9:3003` Nama · `9:3007` Identitas akun · `9:3011` Peran akun · `9:3017` Keamanan · `9:3019` Kata sandi saat ini · `9:3023` Kata sandi baru · `9:3027` Konfirmasi kata sandi

- `9:3033` adminProfileSaved | 11 · Profil Admin tersimpan
  - `9:3034` Sidebar · `9:3035` Identitas · `9:3036` Monogram · `9:3038` Ruang Kampus · `9:3072` Area kerja · `9:3073` Bilah atas · `9:3075` Akun · `9:3076` LINK:requests · `9:3078` Avatar · `9:3081` Konten · `9:3082` Judul · `9:3085` Perubahan disimpan · `9:3086` Pemberitahuan · `9:3087` Frame · `9:3091` Profil · `9:3092` Akun Admin · `9:3094` Nama · `9:3098` Identitas akun · `9:3102` Peran akun · `9:3108` Keamanan · `9:3110` Kata sandi saat ini · `9:3114` Kata sandi baru · `9:3118` Konfirmasi kata sandi

- `9:3124` reports | 12 · Laporan
  - `9:3125` Sidebar · `9:3126` Identitas · `9:3127` Monogram · `9:3129` Ruang Kampus · `9:3163` Area kerja · `9:3164` Bilah atas · `9:3166` Akun · `9:3167` LINK:requests · `9:3169` Avatar · `9:3172` Konten · `9:3173` Judul · `9:3176` Tab · `9:3181` Filter laporan · `9:3182` Periode · `9:3186` Status · `9:3190` Fasilitas · `9:3194` Statistik · `9:3195` Total peminjaman · `9:3196` Ikon · `9:3197` Frame · `9:3202` Disetujui · `9:3203` Ikon · `9:3204` Frame · `9:3209` Dibatalkan · `9:3210` Ikon · `9:3211` Frame · `9:3216` Tabel / Data peminjaman · `9:3218` Tabel · `9:3219` Kepala tabel · `9:3220` Sel · `9:3222` Sel · `9:3224` Sel · `9:3226` Sel · `9:3228` Sel · `9:3230` Sel · `9:3232` Baris tabel · `9:3233` Sel · `9:3235` Sel · `9:3237` Sel · `9:3239` Sel · `9:3241` Sel · `9:3245` Sel · `9:3247` Baris tabel · `9:3248` Sel · `9:3250` Sel · `9:3252` Sel · `9:3254` Sel · `9:3256` Sel · `9:3260` Sel · `9:3262` Baris tabel · `9:3263` Sel · `9:3265` Sel · `9:3267` Sel · `9:3269` Sel · `9:3271` Sel · `9:3275` Sel · `9:3277` Paginasi

- `9:3281` audit | 12 · Audit Log
  - `9:3282` Sidebar · `9:3283` Identitas · `9:3284` Monogram · `9:3286` Ruang Kampus · `9:3320` Area kerja · `9:3321` Bilah atas · `9:3323` Akun · `9:3324` LINK:requests · `9:3326` Avatar · `9:3329` Konten · `9:3330` Judul · `9:3333` Tab · `9:3338` Filter audit · `9:3339` Periode · `9:3343` Jenis aktivitas · `9:3347` Aktor · `9:3351` Tabel / Aktivitas sistem · `9:3353` Tabel · `9:3354` Kepala tabel · `9:3355` Sel · `9:3357` Sel · `9:3359` Sel · `9:3361` Sel · `9:3363` Baris tabel · `9:3364` Sel · `9:3366` Sel · `9:3368` Sel · `9:3370` Sel · `9:3372` Baris tabel · `9:3373` Sel · `9:3375` Sel · `9:3377` Sel · `9:3379` Sel · `9:3381` Baris tabel · `9:3382` Sel · `9:3384` Sel · `9:3386` Sel · `9:3388` Sel · `9:3390` Paginasi

- `9:3394` approveModal | Modal konfirmasi
  - `9:3397` Tindakan

- `9:3402` denyModal | Modal konfirmasi
  - `9:3405` Tindakan

- `9:3410` approveCModal | Modal konfirmasi
  - `9:3413` Tindakan

- `9:3418` denyCModal | Modal konfirmasi
  - `9:3421` Tindakan

- `9:3426` deactivateModal | Modal konfirmasi
  - `9:3429` Tindakan

- `9:3434` activateModal | Modal konfirmasi
  - `9:3437` Tindakan

- `9:3442` denyConflictModal | Modal konfirmasi
  - `9:3445` Tindakan

- `10:1173` mHome | Ruang untuk kegiatan kampus Anda
  - `10:1174` Navigasi ponsel · `10:1175` Identitas · `10:1176` Monogram · `10:1178` Ruang Kampus · `10:1183` Konten · `10:1190` Lab Komputer B-204

- `10:1199` mLogin | Masuk ke akun
  - `10:1200` Navigasi ponsel · `10:1201` Identitas · `10:1202` Monogram · `10:1204` Ruang Kampus · `10:1209` Konten · `10:1212` Identitas akun · `10:1216` Kata sandi · `10:1222` Akun demonstrasi

- `10:1226` mUDash | Dasbor Pengguna
  - `10:1227` Navigasi ponsel · `10:1228` Identitas · `10:1229` Monogram · `10:1231` Ruang Kampus · `10:1234` LINK:mUserMenu · `10:1236` Konten · `10:1239` Statistik · `10:1240` Total peminjaman · `10:1241` Ikon · `10:1242` Frame · `10:1247` Menunggu · `10:1248` Ikon · `10:1249` Frame · `10:1254` Statistik · `10:1255` Disetujui · `10:1256` Ikon · `10:1257` Frame · `10:1262` Ditolak · `10:1263` Ikon · `10:1264` Frame · `10:1271` Peminjaman terbaru

- `10:1275` mCatalog | Fasilitas dan Jadwal
  - `10:1276` Navigasi ponsel · `10:1277` Identitas · `10:1278` Monogram · `10:1280` Ruang Kampus · `10:1283` LINK:mUserMenu · `10:1285` Konten · `10:1288` Pencarian · `10:1292` Filter · `10:1293` Gedung · `10:1297` Tanggal · `10:1301` Lab Komputer B-204 · `10:1308` Jadwal · `10:1310` Slot · `10:1315` Slot

- `10:1320` mApply | Ajukan Peminjaman
  - `10:1321` Navigasi ponsel · `10:1322` Identitas · `10:1323` Monogram · `10:1325` Ruang Kampus · `10:1328` LINK:mUserMenu · `10:1330` Konten · `10:1333` Pemohon · `10:1337` Ruangan · `10:1341` Tanggal · `10:1345` Waktu · `10:1346` Jam mulai · `10:1350` Jam selesai · `10:1354` Keperluan · `10:1356` Area teks · `10:1358` Jumlah peserta · `10:1362` Slot tersedia · `10:1363` Pemberitahuan · `10:1364` Frame · `10:1368` Tindakan

- `10:1373` mHistory | Riwayat Peminjaman
  - `10:1374` Navigasi ponsel · `10:1375` Identitas · `10:1376` Monogram · `10:1378` Ruang Kampus · `10:1381` LINK:mUserMenu · `10:1383` Konten · `10:1386` Tab · `10:1391` Status · `10:1395` Peminjaman · `10:1403` Ruang Kelas A-103

- `10:1406` mSubmitted | Riwayat Peminjaman
  - `10:1407` Navigasi ponsel · `10:1408` Identitas · `10:1409` Monogram · `10:1411` Ruang Kampus · `10:1414` LINK:mUserMenu · `10:1416` Konten · `10:1419` Tab · `10:1424` Status · `10:1428` Peminjaman · `10:1436` Ruang Kelas A-103

- `10:1439` mCancelledHistory | Riwayat Peminjaman
  - `10:1440` Navigasi ponsel · `10:1441` Identitas · `10:1442` Monogram · `10:1444` Ruang Kampus · `10:1447` LINK:mUserMenu · `10:1449` Konten · `10:1452` Tab · `10:1457` Status · `10:1461` Peminjaman · `10:1469` Ruang Kelas A-103

- `10:1472` mADash | Dasbor Admin
  - `10:1473` Navigasi ponsel · `10:1474` Identitas · `10:1475` Monogram · `10:1477` Ruang Kampus · `10:1480` LINK:mAdminMenu · `10:1482` Konten · `10:1485` Statistik · `10:1486` Total fasilitas · `10:1487` Ikon · `10:1488` Frame · `10:1493` Total peminjaman · `10:1494` Ikon · `10:1495` Frame · `10:1500` Statistik · `10:1501` Menunggu · `10:1502` Ikon · `10:1503` Frame · `10:1508` Disetujui · `10:1509` Ikon · `10:1510` Frame · `10:1515` Permintaan pembatalan · `10:1519` Statistik peminjaman

- `10:1523` mRequests | Pengajuan Peminjaman
  - `10:1524` Navigasi ponsel · `10:1525` Identitas · `10:1526` Monogram · `10:1528` Ruang Kampus · `10:1531` LINK:mAdminMenu · `10:1533` Konten · `10:1536` Cari pengajuan · `10:1540` Detail pengajuan · `10:1549` Jadwal tersedia · `10:1550` Pemberitahuan · `10:1551` Frame · `10:1555` Catatan keputusan · `10:1557` Area teks · `10:1559` Keputusan

- `10:1564` mCancelAdmin | Permintaan Pembatalan
  - `10:1565` Navigasi ponsel · `10:1566` Identitas · `10:1567` Monogram · `10:1569` Ruang Kampus · `10:1572` LINK:mAdminMenu · `10:1574` Konten · `10:1577` Permintaan · `10:1586` Catatan keputusan · `10:1588` Area teks

- `10:1594` mFacilities | Pengelolaan Fasilitas
  - `10:1595` Navigasi ponsel · `10:1596` Identitas · `10:1597` Monogram · `10:1599` Ruang Kampus · `10:1602` LINK:mAdminMenu · `10:1604` Konten · `10:1607` Tab · `10:1612` Lab Komputer B-204 · `10:1618` Ruang Kelas A-103

- `10:1622` mAccounts | Pengelolaan Pengguna
  - `10:1623` Navigasi ponsel · `10:1624` Identitas · `10:1625` Monogram · `10:1627` Ruang Kampus · `10:1630` LINK:mAdminMenu · `10:1632` Konten · `10:1635` Pencarian · `10:1639` Nadia Putri · `10:1642` Fikri Ramadhan

- `10:1648` mReports | Laporan Peminjaman
  - `10:1649` Navigasi ponsel · `10:1650` Identitas · `10:1651` Monogram · `10:1653` Ruang Kampus · `10:1656` LINK:mAdminMenu · `10:1658` Konten · `10:1661` Tab · `10:1666` Periode · `10:1670` Statistik · `10:1671` Total · `10:1672` Ikon · `10:1673` Frame · `10:1678` Disetujui · `10:1679` Ikon · `10:1680` Frame · `10:1685` Lab Komputer B-204

- `10:1688` mDetail | Detail Peminjaman
  - `10:1689` Navigasi ponsel · `10:1690` Identitas · `10:1691` Monogram · `10:1693` Ruang Kampus · `10:1696` LINK:mUserMenu · `10:1698` Konten · `10:1701` Peminjaman · `10:1707` Pengambilan kunci · `10:1708` Pemberitahuan · `10:1709` Frame

- `10:1717` mCancelForm | Ajukan Pembatalan
  - `10:1718` Navigasi ponsel · `10:1719` Identitas · `10:1720` Monogram · `10:1722` Ruang Kampus · `10:1725` LINK:mUserMenu · `10:1727` Konten · `10:1730` Alasan · `10:1732` Area teks

- `10:1738` mPendingDetail | Detail Peminjaman
  - `10:1739` Navigasi ponsel · `10:1740` Identitas · `10:1741` Monogram · `10:1743` Ruang Kampus · `10:1746` LINK:mUserMenu · `10:1748` Konten · `10:1751` Peminjaman

- `10:1759` mCancelWaiting | Detail Peminjaman
  - `10:1760` Navigasi ponsel · `10:1761` Identitas · `10:1762` Monogram · `10:1764` Ruang Kampus · `10:1767` LINK:mUserMenu · `10:1769` Konten · `10:1772` Peminjaman

- `10:1780` mCancelled | Detail Peminjaman
  - `10:1781` Navigasi ponsel · `10:1782` Identitas · `10:1783` Monogram · `10:1785` Ruang Kampus · `10:1788` LINK:mUserMenu · `10:1790` Konten · `10:1793` Peminjaman

- `10:1801` mNotice | Notifikasi
  - `10:1802` Navigasi ponsel · `10:1803` Identitas · `10:1804` Monogram · `10:1806` Ruang Kampus · `10:1809` LINK:mUserMenu · `10:1811` Konten · `10:1814` Tab · `10:1819` Peminjaman disetujui

- `10:1823` mAudit | Audit Log
  - `10:1824` Navigasi ponsel · `10:1825` Identitas · `10:1826` Monogram · `10:1828` Ruang Kampus · `10:1831` LINK:mAdminMenu · `10:1833` Konten · `10:1836` Tab · `10:1841` Periode · `10:1845` Setujui peminjaman · `10:1848` Ajukan peminjaman

- `10:1851` mBlock | Blokir Jadwal
  - `10:1852` Navigasi ponsel · `10:1853` Identitas · `10:1854` Monogram · `10:1856` Ruang Kampus · `10:1859` LINK:mAdminMenu · `10:1861` Konten · `10:1864` Fasilitas · `10:1868` Tanggal blokir · `10:1872` Jam · `10:1873` Jam mulai · `10:1877` Jam selesai · `10:1881` Alasan · `10:1883` Area teks

- `10:1887` mEdit | Data Fasilitas
  - `10:1888` Navigasi ponsel · `10:1889` Identitas · `10:1890` Monogram · `10:1892` Ruang Kampus · `10:1895` LINK:mAdminMenu · `10:1897` Konten · `10:1900` Gedung · `10:1904` Nama ruangan · `10:1908` Kapasitas · `10:1912` Jenis · `10:1916` Status

- `10:1922` mProfile | Profil
  - `10:1923` Navigasi ponsel · `10:1924` Identitas · `10:1925` Monogram · `10:1927` Ruang Kampus · `10:1930` LINK:mUserMenu · `10:1932` Konten · `10:1935` Nama pengguna · `10:1939` Identitas akun · `10:1943` Peran · `10:1950` Kata sandi saat ini · `10:1954` Kata sandi baru · `10:1958` Konfirmasi

- `10:1964` mUserMenu | Navigasi User
  - `10:1965` Navigasi ponsel · `10:1966` Identitas · `10:1967` Monogram · `10:1969` Ruang Kampus · `10:1972` LINK:mUserMenu · `10:1974` Konten

- `10:1989` mAdminMenu | Navigasi Admin
  - `10:1990` Navigasi ponsel · `10:1991` Identitas · `10:1992` Monogram · `10:1994` Ruang Kampus · `10:1997` LINK:mAdminMenu · `10:1999` Konten

- `10:2022` mSend | Modal responsif
  - `10:2025` Tindakan

- `10:2030` mSendCancel | Modal responsif
  - `10:2033` Tindakan

- `10:2038` mApprove | Modal responsif
  - `10:2041` Tindakan

- `10:2046` mDeny | Modal responsif
  - `10:2049` Tindakan

- `10:2054` mApproveCancel | Modal responsif
  - `10:2057` Tindakan

- `10:2062` mDenyCancel | Modal responsif
  - `10:2065` Tindakan
