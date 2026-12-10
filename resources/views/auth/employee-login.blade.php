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

    <title>Employee Login | {{ $activeName }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        /* 🌊 GORGEOUS OCEAN BLUE SHADE OVERLAY FOR EMPLOYEE LOGIN */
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

        .portal-badge {
            background: #e0f2fe;
            color: #0284c7;
            border: 1px solid #bae6fd;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            display: inline-block;
            margin-bottom: 15px;
            letter-spacing: 0.5px;
        }

        .auth-title {
            font-family: 'Montserrat', sans-serif;
            color: #023e8a;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .auth-subtitle {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: 0.2s;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: #0284c7;
            background: white;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        .remember-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .remember-flex label {
            color: #475569;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #0284c7;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
        }

        .btn-submit:hover {
            background: #0369a1;
            transform: translateY(-2px);
        }

        .error-alert {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: left;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #0284c7;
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

    <div class="portal-badge">👔 EMPLOYEE PORTAL</div>

    <h1 class="auth-title">Employee Login</h1>
    <p class="auth-subtitle">{{ $activeName }}</p>

    @if ($errors->any())
        <div class="error-alert">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/employee/login">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter employee email" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div class="remember-flex">
            <label>
                <input type="checkbox" name="remember" style="accent-color: #0284c7;"> Remember me
            </label>
        </div>

        <button type="submit" class="btn-submit">
            Login as Employee
        </button>
    </form>

    <a href="/login" class="back-link">
        ← Customer Login
    </a>
</div>

</body>
</html>