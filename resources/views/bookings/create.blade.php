<x-shell title="Ajukan Peminjaman"><section class="card form-card"><p>Waktu menggunakan WIB (Asia/Jakarta).</p>
<form method="post" action="{{ route('bookings.store') }}" class="stack">@csrf
<label class="field"><span>Gedung dan fasilitas</span><select name="room_id" required><option value="">Pilih fasilitas</option>
@foreach($rooms->groupBy('building.name') as $building => $facilities)<optgroup label="{{ $building }}">
@foreach($facilities as $room)<option value="{{ $room->id }}" @selected(old('room_id', request('room_id')) == $room->id)>{{ $room->name }} · {{ $room->capacity }} peserta</option>@endforeach
</optgroup>@endforeach</select></label>
<div class="form-grid"><x-field label="Waktu mulai" name="starts_at" type="datetime-local" required /><x-field label="Waktu selesai" name="ends_at" type="datetime-local" required /></div>
<x-field label="Jumlah peserta" name="participants" type="number" min="1" required />
<x-field label="Keperluan" name="purpose" type="textarea" maxlength="500" required /><button type="submit">Kirim pengajuan</button>
</form></section></x-shell>
