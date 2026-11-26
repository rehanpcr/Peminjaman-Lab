<x-shell title="Konfirmasi kata sandi" public><section class="card auth-card"><h1>Konfirmasi kata sandi</h1><form method="post" action="{{ route('password.confirm.store') }}" class="stack">@csrf
<x-field label="Kata sandi" name="password" type="password" autocomplete="current-password" required /><button type="submit">Konfirmasi</button>
</form></section></x-shell>
