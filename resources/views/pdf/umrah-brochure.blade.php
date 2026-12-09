<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $package->name }} Brochure</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; color: #0f172a; font-size: 12px; margin: 0; padding: 24px; }
        .banner { background: #064e3b; color: #fff; padding: 20px; border-radius: 8px; margin-bottom: 16px; }
        .grid { display: table; width: 100%; margin-bottom: 14px; }
        .col { display: table-cell; width: 50%; vertical-align: top; padding-right: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0f172a; color: #fff; padding: 8px; text-align: left; }
        td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
    </style>
</head>
<body>
    <div class="banner">
        <div style="font-size: 11px; color: #fde68a; text-transform: uppercase;">{{ $settings->companyName('en') }}</div>
        <h1 style="margin: 4px 0 6px 0; font-size: 20px;">{{ $package->name }}</h1>
        <div>{{ $package->duration_days }} Days ({{ $package->makkah_nights }} Nights Makkah · {{ $package->madinah_nights }} Nights Madinah) · {{ $package->season }}</div>
    </div>

    <div class="grid">
        <div class="col">
            <strong>Makkah Hotel ({{ $package->makkah_hotel_stars }}★):</strong><br>
            {{ $package->makkah_hotel }} ({{ $package->makkah_hotel_distance }})
        </div>
        <div class="col">
            <strong>Madinah Hotel ({{ $package->madinah_hotel_stars }}★):</strong><br>
            {{ $package->madinah_hotel }} ({{ $package->madinah_hotel_distance }})
        </div>
    </div>

    <h3>Package Pricing (Per Person in BDT)</h3>
    <table>
        <thead><tr><th>Quad Sharing</th><th>Triple Sharing</th><th>Double Sharing</th><th>Single</th><th>Child</th></tr></thead>
        <tbody>
            <tr>
                <td>{{ \App\Modules\System\Support\Money::format($package->price_quad) }}</td>
                <td>{{ \App\Modules\System\Support\Money::format($package->price_triple) }}</td>
                <td>{{ \App\Modules\System\Support\Money::format($package->price_double) }}</td>
                <td>{{ \App\Modules\System\Support\Money::format($package->price_single) }}</td>
                <td>{{ \App\Modules\System\Support\Money::format($package->price_child) }}</td>
            </tr>
        </tbody>
    </table>

    @if(! empty($package->inclusions))
        <h3>Package Inclusions</h3>
        <ul>
            @foreach($package->inclusions as $inc)
                <li>{{ is_array($inc) ? ($inc['item'] ?? implode(' ', $inc)) : $inc }}</li>
            @endforeach
        </ul>
    @endif

    <div style="margin-top: 24px; border-top: 1px solid #cbd5e1; padding-top: 10px; font-size: 11px;">
        <strong>Book Today:</strong> {{ $settings->get('company_phone') }} | WhatsApp: {{ $settings->get('company_whatsapp') }} | {{ $settings->get('company_address') }}
    </div>
</body>
</html>
