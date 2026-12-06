<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - Otirasor Beach and Resort</title>
    @vite(['resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', Arial, sans-serif; background: #f4f6f8; color: #1f2937; min-height: 100vh; }
        
        nav { background: #ffffff; border-bottom: 1px solid #e5e7eb; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; gap: 20px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03); position: sticky; top: 0; z-index: 100; }
        .nav-brand { display: flex; align-items: center; gap: 12px; }
        .nav-brand img { width: 48px; height: 48px; object-fit: contain; }
        .nav-title { display: flex; flex-direction: column; gap: 3px; }
        .nav-title strong { color: #023e8a; font-size: 18px; font-family: 'Montserrat', sans-serif; }
        .nav-title span { color: #6b7280; font-size: 12px; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        nav a { color: #374151; text-decoration: none; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; }
        nav a:hover { background: #eff6ff; color: #0077b6; }
        .logout-btn { background: none; border: none; color: #374151; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .logout-btn:hover { background: #fff1f2; color: #c62828; }

        .container { max-width: 800px; margin: 35px auto; padding: 0 20px 50px; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; background: #ffffff; color: #0077b6; border: 1px solid #cbd5e1; text-decoration: none; padding: 10px 18px; border-radius: 8px; margin-bottom: 25px; font-weight: bold; font-size: 14px; transition: 0.2s; box-shadow: 0 2px 6px rgba(0,0,0,0.03); }
        .back-btn:hover { background: #e0f2fe; }

        .card { background: white; border-radius: 18px; padding: 35px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .card-header { border-bottom: 2px solid #f1f5f9; padding-bottom: 18px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .card-title { color: #023e8a; font-size: 22px; font-weight: 800; font-family: 'Montserrat', sans-serif; display: flex; align-items: center; gap: 10px; }
        .card-subtitle { color: #64748b; font-size: 14px; margin-top: 4px; }

        .badge-2fa { display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-active { background: #e6f7ef; color: #12805c; border: 1px solid #a8e0c2; }
        .badge-warning { background: #fff4d8; color: #b7791f; border: 1px solid #f0d58a; }
        .badge-inactive { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }

        .success { background: #d4edda; color: #155724; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; border: 1px solid #f5c6cb; }

        .btn { background: #023e8a; color: white; border: none; padding: 12px 24px; border-radius: 9px; cursor: pointer; font-weight: 700; font-size: 14px; transition: 0.2s; font-family: 'Poppins', sans-serif; display: inline-flex; align-items: center; gap: 8px; }
        .btn:hover { background: #0077b6; transform: translateY(-1px); }
        .btn-danger { background: #ef4444; }
        .btn-danger:hover { background: #dc2626; }
        .btn-secondary { background: #64748b; }
        .btn-secondary:hover { background: #475569; }

        .qr-container { background: #f8fafc; padding: 25px; border-radius: 14px; text-align: center; margin: 20px 0; border: 1px dashed #cbd5e1; }
        .qr-container svg { max-width: 220px; height: auto; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); background: white; padding: 10px; }

        .secret-key-box { background: #f1f5f9; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: monospace; font-size: 14px; color: #0f172a; word-break: break-all; margin: 12px 0 20px; }

        .code-input { width: 100%; max-width: 320px; padding: 12px; border: 2px solid #cbd5e1; border-radius: 10px; font-size: 22px; letter-spacing: 6px; text-align: center; font-weight: bold; font-family: monospace; outline: none; transition: 0.2s; }
        .code-input:focus { border-color: #023e8a; box-shadow: 0 0 0 3px rgba(2, 62, 138, 0.12); }

        .recovery-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; background: #f8fafc; padding: 20px; border-radius: 12px; margin: 18px 0; border: 1px solid #e2e8f0; }
        .recovery-code { font-family: monospace; background: white; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: bold; color: #1e293b; text-align: center; }

        @media (max-width: 650px) {
            nav { padding: 12px 15px; flex-direction: column; gap: 12px; text-align: center; }
            .nav-links { width: 100%; justify-content: center; flex-wrap: wrap; }
            .recovery-grid { grid-template-columns: 1fr; }
            .container { padding: 0 14px; }
            .card { padding: 22px; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Otirasor Beach and Resort Logo">
        <div class="nav-title">
            <strong>Otirasor Beach and Resort</strong>
            <span>Administration Portal</span>
        </div>
    </div>

    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>
        <a href="/profile">👤 Profile</a>
        <a href="/admin/notifications">🔔 Notifications</a>
        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <a href="/profile" class="back-btn">← Back to Profile Settings</a>

    <div class="card">
        <div class="card-header">
            <div>
                <h1 class="card-title">🔐 Two-Factor Authentication (2FA)</h1>
                <p class="card-subtitle">Add an extra layer of security to your admin account using Authenticator App (Google Authenticator / Authy).</p>
            </div>
            <div>
                @if(! $user->two_factor_secret)
                    <span class="badge-2fa badge-inactive">Disabled</span>
                @elseif(! $user->two_factor_confirmed_at)
                    <span class="badge-2fa badge-warning">Action Needed</span>
                @else
                    <span class="badge-2fa badge-active">Protected</span>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="success">✓ {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $e)
                    <div>⚠️ {{ $e }}</div>
                @endforeach
            </div>
        @endif

        @if(! $user->two_factor_secret)
            {{-- 1. NOT ENABLED YET --}}
            <p style="color: #475569; font-size: 14px; margin-bottom: 20px; line-height: 1.6;">
                When two-factor authentication is enabled, you will be prompted for a secure 6-digit one-time passcode from your phone's Authenticator application during login.
            </p>
            <form method="POST" action="{{ route('two-factor.enable') }}">
                @csrf
                <button type="submit" class="btn">🛡️ Enable 2FA Security</button>
            </form>

        @elseif(! $user->two_factor_confirmed_at)
            {{-- 2. ENABLED BUT PENDING CONFIRMATION --}}
            <p style="color: #023e8a; font-weight: bold; font-size: 15px;">Step 1: Scan QR Code with Authenticator App</p>
            <p style="color: #64748b; font-size: 13px; margin-top: 4px;">Open Google Authenticator or Authy on your mobile phone and scan the QR code below:</p>

            <div class="qr-container">
                {!! $user->twoFactorQrCodeSvg() !!}
            </div>

            <p style="font-size: 12px; color: #64748b;">Secret key (if you cannot scan QR code):</p>
            <div class="secret-key-box">{{ decrypt($user->two_factor_secret) }}</div>

            <p style="color: #023e8a; font-weight: bold; font-size: 15px; margin-top: 20px;">Step 2: Enter 6-Digit Code to Confirm</p>
            <form method="POST" action="{{ route('two-factor.confirm') }}" style="margin-top: 10px;">
                @csrf
                <input type="text" name="code" class="code-input" placeholder="123456" maxlength="6" autocomplete="off" required autofocus>
                <br><br>
                <button type="submit" class="btn">✅ Confirm &amp; Enable 2FA</button>
            </form>

        @else
            {{-- 3. FULLY ENABLED & ACTIVE --}}
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 18px; border-radius: 12px; color: #166534; margin-bottom: 25px;">
                <p style="font-weight: 800; font-size: 15px;">✅ Two-factor authentication is active and protecting your account.</p>
                <p style="font-size: 13px; margin-top: 4px; color: #15803d;">Every login will require a 6-digit OTP code generated by your Authenticator app.</p>
            </div>

            <h3 style="color: #023e8a; font-size: 16px; font-weight: bold; margin-bottom: 6px;">🔑 Emergency Recovery Codes</h3>
            <p style="color: #64748b; font-size: 13px; margin-bottom: 12px;">Store these recovery codes in a safe place. If you lose your phone, you can use these codes to regain access to your admin account.</p>

            <div class="recovery-grid">
                @foreach($user->recoveryCodes() as $code)
                    <div class="recovery-code">{{ $code }}</div>
                @endforeach
            </div>

            <div style="margin-top: 25px; display: flex; gap: 10px; flex-wrap: wrap;">
                <form method="POST" action="{{ route('two-factor.regenerate-codes') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">🔄 Regenerate Recovery Codes</button>
                </form>

                <form method="POST" action="{{ route('two-factor.disable') }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to disable 2FA? Your account will be less secure.');">
                    @csrf
                    <button type="submit" class="btn btn-danger">🚫 Disable 2FA</button>
                </form>
            </div>
        @endif
    </div>
</div>

</body>
</html>