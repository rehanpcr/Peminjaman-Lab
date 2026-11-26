<x-shell title="Masuk" public><section class="card auth-card"><span class="tile-icon"><i data-lucide="lock-keyhole"></i></span><h1>Masuk ke portal</h1><p>Gunakan akun yang diberikan pengelola fasilitas.</p><form method="post" action="{{ route('login.store') }}" class="stack">@csrf
<x-field label="Email" name="email" type="email" autocomplete="username" required />
<x-field label="Kata sandi" name="password" type="password" autocomplete="current-password" required />
<button type="submit">Masuk</button><a href="{{ route('password.request') }}">Lupa kata sandi?</a>
</form></section></x-shell>
