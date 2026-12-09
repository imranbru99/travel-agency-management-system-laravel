@extends('layouts.public')
@section('title', 'Reset Password — ' . $appSettings->companyName())

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-8 space-y-5">
        <h1 class="font-display text-2xl font-bold text-[#0b192c]">Forgot Password</h1>
        @if(session('status'))<div class="p-3 rounded-xl bg-emerald-50 text-emerald-800 text-xs">{{ session('status') }}</div>@endif
        <form method="POST" action="{{ route('account.password.email') }}" class="space-y-4">
            @csrf
            <input type="email" name="email" required placeholder="Registered email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            <button type="submit" class="w-full py-3 rounded-xl bg-[#0b192c] text-white font-semibold text-sm">Send Reset Instructions</button>
        </form>
    </div>
</div>
@endsection
