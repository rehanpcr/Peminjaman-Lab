<x-auth-panel title="Reset kata sandi"><form method="post" action="{{ route('password.email') }}" class="stack">@csrf
<x-field label="Email akun" name="email" type="email" required /><button type="submit">Kirim tautan reset</button></form></x-auth-panel>
