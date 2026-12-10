<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Guest Reviews - Otirasor Beach</title>
    
    {{-- Load Vite and Echo for Real-Time --}}
    @vite(['resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f8fc; color: #243b4a; min-height: 100vh; }
        h1, h2 { font-family: 'Montserrat', sans-serif; font-weight: 800; }

        nav { background: #023e8a; padding: 15px 6%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
        .brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 18px; font-weight: bold; }
        .brand img { width: 40px; height: 40px; object-fit: contain; background: white; border-radius: 50%; padding: 2px; }
        .nav-links { display: flex; gap: 15px; align-items: center; }
        nav a { color: white; text-decoration: none; font-size: 14px; font-weight: 500; position: relative; display: inline-flex; align-items: center; }
        nav a:hover { text-decoration: underline; }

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

        .container { width: 1000px; max-width: 92%; margin: 40px auto 60px; }
        h1 { color: #023e8a; text-align: center; margin-bottom: 30px; font-size: 32px; }

        /* STAR FILTER BUTTONS */
        .filter-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }
        .filter-btn {
            background: white;
            color: #4b5563;
            padding: 10px 18px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid #d1d5db;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .filter-btn:hover {
            background: #f3f4f6;
            border-color: #9ca3af;
        }
        .filter-btn.active {
            background: #0077b6;
            color: white;
            border-color: #0077b6;
        }
        .filter-btn .count-badge {
            background: rgba(0,0,0,0.1);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
        }
        .filter-btn.active .count-badge {
            background: rgba(255,255,255,0.25);
        }

        .review-grid { display: grid; gap: 20px; }
        .review-card {
            background: white; border: 1px solid #dce8ed; border-radius: 16px; padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
        }
        .review-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; border-bottom: 1px solid #edf1f5; padding-bottom: 15px; }
        .guest-info h3 { color: #023e8a; font-size: 18px; margin-bottom: 5px; }
        .guest-info p { color: #6b7280; font-size: 13px; }
        
        .rating-badge { background: #fffbeb; color: #92400e; padding: 8px 12px; border-radius: 20px; font-weight: 700; font-size: 14px; border: 1px solid #fde68a; }
        
        .comment-box { font-size: 15px; color: #4b5563; font-style: italic; line-height: 1.6; }

        .empty { background: white; padding: 50px; text-align: center; border-radius: 16px; color: #6b7280; }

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

        @media (max-width: 768px) {
            nav { flex-direction: column; gap: 10px; }
            .review-header { flex-direction: column; gap: 10px; }
            .filter-container { justify-content: flex-start; }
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
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        Otirasor Beach Admin
    </div>
    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>

        <!-- 💬 LIVE CHAT WITH UNREAD BADGE -->
        <a href="{{ route('admin.chat.index') }}">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-reviews-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <!-- 📋 BOOKINGS WITH UNREAD BADGE -->
        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-reviews-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>

        <a href="/admin/reports">📊 Reports</a>
        <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Logout</a>
        <form id="logout-form" action="/logout" method="POST" style="display: none;">@csrf</form>
    </div>
</nav>

<div class="container">
    <h1>⭐ Guest Reviews</h1>

    <!-- STAR FILTER BUTTONS -->
    <div class="filter-container">
        <!-- All Reviews Button -->
        <a href="/admin/reviews" class="filter-btn {{ !request('rating') ? 'active' : '' }}">
            All Reviews
        </a>

        <!-- 5 to 1 Star Buttons -->
        @foreach([5, 4, 3, 2, 1] as $star)
            <a href="/admin/reviews?rating={{ $star }}" class="filter-btn {{ request('rating') == $star ? 'active' : '' }}">
                {{ $star }} ⭐ 
                <span class="count-badge">{{ $starCounts[$star] }}</span>
            </a>
        @endforeach
    </div>

    <!-- REVIEWS LIST -->
    <div class="review-grid">
        @forelse($reviews as $review)
            <div class="review-card">
                <div class="review-header">
                    <div class="guest-info">
                        <h3>{{ $review->user->name ?? 'Unknown Guest' }}</h3>
                        <p>Booking #{{ $review->booking_id }} • {{ $review->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="rating-badge">
                        {{ str_repeat('⭐', $review->rating) }} ({{ $review->rating }}/5)
                    </div>
                </div>
                <div class="comment-box">
                    {{ $review->comment ? '"' . $review->comment . '"' : 'No comment provided.' }}
                </div>
            </div>
        @empty
            <div class="empty">
                <h2>No reviews found.</h2>
                <p>There are no reviews for this filter yet.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- REAL-TIME REVIEW LISTENER FOR ADMIN --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.Echo) return;

        window.Echo.channel('public.reviews')
            .listen('ReviewCreated', (e) => {
                console.log('New Review Received:', e);
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            });
    });
</script>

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

                const chatBadge = document.getElementById('admin-reviews-chat-badge');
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

                const bookingBadge = document.getElementById('admin-reviews-booking-badge');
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