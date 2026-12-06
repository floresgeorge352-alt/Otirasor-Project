<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 20px; background: #ffffff; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #243b4a; font-size: 11px; }

        .invoice { background: white; border-radius: 12px; padding: 25px; border: 1px solid #cbd5e1; }
        .header { text-align: center; border-bottom: 2px solid #023e8a; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 20px; color: #023e8a; font-weight: 800; }
        .header p { margin: 4px 0 0; color: #64748b; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }

        .info-grid { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-grid td { padding: 6px 0; border-bottom: 1px dashed #e2e8f0; vertical-align: top; }
        .info-grid td span:first-child { color: #64748b; font-weight: 500; }
        .info-grid td span:last-child { font-weight: 700; color: #0f172a; text-align: right; display: block; }

        .table-title { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; color: #023e8a; margin-bottom: 8px; border-bottom: 2px solid #023e8a; padding-bottom: 4px; }
        table.breakdown-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.breakdown-table th { background: #023e8a; color: white; text-align: left; padding: 6px 8px; font-size: 10px; text-transform: uppercase; }
        table.breakdown-table td { padding: 8px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }

        .footer-note { text-align: center; font-size: 10px; color: #64748b; margin-top: 20px; line-height: 1.5; background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<div class="invoice">
    
    <div class="header">
        <h2>Otirasor Beach and Resort</h2>
        <p>Billing Statement / Invoice</p>
    </div>

    @php
        $b = $booking->breakdown;
        $accTotal = (float) ($booking->accommodation_total ?? 0);
        
        $adults = (int) ($booking->number_of_adults ?? 0);
        $kids = (int) ($booking->number_of_kids ?? 0);
        $adultRate = (float) ($booking->entrance_adult_rate ?? 20);
        $childRate = (float) ($booking->entrance_child_rate ?? 10);
        $beachEntranceTotal = $b['entrance_total'];

        $poolAdults = (int) ($booking->pool_adults ?? 0);
        $poolKids = (int) ($booking->pool_kids ?? 0);
        $poolAdultRate = (float) ($booking->swimming_adult_rate ?? 70);
        $poolChildRate = (float) ($booking->swimming_child_rate ?? 50);
        $poolTotal = $b['pool_total'];

        // Galing sa breakdown para isang computation lang
        $subtotal = $b['subtotal'];
        $discount = (float) ($booking->discount_amount ?? 0);
        $rewardDisc = (float) ($booking->reward_discount ?? 0);
        $regularGross = $b['vatable_sales'] + $b['vat'];
    @endphp

    <table class="info-grid">
        <tr>
            <td width="50%"><span>Invoice No.:</span> <strong>INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
            <td width="50%" style="text-align: right;"><span>Booking Ref.:</span> <strong>#{{ $booking->id }}</strong></td>
        </tr>
        <tr>
            <td><span>Date Issued:</span> <strong>{{ $booking->created_at ? $booking->created_at->format('F d, Y h:i A') : now()->format('F d, Y h:i A') }}</strong></td>
            <td style="text-align: right;"><span>Billed To:</span> <strong>{{ $booking->guest_name }} ({{ $booking->contact_number }})</strong></td>
        </tr>
        <tr>
            <td><span>Check-in:</span> <strong>{{ $booking->check_in ? \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') : '—' }}</strong></td>
            <td style="text-align: right;"><span>Check-out:</span> <strong>{{ $booking->check_out ? \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') : '—' }}</strong></td>
        </tr>
        <tr>
            <td colspan="2"><span>Guests:</span> <strong>{{ $booking->number_of_guests }} Guests ({{ $adults }} Adults, {{ $kids }} Kids)</strong></td>
        </tr>
    </table>

    <div class="table-title">Itemized Billing Breakdown & Tax</div>
    <table class="breakdown-table">
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Accommodation / Room ({{ $booking->accommodations ?: 'Standard' }})</td>
                <td style="text-align: right;">PHP {{ number_format($accTotal, 2) }}</td>
            </tr>
            @if($beachEntranceTotal > 0)
                <tr>
                    <td>Beach Entrance ({{ $adults }} Adults, {{ $kids }} Kids)</td>
                    <td style="text-align: right;">PHP {{ number_format($beachEntranceTotal, 2) }}</td>
                </tr>
            @endif
            @if($poolTotal > 0)
                <tr>
                    <td>Swimming Pool Access ({{ $poolAdults }} Adults, {{ $poolKids }} Kids)</td>
                    <td style="text-align: right;">PHP {{ number_format($poolTotal, 2) }}</td>
                </tr>
            @endif
            <tr style="background: #f0f9ff; font-weight: bold;">
                <td>Subtotal</td>
                <td style="text-align: right;">PHP {{ number_format($subtotal, 2) }}</td>
            </tr>

            @if($b['senior_applied'])
            <tr style="color: #16a34a; font-weight: bold;">
                <td>Senior / PWD Discount ({{ $b['senior_count'] }} guest, VAT-exempt + 20% off)</td>
                <td style="text-align: right;">- PHP {{ number_format($b['senior_benefit'], 2) }}</td>
            </tr>
            @endif

            @if($discount > 0)
                <tr style="color: #16a34a;">
                    <td>Promo Discount ({{ $booking->promo_code }})</td>
                    <td style="text-align: right;">- PHP {{ number_format($discount, 2) }}</td>
                </tr>
            @endif
            @if($rewardDisc > 0)
                <tr style="color: #16a34a;">
                    <td>Rewards Discount ({{ $booking->reward_points_used ?? 0 }} pts)</td>
                    <td style="text-align: right;">- PHP {{ number_format($rewardDisc, 2) }}</td>
                </tr>
            @endif

            <tr style="background: #f9f9f9; font-weight: bold; border-top: 1px solid #e2e8f0;">
                <td>Total Amount Payable (VAT Inclusive)</td>
                <td style="text-align: right;">PHP {{ number_format($b['total'], 2) }}</td>
            </tr>

            <tr>
                <td>VATable Sales (Gross)</td>
                <td style="text-align: right;">PHP {{ number_format($regularGross, 2) }}</td>
            </tr>
            <tr>
                <td>Less: VAT (12%)</td>
                <td style="text-align: right;">- PHP {{ number_format($b['vat'], 2) }}</td>
            </tr>
            <tr style="border-bottom: 2px solid #023e8a;">
                <td><strong>Amount Net of VAT (Regular)</strong></td>
                <td style="text-align: right;"><strong>PHP {{ number_format($b['vatable_sales'], 2) }}</strong></td>
            </tr>

            @if($b['senior_applied'])
            <tr>
                <td>VAT-Exempt Sales (Senior / PWD Net)</td>
                <td style="text-align: right;">PHP {{ number_format($b['senior_net'], 2) }}</td>
            </tr>
            <tr style="border-bottom: 2px solid #023e8a;">
                <td>Amount Payable by Senior / PWD</td>
                <td style="text-align: right;">PHP {{ number_format($b['senior_pays'], 2) }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <table width="100%" style="background: #023e8a; color: white; border-radius: 8px; padding: 12px; margin-top: 15px;">
        <tr>
            <td style="font-size: 14px; font-weight: bold; color: white;">GRAND TOTAL</td>
            <td style="text-align: right; font-size: 18px; font-weight: bold; color: #fbbf24;">PHP {{ number_format($b['total'], 2) }}</td>
        </tr>
    </table>

    <div class="footer-note">
        This is a system-generated invoice for your verified reservation.<br>
        Thank you for choosing Otirasor Beach and Resort!
    </div>

</div>

</body>
</html>