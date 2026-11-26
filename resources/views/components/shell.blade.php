@props(['title' => 'CampusBooking', 'public' => false])
@php
    $account = auth()->user();
    $admin = $account?->isAdmin();
    $enrolling = $admin && ! $account->hasEnabledTwoFactorAuthentication();
    $links = $admin ? [
        'Dashboard' => ['dashboard', 'layout-dashboard'], 'Peminjaman' => ['bookings.index', 'clipboard-list'],
        'Pembatalan' => ['cancellations', 'calendar-x'], 'Kalender' => ['calendar', 'calendar-days'],
        'Gedung' => ['admin.buildings.index', 'building-2'], 'Ruangan & Lab' => ['admin.rooms.index', 'door-open'],
        'Jadwal Blokir' => ['admin.blocks.index', 'lock-keyhole'], 'Pengguna' => ['admin.accounts.index', 'users'],
        'Laporan' => ['reports', 'chart-no-axes-column'], 'Audit Log' => ['audit', 'shield-check'],
    ] : [
        'Dashboard' => ['dashboard', 'layout-dashboard'], 'Daftar Fasilitas' => ['catalog', 'door-open'],
        'Kalender Jadwal' => ['calendar', 'calendar-days'], 'Ajukan Peminjaman' => ['bookings.create', 'square-plus'],
        'Riwayat Peminjaman' => ['bookings.index', 'history'],
    ];
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · CampusBooking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $account && !$public ? 'workspace' : 'public-page' }}" x-data="{ sidebarOpen: false }" x-bind:class="{ 'sidebar-open': sidebarOpen }" x-on:keydown.escape="sidebarOpen = false">
<a href="#content" class="skip-link">Lewati ke konten</a>
@if ($account && !$public)
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-icon"><i data-lucide="graduation-cap"></i></span> CampusBooking</a>
        <nav aria-label="Navigasi utama">
            @unless($enrolling)
                <p class="nav-label">{{ $admin ? 'ADMINISTRASI' : 'PEMINJAMAN' }}</p>
                @foreach ($links as $label => [$route, $icon])
                    <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif><i data-lucide="{{ $icon }}"></i>{{ $label }}</a>
                @endforeach
            @endunless
            <p class="nav-label">AKUN</p>
            @unless($enrolling)
                <a href="{{ route('notifications') }}"><i data-lucide="bell"></i>Notifikasi</a>
                <a href="{{ route('profile') }}"><i data-lucide="circle-user-round"></i>Profil Saya</a>
            @endunless
            <a href="{{ route('security') }}"><i data-lucide="lock-keyhole"></i>Keamanan Akun</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit"><i data-lucide="log-out"></i>Keluar</button></form>
        </nav>
    </aside>
    <div class="workspace-main">
        <header class="topbar">
            <button type="button" class="secondary mobile-toggle" x-on:click="sidebarOpen = !sidebarOpen" aria-controls="sidebar" x-bind:aria-expanded="sidebarOpen.toString()"><i data-lucide="menu"></i>Menu</button>
            <span class="top-context">{{ $admin ? 'Portal Admin' : 'Portal Pengguna' }}</span>
            <span class="account-chip"><span class="avatar">{{ mb_substr($account->name, 0, 1) }}</span>{{ $account->name }}</span>
        </header>
@else
    <header class="public-nav">
        <a class="brand" href="{{ route('home') }}"><span class="brand-icon"><i data-lucide="graduation-cap"></i></span> CampusBooking</a>
        <a class="button secondary" href="{{ $account ? route('dashboard') : route('login') }}">{{ $account ? 'Dashboard' : 'Masuk' }}</a>
    </header>
@endif
<main id="content" class="{{ $account && !$public ? 'content' : 'public-content' }}">
    @if ($account && !$public)<h1>{{ $title }}</h1>@endif
    @if (session('message') || session('status'))<p class="alert" role="status">{{ session('message') ?? session('status') }}</p>@endif
    @if ($errors->any())
        <div class="alert error" role="alert"><p>Periksa kembali isian Anda.</p><ul>
        @foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach
        </ul></div>
    @endif
    {{ $slot }}
</main>
@if ($account && !$public)</div>@else<footer class="public-footer">CampusBooking · Prototipe akademik</footer>@endif
</body>
</html>
