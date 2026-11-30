<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Attendance - Otirasor Beach and Resort</title>

    @vite(['resources/js/app.js'])

    <style>
        :root {
            --navy: #073b78;
            --navy-dark: #052b59;
            --blue: #1769aa;
            --blue-soft: #eaf3fc;
            --ink: #172b4d;
            --muted: #64748b;
            --line: #e5edf5;
            --surface: #ffffff;
            --page: #f3f6fb;
            --green: #12805c;
            --red: #c43d4b;
            --amber: #b7791f;
            --shadow: 0 8px 24px rgba(15, 40, 80, .07);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--page);
            color: var(--ink);
            line-height: 1.5;
        }

        nav {
            min-height: 78px;
            background: linear-gradient(110deg, var(--navy-dark), var(--navy));
            color: #fff;
            padding: 16px max(24px, calc((100% - 1280px)/2));
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 16px rgba(5,43,89,.18);
        }

        nav .logo {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.35px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 22px;
            font-size: 14px;
            font-weight: 650;
            opacity: .94;
        }

        nav a:hover {
            opacity: 1;
            text-decoration: underline;
        }

        .container {
            max-width: 1280px;
            margin: 30px auto 56px;
            padding: 0 24px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            color: var(--blue);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        .back-button:hover {
            text-decoration: underline;
        }

        .header {
            margin: 0 0 22px;
            padding: 25px 28px;
            background: linear-gradient(120deg, #fff, #f5f9ff);
            border: 1px solid #e3edf8;
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .header h1 {
            color: var(--navy);
            margin: 0 0 6px;
            font-size: clamp(25px, 3vw, 32px);
            letter-spacing: -.7px;
        }

        .header p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
        }

        .filter-box {
            background: var(--surface);
            padding: 18px 20px;
            border: 1px solid var(--line);
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }

        .filter-box label {
            font-weight: 700;
            margin-right: 8px;
            color: var(--ink);
            font-size: 14px;
        }

        .filter-box input,
        .filter-box select {
            min-height: 42px;
            padding: 9px 13px;
            border: 1px solid #d5dfeb;
            border-radius: 9px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            outline: none;
        }

        .filter-box input:focus,
        .filter-box select:focus,
        #summary-search:focus,
        #daily-search:focus {
            border-color: #4c91d2 !important;
            box-shadow: 0 0 0 3px rgba(23,105,170,.12);
        }

        .filter-box button {
            min-height: 42px;
            padding: 9px 18px;
            margin-left: 4px;
            border: 0;
            border-radius: 9px;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .filter-box button:hover {
            background: var(--navy);
            transform: translateY(-1px);
        }

        .filter-box a {
            margin-left: 8px;
            text-decoration: none;
            color: var(--blue);
            font-weight: 700;
        }

        .section-title {
            color: var(--navy);
            font-size: 20px;
            margin: 30px 0 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-title h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.3px;
        }

        .table-container {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 15px;
            overflow-x: auto;
            box-shadow: var(--shadow);
        }

        .table-container.mb {
            margin-bottom: 38px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 1100px;
        }

        th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: var(--navy);
            color: #fff;
            padding: 15px 16px;
            text-align: left;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 750;
            letter-spacing: .15px;
        }

        th:first-child {
            border-top-left-radius: 3px;
        }

        th:last-child {
            border-top-right-radius: 3px;
        }

        td {
            padding: 15px 16px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
            color: #334155;
            font-size: 14px;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:nth-child(even) {
            background: #fbfdff;
        }

        tbody tr:hover {
            background: #f0f6fd;
        }

        td:first-child {
            color: var(--ink);
            font-weight: 700;
        }

        .status {
            font-weight: 750;
        }

        .present {
            color: var(--green);
        }

        .absent {
            color: var(--red);
        }

        .duration {
            white-space: nowrap;
        }

        .overtime-status {
            display: inline-block;
            margin-top: 5px;
            font-size: 12px;
            font-weight: 700;
            color: var(--amber);
        }

        .overtime-status.approved {
            color: var(--green);
        }

        .overtime-status.rejected {
            color: var(--red);
        }

        .overtime-actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            margin-top: 9px;
        }

        .overtime-actions form {
            margin: 0;
        }

        .overtime-actions button {
            padding: 7px 11px;
            border: 0;
            border-radius: 7px;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .overtime-actions button:hover {
            filter: brightness(.92);
            transform: translateY(-1px);
        }

        .approve-button {
            background: var(--green);
        }

        .reject-button {
            background: var(--red);
        }

        .message {
            padding: 13px 16px;
            margin-bottom: 16px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 600;
        }

        .success-message {
            background: #eaf7f0;
            color: #126344;
            border-color: #ccebd9;
        }

        .error-message {
            background: #fff0f1;
            color: #9f2634;
            border-color: #f5d0d4;
        }

        .empty {
            text-align: center;
            padding: 42px 24px;
            color: var(--muted);
        }

        .worked-hours {
            font-weight: 800;
            color: var(--blue);
            white-space: nowrap;
        }

        .red {
            color: var(--red);
        }

        .gray {
            color: var(--muted);
        }

        .orange {
            color: var(--amber);
        }

        #summary-search,
        #daily-search {
            width: 100%;
            min-height: 44px;
            padding: 11px 14px 11px 40px !important;
            border: 1px solid #d5dfeb !important;
            border-radius: 10px !important;
            background: #fff;
            font: inherit;
            color: var(--ink);
            outline: none;
        }

        #summary-search + span,
        #daily-search + span {
            top: 12px !important;
            left: 13px !important;
        }

        .realtime-indicator {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--green);
            font-size: 12px;
            font-weight: 750;
            background: #eaf7f0;
            padding: 7px 11px;
            border-radius: 20px;
        }

        .realtime-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #16a36b;
            box-shadow: 0 0 0 3px rgba(22,163,107,.12);
        }

        @media (max-width: 800px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
                padding: 17px 20px;
            }

            nav a {
                margin: 0 16px 0 0;
                display: inline-block;
            }

            .container {
                margin: 20px auto 40px;
                padding: 0 14px;
            }

            .header {
                padding: 21px 19px;
            }

            .section-title {
                align-items: flex-start;
            }

            .section-title > div {
                width: 100%;
            }

            .section-title form {
                width: 100%;
            }

            .filter-box {
                padding: 15px;
            }
        }

        @media (max-width: 520px) {
            nav .logo {
                font-size: 18px;
            }

            nav a {
                font-size: 13px;
                margin: 0 12px 0 0;
            }

            .section-title h2 {
                font-size: 18px;
            }

            .filter-box form {
                align-items: stretch !important;
            }

            .filter-box select,
            .filter-box button {
                flex: 1 1 auto;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">
        Otirasor Beach and Resort
    </div>

    <div>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="/admin/management">Management</a>
    </div>
</nav>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back-button">
        ← Back to Dashboard
    </a>

    <div class="header">
        <h1>Employee Attendance</h1>
        <p>View monthly summary and daily Time In, Time Out, late, undertime, and overtime records.</p>
    </div>

    <div style="margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <a href="{{ route('admin.attendance.corrections') }}"
           style="display: inline-block; padding: 10px 20px; background: #f59e0b; color: white; border-radius: 6px; text-decoration: none; font-weight: bold;">
            ⚠️ Review Attendance Corrections
        </a>

        <span class="realtime-indicator">
            <span class="realtime-dot"></span>
            Live Attendance Updates
        </span>
    </div>

    @if (session('success'))
        <div class="message success-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="message error-message">
            {{ session('error') }}
        </div>
    @endif

    {{-- MONTHLY SUMMARY --}}

    <div class="section-title">
        <h2>📊 Monthly Summary — {{ $startOfMonth->format('F Y') }}</h2>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <form method="GET" action="/admin/attendance" class="filter-box"
                  style="padding: 12px 18px; margin: 0; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">

                <select name="month">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endfor
                </select>

                <select name="year">
                    @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>

                <button type="submit">Filter</button>
            </form>

            <a href="{{ route('admin.attendance.download-csv', ['month' => $month, 'year' => $year]) }}"
               style="padding: 9px 16px; background: #10b981; color: white; border-radius: 6px; font-weight: bold; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                ⬇️ Download CSV
            </a>

            <a href="{{ route('admin.attendance.download-pdf', ['month' => $month, 'year' => $year]) }}"
               style="padding: 9px 16px; background: #ef4444; color: white; border-radius: 6px; font-weight: bold; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                📄 Download PDF
            </a>
        </div>
    </div>

    <div style="margin-bottom: 15px; position: relative; max-width: 400px;">
        <input type="text" id="summary-search"
               value="{{ $search ?? '' }}"
               placeholder="Search employee name...">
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
                    @php
                        $isValidDay = checkdate($month, $d, $year);
                    @endphp

                    @if($isValidDay)
                        <option value="{{ $d }}" {{ request('day') == $d ? 'selected' : '' }}>
                            {{ $d }}
                        </option>
                    @endif
                @endfor
            </select>

            <select name="year" onchange="this.form.submit()">
                @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>

            <a href="{{ url('/admin/attendance') }}"
               style="text-decoration: none; color: #023e8a; font-weight: bold; margin-left: 10px;">
                Clear
            </a>
        </form>
    </div>

    <div style="margin-bottom: 15px; position: relative; max-width: 400px;">
        <input type="text" id="daily-search"
               value="{{ $search ?? '' }}"
               placeholder="Search employee name...">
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