@extends('layouts.public')
@section('title', 'Page Not Found (404)')
@section('content')
<div class="max-w-xl mx-auto px-4 py-24 text-center space-y-4">
    <div class="font-display text-7xl font-bold text-emerald-700">404</div>
    <h1 class="font-display text-3xl font-bold text-[#0b192c]">Destination Not Found</h1>
    <p class="text-sm text-slate-600">The page you are looking for may have moved or is no longer available.</p>
    <a href="{{ route('home') }}" class="inline-block px-6 py-3 rounded-xl bg-[#0b192c] text-white text-sm font-semibold">Return Home</a>
</div>
@endsection
