<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bookings Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        /* ₱ PESO SIGN FIX: DejaVu Sans font supports UTF-8 Pesos symbol ₱ natively in DomPDF */
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2937; padding: 20px; }
        
        .header { margin-bottom: 20px; }
        h1 { color: #023e8a; font-size: 20px; margin-bottom: 4px; font-weight: bold; }
        p { color: #6b7280; font-size: 11px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0077b6; color: white; padding: 9px 8px; text-align: left; font-size: 10px; text-transform: uppercase; font-weight: bold; }
        td { padding: 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; vertical-align: middle; }
        tr:nth-child(even) td { background: #f8fafc; }

        .text-right { text-align: right; font-weight: bold; color: #023e8a; }
        .text-center { text-align: center; }

        .status { padding: 3px 8px; border-radius: 12px; font-size: 9px; font-weight: bold; display: inline-block; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #e2e3e5; color: #383d41; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-other { background: #e0f2fe; color: #075985; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Otirasor Beach and Resort - Bookings Report</h1>
        <p>Generated on: {{ now()->format('F d, Y • h:i A') }} | Total: {{ $bookings->count() }} booking(s)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Guest Name</th>
                <th>Accommodation</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Guests</th>
                <th>Payment</th>
                <th>Status</th>
                <th style="text-align: right;">Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $b)
                @php
                    $breakdown = $b->breakdown;
                    $grandTotal = (float) $breakdown['total'];

                    $statusClass = match ($b->status) {
                        'Pending' => 'status-pending',
                        'Confirmed' => 'status-confirmed',
                        'Cancelled' => 'status-cancelled',
                        'Rejected' => 'status-rejected',
                        default => 'status-other',
                    };
                @endphp
                <tr>
                    <td><strong>#{{ $b->id }}</strong></td>
                    <td>{{ $b->guest_name }}</td>
                    <td>{{ $b->accommodations }}</td>
                    <td class="text-center">{{ $b->check_in }}</td>
                    <td class="text-center">{{ $b->check_out }}</td>
                    <td class="text-center">{{ $b->number_of_guests }}</td>
                    <td>{{ $b->payment_method ?: 'N/A' }}</td>
                    <td><span class="status {{ $statusClass }}">{{ $b->status }}</span></td>
                    <td class="text-right">₱{{ number_format($grandTotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>