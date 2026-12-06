<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Otirasor Beach and Resort</title>
    @vite(['resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', Arial, sans-serif; background: #f4f6f8; color: #1f2937; min-height: 100vh; }
        
        /* NAVBAR STYLES */
        nav { padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; gap: 20px; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03); }
        .nav-admin { background: #ffffff; border-bottom: 1px solid #e5e7eb; }
        .nav-employee { background: #0f4c5c; color: white; }
        
        .nav-brand { display: flex; align-items: center; gap: 12px; }
        .nav-brand img { width: 45px; height: 45px; object-fit: contain; }
        .nav-employee .nav-brand img { background: white; border-radius: 50%; padding: 2px; }
        
        .nav-title { display: flex; flex-direction: column; gap: 2px; }
        .nav-admin .nav-title strong { color: #023e8a; font-size: 18px; font-family: 'Montserrat', sans-serif; }
        .nav-admin .nav-title span { color: #6b7280; font-size: 12px; }
        .nav-employee .nav-title strong { color: #ffffff; font-size: 18px; font-family: 'Montserrat', sans-serif; }
        .nav-employee .nav-title span { color: #dff8ff; font-size: 12px; }

        .nav-links { display: flex; align-items: center; gap: 8px; }
        
        .nav-admin a { color: #374151; text-decoration: none; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; }
        .nav-admin a:hover { background: #eff6ff; color: #0077b6; }
        .nav-admin .logout-btn { background: none; border: none; color: #374151; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .nav-admin .logout-btn:hover { background: #fff1f2; color: #c62828; }

        .nav-employee a { color: white; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; }
        .nav-employee a:hover { background: rgba(255,255,255,0.15); }
        .nav-employee .logout-btn { background: #e74c3c; color: white; border: none; padding: 8px 16px; border-radius: 8px; font-weight: bold; cursor: pointer; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .nav-employee .logout-btn:hover { background: #c0392b; }

        .container { max-width: 900px; margin: 35px auto; padding: 0 20px 60px; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; background: #ffffff; color: #023e8a; border: 1px solid #cbd5e1; text-decoration: none; padding: 10px 18px; border-radius: 9px; margin-bottom: 25px; font-weight: bold; font-size: 14px; transition: 0.2s; box-shadow: 0 2px 6px rgba(0,0,0,0.03); }
        .back-btn:hover { background: #e0f2fe; }

        /* 👑 HERO BANNER */
        .profile-hero {
            background: linear-gradient(120deg, #023e8a, #0077b6);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 28px;
            box-shadow: 0 10px 30px rgba(2, 62, 138, 0.15);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-hero-emp {
            background: linear-gradient(120deg, #0f4c5c, #1a7287);
        }

        .profile-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #ffffff;
            color: #023e8a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            flex-shrink: 0;
        }

        .profile-hero-emp .profile-avatar { color: #0f4c5c; }

        .profile-hero h1 { font-size: 24px; font-weight: 800; font-family: 'Montserrat', sans-serif; margin-bottom: 4px; }
        .profile-hero p { font-size: 14px; opacity: 0.85; }

        /* 🏛️ EXECUTIVE PROFILE CARDS */
        .profile-card {
            background: white;
            border-radius: 18px;
            padding: 32px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .profile-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
        }

        .card-header-title {
            color: #023e8a;
            font-size: 18px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .emp-card-title { color: #0f4c5c !important; }

        .card-header-sub {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
        }

        /* 2FA QUICK CARD STYLING */
        .security-2fa-card {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn-2fa-link {
            background: #023e8a;
            color: white;
            padding: 11px 22px;
            border-radius: 99px;
            font-weight: bold;
            font-size: 13px;
            text-decoration: none;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-2fa-link:hover {
            background: #0077b6;
            transform: translateY(-1px);
        }

        /* OVERRIDE BREEZE STYLES */
        .profile-card label { display: block; font-weight: 700; color: #334155; font-size: 13px; margin-bottom: 6px; }
        .profile-card input[type="text"],
        .profile-card input[type="email"],
        .profile-card input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            margin-top: 4px;
            font-family: 'Poppins', sans-serif;
            transition: 0.2s;
        }
        .profile-card input:focus {
            border-color: #023e8a;
            box-shadow: 0 0 0 3px rgba(2, 62, 138, 0.1);
        }

        .profile-card button[type="submit"] {
            background: #023e8a;
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 15px;
            font-family: 'Poppins', sans-serif;
        }
        .profile-card button[type="submit"]:hover {
            background: #0077b6;
        }

        @media (max-width: 650px) {
            nav { padding: 12px 15px; flex-direction: column; gap: 12px; text-align: center; }
            .nav-links { width: 100%; justify-content: center; flex-wrap: wrap; }
            .profile-hero { flex-direction: column; text-align: center; }
            .profile-card { padding: 22px; }
        }
    </style>
</head>
<body>

@php
    $userRole = auth()->user()->role ?? 'customer';
@endphp

{{-- 1. ADMIN NAVBAR --}}
@if($userRole === 'admin')
    <nav class="nav-admin">
        <div class="nav-brand">
            <img src="{{ asset('images/otirasor-logo.png') }}" alt="Otirasor Beach Logo">
            <div class="nav-title">
                <strong>Otirasor Beach and Resort</strong>
                <span>Administration Portal</span>
            </div>
        </div>

        <div class="nav-links">
            <a href="/admin/dashboard">🏠 Dashboard</a>
            <a href="/admin/bookings">📋 Bookings</a>
            <a href="/admin/notifications">🔔 Notifications</a>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </nav>

{{-- 2. EMPLOYEE NAVBAR --}}
@elseif($userRole === 'employee')
    <nav class="nav-employee">
        <div class="nav-brand">
            <img src="{{ asset('images/otirasor-logo.png') }}" alt="Otirasor Beach Logo">
            <div class="nav-title">
                <strong>Otirasor Beach and Resort</strong>
                <span>Employee Portal</span>
            </div>
        </div>

        <div class="nav-links">
            <a href="/employee/dashboard">🏠 Employee Dashboard</a>
            <a href="{{ route('employee.my-attendance') }}">📅 My Attendance</a>
            <a href="{{ route('employee.notifications') }}">🔔 Notifications</a>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

{{-- 3. CUSTOMER NAVBAR --}}
@else
    <nav class="nav-admin">
        <div class="nav-brand">
            <img src="{{ asset('images/otirasor-logo.png') }}" alt="Otirasor Beach Logo">
            <div class="nav-title">
                <strong>Otirasor Beach and Resort</strong>
                <span>Customer Portal</span>
            </div>
        </div>

        <div class="nav-links">
            <a href="/dashboard">🏠 Dashboard</a>
            <a href="/my-bookings">📋 My Bookings</a>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>
@endif

<div class="container">
    @if($userRole === 'admin')
        <a href="/admin/dashboard" class="back-btn">← Back to Admin Dashboard</a>
    @elseif($userRole === 'employee')
        <a href="/employee/dashboard" class="back-btn" style="color: #0f4c5c; border-color: #bce0e8;">← Back to Employee Dashboard</a>
    @else
        <a href="/dashboard" class="back-btn">← Back to Customer Dashboard</a>
    @endif

    <!-- 👑 HERO BANNER -->
    <div class="profile-hero {{ $userRole === 'employee' ? 'profile-hero-emp' : '' }}">
        <div class="profile-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h1>Welcome, {{ auth()->user()->name }}! 👋</h1>
            <p>
                @if($userRole === 'admin')
                    Manage your personal admin profile, update account password, and configure 2FA security.
                @elseif($userRole === 'employee')
                    Manage your employee account profile and update your login password.
                @else
                    Manage your customer account information and password.
                @endif
            </p>
        </div>
    </div>

    <!-- 👤 CARD 1: PROFILE INFORMATION -->
    <div class="profile-card">
        <h2 class="card-header-title {{ $userRole === 'employee' ? 'emp-card-title' : '' }}">👤 Profile Information</h2>
        <p class="card-header-sub">Update your account's profile information and email address.</p>
        @include('profile.partials.update-profile-information-form')
    </div>

    <!-- 🔐 CARD 2: TWO-FACTOR AUTHENTICATION (2FA) - ADMIN ONLY -->
    @if($userRole === 'admin')
        <div class="profile-card security-2fa-card">
            <div>
                <h2 class="card-header-title" style="margin-bottom: 4px;">🔐 Two-Factor Authentication (2FA)</h2>
                <p style="color: #0369a1; font-size: 13px; margin: 0;">Protect your admin account with Google Authenticator or Authy App OTP codes.</p>
            </div>
            <div>
                <a href="{{ route('two-factor.show') }}" class="btn-2fa-link">
                    🛡️ Manage 2FA Settings
                </a>
            </div>
        </div>
    @endif

    <!-- 🔑 CARD 3: UPDATE PASSWORD (FOR ALL ROLES) -->
    <div class="profile-card">
        <h2 class="card-header-title {{ $userRole === 'employee' ? 'emp-card-title' : '' }}">🔑 Update Password</h2>
        <p class="card-header-sub">Ensure your account is using a secure password to keep your account safe.</p>
        @include('profile.partials.update-password-form')
    </div>
</div>

</body>
</html>