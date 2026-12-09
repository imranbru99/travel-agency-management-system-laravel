<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $group->group_code }} Manifest</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #0f172a; margin: 0; padding: 18px; }
        .header { border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0f172a; color: #fff; text-align: left; padding: 6px; font-size: 10px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <strong style="font-size: 16px; color: #064e3b;">{{ $settings->companyName('en') }} — UMRAH DEPARTURE MANIFEST</strong><br>
        Group: <strong>{{ $group->name }} ({{ $group->group_code }})</strong> | Package: {{ $group->package->name }}<br>
        Departure: {{ $group->departure_date->format('d M Y') }} | Return: {{ $group->return_date->format('d M Y') }} | Guide: {{ $group->guide_name ?? 'TBA' }} ({{ $group->guide_phone ?? '—' }})
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Code</th>
                <th>Pilgrim Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Passport</th>
                <th>Sharing</th>
                <th>Makkah Rm</th>
                <th>Madinah Rm</th>
                <th>Visa</th>
                <th>Ticket</th>
                <th>Kit</th>
                <th>Due (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($group->passengers as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->passenger_code }}</td>
                    <td>{{ $p->customer->name }}</td>
                    <td>{{ ucfirst($p->gender) }}</td>
                    <td>{{ $p->customer->phone }}</td>
                    <td>{{ $p->passport_last4 ? '••••'.$p->passport_last4 : '—' }}</td>
                    <td>{{ ucfirst($p->sharing_type) }}</td>
                    <td>{{ $p->makkahRoom?->room_number ?? '—' }}</td>
                    <td>{{ $p->madinahRoom?->room_number ?? '—' }}</td>
                    <td>{{ strtoupper($p->visa_status) }}</td>
                    <td>{{ strtoupper($p->ticket_status) }}</td>
                    <td>{{ $p->kit_issued ? 'Yes' : 'No' }}</td>
                    <td>{{ number_format((float) $p->due_amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
