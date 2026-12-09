@extends('layouts.public')
@section('title', 'Register — ' . $appSettings->companyName())

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-8 space-y-6">
        <div class="text-center">
            <h1 class="font-display text-3xl font-bold text-[#0b192c]">Create Traveler Account</h1>
            <p class="text-xs text-slate-500 mt-1">Manage bookings, documents & payments securely</p>
        </div>
        <form method="POST" action="{{ route('account.register.submit') }}" class="space-y-4">
            @csrf
            <div><label class="block text-xs font-semibold mb-1">Full Name</label><input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-semibold mb-1">Phone / WhatsApp</label><input type="tel" name="phone" value="{{ old('phone') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-semibold mb-1">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-semibold mb-1">Password</label><input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-semibold mb-1">Confirm Password</label><input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></div>
            @if($errors->any())<p class="text-xs text-rose-600">{{ $errors->first() }}</p>@endif
            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm">Register</button>
        </form>
        <p class="text-center text-xs text-slate-500">Already registered? <a href="{{ route('account.login') }}" class="text-emerald-700 font-semibold">Sign in</a></p>
    </div>
</div>
@endsection
