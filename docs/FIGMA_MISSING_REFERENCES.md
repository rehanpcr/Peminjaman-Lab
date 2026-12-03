# Referensi Figma yang masih diperlukan

Folder `docs/figma/` kini berisi enam PNG lokal. Kanvas Public, User, Admin dan Responsive dapat dipotong mengikuti koordinat metadata. Tabel di bawah adalah inventaris permintaan konteks per frame dari fase sebelumnya. Screenshot yang sudah tercakup pada kanvas lokal dapat dipakai kembali untuk Phase 6.

Status `1:224` 462 × 272 memiliki konteks dan screenshot. Lima SVG titik asli berhasil diunduh dari URL aset yang dikembalikan oleh konteks sebelumnya. Layar tanpa frame, seperti 2FA, reset password dan gedung, memakai adaptasi sistem setelah referensi autentikasi dan master data tersedia.

Phase 5 memakai navbar publik `2:3`, sidebar User `3:27`, topbar User `3:54`, chrome dasbor Admin `9:428`, dan menu mobile User/Admin `10:1964`/`10:1989` dari PNG lokal. Referensi khusus untuk state dropdown profil/notifikasi terbuka dan variasi fokus belum teridentifikasi.

Untuk Phase 6, 101 frame tersedia sebagai crop 1× pada [manifest](FIGMA_REFERENCE_MANIFEST.md). Starter prototipe `11:1295` tidak memiliki PNG section lokal. Alur tanpa frame khusus dan state focus/loading memakai adaptasi yang disetujui. Pemilih ruang, tanggal dan waktu menggunakan kontrol native dengan kontrak input existing; screenshot prototipe menunjukkan gaya referensi keseluruhan.

| Frame | Node ID | Dimensi px | Referensi yang dibutuhkan |
| --- | --- | --- | --- |
| Fondasi visual | `1:147` | 1200 × 841 | Screenshot dan design context per frame |
| Tombol | `1:215` | 572 × 80 | Screenshot dan design context per frame |
| Prototype · titik mulai | `11:1295` | 1200 × 665 | Screenshot dan design context per frame |
| home \| 01 · Beranda publik | `2:2` | 1440 × 1024 | Screenshot dan design context per frame |
| publicCatalog \| 01 · Fasilitas publik | `2:69` | 1440 × 1024 | Screenshot dan design context per frame |
| login \| 02 · Masuk | `2:124` | 1440 × 1024 | Screenshot dan design context per frame |
| loginError \| 02 · Kredensial tidak sesuai | `2:168` | 1440 × 1024 | Screenshot dan design context per frame |
| loginVisible \| 02 · Kata sandi terlihat | `2:213` | 1440 × 1024 | Screenshot dan design context per frame |
| uDash \| 03 · Dasbor pengguna | `3:26` | 1440 × 1024 | Screenshot dan design context per frame |
| catalog \| 04 · Fasilitas dan jadwal | `3:160` | 1440 × 1024 | Screenshot dan design context per frame |
| apply \| 05 · Form pengajuan Lab Komputer B-204 | `3:278` | 1440 × 1024 | Screenshot dan design context per frame |
| conflict \| 05 · Validasi bentrok | `3:383` | 1440 × 1024 | Screenshot dan design context per frame |
| applyClass \| 05 · Form pengajuan Ruang Kelas A-103 | `3:488` | 1440 × 1024 | Screenshot dan design context per frame |
| applySeminar \| 05 · Form pengajuan Ruang Seminar C-301 | `3:593` | 1440 × 1024 | Screenshot dan design context per frame |
| history \| 06 · Riwayat | `3:698` | 1440 × 1024 | Screenshot dan design context per frame |
| submitted \| 06 · Menunggu Persetujuan | `3:809` | 1440 × 1024 | Screenshot dan design context per frame |
| historyCancelled \| 06 · Dibatalkan | `3:926` | 1440 × 1024 | Screenshot dan design context per frame |
| notice \| 06 · Notifikasi | `3:1037` | 1440 × 1024 | Screenshot dan design context per frame |
| detail \| 06 · Detail / Disetujui | `3:1098` | 1440 × 1024 | Screenshot dan design context per frame |
| rejected \| 06 · Detail / Ditolak | `3:1175` | 1440 × 1024 | Screenshot dan design context per frame |
| pendingDetail \| 06 · Detail / Menunggu Persetujuan | `3:1244` | 1440 × 1024 | Screenshot dan design context per frame |
| cancelWaiting \| 06 · Detail / Menunggu Pembatalan | `3:1313` | 1440 × 1024 | Screenshot dan design context per frame |
| cancelled \| 06 · Detail / Dibatalkan | `3:1382` | 1440 × 1024 | Screenshot dan design context per frame |
| oldDetail \| 06 · Detail / Peminjaman lampau | `3:1451` | 1440 × 1024 | Screenshot dan design context per frame |
| cancelForm \| 06 · Form pembatalan | `3:1520` | 1440 × 1024 | Screenshot dan design context per frame |
| profile \| 11 · Profil pengguna | `3:1571` | 1440 × 1024 | Screenshot dan design context per frame |
| profileSaved \| 11 · Profil pengguna tersimpan | `3:1644` | 1440 × 1024 | Screenshot dan design context per frame |
| submitModal \| Modal konfirmasi | `3:1723` | 510 × 174 | Screenshot dan design context per frame |
| submitClass \| Modal konfirmasi | `3:1731` | 510 × 174 | Screenshot dan design context per frame |
| submitSeminar \| Modal konfirmasi | `3:1739` | 510 × 174 | Screenshot dan design context per frame |
| cancelModal \| Modal konfirmasi | `3:1747` | 510 × 191 | Screenshot dan design context per frame |
| classSent \| 05 · Pengajuan terkirim | `3:1755` | 1440 × 1024 | Screenshot dan design context per frame |
| seminarSent \| 05 · Pengajuan terkirim | `3:1803` | 1440 × 1024 | Screenshot dan design context per frame |
| pickRoom \| Pemilih | `11:1360` | 330 × 262 | Screenshot dan design context per frame |
| pickTime \| Pemilih | `11:1370` | 330 × 211 | Screenshot dan design context per frame |
| pickDate \| Pemilih tanggal | `11:1378` | 330 × 315 | Screenshot dan design context per frame |
| aDash \| 07 · Dasbor Admin | `9:428` | 1440 × 1024 | Screenshot dan design context per frame |
| requests \| 08 · Daftar pengajuan | `9:609` | 1440 × 1024 | Screenshot dan design context per frame |
| review \| 08 · Detail pengajuan | `9:739` | 1440 × 1024 | Screenshot dan design context per frame |
| reviewConflict \| 08 · Jadwal bentrok | `9:832` | 1440 × 1024 | Screenshot dan design context per frame |
| acceptedAdmin \| 08 · Disetujui | `9:925` | 1440 × 1024 | Screenshot dan design context per frame |
| deniedAdmin \| 08 · Ditolak | `9:1015` | 1440 × 1024 | Screenshot dan design context per frame |
| deniedConflict \| 08 · Ditolak | `9:1105` | 1440 × 1024 | Screenshot dan design context per frame |
| cRequests \| 09 · Permintaan pembatalan | `9:1195` | 1440 × 1024 | Screenshot dan design context per frame |
| cReview \| 09 · Detail pembatalan | `9:1310` | 1440 × 1024 | Screenshot dan design context per frame |
| aCancelled \| 09 · Dibatalkan | `9:1396` | 1440 × 1024 | Screenshot dan design context per frame |
| cancelDenied \| 09 · Disetujui | `9:1480` | 1440 × 1024 | Screenshot dan design context per frame |
| facilities \| 10 · Data fasilitas | `9:1564` | 1440 × 1024 | Screenshot dan design context per frame |
| facilitySaved \| 10 · Fasilitas tersimpan | `9:1717` | 1440 × 1024 | Screenshot dan design context per frame |
| newFacility \| 10 · Tambah Fasilitas | `9:1876` | 1440 × 1024 | Screenshot dan design context per frame |
| editFacility0 \| 10 · Edit Fasilitas | `9:1966` | 1440 × 1024 | Screenshot dan design context per frame |
| editFacility1 \| 10 · Edit Fasilitas | `9:2056` | 1440 × 1024 | Screenshot dan design context per frame |
| editFacility2 \| 10 · Edit Fasilitas | `9:2146` | 1440 × 1024 | Screenshot dan design context per frame |
| editFacility3 \| 10 · Edit Fasilitas | `9:2236` | 1440 × 1024 | Screenshot dan design context per frame |
| blocks \| 10 · Kalender blokir | `9:2326` | 1440 × 1024 | Screenshot dan design context per frame |
| blocksSaved \| 10 · Jadwal terblokir | `9:2509` | 1440 × 1024 | Screenshot dan design context per frame |
| accounts \| 11 · Akun pengguna | `9:2698` | 1440 × 1024 | Screenshot dan design context per frame |
| accountUpdated \| 11 · Status akun berubah | `9:2820` | 1440 × 1024 | Screenshot dan design context per frame |
| adminProfile \| 11 · Profil Admin | `9:2948` | 1440 × 1024 | Screenshot dan design context per frame |
| adminProfileSaved \| 11 · Profil Admin tersimpan | `9:3033` | 1440 × 1024 | Screenshot dan design context per frame |
| reports \| 12 · Laporan | `9:3124` | 1440 × 1024 | Screenshot dan design context per frame |
| audit \| 12 · Audit Log | `9:3281` | 1440 × 1024 | Screenshot dan design context per frame |
| approveModal \| Modal konfirmasi | `9:3394` | 510 × 174 | Screenshot dan design context per frame |
| denyModal \| Modal konfirmasi | `9:3402` | 510 × 174 | Screenshot dan design context per frame |
| approveCModal \| Modal konfirmasi | `9:3410` | 510 × 174 | Screenshot dan design context per frame |
| denyCModal \| Modal konfirmasi | `9:3418` | 510 × 174 | Screenshot dan design context per frame |
| deactivateModal \| Modal konfirmasi | `9:3426` | 510 × 174 | Screenshot dan design context per frame |
| activateModal \| Modal konfirmasi | `9:3434` | 510 × 174 | Screenshot dan design context per frame |
| denyConflictModal \| Modal konfirmasi | `9:3442` | 510 × 174 | Screenshot dan design context per frame |
| mHome \| Ruang untuk kegiatan kampus Anda | `10:1173` | 390 × 980 | Screenshot dan design context per frame |
| mLogin \| Masuk ke akun | `10:1199` | 390 × 980 | Screenshot dan design context per frame |
| mUDash \| Dasbor Pengguna | `10:1226` | 390 × 980 | Screenshot dan design context per frame |
| mCatalog \| Fasilitas dan Jadwal | `10:1275` | 390 × 980 | Screenshot dan design context per frame |
| mApply \| Ajukan Peminjaman | `10:1320` | 390 × 980 | Screenshot dan design context per frame |
| mHistory \| Riwayat Peminjaman | `10:1373` | 390 × 980 | Screenshot dan design context per frame |
| mSubmitted \| Riwayat Peminjaman | `10:1406` | 390 × 980 | Screenshot dan design context per frame |
| mCancelledHistory \| Riwayat Peminjaman | `10:1439` | 390 × 980 | Screenshot dan design context per frame |
| mADash \| Dasbor Admin | `10:1472` | 390 × 980 | Screenshot dan design context per frame |
| mRequests \| Pengajuan Peminjaman | `10:1523` | 390 × 980 | Screenshot dan design context per frame |
| mCancelAdmin \| Permintaan Pembatalan | `10:1564` | 390 × 980 | Screenshot dan design context per frame |
| mFacilities \| Pengelolaan Fasilitas | `10:1594` | 390 × 980 | Screenshot dan design context per frame |
| mAccounts \| Pengelolaan Pengguna | `10:1622` | 390 × 980 | Screenshot dan design context per frame |
| mReports \| Laporan Peminjaman | `10:1648` | 390 × 980 | Screenshot dan design context per frame |
| mDetail \| Detail Peminjaman | `10:1688` | 390 × 980 | Screenshot dan design context per frame |
| mCancelForm \| Ajukan Pembatalan | `10:1717` | 390 × 980 | Screenshot dan design context per frame |
| mPendingDetail \| Detail Peminjaman | `10:1738` | 390 × 980 | Screenshot dan design context per frame |
| mCancelWaiting \| Detail Peminjaman | `10:1759` | 390 × 980 | Screenshot dan design context per frame |
| mCancelled \| Detail Peminjaman | `10:1780` | 390 × 980 | Screenshot dan design context per frame |
| mNotice \| Notifikasi | `10:1801` | 390 × 980 | Screenshot dan design context per frame |
| mAudit \| Audit Log | `10:1823` | 390 × 980 | Screenshot dan design context per frame |
| mBlock \| Blokir Jadwal | `10:1851` | 390 × 980 | Screenshot dan design context per frame |
| mEdit \| Data Fasilitas | `10:1887` | 390 × 980 | Screenshot dan design context per frame |
| mProfile \| Profil | `10:1922` | 390 × 980 | Screenshot dan design context per frame |
| mUserMenu \| Navigasi User | `10:1964` | 390 × 980 | Screenshot dan design context per frame |
| mAdminMenu \| Navigasi Admin | `10:1989` | 390 × 980 | Screenshot dan design context per frame |
| mSend \| Modal responsif | `10:2022` | 350 × 174 | Screenshot dan design context per frame |
| mSendCancel \| Modal responsif | `10:2030` | 350 × 174 | Screenshot dan design context per frame |
| mApprove \| Modal responsif | `10:2038` | 350 × 174 | Screenshot dan design context per frame |
| mDeny \| Modal responsif | `10:2046` | 350 × 174 | Screenshot dan design context per frame |
| mApproveCancel \| Modal responsif | `10:2054` | 350 × 174 | Screenshot dan design context per frame |
| mDenyCancel \| Modal responsif | `10:2062` | 350 × 174 | Screenshot dan design context per frame |
