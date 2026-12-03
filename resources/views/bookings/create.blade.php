<x-shell title="Ajukan Peminjaman" :show-errors="false">
    <p class="page-description">Lengkapi informasi kegiatan dan periksa ketersediaan jadwal.</p>
    <div class="booking-layout booking-entry {{ $errors->any() ? 'has-errors' : '' }}">
        <section class="card">
            <h2>Data pengajuan</h2>
            <form method="post" action="{{ route('bookings.store') }}" class="stack" data-confirm-title="Kirim pengajuan?" data-confirm="Periksa fasilitas dan jadwal sebelum mengirim.">
                @csrf
                <label class="field">
                    <span>Gedung dan fasilitas</span>
                    <select name="room_id" id="booking-room" required>
                        <option value="">Pilih fasilitas</option>
                        @foreach($rooms->groupBy('building.name') as $building => $facilities)
                            <optgroup label="{{ $building }}">
                                @foreach($facilities as $room)
                                    <option value="{{ $room->id }}" data-room-name="{{ $room->name }}" data-room-location="{{ $building }} · Lantai {{ $room->floor }}" data-room-capacity="{{ $room->capacity }}" @selected(old('room_id', request('room_id')) == $room->id)>{{ $room->name }} · {{ $room->capacity }} peserta</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </label>
                <div class="form-grid">
                    <x-field label="Waktu mulai (WIB)" name="starts_at" type="datetime-local" required />
                    <x-field label="Waktu selesai (WIB)" name="ends_at" type="datetime-local" required />
                </div>
                <x-field label="Jumlah peserta" name="participants" type="number" min="1" required />
                <x-field label="Keperluan" name="purpose" type="textarea" maxlength="500" required />
                <div class="actions"><a class="button outline-button" href="{{ route('catalog') }}">Kembali</a><button type="submit" class="navy-button">Kirim pengajuan</button></div>
            </form>
        </section>
        <aside class="booking-summary-pane">
            <div class="card booking-summary" aria-live="polite">
                <h2>Fasilitas pilihan</h2>
                <dl class="details">
                    <dt>Ruangan</dt><dd data-room-summary="name">Belum dipilih</dd>
                    <dt>Lokasi</dt><dd data-room-summary="location">—</dd>
                    <dt>Kapasitas</dt><dd data-room-summary="capacity">—</dd>
                </dl>
                <p>Ketersediaan slot diperiksa saat pengajuan dikirim.</p>
            </div>
            @if($errors->any())
                <div class="alert error section-space" role="alert">
                    <p>Periksa kembali isian Anda.</p>
                    <ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
                </div>
            @endif
        </aside>
    </div>
</x-shell>
