@php
    $titles = ['buildings' => 'Pengelolaan Gedung', 'rooms' => 'Pengelolaan Fasilitas', 'blocks' => 'Blokir Jadwal', 'accounts' => 'Pengelolaan Pengguna'];
    $labels = ['buildings' => 'gedung', 'rooms' => 'fasilitas', 'blocks' => 'jadwal blokir', 'accounts' => 'pengguna'];
    $label = $labels[$resource];
    $pageTitle = $records ? $titles[$resource] : ($record ? 'Edit ' : 'Tambah ').ucfirst($label);
    $route = 'admin.'.$resource;
@endphp
<x-shell :title="$pageTitle">
@if(in_array($resource, ['rooms', 'blocks', 'buildings'], true))
<x-route-tabs :links="['admin.rooms.index' => 'Data Fasilitas', 'admin.blocks.index' => 'Blokir Jadwal', 'admin.buildings.index' => 'Gedung']" />
@endif
@if($records)
<div class="intro"><p>{{ $resource === 'blocks' ? 'Tutup slot fasilitas untuk pemeliharaan atau kegiatan internal.' : 'Kelola data '.$label.' yang digunakan aplikasi.' }}</p><a class="button navy-button" href="{{ route($route.'.create') }}"><i data-lucide="plus" aria-hidden="true"></i>Tambah {{ $label }}</a></div>
@if($resource === 'blocks')
<section class="card calendar-panel section-space">
    <h2>Kalender jadwal</h2>
    <label class="field"><span>Fasilitas</span><select id="calendar-room"><option value="">Semua fasilitas</option>
        @foreach($records->getCollection()->pluck('room')->unique('id') as $room)<option value="{{ $room->id }}">{{ $room->name }}</option>@endforeach
    </select></label>
    <p id="calendar-feedback" class="calendar-loading" role="status">Memuat kalender…</p>
    <div id="calendar" data-events="{{ route('calendar.events') }}"></div>
</section>
@endif
<section class="card section-space">
<h2>Daftar {{ $label }}</h2>
<div class="table-wrap"><table><thead><tr><th scope="col">Nama / Jadwal</th><th scope="col">Informasi</th><th scope="col">Status / Alasan</th><th scope="col">Tindakan</th></tr></thead>
<tbody>@forelse($records as $item)<tr>
@if($resource === 'blocks')<td>{{ $item->room->name }}</td><td>{{ \App\Support\CampusTime::display($item->starts_at, 'd/m/Y H:i') }} – {{ \App\Support\CampusTime::display($item->ends_at, 'd/m/Y H:i') }}</td><td>{{ $item->reason }}</td>
@else<td>{{ $item->name }}</td><td>{{ $item->code ?? $item->email }}
@if($resource === 'rooms') · {{ $item->building->name }} · {{ $item->capacity }} peserta @endif
@if($resource === 'buildings') · {{ $item->rooms_count }} fasilitas @endif</td><td><span class="badge {{ $item->active ? 'status-disetujui' : 'status-dibatalkan' }}">{{ $item->active ? 'Aktif' : 'Nonaktif' }}</span></td>@endif
<td><a href="{{ route($route.'.edit', $item) }}">Ubah</a></td></tr>
@empty<tr><td colspan="4">Belum ada data.</td></tr>@endforelse</tbody></table></div>{{ $records->links() }}
</section>
@else
<section class="card form-card"><h2>Detail {{ $label }}</h2>
<form method="post" action="{{ $record ? route($route.'.update', $record) : route($route.'.store') }}" class="stack"
      @if($resource === 'accounts' && $record) data-confirm-account-status data-confirm-title="Simpan perubahan akun?" data-confirm="Perubahan status akun memengaruhi akses pengguna." @endif>
@csrf @if($record) @method('PATCH') @endif
@if($resource === 'blocks')
    <label class="field"><span>Ruangan</span><select name="room_id" required><option value="">Pilih</option>@foreach($rooms as $room)<option value="{{ $room->id }}" @selected((int)old('room_id', $record?->room_id) === $room->id)>{{ $room->name }}</option>@endforeach</select></label>
    <div class="form-grid"><x-field label="Mulai (WIB)" name="starts_at" type="datetime-local" :value="$record?->starts_at ? \App\Support\CampusTime::display($record?->starts_at, 'Y-m-d\TH:i') : null" required />
    <x-field label="Selesai (WIB)" name="ends_at" type="datetime-local" :value="$record?->ends_at ? \App\Support\CampusTime::display($record?->ends_at, 'Y-m-d\TH:i') : null" required /></div>
    <x-field label="Alasan" name="reason" type="textarea" :value="$record?->reason" required maxlength="500" />
@else
    <x-field label="Nama" name="name" :value="$record?->name" required maxlength="120" />
    @if($resource === 'accounts')
        <x-field label="Email" name="email" type="email" :value="$record?->email" required maxlength="254" />
        @unless($record)
            <x-field label="Kata sandi awal" name="password" type="password" minlength="12" autocomplete="new-password" required />
            <x-field label="Konfirmasi kata sandi" name="password_confirmation" type="password" autocomplete="new-password" required />
        @endunless
    @else
        <x-field label="Kode" name="code" :value="$record?->code" required maxlength="30" />
        <x-field label="Deskripsi" name="description" type="textarea" :value="$record?->description" maxlength="2000" />
    @endif
    @if($resource === 'rooms')
        <label class="field"><span>Gedung</span><select name="building_id" required><option value="">Pilih</option>@foreach($buildings as $building)<option value="{{ $building->id }}" @selected((int)old('building_id', $record?->building_id) === $building->id)>{{ $building->name }}</option>@endforeach</select></label>
        <label class="field"><span>Jenis</span><select name="type" required><option value="ruang" @selected(old('type',$record?->type)==='ruang')>Ruang</option><option value="laboratorium" @selected(old('type',$record?->type)==='laboratorium')>Laboratorium</option></select></label>
        <div class="form-grid"><x-field label="Lantai" name="floor" :value="$record?->floor" required maxlength="20" />
        <x-field label="Kapasitas" name="capacity" type="number" :value="$record?->capacity" required min="1" /></div>
        <x-field label="Perlengkapan" name="equipment" type="textarea" :value="$record?->equipment" maxlength="1000" />
    @endif
    <label class="field"><span>Status</span><select name="active"><option value="1" @selected((bool)old('active', $record?->active ?? true))>Aktif</option><option value="0" @selected(!(bool)old('active', $record?->active ?? true))>Nonaktif</option></select></label>
@endif
<div class="actions"><a class="button outline-button" href="{{ route($route.'.index') }}">Kembali</a><button class="navy-button">Simpan</button></div>
</form>
@if($record && $resource === 'blocks')
<form class="section-space" method="post" action="{{ route('admin.blocks.destroy', $record) }}" data-confirm="Hapus jadwal blokir ini?">@csrf @method('DELETE')<button class="danger">Hapus jadwal blokir</button></form>
@elseif($record && $resource === 'accounts' && $record->active)
<form class="section-space" method="post" action="{{ route('admin.accounts.reset', $record) }}" data-confirm="Kirim tautan reset ke pengguna?">@csrf<button class="secondary">Kirim tautan reset</button></form>
@elseif($record && $resource === 'buildings')
<h3>Ruangan di gedung ini</h3><ul class="items">@forelse($record->rooms as $room)<li><a href="{{ route('admin.rooms.edit', $room) }}">{{ $room->name }}</a></li>@empty<li>Belum ada ruangan.</li>@endforelse</ul>
@endif
</section>
@endif
</x-shell>
