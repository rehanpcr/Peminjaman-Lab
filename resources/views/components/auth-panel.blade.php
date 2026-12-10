@props(['title', 'description' => null])
<x-shell :title="$title" :show-errors="false" public>
    <div class="auth-layout">
        <aside class="auth-intro" aria-label="Tentang peminjaman fasilitas kampus">
            <p class="design-eyebrow"><i data-lucide="door-open" aria-hidden="true"></i> Politeknik Caltex Riau</p>
            <h2>Kelola peminjaman dalam satu tempat.</h2>
            <p>Periksa jadwal, ajukan peminjaman, dan ikuti statusnya melalui akun Anda.</p>
        </aside>
        <section class="card auth-card">
            <h1>{{ $title }}</h1>
            @if($description)<p class="auth-description">{{ $description }}</p>@endif
            @if($errors->any())
                <div class="auth-error" role="alert">
                    @foreach($errors->all() as $message)<p>{{ $message }}</p>@endforeach
                </div>
            @endif
            {{ $slot }}
        </section>
    </div>
</x-shell>
