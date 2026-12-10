<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Promotions - Admin</title>

    @vite(['resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #f4f7fb; color: #243b4a; min-height: 100vh; }
        
        nav { background: #023e8a; padding: 15px 6%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.15); margin-bottom: 25px; }
        .brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 18px; font-weight: bold; }
        .brand img { width: 40px; height: 40px; object-fit: contain; background: white; border-radius: 50%; padding: 2px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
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

        .container { max-width: 900px; margin: 0 auto 40px; padding: 0 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px; }
        .header h1 { color: #023e8a; font-size: 28px; }
        .header-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .back-btn { background: #6c757d; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 13px; }
        .trash-btn { background: #f97316; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 13px; }
        .trash-btn:hover { background: #ea580c; }
        
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.05); margin-bottom: 25px; border: 1px solid #e2e8f0; }
        .card h2 { color: #023e8a; margin-bottom: 15px; font-size: 20px; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { font-weight: 600; font-size: 14px; margin-bottom: 5px; color: #334155; }
        .form-group input { padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-family: 'Poppins', sans-serif; }
        .form-group input:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0,119,182,0.1); }
        
        .btn-submit { grid-column: 1 / -1; padding: 12px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; font-family: 'Poppins', sans-serif; font-size: 14px; transition: 0.2s; }
        .btn-submit:hover { background: #059669; }

        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; min-width: 500px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f8fcfd; color: #023e8a; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; display: inline-block; }
        .badge-active { background: #e6f7ef; color: #168a4a; }
        .badge-inactive { background: #ffe8ec; color: #b52d43; }
        
        .action-btn { padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 12px; color: white; margin-right: 5px; text-decoration: none; display: inline-block; font-family: 'Poppins', sans-serif; }
        .btn-toggle { background: #f59e0b; }
        .btn-delete { background: #ef4444; }
        
        .success { background: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-weight: bold; }
        .error { background: #f8d7da; color: #842029; padding: 12px; border-radius: 8px; margin-bottom: 15px; }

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

        /* RESPONSIVE MOBILE STYLING */
        @media (max-width: 768px) {
            nav { flex-direction: column; gap: 10px; }
            body { padding: 15px 10px; }
            .header { flex-direction: column; align-items: flex-start; }
            .header-actions { width: 100%; justify-content: space-between; }
            .form-grid { grid-template-columns: 1fr; }
            .card { padding: 18px; }
            th, td { padding: 10px 8px; font-size: 12px; }
            .action-btn { padding: 8px 10px; font-size: 11px; margin-bottom: 4px; display: inline-block; width: 100%; text-align: center; }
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
            <span class="notification-badge chat-badge" id="admin-promo-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <!-- 📋 BOOKINGS WITH UNREAD BADGE -->
        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-promo-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>

        <a href="/admin/reports">📊 Reports</a>
        <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Logout</a>
        <form id="logout-form" action="/logout" method="POST" style="display: none;">@csrf</form>
    </div>
</nav>

    <div class="container">
        <div class="header">
            <h1>🎟️ Promotions & Discounts</h1>
            <div class="header-actions">
                <a href="{{ route('admin.promotions.trash') }}" class="trash-btn">🗑️ View Trash</a>
                <a href="/admin/dashboard" class="back-btn">← Back to Dashboard</a>
            </div>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h2>Create New Promotion</h2>
            <form method="POST" action="/admin/promotions">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Promo Code (e.g., SUMMER10)</label>
                        <input type="text" name="code" required placeholder="SUMMER10" style="text-transform: uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Discount Percentage (%)</label>
                        <input type="number" name="discount_percentage" min="1" max="100" step="0.01" required placeholder="10">
                    </div>
                    <div class="form-group">
                        <label>Valid Until</label>
                        <input type="date" name="valid_until" required>
                    </div>
                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <input type="text" name="description" placeholder="Summer promo discount">
                    </div>
                    <button type="submit" class="btn-submit">Create Promotion</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Active & Inactive Promotions</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Valid Until</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $promo)
                            <tr>
                                <td><strong>{{ $promo->code }}</strong><br><small style="color:#666;">{{ $promo->description }}</small></td>
                                <td>{{ $promo->discount_percentage }}%</td>
                                <td>{{ $promo->valid_until->format('M d, Y') }}</td>
                                <td>
                                    @if($promo->is_active && $promo->valid_until->isFuture())
                                        <span class="badge badge-active">Active</span>
                                    @else
                                        <span class="badge badge-inactive">Inactive/Expired</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="/admin/promotions/{{ $promo->id }}/toggle" method="POST" style="display:inline-block; width:100%; margin-bottom:4px;">
                                        @csrf
                                        <button type="submit" class="action-btn btn-toggle">
                                            {{ $promo->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form action="/admin/promotions/{{ $promo->id }}" method="POST" style="display:inline-block; width:100%;" onsubmit="return confirm('Delete this promo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 20px;">No promotions created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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

                const chatBadge = document.getElementById('admin-promo-chat-badge');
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

                const bookingBadge = document.getElementById('admin-promo-booking-badge');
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