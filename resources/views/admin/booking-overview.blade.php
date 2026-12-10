<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        Booking Overview - Otirasor Beach and Resort
    </title>

    @vite(['resources/js/app.js'])

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f5f8fc;

            color: #263746;

            min-height: 100vh;
        }


        a {
            text-decoration: none;
        }


        /* =====================================================
           NAVBAR
        ===================================================== */

        nav {
            background: #023e8a;

            min-height: 76px;

            padding: 0 5%;

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            color: white;

            box-shadow:
                0 3px 12px
                rgba(0, 0, 0, 0.12);

            position: sticky;

            top: 0;

            z-index: 100;
        }


        .brand {
            display: flex;

            align-items: center;

            gap: 12px;

            min-width: 0;
        }


        .brand-logo {
            width: 58px;

            height: 58px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;
        }


        .brand-logo img {
            width: 100%;

            height: 100%;

            object-fit: contain;

            display: block;

            filter:
                drop-shadow(
                    0 2px 4px
                    rgba(0, 0, 0, 0.18)
                );
        }


        .brand-text {
            color: white;

            min-width: 0;
        }


        .brand-title {
            font-size: 18px;

            font-weight: 700;

            line-height: 1.2;
        }


        .brand-subtitle {
            font-size: 11px;

            opacity: 0.8;

            margin-top: 4px;
        }


        .nav-links {
            display: flex;

            align-items: center;

            gap: 5px;

            flex-wrap: wrap;

            justify-content: flex-end;
        }


        nav a {
            color: white;

            padding: 10px 12px;

            border-radius: 8px;

            font-size: 14px;

            font-weight: 600;

            transition: 0.2s ease;
            position: relative;
            display: inline-flex;
            align-items: center;
        }


        nav a:hover {
            background:
                rgba(255, 255, 255, 0.13);
        }


        .notification-link {
            position: relative;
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


        .logout-btn {
            background: none;

            border: none;

            color: white;

            padding: 10px 12px;

            border-radius: 8px;

            font-size: 14px;

            font-weight: 600;

            cursor: pointer;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            transition: 0.2s ease;
        }


        .logout-btn:hover {
            background:
                rgba(255, 255, 255, 0.13);
        }


        /* =====================================================
           MAIN CONTAINER
        ===================================================== */

        .container {
            max-width: 1180px;

            margin: 34px auto;

            padding:
                0 22px 45px;
        }


        /* =====================================================
           PAGE HEADER
        ===================================================== */

        .page-header {
            background: white;

            padding:
                28px 30px;

            border-radius: 14px;

            margin-bottom: 25px;

            border:
                1px solid #e3eaf1;

            border-left:
                5px solid #0077b6;

            box-shadow:
                0 3px 12px
                rgba(0, 0, 0, 0.055);
        }


        .page-header h1 {
            color: #023e8a;

            font-size: 27px;

            line-height: 1.3;

            margin-bottom: 8px;
        }


        .page-header p {
            color: #687887;

            font-size: 14px;

            line-height: 1.6;
        }


        /* =====================================================
           SUMMARY GRID
        ===================================================== */

        .cards {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 17px;

            margin-bottom: 28px;
        }


        /* =====================================================
           CLICKABLE CARD
        ===================================================== */

        .card {
            background: white;

            border:
                1px solid #e1e9f0;

            border-radius: 14px;

            padding: 22px;

            min-height: 165px;

            box-shadow:
                0 3px 12px
                rgba(0, 0, 0, 0.045);

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                border-color 0.2s ease;

            position: relative;

            overflow: hidden;

            display: block;

            color: inherit;
        }


        .card::before {
            content: "";

            position: absolute;

            left: 0;

            top: 0;

            width: 4px;

            height: 100%;

            background: #0077b6;
        }


        .card:hover {
            transform:
                translateY(-3px);

            border-color: #b7d5e9;

            box-shadow:
                0 8px 22px
                rgba(0, 0, 0, 0.085);
        }


        .card-icon {
            width: 44px;

            height: 44px;

            background: #edf7fd;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 21px;

            margin-bottom: 14px;
        }


        .card h3 {
            color: #61717f;

            font-size: 13px;

            font-weight: 700;

            margin-bottom: 8px;
        }


        .number {
            color: #023e8a;

            font-size: 32px;

            font-weight: 700;

            line-height: 1.1;

            margin-bottom: 8px;
        }


        .card p {
            color: #8995a0;

            font-size: 12px;

            line-height: 1.5;
        }


        .card-action {
            position: absolute;

            right: 20px;

            bottom: 18px;

            color: #0077b6;

            font-size: 19px;

            font-weight: 700;
        }


        /* =====================================================
           STATUS COLORS
        ===================================================== */

        .card.pending::before {
            background: #e0a100;
        }


        .card.pending .card-icon {
            background: #fff5d9;
        }


        .card.pending .number {
            color: #a36a00;
        }


        .card.confirmed::before {
            background: #2a9d67;
        }


        .card.confirmed .card-icon {
            background: #e7f7ef;
        }


        .card.confirmed .number {
            color: #147a4b;
        }


        .card.rejected::before {
            background: #e63946;
        }


        .card.rejected .card-icon {
            background: #ffecef;
        }


        .card.rejected .number {
            color: #b52d43;
        }


        .card.cancelled::before {
            background: #777f87;
        }


        .card.cancelled .card-icon {
            background: #eef0f2;
        }


        .card.cancelled .number {
            color: #59636c;
        }


        /* =====================================================
           BACK BUTTON
        ===================================================== */

        .back-section {
            display: flex;

            justify-content: flex-start;
        }


        .back {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: #023e8a;

            color: white;

            padding:
                11px 18px;

            border-radius: 99px;

            font-size: 13px;

            font-weight: 700;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }


        .back:hover {
            background: #0077b6;

            transform:
                translateY(-1px);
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


        /* =====================================================
           FOOTER
        ===================================================== */

        footer {
            background: #023e8a;

            color: white;

            text-align: center;

            padding: 18px;

            margin-top: 40px;
        }


        footer p {
            font-size: 12px;

            opacity: 0.9;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 900px) {

            nav {
                padding:
                    12px 20px;

                flex-wrap: wrap;
            }


            .nav-links {
                width: 100%;

                justify-content: center;
            }


            .cards {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 600px) {

            .container {
                margin-top: 22px;

                padding:
                    0 15px 35px;
            }


            .brand-title {
                font-size: 16px;
            }


            .brand-subtitle {
                font-size: 10px;
            }


            .brand-logo {
                width: 50px;

                height: 50px;
            }


            .page-header {
                padding: 22px;
            }


            .page-header h1 {
                font-size: 22px;
            }


            .cards {
                grid-template-columns: 1fr;
            }


            .card {
                min-height: 150px;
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

<!-- =====================================================
     NAVBAR
===================================================== -->

<nav>


    <div class="brand">


        <div class="brand-logo">

            <img
                src="{{ asset('images/otirasor-logo.png') }}?v={{ filemtime(public_path('images/otirasor-logo.png')) }}"
                alt="Otirasor Beach and Resort Logo"
            >

        </div>


        <div class="brand-text">

            <div class="brand-title">
                Otirasor Beach and Resort
            </div>

            <div class="brand-subtitle">
                Administration Portal
            </div>

        </div>


    </div>


    <div class="nav-links">


        <a href="/admin/dashboard">
            🏠 Dashboard
        </a>

        <!-- 💬 LIVE CHAT WITH UNREAD BADGE -->
        <a href="{{ route('admin.chat.index') }}">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-overview-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <!-- 📋 BOOKINGS WITH UNREAD BADGE -->
        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-overview-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>


        <a
            href="/admin/notifications"
            class="notification-link"
        >

            🔔 Notifications

            @if(($unreadNotificationsCount ?? 0) > 0)

                <span class="notification-badge">
                    {{ $unreadNotificationsCount }}
                </span>

            @endif

        </a>


        <form
            method="POST"
            action="/logout"
            style="display:inline;"
        >

            @csrf

            <button
                type="submit"
                class="logout-btn"
            >
                🚪 Logout
            </button>

        </form>


    </div>


</nav>


<!-- =====================================================
     MAIN
===================================================== -->

<div class="container">


    <!-- =================================================
         PAGE HEADER
    ================================================= -->

    <div class="page-header">

        <h1>
            📊 Booking Overview
        </h1>

        <p>
            Review the overall booking activity and current
            reservation status of Otirasor Beach and Resort.
        </p>

    </div>


    <!-- =================================================
         BOOKING SUMMARY
    ================================================= -->

    <div class="cards">


        <!-- =================================================
             TOTAL BOOKINGS
        ================================================= -->

        <a
            href="/admin/bookings"
            class="card"
        >

            <div class="card-icon">
                📋
            </div>

            <h3>
                Total Bookings
            </h3>

            <div class="number">
                {{ $totalBookings }}
            </div>

            <p>
                View all recorded bookings
            </p>

            <span class="card-action">
                →
            </span>

        </a>


        <!-- =================================================
             TOTAL GUESTS
        ================================================= -->

        <div class="card">

            <div class="card-icon">
                👥
            </div>

            <h3>
                Total Guests
            </h3>

            <div class="number">
                {{ $totalGuests }}
            </div>

            <p>
                Guests with active bookings
            </p>

        </div>


        <!-- =================================================
             PENDING
        ================================================= -->

        <a
            href="/admin/bookings?filter=pending"
            class="card pending"
        >

            <div class="card-icon">
                ⏳
            </div>

            <h3>
                Pending
            </h3>

            <div class="number">
                {{ $pendingBookings }}
            </div>

            <p>
                View bookings waiting for approval
            </p>

            <span class="card-action">
                →
            </span>

        </a>


        <!-- =================================================
             CONFIRMED
        ================================================= -->

        <a
            href="/admin/bookings?filter=confirmed"
            class="card confirmed"
        >

            <div class="card-icon">
                ✅
            </div>

            <h3>
                Confirmed
            </h3>

            <div class="number">
                {{ $confirmedBookings }}
            </div>

            <p>
                View approved bookings
            </p>

            <span class="card-action">
                →
            </span>

        </a>


        <!-- =================================================
             REJECTED
        ================================================= -->

        <a
            href="/admin/bookings?filter=rejected"
            class="card rejected"
        >

            <div class="card-icon">
                ❌
            </div>

            <h3>
                Rejected
            </h3>

            <div class="number">
                {{ $rejectedBookings }}
            </div>

            <p>
                View all rejected bookings
            </p>

            <span class="card-action">
                →
            </span>

        </a>


        <!-- =================================================
             CANCELLED
        ================================================= -->

        <a
            href="/admin/bookings?filter=cancelled"
            class="card cancelled"
        >

            <div class="card-icon">
                🚫
            </div>

            <h3>
                Cancelled
            </h3>

            <div class="number">
                {{ $cancelledBookings }}
            </div>

            <p>
                View all cancelled bookings
            </p>

            <span class="card-action">
                →
            </span>

        </a>


    </div>


    <!-- =================================================
         BACK
    ================================================= -->

    <div class="back-section">

        <a
            href="/admin/booking-information"
            class="back"
        >
            ← Back to Booking Information
        </a>

    </div>


</div>


<!-- =====================================================
     FOOTER
===================================================== -->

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

                const chatBadge = document.getElementById('admin-overview-chat-badge');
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

                const bookingBadge = document.getElementById('admin-overview-booking-badge');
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