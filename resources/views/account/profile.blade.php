<x-shell title="Profil"><p class="page-description">Kelola informasi akun dan kata sandi Anda.</p><div class="booking-layout">
<section class="card"><h2>Informasi profil</h2>
<form method="post" action="{{ route('profile.update') }}" class="stack">@csrf @method('PATCH')
<x-field label="Nama pengguna" name="name" :value="auth()->user()->name" required maxlength="120" />
<dl class="details"><dt>Identitas akun</dt><dd>{{ auth()->user()->email }}</dd><dt>Peran akun</dt><dd>{{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}</dd></dl>
<button>Simpan profil</button></form></section>
<section class="card"><h2>Ubah kata sandi</h2><form method="post" action="{{ route('profile.update') }}" class="stack">@csrf @method('PATCH')
<input type="hidden" name="name" value="{{ auth()->user()->name }}">
<x-field label="Kata sandi saat ini" name="current_password" type="password" required autocomplete="current-password" />
<x-field label="Kata sandi baru" name="password" type="password" required minlength="12" autocomplete="new-password" />
<x-field label="Konfirmasi kata sandi" name="password_confirmation" type="password" required autocomplete="new-password" /><button>Ubah kata sandi</button>
</form></section></div></x-shell>
