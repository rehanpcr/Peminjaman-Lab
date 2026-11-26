@php
    $titles = ['buildings' => 'Gedung', 'rooms' => 'Ruangan & Laboratorium', 'blocks' => 'Jadwal Blokir', 'accounts' => 'Pengguna'];
    $route = 'admin.'.$resource;
@endphp
<x-shell :title="$titles[$resource]">
@if($records)
<section class="card">
<div class="intro"><h2>Daftar {{ $titles[$resource] }}</h2><a class="button" href="{{ route($route.'.create') }}"><i data-lucide="plus"></i>Tambah</a></div>
<div class="table-wrap"><table><thead><tr><th scope="col">Nama / Jadwal</th><th scope="col">Informasi</th><th scope="col">Status / Alasan</th><th scope="col">Tindakan</th></tr></thead>
<tbody>@forelse($records as $item)<tr>
@if($resource === 'blocks')<td>{{ $item->room->name }}</td><td>{{ \App\Support\CampusTime::display($item->starts_at, 'd/m/Y H:i') }} – {{ \App\Support\CampusTime::display($item->ends_at, 'd/m/Y H:i') }}</td><td>{{ $item->reason }}</td>
@else<td>{{ $item->name }}</td><td>{{ $item->code ?? $item->email }}
@if($resource === 'rooms') · {{ $item->building->name }} · {{ $item->capacity }} peserta @endif
@if($resource === 'buildings') · {{ $item->rooms_count }} fasilitas @endif</td><td>{{ $item->active ? 'Aktif' : 'Nonaktif' }}</td>@endif
<td><a href="{{ route($route.'.edit', $item) }}">Ubah</a></td></tr>
@empty<tr><td colspan="4">Belum ada data.</td></tr>@endforelse</tbody></table></div>{{ $records->links() }}
</section>
@else
<section class="card form-card"><h2>{{ $record ? 'Ubah data' : 'Tambah data' }}</h2>
<form method="post" action="{{ $record ? route($route.'.update', $record) : route($route.'.store') }}" class="stack">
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
<div class="actions"><button>Simpan</button><a href="{{ route($route.'.index') }}">Kembali</a></div>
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
