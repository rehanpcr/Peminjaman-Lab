<x-shell title="Reservasi fasilitas kampus" public>
    <div class="landing-page">
        <section class="landing-hero">
            <p class="design-eyebrow"><i data-lucide="calendar-days" aria-hidden="true"></i> Peminjaman fasilitas kampus</p>
            <h1>Ruang untuk kegiatan kampus Anda</h1>
            <p>Temukan ruangan dan laboratorium, cek jadwal, lalu ajukan peminjaman untuk kegiatan akademik.</p>
            <a class="button outline-button" href="#fasilitas">Lihat Fasilitas</a>
        </section>
        <section id="fasilitas" class="section-space">
            <div class="intro">
                <h2>Fasilitas unggulan</h2>
                <a href="{{ auth()->check() ? route('catalog') : route('login') }}">Lihat semua fasilitas</a>
            </div>
            <div class="card-grid landing-facilities">
                @forelse ($rooms as $room)
                    <article class="card facility-preview">
                        <x-facility-image :room="$room" />
                        <p class="facility-type">{{ $room->type === 'laboratorium' ? 'Laboratorium' : 'Ruangan' }}</p>
                        <h3>{{ $room->name }}</h3>
                        <p>{{ $room->building->name }} · Lantai {{ $room->floor }} · {{ $room->capacity }} peserta</p>
                        @if(auth()->user()?->isAdmin())
                            <a class="button outline-button" href="{{ route('calendar', ['room_id' => $room->id]) }}">Lihat jadwal</a>
                        @else
                            <a class="button outline-button" href="{{ auth()->check() ? route('bookings.create', ['room_id' => $room->id]) : route('login') }}">Ajukan Peminjaman</a>
                        @endif
                    </article>
                @empty
                    <p>Daftar fasilitas akan tampil setelah ditambahkan.</p>
                @endforelse
            </div>
        </section>
        <section class="landing-steps section-space">
            <h2>Cara meminjam</h2>
            <ol><li><span aria-hidden="true">1</span>Pilih fasilitas</li><li><span aria-hidden="true">2</span>Ajukan jadwal</li><li><span aria-hidden="true">3</span>Pantau persetujuan</li></ol>
        </section>
    </div>
</x-shell>
