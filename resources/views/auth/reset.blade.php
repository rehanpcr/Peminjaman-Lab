<x-shell title="Kata sandi baru" public><section class="card auth-card"><h1>Kata sandi baru</h1><form method="post" action="{{ route('password.update') }}" class="stack">@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}"><x-field label="Email" name="email" type="email" :value="$request->query('email')" required />
<x-field label="Kata sandi baru" name="password" type="password" autocomplete="new-password" required minlength="12" />
<x-field label="Konfirmasi kata sandi" name="password_confirmation" type="password" autocomplete="new-password" required /><button type="submit">Simpan kata sandi</button></form></section></x-shell>
