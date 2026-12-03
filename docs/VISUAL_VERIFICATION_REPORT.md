# Verifikasi visual

Chrome headless merender komponen Blade Status dengan CSS hasil build, Inter lokal, dan SVG asli pada viewport 462 × 272. Fixture memakai lima nilai enum Laravel dan susunan posisi rujukan untuk membandingkan komponen secara terisolasi. Referensi Figma diperoleh dari design context node `1:224`.

- Warna lima badge, ikon titik, bentuk pil dan ukuran huruf tampak konsisten dengan referensi.
- Kapitalisasi dua status “Menunggu” mengikuti label enum aplikasi dan berbeda dari screenshot Figma. Fixture memakai lima status booking, sedangkan frame Figma juga mendemonstrasikan lima status fasilitas dan jadwal. Posisi antarbari pada fixture bukan layout halaman aplikasi.
- Pemeriksaan route autentikasi, dashboard, menu mobile, form dan CRUD di browser serta pengukuran responsive per layar masih tertunda. Screenshot referensi layar belum tersedia. Kesesuaian visual halaman belum dinilai.

[Screenshot fixture Status](visual-verification/status-component.png)

## Phase 5 · Shared layout

Enam PNG sumber tersedia pada `docs/figma/`. Dimensi dibandingkan dengan metadata sebelum perbandingan. Semua ekspor berskala 1×.

| PNG | Dimensi | Bukti yang digunakan |
| --- | --- | --- |
| Fondasi visual | 1200 × 841 | Identitas, Inter dan palet `1:147` |
| Components and Variants | 1250 × 860 | Tombol `1:215`, item navigasi dan gaya kontrol |
| Public Pages | 6120 × 2190 | Navbar `2:3` pada frame `2:2` |
| User Pages | 6120 × 7490 | Dasbor `3:26`, sidebar `3:27`, topbar `3:54` |
| Admin Pages | 6120 × 8450 | Dasbor `9:428` dan sidebar `9:429` |
| Responsive Web · 390 px | 5350 × 3480 | `10:1173`, `10:1226`, `10:1472`, `10:1964`, `10:1989` |

Chrome headless melalui CDP membuka aplikasi Laravel pada database SQLite baru yang diisolasi. Screenshot memuat data sintetis dari database verifikasi. Pengukuran browser mengonfirmasi sidebar 248 px, topbar 72 px, navbar publik 106 px dan tidak ada overflow dokumen pada kedua dashboard mobile setelah viewport stabil. Tabel lebar masih dapat digulir di kontainernya.

Perbandingan mengonfirmasi posisi dan warna monogram, panel sidebar putih, aksen aktif, breadcrumb, navbar dan bentuk menu mobile. Perbedaan tersisa mencakup jumlah item karena route existing tetap tersedia, indikator unread dinamis, gaya dropdown terbuka tanpa referensi khusus, dan scrollbar sistem pada viewport yang dapat digulir. Isi dashboard dan hero berada pada lingkup Phase 6.

- Publik [desktop](visual-verification/phase-5/public-desktop.png) · [mobile](visual-verification/phase-5/public-mobile.png)
- User [desktop](visual-verification/phase-5/user-desktop.png) · [mobile](visual-verification/phase-5/user-mobile.png) · [drawer](visual-verification/phase-5/user-mobile-menu.png) · [notifikasi](visual-verification/phase-5/user-notifications.png) · [profil](visual-verification/phase-5/user-profile.png)
- Admin [desktop](visual-verification/phase-5/admin-desktop.png) · [mobile](visual-verification/phase-5/admin-mobile.png) · [drawer](visual-verification/phase-5/admin-mobile-menu.png) · [notifikasi](visual-verification/phase-5/admin-notifications.png) · [profil](visual-verification/phase-5/admin-profile.png)

## Phase 6 · Halaman dan state

Chrome headless melalui CDP merekam 70 screenshot dengan akun sintetis pada SQLite terisolasi. Ukuran utama 1440 × 1024 dan 390 × 980. Dua pemeriksaan tambahan memakai 768 × 1024. PNG implementasi disusun per batch di [folder Phase 6](visual-verification/phase-6/). Referensi crop tersedia di [manifest](FIGMA_REFERENCE_MANIFEST.md).

| Batch | Screenshot | Hasil pemeriksaan dan perbedaan yang terlihat |
| --- | ---: | --- |
| A | 12 | Perbandingan hero `2:2` dan panel login `2:124`. Margin kiri panel desktop disesuaikan dari bukti browser. Jumlah kartu mengikuti data aplikasi. Form login mempertahankan lupa kata sandi serta tanpa shortcut akun demo. Alur 2FA dan reset adalah adaptasi. |
| B | 6 | Grid metrik, daftar peminjaman dan kartu katalog dibandingkan dengan `3:26` dan `3:160`. Kalender tetap route tersendiri. Filter lebih banyak karena mempertahankan kapasitas dan rentang jam. |
| C | 4 | Form dua panel dan dialog dibandingkan dengan `3:278` dan `3:1723`. Posisi aksi modal dipindah ke kiri. Form memakai dua datetime native dan pengecekan slot server. |
| D | 10 | Riwayat, detail, tulis alasan pembatalan, notifikasi, dan profil dirender. Penempatan status dan rincian memakai dua panel pada desktop. Isi histori berbeda menurut data pengujian. |
| E | 12 | Dashboard `9:428`, antrean dan review `9:739` dibandingkan. Dashboard mempertahankan dua grafik serta statistik pembanding yang tersedia dari backend. |
| F | 20 | Daftar fasilitas `9:1564`, kalender blokir `9:2326`, serta form master desktop/mobile diperiksa. Form blokir memiliki route tersendiri. Overflow mobil pada input waktu diperbaiki dengan form satu kolom. |
| G | 4 | Laporan `9:3124` dan audit `9:3281` dibandingkan. Filter dan identitas yang sudah disediakan aplikasi tetap dipakai. |
| H | 2 | Laporan dan edit fasilitas diperiksa pada lebar tablet. Dokumen tidak overflow pada viewport yang lulus; tabel tetap dapat digulir di kontainer. |

Perbandingan visual berfokus pada struktur, komponen dan spacing layar utama. Screenshot state admin yang tersedia mencakup hasil persetujuan dan antrean/review pembatalan. Penolakan dan konflik masih perlu screenshot browser tersendiri; alurnya tercakup oleh pengujian fitur. Dropdown terbuka, pemilih native, skeleton dan halaman tanpa padanan tetap tercatat sebagai adaptasi sistem desain.
