<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking #{{ $booking->id }} - Otirasor Beach and Resort</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #0077b6; --primary-dark: #023e8a; --primary-light: #00b4d8;
            --bg: #f5f8fc; --text: #243b4a; --muted: #6c7a86; --border: #dce8ed;
            --white: #fff; --shadow: 0 10px 30px rgba(0, 0, 0, 0.05); --radius: 20px;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        h1, h2, h3, h4 { font-family: 'Montserrat', sans-serif; font-weight: 800; }
        [hidden] { display: none !important; }

        nav {
            background: rgba(0, 119, 182, 0.95); backdrop-filter: blur(10px);
            padding: 15px 6%; display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); position: sticky; top: 0; z-index: 100;
        }
        .nav-brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 18px; font-weight: 800; }
        .nav-brand img { width: 45px; height: 45px; object-fit: contain; border-radius: 50%; background: white; padding: 2px; }
        nav .nav-links { display: flex; align-items: center; gap: 20px; }
        nav a { color: white; text-decoration: none; font-size: 14px; font-weight: 500; transition: 0.3s; }
        nav a:hover { color: #dff8ff; transform: translateY(-2px); }

        .container { width: 800px; max-width: 92%; margin: 40px auto; }

        .confirmation-card {
            background: var(--white); border: 1px solid var(--border); border-radius: var(--radius);
            padding: 40px; box-shadow: var(--shadow); text-align: center; margin-bottom: 25px;
        }
        .status-icon {
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 40px;
            margin: 0 auto 20px; border: 3px solid; transition: 0.4s;
        }
        .status-icon.pending { background: #fff4d8; border-color: #e0a900; }
        .status-icon.success { background: #e6f7ef; border-color: #147a4b; }
        .status-icon.danger { background: #ffe8ec; border-color: #b52d43; }
        .confirmation-card h1 { color: var(--primary-dark); font-size: 28px; margin-bottom: 10px; }
        .confirmation-card p { color: var(--muted); font-size: 14px; }
        .booking-ref { font-weight: 700; color: var(--primary); font-size: 16px; margin-top: 10px; }

        .live-indicator {
            display: inline-flex; align-items: center; gap: 8px; margin-top: 16px;
            font-size: 12px; color: var(--muted); background: #f1f6fa; padding: 6px 14px; border-radius: 20px;
        }
        .live-dot { width: 8px; height: 8px; border-radius: 50%; background: #e0a900; animation: pulse 1.4s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: .35; transform: scale(.7); } }

        .details-card {
            background: var(--white); border: 1px solid var(--border); border-radius: var(--radius);
            padding: 30px; box-shadow: var(--shadow); margin-bottom: 25px;
        }
        .details-card h2 {
            color: var(--primary-dark); font-size: 18px; margin-bottom: 15px;
            border-bottom: 1px solid #edf1f5; padding-bottom: 15px;
        }
        .detail-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px dashed #edf1f5; font-size: 14px;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: var(--muted); }
        .detail-value { font-weight: 600; color: var(--text); text-align: right; }

        .badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
        .badge.pending { color: #a36a00; background: #fff4d8; }
        .badge.success { color: #147a4b; background: #e6f7ef; }
        .badge.danger { color: #b52d43; background: #ffe8ec; }

        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .summary-table th {
            text-align: left; padding: 10px 0; color: var(--primary-dark); font-size: 13px;
            text-transform: uppercase; border-bottom: 2px solid var(--primary);
        }
        .summary-table td { padding: 12px 0; border-bottom: 1px dashed #edf1f5; font-size: 14px; color: var(--text); }
        .summary-table td:last-child { text-align: right; font-weight: 600; }
        .summary-table .subtotal-row td {
            background: #f8fbfd; font-weight: 700; color: var(--primary-dark);
            padding: 15px 10px; border-bottom: none;
        }
        .summary-table .info-row td { color: var(--muted); font-size: 13px; }
        .grand-total-box {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white; padding: 20px 25px; border-radius: 12px;
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 20px; box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
        }
        .grand-total-box span:first-child { font-size: 18px; font-weight: 800; font-family: 'Montserrat', sans-serif; }
        .grand-total-box span:last-child { font-size: 28px; font-weight: 800; font-family: 'Montserrat', sans-serif; }

        .notice {
            border: 1px solid; border-left-width: 5px; border-radius: 12px;
            padding: 17px 18px; font-size: 13px; line-height: 1.7; margin-bottom: 25px;
        }
        .notice.pending { background: #fff8e6; border-color: #f0d58a; border-left-color: #e0a900; color: #725600; }
        .notice.success { background: #eafaf2; border-color: #a8e0c2; border-left-color: #147a4b; color: #0f5c38; }
        .notice.danger { background: #fff0f2; border-color: #f2b8c2; border-left-color: #b52d43; color: #8a1f31; }

        .flash { padding: 12px 18px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; font-weight: 600; }
        .flash.ok { background: #e6f7ef; color: #147a4b; border: 1px solid #a8e0c2; }
        .flash.err { background: #ffe8ec; color: #b52d43; border: 1px solid #f2b8c2; }
        .action-card {
            background: #fff7ed; border: 1px solid #fed7aa; border-left: 5px solid #ea580c;
            border-radius: var(--radius); padding: 28px; box-shadow: var(--shadow); margin-bottom: 25px;
        }
        .action-card h2 { color: #c2410c; font-size: 18px; margin-bottom: 6px; }
        .action-card > p { color: #9a3412; font-size: 13px; margin-bottom: 16px; }
        .resubmit-box { background: #ffffff; border: 1px solid #fed7aa; border-radius: 12px; padding: 18px; margin-bottom: 14px; }
        .resubmit-box:last-child { margin-bottom: 0; }
        .resubmit-box h3 { font-size: 15px; color: var(--primary-dark); margin-bottom: 8px; }
        .reject-reason { background: #fff0f2; border: 1px solid #f2b8c2; color: #8a1f31; border-radius: 8px; padding: 10px 12px; font-size: 13px; margin-bottom: 12px; }
        .resubmit-box label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin: 10px 0 4px; }
        .resubmit-box input[type="text"], .resubmit-box input[type="file"] {
            width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px; font: 14px 'Poppins', sans-serif; background: #fff;
        }
        .resubmit-box .btn { margin-top: 14px; width: 100%; justify-content: center; }

        .receipt-card {
            background: var(--white); border: 1px solid var(--border); border-radius: var(--radius);
            padding: 35px; box-shadow: var(--shadow); margin-bottom: 25px;
            animation: slideIn .6s ease;
        }
        @keyframes slideIn { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        .receipt-head { text-align: center; border-bottom: 2px solid var(--primary); padding-bottom: 20px; margin-bottom: 20px; }
        .receipt-head img { width: 60px; height: 60px; object-fit: contain; margin-bottom: 8px; }
        .receipt-head h2 { color: var(--primary-dark); font-size: 20px; border: 0; padding: 0; margin: 0; }
        .receipt-head .receipt-title { font-size: 12px; letter-spacing: 3px; color: var(--muted); margin-top: 4px; font-weight: 600; }
        .receipt-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 20px; font-size: 13px; margin-bottom: 20px; }
        .receipt-meta div { display: flex; justify-content: space-between; border-bottom: 1px dashed #edf1f5; padding: 6px 0; }
        .receipt-meta span:first-child { color: var(--muted); }
        .receipt-meta span:last-child { font-weight: 600; text-align: right; }
        .receipt-total {
            display: flex; justify-content: space-between; align-items: center;
            border-top: 2px solid var(--primary); padding-top: 14px; margin-top: 8px;
            font-family: 'Montserrat', sans-serif; font-weight: 800; color: var(--primary-dark);
        }
        .receipt-total span:last-child { font-size: 24px; }
        .receipt-paid-stamp {
            display: inline-block; border: 3px solid #147a4b; color: #147a4b; border-radius: 8px;
            padding: 4px 16px; font: 800 16px 'Montserrat', sans-serif; letter-spacing: 3px;
            transform: rotate(-6deg); margin-top: 18px;
        }
        .receipt-foot { text-align: center; font-size: 12px; color: var(--muted); margin-top: 20px; line-height: 1.7; }
        .receipt-actions { display: flex; gap: 12px; justify-content: center; margin-top: 22px; flex-wrap: wrap; }

        .action-buttons { display: flex; gap: 15px; justify-content: center; margin-top: 30px; flex-wrap: wrap; }
        .btn {
            padding: 14px 30px; border: 0; border-radius: 10px; font: 700 14px 'Poppins', sans-serif;
            cursor: pointer; text-decoration: none; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary { background: var(--primary); color: white; box-shadow: 0 4px 15px rgba(0, 119, 182, 0.3); }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .btn-secondary { background: #edf1f5; color: var(--primary-dark); border: 1px solid var(--border); }
        .btn-secondary:hover { background: #dce8ed; transform: translateY(-2px); }

        footer { text-align: center; padding: 25px; background: var(--primary-dark); color: rgba(255, 255, 255, 0.8); font-size: 13px; margin-top: 40px; }

        @media (max-width: 600px) {
            nav { padding: 15px 20px; flex-direction: column; gap: 15px; }
            .confirmation-card { padding: 30px 20px; }
            .details-card, .receipt-card, .action-card { padding: 20px; }
            .grand-total-box span:last-child { font-size: 22px; }
            .receipt-meta { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
        }

        @media print {
            body { background: #fff; }
            nav, footer, .no-print { display: none !important; }
            .container { width: 100%; max-width: 100%; margin: 0; }
            .receipt-card { box-shadow: none; border: 0; padding: 0; animation: none; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

@php
    $b = $booking->breakdown;
    $subtotal = $b['subtotal'];
    $grandTotal = $b['total'];
    $receiptNumber = $booking->receipt_number ?: 'ER-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
    $isConfirmed = $booking->status === 'Confirmed';
    $isPending = $booking->status === 'Pending';

    $paymentRejected = $isPending && $booking->payment_method === 'GCash' && $booking->payment_status === 'Rejected';
    $rejectedSeniors = $isPending
        ? collect($booking->senior_entries ?? [])->filter(fn($e) => ($e['status'] ?? null) === 'Rejected')
        : collect();
    $actionNeeded = $paymentRejected || $rejectedSeniors->isNotEmpty();
@endphp

<nav>
    <div class="nav-brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        Otirasor Beach and Resort
    </div>
    <div class="nav-links">
        <a href="/">Home</a>
        <a href="/dashboard">Dashboard</a>
        <a href="/my-bookings">My Bookings</a>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="flash ok no-print">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash err no-print">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="flash err no-print">{{ $errors->first() }}</div>
    @endif

    <div class="confirmation-card no-print">
        <div class="status-icon pending" id="status-icon">⏳</div>
        <h1 id="status-title">Booking Submitted Successfully!</h1>
        <p id="status-message">Thank you for choosing Otirasor Beach and Resort. Your booking is now pending for admin approval.</p>
        <div class="booking-ref">Booking Reference #{{ $booking->id }}</div>
        <div class="live-indicator" id="live-indicator" @if(!$isPending) hidden @endif>
            <span class="live-dot"></span> Automatically checking for updates
        </div>
    </div>

    {{-- ⚠️ ACTION NEEDED: RE-UPLOAD NG TAMANG PROOF --}}
    @if($actionNeeded)
        <div class="action-card no-print" id="action-card">
            <h2>⚠️ Action Needed: Please Resend Your Proof</h2>
            <p>Your booking cannot be approved until the correct proof is submitted. Please re-upload below.</p>

            @if($paymentRejected)
                <div class="resubmit-box">
                    <h3>💳 GCash Payment Proof</h3>
                    @if($booking->payment_rejection_reason)
                        <div class="reject-reason"><strong>Reason:</strong> {{ $booking->payment_rejection_reason }}</div>
                    @endif
                    <form method="POST" action="/my-bookings/{{ $booking->id }}/resubmit-payment" enctype="multipart/form-data">
                        @csrf
                        <label for="gcash_reference">GCash Reference Number</label>
                        <input type="text" id="gcash_reference" name="gcash_reference" value="{{ old('gcash_reference', $booking->gcash_reference) }}" required>

                        <label for="gcash_proof">New GCash Payment Screenshot</label>
                        <input type="file" id="gcash_proof" name="gcash_proof" accept=".jpg,.jpeg,.png" required>

                        <button type="submit" class="btn btn-primary">📤 Re-upload Payment Proof</button>
                    </form>
                </div>
            @endif

            @foreach($rejectedSeniors as $n => $entry)
                <div class="resubmit-box">
                    <h3>🧓 Senior / PWD #{{ $n + 1 }} ID</h3>
                    @if(!empty($entry['rejection_reason']))
                        <div class="reject-reason"><strong>Reason:</strong> {{ $entry['rejection_reason'] }}</div>
                    @endif
                    <form method="POST" action="/my-bookings/{{ $booking->id }}/resubmit-senior/{{ $n }}" enctype="multipart/form-data">
                        @csrf
                        <label for="senior_id_{{ $n }}">ID Number</label>
                        <input type="text" id="senior_id_{{ $n }}" name="senior_id" value="{{ old('senior_id', $entry['id'] ?? '') }}" required>

                        <label for="senior_proof_{{ $n }}">New ID Photo</label>
                        <input type="file" id="senior_proof_{{ $n }}" name="senior_proof" accept=".jpg,.jpeg,.png" required>

                        <button type="submit" class="btn btn-primary">📤 Re-upload ID #{{ $n + 1 }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    <div class="details-card no-print">
        <h2>📅 Stay Details</h2>

        <div class="detail-row">
            <span class="detail-label">Guest Name</span>
            <span class="detail-value">{{ $booking->guest_name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Contact Number</span>
            <span class="detail-value">{{ $booking->contact_number }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Check-in Date</span>
            <span class="detail-value">{{ \Carbon\Carbon::parse($booking->check_in)->format('F d, Y') }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Check-out Date</span>
            <span class="detail-value">{{ \Carbon\Carbon::parse($booking->check_out)->format('F d, Y') }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Total Guests</span>
            <span class="detail-value">{{ $booking->number_of_adults }} Adults, {{ $booking->number_of_kids }} Kids</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Payment Method</span>
            <span class="detail-value">{{ $booking->payment_method }}</span>
        </div>
        @if($booking->gcash_reference)
            <div class="detail-row">
                <span class="detail-label">GCash Reference</span>
                <span class="detail-value">{{ $booking->gcash_reference }}</span>
            </div>
        @endif
        <div class="detail-row">
            <span class="detail-label">Payment Status</span>
            <span class="detail-value" id="payment-status">{{ $booking->payment_status }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Booking Status</span>
            <span class="detail-value"><span class="badge pending" id="status-badge">{{ $booking->status }}</span></span>
        </div>
    </div>

    <div class="details-card no-print">
        <h2>📝 Booking Summary</h2>

        <table class="summary-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($accommodationBreakdown as $acc)
                    <tr>
                        <td>🏠 {{ $acc['name'] }}</td>
                        <td>₱{{ number_format($acc['price'], 2) }}</td>
                    </tr>
                @endforeach

                @if($beachEntranceTotal > 0)
                    <tr>
                        <td>🌊 Beach Entrance ({{ $booking->number_of_adults }} Adults, {{ $booking->number_of_kids }} Kids)</td>
                        <td>₱{{ number_format($beachEntranceTotal, 2) }}</td>
                    </tr>
                @endif

                @if($poolTotal > 0)
                    <tr>
                        <td>🏊 Swimming Pool ({{ $booking->pool_adults }} Adults, {{ $booking->pool_kids }} Kids)</td>
                        <td>₱{{ number_format($poolTotal, 2) }}</td>
                    </tr>
                @endif

                <tr class="subtotal-row">
                    <td>Subtotal</td>
                    <td>₱{{ number_format($subtotal, 2) }}</td>
                </tr>

                @if($b['senior_applied'])
                    <tr style="color: #16a34a;">
                        <td>🧑‍🦳 Senior / PWD ({{ $b['senior_count'] }} guest, VAT-exempt + 20% off) @if($booking->senior_pwd_id) [ID: {{ $booking->senior_pwd_id }}] @endif</td>
                        <td>- ₱{{ number_format($b['senior_benefit'], 2) }}</td>
                    </tr>
                @endif

                @if($b['promo'] > 0)
                    <tr style="color: #e63946;">
                        <td>🎟️ Promo Code ({{ $booking->promo_code }})</td>
                        <td>- ₱{{ number_format($b['promo'], 2) }}</td>
                    </tr>
                @endif

                @if($b['reward'] > 0)
                    <tr style="color: #e63946;">
                        <td>⭐ Reward Points Discount</td>
                        <td>- ₱{{ number_format($b['reward'], 2) }}</td>
                    </tr>
                @endif

                <tr class="info-row">
                    <td>VATable Sales</td>
                    <td>₱{{ number_format($b['vatable_sales'], 2) }}</td>
                </tr>

                @if($b['senior_applied'])
                    <tr class="info-row">
                        <td>VAT-Exempt Sales (Senior / PWD)</td>
                        <td>₱{{ number_format($b['vat_exempt_sales'], 2) }}</td>
                    </tr>
                @endif

                <tr class="info-row">
                    <td>VAT (12% included)</td>
                    <td>₱{{ number_format($b['vat'], 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="grand-total-box">
            <span>Grand Total</span>
            <span>₱{{ number_format($grandTotal, 2) }}</span>
        </div>
    </div>

    <div class="notice pending no-print" id="notice">
        <strong id="notice-title">⏳ Waiting for Manager Approval</strong><br>
        <span id="notice-text">Your booking is not yet confirmed. Please wait for the manager to review and approve your reservation. This page updates automatically.</span>
    </div>

    <div class="receipt-card" id="receipt-card" @if(!$isConfirmed) hidden @endif>
        <div class="receipt-head">
            <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
            <h2>Otirasor Beach and Resort</h2>
            <div class="receipt-title">ELECTRONIC RECEIPT</div>
        </div>

        <div class="receipt-meta">
            <div><span>Receipt No.</span><span id="receipt-number">{{ $receiptNumber }}</span></div>
            <div><span>Booking Ref.</span><span>#{{ $booking->id }}</span></div>
            <div><span>Date Issued</span><span id="receipt-date">{{ $isConfirmed ? optional($booking->updated_at)->format('F d, Y h:i A') : '' }}</span></div>
            <div><span>Guest Name</span><span>{{ $booking->guest_name }}</span></div>
            <div><span>Check-in</span><span>{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</span></div>
            <div><span>Check-out</span><span>{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</span></div>
            <div><span>Guests</span><span>{{ $booking->number_of_adults }} Adults, {{ $booking->number_of_kids }} Kids</span></div>
            <div><span>Payment Method</span><span>{{ $booking->payment_method }}</span></div>
            @if($booking->gcash_reference)
                <div><span>GCash Ref.</span><span>{{ $booking->gcash_reference }}</span></div>
            @endif
        </div>

        <table class="summary-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($accommodationBreakdown as $acc)
                    <tr>
                        <td>{{ $acc['name'] }}</td>
                        <td>₱{{ number_format($acc['price'], 2) }}</td>
                    </tr>
                @endforeach

                @if($beachEntranceTotal > 0)
                    <tr>
                        <td>Beach Entrance ({{ $booking->number_of_adults }} Adults, {{ $booking->number_of_kids }} Kids)</td>
                        <td>₱{{ number_format($beachEntranceTotal, 2) }}</td>
                    </tr>
                @endif

                @if($poolTotal > 0)
                    <tr>
                        <td>Swimming Pool ({{ $booking->pool_adults }} Adults, {{ $booking->pool_kids }} Kids)</td>
                        <td>₱{{ number_format($poolTotal, 2) }}</td>
                    </tr>
                @endif

                <tr class="subtotal-row">
                    <td>Subtotal</td>
                    <td>₱{{ number_format($subtotal, 2) }}</td>
                </tr>

                @if($b['senior_applied'])
                    <tr>
                        <td>Senior / PWD ({{ $b['senior_count'] }} guest, VAT-exempt + 20% off)</td>
                        <td>- ₱{{ number_format($b['senior_benefit'], 2) }}</td>
                    </tr>
                @endif

                @if($b['promo'] > 0)
                    <tr>
                        <td>Promo Code ({{ $booking->promo_code }})</td>
                        <td>- ₱{{ number_format($b['promo'], 2) }}</td>
                    </tr>
                @endif

                @if($b['reward'] > 0)
                    <tr>
                        <td>Reward Points Discount</td>
                        <td>- ₱{{ number_format($b['reward'], 2) }}</td>
                    </tr>
                @endif

                <tr class="info-row">
                    <td>VATable Sales</td>
                    <td>₱{{ number_format($b['vatable_sales'], 2) }}</td>
                </tr>

                @if($b['senior_applied'])
                    <tr class="info-row">
                        <td>VAT-Exempt Sales (Senior / PWD)</td>
                        <td>₱{{ number_format($b['vat_exempt_sales'], 2) }}</td>
                    </tr>
                @endif

                <tr class="info-row">
                    <td>VAT (12% included)</td>
                    <td>₱{{ number_format($b['vat'], 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="receipt-total">
            <span>TOTAL</span>
            <span>₱{{ number_format($grandTotal, 2) }}</span>
        </div>

        <div style="text-align: center;">
            <span class="receipt-paid-stamp">CONFIRMED</span>
        </div>

        <div class="receipt-foot">
            Thank you for choosing Otirasor Beach and Resort.<br>
            This is a system-generated electronic receipt. Please present it upon check-in.
        </div>

        <div class="receipt-actions no-print">
            <button type="button" class="btn btn-secondary" onclick="window.print()">🖨️ Print Receipt</button>
            <a href="/my-bookings/{{ $booking->id }}/receipt" class="btn btn-primary">⬇️ Download PDF</a>
        </div>
    </div>

    <div class="action-buttons no-print">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">🏠 Back to Dashboard</a>
        <a href="/my-bookings" class="btn btn-primary">📋 View My Bookings</a>
    </div>

</div>

<footer>
    &copy; {{ date('Y') }} Otirasor Beach and Resort. All Rights Reserved.
</footer>

<script>
(function () {
    const STATUS_URL = @json(route('booking.status', $booking->id));
    const POLL_MS = 3000;

    let ACTION_NEEDED = @json($actionNeeded);
    let REJECTED_SENIORS_COUNT = @json($rejectedSeniors->count());

    const STATES = {
        'Pending': {
            tone: 'pending', icon: '⏳', badge: 'Pending',
            title: 'Booking Submitted Successfully!',
            message: 'Thank you for choosing Otirasor Beach and Resort. Your booking is now pending for admin approval.',
            noticeTitle: '⏳ Waiting for Manager Approval',
            noticeText: 'Your booking is not yet confirmed. Please wait for the manager to review and approve your reservation. This page updates automatically.'
        },
        'Confirmed': {
            tone: 'success', icon: '✅', badge: 'Confirmed',
            title: 'Booking Confirmed!',
            message: 'Great news! Your reservation has been approved. We look forward to welcoming you to Otirasor Beach and Resort.',
            noticeTitle: '✅ Reservation Confirmed',
            noticeText: 'Your electronic receipt is now available below. Please present it upon check-in.'
        },
        'Rejected': {
            tone: 'danger', icon: '❌', badge: 'Rejected',
            title: 'Booking Not Approved',
            message: 'We are sorry, but your booking could not be approved at this time.',
            noticeTitle: '❌ Booking Rejected',
            noticeText: 'Please contact the resort or submit a new booking with different dates.'
        },
        'Cancelled': {
            tone: 'danger', icon: '🚫', badge: 'Cancelled',
            title: 'Booking Cancelled',
            message: 'This booking has been cancelled.',
            noticeTitle: '🚫 Booking Cancelled',
            noticeText: 'If this is a mistake, please contact the resort.'
        }
    };

    const el = {
        icon: document.getElementById('status-icon'),
        title: document.getElementById('status-title'),
        message: document.getElementById('status-message'),
        badge: document.getElementById('status-badge'),
        payment: document.getElementById('payment-status'),
        notice: document.getElementById('notice'),
        noticeTitle: document.getElementById('notice-title'),
        noticeText: document.getElementById('notice-text'),
        live: document.getElementById('live-indicator'),
        receipt: document.getElementById('receipt-card'),
        receiptNumber: document.getElementById('receipt-number'),
        receiptDate: document.getElementById('receipt-date')
    };

    let timer = null;
    let current = @json($booking->status);
    let currentPayment = @json($booking->payment_status);

    function setTone(node, base, tone) {
        node.className = base + ' ' + tone;
    }

    function apply(data) {
        const state = STATES[data.status] || {
            tone: 'danger', icon: 'ℹ️', badge: data.status,
            title: 'Booking ' + data.status,
            message: 'The status of your booking is now "' + data.status + '".',
            noticeTitle: 'Status: ' + data.status,
            noticeText: 'Please check My Bookings for more details.'
        };

        el.icon.textContent = state.icon;
        setTone(el.icon, 'status-icon', state.tone);
        el.title.textContent = state.title;

        if (data.status === 'Rejected' && data.rejection_reason) {
            el.message.textContent = state.message + ' Reason: ' + data.rejection_reason;
        } else {
            el.message.textContent = state.message;
        }

        el.badge.textContent = state.badge;
        setTone(el.badge, 'badge', state.tone);

        if (data.payment_status) {
            el.payment.textContent = data.payment_status;
            currentPayment = data.payment_status;
        }

        el.noticeTitle.textContent = state.noticeTitle;
        el.noticeText.textContent = state.noticeText;
        setTone(el.notice, 'notice', state.tone);
        el.notice.classList.add('no-print');

        if (data.status === 'Pending' && (data.action_needed || ACTION_NEEDED)) {
            el.icon.textContent = '⚠️';
            el.title.textContent = 'Action Needed';
            el.message.textContent = 'One or more of your proofs were rejected. Please re-upload the correct proof below.';
            el.noticeTitle.textContent = '⚠️ Waiting for Your Corrected Proof';
            el.noticeText.textContent = 'Your booking will be reviewed again after you re-upload the correct proof.';
            setTone(el.notice, 'notice', 'danger');
            el.notice.classList.add('no-print');
        }

        el.live.hidden = data.status !== 'Pending';

        const confirmed = data.status === 'Confirmed';
        el.receipt.hidden = !confirmed;

        if (confirmed) {
            if (data.receipt_number) el.receiptNumber.textContent = data.receipt_number;
            if (data.updated_at) el.receiptDate.textContent = data.updated_at;
            if (current !== 'Confirmed') {
                el.receipt.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        current = data.status;
    }

    async function check() {
        try {
            const res = await fetch(STATUS_URL + '?t=' + Date.now(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!res.ok) {
                console.warn('Status check failed:', res.status);
                return;
            }

            const data = await res.json();

            // ✅ REAL-TIME RELOAD: Kapag may na-reject o na-resubmit na proof
            if (
                (typeof data.action_needed !== 'undefined' && data.action_needed !== ACTION_NEEDED) ||
                (typeof data.rejected_seniors_count !== 'undefined' && data.rejected_seniors_count !== REJECTED_SENIORS_COUNT)
            ) {
                console.log('Action needed or rejected seniors count changed! Reloading page live...');
                window.location.reload();
                return;
            }

            if (data.status !== current || (data.payment_status && data.payment_status !== currentPayment)) {
                apply(data);
            }

            if (data.status !== 'Pending') stop();
        } catch (e) {
            console.warn('Status check error:', e);
        }
    }

    function start() {
        if (timer) return;
        timer = setInterval(check, POLL_MS);
    }

    function stop() {
        clearInterval(timer);
        timer = null;
    }

    apply({
        status: current,
        payment_status: currentPayment,
        rejection_reason: @json($booking->rejection_reason),
        receipt_number: @json($receiptNumber),
        updated_at: @json($isConfirmed ? optional($booking->updated_at)->format('F d, Y h:i A') : null)
    });

    if (current === 'Pending') {
        start();
        check();
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden && timer) check();
        });
    }
})();
</script>

</body>
</html>