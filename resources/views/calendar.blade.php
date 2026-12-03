<x-shell title="Kalender Ketersediaan">
<div class="intro"><p>Periksa jadwal fasilitas sebelum mengajukan peminjaman.</p><a class="button outline-button" href="{{ route('catalog') }}">Fasilitas dan Jadwal</a></div>
<section class="card calendar-panel">
<div class="actions calendar-tools"><label class="field"><span>Fasilitas</span><select id="calendar-room"><option value="">Semua fasilitas</option>@foreach($rooms as $room)<option value="{{ $room->id }}" @selected(request('room_id') === (string) $room->id)>{{ $room->name }}</option>@endforeach</select></label>
<p>Waktu WIB · Terpakai · Blokir · Pembatalan diproses</p></div>
<p id="calendar-feedback" class="calendar-loading" role="status">Memuat kalender…</p>
<div id="calendar" data-events="{{ route('calendar.events') }}"></div>
</section></x-shell>
