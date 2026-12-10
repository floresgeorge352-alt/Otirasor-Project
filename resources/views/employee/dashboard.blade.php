<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Employee Dashboard - Otirasor Beach and Resort</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #f4f7f9; color: #333; }
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; font-weight: 800; }

        .navbar { background: #0f4c5c; color: white; padding: 15px 6%; display: flex; justify-content: space-between; align-items: center; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); position: sticky; top: 0; z-index: 100; }
        .logo-section { display: flex; align-items: center; gap: 12px; }
        .logo-section img { width: 45px; height: 45px; object-fit: contain; background: white; border-radius: 50%; padding: 2px; }
        .logo-section h2 { font-size: 18px; margin: 0; color: white; }
        
        .nav-actions { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .nav-link-btn { color: white; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 8px; transition: 0.3s; background: rgba(255,255,255,0.1); position: relative; }
        .nav-link-btn:hover { background: rgba(255,255,255,0.2); }
        
        .notification-link { position: relative; color: white; text-decoration: none; font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; transition: 0.3s; }
        .notification-link:hover { color: #dff8ff; }
        .notification-badge { position: absolute; top: -8px; right: -12px; background: #e63946; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; }
        .chat-badge { background: #0284c7; }

        .logout-form button { background: #e74c3c; color: white; border: none; padding: 9px 18px; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; font-family: 'Poppins', sans-serif; }
        .logout-form button:hover { background: #c0392b; transform: translateY(-2px); }

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }

        .welcome { background: white; padding: 35px; border-radius: 16px; margin-bottom: 30px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); border-left: 6px solid #0f4c5c; }
        .welcome h1 { color: #0f4c5c; margin-bottom: 8px; font-size: 28px; }
        .welcome p { color: #666; font-size: 15px; font-weight: 300; }
        .portal-badge { display: inline-block; margin-top: 15px; background: #e8f6f8; color: #0f4c5c; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 700; letter-spacing: 1px; }
        .position-badge { display: inline-block; margin-top: 15px; margin-left: 8px; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 700; }

        .btn-my-attendance {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #0f4c5c;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(15, 76, 92, 0.2);
        }
        .btn-my-attendance:hover {
            background: #1a7287;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(15, 76, 92, 0.3);
        }

        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px; }
        .card { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); border: 1px solid #eef2f5; }
        .card h3 { color: #0f4c5c; margin-bottom: 15px; font-size: 16px; }
        .attendance-value { font-size: 24px; font-weight: 800; color: #1f2937; }
        .status { display: inline-block; margin-top: 12px; background: #fff4d8; color: #a36a00; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; }

        .info-card { margin-bottom: 25px; text-align: center; }
        
        .qr-placeholder { margin-top: 10px; padding: 35px 20px; background: #f8fcfd; border: 2px dashed #bce0e8; border-radius: 16px; text-align: center; }
        .qr-title { font-size: 20px; font-weight: 800; color: #0f4c5c; margin-bottom: 8px; font-family: 'Montserrat', sans-serif; }
        .qr-description { font-size: 14px; color: #666; margin-bottom: 20px; font-weight: 300; }
        #employee-qr { display: flex; justify-content: center; align-items: center; margin: 15px auto; padding: 15px; background: white; border-radius: 16px; width: fit-content; box-shadow: 0 6px 20px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
        .employee-qr-name { margin-top: 15px; font-size: 18px; font-weight: 800; color: #0f4c5c; font-family: 'Montserrat', sans-serif; }
        .qr-note { margin-top: 8px; font-size: 13px; color: #0284c7; font-weight: 600; background: #e0f2fe; padding: 8px 16px; border-radius: 20px; display: inline-block; }

        /* 🔔 3-MINUTE FLOATING TOAST NOTIFICATION CARD CONTAINER */
        #floating-toast-container {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 999999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 380px;
            width: 90%;
            pointer-events: none;
        }

        .toast-card-3min {
            pointer-events: auto;
            background: #ffffff;
            border-left: 6px solid #0284c7;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 12px 35px rgba(2, 132, 199, 0.25);
            border: 1px solid #e2e8f0;
            border-left-width: 6px;
            animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .toast-card-3min:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(2, 132, 199, 0.35);
        }

        .toast-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .toast-title { font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 14px; color: #0f4c5c; }
        .toast-close-btn { background: #f1f5f9; border: none; color: #64748b; font-weight: bold; font-size: 14px; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .toast-body { font-size: 13px; color: #1e293b; line-height: 1.45; }
        .toast-guest-name { font-weight: 800; color: #0f172a; }
        .toast-action { margin-top: 10px; font-size: 12px; font-weight: 800; color: #0284c7; display: flex; align-items: center; gap: 4px; font-family: 'Montserrat', sans-serif; }
        .toast-timer-bar { position: absolute; bottom: 0; left: 0; height: 4px; background: #0284c7; border-bottom-left-radius: 16px; width: 100%; animation: shrinkBar 180s linear forwards; }

        @keyframes slideInRight { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shrinkBar { from { width: 100%; } to { width: 0%; } }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 15px; }
            .nav-actions { width: 100%; justify-content: center; }
            .cards { grid-template-columns: 1fr; }
            .logo-section h2 { font-size: 16px; }
            .container { margin-top: 20px; }
            .welcome h1 { font-size: 24px; }
            .btn-my-attendance { width: 100%; justify-content: center; text-align: center; }
            #floating-toast-container { right: 5vw; left: 5vw; width: 90vw; }
        }
    </style>
</head>

<body>

<!-- 🔔 FLOATING TOAST CARDS CONTAINER FOR EMPLOYEE DASHBOARD -->
<div id="floating-toast-container"></div>

    @php
        $employee = auth()->user();
        $todayAttendance = \App\Models\Attendance::where('user_id', $employee->id)->whereDate('date', today())->first();
        $empPosition = $employee->position ?? 'General Staff';

        $unreadChatsCount = \App\Models\Message::where('sender_type', 'customer')->where('is_read', false)->count();
    @endphp

    <div class="navbar">
        <div class="logo-section">
            <img src="{{ asset('images/otirasor-logo.png') }}" alt="Otirasor Logo">
            <h2>Otirasor Beach and Resort</h2>
        </div>

        <div class="nav-actions">
            <!-- 💬 FRONT DESK / MANAGER LIVE CHAT LINK WITH UNREAD BADGE -->
            @if(in_array($empPosition, ['Front Desk / Cashier', 'Resort Supervisor / Manager'], true))
                <a href="{{ route('admin.chat.index') }}" class="nav-link-btn">
                    💬 Live Chat
                    <span class="notification-badge chat-badge" id="employee-chat-unread-badge" style="display: {{ $unreadChatsCount > 0 ? 'inline-flex' : 'none' }};">
                        {{ $unreadChatsCount }}
                    </span>
                </a>
            @endif

            <!-- ⚙️ SETTINGS LINK -->
            <a href="/profile" class="nav-link-btn">
                ⚙️ Settings
            </a>

            <a href="{{ route('employee.notifications') }}" class="notification-link">
                🔔 Notifications
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="notification-badge">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </a>

            <form method="POST" action="{{ route('logout') }}" class="logout-form" style="margin: 0;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="container" id="employee-dashboard-container">

        <div class="welcome">
            <h1>Welcome, {{ $employee->name }}! 👋</h1>
            <p>Welcome to the Otirasor Beach and Resort Employee Portal.</p>
            
            <div>
                <span class="portal-badge">EMPLOYEE PORTAL</span>
                <span class="position-badge">👔 Position: {{ $empPosition }}</span>
            </div>
            
            <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 20px;">
                <!-- 📋 STRICT FRONT DESK & MANAGER BOOKING ACCESS ONLY -->
                @if(in_array($empPosition, ['Front Desk / Cashier', 'Resort Supervisor / Manager'], true))
                    <a href="/admin/bookings" class="btn-my-attendance" style="background: #0284c7;">
                        📋 Manage Bookings &amp; Verification
                    </a>
                @endif

                <a href="{{ route('employee.my-attendance') }}" class="btn-my-attendance">
                    📅 View My Attendance History
                </a>
            </div>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Today's Attendance</h3>
                <div class="attendance-value">
                    @if($todayAttendance && $todayAttendance->time_in) Present @else Not yet recorded @endif
                </div>
                @if($todayAttendance && $todayAttendance->time_in)
                    <span class="status" style="background:#e6f7ef;color:#147a4b;">Present</span>
                @else
                    <span class="status">Pending</span>
                @endif
            </div>
            <div class="card">
                <h3>Time In</h3>
                <div class="attendance-value">
                    @if($todayAttendance && $todayAttendance->time_in)
                        {{ \Carbon\Carbon::parse($todayAttendance->time_in)->format('h:i A') }}
                    @else — @endif
                </div>
                <p style="margin-top:8px;color:#6b7280;font-size:14px;">
                    @if($todayAttendance && $todayAttendance->time_in) Time In recorded. @else No Time In recorded yet. @endif
                </p>
            </div>
            <div class="card">
                <h3>Time Out</h3>
                <div class="attendance-value">
                    @if($todayAttendance && $todayAttendance->time_out)
                        {{ \Carbon\Carbon::parse($todayAttendance->time_out)->format('h:i A') }}
                    @else — @endif
                </div>
                <p style="margin-top:8px;color:#6b7280;font-size:14px;">
                    @if($todayAttendance && $todayAttendance->time_out) Time Out recorded. @else No Time Out recorded yet. @endif
                </p>
            </div>
        </div>

        <!-- PERSONAL ATTENDANCE QR CODE ONLY -->
        <div class="card info-card">
            <div class="qr-placeholder">
                <div class="qr-title">📱 My Attendance QR Code</div>
                <p class="qr-description">Present this QR Code to the Front Desk Kiosk Station to Time In / Time Out.</p>
                
                <div id="employee-qr"></div>
                
                <div class="employee-qr-name">{{ $employee->name }}</div>
                <div class="qr-note">Scan this at Front Desk Kiosk for Attendance</div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        const employeeId = {{ (int) $employee->id }};
        const attendanceUrl = String(employeeId);
        if (typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById("employee-qr"), { text: attendanceUrl, width: 200, height: 200 });
        } else {
            document.getElementById("employee-qr").textContent = "QR code could not load.";
        }
    </script>

    <!-- 🔔 AUDIO CHIME & 3-MINUTE FLOATING CHAT TOAST SCRIPT -->
    <script>
        function playChime() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();

                osc.connect(gain);
                gain.connect(ctx.destination);

                osc.type = 'sine';
                osc.frequency.setValueAtTime(659.25, ctx.currentTime);
                osc.frequency.setValueAtTime(987.77, ctx.currentTime + 0.12);

                gain.gain.setValueAtTime(0.25, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.5);

                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.5);
            } catch(e) {
                console.log('Audio error:', e);
            }
        }

        let knownEmployeeUnreadChatCount = {{ $unreadChatsCount }};

        function checkEmployeeChatLive() {
            fetch('/admin/chat/messages/unread-check', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(data => {
                    if (data && data.unread_count > knownEmployeeUnreadChatCount) {
                        const latest = data.latest_message;
                        const senderName = latest ? (latest.sender ? latest.sender.name : 'Customer') : 'Customer';
                        const text = latest ? (latest.message || 'Sent an attachment') : 'Sent a message';
                        const userId = latest ? latest.user_id : '';

                        show3MinEmployeeChatToast(senderName, text, userId);
                    }

                    knownEmployeeUnreadChatCount = data ? data.unread_count : knownEmployeeUnreadChatCount;

                    const badge = document.getElementById('employee-chat-unread-badge');
                    if (badge) {
                        badge.textContent = knownEmployeeUnreadChatCount;
                        badge.style.display = knownEmployeeUnreadChatCount > 0 ? 'inline-flex' : 'none';
                    }
                })
                .catch(err => console.log('Chat check error:', err));
        }

        function show3MinEmployeeChatToast(senderName, textMessage, userId) {
            const container = document.getElementById('floating-toast-container');
            if (!container) return;

            const card = document.createElement('div');
            card.className = 'toast-card-3min';

            card.innerHTML = `
                <div class="toast-header">
                    <div class="toast-title">💬 New Live Chat Message!</div>
                    <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.toast-card-3min').remove();">✕</button>
                </div>
                <div class="toast-body">
                    <span class="toast-guest-name">${senderName}</span>: "${textMessage}"
                </div>
                <div class="toast-action">
                    <span>Click to open Live Chat</span> →
                </div>
                <div class="toast-timer-bar"></div>
            `;

            card.addEventListener('click', function() {
                window.location.href = `/admin/chat?user_id=${userId}`;
            });

            container.appendChild(card);
            playChime();

            setTimeout(() => {
                if (card && card.parentNode) {
                    card.style.opacity = '0';
                    card.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => card.remove(), 500);
                }
            }, 180000);
        }
    </script>

    {{-- 🚀 SMART REAL-TIME AUTO-SYNC SCRIPT FOR EMPLOYEE DASHBOARD (Every 3 seconds) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            setInterval(function () {
                checkEmployeeChatLive();

                fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const newDoc = parser.parseFromString(html, 'text/html');

                    const newCards = newDoc.querySelector('.cards');
                    const currentCards = document.querySelector('.cards');

                    if (newCards && currentCards && newCards.innerHTML !== currentCards.innerHTML) {
                        currentCards.innerHTML = newCards.innerHTML;
                    }
                })
                .catch(err => console.log('Employee live sync error:', err));
            }, 3000);
        });
    </script>

</body>
</html>