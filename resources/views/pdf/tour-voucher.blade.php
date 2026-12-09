<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $booking->booking_code }} Tour Voucher</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 12px; color: #0f172a; margin: 0; padding: 24px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #047857; padding-bottom: 12px; margin-bottom: 16px; }
        .col { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        .day { border-left: 3px solid #047857; padding-left: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="col">
            <div style="font-size: 17px; font-weight: bold; color: #064e3b;">{{ $settings->companyName('en') }}</div>
            <div>{{ $settings->get('company_address') }}</div>
            <div>Phone: {{ $settings->get('company_phone') }}</div>
        </div>
        <div class="col right">
            <div style="font-size: 15px; font-weight: bold;">TOUR VOUCHER & ITINERARY</div>
            <div><strong>{{ $booking->booking_code }}</strong></div>
            <div>Status: {{ strtoupper($booking->status) }}</div>
        </div>
    </div>

    <div style="display: table; width: 100%; margin-bottom: 16px;">
        <div class="col">
            <strong>Lead Guest:</strong> {{ $booking->customer->name }} ({{ $booking->customer->phone }})<br>
            <strong>Tour Package:</strong> {{ $booking->package->title }}<br>
            <strong>Destination:</strong> {{ $booking->package->destination_text }} ({{ $booking->package->duration_days }}D / {{ $booking->package->duration_nights }}N)<br>
            <strong>Travel Date:</strong> {{ $booking->travel_date->format('d M Y') }} | <strong>Pax:</strong> {{ $booking->adults_count }} Adult(s), {{ $booking->children_count }} Child(ren)
        </div>
        <div class="col right">
            <img src="{{ $qrUri }}" alt="QR" style="width: 80px; height: 80px;">
        </div>
    </div>

    <h3>Day-by-Day Itinerary</h3>
    @foreach($booking->package->itineraryDays as $day)
        <div class="day">
            <strong>Day {{ $day->day_number }}: {{ $day->title }}</strong>
            @if($day->meals)<span style="color:#047857; font-size:10px;"> [Meals: {{ $day->meals }}]</span>@endif
            @if($day->hotel_name)<div style="font-size:11px; color:#475569;">Stay: {{ $day->hotel_name }}</div>@endif
            <div style="margin-top:3px;">{{ $day->description }}</div>
        </div>
    @endforeach

    <div style="margin-top: 20px; border-top: 1px solid #cbd5e1; padding-top: 10px; font-size: 10px; color: #475569;">
        Emergency 24/7 Support: {{ $settings->get('company_whatsapp') }} | {{ $settings->get('invoice_footer_note') }}
    </div>
</body>
</html>
