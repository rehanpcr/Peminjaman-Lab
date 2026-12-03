<x-shell title="Dashboard">
<div class="intro"><div><p>{{ $admin ? 'Pantau pengajuan, jadwal, dan penggunaan fasilitas kampus.' : 'Lihat jadwal dan status pengajuan peminjaman Anda.' }}</p></div>
@if(!$admin)<a class="button navy-button" href="{{ route('bookings.create') }}"><i data-lucide="plus"></i>Ajukan Peminjaman</a>@else<a class="button navy-button" href="{{ route('bookings.index') }}">Tinjau Pengajuan <i data-lucide="arrow-right"></i></a>@endif</div>
@php
$metrics = $admin ? [
    ['Fasilitas aktif', $activeRooms, 'door-open'], ['Total peminjaman', array_sum($counts), 'clipboard-list'],
    ['Menunggu persetujuan', $counts['pending'], 'clock'], ['Disetujui', $counts['disetujui'], 'circle-check'],
    ['Permintaan pembatalan', $counts['pending_batal'], 'calendar-x'],
] : [
    ['Total peminjaman', array_sum($counts), 'clipboard-list'], ['Menunggu persetujuan', $counts['pending'], 'clock'],
    ['Disetujui', $counts['disetujui'], 'circle-check'], ['Ditolak / dibatalkan', $counts['ditolak']+$counts['dibatalkan'], 'calendar-x'],
];
@endphp
<div class="metrics {{ $admin ? 'metrics-admin' : '' }}">@foreach($metrics as [$label, $count, $icon])<article class="card metric"><span class="tile-icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></span><p>{{ $label }}</p><strong>{{ $count }}</strong></article>@endforeach</div>
@if($admin)
<div class="dashboard-charts section-space">
<section class="card"><div class="intro"><h2>Statistik peminjaman</h2><a href="{{ route('reports') }}">Lihat Laporan</a></div><div class="chart"><canvas aria-label="Jumlah pengajuan per bulan" role="img" data-chart="bar" data-series="{{ json_encode($trend) }}"></canvas></div><details><summary>Data per bulan</summary><ul>@foreach($trend as $month => $count)<li>{{ $month }} · {{ $count }}</li>@endforeach</ul></details></section>
<section class="card"><h2>Distribusi Status</h2><div class="chart"><canvas aria-label="Distribusi status peminjaman" role="img" data-chart="doughnut" data-series="{{ json_encode(collect(\App\Enums\BookingStatus::cases())->mapWithKeys(fn ($state) => [$state->label() => $counts[$state->value]])) }}"></canvas></div><details><summary>Data per status</summary><ul>@foreach(\App\Enums\BookingStatus::cases() as $state)<li>{{ $state->label() }} · {{ $counts[$state->value] }}</li>@endforeach</ul></details></section></div>
@endif
<section class="card section-space"><div class="intro"><h2>Daftar peminjaman</h2><a href="{{ route('bookings.index') }}">Lihat semua</a></div><x-booking-table :bookings="$latest" /></section>
<div class="detail-grid section-space">
<section class="card"><h2>{{ $admin ? 'Jadwal Hari Ini' : 'Peminjaman Mendatang' }}</h2>
<ul class="items">@forelse($admin ? $today : $upcoming as $booking)<li><a href="{{ route('bookings.show', $booking) }}">{{ $booking->room->name }}</a><p>{{ \App\Support\CampusTime::display($booking->starts_at, 'd/m/Y H:i') }} WIB</p><x-status :status="$booking->status" /></li>@empty<li>Belum ada jadwal.</li>@endforelse</ul></section>
<section class="card"><h2>Notifikasi Terbaru</h2><ul class="items">@forelse($notifications as $notification)<li><a href="{{ route('bookings.show', $notification->data['booking_id']) }}">{{ $notification->data['title'] }}</a><p>{{ $notification->data['message'] }}</p></li>@empty<li>Belum ada notifikasi.</li>@endforelse</ul></section>
</div>
@if($admin)
<div class="detail-grid section-space">
<section class="card"><h2>Fasilitas Sering Digunakan</h2><ul class="items">@forelse($popular as $room)<li>{{ $room->name }} · {{ $room->times_used }} peminjaman</li>@empty<li>Belum ada fasilitas.</li>@endforelse</ul></section>
<section class="card"><h2>Aktivitas Terbaru</h2><ul class="items">@forelse($activities as $entry)<li>{{ $entry->event }}<p>{{ \App\Support\CampusTime::display($entry->created_at, 'd/m/Y H:i') }}</p></li>@empty<li>Belum ada aktivitas.</li>@endforelse</ul></section>
</div>@endif
</x-shell>
