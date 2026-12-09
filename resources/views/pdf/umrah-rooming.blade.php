<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $group->group_code }} Rooming List</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #0f172a; margin: 0; padding: 20px; }
        .room { border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px; margin-bottom: 10px; }
        .room-hdr { font-weight: bold; color: #064e3b; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; margin-bottom: 6px; }
    </style>
</head>
<body>
    <h2 style="color:#064e3b; margin:0 0 4px 0;">{{ $settings->companyName('en') }} — Hotel Rooming List</h2>
    <p style="margin:0 0 14px 0;">Group: <strong>{{ $group->name }} ({{ $group->group_code }})</strong> | Dates: {{ $group->departure_date->format('d M Y') }} – {{ $group->return_date->format('d M Y') }}</p>

    @foreach(['makkah' => 'Makkah Hotel Rooms', 'madinah' => 'Madinah Hotel Rooms'] as $cityKey => $cityLabel)
        <h3 style="background:#0f172a; color:#fff; padding:6px 10px;">{{ $cityLabel }}</h3>
        @foreach($group->rooms->where('city', $cityKey) as $room)
            @php $occupants = $cityKey === 'madinah' ? $room->madinahPassengers : $room->makkahPassengers; @endphp
            <div class="room">
                <div class="room-hdr">
                    Room {{ $room->room_number }} ({{ ucfirst($room->sharing_type) }} · {{ ucfirst($room->gender_rule) }} · {{ $occupants->count() }}/{{ $room->capacity }})
                    @if($room->hotel_name) — {{ $room->hotel_name }} @endif
                </div>
                @forelse($occupants as $pax)
                    <div>• {{ $pax->customer->name }} ({{ ucfirst($pax->gender) }}) — {{ $pax->customer->phone }}</div>
                @empty
                    <div style="color:#64748b;">No pilgrims assigned yet.</div>
                @endforelse
            </div>
        @endforeach
    @endforeach
</body>
</html>
