<x-shell title="Laporan Peminjaman">
<p class="page-description">Tinjau ringkasan peminjaman berdasarkan periode.</p>
<x-route-tabs :links="['reports' => 'Laporan Peminjaman', 'audit' => 'Audit Log']" />
<form class="filters page-filters" method="get">
<x-field label="Dari tanggal" name="from" type="date" :value="request('from')" /><x-field label="Sampai tanggal" name="to" type="date" :value="request('to')" />
@foreach(['building_id' => [$buildings, 'Gedung'], 'room_id' => [$rooms, 'Ruangan']] as $field => [$options, $label])
<label class="field"><span>{{ $label }}</span><select name="{{ $field }}"><option value="">Semua</option>@foreach($options as $option)<option value="{{ $option->id }}" @selected(request($field) === (string) $option->id)>{{ $option->name }}</option>@endforeach</select></label>
@endforeach
<label class="field"><span>Jenis fasilitas</span><select name="type"><option value="">Semua</option><option value="ruang" @selected(request('type')==='ruang')>Ruang</option><option value="laboratorium" @selected(request('type')==='laboratorium')>Laboratorium</option></select></label>
<label class="field"><span>Status</span><select name="status"><option value="">Semua</option>@foreach(\App\Enums\BookingStatus::cases() as $state)<option value="{{ $state->value }}" @selected(request('status') === $state->value)>{{ $state->label() }}</option>@endforeach</select></label><button>Filter</button></form>
<div class="metrics report-metrics">
    @foreach(['Total peminjaman' => array_sum($counts), 'Disetujui' => $counts['disetujui'], 'Dibatalkan' => $counts['dibatalkan']] as $label => $value)
        <article class="card metric"><p>{{ $label }}</p><strong>{{ $value }}</strong><p>Periode terpilih</p></article>
    @endforeach
</div>
<section class="card section-space"><h2>Data peminjaman</h2>
<div class="actions page-description">@foreach(\App\Enums\BookingStatus::cases() as $state)<p><x-status :status="$state" /> <strong>{{ $counts[$state->value] }}</strong></p>@endforeach</div>
<x-booking-table :bookings="$bookings" admin />{{ $bookings->links() }}</section>
<section class="card section-space"><h2>Penggunaan Fasilitas</h2><p>Jumlah peminjaman yang mengunci jadwal pada periode terpilih.</p>
<ul class="items">@forelse($usage as $item)<li>{{ $item->room->name }} · {{ $item->total }} peminjaman</li>@empty<li>Belum ada penggunaan yang cocok.</li>@endforelse</ul></section></x-shell>
