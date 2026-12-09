<?php

namespace App\Http\Controllers;

use App\Modules\System\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $user = Auth::user();
        if ($user === null || ! $user->hasTwoFactorEnabled()) {
            return redirect('/admin');
        }

        return view('auth.two-factor-challenge');
    }

    public function verify(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'min:6', 'max:10'],
        ]);

        $user = Auth::user();
        if ($user === null || ! $user->hasTwoFactorEnabled()) {
            return redirect('/admin');
        }

        if (! $twoFactor->verify((string) $user->two_factor_secret, (string) $request->input('code'))) {
            return back()->withErrors(['code' => __('app.invalid_2fa_code')]);
        }

        $request->session()->put('two_factor_verified_at', now()->timestamp);

        return redirect()->intended('/admin');
    }
}
