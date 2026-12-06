<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $activeName = \App\Models\Setting::get('resort_name', 'Otirasor Beach and Resort');
        $activeAddress = \App\Models\Setting::get('resort_address', 'Brgy. Talaban, Negros Occidental');
        $activeAboutStory = \App\Models\Setting::get('resort_about_story', 'Otirasor Beach and Resort is a premier beachfront sanctuary that provides comfortable accommodations and leisure facilities for guests, families, friends, and corporate visitors. The resort has been operating for nine successful years, offering fully-furnished rooms, cozy cottages, spacious function halls, a crystal-clear swimming pool, and relaxing beach facilities. We are committed to providing our guests with a peaceful, relaxing, and unforgettable tropical experience.');
        $activeLogo = \App\Models\Setting::get('resort_logo');
        $activeLogoUrl = $activeLogo ? asset('storage/' . $activeLogo) : asset('images/otirasor-logo.png');
    @endphp

    <title>About Us - {{ $activeName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f4fbfd; color: #333; min-height: 100vh; display: flex; flex-direction: column; }

        /* NAVIGATION */
        nav {
            background: linear-gradient(135deg, #023e8a, #0077b6);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 20px; font-weight: bold; font-family: 'Montserrat', sans-serif; }
        .brand img { width: 45px; height: 45px; object-fit: contain; background: white; border-radius: 50%; padding: 2px; }
        
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #fbbf24; }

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

        /* BUTTONS FOR AUTH */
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

        /* MAIN CONTENT */
        .container {
            max-width: 1020px;
            margin: 40px auto 60px;
            padding: 0 20px;
            flex: 1;
        }

        .content-card {
            background: white;
            border-radius: 24px;
            padding: 55px;
            box-shadow: 0 10px 35px rgba(0, 80, 120, 0.07);
            border: 1px solid #e2f2f7;
        }

        .content-card h2 {
            color: #023e8a;
            font-family: 'Montserrat', sans-serif;
            font-size: 34px;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        /* RESORT HIGHLIGHTS BADGES */
        .highlights-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .highlight-badge {
            background: #f0f9ff;
            color: #0369a1;
            border: 1px solid #bae6fd;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .content-card p {
            color: #475569;
            line-height: 1.85;
            font-size: 16px;
            margin-bottom: 22px;
        }

        /* FEATURES GRID */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-top: 30px;
        }

        .feature-badge {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 25px 15px;
            border-radius: 18px;
            text-align: center;
            font-weight: 700;
            color: #0284c7;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .feature-badge:hover {
            background: #f0f9ff;
            border-color: #38bdf8;
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(3, 105, 161, 0.12);
        }

        .feature-icon { font-size: 36px; }

        /* CTA BOOKING BANNER */
        .cta-banner {
            margin-top: 45px;
            background: linear-gradient(135deg, #023e8a, #0077b6);
            border-radius: 20px;
            padding: 35px 40px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 10px 30px rgba(2, 62, 138, 0.2);
        }

        .cta-text h3 { font-size: 22px; font-weight: 800; margin-bottom: 6px; }
        .cta-text p { color: rgba(255, 255, 255, 0.85); font-size: 14px; margin: 0; }

        .btn-cta {
            background: #fbbf24;
            color: #111827;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 800;
            text-decoration: none;
            transition: 0.3s;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            white-space: nowrap;
        }

        .btn-cta:hover { background: #f59e0b; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(251, 191, 36, 0.4); }

        /* FOOTER */
        footer {
            background: #023e8a;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            margin-top: auto;
        }

        /* MOBILE */
        @media (max-width: 900px) {
            .features-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            nav { flex-direction: column; gap: 12px; padding: 15px 20px; }
            .content-card { padding: 30px 22px; }
            .content-card h2 { font-size: 26px; }
            .cta-banner { flex-direction: column; text-align: center; justify-content: center; }
        }

        @media (max-width: 500px) {
            .features-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- NAVIGATION -->
    <nav>
        <div class="brand">
            <img src="{{ $activeLogoUrl }}" alt="{{ $activeName }} Logo">
            <span>{{ $activeName }}</span>
        </div>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/about" class="active">About</a>
            <a href="/gallery">Gallery</a>
            <a href="/reviews">Reviews</a>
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

    <!-- CONTENT CARD -->
    <div class="container">
        <div class="content-card">
            <h2>About {{ $activeName }}</h2>

            <!-- RESORT HIGHLIGHTS BADGES -->
            <div class="highlights-row">
                <span class="highlight-badge">🌴 9+ Years of Hospitality</span>
                <span class="highlight-badge">🏖️ Prime Beachfront Access</span>
                <span class="highlight-badge">📍 {{ $activeAddress }}</span>
            </div>
            
            <p>
                {{ $activeAboutStory }}
            </p>
            
            <p>
                Online reservations can be made directly through this web portal. We accept payments through Cash or GCash for your convenience.
            </p>

            <h2 style="margin-top: 45px; font-size: 26px;">What We Offer</h2>
            <div class="features-grid">
                <div class="feature-badge">
                    <span class="feature-icon">🏖️</span>
                    <span>Beach</span>
                </div>
                <div class="feature-badge">
                    <span class="feature-icon">🏊</span>
                    <span>Swimming Pool</span>
                </div>
                <div class="feature-badge">
                    <span class="feature-icon">🏠</span>
                    <span>Cottages</span>
                </div>
                <div class="feature-badge">
                    <span class="feature-icon">🛏️</span>
                    <span>Rooms</span>
                </div>
                <div class="feature-badge">
                    <span class="feature-icon">🎉</span>
                    <span>Function Halls</span>
                </div>
            </div>

            <!-- CTA BOOKING BANNER -->
            <div class="cta-banner">
                <div class="cta-text">
                    <h3>Ready for your beach getaway? 🏖️</h3>
                    <p>Explore our accommodations and reserve your stay today!</p>
                </div>
                <a href="/accommodations" class="btn-cta">🗓️ Book Your Stay Now →</a>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 {{ $activeName }}. All Rights Reserved.
    </footer>

</body>
</html>