@extends('layouts.public')
@section('title', 'Gallery — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Photo & Video Gallery</h1>
        <p class="text-slate-300 mt-2 text-sm">Memorable moments from our Umrah batches, international tours, and Dhaka send-offs.</p>
    </div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($items as $item)
        <figure class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <img src="{{ $item->media_url }}" alt="{{ $item->localizedTitle() }}" loading="lazy" class="h-56 w-full object-cover">
            <figcaption class="p-4 flex justify-between items-center text-sm">
                <span class="font-semibold text-[#0b192c]">{{ $item->localizedTitle() }}</span>
                <span class="text-xs uppercase px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $item->category }}</span>
            </figcaption>
        </figure>
    @endforeach
</section>
@endsection
