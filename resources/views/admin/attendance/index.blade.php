<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Attendance - Otirasor Beach and Resort</title>

    @vite(['resources/js/app.js'])

    <style>
        :root {
            --navy: #023e8a;
            --blue: #0077b6;
            --blue-soft: #eff6ff;
            --ink: #172b4d;
            --muted: #64748b;
            --line: #e5edf5;
            --surface: #ffffff;
            --page: #f0f5fa;
            --green: #12805c;
            --red: #c43d4b;
            --amber: #b7791f;
            --shadow: 0 4px 16px rgba(15, 40, 80, .06);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--page);
            color: var(--ink);
            line-height: 1.5;
        }

        /* NAVBAR */
        nav {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px max(24px, calc((100% - 1280px) / 2));
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 10px rgba(2, 62, 138, .06);
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand-title { color: var(--navy); font-size: 18px; font-weight: 800; line-height: 1.2; }
        .brand-subtitle { color: #6b7280; font-size: 12px; }
        .nav-links { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .nav-links a {
            color: #374151; text-decoration: none; padding: 9px 13px;
            border-radius: 8px; font-size: 14px; font-weight: 600; transition: .2s;
        }
        .nav-links a:hover { background: var(--blue-soft); color: var(--blue); }

        .container { max-width: 1280px; margin: 28px auto 56px; padding: 0 24px; }

        .back-button {
            display: inline-flex; align-items: center; gap: 7px;
            background: #fff; color: var(--blue); border: 1px solid #dbeafe;
            text-decoration: none; padding: 10px 16px; border-radius: 9px;
            font-size: 14px; font-weight: 700; margin-bottom: 20px; transition: .2s;
        }
        .back-button:hover { background: var(--blue-soft); border-color: #bfdbfe; }

        /* HEADER BANNER */
        .header {
            background: linear-gradient(135deg, #023e8a 0%, #0077b6 60%, #00b4d8 100%);
            border-radius: 16px; padding: 28px 30px; margin-bottom: 22px; color: #fff;
            box-shadow: 0 8px 22px rgba(2, 62, 138, .22);
        }
        .header h1 { margin: 0 0 6px; font-size: clamp(24px, 3vw, 30px); }
        .header p { margin: 0; font-size: 14px; opacity: .92; }

        /* STAT CARDS */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
        .stat {
            background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px 20px;
            box-shadow: var(--shadow); border-left: 5px solid var(--blue);
        }
        .stat.green { border-left-color: #16a34a; }
        .stat.red { border-left-color: #dc2626; }
        .stat.orange { border-left-color: #f59e0b; }
        .stat-label { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; font-weight: 700; }
        .stat-value { font-size: 26px; font-weight: 800; color: var(--navy); margin-top: 6px; }
        .stat-note { font-size: 12px; color: #9ca3af; margin-top: 2px; }

        /* TOP ACTIONS */
        .top-actions {
            margin-bottom: 8px; display: flex; align-items: center;
            justify-content: space-between; flex-wrap: wrap; gap: 12px;
        }
        .btn-corrections {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 18px; background: #f59e0b; color: #fff; border-radius: 10px;
            text-decoration: none; font-weight: 700; font-size: 14px; transition: .2s;
            box-shadow: 0 4px 12px rgba(245, 158, 11, .25);
        }
        .btn-corrections:hover { background: #d97706; transform: translateY(-1px); }
        .count-badge {
            background: #dc2626; color: #fff; border-radius: 999px;
            min-width: 22px; height: 22px; padding: 0 7px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 800;
        }

        .realtime-indicator {
            display: inline-flex; align-items: center; gap: 8px; color: var(--green);
            font-size: 12px; font-weight: 750; background: #eaf7f0;
            padding: 7px 12px; border-radius: 20px;
        }
        .realtime-dot {
            width: 8px; height: 8px; border-radius: 50%; background: #16a36b;
            animation: livePulse 1.6s infinite;
        }
        @keyframes livePulse {
            0%   { box-shadow: 0 0 0 0 rgba(22, 163, 107, .55); }
            70%  { box-shadow: 0 0 0 8px rgba(22, 163, 107, 0); }
            100% { box-shadow: 0 0 0 0 rgba(22, 163, 107, 0); }
        }

        /* MESSAGES */
        .message {
            padding: 13px 16px; margin: 16px 0; border-radius: 10px;
            border: 1px solid transparent; font-size: 14px; font-weight: 600;
        }
        .success-message { background: #eaf7f0; color: #126344; border-color: #ccebd9; }
        .error-message { background: #fff0f1; color: #9f2634; border-color: #f5d0d4; }

        /* SECTION TITLE */
        .section-title { margin: 28px 0 14px; }
        .section-title h2 { margin: 0; font-size: 20px; font-weight: 800; color: var(--navy); }

        /* TOOLBAR (filter + downloads sa isang card) */
        .toolbar {
            background: #fff; border: 1px solid var(--line); border-radius: 14px;
            padding: 14px 18px; margin-bottom: 16px; box-shadow: var(--shadow);
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 12px;
        }
        .toolbar-form, .toolbar-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .toolbar select {
            min-height: 42px; padding: 9px 13px; border: 1px solid #d5dfeb;
            border-radius: 9px; background: #fff; color: var(--ink); font: inherit; outline: none;
        }
        .btn-filter {
            min-height: 42px; padding: 9px 20px; border: 0; border-radius: 9px;
            background: var(--navy); color: #fff; font-weight: 700; cursor: pointer; transition: .2s;
        }
        .btn-filter:hover { background: var(--blue); }
        .btn-excel, .btn-pdf {
            min-height: 42px; padding: 9px 16px; border-radius: 9px; color: #fff;
            font-weight: 700; font-size: 14px; text-decoration: none;
            display: inline-flex; align-items: center; gap: 6px; transition: .2s;
        }
        .btn-excel { background: #10b981; }
        .btn-excel:hover { background: #059669; }
        .btn-pdf { background: #ef4444; }
        .btn-pdf:hover { background: #dc2626; }

        /* DAILY FILTER BOX */
        .filter-box {
            background: var(--surface); padding: 16px 20px; border: 1px solid var(--line);
            border-radius: 14px; margin-bottom: 16px; box-shadow: var(--shadow);
        }
        .filter-box label { font-weight: 700; margin-right: 8px; color: var(--ink); font-size: 14px; }
        .filter-box select {
            min-height: 42px; padding: 9px 13px; border: 1px solid #d5dfeb;
            border-radius: 9px; background: #fff; color: var(--ink); font: inherit; outline: none;
        }
        .filter-box select:focus, .toolbar select:focus,
        #summary-search:focus, #daily-search:focus {
            border-color: #4c91d2 !important;
            box-shadow: 0 0 0 3px rgba(23, 105, 170, .12);
        }
        .filter-box a { margin-left: 8px; text-decoration: none; color: var(--blue); font-weight: 700; }

        /* SEARCH */
        #summary-search, #daily-search {
            width: 100%; min-height: 44px; padding: 11px 14px 11px 40px !important;
            border: 1px solid #d5dfeb !important; border-radius: 10px !important;
            background: #fff; font: inherit; color: var(--ink); outline: none;
        }
        #summary-search + span, #daily-search + span { top: 12px !important; left: 13px !important; }

        /* TABLES */
        .table-container {
            background: var(--surface); border: 1px solid var(--line);
            border-radius: 15px; overflow-x: auto; box-shadow: var(--shadow);
        }
        .table-container.mb { margin-bottom: 38px; }

        table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 1000px; }
        th {
            background: var(--navy); color: #fff; padding: 15px 16px; text-align: left;
            white-space: nowrap; font-size: 13px; font-weight: 750;
        }
        td {
            padding: 14px 16px; border-bottom: 1px solid var(--line);
            vertical-align: middle; color: #334155; font-size: 14px;
        }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:nth-child(even) { background: #fbfdff; }
        tbody tr:hover { background: #f0f6fd; }
        td:first-child { color: var(--ink); font-weight: 700; }

        .emp-cell { display: flex; align-items: center; gap: 10px; }
        .emp-avatar {
            width: 34px; height: 34px; border-radius: 50%; color: #fff; flex-shrink: 0;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 13px;
        }

        .summary-worked-badge {
            display: inline-block; background: #e0f2fe; color: #0369a1;
            padding: 4px 11px; border-radius: 20px; font-weight: 800; font-size: 13px;
            border: 1px solid #bae6fd; white-space: nowrap;
        }
        .red { color: var(--red); }
        .gray { color: var(--muted); }
        .orange { color: var(--amber); }

        /* DAILY BADGES */
        .badge-status {
            display: inline-block; padding: 6px 14px; border-radius: 20px;
            font-size: 11px; font-weight: 800; text-transform: uppercase;
            letter-spacing: .5px; white-space: nowrap; box-shadow: 0 2px 5px rgba(0,0,0,.03);
        }
        .badge-status.present { background: #e6f7ef; color: #12805c; border: 1px solid #a8e0c2; }
        .badge-status.clocked { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-status.late { background: #fff4d8; color: #b7791f; border: 1px solid #f0d58a; }
        .badge-status.undertime { background: #fff8e6; color: #d97706; border: 1px solid #fcd34d; }
        .badge-status.overtime { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-status.incomplete { background: #fff1f2; color: #b91c1c; border: 1px solid #fecaca; }
        .badge-status.absent { background: #ffe8ec; color: #c43d4b; border: 1px solid #f2b8c2; }
        .badge-status.rest { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }

        .time-badge { font-weight: 700; color: #1e293b; font-size: 13px; }
        .time-sub {
            font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px;
            display: inline-block; margin-top: 3px;
        }
        .time-sub.late { background: #fff1f2; color: #dc2626; }
        .time-sub.undertime { background: #fff8e6; color: #b7791f; }
        .time-sub.overtime { background: #eff6ff; color: #2563eb; }

        .overtime-status {
            display: inline-block; margin-top: 5px; font-size: 12px;
            font-weight: 700; color: var(--amber);
        }
        .overtime-status.approved { color: var(--green); }
        .overtime-status.rejected { color: var(--red); }
        .overtime-actions { display: flex; gap: 7px; flex-wrap: wrap; margin-top: 9px; }
        .overtime-actions form { margin: 0; }
        .overtime-actions button {
            padding: 7px 11px; border: 0; border-radius: 7px; color: #fff;
            font-size: 12px; font-weight: 700; cursor: pointer; transition: .2s;
        }
        .overtime-actions button:hover { filter: brightness(.92); transform: translateY(-1px); }
        .approve-button { background: var(--green); }
        .reject-button { background: var(--red); }

        .empty { text-align: center; padding: 42px 24px; color: var(--muted); }

        @media (max-width: 900px) { .stats { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 700px) {
            nav { flex-direction: column; align-items: flex-start; padding: 14px 20px; }
            .container { margin: 20px auto 40px; padding: 0 14px; }
            .stats { grid-template-columns: 1fr; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .toolbar-actions a { flex: 1; justify-content: center; }
        }
    </style>
</head>

<body>

@php
    $fmtMin = function ($m) {
        $m = (int) round($m);
        if ($m <= 0) return '0m';
        $h = intdiv($m, 60);
        $r = $m % 60;
        return trim(($h ? $h . 'h ' : '') . ($r ? $r . 'm' : ''));
    };

    $statSummaries = collect($summaries);
    $pendingCorrections = \App\Models\AttendanceCorrection::where('status', 'Pending')->count();
@endphp

<nav>
    <div class="brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        <div>
            <div class="brand-title">Otirasor Beach and Resort</div>
            <div class="brand-subtitle">Admin Panel</div>
        </div>
    </div>

    <div class="nav-links">
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="/admin/management">⚙️ Management</a>
        <a href="/admin/notifications">🔔 Notifications</a>
    </div>
</nav>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back-button">← Back to Dashboard</a>

    <div class="header">
        <h1>🕒 Employee Attendance</h1>
        <p>View monthly summary and daily Time In, Time Out, late, undertime, and overtime records.</p>
    </div>

    {{-- STAT CARDS (nag-a-update kasama ng live refresh) --}}
    <div class="stats" id="summary-stats">
        <div class="stat">
            <div class="stat-label">Employees</div>
            <div class="stat-value" id="stat-employees">{{ $statSummaries->count() }}</div>
            <div class="stat-note">Nasa listahan</div>
        </div>
        <div class="stat green">
            <div class="stat-label">Total Days Present</div>
            <div class="stat-value" id="stat-present">{{ $statSummaries->sum('days_present') }}</div>
            <div class="stat-note">{{ $startOfMonth->format('F Y') }}</div>
        </div>
        <div class="stat red">
            <div class="stat-label">Total Late</div>
            <div class="stat-value" id="stat-late">{{ $fmtMin($statSummaries->sum('late_minutes')) }}</div>
            <div class="stat-note">Lahat ng employee</div>
        </div>
        <div class="stat orange">
            <div class="stat-label">Total Undertime</div>
            <div class="stat-value" id="stat-undertime">{{ $fmtMin($statSummaries->sum('undertime_minutes')) }}</div>
            <div class="stat-note">Lahat ng employee</div>
        </div>
    </div>

    <div class="top-actions">
        <a href="{{ route('admin.attendance.corrections') }}" class="btn-corrections">
            ⚠️ Review Attendance Corrections
            @if($pendingCorrections > 0)
                <span class="count-badge">{{ $pendingCorrections }}</span>
            @endif
        </a>

        <span class="realtime-indicator">
            <span class="realtime-dot"></span>
            Live Attendance Updates
        </span>
    </div>

    @if (session('success'))
        <div class="message success-message">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="message error-message">{{ session('error') }}</div>
    @endif

    {{-- MONTHLY SUMMARY --}}

    <div class="section-title">
        <h2>📊 Monthly Summary — {{ $startOfMonth->format('F Y') }}</h2>
    </div>

    <div class="toolbar">
        <form method="GET" action="/admin/attendance" class="toolbar-form">
            <select name="month">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>

            <select name="year">
                @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="btn-filter">Filter</button>
        </form>

        <div class="toolbar-actions">
            <a href="{{ route('admin.attendance.download-csv', ['month' => $month, 'year' => $year]) }}" class="btn-excel">
                ⬇️ Download Excel
            </a>
            <a href="{{ route('admin.attendance.download-pdf', ['month' => $month, 'year' => $year]) }}" class="btn-pdf">
                📄 Download PDF
            </a>
        </div>
    </div>

    <div style="margin-bottom: 15px; position: relative; max-width: 400px;">
        <input type="text" id="summary-search" value="{{ $search ?? '' }}" placeholder="Search employee name...">
        <span style="position: absolute; color: #999;">🔍</span>
    </div>

    <div class="table-container mb" id="summary-table-container">
        @include('admin.attendance._summary_table', ['summaries' => $summaries])
    </div>

    {{-- DAILY ATTENDANCE LIST --}}

    <div class="section-title">
        <h2>📋 Daily Attendance Records</h2>
    </div>

    <div class="filter-box">
        <form method="GET" action="{{ url('/admin/attendance') }}"
              style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">

            <label>Select Date:</label>

            <select name="month" onchange="this.form.submit()">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>

            <select name="day" onchange="this.form.submit()" style="min-width: 80px;">
                <option value="">Day</option>

                @for ($d = 1; $d <= 31; $d++)
                    @if(checkdate($month, $d, $year))
                        <option value="{{ $d }}" {{ request('day') == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endif
                @endfor
            </select>

            <select name="year" onchange="this.form.submit()">
                @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <a href="{{ url('/admin/attendance') }}">Clear</a>
        </form>
    </div>

    <div style="margin-bottom: 15px; position: relative; max-width: 400px;">
        <input type="text" id="daily-search" value="{{ $search ?? '' }}" placeholder="Search employee name...">
        <span style="position: absolute; color: #999;">🔍</span>
    </div>

    <div class="table-container" id="daily-table-container">
        @include('admin.attendance._daily_table', ['attendances' => $attendances])
    </div>

</div>

{{-- REAL-TIME ATTENDANCE AND NOTIFICATION SCRIPT --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const summarySearchInput = document.getElementById('summary-search');
    const dailySearchInput = document.getElementById('daily-search');

    const summaryTableContainer = document.getElementById('summary-table-container');
    const dailyTableContainer = document.getElementById('daily-table-container');

    const summaryUrl = @json(route('admin.attendance.search-summary'));
    const dailyUrl = @json(route('admin.attendance.search-daily'));

    const month = @json($month);
    const year = @json($year);
    const day = @json($day);

    let summaryTimer = null;
    let dailyTimer = null;
    let refreshInProgress = false;
    let refreshAgain = false;

    /**
     * I-update ang stat cards galing sa data ng summary table.
     */
    function updateStats() {
        const d = document.getElementById('summary-data');
        if (!d) return;

        const map = {
            'stat-employees': 'employees',
            'stat-present': 'present',
            'stat-late': 'late',
            'stat-undertime': 'undertime'
        };

        Object.keys(map).forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.textContent = d.dataset[map[id]];
        });
    }

    /**
     * Refresh Monthly Summary.
     */
    async function refreshSummary() {

        const search = summarySearchInput ? summarySearchInput.value : '';

        const params = new URLSearchParams({
            search: search,
            month: month,
            year: year
        });

        try {
            const response = await fetch(`${summaryUrl}?${params.toString()}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to refresh monthly summary.');
            }

            const data = await response.json();

            if (data.html) {
                summaryTableContainer.innerHTML = data.html;
                updateStats();
            }

        } catch (error) {
            console.error('Monthly Summary Refresh Error:', error);
        }
    }

    /**
     * Refresh Daily Attendance Records.
     */
    async function refreshDaily() {

        const search = dailySearchInput ? dailySearchInput.value : '';

        const params = new URLSearchParams({
            search: search,
            month: month,
            year: year,
            day: day || ''
        });

        try {
            const response = await fetch(`${dailyUrl}?${params.toString()}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to refresh daily attendance.');
            }

            const data = await response.json();

            if (data.html) {
                dailyTableContainer.innerHTML = data.html;
            }

        } catch (error) {
            console.error('Daily Attendance Refresh Error:', error);
        }
    }

    /**
     * Refresh both tables without reloading the page.
     */
    async function refreshAttendanceTables() {

        if (refreshInProgress) {
            refreshAgain = true;
            return;
        }

        refreshInProgress = true;

        try {
            await Promise.all([
                refreshSummary(),
                refreshDaily()
            ]);
        } finally {
            refreshInProgress = false;

            if (refreshAgain) {
                refreshAgain = false;
                refreshAttendanceTables();
            }
        }
    }

    /**
     * Monthly Summary Live Search.
     */
    if (summarySearchInput) {
        summarySearchInput.addEventListener('input', function () {
            clearTimeout(summaryTimer);
            summaryTimer = setTimeout(function () {
                refreshSummary();
            }, 300);
        });
    }

    /**
     * Daily Attendance Live Search.
     */
    if (dailySearchInput) {
        dailySearchInput.addEventListener('input', function () {
            clearTimeout(dailyTimer);
            dailyTimer = setTimeout(function () {
                refreshDaily();
            }, 300);
        });
    }

    /**
     * Laravel Reverb Connection.
     */
    if (!window.Echo) {
        console.warn('Laravel Echo is not loaded.');
        return;
    }

    /**
     * Listen for employee Time In / Time Out.
     */
    window.Echo.private('admin.attendance')
        .listen('.attendance.updated', function (event) {

            console.log('Real-time Attendance Update:', event);

            refreshAttendanceTables();

            if (window.showToast) {

                const action = event.action === 'time_in'
                    ? 'Time In'
                    : 'Time Out';

                window.showToast(
                    'Attendance Updated',
                    `An employee has recorded ${action}.`,
                    'success'
                );
            }

        });

    /**
     * Keep existing admin notifications.
     * Refresh tables instead of reloading the entire page.
     */
    window.Echo.private(`App.Models.User.{{ auth()->id() }}`)
        .notification(function (notification) {

            console.log('Attendance Notification:', notification);

            if (
                notification.type === 'attendance_correction' ||
                notification.type === 'attendance_updated'
            ) {

                refreshAttendanceTables();

                if (window.showToast) {
                    window.showToast(
                        'Attendance Update',
                        notification.message || 'May bagong update sa attendance.',
                        'info'
                    );
                }
            }

        });

});
</script>

</body>
</html>