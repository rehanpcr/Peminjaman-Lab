<x-shell title="Verifikasi dua langkah" public><section class="card auth-card"><h1>Verifikasi dua langkah</h1>
<form method="post" action="{{ route('two-factor.login.store') }}" class="stack">@csrf
<x-field label="Kode aplikasi autentikator" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required /><button type="submit">Verifikasi kode</button></form>
<details><summary>Gunakan kode pemulihan</summary><form method="post" action="{{ route('two-factor.login.store') }}" class="stack">@csrf
<label class="field"><span>Kode pemulihan</span><input name="recovery_code" autocomplete="off" required></label><button type="submit">Verifikasi kode pemulihan</button></form></details>
</section></x-shell>
