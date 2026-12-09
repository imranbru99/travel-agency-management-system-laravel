@extends('layouts.public')
@section('title', 'Customer Login — ' . $appSettings->companyName())

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-8 space-y-6">
        <div class="text-center">
            <h1 class="font-display text-3xl font-bold text-[#0b192c]">Customer Portal</h1>
            <p class="text-xs text-slate-500 mt-1">View your bookings, visa status, vouchers & invoices</p>
        </div>
        <form method="POST" action="{{ route('account.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2"><input type="checkbox" name="remember"> Remember me</label>
                <a href="{{ route('account.password.request') }}" class="text-emerald-700 font-semibold">Forgot password?</a>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm">Sign In</button>
        </form>
        <p class="text-center text-xs text-slate-500">New traveler? <a href="{{ route('account.register') }}" class="text-emerald-700 font-semibold">Create an account</a></p>
    </div>
</div>
@endsection
