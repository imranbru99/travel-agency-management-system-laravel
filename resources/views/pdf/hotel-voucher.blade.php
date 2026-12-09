<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $voucher->voucher_number }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; color: #0f172a; font-size: 12px; margin: 0; padding: 24px; }
        .frame { border: 2px solid #047857; border-radius: 8px; padding: 20px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #047857; padding-bottom: 12px; margin-bottom: 16px; }
        .col { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        .conf { background: #ecfdf5; border: 1px solid #a7f3d0; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0f172a; color: #fff; text-align: left; padding: 7px; font-size: 11px; }
        td { border: 1px solid #e2e8f0; padding: 8px; }
    </style>
</head>
<body>
    @php $b = $voucher->booking; @endphp
    <div class="frame">
        <div class="header">
            <div class="col">
                <div style="font-size: 17px; font-weight: bold; color: #064e3b;">{{ $settings->companyName('en') }}</div>
                <div>{{ $settings->get('company_address') }}</div>
                <div>24/7 Helpline: {{ $settings->get('company_phone') }} | {{ $settings->get('company_email') }}</div>
            </div>
            <div class="col right">
                <div style="font-size: 15px; font-weight: bold;">HOTEL ACCOMMODATION VOUCHER</div>
                <div><strong>Voucher #: {{ $voucher->voucher_number }}</strong></div>
                <div>Booking Ref: {{ $b->booking_code }}</div>
            </div>
        </div>

        <div class="conf" style="display: table; width: 100%;">
            <div class="col">
                <div style="font-size: 15px; font-weight: bold; color: #064e3b;">{{ $b->hotel->name }} ({{ str_repeat('★', $b->hotel->star_rating) }})</div>
                <div>{{ $b->hotel->address ?? $b->hotel->city_name }}</div>
                @if($b->hotel->phone)<div>Hotel Tel: {{ $b->hotel->phone }}</div>@endif
                <div style="margin-top: 6px;"><strong>Hotel Confirmation #: {{ $b->supplier_confirmation_no ?? 'PREPAID CONFIRMED' }}</strong></div>
            </div>
            <div class="col right">
                <img src="{{ $qrUri }}" alt="QR" style="width: 80px; height: 80px;">
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Lead Guest</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Nights</th>
                    <th>Room & Meal Plan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $b->customer->name }}</strong><br>
                        {{ $b->adults_count }} Adult(s), {{ $b->children_count }} Child(ren)
                    </td>
                    <td><strong>{{ $b->check_in->format('d M Y') }}</strong><br><span style="font-size:10px;">From 15:00</span></td>
                    <td><strong>{{ $b->check_out->format('d M Y') }}</strong><br><span style="font-size:10px;">Until 12:00</span></td>
                    <td style="text-align:center;"><strong>{{ $b->nights }}</strong></td>
                    <td>{{ $b->rooms_count }} × {{ $b->room_type }}<br>Meal: <strong>{{ $b->meal_plan }}</strong></td>
                </tr>
            </tbody>
        </table>

        @if($b->special_requests)
            <div style="margin-top: 12px;"><strong>Special Requests:</strong> {{ $b->special_requests }}</div>
        @endif

        <div style="margin-top: 14px; font-size: 11px; white-space: pre-line; color: #334155;">
            <strong>Voucher Terms & Check-In Instructions:</strong>
            {{ $voucher->terms }}
        </div>

        <div style="margin-top: 22px; border-top: 1px solid #cbd5e1; padding-top: 8px; font-size: 10px; color: #475569;">
            Issued on {{ $voucher->issued_at->format('d M Y H:i') }} | Guaranteed & Prepaid via {{ $settings->companyName('en') }}
        </div>
    </div>
</body>
</html>
