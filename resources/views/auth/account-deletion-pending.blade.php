<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $activeName = \App\Models\Setting::get('resort_name', 'Otirasor Beach and Resort');
        $activeLogo = \App\Models\Setting::get('resort_logo');
        $activeLogoUrl = $activeLogo ? asset('storage/' . $activeLogo) : asset('images/otirasor-logo.png');
        
        $activeAuthBg = \App\Models\Setting::get('resort_auth_bg');
        $activeAuthBgUrl = $activeAuthBg ? asset('storage/' . $activeAuthBg) : asset('images/Home-hero.jpeg.jpg');
    @endphp

    <title>Account Scheduled for Deletion | {{ $activeName }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(2, 62, 138, 0.75), rgba(0, 119, 182, 0.75)),
                        url('{{ $activeAuthBgUrl }}') center / cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #1e293b;
        }

        .auth-card {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 40px 32px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .logo-container img {
            width: 85px;
            height: 85px;
            object-fit: contain;
            border-radius: 50%;
            background: white;
            padding: 4px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
            margin-bottom: 15px;
        }

        .alert-badge {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #ffedd5;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            display: inline-block;
            margin-bottom: 15px;
            letter-spacing: 0.5px;
        }

        .auth-title {
            font-family: 'Montserrat', sans-serif;
            color: #023e8a;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .timer-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            margin: 20px 0;
            text-align: center;
        }

        .timer-count {
            font-size: 32px;
            font-weight: 800;
            color: #ea580c;
            font-family: 'Montserrat', sans-serif;
        }

        .timer-label {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .auth-subtitle {
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .btn-reactivate {
            width: 100%;
            padding: 14px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            margin-bottom: 12px;
        }

        .btn-reactivate:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-keep-delete {
            display: block;
            width: 100%;
            padding: 12px;
            background: #f1f5f9;
            color: #64748b;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 13px;
            transition: 0.2s;
        }

        .btn-keep-delete:hover {
            background: #e2e8f0;
            color: #334155;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="logo-container">
        <a href="/">
            <img src="{{ $activeLogoUrl }}" alt="{{ $activeName }} Logo">
        </a>
    </div>

    <div class="alert-badge">⏳ ACCOUNT DELETION PENDING</div>

    <h1 class="auth-title">Scheduled for Permanent Deletion</h1>
    
    <div class="timer-box">
        <div class="timer-count">{{ $daysRemaining }} Days</div>
        <div class="timer-label">Remaining until Permanent Deletion on {{ $scheduledDate }}</div>
    </div>

    <p class="auth-subtitle">
        Your account <strong>{{ $user->email }}</strong> is currently scheduled for permanent deletion. 
        If you wish to cancel this deletion request and keep your account, click the button below.
    </p>

    <form method="POST" action="{{ route('account.cancel-deletion') }}">
        @csrf
        <button type="submit" class="btn-reactivate">
            🔄 Cancel Deletion &amp; Reactivate Account
        </button>
    </form>

    <a href="/login" class="btn-keep-delete">
        🚪 Keep Deleting My Account (Logout)
    </a>
</div>

</body>
</html>