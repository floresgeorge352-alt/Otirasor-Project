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

    <title>Forgot Password - {{ $activeName }}</title>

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
            max-width: 440px;
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            text-align: center;
        }

        .logo-container {
            margin-bottom: 20px;
        }

        .logo-container img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            border-radius: 50%;
            background: white;
            padding: 4px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .auth-title {
            font-family: 'Montserrat', sans-serif;
            color: #023e8a;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .auth-subtitle {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .status-msg {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: border-color 0.2s;
            background: #f8fafc;
        }

        .form-group input:focus {
            border-color: #0284c7;
            background: white;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        .error-msg {
            color: #ef4444;
            font-size: 12px;
            margin-top: 6px;
            font-weight: 500;
        }

        .submit-btn {
            width: 100%;
            height: 52px;
            background: linear-gradient(135deg, #0284c7, #023e8a);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.35);
            margin-top: 5px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(2, 132, 199, 0.5);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #0284c7;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #023e8a;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 30px 20px;
                border-radius: 20px;
            }
            .logo-container img {
                width: 75px;
                height: 75px;
            }
            .auth-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<div class="auth-card">
    <!-- SINGLE LOGO -->
    <div class="logo-container">
        <a href="/">
            <img src="{{ $activeLogoUrl }}" alt="{{ $activeName }} Logo">
        </a>
    </div>

    <h1 class="auth-title">Forgot Password?</h1>
    <p class="auth-subtitle">No problem. Just enter your registered email address and we'll send you a link to reset your password.</p>

    <!-- Session Status (Success Message) -->
    @if (session('status'))
        <div class="status-msg">
            ✓ {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your registered email">
            @if($errors->has('email'))
                <div class="error-msg">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <button type="submit" class="submit-btn">
            Email Password Reset Link
        </button>

        <div>
            <a href="{{ route('login') }}" class="back-link">
                ← Back to Login
            </a>
        </div>
    </form>
</div>

</body>
</html>