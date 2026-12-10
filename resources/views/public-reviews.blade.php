<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Reviews - Otirasor Beach Resort</title>
    
    {{-- Load Vite and Echo for Real-Time --}}
    @vite(['resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f4f8fc; color: #243b4a; min-height: 100vh; }
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; font-weight: 800; }

        /* NAVIGATION */
        nav { 
            background: linear-gradient(135deg, #023e8a, #0077b6); 
            padding: 15px 6%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.15); 
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 18px; font-weight: bold; font-family: 'Montserrat', sans-serif; }
        .brand img { width: 45px; height: 45px; object-fit: contain; background: white; border-radius: 50%; padding: 2px; }
        
        .nav-links { display: flex; gap: 20px; align-items: center; }
        nav a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px; font-weight: 500; transition: 0.3s; }
        nav a:hover, nav a.active { color: #fbbf24; }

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

        /* AUTH BUTTONS */
        .btn-nav {
            background: #fbbf24;
            color: #111827;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .btn-nav:hover { background: #f59e0b; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(251, 191, 36, 0.4); }
        
        .btn-logout {
            background: transparent;
            color: white;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            border: 1px solid rgba(255,255,255,0.3);
            cursor: pointer;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.1); }

        .container { width: 960px; max-width: 92%; margin: 40px auto 60px; }
        .page-title { color: #023e8a; text-align: center; margin-bottom: 25px; font-size: 34px; letter-spacing: -0.5px; }

        /* 5-STAR RESORT SUMMARY CARD */
        .summary-card {
            background: linear-gradient(135deg, #023e8a, #0077b6);
            color: white;
            border-radius: 20px;
            padding: 35px 40px;
            box-shadow: 0 10px 30px rgba(2, 62, 138, 0.18);
            margin-bottom: 35px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 30px;
            align-items: center;
        }

        .summary-left { text-align: center; border-right: 1fr solid rgba(255,255,255,0.15); padding-right: 20px; }
        .average-rating { font-size: 58px; font-weight: 800; color: #fbbf24; line-height: 1; margin-bottom: 6px; }
        .stars-display { color: #fbbf24; font-size: 26px; margin-bottom: 8px; letter-spacing: 2px; }
        .total-reviews { color: rgba(255,255,255,0.85); font-size: 14px; font-weight: 500; }

        /* RATING BARS BREAKDOWN */
        .summary-right { display: flex; flex-direction: column; gap: 8px; }
        .bar-row { display: flex; align-items: center; gap: 12px; font-size: 13px; color: rgba(255,255,255,0.9); }
        .bar-star { width: 45px; font-weight: 600; text-align: right; }
        .bar-track { flex: 1; height: 10px; background: rgba(255,255,255,0.2); border-radius: 20px; overflow: hidden; }
        .bar-fill { height: 100%; background: #fbbf24; border-radius: 20px; transition: width 0.4s ease; }
        .bar-count { width: 30px; font-weight: 700; text-align: left; color: #fef08a; }

        /* FILTERS */
        .filter-container { display: flex; justify-content: center; flex-wrap: wrap; gap: 10px; margin-bottom: 30px; }
        .filter-btn {
            background: white; color: #475569; padding: 10px 20px; border-radius: 30px; text-decoration: none;
            font-size: 13px; font-weight: 600; border: 1px solid #e2e8f0; transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }
        .filter-btn:hover { background: #e0f2fe; color: #0284c7; border-color: #bae6fd; transform: translateY(-2px); }
        .filter-btn.active { background: #023e8a; color: white; border-color: #023e8a; box-shadow: 0 4px 12px rgba(2, 62, 138, 0.25); }

        /* REVIEWS GRID */
        .review-grid { display: grid; gap: 20px; }
        .review-card {
            background: white; border: 1px solid #e2eaf1; border-radius: 18px; padding: 25px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04); transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .review-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0, 119, 182, 0.1); border-color: #cbd5e1; }

        .review-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; }
        .guest-avatar-wrap { display: flex; align-items: center; gap: 14px; }
        
        .avatar-circle {
            width: 48px; height: 48px; border-radius: 50%; background: #e0f2fe; color: #0284c7;
            font-weight: 800; font-size: 20px; display: flex; align-items: center; justify-content: center;
            border: 2px solid #bae6fd; flex-shrink: 0;
        }

        .guest-info h3 { color: #0f172a; font-size: 16px; font-weight: 700; margin-bottom: 3px; }
        .guest-info p { color: #64748b; font-size: 12px; display: flex; align-items: center; gap: 8px; }
        .verified-badge { background: #dcfce7; color: #166534; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 12px; border: 1px solid #bbf7d0; }

        .rating-badge { background: #fffbeb; color: #b45309; padding: 6px 14px; border-radius: 20px; font-weight: 700; font-size: 13px; border: 1px solid #fde68a; display: flex; align-items: center; gap: 4px; }
        .comment-box { font-size: 14px; color: #334155; line-height: 1.6; position: relative; padding-left: 15px; border-left: 3px solid #0284c7; }

        .empty { background: white; padding: 60px 30px; text-align: center; border-radius: 20px; color: #64748b; border: 1px solid #e2e8f0; }

        @media (max-width: 768px) {
            nav { flex-direction: column; gap: 12px; padding: 15px 20px; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .summary-card { grid-template-columns: 1fr; gap: 20px; text-align: center; }
            .summary-left { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.15); padding-right: 0; padding-bottom: 20px; }
            .review-header { flex-direction: column; gap: 12px; }
        }
    </style>
</head>
<body>

<nav>
    <div class="brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        Otirasor Beach Resort
    </div>
    <div class="nav-links">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/gallery">Gallery</a>
        <a href="/reviews" class="active">Reviews</a>
        <a href="/contact">Contact</a>

        {{-- AUTH LOGIC WITH NOTIFICATION BELL --}}
        @auth
            <a href="/dashboard">Dashboard</a>
            
            <a href="{{ route('customer.notifications') }}" style="position: relative; display: inline-flex; align-items: center;">
                🔔 Notifications
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="notification-badge">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </a>

            <form method="POST" action="/logout" style="display:inline; margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        @else
            <a href="/login">Login</a>
            <a href="/register" class="btn-nav">Book Now</a>
        @endauth
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Guest Experience Reviews</h1>

    <!-- 5-STAR RESORT SUMMARY CARD -->
    <div class="summary-card">
        <div class="summary-left">
            <div class="average-rating">{{ number_format($averageRating, 1) }}</div>
            <div class="stars-display">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($averageRating))
                        ⭐
                    @else
                        ☆
                    @endif
                @endfor
            </div>
            <div class="total-reviews">Based on {{ number_format($totalReviews) }} verified customer {{ $totalReviews == 1 ? 'review' : 'reviews' }}</div>
        </div>

        <div class="summary-right">
            @foreach([5, 4, 3, 2, 1] as $star)
                @php
                    $count = $starCounts[$star] ?? 0;
                    $percent = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                @endphp
                <div class="bar-row">
                    <span class="bar-star">{{ $star }} ⭐</span>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ $percent }}%;"></div>
                    </div>
                    <span class="bar-count">{{ $count }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- FILTERS -->
    <div class="filter-container">
        <a href="/reviews" class="filter-btn {{ !request('rating') ? 'active' : '' }}">All Reviews ({{ $totalReviews }})</a>
        @foreach([5, 4, 3, 2, 1] as $star)
            <a href="/reviews?rating={{ $star }}" class="filter-btn {{ request('rating') == $star ? 'active' : '' }}">
                {{ $star }} ⭐ ({{ $starCounts[$star] ?? 0 }})
            </a>
        @endforeach
    </div>

    <!-- REVIEWS LIST -->
    <div class="review-grid">
        @forelse($reviews as $review)
            <div class="review-card">
                <div class="review-header">
                    <div class="guest-avatar-wrap">
                        <div class="avatar-circle">
                            {{ strtoupper(substr($review->user->name ?? 'G', 0, 1)) }}
                        </div>
                        <div class="guest-info">
                            <h3>{{ $review->user->name ?? 'Guest User' }}</h3>
                            <p>
                                🕒 {{ $review->created_at->format('M d, Y') }}
                                <span class="verified-badge">✅ Verified Guest</span>
                            </p>
                        </div>
                    </div>

                    <div class="rating-badge">
                        <span>{{ str_repeat('⭐', $review->rating) }}</span>
                        <span>{{ $review->rating }}/5</span>
                    </div>
                </div>

                <div class="comment-box">
                    {{ $review->comment ? '"' . $review->comment . '"' : 'No written comment provided.' }}
                </div>
            </div>
        @empty
            <div class="empty">
                <h2>No reviews found.</h2>
                <p>There are no guest reviews matching this rating filter yet.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- REAL-TIME REVIEW LISTENER --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.Echo) {
            console.warn('Echo is not loaded.');
            return;
        }

        window.Echo.channel('public.reviews')
            .listen('ReviewCreated', (e) => {
                console.log('New Review Received:', e);
                
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            });
    });
</script>

<!-- 🚀 SMART LIVE REVIEWS AUTO-SYNC SCRIPT (Every 3 seconds) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        setInterval(function () {
            fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                const newSummary = newDoc.querySelector('.summary-card');
                const currentSummary = document.querySelector('.summary-card');
                if (newSummary && currentSummary && newSummary.innerHTML !== currentSummary.innerHTML) {
                    currentSummary.innerHTML = newSummary.innerHTML;
                }

                const newGrid = newDoc.querySelector('.review-grid');
                const currentGrid = document.querySelector('.review-grid');
                if (newGrid && currentGrid && newGrid.innerHTML !== currentGrid.innerHTML) {
                    currentGrid.innerHTML = newGrid.innerHTML;
                }
            })
            .catch(err => console.log('Reviews live sync error:', err));
        }, 3000);
    });
</script>

<!-- 💬 EMBEDDED REAL-TIME CUSTOMER LIVE CHAT WIDGET & 3-MINUTE FLOATING TOAST CARDS -->
<x-chat-widget />

</body>
</html>