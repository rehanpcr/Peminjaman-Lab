<x-shell title="Pengaturan Dua Faktor"><section class="card form-card stack">
@if(!$user->two_factor_secret)
    <h2>Siapkan aplikasi autentikator</h2><form method="post" action="{{ route('two-factor.enable') }}">@csrf<button>Buat kode QR</button></form>
@elseif(!$user->hasEnabledTwoFactorAuthentication())
    <h2>Pindai kode QR</h2><p>Tambahkan akun di aplikasi autentikator, lalu masukkan kode enam digit.</p>
    <img class="qr" src="data:image/svg+xml;base64,{{ base64_encode($user->twoFactorQrCodeSvg()) }}" alt="Kode QR autentikator">
    <form method="post" action="{{ route('two-factor.confirm') }}" class="stack">@csrf
    <label class="field"><span>Kode verifikasi</span><input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required></label><button>Konfirmasi aktivasi</button></form>
@else
    <h2>Kode pemulihan</h2><p>Simpan kode di tempat aman. Setiap kode dapat digunakan satu kali.</p>
    <ul class="recovery-codes">@foreach($user->recoveryCodes() as $code)<li><code>{{ $code }}</code></li>@endforeach</ul>
    <form method="post" action="{{ route('two-factor.regenerate-recovery-codes') }}" data-confirm="Buat kode baru dan batalkan kode sebelumnya?">@csrf<button class="secondary">Buat ulang kode</button></form>
@endif
<a href="{{ route('security') }}">Kembali ke keamanan akun</a></section></x-shell>
