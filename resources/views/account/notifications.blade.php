<x-shell title="Notifikasi">
<p class="page-description">Pantau pembaruan status peminjaman dan pembatalan.</p>
@unless(auth()->user()->isAdmin())
<x-route-tabs :links="['bookings.index' => 'Riwayat Peminjaman', 'notifications' => 'Notifikasi']" />
@endunless
<section class="card"><h2>Pembaruan terbaru</h2><ul class="items notification-list">
@forelse($notifications as $notification)<li><form method="post" action="{{ route('notifications.read', $notification->id) }}">@csrf
<button class="link-button">{{ $notification->data['title'] }}</button>
@if(!$notification->read_at)<span class="badge status-pending">Baru</span>@endif
<p>{{ $notification->data['message'] }}</p><small>{{ \App\Support\CampusTime::display($notification->created_at, 'd/m/Y H:i') }}</small></form></li>
@empty<li>Belum ada notifikasi.</li>@endforelse
</ul>{{ $notifications->links() }}</section></x-shell>
