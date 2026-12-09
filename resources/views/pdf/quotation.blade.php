<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $quotation->quote_number }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; color: #0f172a; font-size: 12px; margin: 0; padding: 24px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #047857; padding-bottom: 14px; margin-bottom: 18px; }
        .header-left { display: table-cell; vertical-align: top; }
        .header-right { display: table-cell; text-align: right; vertical-align: top; }
        .brand { font-size: 18px; font-weight: bold; color: #064e3b; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; background: #ecfdf5; color: #047857; font-weight: bold; font-size: 11px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 16px; }
        table.items th { background: #0f172a; color: #ffffff; text-align: left; padding: 8px; font-size: 11px; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .text-right { text-align: right; }
        .totals { width: 45%; margin-left: auto; margin-top: 14px; border-collapse: collapse; }
        .totals td { padding: 5px 8px; }
        .totals tr.grand td { border-top: 2px solid #047857; font-weight: bold; font-size: 14px; color: #064e3b; }
        .footer { margin-top: 28px; padding-top: 12px; border-top: 1px solid #cbd5e1; font-size: 10px; color: #475569; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="brand">{{ $settings->companyName('en') }}</div>
            <div>{{ $settings->get('company_address') }}</div>
            <div>Phone: {{ $settings->get('company_phone') }} | Email: {{ $settings->get('company_email') }}</div>
        </div>
        <div class="header-right">
            <div style="font-size: 16px; font-weight: bold;">QUOTATION</div>
            <div><strong>{{ $quotation->quote_number }}</strong></div>
            <div>Date: {{ $quotation->quote_date->format('d M Y') }}</div>
            @if($quotation->valid_until)
                <div>Valid Until: {{ $quotation->valid_until->format('d M Y') }}</div>
            @endif
            <div style="margin-top: 4px;"><span class="badge">{{ strtoupper($quotation->status->value) }}</span></div>
        </div>
    </div>

    <div style="margin-bottom: 14px;">
        <strong>Prepared For:</strong><br>
        {{ $quotation->customer?->name ?? $quotation->lead?->name ?? 'Valued Client' }}<br>
        Phone: {{ $quotation->customer?->phone ?? $quotation->lead?->phone ?? 'N/A' }}
        @if($quotation->customer?->email ?? $quotation->lead?->email)
            | Email: {{ $quotation->customer?->email ?? $quotation->lead?->email }}
        @endif
        <br>
        <strong>Subject:</strong> {{ $quotation->title }}
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Service</th>
                <th>Description</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $item->service_type)) }}</td>
                    <td>{{ $item->description }}</td>
                    <td class="text-right">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td class="text-right">{{ \App\Modules\System\Support\Money::format($item->unit_price, $quotation->currency) }}</td>
                    <td class="text-right">{{ \App\Modules\System\Support\Money::format($item->total_price, $quotation->currency) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">{{ \App\Modules\System\Support\Money::format($quotation->subtotal, $quotation->currency) }}</td>
        </tr>
        @if((float) $quotation->discount_amount > 0)
            <tr>
                <td>Discount</td>
                <td class="text-right">-{{ \App\Modules\System\Support\Money::format($quotation->discount_amount, $quotation->currency) }}</td>
            </tr>
        @endif
        @if((float) $quotation->tax_amount > 0)
            <tr>
                <td>Tax / Service Charge</td>
                <td class="text-right">{{ \App\Modules\System\Support\Money::format($quotation->tax_amount, $quotation->currency) }}</td>
            </tr>
        @endif
        <tr class="grand">
            <td>Total Payable</td>
            <td class="text-right">{{ \App\Modules\System\Support\Money::format($quotation->total_amount, $quotation->currency) }}</td>
        </tr>
    </table>

    @if($quotation->terms)
        <div style="margin-top: 18px;">
            <strong>Terms & Conditions:</strong>
            <div style="white-space: pre-line; margin-top: 4px; color: #334155;">{{ $quotation->terms }}</div>
        </div>
    @endif

    <div class="footer">
        {{ $settings->get('invoice_footer_note') }}
    </div>
</body>
</html>
