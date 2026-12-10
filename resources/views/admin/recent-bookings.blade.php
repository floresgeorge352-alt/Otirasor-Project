<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Recent Bookings - Otirasor Beach and Resort</title>

    @vite(['resources/js/app.js'])

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #333;
        }

        nav {
            background: #023e8a;
            color: white;
            padding: 18px 35px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            position: relative;
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            font-size: 14px;
        }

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

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back-button {
            display: inline-block;

            background: #0077b6;
            color: white;

            text-decoration: none;

            padding: 10px 16px;

            border-radius: 6px;

            margin-bottom: 20px;
            font-weight: bold;
        }

        .back-button:hover {
            background: #023e8a;
        }

        h1 {
            color: #023e8a;
            margin-bottom: 8px;
        }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow-x: auto;

            box-shadow:
                0 2px 8px rgba(0, 0, 0, 0.07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #023e8a;
            color: white;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
        }

        .pending {
            color: #fd7e14;
            font-weight: bold;
        }

        .confirmed {
            color: #198754;
            font-weight: bold;
        }

        .rejected {
            color: #dc3545;
            font-weight: bold;
        }

        .cancelled {
            color: #6c757d;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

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

        footer {
            background: #023e8a;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media (max-width: 700px) {

            nav {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            th,
            td {
                white-space: nowrap;
            }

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

    <div class="logo">
        Otirasor Beach and Resort - Admin
    </div>

    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>

        <a href="{{ route('admin.chat.index') }}">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-recent-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-recent-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>
    </div>

</nav>


<div class="container">


    <a
        href="/admin/booking-information"
        class="back-button"
    >
        ← Back to Booking Information
    </a>


    <h1>
        Recent Bookings
    </h1>


    <p class="description">
        View the latest customer reservations recorded in the system.
    </p>


    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Guest</th>

                    <th>Contact</th>

                    <th>Guests</th>

                    <th>Accommodation</th>

                    <th>Check In</th>

                    <th>Check Out</th>

                    <th>Payment</th>

                    <th>Status</th>

                </tr>

            </thead>


            <tbody>

                @forelse ($recentBookings as $booking)

                    <tr>

                        <td>
                            {{ $booking->guest_name }}
                        </td>

                        <td>
                            {{ $booking->contact_number }}
                        </td>

                        <td>
                            {{ $booking->number_of_guests }}
                        </td>

                        <td>
                            {{ $booking->accommodations }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}
                        </td>

                        <td>
                            {{ $booking->payment_method }}
                        </td>

                        <td>

                            @if ($booking->status === 'Pending')

                                <span class="pending">
                                    Pending
                                </span>

                            @elseif ($booking->status === 'Confirmed')

                                <span class="confirmed">
                                    Confirmed
                                </span>

                            @elseif ($booking->status === 'Rejected')

                                <span class="rejected">
                                    Rejected
                                </span>

                            @elseif ($booking->status === 'Cancelled')

                                <span class="cancelled">
                                    Cancelled
                                </span>

                            @else

                                {{ $booking->status }}

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="empty"
                        >
                            No recent bookings found.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


</div>


<footer>

    <p>
        &copy; 2026 Otirasor Beach and Resort.
        All Rights Reserved.
    </p>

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

                const chatBadge = document.getElementById('admin-recent-chat-badge');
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

                const bookingBadge = document.getElementById('admin-recent-booking-badge');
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