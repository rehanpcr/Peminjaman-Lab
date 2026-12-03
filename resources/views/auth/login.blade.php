<x-auth-panel title="Masuk ke akun" description="Gunakan identitas akun yang diberikan.">
    <form method="post" action="{{ route('login.store') }}" class="stack">
        @csrf
        <x-field label="Identitas akun" name="email" type="email" autocomplete="username" required />
        <div class="password-control">
            <x-field label="Kata sandi" name="password" type="password" id="login-password" autocomplete="current-password" required />
            <button type="button" class="workspace-icon" data-password-toggle aria-controls="login-password" aria-label="Tampilkan kata sandi" aria-pressed="false"><i data-lucide="eye" aria-hidden="true"></i></button>
        </div>
        <button type="submit">Masuk</button>
        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
    </form>
</x-auth-panel>
