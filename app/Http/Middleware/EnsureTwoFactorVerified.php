<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (
            $user !== null
            && $user->hasTwoFactorEnabled()
            && ! session('two_factor_verified_at')
            && ! $request->routeIs('two-factor.*')
            && ! $request->routeIs('filament.admin.auth.logout')
        ) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
