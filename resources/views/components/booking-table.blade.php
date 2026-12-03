@props(['bookings', 'admin' => false])
<div class="table-wrap" role="region" aria-label="Tabel peminjaman" tabindex="0"><table>
<thead><tr><th scope="col">Peminjaman</th><th scope="col">Fasilitas</th>@if($admin)<th scope="col">Peminjam</th>@endif<th scope="col">Mulai</th><th scope="col">Status</th></tr></thead>
<tbody>
@forelse($bookings as $booking)
<tr><td><a href="{{ route('bookings.show', $booking) }}">#{{ $booking->id }}</a></td><td>{{ $booking->room->name }}</td>@if($admin)<td>{{ $booking->user->name }}</td>@endif<td>{{ \App\Support\CampusTime::display($booking->starts_at, 'd/m/Y H:i') }}</td><td><x-status :status="$booking->status" /></td></tr>
@empty
<tr><td colspan="{{ $admin ? 5 : 4 }}">Belum ada peminjaman.</td></tr>
@endforelse
</tbody></table></div>
