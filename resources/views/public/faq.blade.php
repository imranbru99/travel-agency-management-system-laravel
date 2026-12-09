@extends('layouts.public')
@section('title', 'FAQ — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Frequently Asked Questions</h1>
        <p class="text-slate-300 mt-2 text-sm">Everything you need to know about Umrah booking, visa timelines, and payment options.</p>
    </div>
</section>
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10" x-data="{ query: '' }">
    <input type="search" x-model="query" placeholder="Search a question..." class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">

    @foreach($faqs as $category => $group)
        <div class="space-y-3">
            <h2 class="font-display text-2xl font-bold text-[#0b192c] capitalize">{{ $category }}</h2>
            @foreach($group as $faq)
                <div x-show="query === '' || '{{ strtolower(addslashes($faq->localizedQuestion())) }}'.includes(query.toLowerCase())"
                     class="bg-white rounded-xl border border-slate-200 p-5 space-y-2">
                    <h3 class="font-semibold text-sm text-[#0b192c]">{{ $faq->localizedQuestion() }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $faq->localizedAnswer() }}</p>
                </div>
            @endforeach
        </div>
    @endforeach
</section>
@endsection
