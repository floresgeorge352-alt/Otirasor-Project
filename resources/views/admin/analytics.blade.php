<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Analytics - Otirasor Beach and Resort</title>

    @vite(['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f8fc; color: #263746; min-height: 100vh; }
        a { text-decoration: none; }

        nav { background: #023e8a; min-height: 76px; padding: 0 5%; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12); position: sticky; top: 0; z-index: 100; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-logo { width: 58px; height: 58px; display: flex; align-items: center; justify-content: center; }
        .brand-logo img { width: 100%; height: 100%; object-fit: contain; }
        .brand-title { font-size: 18px; font-weight: 700; }
        .brand-subtitle { font-size: 11px; opacity: 0.8; margin-top: 4px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a { color: white; padding: 10px 12px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s; position: relative; display: inline-flex; align-items: center; }
        .nav-links a:hover { background: rgba(255, 255, 255, 0.13); }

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

        .container { max-width: 1180px; margin: 34px auto; padding: 0 22px 45px; }

        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        
        .btn-back { background: white; color: #023e8a; padding: 10px 18px; border-radius: 8px; font-weight: bold; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #dce8ed; }
        .btn-back:hover { background: #e3eaf1; }

        .year-form select { padding: 9px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: Arial; font-size: 14px; font-weight: bold; color: #023e8a; background: white; cursor: pointer; outline: none; }

        .section-title { color: #023e8a; font-size: 24px; font-weight: 700; margin-bottom: 5px; }
        .section-description { color: #7a8793; font-size: 14px; margin-bottom: 25px; }

        .chart-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .chart-grid.full { grid-template-columns: 1fr; }
        .recent-card { background: white; border: 1px solid #e1e9f0; border-radius: 14px; padding: 22px; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045); }
        .chart-title { color: #023e8a; margin-bottom: 15px; font-size: 18px; font-weight: bold; }

        /* === ATTENDANCE CARDS === */
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; border: 1px solid #e1e9f0; border-radius: 14px; padding: 20px; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045); border-left-width: 6px; border-left-style: solid; }
        .stat-label { font-size: 13px; color: #7a8793; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; }
        .stat-value { font-size: 30px; font-weight: 800; }
        .stat-unit { font-size: 14px; color: #7a8793; font-weight: normal; }
        
        .border-red { border-left-color: #ef4444; }
        .border-blue { border-left-color: #3b82f6; }
        .border-yellow { border-left-color: #f59e0b; }
        .border-green { border-left-color: #10b981; }
        
        .text-red { color: #dc2626; }
        .text-blue { color: #2563eb; }
        .text-yellow { color: #d97706; }
        .text-green { color: #059669; }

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

        /* RESPONSIVE MOBILE STYLING FOR NAVBAR & CHARTS */
        @media (max-width: 850px) {
            nav {
                padding: 12px 15px;
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }
            .brand { justify-content: center; }
            .nav-links { width: 100%; justify-content: center; flex-wrap: wrap; gap: 8px 10px; }
            .nav-links a { font-size: 12px; padding: 6px 12px; background: rgba(255,255,255,0.15); border-radius: 20px; }

            .header-flex { flex-direction: column; align-items: stretch; gap: 12px; }
            .btn-back { width: 100%; justify-content: center; text-align: center; }
            .chart-grid { grid-template-columns: 1fr; }
            .stat-grid { grid-template-columns: 1fr; }
            
            #analytics-search { width: 100% !important; }
            .no-print { flex-direction: column; align-items: stretch; gap: 12px !important; }
            .no-print > div { width: 100%; flex-direction: column; }
            .no-print a { width: 100%; justify-content: center; text-align: center; }
            #floating-toast-container { right: 5vw; left: 5vw; width: 90vw; }
        }

        /* === PRINT STYLES PARA SA BUONG PAGE === */
        @media print {
            nav, .btn-back, .year-form, .no-print, #floating-toast-container {
                display: none !important;
            }
            .container { 
                margin: 0 !important; 
                padding: 0 !important; 
                max-width: 100% !important; 
            }
            .chart-grid {
                page-break-inside: avoid;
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

<nav>
    <div class="brand">
        <div class="brand-logo">
            <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        </div>
        <div class="brand-text">
            <div class="brand-title">Otirasor Beach and Resort</div>
            <div class="brand-subtitle">Administration Portal</div>
        </div>
    </div>

    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>
        
        <!-- 💬 LIVE CHAT WITH UNREAD BADGE -->
        <a href="{{ route('admin.chat.index') }}">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-analytics-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <!-- 📋 BOOKINGS WITH UNREAD BADGE -->
        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-analytics-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>

        <a href="/admin/notifications">
            🔔 Notifications
            @if (($unreadNotificationsCount ?? 0) > 0)
                <span class="notification-badge">
                    {{ $unreadNotificationsCount }}
                </span>
            @endif
        </a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" style="background: none; border: none; color: white; font-weight: bold; cursor: pointer; font-size: 14px; font-family: Arial;">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">

    <div class="header-flex">
        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            ← Back to Dashboard
        </a>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <!-- PRINT FULL REPORT BUTTON -->
            <button onclick="window.print()" style="padding: 9px 15px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 14px; font-family: Arial;">
                🖨️ Print Full Report
            </button>

            <form method="GET" action="{{ route('admin.analytics') }}" class="year-form">
                <select name="year" onchange="this.form.submit()">
                    @for ($y = date('Y') + 1; $y >= 2026; $y--)
                        <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>
                            Year {{ $y }}
                        </option>
                    @endfor
                </select>
            </form>
        </div>
    </div>

    <h1 class="section-title">Resort Analytics — {{ $selectedYear }}</h1>
    <p class="section-description">Visual summary of bookings, revenue, occupancy, and payments for the selected year.</p>

    <div class="chart-grid">
        <div class="recent-card">
            <h3 class="chart-title">Monthly Bookings ({{ $selectedYear }})</h3>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <div class="recent-card">
            <h3 class="chart-title">Booking Status (Click slice to view bookings)</h3>
            <div style="position: relative; height: 300px; width: 100%; cursor: pointer;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="chart-grid">
        <div class="recent-card">
            <h3 class="chart-title">Payment Method (Click GCash slice to view payments)</h3>
            <div style="position: relative; height: 300px; width: 100%; cursor: pointer;">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>

        <div class="recent-card">
            <h3 class="chart-title">Monthly Occupancy % ({{ $selectedYear }})</h3>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="occupancyChart"></canvas>
            </div>
        </div>
    </div>

    <div class="chart-grid full">
        <div class="recent-card">
            <h3 class="chart-title">Monthly Revenue — Booked vs Realized ({{ $selectedYear }})</h3>
            <div style="position: relative; height: 350px; width: 100%;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- === ATTENDANCE ANALYTICS SECTION === -->
    <h2 class="section-title" style="margin-top: 40px; font-size: 20px;">Employee Attendance Overview — {{ $selectedYear }}</h2>
    <p class="section-description">Summary of employee time records for the selected year.</p>

    <div class="stat-grid">
        <!-- Total Late Minutes -->
        <div class="stat-card border-red">
            <div class="stat-label">Total Late Minutes</div>
            <div class="stat-value text-red">{{ number_format($totalLateMinutes) }} <span class="stat-unit">mins</span></div>
        </div>

        <!-- Total Overtime Minutes -->
        <div class="stat-card border-blue">
            <div class="stat-label">Total Overtime Minutes</div>
            <div class="stat-value text-blue">{{ number_format($totalOvertimeMinutes) }} <span class="stat-unit">mins</span></div>
        </div>

        <!-- Total Undertime Minutes -->
        <div class="stat-card border-yellow">
            <div class="stat-label">Total Undertime Minutes</div>
            <div class="stat-value text-yellow">{{ number_format($totalUndertimeMinutes) }} <span class="stat-unit">mins</span></div>
        </div>

        <!-- Total Worked Hours -->
        <div class="stat-card border-green">
            <div class="stat-label">Total Worked Hours</div>
            <div class="stat-value text-green">{{ number_format($totalWorkedHours, 2) }} <span class="stat-unit">hrs</span></div>
        </div>
    </div>

    <div class="chart-grid full">
        <div class="recent-card" style="overflow-x: auto;">
            
            <!-- LIVE SEARCH & PRINT HEADER -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;" class="no-print">
                <h3 class="chart-title" style="margin: 0;">Employee Attendance Breakdown ({{ $selectedYear }})</h3>
                
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <div style="position: relative; flex: 1; min-width: 200px;">
                        <input type="text" id="analytics-search" value="{{ $search ?? '' }}" placeholder="Search employee name..." 
                            style="padding: 8px 10px 8px 35px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; font-size: 14px; width: 100%;">
                        <span style="position: absolute; left: 10px; top: 9px; color: #999;">🔍</span>
                    </div>
                    
                    <!-- PRINT TABLE ONLY BUTTON -->
                    <a href="{{ route('admin.analytics.print', ['year' => $selectedYear, 'search' => $search]) }}" target="_blank" style="padding: 8px 15px; background: #023e8a; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                        🖨️ Print Table Only
                    </a>
                </div>
            </div>
            
            <!-- TABLE CONTAINER -->
            <div id="analytics-table-container">
                @include('admin.analytics._table', ['employeeStats' => $employeeStats])
            </div>

        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const xAxisConfig = {
            ticks: {
                autoSkip: false,
                maxRotation: 45,
                minRotation: 30,
                font: { size: 10 }
            }
        };

        // --- Monthly Bookings ---
        const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartMonths) !!},
                datasets: [{
                    label: 'Total Bookings',
                    data: {!! json_encode($chartCounts) !!},
                    backgroundColor: 'rgba(0, 119, 182, 0.7)',
                    borderColor: 'rgba(0, 119, 182, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: xAxisConfig,
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // --- Status Distribution (CLICKABLE INTERACTIVE SLICES) ---
        const statusLabels = {!! json_encode(array_keys($statusData)) !!};
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: {!! json_encode(array_values($statusData)) !!},
                    backgroundColor: ['#fbbf24', '#10b981', '#ef4444', '#6b7280'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (evt, activeElements) => {
                    if (activeElements && activeElements.length > 0) {
                        const index = activeElements[0].index;
                        const clickedStatus = statusLabels[index].toLowerCase().replace(/\s+/g, '_');
                        window.location.href = `/admin/bookings?filter=${clickedStatus}`;
                    }
                },
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // --- Payment Method (GCash Only - CLICKABLE TO PAYMENTS PAGE) ---
        const ctxPayment = document.getElementById('paymentChart').getContext('2d');
        new Chart(ctxPayment, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_keys($paymentMethodData)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($paymentMethodData)) !!},
                    backgroundColor: ['#10b981'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (evt, activeElements) => {
                    if (activeElements && activeElements.length > 0) {
                        window.location.href = '/admin/payments';
                    }
                },
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // --- Occupancy % ---
        const ctxOccupancy = document.getElementById('occupancyChart').getContext('2d');
        new Chart(ctxOccupancy, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartMonths) !!},
                datasets: [{
                    label: 'Occupancy %',
                    data: {!! json_encode($chartOccupancy) !!},
                    backgroundColor: 'rgba(139, 92, 246, 0.2)',
                    borderColor: 'rgba(139, 92, 246, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: xAxisConfig,
                    y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } }
                }
            }
        });

        // --- Revenue ---
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartMonths) !!},
                datasets: [
                    {
                        label: 'Booked Revenue (₱)',
                        data: {!! json_encode($chartBookedRevenue) !!},
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1,
                        borderRadius: 5
                    },
                    {
                        label: 'Realized Revenue (₱)',
                        data: {!! json_encode($chartRealizedRevenue) !!},
                        backgroundColor: 'rgba(16, 185, 129, 0.7)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 1,
                        borderRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: xAxisConfig,
                    y: {
                        beginAtZero: true,
                        ticks: { callback: v => '₱' + Number(v).toLocaleString() }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.dataset.label + ': ₱' + Number(ctx.parsed.y).toLocaleString(undefined, { minimumFractionDigits: 2 })
                        }
                    }
                }
            }
        });

        // === LIVE SEARCH SCRIPT ===
        const searchInput = document.getElementById('analytics-search');
        const tableContainer = document.getElementById('analytics-table-container');
        let debounceTimer;

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                
                debounceTimer = setTimeout(() => {
                    const query = this.value;
                    const urlParams = new URLSearchParams(window.location.search);
                    const year = urlParams.get('year') || '{{ $selectedYear }}';

                    fetch(`{{ route('admin.analytics') }}?search=${encodeURIComponent(query)}&year=${year}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        tableContainer.innerHTML = data.html;
                    })
                    .catch(error => console.error('Error fetching data:', error));
                }, 300);
            });
        }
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

                const chatBadge = document.getElementById('admin-analytics-chat-badge');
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

                const bookingBadge = document.getElementById('admin-analytics-booking-badge');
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.Echo) return;

        const userId = {{ auth()->id() }};
        const badge = document.querySelector('.notification-badge');
        const notificationLink = document.querySelector('.notification-link');

        window.Echo.private(`App.Models.User.${userId}`)
            .notification((notification) => {
                console.log('New notification:', notification);

                if (badge) {
                    const currentCount = parseInt(badge.textContent.trim()) || 0;
                    badge.textContent = currentCount + 1;
                    badge.style.display = 'flex';
                } else if (notificationLink) {
                    const newBadge = document.createElement('span');
                    newBadge.className = 'notification-badge';
                    newBadge.textContent = '1';
                    notificationLink.appendChild(newBadge);
                }

                if (notification.type === 'attendance_correction') {
                    alert(notification.message);
                    setTimeout(() => { window.location.reload(); }, 500);
                }

                if (window.showToast) {
                    const redirectUrl = notification.booking_id 
                        ? `/admin/bookings?booking_id=${notification.booking_id}` 
                        : '/admin/notifications';

                    window.showToast(
                        'New Notification',
                        notification.message || 'You have a new notification.',
                        'info',
                        redirectUrl
                    );
                }
            });

        window.Echo.private('admin.dashboard')
            .listen('DashboardStatsUpdated', (e) => {
                console.log('Analytics Data Updated:', e);
                setTimeout(() => window.location.reload(), 1000);
            });
    });
</script>

</body>
</html>