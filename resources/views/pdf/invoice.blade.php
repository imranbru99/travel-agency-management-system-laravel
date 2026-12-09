<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; color: #0f172a; font-size: 12px; margin: 0; padding: 24px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #047857; padding-bottom: 14px; margin-bottom: 18px; }
        .col { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        .brand { font-size: 18px; font-weight: bold; color: #064e3b; }
        .status { display: inline-block; padding: 3px 10px; border-radius: 4px; background: #ecfdf5; color: #047857; font-weight: bold; font-size: 11px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 16px; }
        table.items th { background: #0f172a; color: #fff; text-align: left; padding: 8px; font-size: 11px; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .totals { width: 45%; margin-left: auto; margin-top: 14px; border-collapse: collapse; }
        .totals td { padding: 5px 8px; }
        .totals tr.grand td { border-top: 2px solid #047857; font-weight: bold; font-size: 13px; color: #064e3b; }
        .footer { margin-top: 24px; padding-top: 10px; border-top: 1px solid #cbd5e1; font-size: 10px; color: #475569; }
    </style>
</head>
<body>
    <div class="header">
        <div class="col">
            <div class="brand">{{ $settings->companyName('en') }}</div>
            <div>{{ $settings->get('company_address') }}</div>
            <div>Phone: {{ $settings->get('company_phone') }} | {{ $settings->get('company_email') }}</div>
            <div>{{ $settings->get('company_tin_bin') }} | ATAB: {{ $settings->get('license_atab') }}</div>
        </div>
        <div class="col right">
            <div style="font-size: 16px; font-weight: bold;">TAX INVOICE</div>
            <div><strong>{{ $invoice->invoice_number }}</strong></div>
            <div>Date: {{ $invoice->invoice_date->format('d M Y') }}</div>
            @if($invoice->due_date)<div>Due: {{ $invoice->due_date->format('d M Y') }}</div>@endif
            <div style="margin-top: 4px;"><span class="status">{{ strtoupper($invoice->status->value) }}</span></div>
        </div>
    </div>

    <div style="display: table; width: 100%; margin-bottom: 14px;">
        <div class="col">
            <strong>Bill To:</strong><br>
            {{ $invoice->customer->name }}<br>
            @if($invoice->customer->company_name){{ $invoice->customer->company_name }}<br>@endif
            Phone: {{ $invoice->customer->phone }}<br>
            @if($invoice->customer->address){{ $invoice->customer->address }}@endif
        </div>
        <div class="col right">
            <img src="{{ $qrUri }}" alt="QR" style="width: 85px; height: 85px;">
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Service</th>
                <th>Description</th>
                <th class="right">Qty</th>
                <th class="right">Rate</th>
                <th class="right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $item->service_type)) }}</td>
                    <td>{{ $item->description }}</td>
                    <td class="right">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td class="right">{{ \App\Modules\System\Support\Money::format($item->unit_price, $invoice->currency) }}</td>
                    <td class="right">{{ \App\Modules\System\Support\Money::format($item->total_price, $invoice->currency) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td class="right">{{ \App\Modules\System\Support\Money::format($invoice->subtotal, $invoice->currency) }}</td></tr>
        @if((float) $invoice->discount_amount > 0)
            <tr><td>Discount</td><td class="right">-{{ \App\Modules\System\Support\Money::format($invoice->discount_amount, $invoice->currency) }}</td></tr>
        @endif
        @if((float) $invoice->tax_amount > 0)
            <tr><td>Tax / VAT</td><td class="right">{{ \App\Modules\System\Support\Money::format($invoice->tax_amount, $invoice->currency) }}</td></tr>
        @endif
        <tr class="grand"><td>Total Payable</td><td class="right">{{ \App\Modules\System\Support\Money::format($invoice->total_amount, $invoice->currency) }}</td></tr>
        <tr><td>Paid</td><td class="right">{{ \App\Modules\System\Support\Money::format($invoice->paid_amount, $invoice->currency) }}</td></tr>
        <tr><td><strong>Balance Due</strong></td><td class="right"><strong>{{ \App\Modules\System\Support\Money::format($invoice->due_amount, $invoice->currency) }}</strong></td></tr>
    </table>

    <div class="footer">
        <strong>Payment Details:</strong><br>
        <div style="white-space: pre-line;">{{ $settings->get('manual_payment_instructions') }}</div>
        <div style="margin-top: 8px;">{{ $settings->get('invoice_footer_note') }}</div>
    </div>
</body>
</html>
