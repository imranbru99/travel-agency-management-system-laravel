<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.two_factor_title') }} — {{ $appSettings->companyName() }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <div class="mb-6 text-center">
            <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold">{{ $appSettings->companyName() }}</p>
            <h1 class="text-2xl font-bold mt-2">{{ __('app.two_factor_title') }}</h1>
            <p class="text-sm text-slate-400 mt-1">{{ __('app.two_factor_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('two-factor.verify') }}" class="space-y-4">
            @csrf
            <div>
                <label for="code" class="block text-sm font-medium text-slate-300 mb-1">{{ __('app.authenticator_code') }}</label>
                <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" required autofocus
                       placeholder="000000"
                       class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-center text-2xl tracking-[0.4em] font-mono text-white focus:border-emerald-500 focus:outline-none">
                @error('code')
                    <p class="text-sm text-rose-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                    class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-3 transition">
                {{ __('app.verify_continue') }}
            </button>
        </form>
    </div>
</body>
</html>
