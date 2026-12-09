<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $passenger->passenger_code }} Pilgrim ID</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; margin: 0; padding: 14px; color: #0f172a; font-size: 11px; }
        .card { border: 2px solid #047857; border-radius: 10px; overflow: hidden; }
        .top { background: #064e3b; color: #fff; padding: 12px; text-align: center; }
        .body { padding: 14px; }
        .row { margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="top">
            <div style="font-size: 13px; font-weight: bold;">{{ $settings->companyName('en') }}</div>
            <div style="font-size: 10px; color: #fde68a;">UMRAH PILGRIM IDENTITY CARD</div>
        </div>
        <div class="body">
            <div style="text-align: center; margin-bottom: 10px;">
                <div style="font-size: 14px; font-weight: bold;">{{ $passenger->customer->name }}</div>
                <div style="font-size: 11px; color: #047857; font-weight: bold;">{{ $passenger->passenger_code }}</div>
            </div>
            <div class="row"><strong>Group:</strong> {{ $passenger->group->name }} ({{ $passenger->group->group_code }})</div>
            <div class="row"><strong>Passport:</strong> ••••{{ $passenger->passport_last4 ?? 'N/A' }}</div>
            <div class="row"><strong>Makkah Hotel:</strong> {{ $passenger->group->package->makkah_hotel }} (Rm: {{ $passenger->makkahRoom?->room_number ?? 'TBA' }})</div>
            <div class="row"><strong>Madinah Hotel:</strong> {{ $passenger->group->package->madinah_hotel }} (Rm: {{ $passenger->madinahRoom?->room_number ?? 'TBA' }})</div>
            <div class="row"><strong>Group Guide:</strong> {{ $passenger->group->guide_name ?? 'TBA' }} ({{ $passenger->group->guide_phone ?? $settings->get('company_phone') }})</div>
            <div class="row"><strong>Emergency Dhaka:</strong> {{ $settings->get('company_phone') }}</div>
            <div style="text-align: center; margin-top: 10px;">
                <img src="{{ $qrUri }}" alt="QR" style="width: 78px; height: 78px;">
            </div>
        </div>
    </div>
</body>
</html>
