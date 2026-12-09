<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $receipt->receipt_number }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; color: #0f172a; font-size: 12px; margin: 0; padding: 28px; }
        .box { border: 2px solid #047857; border-radius: 8px; padding: 20px; }
        .header { display: table; width: 100%; border-bottom: 1px solid #cbd5e1; padding-bottom: 12px; margin-bottom: 16px; }
        .col { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        .brand { font-size: 17px; font-weight: bold; color: #064e3b; }
        .amount-box { background: #ecfdf5; border: 1px solid #a7f3d0; padding: 12px; border-radius: 6px; margin: 14px 0; font-size: 15px; font-weight: bold; color: #065f46; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #f1f5f9; text-align: left; padding: 7px; font-size: 11px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 7px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="header">
            <div class="col">
                <div class="brand">{{ $settings->companyName('en') }}</div>
                <div>{{ $settings->get('company_address') }}</div>
                <div>Phone: {{ $settings->get('company_phone') }}</div>
            </div>
            <div class="col right">
                <div style="font-size: 15px; font-weight: bold;">{{ $receipt->is_refund ? 'REFUND VOUCHER' : 'MONEY RECEIPT' }}</div>
                <div><strong>{{ $receipt->receipt_number }}</strong></div>
                <div>Date: {{ $receipt->receipt_date->format('d M Y') }}</div>
            </div>
        </div>

        <div style="display: table; width: 100%;">
            <div class="col">
                <div><strong>Received From:</strong> {{ $receipt->customer->name }} ({{ $receipt->customer->customer_code }})</div>
                <div><strong>Phone:</strong> {{ $receipt->customer->phone }}</div>
                <div><strong>Method:</strong> {{ $receipt->payment_method->label() }} @if($receipt->reference_no) (Ref: {{ $receipt->reference_no }}) @endif</div>
                @if($receipt->bankAccount)<div><strong>Account:</strong> {{ $receipt->bankAccount->name }}</div>@endif
            </div>
            <div class="col right">
                <img src="{{ $qrUri }}" alt="QR" style="width: 75px; height: 75px;">
            </div>
        </div>

        <div class="amount-box">
            Amount Received: {{ \App\Modules\System\Support\Money::format($receipt->amount, $receipt->currency) }}
        </div>

        @if($receipt->allocations->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Service</th>
                        <th class="right">Allocated Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($receipt->allocations as $alloc)
                        <tr>
                            <td>{{ $alloc->invoice->invoice_number }}</td>
                            <td>{{ ucfirst($alloc->invoice->service_type) }}</td>
                            <td class="right">{{ \App\Modules\System\Support\Money::format($alloc->allocated_amount, $receipt->currency) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div style="margin-top: 30px; display: table; width: 100%; font-size: 11px;">
            <div class="col">Received By: {{ $receipt->receiver?->name ?? 'Accounts Desk' }}</div>
            <div class="col right">Authorized Signature</div>
        </div>
    </div>
</body>
</html>
