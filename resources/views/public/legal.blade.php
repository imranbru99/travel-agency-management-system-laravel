@extends('layouts.public')
@section('title', ($page->seo_title ?: $page->localizedTitle()) . ' — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">{{ $page->localizedTitle() }}</h1>
    </div>
</section>
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 p-8 prose max-w-none text-slate-700 leading-relaxed space-y-4">
        {!! $page->localizedBody() !!}
    </div>
</section>
@endsection
