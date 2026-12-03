@props(['links', 'mobile' => false])
<nav class="workspace-nav" aria-label="{{ $mobile ? 'Navigasi ponsel' : 'Navigasi utama' }}">
    @foreach ($links as $routeName => $label)
        @php($active = request()->routeIs($routeName, str_ends_with($routeName, '.index') && str_starts_with($routeName, 'admin.') ? str_replace('.index', '.*', $routeName) : $routeName))
        <a href="{{ route($routeName) }}" @if($active) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</nav>
