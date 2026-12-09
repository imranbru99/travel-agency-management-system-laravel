<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #0f172a; margin: 0; padding: 20px; }
        .hdr { border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0f172a; color: #fff; text-align: left; padding: 7px; font-size: 10px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 7px; }
    </style>
</head>
<body>
    <div class="hdr">
        <strong style="font-size: 16px; color: #064e3b;">{{ $settings->companyName('en') }}</strong><br>
        <strong style="font-size: 13px;">{{ $title }}</strong> | Period: {{ $from }} to {{ $to }} | Generated: {{ now()->format('d M Y H:i') }}
    </div>
    <table>
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($headers) }}" style="text-align:center;">No records for selected period.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
