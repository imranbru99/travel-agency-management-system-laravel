<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['en', 'bn'];

        $queryLocale = $request->query('lang');
        if (is_string($queryLocale) && in_array($queryLocale, $supported, true)) {
            session()->put('locale', $queryLocale);
            if (Auth::check()) {
                Auth::user()?->forceFill(['locale' => $queryLocale])->saveQuietly();
            }
        }

        $locale = session('locale');
        if (! is_string($locale) || ! in_array($locale, $supported, true)) {
            $userLocale = Auth::user()?->locale;
            $locale = is_string($userLocale) && in_array($userLocale, $supported, true)
                ? $userLocale
                : config('app.locale', 'en');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
