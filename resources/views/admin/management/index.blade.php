<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        Management - Otirasor Beach
    </title>

    @vite(['resources/js/app.js'])

    <style>

        /* =========================================
           RESET
        ========================================== */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        /* =========================================
           BODY
        ========================================== */

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #1f2937;
        }


        /* =========================================
           NAVBAR
        ========================================== */

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;

            padding: 15px 40px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 20px;
        }


        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }


        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }


        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }


        .brand-title {
            color: #023e8a;
            font-size: 18px;
            font-weight: bold;
        }


        .brand-subtitle {
            color: #6b7280;
            font-size: 12px;
        }


        .navbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }


        .navbar-right a {
            color: #374151;
            text-decoration: none;

            padding: 9px 13px;

            border-radius: 8px;

            font-size: 14px;
            font-weight: 600;

            transition: 0.2s ease;
            position: relative;
            display: inline-flex;
            align-items: center;
        }


        .navbar-right a:hover {
            background: #eff6ff;
            color: #0077b6;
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
        .chat-badge { background: #0284c7; }


        /* =========================================
           MAIN CONTAINER
        ========================================== */

        .container {
            max-width: 1150px;

            margin: 35px auto;

            padding: 0 20px 45px;
        }


        /* =========================================
           BACK BUTTON
        ========================================== */

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            background: #ffffff;

            color: #0077b6;

            border: 1px solid #dbeafe;

            text-decoration: none;

            padding: 10px 16px;

            border-radius: 9px;

            font-size: 14px;
            font-weight: 600;

            margin-bottom: 22px;

            transition: 0.2s ease;
        }


        .back-btn:hover {
            background: #eff6ff;
            border-color: #bfdbfe;
        }


        /* =========================================
           PAGE HEADER
        ========================================== */

        .page-header {
            margin-bottom: 25px;
        }


        .page-title {
            color: #023e8a;

            font-size: 30px;

            margin-bottom: 7px;
        }


        .page-description {
            color: #6b7280;

            font-size: 14px;

            line-height: 1.6;
        }


        /* =========================================
           MANAGEMENT GRID
        ========================================== */

        .management-grid {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 16px;

            max-width: 820px;
        }


        /* =========================================
           MANAGEMENT CARD
        ========================================== */

        .card {
            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 14px;

            padding: 20px;

            min-height: 205px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            box-shadow:
                0 2px 8px
                rgba(15, 23, 42, 0.05);

            transition: 0.2s ease;
        }


        .card:hover {
            border-color: #bfdbfe;

            box-shadow:
                0 6px 18px
                rgba(15, 23, 42, 0.09);

            transform: translateY(-2px);
        }


        /* =========================================
           CARD ICON
        ========================================== */

        .card-icon {
            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #eff6ff;

            border-radius: 11px;

            font-size: 22px;

            margin-bottom: 15px;
        }


        /* =========================================
           CARD TITLE
        ========================================== */

        .card h3 {
            color: #023e8a;

            font-size: 18px;

            margin-bottom: 8px;
        }


        /* =========================================
           CARD DESCRIPTION
        ========================================== */

        .card p {
            color: #6b7280;

            line-height: 1.5;

            font-size: 13px;

            margin-bottom: 18px;
        }


        /* =========================================
           CARD BUTTON
        ========================================== */

        .btn {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 6px;

            width: 100%;

            background: #023e8a;

            color: #ffffff;

            text-decoration: none;

            padding: 10px 15px;

            border-radius: 8px;

            text-align: center;

            font-size: 13px;

            font-weight: bold;

            border: none;

            cursor: pointer;

            font-family: Arial, sans-serif;

            transition: 0.2s ease;
        }


        .btn:hover {
            background: #0077b6;
        }


        /* =========================================
           CARD ACCENTS (UNIFORM NAVY BLUE MATCH)
        ========================================== */

        .bookings-card .card-icon {
            background: #eff6ff;
        }


        .accommodations-card .card-icon {
            background: #ecfeff;
        }


        .reports-card .card-icon {
            background: #f5f3ff;
        }


        .notifications-card .card-icon {
            background: #fff7ed;
        }


        .gallery-card .card-icon {
            background: #faf5ff;
        }


        .backups-card .card-icon {
            background: #fef3c7;
        }


        .fees-card .card-icon {
            background: #dcfce7;
        }

        .profile-card .card-icon {
            background: #e0f2fe;
        }

        .settings-card .card-icon {
            background: #e0f2fe;
        }

        .audit-card .card-icon {
            background: #fee2e2;
        }

        /* 🔒 SECURITY PASSWORD VERIFICATION MODAL */
        .security-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.65);
            z-index: 999999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .security-modal-box {
            background: #ffffff;
            width: 90%;
            max-width: 440px;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            position: relative;
            border: 1px solid #cbd5e1;
        }

        .security-modal-close {
            position: absolute;
            top: 15px;
            right: 18px;
            background: none;
            border: none;
            font-size: 24px;
            color: #64748b;
            cursor: pointer;
            font-weight: bold;
        }

        .security-modal-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .security-lock-icon {
            width: 55px;
            height: 55px;
            background: #e0f2fe;
            color: #023e8a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 12px;
        }

        .security-modal-header h3 {
            color: #023e8a;
            font-size: 20px;
            margin-bottom: 6px;
        }

        .security-modal-header p {
            color: #64748b;
            font-size: 13px;
        }

        .security-modal-box label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 6px;
        }

        .security-modal-box input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            margin-bottom: 12px;
        }

        .security-modal-box input[type="password"]:focus {
            border-color: #023e8a;
            box-shadow: 0 0 0 3px rgba(2, 62, 138, 0.1);
        }

        .security-error-text {
            color: #dc2626;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .security-btn-group {
            display: flex;
            gap: 10px;
        }

        .btn-verify-security {
            flex: 1;
            background: #023e8a;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-verify-security:hover {
            background: #0077b6;
        }

        .btn-cancel-security {
            background: #f1f5f9;
            color: #475569;
            padding: 12px 18px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        /* 🔔 3-MINUTE FLOATING TOAST CARDS CONTAINER */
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
            border-left: 6px solid #0077b6;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 12px 35px rgba(0, 119, 182, 0.25);
            border: 1px solid #cbd5e1;
            border-left-width: 6px;
            animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .toast-card-3min:hover { transform: translateY(-3px); box-shadow: 0 16px 40px rgba(0, 119, 182, 0.35); }
        .toast-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .toast-title { font-weight: 800; font-size: 14px; color: #023e8a; }
        .toast-close-btn { background: #f1f5f9; border: none; color: #64748b; font-weight: bold; font-size: 14px; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .toast-body { font-size: 13px; color: #1e293b; line-height: 1.45; }
        .toast-guest-name { font-weight: 700; color: #0f172a; }
        .toast-action { margin-top: 10px; font-size: 12px; font-weight: 700; color: #0077b6; display: flex; align-items: center; gap: 4px; }
        .toast-timer-bar { position: absolute; bottom: 0; left: 0; height: 4px; background: #0077b6; border-bottom-left-radius: 16px; width: 100%; animation: shrinkBar 180s linear forwards; }

        @keyframes slideInRight { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shrinkBar { from { width: 100%; } to { width: 0%; } }

        /* =========================================
           MOBILE
        ========================================== */

        @media (max-width: 700px) {

            .management-grid {
                grid-template-columns: 1fr;

                max-width: 100%;
            }

            #floating-toast-container { right: 5vw; left: 5vw; width: 90vw; }

        }


        @media (max-width: 600px) {

            .navbar {
                padding: 14px 20px;

                align-items: flex-start;
            }


            .navbar-right {
                display: none;
            }


            .container {
                margin: 25px auto;

                padding:
                    0 15px 30px;
            }


            .page-title {
                font-size: 26px;
            }


            .management-grid {
                gap: 14px;
            }


            .card {
                min-height: 190px;
            }

        }

    </style>

</head>


<body>

<div id="floating-toast-container"></div>

@php
    $unreadChatCount = \App\Models\Message::where('sender_type', 'customer')->where('is_read', false)->count();
    $pendingBookingsCount = \App\Models\Booking::where('status', 'Pending')->count();
@endphp

    <!-- =========================================
         NAVBAR
    ========================================== -->

    <nav class="navbar">


        <div class="brand">

            <img
                src="{{ asset('images/otirasor-logo.png') }}?v={{ filemtime(public_path('images/otirasor-logo.png')) }}"
                alt="Otirasor Beach and Resort Logo"
            >


            <div class="brand-text">

                <div class="brand-title">
                    Otirasor Beach and Resort
                </div>


                <div class="brand-subtitle">
                    Admin Portal
                </div>

            </div>

        </div>


        <div class="navbar-right">

            <a href="/admin/dashboard">
                🏠 Dashboard
            </a>

            <!-- 💬 LIVE CHAT WITH UNREAD BADGE -->
            <a href="{{ route('admin.chat.index') }}">
                💬 Live Chat
                <span class="notification-badge chat-badge" id="admin-mgmt-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                    {{ $unreadChatCount }}
                </span>
            </a>

            <!-- 📋 BOOKINGS WITH UNREAD BADGE -->
            <a href="/admin/bookings">
                📋 Bookings
                <span class="notification-badge" id="admin-mgmt-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                    {{ $pendingBookingsCount }}
                </span>
            </a>

            <a href="/admin/notifications">
                🔔 Notifications
            </a>

        </div>

    </nav>


    <!-- =========================================
         MAIN
    ========================================== -->

    <div class="container">


        <a
            href="/admin/dashboard"
            class="back-btn"
        >
            ← Back to Dashboard
        </a>


        <!-- =========================================
             PAGE HEADER
        ========================================== -->

        <div class="page-header">

            <h1 class="page-title">
                Management
            </h1>


            <p class="page-description">
                Manage the different areas of the
                Otirasor Beach and Resort system.
            </p>

        </div>


        <!-- =========================================
             MANAGEMENT CARDS
        ========================================== -->

        <div class="management-grid">


            <!-- =====================================
                 BOOKINGS
            ====================================== -->

            <div class="card bookings-card">

                <div>

                    <div class="card-icon">
                        📋
                    </div>


                    <h3>
                        Bookings
                    </h3>


                    <p>
                        Manage customer bookings,
                        reservations, and booking status.
                    </p>

                </div>


                <a
                    href="/admin/bookings"
                    class="btn"
                >
                    Manage Bookings →
                </a>

            </div>


            <!-- =====================================
                 ACCOMMODATIONS
            ====================================== -->

            <div class="card accommodations-card">

                <div>

                    <div class="card-icon">
                        🏨
                    </div>


                    <h3>
                        Accommodations
                    </h3>


                    <p>
                        Manage rooms, cottages,
                        function halls, prices,
                        and availability.
                    </p>

                </div>


                <a
                    href="/admin/accommodations"
                    class="btn"
                >
                    Manage Accommodations →
                </a>

            </div>


            <!-- =====================================
                 PROFILE & 2FA SECURITY (PASSWORD LOCKED)
            ====================================== -->

            <div class="card profile-card" style="border-left: 4px solid #023e8a;">

                <div>

                    <div class="card-icon">
                        🔐
                    </div>


                    <h3>
                        Profile & 2FA Security
                    </h3>


                    <p>
                        Manage admin profile, update
                        password, and configure Two-Factor
                        Authentication (2FA).
                    </p>

                </div>


                <button
                    type="button"
                    class="btn"
                    onclick="openSecurityModal('/profile')"
                >
                    🔒 Manage Profile & 2FA →
                </button>

            </div>


            <!-- =====================================
                 RESORT BRANDING & SETTINGS (UNIFORM BLUE STYLE)
            ====================================== -->

            <div class="card settings-card" style="border-left: 4px solid #023e8a;">

                <div>

                    <div class="card-icon">
                        🏷️
                    </div>


                    <h3>
                        Resort Branding & Settings
                    </h3>


                    <p>
                        Update resort logo, resort name,
                        phone number, email, and tagline
                        without touching code.
                    </p>

                </div>


                <a
                    href="{{ route('admin.settings.index') }}"
                    class="btn"
                >
                    Manage Branding & Settings →
                </a>

            </div>


            <!-- =====================================
                 FEES (ENTRANCE & SWIMMING)
            ====================================== -->

            <div class="card fees-card">

                <div>

                    <div class="card-icon">
                        💵
                    </div>


                    <h3>
                        Entrance & Swimming Fees
                    </h3>


                    <p>
                        Manage per-head entrance
                        and swimming fees, and
                        view the change history.
                    </p>

                </div>


                <a
                    href="{{ route('admin.fees.index') }}"
                    class="btn"
                >
                    Manage Fees →
                </a>

            </div>


            <!-- =====================================
                 REPORTS
            ====================================== -->

            <div class="card reports-card">

                <div>

                    <div class="card-icon">
                        📊
                    </div>


                    <h3>
                        Reports
                    </h3>


                    <p>
                        View booking, payment,
                        and resort management reports.
                    </p>

                </div>


                <a
                    href="/admin/reports"
                    class="btn"
                >
                    View Reports →
                </a>

            </div>


            <!-- =====================================
                 NOTIFICATIONS
            ====================================== -->

            <div class="card notifications-card">

                <div>

                    <div class="card-icon">
                        🔔
                    </div>


                    <h3>
                        Notifications
                    </h3>


                    <p>
                        View and manage system
                        notifications and booking alerts.
                    </p>

                </div>


                <a
                    href="/admin/notifications"
                    class="btn"
                >
                    View Notifications →
                </a>

            </div>


            <!-- =====================================
                 GALLERY
            ====================================== -->

            <div class="card gallery-card">

                <div>

                    <div class="card-icon">
                        🖼️
                    </div>


                    <h3>
                        Manage Gallery
                    </h3>


                    <p>
                        Upload, view, and delete
                        photos for the customer gallery.
                    </p>

                </div>


                <a
                    href="{{ route('admin.gallery.index') }}"
                    class="btn"
                >
                    Manage Gallery →
                </a>

            </div>


            <!-- =====================================
                 DATABASE BACKUPS (PASSWORD LOCKED)
            ====================================== -->

            <div class="card backups-card" style="border-left: 4px solid #023e8a;">

                <div>

                    <div class="card-icon">
                        🗄️
                    </div>


                    <h3>
                        Database Backups
                    </h3>


                    <p>
                        Create, download, and restore
                        database backups. View history
                        and manage retention.
                    </p>

                </div>


                <button
                    type="button"
                    class="btn"
                    onclick="openSecurityModal('{{ route('admin.backups.index') }}')"
                >
                    🔒 Manage Backups →
                </button>

            </div>


            <!-- =====================================
                 AUDIT LOGS (PASSWORD LOCKED)
            ====================================== -->

            <div class="card audit-card" style="border-left: 4px solid #023e8a;">

                <div>

                    <div class="card-icon">
                        📜
                    </div>


                    <h3>
                        Audit Logs
                    </h3>


                    <p>
                        Track all admin actions,
                        approvals, rejections, and
                        security logs.
                    </p>

                </div>


                <button
                    type="button"
                    class="btn"
                    onclick="openSecurityModal('{{ route('admin.audit-logs') }}')"
                >
                    🔒 View Audit Logs →
                </button>

            </div>


        </div>

    </div>

    <!-- 🔒 UNIFIED SECURITY PASSWORD VERIFICATION MODAL -->
    <div id="securityModal" class="security-modal-overlay">
        <div class="security-modal-box">
            <button type="button" class="security-modal-close" onclick="closeSecurityModal()">&times;</button>
            <div class="security-modal-header">
                <div class="security-lock-icon">🔒</div>
                <h3>Security Re-Authentication</h3>
                <p>Enter your Admin password to open protected settings.</p>
            </div>
            
            <form id="securityAuthForm" onsubmit="verifyAdminPassword(event)">
                <div style="margin-bottom: 15px;">
                    <label for="admin_password">Admin Password</label>
                    <input type="password" id="admin_password" name="password" placeholder="Enter Admin Password..." required autocomplete="current-password">
                    <div id="securityError" class="security-error-text" style="display: none;"></div>
                </div>

                <div class="security-btn-group">
                    <button type="submit" id="securitySubmitBtn" class="btn-verify-security">Unlock &amp; Proceed →</button>
                    <button type="button" class="btn-cancel-security" onclick="closeSecurityModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

<script>
    let pendingTargetUrl = '/profile';

    function openSecurityModal(targetUrl = '/profile') {
        pendingTargetUrl = targetUrl;
        document.getElementById('securityModal').style.display = 'flex';
        document.getElementById('admin_password').value = '';
        document.getElementById('securityError').style.display = 'none';
        setTimeout(() => document.getElementById('admin_password').focus(), 100);
    }

    function closeSecurityModal() {
        document.getElementById('securityModal').style.display = 'none';
    }

    function verifyAdminPassword(event) {
        event.preventDefault();
        const password = document.getElementById('admin_password').value;
        const errorDiv = document.getElementById('securityError');
        const submitBtn = document.getElementById('securitySubmitBtn');

        submitBtn.textContent = 'Verifying...';
        submitBtn.disabled = true;
        errorDiv.style.display = 'none';

        fetch('/admin/verify-security-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ password: password })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = pendingTargetUrl;
            } else {
                errorDiv.textContent = data.message || 'Incorrect password. Access denied.';
                errorDiv.style.display = 'block';
                submitBtn.textContent = 'Unlock & Proceed →';
                submitBtn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            errorDiv.textContent = 'Verification error. Please try again.';
            errorDiv.style.display = 'block';
            submitBtn.textContent = 'Unlock & Proceed →';
            submitBtn.disabled = false;
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSecurityModal();
    });
</script>

<!-- 🔔 AUDIO CHIME & 3-MINUTE FLOATING TOAST NOTIFICATION CARD SCRIPT -->
<script>
    function playChime() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, ctx.currentTime);
            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.15);

            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.6);

            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.6);
        } catch(e) {
            console.log('Audio error:', e);
        }
    }

    function show3MinBookingToast(guestName, bookingId) {
        const container = document.getElementById('floating-toast-container');
        if (!container) return;

        const card = document.createElement('div');
        card.className = 'toast-card-3min';
        
        card.innerHTML = `
            <div class="toast-header">
                <div class="toast-title">🆕 New Booking Received!</div>
                <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.toast-card-3min').remove();">✕</button>
            </div>
            <div class="toast-body">
                <span class="toast-guest-name">${guestName}</span> has just submitted a new booking request!
            </div>
            <div class="toast-action">
                <span>Click to view booking details</span> →
            </div>
            <div class="toast-timer-bar"></div>
        `;

        card.addEventListener('click', function() {
            window.location.href = `/admin/bookings?booking_id=${bookingId}`;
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

    function show3MinChatToast(senderName, textMessage, userId) {
        const container = document.getElementById('floating-toast-container');
        if (!container) return;

        const card = document.createElement('div');
        card.className = 'toast-card-3min';
        card.style.borderLeftColor = '#0284c7';

        card.innerHTML = `
            <div class="toast-header">
                <div class="toast-title" style="color: #023e8a;">💬 New Live Chat Message!</div>
                <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.toast-card-3min').remove();">✕</button>
            </div>
            <div class="toast-body">
                <span class="toast-guest-name">${senderName}</span>: "${textMessage}"
            </div>
            <div class="toast-action" style="color: #0284c7;">
                <span>Click to open Live Chat</span> →
            </div>
            <div class="toast-timer-bar" style="background: #0284c7;"></div>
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

    let knownUnreadChatCount = {{ $unreadChatCount }};
    let knownPendingBookingCount = {{ $pendingBookingsCount }};

    function checkAdminLiveEvents() {
        // 1. Live Chat Unread & Toast Poller
        fetch('/admin/chat/messages/unread-check', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => {
                if (data && data.unread_count > knownUnreadChatCount) {
                    const latest = data.latest_message;
                    const senderName = latest ? (latest.sender ? latest.sender.name : 'Customer') : 'Customer';
                    const text = latest ? (latest.message || 'Sent an attachment') : 'Sent a message';
                    const userId = latest ? latest.user_id : '';

                    show3MinChatToast(senderName, text, userId);
                }

                knownUnreadChatCount = data ? data.unread_count : knownUnreadChatCount;

                const chatBadge = document.getElementById('admin-mgmt-chat-badge');
                if (chatBadge) {
                    chatBadge.textContent = knownUnreadChatCount;
                    chatBadge.style.display = knownUnreadChatCount > 0 ? 'inline-flex' : 'none';
                }
            })
            .catch(err => console.log('Chat check error:', err));

        // 2. New Booking Unread & Toast Poller
        fetch('/admin/bookings?filter=pending', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');
                const newPendingCount = newDoc.querySelectorAll('.booking').length;

                if (newPendingCount > knownPendingBookingCount) {
                    const firstBooking = newDoc.querySelector('.booking');
                    if (firstBooking) {
                        const nameEl = firstBooking.querySelector('.guest-info h2');
                        const guestName = nameEl ? nameEl.textContent.trim() : 'New Guest';
                        const bookingId = firstBooking.dataset.bookingId || '';
                        
                        show3MinBookingToast(guestName, bookingId);
                    }
                }

                knownPendingBookingCount = newPendingCount;

                const bookingBadge = document.getElementById('admin-mgmt-booking-badge');
                if (bookingBadge) {
                    bookingBadge.textContent = knownPendingBookingCount;
                    bookingBadge.style.display = knownPendingBookingCount > 0 ? 'inline-flex' : 'none';
                }
            })
            .catch(err => console.log('Booking check error:', err));
    }

    document.addEventListener('DOMContentLoaded', function() {
        setInterval(checkAdminLiveEvents, 3000);
    });
</script>

</body>

</html>