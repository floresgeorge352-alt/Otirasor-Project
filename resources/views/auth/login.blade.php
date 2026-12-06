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

    <title>Customer Login | {{ $activeName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(2, 62, 138, 0.75), rgba(0, 119, 182, 0.75)),
                        url('{{ $activeAuthBgUrl }}') center / cover no-repeat fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #1e293b;
        }

        .login-box {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 40px 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            animation: fadeUp 0.5s ease-out forwards;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            text-align: center;
            margin-bottom: 18px;
        }

        .logo img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            border-radius: 50%;
            background: white;
            padding: 4px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            border: 3px solid #0077b6;
        }

        h1 {
            text-align: center;
            color: #023e8a;
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .customer-label {
            text-align: center;
            color: #0077b6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 22px;
            background: #eaf8fc;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
            width: 100%;
            border: 1px solid #bae6fd;
        }

        .form-group { margin-bottom: 18px; text-align: left; }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: 0.2s;
            background: #f8fafc;
        }

        input:focus {
            border-color: #0077b6;
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.15);
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
            font-weight: 500;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            color: #475569;
            font-size: 13px;
            cursor: pointer;
            font-weight: 500;
        }

        .remember input { width: 18px; height: 18px; cursor: pointer; accent-color: #0077b6; }

        .button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0077b6, #023e8a);
            color: white;
            font-size: 15px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 6px 20px rgba(0, 119, 182, 0.3);
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 119, 182, 0.45);
        }

        .links {
            text-align: center;
            margin-top: 20px;
        }

        .links a {
            color: #0077b6;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .links a:hover { text-decoration: underline; }

        .register {
            margin-top: 10px;
            color: #64748b;
            font-size: 13px;
        }

        .register a { font-weight: 700; }

        .staff-access {
            border-top: 1px solid #e2e8f0;
            margin-top: 25px;
            padding-top: 20px;
            text-align: center;
        }

        .staff-title {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 14px;
            letter-spacing: 1px;
        }

        .staff-links {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .staff-link {
            flex: 1;
            padding: 12px 8px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: white !important;
            transition: 0.3s;
            text-align: center;
        }

        .admin-link { background: #334155; }
        .admin-link:hover { background: #1e293b; transform: translateY(-2px); }

        .employee-link { background: #0077b6; }
        .employee-link:hover { background: #023e8a; transform: translateY(-2px); }

        @media (max-width: 480px) {
            .login-box { padding: 30px 20px; border-radius: 20px; }
            h1 { font-size: 22px; }
            .staff-links { flex-direction: column; }
        }
    </style>
</head>
<body>

    <div class="login-box">
        <!-- SINGLE LOGO -->
        <div class="logo">
            <a href="/">
                <img src="{{ $activeLogoUrl }}" alt="{{ $activeName }} Logo">
            </a>
        </div>

        <!-- TITLE -->
        <h1>Customer Login</h1>
        <p class="subtitle">{{ $activeName }}</p>
        <div class="customer-label">👤 CUSTOMER PORTAL</div>

        <!-- ERROR -->
        @if ($errors->any())
            <div class="error" style="text-align:center; margin-bottom:18px; padding:12px; background:#fee2e2; border-radius:10px; border:1px solid #fca5a5;">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your email">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="remember"> Remember me
            </label>

            <button type="submit" class="button">Login as Customer</button>
        </form>

        <!-- LINKS -->
        <div class="links">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Forgot your password?</a>
            @endif
            @if (Route::has('register'))
                <div class="register">
                    Don't have an account? <a href="{{ route('register') }}">Register</a>
                </div>
            @endif
        </div>

        <!-- STAFF ACCESS -->
        <div class="staff-access">
            <div class="staff-title">STAFF ACCESS</div>
            <div class="staff-links">
                <a href="{{ url('/admin/login') }}" class="staff-link admin-link">Admin Portal</a>
                <a href="{{ url('/employee/login') }}" class="staff-link employee-link">Employee Portal</a>
            </div>
        </div>
    </div>

</body>
</html>