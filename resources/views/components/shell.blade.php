@props(['title' => 'CampusBooking', 'public' => false, 'showErrors' => true])
@php
    $account = auth()->user();
    $admin = $account?->isAdmin();
    $enrolling = $admin && ! $account->hasEnabledTwoFactorAuthentication();
    $links = $admin ? [
        'dashboard' => 'Dashboard', 'bookings.index' => 'Pengajuan Peminjaman',
        'cancellations' => 'Permintaan Pembatalan', 'admin.rooms.index' => 'Pengelolaan Fasilitas',
        'admin.blocks.index' => 'Blokir Jadwal', 'admin.accounts.index' => 'Pengelolaan Pengguna',
        'reports' => 'Laporan', 'audit' => 'Audit Log', 'profile' => 'Profil',
        'admin.buildings.index' => 'Gedung', 'calendar' => 'Kalender Jadwal', 'notifications' => 'Notifikasi',
    ] : [
        'dashboard' => 'Dashboard', 'catalog' => 'Fasilitas dan Jadwal',
        'bookings.index' => 'Riwayat Peminjaman', 'notifications' => 'Notifikasi', 'profile' => 'Profil',
        'calendar' => 'Kalender Jadwal', 'bookings.create' => 'Ajukan Peminjaman',
    ];
    $links = ($enrolling ? [] : $links) + ['security' => 'Keamanan Akun'];
    $roleLabel = $admin ? 'Admin' : 'User';
    $pageTitle = request()->routeIs('dashboard') ? ($admin ? 'Dasbor Admin' : 'Dasbor Pengguna') : $title;
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }} · Politeknik Caltex Riau</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $account && !$public ? 'workspace' : 'public-page' }}">
<a href="#content" class="skip-link">Lewati ke konten</a>
@if ($account && !$public)
    <aside class="sidebar">
        <x-brand :href="route('dashboard')" />
        <p class="nav-label">Ruang kerja / {{ $roleLabel }}</p>
        <x-workspace-nav :links="$links" />
    </aside>
    <div class="workspace-main">
        <header class="topbar">
            <nav class="top-context" aria-label="Breadcrumb">
                <span>{{ $roleLabel }}</span><span aria-hidden="true">/</span><span aria-current="page">{{ $pageTitle }}</span>
            </nav>
            <x-workspace-tools :account="$account" :enrolling="$enrolling" />
            <div class="mobile-topbar">
                <x-brand :href="route('dashboard')" />
                <button type="button" class="workspace-icon" data-drawer-open aria-label="Buka navigasi" aria-controls="mobile-navigation" aria-expanded="false"><i data-lucide="menu" aria-hidden="true"></i></button>
            </div>
        </header>
        <dialog id="mobile-navigation" class="mobile-drawer" aria-labelledby="mobile-navigation-title">
            <div class="drawer-header">
                <x-brand :href="route('dashboard')" />
                <button type="button" class="workspace-icon" data-drawer-close aria-label="Tutup navigasi" autofocus><i data-lucide="menu" aria-hidden="true"></i></button>
            </div>
            <div class="drawer-content">
                <h2 id="mobile-navigation-title">Navigasi {{ $roleLabel }}</h2>
                <p>Pilih halaman.</p>
                <x-workspace-nav :links="$links" mobile />
            </div>
        </dialog>
@else
    <header class="public-nav">
        <x-brand :href="route('home')" />
        <nav aria-label="Navigasi publik">
            <a class="public-nav-link" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a class="public-nav-link" href="{{ route('home') }}#fasilitas">Fasilitas</a>
            <a class="button public-entry" href="{{ $account ? route('dashboard') : route('login') }}">{{ $account ? 'Dashboard' : 'Masuk' }}</a>
        </nav>
    </header>
@endif
<main id="content" tabindex="-1" class="{{ $account && !$public ? 'content' : 'public-content' }}">
    @if ($account && !$public)<h1>{{ $pageTitle }}</h1>@endif
    @if (session('message') || session('status'))<p class="alert" role="status">{{ session('message') ?? session('status') }}</p>@endif
    @if ($showErrors && $errors->any())
        <div class="alert error" role="alert"><p>Periksa kembali isian Anda.</p><ul>
        @foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach
        </ul></div>
    @endif
    {{ $slot }}
</main>
@if ($account && !$public)</div>@else<footer class="public-footer">Politeknik Caltex Riau · Prototipe akademik</footer>@endif
@if($account && !$public)<x-confirm-dialog />@endif
</body>
</html>
