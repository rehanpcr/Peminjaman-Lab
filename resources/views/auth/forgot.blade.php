<x-shell title="Reset kata sandi" public><section class="card auth-card"><h1>Reset kata sandi</h1><form method="post" action="{{ route('password.email') }}" class="stack">@csrf
<x-field label="Email akun" name="email" type="email" required /><button type="submit">Kirim tautan reset</button></form></section></x-shell>
