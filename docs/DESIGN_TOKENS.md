# Token desain Ruang Kampus

Sumber Figma adalah Fondasi visual `1:147`, Tipografi `1:207`, Tombol `1:215`, Input `1:255`, dan konteks Status `1:224`. Implementasi berada di `resources/css/design-tokens.css`, diimpor dari `app.css`.

| Kelompok | Nilai terverifikasi |
| --- | --- |
| Palet | navy #1E3A8A, blue #2563EB, bg #F8FAFC, white #FFFFFF, border #E2E8F0, ink #0F172A, muted #64748B, green #16A34A, amber #D97706, red #DC2626, pale #EFF6FF, dark #142658 |
| Tipografi | Inter, judul 32/700, judul bagian 20/600, isi 14/400, label 12/500 |
| Spacing | Gutter desktop 24 px dan margin mobile 20 px tercatat sebagai referensi untuk layout |
| Kontrol | Tinggi tombol 42 px, tinggi input/pemilih 43 px |
| Status | Tinggi 28 px, radius 14 px, padding horizontal 10 px, gap 6 px dan teks 11/600 |
| Status menunggu | #FEF3C7 / #854D0E |
| Status disetujui | #DCFCE7 / #166534 |
| Status ditolak | #FEE2E2 / #991B1B |
| Status menunggu pembatalan | #FFEDD5 / #9A3412 |
| Status netral atau dibatalkan | #F1F5F9 / #475569 |

Phase 5 menerapkan sidebar 248 px, topbar 72 px, navbar publik 106 px, navbar mobile 70 px, monogram 40 px, dan margin mobile 20 px. Sumbernya metadata `2:3`, `3:27`, `3:54`, `10:1965`, `1:149`, `1:213` dan PNG section lokal 1×. Sidebar putih, aksen aktif biru pucat, dan drawer satu kolom mengikuti referensi. Breakpoint 850 px mengikuti aplikasi.

Radius kontrol/kartu dan shadow kartu menggunakan nilai existing sementara. Warna hover, alert, dan tabel merupakan penerapan palet pada komponen existing. Styling dropdown profil dan notifikasi menggunakan palet yang sama. Lima SVG titik asli disimpan di `public/assets/figma/status/`.

Phase 6 memakai palet tersebut pada panel autentikasi, landing, metrik, tab dan form. Lebar dialog mengikuti 510 px desktop dan margin 20 px pada viewport 390 px. Kontrol native mempertahankan perilaku browser. Warna grafik menyesuaikan palet visual, dengan dataset dan data bulan tetap berasal dari aplikasi.
