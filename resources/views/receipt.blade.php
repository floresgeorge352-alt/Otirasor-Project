<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electronic Receipt - Otirasor Beach</title>

    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background: white;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .receipt {
            width: 100%;
            max-width: 100%;
            margin: auto;
            background: white;
            padding: 10px 30px;
            box-sizing: border-box;
            position: relative;
        }

        .header { text-align: center; margin-bottom: 20px; }

        .header img {
            height: 80px;
            margin-bottom: 10px;
            display: inline-block;
            max-width: 100%;
        }

        .header h1 {
            color: #0056b3;
            margin: 0 0 5px 0;
            font-size: 26px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 0;
            color: #666;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .divider {
            border: none;
            border-top: 2px solid #0056b3;
            margin: 20px 0;
        }

        .details-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .grid-row { display: table-row; }

        .grid-cell {
            display: table-cell;
            padding: 10px 0;
            border-bottom: 1px dashed #eaeaea;
            font-size: 14px;
            width: 50%;
            vertical-align: top;
        }

        .grid-cell .label {
            color: #777;
            display: inline-block;
            width: 120px;
        }

        .grid-cell .value { font-weight: bold; color: #000; }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .items-table th {
            text-align: left;
            color: #0056b3;
            font-size: 13px;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .items-table th.text-right { text-align: right; }

        .items-table td {
            padding: 12px 0;
            border-bottom: 1px dashed #eaeaea;
            font-size: 14px;
        }

        .items-table td.text-right {
            text-align: right;
            font-weight: bold;
        }

        .subtotal-row td {
            background-color: #f0f7ff;
            color: #0056b3;
            font-weight: bold;
            border-bottom: none;
            padding: 10px 15px;
        }

        .discount-row td { color: #c0392b; }

        .info-row td { color: #777; font-size: 13px; }

        .total-row td {
            border-top: 2px solid #0056b3;
            border-bottom: 2px solid #0056b3;
            color: #0056b3;
            font-size: 18px;
            font-weight: bold;
            padding: 12px 15px;
            background-color: #ffffff;
        }

        .bottom-section {
            page-break-inside: avoid;
            text-align: center;
            margin-top: 20px;
        }

        .stamp-container { margin-top: 10px; margin-bottom: 20px; }

        .stamp {
            display: inline-block;
            border: 3px solid #28a745;
            color: #28a745;
            font-weight: 900;
            font-size: 20px;
            padding: 10px 20px;
            text-transform: uppercase;
            transform: rotate(-10deg);
            letter-spacing: 2px;
            border-radius: 5px;
            opacity: 0.8;
        }

        .footer {
            border-top: 1px solid #eaeaea;
            padding-top: 15px;
            color: #777;
            font-size: 12px;
        }

        .footer p { margin: 5px 0; }

        @media print {
            @page { size: A4; margin: 10mm; }

            body {
                background: white !important;
                padding: 0;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .receipt {
                width: 100%;
                max-width: 100%;
                padding: 0;
                margin: 0;
            }

            .items-table tr, .details-grid tr, .bottom-section {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">
        @php
            $logoPath = public_path('images/otirasor-logo.jpg');
            if (!file_exists($logoPath)) {
                $logoPath = public_path('images/otirasor-logo.png');
            }
            $logoSrc = 'file://' . $logoPath;
        @endphp
        <img src="{{ $logoSrc }}" alt="Otirasor Logo">

        <h1>Otirasor Beach and Resort</h1>
        <p>Electronic Receipt</p>
    </div>

    <hr class="divider">

    <div class="details-grid">
        <div class="grid-row">
            <div class="grid-cell">
                <span class="label">Receipt No.</span>
                <span class="value">{{ $booking->receipt_number ?? 'ER-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="grid-cell">
                <span class="label">Booking Ref.</span>
                <span class="value">#{{ $booking->id }}</span>
            </div>
        </div>
        <div class="grid-row">
            <div class="grid-cell">
                <span class="label">Date Issued</span>
                <span class="value">{{ \Carbon\Carbon::parse($booking->created_at)->format('M d, Y h:i A') }}</span>
            </div>
            <div class="grid-cell">
                <span class="label">Guest Name</span>
                <span class="value">{{ $booking->guest_name }}</span>
            </div>
        </div>
        <div class="grid-row">
            <div class="grid-cell">
                <span class="label">Check-in</span>
                <span class="value">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</span>
            </div>
            <div class="grid-cell">
                <span class="label">Check-out</span>
                <span class="value">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</span>
            </div>
        </div>
        <div class="grid-row">
            <div class="grid-cell">
                <span class="label">Guests</span>
                <span class="value">{{ $booking->number_of_adults }} Adults, {{ $booking->number_of_kids }} Kids</span>
            </div>
            <div class="grid-cell">
                <span class="label">Payment Method</span>
                <span class="value">{{ $booking->payment_method }}</span>
            </div>
        </div>
        @if($booking->payment_method === 'GCash')
        <div class="grid-row">
            <div class="grid-cell">
                <span class="label">GCash Ref.</span>
                <span class="value">{{ $booking->gcash_reference }}</span>
            </div>
            <div class="grid-cell"></div>
        </div>
        @endif
    </div>

    @php
        $b = $booking->breakdown;
        $accTotal = (float) ($booking->accommodation_total ?? 0);
        
        // Compute the gross amount ng regular guests (VATable) para sa transparency
        $regularGross = $b['vatable_sales'] + $b['vat'];
    @endphp

    <table class="items-table">
        <thead>
            <tr>
                <th>DESCRIPTION</th>
                <th class="text-right">AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $booking->accommodations ?: 'Accommodation' }}</td>
                <td class="text-right">PHP {{ number_format($accTotal, 2) }}</td>
            </tr>

            @if($b['entrance_total'] > 0)
            <tr>
                <td>Beach Entrance ({{ $booking->number_of_adults }} Adults, {{ $booking->number_of_kids }} Kids)</td>
                <td class="text-right">PHP {{ number_format($b['entrance_total'], 2) }}</td>
            </tr>
            @endif

            @if($b['pool_total'] > 0)
            <tr>
                <td>Swimming Pool ({{ (int) $booking->pool_adults }} Adults, {{ (int) $booking->pool_kids }} Kids)</td>
                <td class="text-right">PHP {{ number_format($b['pool_total'], 2) }}</td>
            </tr>
            @endif

            <tr class="subtotal-row">
                <td>Subtotal</td>
                <td class="text-right">PHP {{ number_format($b['subtotal'], 2) }}</td>
            </tr>

            @if($b['senior_applied'])
            <tr class="discount-row">
                <td>Senior / PWD Discount ({{ $b['senior_count'] }} guest, VAT-exempt + 20% off)</td>
                <td class="text-right">- PHP {{ number_format($b['senior_benefit'], 2) }}</td>
            </tr>
            @endif

            @if($b['promo'] > 0)
            <tr class="discount-row">
                <td>Promo Code @if(!empty($booking->promo_code))({{ $booking->promo_code }})@endif</td>
                <td class="text-right">- PHP {{ number_format($b['promo'], 2) }}</td>
            </tr>
            @endif

            @if($b['reward'] > 0)
            <tr class="discount-row">
                <td>Reward Points Discount</td>
                <td class="text-right">- PHP {{ number_format($b['reward'], 2) }}</td>
            </tr>
            @endif

            <tr class="subtotal-row" style="background-color: #f9f9f9; color: #333;">
                <td>Amount Payable before VAT</td>
                <td class="text-right">PHP {{ number_format($b['vatable_sales'] + $b['vat'], 2) }}</td>
            </tr>

            <tr class="info-row">
                <td>VATable Sales (Gross)</td>
                <td class="text-right">PHP {{ number_format($regularGross, 2) }}</td>
            </tr>
            
            <tr class="info-row">
                <td>Less: VAT (12%)</td>
                <td class="text-right">- PHP {{ number_format($b['vat'], 2) }}</td>
            </tr>

            <tr class="info-row" style="border-bottom: 2px solid #0056b3;">
                <td><strong>Amount Net of VAT</strong></td>
                <td class="text-right"><strong>PHP {{ number_format($b['vatable_sales'], 2) }}</strong></td>
            </tr>

            @if($b['senior_applied'])
            <tr class="info-row" style="margin-top: 10px;">
                <td>VAT-Exempt Sales (Senior / PWD)</td>
                <td class="text-right">PHP {{ number_format($b['senior_net'], 2) }}</td>
            </tr>
            <tr class="info-row">
                <td>Senior / PWD Net Amount</td>
                <td class="text-right">PHP {{ number_format($b['senior_pays'], 2) }}</td>
            </tr>
            @endif

        </tbody>
    </table>

    <table class="items-table" style="margin-top: 5px;">
        <tr class="total-row">
            <td>TOTAL</td>
            <td class="text-right">PHP {{ number_format($b['total'], 2) }}</td>
        </tr>
    </table>

    <div class="bottom-section">
        <div class="stamp-container">
            <div class="stamp">{{ $booking->status }}</div>
        </div>

        <div class="footer">
            <p>Thank you for choosing Otirasor Beach and Resort.</p>
            <p>This is an electronic receipt generated by the Otirasor Beach reservation system.</p>
        </div>
    </div>

</div>

</body>
</html>