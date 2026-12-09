@extends('layouts.public')
@section('title', 'Air Ticket Inquiry — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Air Ticket Desk Inquiry</h1>
        <p class="text-slate-300 mt-2 text-sm max-w-2xl">Submit your preferred route and dates below. Our Dhaka ticketing desk checks live airline portal fares and sends your best fare options via WhatsApp or email.</p>
    </div>
</section>

<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @include('public.partials.inquiry-form', [
        'service' => 'air_ticket_inquiry',
        'destination' => 'DAC - ',
        'heading' => 'Request Best Airfare Quote',
        'buttonText' => 'Submit Ticket Inquiry',
    ])
</section>
@endsection
