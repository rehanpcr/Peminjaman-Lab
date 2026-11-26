<?php

namespace App\Providers;

use App\Policies\AdminPolicy;
use App\Policies\NotificationPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        config(['hashing.driver' => 'argon2id']);
        Gate::define('admin', [AdminPolicy::class, 'access']);
        Gate::define('manage-account', [AdminPolicy::class, 'manageUser']);
        Gate::policy(DatabaseNotification::class, NotificationPolicy::class);
        foreach (['campus-search' => 60, 'booking-submit' => 10, 'booking-cancel' => 5, 'admin-reset' => 3] as $name => $maximum) {
            RateLimiter::for($name, fn (Request $request) => Limit::perMinute($maximum)->by($request->user()?->id ?? $request->ip()));
        }
    }
}
