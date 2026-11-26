<x-shell title="Keamanan Akun"><section class="card form-card stack"><h2>Autentikasi dua faktor</h2>
@if($user->hasEnabledTwoFactorAuthentication())
    <p class="alert">Autentikasi dua faktor aktif.</p>
    <a class="button secondary" href="{{ route('security.enrollment') }}">Lihat kode pemulihan</a>
    @unless($user->isAdmin())
    <form method="post" action="{{ route('two-factor.disable') }}" data-confirm="Nonaktifkan autentikasi dua faktor?">@csrf @method('DELETE')<button class="danger">Nonaktifkan</button></form>
    @endunless
@elseif($user->two_factor_secret)
    <a class="button" href="{{ route('security.enrollment') }}">Lanjutkan pengaturan</a>
@else
    <p>{{ $user->isAdmin() ? 'Aktifkan autentikasi dua faktor untuk membuka akses Admin.' : 'Gunakan aplikasi autentikator untuk melindungi akun Anda.' }}</p>
    <a class="button" href="{{ route('security.enrollment') }}">Mulai pengaturan</a>
@endif
</section></x-shell>
