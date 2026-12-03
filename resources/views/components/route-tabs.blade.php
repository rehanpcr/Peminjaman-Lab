@props(['links', 'label' => 'Halaman terkait'])
<nav class="route-tabs actions" aria-label="{{ $label }}">
    @foreach($links as $routeName => $name)
        <a href="{{ route($routeName) }}" class="button {{ request()->routeIs($routeName) ? 'navy-button' : 'outline-button' }}" @if(request()->routeIs($routeName)) aria-current="page" @endif>{{ $name }}</a>
    @endforeach
</nav>
