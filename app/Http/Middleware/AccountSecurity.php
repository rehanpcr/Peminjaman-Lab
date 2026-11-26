<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AccountSecurity
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($request->routeIs('login.store')) {
            $request->merge(['remember' => false]);
            $request->validate(['email' => 'required|string|max:254', 'password' => 'required|string|max:128']);
        }

        if ($request->routeIs('two-factor.secret-key', 'two-factor.qr-code', 'two-factor.recovery-codes')) {
            abort(404);
        }
        $expectedBinding = $user?->hasEnabledTwoFactorAuthentication() ? $user->twoFactorSessionBinding() : null;
        if ($user && (! $user->active || $request->session()->get('auth.2fa_binding') !== $expectedBinding)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        if ($user?->isAdmin() && $request->routeIs('two-factor.disable')) {
            abort(403);
        }

        if ($request->routeIs('password.email', 'password.update', 'password.confirm.store', 'two-factor.confirm')) {
            $identity = $user?->id ?? $request->ip();
            $key = 'account:'.$request->route()->getName().':'.$identity;
            $maximum = $request->routeIs('password.email', 'password.update') ? 3 : 5;
            abort_if(RateLimiter::tooManyAttempts($key, $maximum), 429);
            RateLimiter::hit($key, 60);
        }

        if ($request->routeIs('password.email')) {
            if ($user) {
                return to_route('dashboard');
            }
            $email = Str::lower($request->validate(['email' => 'required|email|max:254'])['email']);
            Password::sendResetLink(['email' => $email, 'active' => true]);

            return back()->with('message', 'Jika akun aktif, tautan reset akan dikirim.');
        }

        if ($request->routeIs('password.update')) {
            $email = Str::lower($request->validate(['email' => 'required|email|max:254'])['email']);
            $request->merge(['email' => $email]);

            return Cache::lock('password-reset:'.hash('sha256', $email), 15)->block(5, fn () => $next($request));
        }

        if ($user && $request->routeIs('two-factor.enable', 'two-factor.confirm', 'two-factor.disable', 'two-factor.regenerate-recovery-codes')) {
            return Cache::lock('two-factor-account:'.$user->id, 15)->block(5, function () use ($user, $request, $next) {
                return DB::transaction(function () use ($user, $request, $next) {
                    $current = User::lockForUpdate()->findOrFail($user->id);
                    abort_unless($current->active, 403);
                    abort_if($current->hasEnabledTwoFactorAuthentication()
                        && $request->session()->get('auth.2fa_binding') !== $current->twoFactorSessionBinding(), 403);
                    $user->setRawAttributes($current->getAttributes(), true);

                    return $next($request);
                });
            });
        }

        if ($request->routeIs('two-factor.login', 'two-factor.login.store')) {
            $id = $request->session()->get('login.id');
            if (! $id || time() - (int) $request->session()->get('login.started', 0) >= 300
                || ! User::whereKey($id)->where('active', true)->exists()) {
                $request->session()->forget(['login.id', 'login.remember', 'login.started']);

                return redirect()->route('login');
            }
            if ($request->isMethod('POST')) {
                $request->validate(['code' => 'nullable|digits:6', 'recovery_code' => 'nullable|string|max:32']);

                return Cache::lock('two-factor-account:'.$id, 15)->block(5, function () use ($next, $request, $id) {
                    abort_unless(User::whereKey($id)->where('active', true)->whereNotNull('two_factor_confirmed_at')->exists(), 403);

                    return $next($request);
                });
            }
        }

        return $next($request);
    }
}
