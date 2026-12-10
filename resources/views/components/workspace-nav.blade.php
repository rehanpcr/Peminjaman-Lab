@props(['links', 'mobile' => false])
@php
    $icons = [
        'dashboard' => 'layout-dashboard',
        'catalog' => 'door-open',
        'bookings.index' => 'clipboard-list',
        'bookings.create' => 'plus',
        'cancellations' => 'calendar-x',
        'admin.rooms.index' => 'door-open',
        'admin.blocks.index' => 'calendar-x',
        'admin.accounts.index' => 'users',
        'admin.buildings.index' => 'building-2',
        'reports' => 'chart-column',
        'audit' => 'history',
        'profile' => 'user',
        'calendar' => 'calendar-days',
        'notifications' => 'bell',
        'security' => 'shield',
    ];
    $groups = [
        'Ringkasan' => ['dashboard', 'notifications'],
        'Peminjaman' => ['bookings.create', 'bookings.index', 'cancellations'],
        'Fasilitas dan Jadwal' => ['catalog', 'calendar', 'admin.buildings.index', 'admin.rooms.index', 'admin.blocks.index'],
        'Administrasi' => ['admin.accounts.index', 'reports', 'audit'],
        'Akun' => ['profile', 'security'],
    ];
@endphp
<nav class="workspace-nav" aria-label="{{ $mobile ? 'Navigasi ponsel' : 'Navigasi utama' }}">
    @foreach ($groups as $category => $routes)
        @php($available = array_intersect($routes, array_keys($links)))
        @continue(!$available)
        <div class="workspace-nav-group">
            <h3>{{ $category }}</h3>
            @foreach ($available as $routeName)
                @php($active = request()->routeIs($routeName, str_ends_with($routeName, '.index') && str_starts_with($routeName, 'admin.') ? str_replace('.index', '.*', $routeName) : $routeName))
                <a href="{{ route($routeName) }}" @if($active) aria-current="page" @endif>
                    <i data-lucide="{{ $icons[$routeName] }}" aria-hidden="true"></i>
                    <span>{{ $links[$routeName] }}</span>
                </a>
            @endforeach
        </div>
    @endforeach
    <form class="workspace-nav-logout" method="post" action="{{ route('logout') }}">
        @csrf
        <button type="submit"><i data-lucide="log-out" aria-hidden="true"></i><span>Keluar</span></button>
    </form>
</nav>
