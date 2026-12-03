@props(['account', 'enrolling'])
<div class="workspace-tools">
    @unless($enrolling)
        @php($unread = $account->unreadNotifications()->count())
        <details class="workspace-popover">
            <summary class="workspace-icon" aria-label="Notifikasi, {{ $unread }} belum dibaca">
                <i data-lucide="bell" aria-hidden="true"></i>
                @if($unread)<span class="notification-count" aria-hidden="true">{{ $unread > 99 ? '99+' : $unread }}</span>@endif
            </summary>
            <div class="workspace-popover-panel">
                <p>{{ $unread }} notifikasi belum dibaca</p>
                <a href="{{ route('notifications') }}">Buka notifikasi</a>
            </div>
        </details>
    @endunless
    <details class="workspace-popover">
        <summary class="account-chip" aria-label="Menu akun {{ $account->name }}">
            <span class="avatar" aria-hidden="true">{{ collect(preg_split('/\s+/', trim($account->name), -1, PREG_SPLIT_NO_EMPTY))->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}</span>
            <span class="account-name">{{ $account->name }}</span>
        </summary>
        <div class="workspace-popover-panel">
            @unless($enrolling)<a href="{{ route('profile') }}">Profil</a>@endunless
            <a href="{{ route('security') }}">Keamanan Akun</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
        </div>
    </details>
</div>
