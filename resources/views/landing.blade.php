<x-shell title="Reservasi fasilitas kampus" public>
    <section class="hero">
        <div><span class="hero-label"><i data-lucide="building-2"></i> Fasilitas kampus</span>
        <h1>Pesan ruang untuk kegiatan kampus Anda.</h1>
        <p>Temukan ruang dan laboratorium, periksa ketersediaan, dan ajukan peminjaman dalam satu portal.</p>
        <a class="button" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Buka portal <i data-lucide="arrow-right"></i></a></div>
        <div class="hero-art" aria-hidden="true"><div class="hero-tile"><i data-lucide="calendar-days"></i></div><div class="hero-tile"><i data-lucide="door-open"></i></div><div class="hero-tile"><i data-lucide="building-2"></i></div><div class="hero-tile"><i data-lucide="check"></i></div></div>
    </section>
    <section class="section-space"><h2>Fasilitas tersedia</h2>
        <div class="card-grid">
            @forelse ($rooms as $room)<article class="card"><span class="tile-icon"><i data-lucide="door-open"></i></span><h3>{{ $room->name }}</h3><p>{{ $room->building->name }} · {{ $room->capacity }} peserta</p></article>
            @empty<p>Daftar fasilitas akan tampil setelah ditambahkan.</p>@endforelse
        </div>
    </section>
    <section class="section-space"><h2>Cara meminjam</h2><div class="card-grid">
        <article class="card"><h3>Periksa jadwal</h3><p>Pilih fasilitas dan cari waktu yang tersedia di kalender.</p></article>
        <article class="card"><h3>Kirim pengajuan</h3><p>Isi jadwal, jumlah peserta, dan keperluan kegiatan.</p></article>
        <article class="card"><h3>Tunggu keputusan</h3><p>Pantau status dan keputusan Admin melalui notifikasi.</p></article>
    </div></section>
</x-shell>
