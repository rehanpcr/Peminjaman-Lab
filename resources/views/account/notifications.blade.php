<x-shell title="Notifikasi"><section class="card"><ul class="items">
@forelse($notifications as $notification)<li><form method="post" action="{{ route('notifications.read', $notification->id) }}">@csrf
<button class="link-button">{{ $notification->data['title'] }}</button>
@if(!$notification->read_at)<span class="badge status-pending">Baru</span>@endif
<p>{{ $notification->data['message'] }}</p><small>{{ \App\Support\CampusTime::display($notification->created_at, 'd/m/Y H:i') }}</small></form></li>
@empty<li>Belum ada notifikasi.</li>@endforelse
</ul>{{ $notifications->links() }}</section></x-shell>
