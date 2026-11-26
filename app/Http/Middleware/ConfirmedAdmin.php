<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ConfirmedAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->isAdmin() && ! $request->user()->hasEnabledTwoFactorAuthentication()) {
            return redirect()->route('security');
        }

        return $next($request);
    }
}
