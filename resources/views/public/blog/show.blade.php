@extends('layouts.public')
@section('title', $post->seo_title ?: $post->localizedTitle() . ' — ' . $appSettings->companyName())

@push('schema')
@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post->title,
        'datePublished' => $post->published_at?->toIso8601String(),
        'author' => ['@type' => 'Organization', 'name' => $appSettings->companyName('en')],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
    <div class="space-y-3">
        <span class="text-xs font-bold uppercase text-emerald-700">{{ $post->category?->localizedName() ?? 'Travel Guide' }} · {{ $post->reading_minutes }} min read</span>
        <h1 class="font-display text-3xl sm:text-5xl font-bold text-[#0b192c] leading-tight">{{ $post->localizedTitle() }}</h1>
        <div class="text-xs text-slate-500">By {{ $post->author?->name ?? $appSettings->companyName() }} · {{ $post->published_at?->format('d M Y') }}</div>
    </div>

    <img src="{{ $post->cover_image ?: '/images/demo/blog-umrah.svg' }}" alt="{{ $post->localizedTitle() }}" class="w-full h-80 object-cover rounded-2xl border">

    <div class="prose max-w-none bg-white rounded-2xl border border-slate-200 p-8 text-slate-700 leading-relaxed space-y-4">
        {!! $post->localizedContent() !!}
    </div>

    @if($related->isNotEmpty())
        <div class="pt-6">
            <h2 class="font-display text-2xl font-bold text-[#0b192c] mb-4">Related Guides</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($related as $rel)
                    <a href="{{ route('public.blog.show', $rel->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-emerald-600 transition">
                        <div class="font-semibold text-sm text-[#0b192c]">{{ $rel->localizedTitle() }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
