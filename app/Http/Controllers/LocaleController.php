<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, ['en', 'bn'], true)) {
            $locale = 'en';
        }

        $request->session()->put('locale', $locale);

        if (Auth::check()) {
            Auth::user()?->forceFill(['locale' => $locale])->saveQuietly();
        }

        return redirect()->back();
    }
}
