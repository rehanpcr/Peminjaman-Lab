<x-shell title="Fasilitas dan Jadwal">
<div class="intro"><p>Cari fasilitas dan periksa slot sebelum mengajukan peminjaman.</p><a class="button outline-button" href="{{ route('calendar') }}">Kalender Ketersediaan</a></div>
<section aria-label="Filter fasilitas"><form method="get" class="filters page-filters">
<x-field label="Cari fasilitas" name="q" :value="request('q')" />
<label class="field"><span>Gedung</span><select name="building_id"><option value="">Semua gedung</option>@foreach($buildings as $building)<option value="{{ $building->id }}" @selected((string) $building->id === request('building_id'))>{{ $building->name }}</option>@endforeach</select></label>
<label class="field"><span>Jenis fasilitas</span><select name="type"><option value="">Semua jenis</option><option value="ruang" @selected(request('type')==='ruang')>Ruang</option><option value="laboratorium" @selected(request('type')==='laboratorium')>Laboratorium</option></select></label>
<x-field label="Kapasitas minimum" name="capacity" type="number" min="1" :value="request('capacity')" />
<x-field label="Tanggal (WIB)" name="date" type="date" :value="request('date')" /><x-field label="Jam mulai" name="start" type="time" :value="request('start')" />
<x-field label="Jam selesai" name="end" type="time" :value="request('end')" /><button>Filter</button></form></section>
<div class="card-grid landing-facilities section-space">@forelse($rooms as $room)
<article class="card facility-preview">
<x-facility-image :room="$room" />
<p class="facility-type">{{ $room->type }}</p>
<h2>{{ $room->name }}</h2><p>{{ $room->code }} · {{ $room->building->name }} · Lantai {{ $room->floor }}</p>
<p>{{ $room->capacity }} peserta @if($room->equipment) · {{ $room->equipment }} @endif</p><p>{{ $room->description }}</p>
<div class="actions"><a class="button outline-button" href="{{ route('calendar', ['room_id' => $room->id]) }}">Lihat jadwal</a>
@unless(auth()->user()->isAdmin())<a class="button outline-button" href="{{ route('bookings.create', ['room_id' => $room->id]) }}">Ajukan peminjaman</a>@endunless</div></article>
@empty<p>Fasilitas yang cocok belum tersedia.</p>@endforelse</div>{{ $rooms->links() }}
</x-shell>
