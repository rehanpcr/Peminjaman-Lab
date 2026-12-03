<x-auth-panel title="Konfirmasi kata sandi"><form method="post" action="{{ route('password.confirm.store') }}" class="stack">@csrf
<x-field label="Kata sandi" name="password" type="password" autocomplete="current-password" required /><button type="submit">Konfirmasi</button>
</form></x-auth-panel>
