@extends('layouts.public')
@section('title', 'Travel Guide & Blog — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Travel Guide, Visa Updates & Umrah Tips</h1>
        <p class="text-slate-300 mt-2 text-sm">Insights from our Gulshan-2 Dhaka visa and Umrah specialists.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('public.blog.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-[#0b192c] text-white">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('public.blog.index', ['category' => $cat->slug]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 hover:border-emerald-600">
                    {{ $cat->localizedName() }} ({{ $cat->posts_count }})
                </a>
            @endforeach
        </div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles..." class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold">Search</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($posts as $post)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition">
                <img src="{{ $post->cover_image ?: '/images/demo/blog-umrah.svg' }}" alt="{{ $post->localizedTitle() }}" class="h-48 w-full object-cover">
                <div class="p-6 space-y-3">
                    <div class="text-xs font-semibold text-emerald-700">{{ $post->category?->localizedName() ?? 'Guide' }} · {{ $post->reading_minutes }} min read</div>
                    <h2 class="font-display text-xl font-bold text-[#0b192c]">
                        <a href="{{ route('public.blog.show', $post->slug) }}" class="hover:text-emerald-700">{{ $post->localizedTitle() }}</a>
                    </h2>
                    <p class="text-sm text-slate-600 line-clamp-3">{{ $post->localizedExcerpt() }}</p>
                </div>
            </article>
        @endforeach
    </div>
    <div>{{ $posts->links() }}</div>
</section>
@endsection
