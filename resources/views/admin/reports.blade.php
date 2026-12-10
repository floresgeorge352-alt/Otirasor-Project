<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reports - Otirasor Beach and Resort</title>

    @vite(['resources/js/app.js'])

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f6f8fb;
            color: #1f2937;
        }

        nav {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand-text { display: flex; flex-direction: column; }
        .brand-title { color: #023e8a; font-size: 18px; font-weight: bold; }
        .brand-subtitle { color: #6b7280; font-size: 12px; margin-top: 2px; }

        .nav-links { display: flex; align-items: center; gap: 8px; }

        .nav-links a,
        .logout-btn {
            border: none;
            background: transparent;
            color: #374151;
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: Arial, sans-serif;
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .nav-links a:hover,
        .logout-btn:hover { background: #eff6ff; color: #0077b6; }

        .notification-badge {
            background: #e63946;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
            margin-left: 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
        }
        .chat-badge { background: #0284c7; }

        .container { max-width: 1320px; margin: 32px auto; padding: 0 20px; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 { color: #023e8a; font-size: 28px; margin-bottom: 7px; }
        .page-header p { color: #6b7280; font-size: 14px; }

        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e5e7eb;
            color: #374151;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
            border: none;
            cursor: pointer;
        }

        .back-btn:hover { background: #d1d5db; }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        a.summary-card,
        a.payment-box {
            color: inherit;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        a.summary-card:hover,
        a.payment-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.07);
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .blue-icon { background: #eff6ff; }
        .green-icon { background: #ecfdf3; }
        .orange-icon { background: #fff7ed; }
        .gray-icon { background: #f3f4f6; }
        .red-icon { background: #fef2f2; }
        .purple-icon { background: #f5f3ff; }

        .summary-content { min-width: 0; }

        .summary-label {
            color: #6b7280;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 5px;
        }

        .summary-number { color: #023e8a; font-size: 28px; font-weight: bold; }

        .reports-layout {
            display: grid;
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 25px;
            align-items: start;
        }

        .reports-left,
        .reports-right { min-width: 0; }

        .section {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .section-header {
            padding: 19px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .section-header h2 { color: #023e8a; font-size: 18px; }
        .section-description { color: #6b7280; font-size: 12px; margin-top: 4px; }
        .section-body { padding: 20px; }

        .payment-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 15px;
        }

        .payment-box {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .payment-icon {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            background: #eff6ff;
            flex-shrink: 0;
        }

        .payment-content h3 { color: #374151; font-size: 15px; margin-bottom: 4px; }
        .payment-number { color: #023e8a; font-size: 25px; font-weight: bold; }
        .payment-content p { color: #9ca3af; font-size: 12px; margin-top: 3px; }

        .report-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
            padding: 15px 20px 0;
        }

        .report-search-input {
            flex: 1;
            min-width: 200px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            outline: none;
        }

        .report-search-input:focus {
            border-color: #0077b6;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
        }

        .btn-export-excel,
        .btn-export-pdf {
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-export-excel { background: #10b981; }
        .btn-export-excel:hover { background: #059669; }
        .btn-export-pdf { background: #ef4444; }
        .btn-export-pdf:hover { background: #dc2626; }

        .table-scroll { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; min-width: 700px; }

        th {
            background: #f8fafc;
            color: #374151;
            padding: 13px 15px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #eef0f3;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:hover { background: #f8fbff; }
        tbody tr:last-child td { border-bottom: none; }

        .booking-id-link { color: #0077b6; font-weight: bold; text-decoration: none; }
        .booking-id-link:hover { text-decoration: underline; }
        .guest-name { font-weight: bold; color: #111827; }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending { background: #fff7ed; color: #c2410c; }
        .confirmed { background: #ecfdf3; color: #15803d; }
        .rejected { background: #fef2f2; color: #b91c1c; }
        .cancelled { background: #f3f4f6; color: #4b5563; }
        .completed { background: #d1e7dd; color: #0f5132; }

        .pagination-wrapper {
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .empty { text-align: center; padding: 40px 20px; color: #6b7280; }

        .clear-filter {
            display: inline-block;
            background: #eff6ff;
            color: #0077b6;
            text-decoration: none;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .clear-filter:hover { background: #dbeafe; }

        /* 🔔 3-MINUTE FLOATING TOAST CARDS CONTAINER */
        #floating-toast-container {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 999999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 380px;
            width: 90%;
            pointer-events: none;
        }

        .toast-card-3min {
            pointer-events: auto;
            background: #ffffff;
            border-left: 6px solid #0077b6;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 12px 35px rgba(0, 119, 182, 0.25);
            border: 1px solid #cbd5e1;
            border-left-width: 6px;
            animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .toast-card-3min:hover { transform: translateY(-3px); box-shadow: 0 16px 40px rgba(0, 119, 182, 0.35); }
        .toast-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .toast-title { font-weight: 800; font-size: 14px; color: #023e8a; }
        .toast-close-btn { background: #f1f5f9; border: none; color: #64748b; font-weight: bold; font-size: 14px; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .toast-body { font-size: 13px; color: #1e293b; line-height: 1.45; }
        .toast-guest-name { font-weight: 700; color: #0f172a; }
        .toast-action { margin-top: 10px; font-size: 12px; font-weight: 700; color: #0077b6; display: flex; align-items: center; gap: 4px; }
        .toast-timer-bar { position: absolute; bottom: 0; left: 0; height: 4px; background: #0077b6; border-bottom-left-radius: 16px; width: 100%; animation: shrinkBar 180s linear forwards; }

        @keyframes slideInRight { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shrinkBar { from { width: 100%; } to { width: 0%; } }

        footer { text-align: center; color: #9ca3af; font-size: 12px; padding: 25px 20px; }

        @media (max-width: 1000px) {
            .reports-layout { grid-template-columns: 1fr; }
        }

        @media (max-width: 850px) {
            nav { padding: 13px 18px; flex-direction: column; align-items: stretch; }
            .brand { justify-content: center; }
            .nav-links { justify-content: center; flex-wrap: wrap; }
            .summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 600px) {
            .container { margin: 22px auto; padding: 0 12px; }
            .page-header { flex-direction: column; }
            .page-header h1 { font-size: 24px; }
            .back-btn { width: 100%; }
            .summary-grid, .payment-grid { grid-template-columns: 1fr; }
            .section-header { align-items: flex-start; flex-direction: column; }
            #floating-toast-container { right: 5vw; left: 5vw; width: 90vw; }
        }
    </style>
</head>

<body>

<div id="floating-toast-container"></div>

@php
    $unreadChatCount = \App\Models\Message::where('sender_type', 'customer')->where('is_read', false)->count();
    $pendingBookingsCount = \App\Models\Booking::where('status', 'Pending')->count();
@endphp

<nav>
    <div class="brand">
        <img
            src="{{ asset('images/otirasor-logo.png') }}?v={{ filemtime(public_path('images/otirasor-logo.png')) }}"
            alt="Otirasor Beach and Resort Logo"
        >

        <div class="brand-text">
            <div class="brand-title">Otirasor Beach and Resort</div>
            <div class="brand-subtitle">Admin Panel</div>
        </div>
    </div>

    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>
        
        <!-- 💬 LIVE CHAT WITH UNREAD BADGE -->
        <a href="{{ route('admin.chat.index') }}">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-reports-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <!-- 📋 BOOKINGS WITH UNREAD BADGE -->
        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-reports-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>

        <a href="/admin/notifications">🔔 Notifications</a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">

    <div class="page-header">
        <div>
            <h1>📊 Reports</h1>
            <p>Booking and payment summary for Otirasor Beach and Resort.</p>
        </div>

        <a href="/admin/management" class="back-btn">← Management</a>
    </div>

    <!-- BOOKING SUMMARY CARDS -->
    <div class="summary-grid">

        <a href="{{ url('/admin/reports') }}?details=all" class="summary-card">
            <div class="summary-icon blue-icon">📋</div>
            <div class="summary-content">
                <div class="summary-label">Total Bookings</div>
                <div class="summary-number">{{ $totalBookings }}</div>
            </div>
        </a>

        <a href="{{ url('/admin/bookings') }}?filter=confirmed" class="summary-card">
            <div class="summary-icon green-icon">✅</div>
            <div class="summary-content">
                <div class="summary-label">Confirmed</div>
                <div class="summary-number">{{ $confirmedBookings }}</div>
            </div>
        </a>

        <a href="{{ url('/admin/bookings') }}?filter=pending" class="summary-card">
            <div class="summary-icon orange-icon">⏳</div>
            <div class="summary-content">
                <div class="summary-label">Pending</div>
                <div class="summary-number">{{ $pendingBookings }}</div>
            </div>
        </a>

        <a href="{{ url('/admin/bookings') }}?filter=cancelled" class="summary-card">
            <div class="summary-icon gray-icon">🚫</div>
            <div class="summary-content">
                <div class="summary-label">Cancelled</div>
                <div class="summary-number">{{ $cancelledBookings }}</div>
            </div>
        </a>

        <a href="{{ url('/admin/bookings') }}?filter=rejected" class="summary-card">
            <div class="summary-icon red-icon">❌</div>
            <div class="summary-content">
                <div class="summary-label">Rejected</div>
                <div class="summary-number">{{ $rejectedBookings }}</div>
            </div>
        </a>

        <a href="{{ url('/admin/reports') }}?details=guests" class="summary-card">
            <div class="summary-icon purple-icon">👥</div>
            <div class="summary-content">
                <div class="summary-label">Total Guests</div>
                <div class="summary-number">{{ $totalGuests }}</div>
            </div>
        </a>

    </div>

    <div class="reports-layout">

        <!-- LEFT: PAYMENT SUMMARY -->
        <div class="reports-left">
            <div class="section">
                <div class="section-header">
                    <div>
                        <h2>💳 Payment Summary</h2>
                        <div class="section-description">
                            Select a payment method to view its payments.
                        </div>
                    </div>
                </div>

                <div class="section-body">
                    <div class="payment-grid">

                        <a href="{{ url('/admin/payments') }}" class="payment-box">
                            <div class="payment-icon">📱</div>
                            <div class="payment-content">
                                <h3>GCash</h3>
                                <div class="payment-number">{{ $gcashBookings }}</div>
                                <p>Bookings — click to view payments</p>
                            </div>
                        </a>

                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: DETAILS OR RECENT BOOKINGS -->
        <div class="reports-right">

            @if($detailTitle)
                <div class="section" id="report-details">

                    <div class="section-header">
                        <div>
                            <h2>📑 {{ $detailTitle }}</h2>
                            <div class="section-description">
                                {{ $detailBookings->total() }} booking record(s) found.
                            </div>
                        </div>

                        <div style="display: flex; gap: 8px; align-items: center;">
                            <a href="{{ route('admin.bookings.export-csv') }}" class="btn-export-excel">📊 Export Excel</a>
                            <a href="{{ route('admin.bookings.export-pdf') }}" class="btn-export-pdf">📄 Export PDF</a>
                        </div>
                    </div>

                    <form method="GET" action="{{ url('/admin/reports') }}" class="report-controls">
                        @if($paymentMethod) <input type="hidden" name="payment_method" value="{{ $paymentMethod }}"> @endif
                        @if($details) <input type="hidden" name="details" value="{{ $details }}"> @endif

                        <input type="search" name="search" class="report-search-input" value="{{ $search }}" placeholder="🔎 Search guest name, booking ID, contact number, or room..." autocomplete="off">
                        <button type="submit" class="back-btn" style="background: #023e8a; color: white;">Search</button>
                        @if($search)
                            <a href="{{ url('/admin/reports') }}?{{ $paymentMethod ? 'payment_method='.$paymentMethod : ($details ? 'details='.$details : '') }}" class="clear-filter">Clear</a>
                        @endif
                    </form>

                    @if($detailBookings->count() > 0)
                        <div class="table-scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Guest</th>
                                        <th>Guests</th>
                                        <th>Accommodation</th>
                                        <th>Check-in</th>
                                        <th>Check-out</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($detailBookings as $booking)
                                        <tr>
                                            <td>
                                                <a class="booking-id-link" href="{{ url('/admin/bookings') }}?booking_id={{ $booking->id }}">
                                                    #{{ $booking->id }}
                                                </a>
                                            </td>
                                            <td><span class="guest-name">{{ $booking->guest_name }}</span></td>
                                            <td>{{ $booking->number_of_guests }}</td>
                                            <td>{{ $booking->accommodations }}</td>
                                            <td>{{ $booking->check_in }}</td>
                                            <td>{{ $booking->check_out }}</td>
                                            <td>{{ $booking->payment_method ?: 'N/A' }}</td>
                                            <td>
                                                <span class="status {{ strtolower($booking->status) }}">
                                                    {{ $booking->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="pagination-wrapper">
                            {{ $detailBookings->links() }}
                        </div>
                    @else
                        <div class="empty">
                            <div class="empty-title">No matching bookings found.</div>
                        </div>
                    @endif
                </div>
            @else
                <div class="section">
                    <div class="section-header">
                        <div>
                            <h2>📋 Recent Bookings</h2>
                            <div class="section-description">
                                Latest reservations recorded in the system.
                                Click a Booking ID to open that booking.
                            </div>
                        </div>
                    </div>

                    @if($recentBookings->count() > 0)
                        <div class="table-scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Guest</th>
                                        <th>Guests</th>
                                        <th>Accommodation</th>
                                        <th>Check-in</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($recentBookings as $booking)
                                        <tr>
                                            <td>
                                                <a class="booking-id-link" href="{{ url('/admin/bookings') }}?booking_id={{ $booking->id }}">
                                                    #{{ $booking->id }}
                                                </a>
                                            </td>
                                            <td><span class="guest-name">{{ $booking->guest_name }}</span></td>
                                            <td>👥 {{ $booking->number_of_guests }}</td>
                                            <td>{{ $booking->accommodations }}</td>
                                            <td>{{ $booking->check_in }}</td>
                                            <td>
                                                <span class="status {{ strtolower($booking->status) }}">
                                                    {{ $booking->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty">
                            <div class="empty-title">No bookings available yet.</div>
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>

</div>

<footer>
    © 2026 Otirasor Beach and Resort. All Rights Reserved.
</footer>

<!-- 🔔 AUDIO CHIME & 3-MINUTE FLOATING TOAST NOTIFICATION CARD SCRIPT -->
<script>
    function playChime() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, ctx.currentTime);
            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.15);

            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.6);

            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.6);
        } catch(e) {
            console.log('Audio error:', e);
        }
    }

    function show3MinBookingToast(guestName, bookingId) {
        const container = document.getElementById('floating-toast-container');
        if (!container) return;

        const card = document.createElement('div');
        card.className = 'toast-card-3min';
        
        card.innerHTML = `
            <div class="toast-header">
                <div class="toast-title">🆕 New Booking Received!</div>
                <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.toast-card-3min').remove();">✕</button>
            </div>
            <div class="toast-body">
                <span class="toast-guest-name">${guestName}</span> has just submitted a new booking request!
            </div>
            <div class="toast-action">
                <span>Click to view booking details</span> →
            </div>
            <div class="toast-timer-bar"></div>
        `;

        card.addEventListener('click', function() {
            window.location.href = `/admin/bookings?booking_id=${bookingId}`;
        });

        container.appendChild(card);
        playChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000);
    }

    function show3MinChatToast(senderName, textMessage, userId) {
        const container = document.getElementById('floating-toast-container');
        if (!container) return;

        const card = document.createElement('div');
        card.className = 'toast-card-3min';
        card.style.borderLeftColor = '#0284c7';

        card.innerHTML = `
            <div class="toast-header">
                <div class="toast-title" style="color: #023e8a;">💬 New Live Chat Message!</div>
                <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.toast-card-3min').remove();">✕</button>
            </div>
            <div class="toast-body">
                <span class="toast-guest-name">${senderName}</span>: "${textMessage}"
            </div>
            <div class="toast-action" style="color: #0284c7;">
                <span>Click to open Live Chat</span> →
            </div>
            <div class="toast-timer-bar" style="background: #0284c7;"></div>
        `;

        card.addEventListener('click', function() {
            window.location.href = `/admin/chat?user_id=${userId}`;
        });

        container.appendChild(card);
        playChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000);
    }

    let knownUnreadChatCount = {{ $unreadChatCount }};
    let knownPendingBookingCount = {{ $pendingBookingsCount }};

    function checkAdminLiveEvents() {
        // 1. Live Chat Unread & Toast Poller
        fetch('/admin/chat/messages/unread-check', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => {
                if (data && data.unread_count > knownUnreadChatCount) {
                    const latest = data.latest_message;
                    const senderName = latest ? (latest.sender ? latest.sender.name : 'Customer') : 'Customer';
                    const text = latest ? (latest.message || 'Sent an attachment') : 'Sent a message';
                    const userId = latest ? latest.user_id : '';

                    show3MinChatToast(senderName, text, userId);
                }

                knownUnreadChatCount = data ? data.unread_count : knownUnreadChatCount;

                const chatBadge = document.getElementById('admin-reports-chat-badge');
                if (chatBadge) {
                    chatBadge.textContent = knownUnreadChatCount;
                    chatBadge.style.display = knownUnreadChatCount > 0 ? 'inline-flex' : 'none';
                }
            })
            .catch(err => console.log('Chat check error:', err));

        // 2. New Booking Unread & Toast Poller
        fetch('/admin/bookings?filter=pending', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');
                const newPendingCount = newDoc.querySelectorAll('.booking').length;

                if (newPendingCount > knownPendingBookingCount) {
                    const firstBooking = newDoc.querySelector('.booking');
                    if (firstBooking) {
                        const nameEl = firstBooking.querySelector('.guest-info h2');
                        const guestName = nameEl ? nameEl.textContent.trim() : 'New Guest';
                        const bookingId = firstBooking.dataset.bookingId || '';
                        
                        show3MinBookingToast(guestName, bookingId);
                    }
                }

                knownPendingBookingCount = newPendingCount;

                const bookingBadge = document.getElementById('admin-reports-booking-badge');
                if (bookingBadge) {
                    bookingBadge.textContent = knownPendingBookingCount;
                    bookingBadge.style.display = knownPendingBookingCount > 0 ? 'inline-flex' : 'none';
                }
            })
            .catch(err => console.log('Booking check error:', err));
    }

    document.addEventListener('DOMContentLoaded', function() {
        setInterval(checkAdminLiveEvents, 3000);
    });
</script>

</body>

</html>