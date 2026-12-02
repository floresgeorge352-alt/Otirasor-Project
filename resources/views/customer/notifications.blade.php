<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Otirasor Beach</title>
    
    @vite(['resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f8fc; color: #243b4a; min-height: 100vh; display: flex; flex-direction: column; }
        h1, h2 { font-family: 'Montserrat', sans-serif; font-weight: 800; }

        /* NAVIGATION */
        nav { 
            background: linear-gradient(135deg, #023e8a, #0077b6); 
            padding: 15px 6%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
        }
        .nav-brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 18px; font-weight: 800; font-family: 'Montserrat', sans-serif; }
        .nav-brand img { width: 45px; height: 45px; object-fit: contain; border-radius: 50%; background: white; padding: 2px; }
        nav .nav-links { display: flex; align-items: center; gap: 20px; }
        nav a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px; font-weight: 500; transition: 0.3s; }
        nav a:hover, nav a.active { color: #fbbf24; transform: translateY(-2px); }
        .logout-btn { background: none; border: none; color: white; font-size: 14px; font-weight: 500; cursor: pointer; font-family: 'Poppins', sans-serif; }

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

        .container { width: 860px; max-width: 92%; margin: 40px auto 60px; flex: 1; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 20px; flex-wrap: wrap; }
        h1 { color: #023e8a; font-size: 32px; margin: 0; }
        
        .mark-read-btn { 
            padding: 10px 22px; 
            background: #0284c7; 
            color: white; 
            border: none; 
            border-radius: 30px; 
            font-weight: 700; 
            font-size: 13px;
            cursor: pointer; 
            transition: 0.3s; 
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25); 
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .mark-read-btn:hover { background: #0369a1; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(2, 132, 199, 0.35); }

        /* NOTIFICATION CARDS (Clean White Background) */
        .notif-card {
            background: #ffffff; 
            padding: 22px 28px; 
            border-radius: 18px; 
            margin-bottom: 16px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04); 
            border: 1px solid #e2e8f0;
            border-left: 6px solid #0284c7;
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            gap: 20px;
            text-decoration: none; 
            color: inherit; 
            transition: all 0.25s ease;
        }

        .notif-card:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 10px 25px rgba(2, 132, 199, 0.12); 
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .notif-card.unread { border-left-color: #0284c7; background: #f8fcff; }
        .notif-card.type-verified { border-left-color: #16a34a; }
        .notif-card.type-reverted { border-left-color: #d97706; }
        .notif-card.type-rejected { border-left-color: #dc2626; }

        .notif-left { display: flex; align-items: center; gap: 18px; flex: 1; }
        .notif-icon { 
            width: 48px; height: 48px; border-radius: 50%; background: #e0f2fe; color: #0284c7; 
            display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; 
        }
        
        .notif-card.type-verified .notif-icon { background: #dcfce7; color: #16a34a; }
        .notif-card.type-reverted .notif-icon { background: #fef3c7; color: #d97706; }
        .notif-card.type-rejected .notif-icon { background: #fee2e2; color: #dc2626; }

        .notif-content p { margin: 0; font-size: 15px; color: #0f172a; font-weight: 600; line-height: 1.5; }
        .notif-content small { font-size: 12px; color: #64748b; display: inline-flex; align-items: center; gap: 10px; margin-top: 6px; }
        
        .click-view { color: #0284c7; font-weight: 700; font-size: 12px; }

        .badge-new { 
            background: #0284c7; color: white; padding: 4px 12px; border-radius: 20px; 
            font-size: 11px; font-weight: 800; letter-spacing: 0.5px; flex-shrink: 0; 
        }

        .badge-read { 
            background: #f1f5f9; color: #94a3b8; padding: 4px 12px; border-radius: 20px; 
            font-size: 11px; font-weight: 700; flex-shrink: 0; 
        }
        
        .empty { background: white; padding: 60px 30px; text-align: center; border-radius: 20px; color: #64748b; border: 1px solid #e2e8f0; }

        footer {
            background: #023e8a;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            margin-top: auto;
        }

        @media (max-width: 600px) {
            nav { padding: 12px 20px; flex-direction: column; gap: 12px; }
            .notif-card { flex-direction: column; align-items: flex-start; gap: 12px; padding: 18px; }
            .notif-left { width: 100%; }
            .badge-new, .badge-read { align-self: flex-start; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo"> Otirasor Beach and Resort
    </div>
    <div class="nav-links">
        <a href="/">Home</a>
        <a href="/dashboard">Dashboard</a>
        <a href="/my-requests">My Requests</a>
        
        <a href="{{ route('customer.notifications') }}" class="active" style="position: relative; display: inline-flex; align-items: center;">
            🔔 Notifications
            @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="notification-badge">
                    {{ auth()->user()->unreadNotifications->count() }}
                </span>
            @endif
        </a>

        <a href="/reviews">Reviews</a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="header-actions">
        <h1>🔔 Your Notifications</h1>
        
        {{-- ✅ MARK ALL AS READ BUTTON --}}
        @if($notifications->count() > 0)
            <form method="POST" action="{{ route('customer.notifications.mark-all-read') }}">
                @csrf
                <button type="submit" class="mark-read-btn">✓ Mark All as Read</button>
            </form>
        @endif
    </div>

    @forelse($notifications as $notification)
        @php
            $msg = strtolower($notification->data['message'] ?? '');
            $typeClass = '';
            $icon = '🔔';

            if (str_contains($msg, 'verified') || str_contains($msg, 'confirmed')) {
                $typeClass = 'type-verified';
                $icon = '✅';
            } elseif (str_contains($msg, 'reverted') || str_contains($msg, 'verification')) {
                $typeClass = 'type-reverted';
                $icon = '🔄';
            } elseif (str_contains($msg, 'rejected') || str_contains($msg, 'cancelled')) {
                $typeClass = 'type-rejected';
                $icon = '⚠️';
            }
        @endphp

        <a href="/notifications/{{ $notification->id }}/open" class="notif-card {{ $notification->read_at ? '' : 'unread' }} {{ $typeClass }}">
            <div class="notif-left">
                <div class="notif-icon">{{ $icon }}</div>
                <div class="notif-content">
                    <p>{{ $notification->data['message'] ?? 'New notification' }}</p>
                    <small>
                        <span>🕒 {{ $notification->created_at->diffForHumans() }}</span>
                        <span class="click-view">Click to view booking →</span>
                    </small>
                </div>
            </div>

            @if(!$notification->read_at)
                <span class="badge-new">NEW</span>
            @else
                <span class="badge-read">READ</span>
            @endif
        </a>
    @empty
        <div class="empty">
            <div style="font-size: 45px; margin-bottom: 12px;">🔔</div>
            <h2>No notifications yet.</h2>
            <p>You're all caught up! New updates regarding your resort bookings will appear here.</p>
        </div>
    @endforelse
</div>

<footer>
    &copy; 2026 Otirasor Beach and Resort. All Rights Reserved.
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        setInterval(function () {
            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                const newContainer = newDoc.querySelector('.container');
                const currentContainer = document.querySelector('.container');

                if (newContainer && currentContainer && newContainer.innerHTML !== currentContainer.innerHTML) {
                    currentContainer.innerHTML = newContainer.innerHTML;
                }
            })
            .catch(err => console.log('Live notification update error:', err));
        }, 3000);
    });
</script>

</body>
</html>