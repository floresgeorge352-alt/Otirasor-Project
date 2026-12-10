<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Otirasor Beach and Resort</title>

    @vite(['resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; background: #f5f8fc; color: #263746; min-height: 100vh; }
        a { text-decoration: none; }

        nav { background: #023e8a; min-height: 76px; padding: 0 5%; display: flex; justify-content: space-between; align-items: center; gap: 20px; color: white; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12); position: sticky; top: 0; z-index: 100; }
        .brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .brand-logo { width: 58px; height: 58px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .brand-logo img { width: 100%; height: 100%; object-fit: contain; display: block; filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.18)); }
        .brand-text { color: white; min-width: 0; }
        .brand-title { font-size: 18px; font-weight: 700; line-height: 1.2; }
        .brand-subtitle { font-size: 11px; opacity: 0.8; margin-top: 4px; }
        .nav-links { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; justify-content: flex-end; }
        nav a { color: white; padding: 10px 12px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s ease; position: relative; }
        nav a:hover { background: rgba(255, 255, 255, 0.13); }
        .notification-link { position: relative; }
        .notification-badge { position: absolute; top: 1px; right: 0; min-width: 18px; height: 18px; padding: 0 5px; background: #e63946; color: white; border-radius: 999px; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; line-height: 1; }
        .chat-badge { background: #0284c7; color: white; }
        .logout-btn { background: none; border: none; color: white; padding: 10px 12px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: Arial, Helvetica, sans-serif; transition: 0.2s ease; }
        .logout-btn:hover { background: rgba(255, 255, 255, 0.13); }

        .container { max-width: 1180px; margin: 34px auto; padding: 0 22px 45px; }
        .welcome { background: white; padding: 28px 30px; border-radius: 14px; margin-bottom: 30px; border: 1px solid #e3eaf1; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.055); border-left: 5px solid #0077b6; }
        .welcome h1 { color: #023e8a; font-size: 27px; line-height: 1.3; margin-bottom: 8px; }
        .welcome p { color: #687887; font-size: 14px; line-height: 1.6; }

        .live-stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 30px; }
        
        .stat-card { background: white; border: 1px solid #e3eaf1; border-radius: 14px; padding: 20px; text-align: center; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045); text-decoration: none; display: block; transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease; cursor: pointer; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08); border-color: #0077b6; }
        .stat-card h3 { color: #687887; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .stat-card .number { color: #023e8a; font-size: 28px; font-weight: 800; }

        .section { margin-bottom: 30px; }
        .section-heading { margin-bottom: 17px; }
        .section-title { color: #023e8a; font-size: 21px; font-weight: 700; margin-bottom: 5px; }
        .section-description { color: #7a8793; font-size: 13px; line-height: 1.5; }

        .main-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .main-card { background: white; border: 1px solid #e1e9f0; border-radius: 14px; padding: 21px; min-height: 115px; display: flex; align-items: center; gap: 16px; color: #263746; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045); transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease; position: relative; }
        .main-card:hover { transform: translateY(-3px); border-color: #0077b6; box-shadow: 0 8px 22px rgba(0, 0, 0, 0.085); }
        .card-icon { width: 52px; height: 52px; flex-shrink: 0; background: #edf7fd; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 25px; }
        .card-content { flex: 1; min-width: 0; }
        .card-content h3 { color: #023e8a; font-size: 17px; font-weight: 700; margin-bottom: 6px; }
        .card-content p { color: #71808e; font-size: 13px; line-height: 1.5; }
        .card-arrow { color: #0077b6; font-size: 21px; font-weight: 700; flex-shrink: 0; }

        .recent-card { background: white; border: 1px solid #e1e9f0; border-radius: 14px; padding: 22px; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045); }
        .recent-header { display: flex; align-items: center; justify-content: space-between; gap: 15px; margin-bottom: 10px; }
        .recent-header h3 { color: #023e8a; font-size: 19px; font-weight: 700; }
        .view-all { color: #0077b6; font-size: 13px; font-weight: 700; white-space: nowrap; }
        .view-all:hover { text-decoration: underline; }
        .booking-row { display: flex; align-items: center; justify-content: space-between; gap: 15px; padding: 15px 8px; border-bottom: 1px solid #edf1f5; color: inherit; transition: background 0.2s ease, padding 0.2s ease; }
        .booking-row:hover { background: #f7fbfe; padding-left: 14px; padding-right: 14px; }
        .booking-row:last-child { border-bottom: none; }
        .booking-info { min-width: 0; flex: 1; }
        .booking-name { color: #263746; font-size: 14px; font-weight: 700; margin-bottom: 4px; }
        .booking-details { color: #8a96a1; font-size: 11px; line-height: 1.4; }
        .status { flex-shrink: 0; padding: 5px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; }
        .status-confirmed { background: #e6f7ef; color: #147a4b; }
        .status-pending { background: #fff4d8; color: #a36a00; }
        .status-rejected, .status-cancelled { background: #ffe8ec; color: #b52d43; }
        .booking-arrow { color: #0077b6; font-size: 20px; font-weight: 700; flex-shrink: 0; }
        .empty-bookings { text-align: center; padding: 28px 15px; color: #8995a0; font-size: 13px; }

        /* 🔒 SECURITY PASSWORD VERIFICATION MODAL */
        .security-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.65);
            z-index: 999999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .security-modal-box {
            background: #ffffff;
            width: 90%;
            max-width: 440px;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            position: relative;
            border: 1px solid #cbd5e1;
        }

        .security-modal-close {
            position: absolute;
            top: 15px;
            right: 18px;
            background: none;
            border: none;
            font-size: 24px;
            color: #64748b;
            cursor: pointer;
            font-weight: bold;
        }

        .security-modal-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .security-lock-icon {
            width: 55px;
            height: 55px;
            background: #e0f2fe;
            color: #023e8a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 12px;
        }

        .security-modal-header h3 {
            color: #023e8a;
            font-size: 20px;
            margin-bottom: 6px;
        }

        .security-modal-header p {
            color: #64748b;
            font-size: 13px;
        }

        .security-modal-box label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 6px;
        }

        .security-modal-box input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 99px;
            font-size: 14px;
            outline: none;
            margin-bottom: 12px;
        }

        .security-modal-box input[type="password"]:focus {
            border-color: #023e8a;
            box-shadow: 0 0 0 3px rgba(2, 62, 138, 0.1);
        }

        .security-error-text {
            color: #dc2626;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .security-btn-group {
            display: flex;
            gap: 10px;
        }

        .btn-verify-security {
            flex: 1;
            background: #023e8a;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-verify-security:hover {
            background: #0077b6;
        }

        .btn-cancel-security {
            background: #f1f5f9;
            color: #475569;
            padding: 12px 18px;
            border: 1px solid #cbd5e1;
            border-radius: 99px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        /* 🔔 3-MINUTE FLOATING TOAST NOTIFICATION CARD CONTAINER */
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
            border: 1px solid #e2e8f0;
            border-left-width: 6px;
            animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .toast-card-3min:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(0, 119, 182, 0.35);
        }

        .toast-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .toast-title {
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 800;
            font-size: 14px;
            color: #023e8a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .toast-close-btn {
            background: #f1f5f9;
            border: none;
            color: #64748b;
            font-weight: bold;
            font-size: 14px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toast-body {
            font-size: 13px;
            color: #1e293b;
            line-height: 1.45;
        }

        .toast-guest-name {
            font-weight: 700;
            color: #0f172a;
        }

        .toast-action {
            margin-top: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #0077b6;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .toast-timer-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background: #0077b6;
            border-bottom-left-radius: 16px;
            width: 100%;
            animation: shrinkBar 180s linear forwards;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes shrinkBar {
            from { width: 100%; }
            to { width: 0%; }
        }

        footer { background: #023e8a; color: white; text-align: center; padding: 18px; margin-top: 40px; }
        footer p { font-size: 12px; opacity: 0.9; }

        @media (max-width: 850px) {
            nav { padding: 12px 20px; flex-wrap: wrap; }
            .nav-links { width: 100%; justify-content: center; }
            .main-grid { grid-template-columns: 1fr; }
            .live-stats-grid { grid-template-columns: repeat(2, 1fr); }
            #floating-toast-container { right: 5vw; left: 5vw; width: 90vw; }
        }
        @media (max-width: 600px) {
            .container { margin-top: 22px; padding: 0 15px 35px; }
            .brand-title { font-size: 16px; }
            .brand-subtitle { font-size: 10px; }
            .brand-logo { width: 50px; height: 50px; }
            .welcome { padding: 22px; }
            .welcome h1 { font-size: 22px; }
            .main-card { padding: 18px; min-height: 105px; }
            .booking-row { align-items: flex-start; }
            .status { margin-top: 2px; }
            .live-stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<!-- 🔔 FLOATING TOAST CARDS CONTAINER (BOTTOM RIGHT) -->
<div id="floating-toast-container"></div>

@php
    $unreadChatsCount = \App\Models\Message::where('sender_type', 'customer')->where('is_read', false)->count();
@endphp

<nav>
    <div class="brand">
        <div class="brand-logo">
            <img src="{{ asset('images/otirasor-logo.png') }}?v={{ file_exists(public_path('images/otirasor-logo.png')) ? filemtime(public_path('images/otirasor-logo.png')) : time() }}" alt="Otirasor Beach and Resort Logo">
        </div>
        <div class="brand-text">
            <div class="brand-title">Otirasor Beach and Resort</div>
            <div class="brand-subtitle">Administration Portal</div>
        </div>
    </div>

    <div class="nav-links">
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        
        <!-- 💬 LIVE CHAT WITH UNREAD BADGE -->
        <a href="{{ route('admin.chat.index') }}" style="position: relative;">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-dashboard-chat-badge" style="display: {{ $unreadChatsCount > 0 ? 'flex' : 'none' }};">
                {{ $unreadChatsCount }}
            </span>
        </a>

        <a href="/admin/bookings" style="position: relative; display: inline-flex; align-items: center;">
            📋 Bookings
            @if(($pendingBookings ?? 0) > 0)
                <span style="background: #e63946; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; margin-left: 5px;">{{ $pendingBookings }}</span>
            @endif
        </a>

        <a href="/admin/notifications" class="notification-link">
            🔔 Notifications
            @if (($unreadNotificationsCount ?? 0) > 0)
                <span class="notification-badge">{{ $unreadNotificationsCount }}</span>
            @endif
        </a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">

    <div class="welcome">
        <h1>Welcome back, Otirasor Admin! 👋</h1>
        <p>Manage reservations, accommodations, room availability and resort operations from one place.</p>
    </div>

    <!-- 6 CARDS (3 Columns x 2 Rows) - UNIFORM CLEAN CARDS -->
    <div class="live-stats-grid">
        <a href="/admin/bookings" class="stat-card">
            <h3>Total Bookings</h3>
            <div class="number" id="total-bookings">{{ $totalBookings }}</div>
        </a>
        <a href="/admin/bookings?filter=pending" class="stat-card">
            <h3>Pending</h3>
            <div class="number" id="pending-count">{{ $pendingBookings }}</div>
        </a>
        <a href="/admin/bookings?filter=confirmed" class="stat-card">
            <h3>Confirmed</h3>
            <div class="number" id="confirmed-count">{{ $confirmedBookings }}</div>
        </a>
        <div class="stat-card" style="cursor: default;">
            <h3>Total Guests</h3>
            <div class="number" id="total-guests">{{ $totalGuests }}</div>
        </div>
        <a href="/admin/bookings?filter=refund_pending" class="stat-card">
            <h3>Pending Refunds</h3>
            <div class="number">{{ $pendingRefundsCount ?? 0 }}</div>
        </a>
        <a href="/admin/bookings?filter=pending_cancellation" class="stat-card">
            <h3>Pending Cancellations</h3>
            <div class="number">{{ $pendingCancellationsCount ?? 0 }}</div>
        </a>
    </div>

    <div class="section">
        <div class="section-heading">
            <h2 class="section-title">Resort Management</h2>
            <p class="section-description">Select a section below to manage resort operations.</p>
        </div>

        <div class="main-grid">
            <!-- 📷 FRONT DESK ATTENDANCE KIOSK SCANNER CARD (CLEAN CARD STYLE) -->
            <a href="{{ route('admin.kiosk') }}" class="main-card">
                <div class="card-icon">📷</div>
                <div class="card-content">
                    <h3>Attendance QR Kiosk</h3>
                    <p>Open Front Desk QR camera scanner station to record employee Time In & Time Out.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <!-- LIVE SUPPORT CHAT CARD FOR ADMIN -->
            <a href="{{ route('admin.chat.index') }}" class="main-card">
                <div class="card-icon">💬</div>
                <div class="card-content">
                    <h3>Live Support Chat</h3>
                    <p>Chat directly with resort guests and reply to booking inquiries in real-time.</p>
                </div>
                <div class="card-arrow">→</div>
                @if($unreadChatsCount > 0)
                    <span style="position: absolute; top: 15px; right: 15px; background: #0284c7; color: white; font-size: 11px; font-weight: bold; padding: 3px 9px; border-radius: 10px;">{{ $unreadChatsCount }} New</span>
                @endif
            </a>

            <a href="/admin/room-status" class="main-card">
                <div class="card-icon">🏨</div>
                <div class="card-content">
                    <h3>Room Status</h3>
                    <p>View room availability, reservations and occupancy.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="/admin/management" class="main-card">
                <div class="card-icon">⚙️</div>
                <div class="card-content">
                    <h3>Management</h3>
                    <p>Manage accommodations, reports and resort operations.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="{{ route('admin.employees.index') }}" class="main-card">
                <div class="card-icon">👥</div>
                <div class="card-content">
                    <h3>Employees</h3>
                    <p>Manage employee accounts and employee information.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="/admin/attendance" class="main-card">
                <div class="card-icon">🕒</div>
                <div class="card-content">
                    <h3>Attendance</h3>
                    <p>View employee time-in, time-out and attendance records.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="/admin/booking-information" class="main-card">
                <div class="card-icon">📋</div>
                <div class="card-content">
                    <h3>Booking Information</h3>
                    <p>View booking summaries, guests and reservation details.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="{{ route('admin.analytics') }}" class="main-card">
                <div class="card-icon">📊</div>
                <div class="card-content">
                    <h3>View Analytics</h3>
                    <p>See booking trends and status distribution charts.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="{{ route('admin.payments') }}" class="main-card">
                <div class="card-icon">💰</div>
                <div class="card-content">
                    <h3>Payment Tracking</h3>
                    <p>View and verify GCash payments and track resort revenue.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="{{ route('admin.reviews') }}" class="main-card">
                <div class="card-icon">⭐</div>
                <div class="card-content">
                    <h3>Guest Reviews</h3>
                    <p>View guest feedback, ratings, and comments.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="/admin/promotions" class="main-card">
                <div class="card-icon">🎟️</div>
                <div class="card-content">
                    <h3>Promotions</h3>
                    <p>Create and manage promo codes for discounts.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <a href="{{ route('admin.transactions') }}" class="main-card">
                <div class="card-icon">💸</div>
                <div class="card-content">
                    <h3>Transaction Records</h3>
                    <p>View all payments, refunds, and net income (with CSV export).</p>
                </div>
                <div class="card-arrow">→</div>
                
                @if(($pendingRefundsCount ?? 0) > 0)
                    <span style="position: absolute; top: 15px; right: 15px; background: #ef4444; color: white; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                        {{ $pendingRefundsCount }} Refund
                    </span>
                @endif
                @if(($pendingCancellationsCount ?? 0) > 0)
                    <span style="position: absolute; top: 15px; right: 120px; background: #f97316; color: white; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                        {{ $pendingCancellationsCount }} Cancel
                    </span>
                @endif
            </a>

            <!-- REFUND HISTORY CARD -->
            <a href="{{ route('admin.refunds.history') }}" class="main-card">
                <div class="card-icon">📜</div>
                <div class="card-content">
                    <h3>Refund History</h3>
                    <p>View all successfully processed refunds with proofs and references.</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <!-- AUDIT LOGS CARD (LOCKED WITH PASSWORD FOR SECURITY) -->
            <button type="button" class="main-card" onclick="openDashboardSecurityModal('{{ route('admin.audit-logs') }}')" style="width: 100%; border: 1px solid #e1e9f0; text-align: left; cursor: pointer; font-family: inherit; border-left: 4px solid #023e8a;">
                <div class="card-icon" style="background: #e0f2fe;">🔒</div>
                <div class="card-content">
                    <h3>Audit Logs</h3>
                    <p>Track all admin actions, approvals, and rejections for security.</p>
                </div>
                <div class="card-arrow">→</div>
            </button>
        </div>
    </div>

    <div class="section">
        <div class="recent-card">
            <div class="recent-header">
                <h3>📅 Recent Bookings</h3>
                <a href="/admin/recent-bookings" class="view-all">View All →</a>
            </div>

            @forelse($recentBookings as $booking)
                <a href="/admin/bookings?booking_id={{ $booking->id }}" class="booking-row">
                    <div class="booking-info">
                        <div class="booking-name">{{ $booking->guest_name }}</div>
                        <div class="booking-details">Booking #{{ $booking->id }} • Check-in: {{ $booking->check_in }}</div>
                    </div>

                    @php
                        $statusClass = match ($booking->status) {
                            'Confirmed' => 'status-confirmed',
                            'Pending' => 'status-pending',
                            'Rejected' => 'status-rejected',
                            'Cancelled' => 'status-cancelled',
                            default => 'status-pending',
                        };
                    @endphp

                    <span class="status {{ $statusClass }}">{{ $booking->status }}</span>
                    <span class="booking-arrow">→</span>
                </a>
            @empty
                <div class="empty-bookings">📭 No recent bookings found.</div>
            @endforelse
        </div>
    </div>

</div>

<!-- 🔒 SECURITY PASSWORD VERIFICATION MODAL -->
<div id="dashboardSecurityModal" class="security-modal-overlay">
    <div class="security-modal-box">
        <button type="button" class="security-modal-close" onclick="closeDashboardSecurityModal()">&times;</button>
        <div class="security-modal-header">
            <div class="security-lock-icon">🔒</div>
            <h3>Security Re-Authentication</h3>
            <p>Enter your Admin password to open Audit Logs.</p>
        </div>
        
        <form id="dashboardSecurityAuthForm" onsubmit="verifyDashboardAdminPassword(event)">
            <div style="margin-bottom: 15px;">
                <label for="dashboard_admin_password">Admin Password</label>
                <input type="password" id="dashboard_admin_password" name="password" placeholder="Enter Admin Password..." required autocomplete="current-password">
                <div id="dashboardSecurityError" class="security-error-text" style="display: none;"></div>
            </div>

            <div class="security-btn-group">
                <button type="submit" id="dashboardSecuritySubmitBtn" class="btn-verify-security">Unlock Audit Logs →</button>
                <button type="button" class="btn-cancel-security" onclick="closeDashboardSecurityModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<footer>
    <p>&copy; 2026 Otirasor Beach and Resort. All Rights Reserved.</p>
</footer>

<script>
    let pendingTargetUrl = '/admin/audit-logs';

    function openDashboardSecurityModal(targetUrl = '/admin/audit-logs') {
        pendingTargetUrl = targetUrl;
        document.getElementById('dashboardSecurityModal').style.display = 'flex';
        document.getElementById('dashboard_admin_password').value = '';
        document.getElementById('dashboardSecurityError').style.display = 'none';
        setTimeout(() => document.getElementById('dashboard_admin_password').focus(), 100);
    }

    function closeDashboardSecurityModal() {
        document.getElementById('dashboardSecurityModal').style.display = 'none';
    }

    function verifyDashboardAdminPassword(event) {
        event.preventDefault();
        const password = document.getElementById('dashboard_admin_password').value;
        const errorDiv = document.getElementById('dashboardSecurityError');
        const submitBtn = document.getElementById('dashboardSecuritySubmitBtn');

        submitBtn.textContent = 'Verifying...';
        submitBtn.disabled = true;
        errorDiv.style.display = 'none';

        fetch('/admin/verify-security-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ password: password })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = pendingTargetUrl;
            } else {
                errorDiv.textContent = data.message || 'Incorrect password. Access denied.';
                errorDiv.style.display = 'block';
                submitBtn.textContent = 'Unlock Audit Logs →';
                submitBtn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            errorDiv.textContent = 'Verification error. Please try again.';
            errorDiv.style.display = 'block';
            submitBtn.textContent = 'Unlock Audit Logs →';
            submitBtn.disabled = false;
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDashboardSecurityModal();
    });
</script>

<!-- 🔔 AUDIO CHIME & 3-MINUTE FLOATING TOAST NOTIFICATION CARD SCRIPT -->
<script>
    function playBookingChime() {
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
        playBookingChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000); // 3 minutes = 180,000ms
    }

    // 💬 REAL-TIME 3-MINUTE CHAT TOAST CARD FOR ADMIN DASHBOARD
    function show3MinAdminChatToast(senderName, textMessage, userId) {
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
        playBookingChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000);
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.Echo) {
            console.warn('Echo is not loaded.');
            return;
        }

        const userId = {{ auth()->id() }};
        const badge = document.querySelector('.notification-badge');
        const notificationLink = document.querySelector('.notification-link');

        window.Echo.private(`App.Models.User.${userId}`)
            .notification((notification) => {
                console.log('New notification:', notification);

                if (badge) {
                    const currentCount = parseInt(badge.textContent.trim()) || 0;
                    badge.textContent = currentCount + 1;
                    badge.style.display = 'flex';
                } else if (notificationLink) {
                    const newBadge = document.createElement('span');
                    newBadge.className = 'notification-badge';
                    newBadge.textContent = '1';
                    notificationLink.appendChild(newBadge);
                }

                if (notification.type === 'attendance_correction') {
                    alert(notification.message);
                    setTimeout(() => { window.location.reload(); }, 500);
                }

                if (window.showToast) {
                    const redirectUrl = notification.booking_id 
                        ? `/admin/bookings?booking_id=${notification.booking_id}` 
                        : '/admin/notifications';

                    window.showToast(
                        'New Notification',
                        notification.message || 'You have a new notification.',
                        'info',
                        redirectUrl
                    );
                }
            });

        window.Echo.private('admin.dashboard')
            .listen('.stats.updated', (e) => {
                console.log('Dashboard Stats Updated:', e.stats);

                if (document.getElementById('pending-count')) {
                    document.getElementById('pending-count').textContent = e.stats.pendingBookings;
                }
                if (document.getElementById('confirmed-count')) {
                    document.getElementById('confirmed-count').textContent = e.stats.confirmedBookings;
                }
                if (document.getElementById('total-bookings')) {
                    document.getElementById('total-bookings').textContent = e.stats.totalBookings;
                }
                if (document.getElementById('total-guests')) {
                    document.getElementById('total-guests').textContent = e.stats.totalGuests;
                }
            });
    });
</script>

{{-- 🚀 SMART LIVE AUTO-SYNC SCRIPT FOR ADMIN DASHBOARD (Every 3 seconds) --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let existingBookingRows = new Set(
            Array.from(document.querySelectorAll('.booking-row')).map(el => {
                const match = el.getAttribute('href')?.match(/booking_id=(\d+)/);
                return match ? match[1] : null;
            }).filter(Boolean)
        );

        let knownUnreadChatCount = {{ $unreadChatsCount }};

        function checkAdminChatLive() {
            fetch('/admin/chat/messages/unread-check', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(data => {
                    if (data && data.unread_count > knownUnreadChatCount) {
                        const latest = data.latest_message;
                        const senderName = latest ? (latest.sender ? latest.sender.name : 'Customer') : 'Customer';
                        const text = latest ? (latest.message || 'Sent an attachment') : 'Sent a message';
                        const userId = latest ? latest.user_id : '';

                        show3MinAdminChatToast(senderName, text, userId);
                    }

                    knownUnreadChatCount = data ? data.unread_count : knownUnreadChatCount;

                    const badge = document.getElementById('admin-dashboard-chat-badge');
                    if (badge) {
                        badge.textContent = knownUnreadChatCount;
                        badge.style.display = knownUnreadChatCount > 0 ? 'flex' : 'none';
                    }
                })
                .catch(err => console.log('Chat check error:', err));
        }

        setInterval(function () {
            // 🚀 LIVE CHAT UNREAD CHECK & 3-MINUTE FLOATING TOAST CARDS
            checkAdminChatLive();

            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                const newRows = Array.from(newDoc.querySelectorAll('.booking-row'));
                newRows.forEach(el => {
                    const match = el.getAttribute('href')?.match(/booking_id=(\d+)/);
                    const id = match ? match[1] : null;
                    if (id && !existingBookingRows.has(id)) {
                        existingBookingRows.add(id);
                        const nameEl = el.querySelector('.booking-name');
                        const guestName = nameEl ? nameEl.textContent.trim() : 'New Guest';
                        
                        show3MinBookingToast(guestName, id);
                    }
                });

                const newStats = newDoc.querySelector('.live-stats-grid');
                const currentStats = document.querySelector('.live-stats-grid');
                if (newStats && currentStats && newStats.innerHTML !== currentStats.innerHTML) {
                    currentStats.innerHTML = newStats.innerHTML;
                }

                const newRecent = newDoc.querySelector('.recent-card');
                const currentRecent = document.querySelector('.recent-card');
                if (newRecent && currentRecent && newRecent.innerHTML !== currentRecent.innerHTML) {
                    currentRecent.innerHTML = newRecent.innerHTML;
                }
            })
            .catch(err => console.log('Admin Dashboard live sync error:', err));
        }, 3000);
    });
</script>

</body>
</html>