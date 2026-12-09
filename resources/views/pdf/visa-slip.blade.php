<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $visaFile->file_number }} — {{ $title }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; color: #0f172a; font-size: 12px; margin: 0; padding: 24px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #047857; padding-bottom: 12px; margin-bottom: 16px; }
        .col { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        .brand { font-size: 17px; font-weight: bold; color: #064e3b; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 4px; background: #ecfdf5; color: #047857; font-weight: bold; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #0f172a; color: #fff; text-align: left; padding: 7px; font-size: 11px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 7px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="col">
            <div class="brand">{{ $settings->companyName('en') }}</div>
            <div>{{ $settings->get('company_address') }}</div>
            <div>Phone: {{ $settings->get('company_phone') }} | {{ $settings->get('company_email') }}</div>
        </div>
        <div class="col right">
            <div style="font-size: 14px; font-weight: bold;">{{ $title }}</div>
            <div><strong>File #: {{ $visaFile->file_number }}</strong></div>
            <div>Status: <span class="badge">{{ $visaFile->status->label() }}</span></div>
        </div>
    </div>

    <div style="display: table; width: 100%; margin-bottom: 14px;">
        <div class="col">
            <strong>Primary Applicant:</strong> {{ $visaFile->customer->name }}<br>
            <strong>Phone:</strong> {{ $visaFile->customer->phone }}<br>
            <strong>Destination:</strong> {{ $visaFile->country->name }} ({{ $visaFile->visaType->name }})<br>
            <strong>Embassy/VFS:</strong> {{ $visaFile->embassy_vfs ?? 'Standard Submission' }}<br>
            @if($visaFile->tracking_number)<strong>Tracking #:</strong> {{ $visaFile->tracking_number }}<br>@endif
            @if($visaFile->expected_result_date)<strong>Expected Result:</strong> {{ $visaFile->expected_result_date->format('d M Y') }}<br>@endif
        </div>
        <div class="col right">
            <img src="{{ $qrUri }}" alt="Track QR" style="width: 85px; height: 85px;"><br>
            <span style="font-size: 9px; color: #64748b;">Scan to track online</span>
        </div>
    </div>

    @if($type === 'doc-receipt' || $type === 'cover-sheet')
        <h3 style="margin-bottom: 4px;">Document Checklist ({{ $visaFile->completion_percent }}% Complete)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Document</th>
                    <th>Mandatory</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visaFile->documents as $i => $doc)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $doc->title }}</td>
                        <td>{{ $doc->is_mandatory ? 'Yes' : 'Optional' }}</td>
                        <td><strong>{{ strtoupper($doc->status) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($type === 'status-slip' || $type === 'cover-sheet')
        <h3 style="margin-top: 18px; margin-bottom: 4px;">Processing Timeline</h3>
        <table>
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Stage</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visaFile->statusLogs as $log)
                    <tr>
                        <td>{{ $log->logged_at->format('d M Y H:i') }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $log->to_status)) }}</td>
                        <td>{{ $log->note ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div style="margin-top: 30px; display: table; width: 100%; font-size: 11px;">
        <div class="col">Visa Officer: {{ $visaFile->officer?->name ?? 'Visa Desk' }}</div>
        <div class="col right">Applicant / Receiver Signature</div>
    </div>
</body>
</html>
