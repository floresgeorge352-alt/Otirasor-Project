<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $activeName = \App\Models\Setting::get('resort_name', 'Otirasor Beach and Resort');
        $activePhone1 = \App\Models\Setting::get('resort_phone', '09971154140');
        $activePhone2 = \App\Models\Setting::get('resort_phone_secondary', '09089765318');
        $activeAddress = \App\Models\Setting::get('resort_address', 'Brgy. Talaban, Negros Occidental, Philippines');
        $activeLogo = \App\Models\Setting::get('resort_logo');
        $activeLogoUrl = $activeLogo ? asset('storage/' . $activeLogo) : asset('images/otirasor-logo.png');
    @endphp

    <title>Contact | {{ $activeName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4fbfd;
            color: #243b4a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVIGATION */
        nav {
            background: linear-gradient(135deg, #023e8a, #0077b6);
            padding: 15px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 19px;
            font-weight: bold;
            font-family: 'Montserrat', sans-serif;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 2px;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        nav a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover, nav a.active {
            color: #fbbf24;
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

        /* PAGE CONTENT */
        .page {
            max-width: 1020px;
            margin: 50px auto 60px;
            padding: 0 20px;
            flex: 1;
        }

        .card {
            background: white;
            padding: 55px;
            border-radius: 24px;
            box-shadow: 0 10px 35px rgba(0, 100, 140, 0.08);
            text-align: center;
            border: 1px solid #e2f2f7;
        }

        .card h1 {
            color: #023e8a;
            font-size: 36px;
            margin-bottom: 15px;
            font-family: 'Montserrat', sans-serif;
            letter-spacing: -0.5px;
        }

        .card > p {
            color: #475569;
            line-height: 1.75;
            font-size: 16px;
            margin-bottom: 40px;
            max-width: 780px;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        /* CLICKABLE CONTACT CARDS */
        .contact-box-link {
            display: block;
            text-decoration: none;
            color: inherit;
            background: #ffffff;
            border: 2px solid #e2e8f0;
            padding: 30px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            position: relative;
        }

        .contact-box-link:hover {
            transform: translateY(-6px);
            border-color: #38bdf8;
            background: #f0f9ff;
            box-shadow: 0 12px 28px rgba(3, 105, 161, 0.12);
        }

        .contact-box-link .icon {
            font-size: 42px;
            margin-bottom: 14px;
            display: inline-block;
        }

        .contact-box-link h3 {
            color: #023e8a;
            font-size: 20px;
            margin-bottom: 8px;
            font-family: 'Montserrat', sans-serif;
        }

        .contact-box-link .number-text {
            color: #0284c7;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .action-tag {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #bae6fd;
        }

        .contact-box-link:hover .action-tag {
            background: #fbbf24;
            color: #111827;
            border-color: #f59e0b;
        }

        footer {
            margin-top: auto;
            background: linear-gradient(135deg, #023e8a, #0077b6);
            color: white;
            text-align: center;
            padding: 24px;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            nav {
                padding: 12px 20px;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                gap: 16px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .card {
                padding: 32px 20px;
            }

            .card h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="brand">
        <img src="{{ $activeLogoUrl }}" alt="{{ $activeName }} Logo">
        <span>{{ $activeName }}</span>
    </div>

    <div class="nav-links">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/gallery">Gallery</a>
        <a href="/reviews">Reviews</a>
        <a href="/contact" class="active">Contact</a>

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

<div class="page">
    <div class="card">
        <h1>Contact {{ $activeName }}</h1>

        <p>
            Have questions about resort reservations, room availability, or amenities? 
            Reach out directly or tap below to call us instantly from your phone!
        </p>

        <div class="contact-container">

            <!-- LOCATION (CLICKABLE MAPS) -->
            <a href="https://maps.app.goo.gl/hS6jGNXAiYBQpSdCA" target="_blank" rel="noopener noreferrer" class="contact-box-link">
                <div class="icon">📍</div>
                <h3>Resort Address</h3>
                <div class="number-text" style="font-size: 14px; font-weight: 600; color: #475569; margin-bottom: 12px;">
                    {{ $activeAddress }}
                </div>
                <span class="action-tag">🗺️ Open in Google Maps</span>
            </a>

            <!-- GLOBE / PRIMARY HOTLINE (CLICKABLE DIRECT PHONE CALL) -->
            <a href="tel:{{ $activePhone1 }}" class="contact-box-link">
                <div class="icon">📞</div>
                <h3>Globe Hotline</h3>
                <div class="number-text">{{ $activePhone1 }}</div>
                <span class="action-tag">📱 Tap to Call Globe</span>
            </a>

            <!-- SMART / SECONDARY HOTLINE (CLICKABLE DIRECT PHONE CALL) -->
            <a href="tel:{{ $activePhone2 }}" class="contact-box-link">
                <div class="icon">📞</div>
                <h3>Smart Hotline</h3>
                <div class="number-text">{{ $activePhone2 }}</div>
                <span class="action-tag">📱 Tap to Call Smart</span>
            </a>

        </div>
    </div>
</div>

<footer>
    <p>&copy; 2026 {{ $activeName }}. All Rights Reserved.</p>
</footer>

</body>
</html>