<?php

namespace App\Providers;

use App\Actions\ResetPassword;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationFailed;
use Laravel\Fortify\Events\ValidTwoFactorAuthenticationCodeProvided;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::loginView(fn () => view('auth.login'));
        Fortify::twoFactorChallengeView(fn () => view('auth.challenge'));
        Fortify::confirmPasswordView(fn () => view('auth.confirm'));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.forgot'));
        Fortify::resetPasswordView(fn (Request $request) => view('auth.reset', ['request' => $request]));
        Fortify::resetUserPasswordsUsing(ResetPassword::class);
        ResetPasswordNotification::createUrlUsing(fn (User $user, string $token) => rtrim(config('app.url'), '/').route('password.reset', [
            'token' => $token, 'email' => $user->email,
        ], absolute: false));
        Fortify::authenticateUsing(function (Request $request) {
            $provider = Auth::guard('web')->getProvider();
            $credentials = $request->only('email', 'password');
            $user = $provider->retrieveByCredentials($credentials);
            if (! ($user instanceof User) || ! $provider->validateCredentials($user, $credentials) || ! $user->active) {
                return null;
            }
            $provider->rehashPasswordIfRequired($user, $credentials);

            return $user;
        });

        Event::listen(TwoFactorAuthenticationChallenged::class, fn () => request()->session()->put('login.started', time()));
        Event::listen(ValidTwoFactorAuthenticationCodeProvided::class, fn ($event) => request()->session()->put('auth.2fa_binding', $event->user->twoFactorSessionBinding()));
        Event::listen([TwoFactorAuthenticationConfirmed::class, TwoFactorAuthenticationDisabled::class], function ($event) {
            $session = request()->session();
            if ($event instanceof TwoFactorAuthenticationConfirmed) {
                $session->put('auth.2fa_binding', $event->user->twoFactorSessionBinding());
            } else {
                $session->forget('auth.2fa_binding');
            }
            $session->regenerate(true);
            DB::table('sessions')->where('user_id', $event->user->id)->where('id', '!=', $session->getId())->delete();
        });
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by(Str::lower($request->string('email')->limit(254)->toString()).'|'.$request->ip()),
            Limit::perMinute(20)->by($request->ip()),
        ]);
        RateLimiter::for('two-factor', fn (Request $request) => [
            Limit::perMinute(5)->by('account:'.$request->session()->get('login.id')),
            Limit::perMinute(15)->by('ip:'.$request->ip()),
        ]);

        foreach ([
            Login::class => 'auth.login', Logout::class => 'auth.logout', Failed::class => 'auth.failed',
            TwoFactorAuthenticationEnabled::class => '2fa.enabled',
            TwoFactorAuthenticationConfirmed::class => '2fa.confirmed',
            TwoFactorAuthenticationDisabled::class => '2fa.disabled',
            RecoveryCodesGenerated::class => '2fa.recovery_regenerated',
            TwoFactorAuthenticationFailed::class => '2fa.failed',
        ] as $event => $name) {
            Event::listen($event, fn ($event) => app(AuditLogService::class)->record($name, $event->user ?? null));
        }
    }
}
