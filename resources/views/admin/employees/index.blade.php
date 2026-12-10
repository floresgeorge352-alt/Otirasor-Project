<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Employee Management - Otirasor Beach and Resort</title>

    @vite(['resources/js/app.js'])

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f6f8fb;
            color: #1f2937;
        }

        nav {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand-text { display: flex; flex-direction: column; }
        .brand-title { color: #023e8a; font-size: 18px; font-weight: bold; }
        .brand-subtitle { color: #6b7280; font-size: 12px; margin-top: 2px; }
        .nav-links { display: flex; align-items: center; gap: 8px; }

        .nav-links a, .logout-btn {
            border: none;
            background: transparent;
            color: #374151;
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: Arial, sans-serif;
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .nav-links a:hover, .logout-btn:hover {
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

        .container { max-width: 1180px; margin: 32px auto; padding: 0 20px; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-header h1 { color: #023e8a; font-size: 28px; margin-bottom: 7px; }
        .page-header p { color: #6b7280; font-size: 14px; line-height: 1.5; }
        .header-actions { display: flex; gap: 9px; flex-wrap: wrap; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
            border: none;
            cursor: pointer;
        }

        .back-btn { background: #e5e7eb; color: #374151; }
        .back-btn:hover { background: #d1d5db; }
        .add-btn { background: #0077b6; color: white; }
        .add-btn:hover { background: #023e8a; }

        .message {
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .success-message { background: #ecfdf3; border: 1px solid #86efac; color: #166534; }
        .error-message { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

        .validation-errors {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            padding: 13px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .card-header h2 { color: #023e8a; font-size: 18px; }
        .card-header p { color: #6b7280; font-size: 12px; margin-top: 4px; line-height: 1.5; }

        .employee-count {
            background: #eff6ff;
            color: #0369a1;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .table-wrapper { overflow-x: auto; }

        .employee-tools {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .employee-filter-form {
            display: grid;
            grid-template-columns: minmax(180px, 1fr) 180px auto auto;
            gap: 10px;
            align-items: end;
        }

        .employee-filter-form label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
            color: #374151;
        }

        .employee-filter-form input,
        .employee-filter-form select {
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
        }

        .filter-btn, .clear-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .filter-btn { background: #0077b6; color: #fff; }
        .clear-filter-btn { background: #e5e7eb; color: #374151; }

        .employee-results {
            padding: 14px 20px;
            color: #6b7280;
            font-size: 13px;
            border-bottom: 1px solid #eef0f3;
        }

        .employee-pagination {
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .employee-pagination nav > div:first-child { margin-bottom: 12px; }

        .employee-pagination nav p {
            font-size: 13px;
            color: #6b7280;
        }

        .employee-pagination nav a,
        .employee-pagination nav span[aria-current="page"] span {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin: 2px;
            text-decoration: none;
            font-size: 13px;
        }

        .employee-pagination nav a { color: #0369a1; background: #fff; }

        .employee-pagination nav span[aria-current="page"] span {
            background: #0077b6;
            color: #fff;
            border-color: #0077b6;
        }

        table { width: 100%; border-collapse: collapse; min-width: 850px; }

        th {
            background: #f8fafc;
            color: #374151;
            padding: 13px 16px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .3px;
            border-bottom: 1px solid #e5e7eb;
        }

        td { padding: 15px 16px; border-bottom: 1px solid #eef0f3; font-size: 14px; vertical-align: middle; }
        tbody tr:hover { background: #f8fbff; }
        tbody tr:last-child td { border-bottom: none; }
        .number { color: #9ca3af; font-size: 13px; font-weight: bold; }
        .employee-name { color: #111827; font-weight: bold; }
        .email { color: #6b7280; overflow-wrap: anywhere; }

        .role, .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .role { background: #eff6ff; color: #0369a1; }
        .status-active { background: #dcfce7; color: #166534; }
        .status-inactive { background: #fee2e2; color: #991b1b; }

        .actions { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; }

        .edit-btn, .qr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 8px 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .edit-btn { background: #e0f2fe; color: #0369a1; }
        .edit-btn:hover { background: #bae6fd; }
        .qr-btn { background: #f0fdf4; color: #15803d; }
        .qr-btn:hover { background: #dcfce7; }

        .empty { text-align: center; padding: 55px 20px; color: #6b7280; }
        .empty-icon { font-size: 42px; margin-bottom: 12px; }
        .empty strong { display: block; color: #374151; font-size: 18px; margin-bottom: 7px; }
        .empty p { font-size: 13px; line-height: 1.5; }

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

        footer { text-align: center; color: #9ca3af; font-size: 12px; padding: 30px 20px; }

        @media (max-width: 800px) {
            nav { padding: 13px 18px; flex-direction: column; align-items: stretch; }
            .brand { justify-content: center; }
            .nav-links { justify-content: center; flex-wrap: wrap; }
            .page-header { flex-direction: column; align-items: stretch; }
            .header-actions { display: grid; grid-template-columns: 1fr 1fr; }
            .btn { width: 100%; }
        }

        @media (max-width: 700px) {
            .employee-filter-form { grid-template-columns: 1fr; }
            .filter-btn, .clear-filter-btn { width: 100%; }
            #floating-toast-container { right: 5vw; left: 5vw; width: 90vw; }
        }

        @media (max-width: 550px) {
            .container { margin: 22px auto; padding: 0 12px; }
            .page-header h1 { font-size: 24px; }
            .header-actions { grid-template-columns: 1fr; }
            .card-header { align-items: flex-start; flex-direction: column; }
            .brand-title { font-size: 16px; }
            .brand-subtitle { font-size: 11px; }
            .nav-links a, .logout-btn { font-size: 12px; padding: 8px 9px; }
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
        <img
            src="{{ asset('images/otirasor-logo.png') }}?v={{ file_exists(public_path('images/otirasor-logo.png')) ? filemtime(public_path('images/otirasor-logo.png')) : 1 }}"
            alt="Otirasor Beach and Resort Logo"
        >
        <div class="brand-text">
            <div class="brand-title">Otirasor Beach and Resort</div>
            <div class="brand-subtitle">Admin Panel</div>
        </div>
    </div>

    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>

        <a href="{{ route('admin.chat.index') }}">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-emp-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-emp-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>

        <a href="/admin/notifications">🔔 Notifications</a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">

    <div class="page-header">
        <div>
            <h1>👥 Employee Management</h1>
            <p>Manage employee accounts, job roles/positions, schedules, and attendance QR codes. Click an employee name to view their attendance this month.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.dashboard') }}" class="btn back-btn">← Dashboard</a>
            <a href="{{ route('admin.employees.create') }}" class="btn add-btn">+ Add Employee</a>
        </div>
    </div>

    @if(session('success'))
        <div class="message success-message">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message error-message">✕ {{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="validation-errors">
            <strong>Please check the following:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h2>👥 Employee Accounts</h2>
                <p>Search employee names or job roles, filter by status, and view attendance QR codes.</p>
            </div>

            <div class="employee-count">
                {{ $employees->total() }}
                {{ $employees->total() === 1 ? 'Employee' : 'Employees' }}
            </div>
        </div>

        <div class="employee-tools">
            <form
                method="GET"
                action="{{ route('admin.employees.index') }}"
                class="employee-filter-form"
                id="employeeFilterForm"
            >
                <div>
                    <label for="search">Search by employee name or job role</label>
                    <input
                        type="search"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="Enter name or job position (e.g. Cashier)..."
                        autocomplete="off"
                    >
                </div>

                <div>
                    <label for="status">Employee Status</label>
                    <select name="status" id="status">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Employees</option>
                        <option value="Active" {{ $status === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ $status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <button type="submit" class="filter-btn">🔎 Search / Filter</button>

                <a href="{{ route('admin.employees.index') }}" class="clear-filter-btn">
                    Clear
                </a>
            </form>
        </div>

        <div class="employee-results">
            @if($employees->total() > 0)
                Showing {{ $employees->firstItem() }}–{{ $employees->lastItem() }}
                of {{ $employees->total() }} employees
            @else
                No employees match your search or filter.
            @endif
        </div>

        @if($employees->count() > 0)
            <div class="table-wrapper" id="employee-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Job Position / Role</th>
                            <th>Status</th>
                            <th>QR Code</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    @include('admin.employees._employee_table', ['employees' => $employees])
                </table>
            </div>

            @if($employees->hasPages())
                <div class="employee-pagination">
                    {{ $employees->links() }}
                </div>
            @endif
        @else
            <div class="empty">
                <div class="empty-icon">👥</div>
                <strong>No employees found.</strong>
                <p>Try another name or choose a different status filter.</p>
            </div>
        @endif
    </div>

    <div style="margin-top: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
            <div>
                <h2 style="color: #023e8a; font-size: 22px; margin: 0;">📅 Weekly Schedule</h2>
                <p style="color: #6b7280; font-size: 14px; margin-top: 5px;">View the shift calendar for all employees.</p>
            </div>

            <div style="display: flex; gap: 8px; align-items: center;">
                <a href="{{ route('admin.employees.index', ['week' => $startOfWeek->copy()->subWeek()->toDateString()]) }}" class="btn" style="background: #0077b6; color: white; text-decoration: none; padding: 8px 15px; border-radius: 8px; font-weight: 600; font-size: 13px;">← Prev</a>
                <a href="{{ route('admin.employees.index') }}" class="btn" style="background: #10b981; color: white; text-decoration: none; padding: 8px 15px; border-radius: 8px; font-weight: 600; font-size: 13px;">This Week</a>
                <a href="{{ route('admin.employees.index', ['week' => $startOfWeek->copy()->addWeek()->toDateString()]) }}" class="btn" style="background: #0077b6; color: white; text-decoration: none; padding: 8px 15px; border-radius: 8px; font-weight: 600; font-size: 13px;">Next →</a>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; border: 1px solid #e5e7eb; overflow-x: auto; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
            <table style="width: 100%; border-collapse: collapse; min-width: 1000px;">
                <thead>
                    <tr>
                        <th style="background: #f8fafc; color: #023e8a; padding: 15px; border: 1px solid #e5e7eb; text-align: left; width: 150px; font-size: 12px; text-transform: uppercase;">Employee</th>
                        @foreach(range(0, 6) as $day)
                            @php $currentDate = $startOfWeek->copy()->addDays($day); @endphp
                            <th style="background: {{ $currentDate->isToday() ? '#f0fdf4' : '#f8fafc' }}; color: #023e8a; padding: 15px; border: 1px solid #e5e7eb; text-align: center; font-size: 12px;">
                                <div>{{ $currentDate->format('l') }}</div>
                                <div style="font-size: 11px; color: #6b7280; font-weight: 400; text-transform: none;">{{ $currentDate->format('M d') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeEmployees as $emp)
                        <tr>
                            <td style="padding: 15px; border: 1px solid #e5e7eb; font-weight: 600; color: #333; background: #fafbfc; font-size: 14px;">
                                <a href="{{ route('admin.employees.edit', $emp->id) }}" style="color: #023e8a; text-decoration: underline;">
                                    {{ $emp->name }} ✏️
                                </a>
                                @if(!empty($emp->position))
                                    <div style="font-size: 11px; color: #0284c7; font-weight: 700; margin-top: 3px;">
                                        {{ $emp->position }}
                                    </div>
                                @endif
                            </td>
                            @foreach(range(0, 6) as $day)
                                @php $currentDate = $startOfWeek->copy()->addDays($day); @endphp
                                <td style="padding: 10px; border: 1px solid #e5e7eb; text-align: center; {{ $currentDate->isToday() ? 'background: #f0fdf4;' : '' }}">
                                    @if(in_array($currentDate->format('l'), $emp->work_days ?? []))
                                        <div style="background: #e0f2fe; color: #0369a1; padding: 8px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                            {{ \Carbon\Carbon::parse($emp->regular_time_in)->format('g:i A') }}<br>-<br>
                                            {{ \Carbon\Carbon::parse($emp->regular_time_out)->format('g:i A') }}
                                        </div>
                                    @else
                                        <span style="color: #9ca3af; font-style: italic; font-size: 12px;">Rest Day</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: #6b7280;">No active employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer>© 2026 Otirasor Beach and Resort. All Rights Reserved.</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('search');
        const statusFilter = document.getElementById('status');
        const tableWrapper = document.getElementById('employee-table-wrapper');
        let debounceTimer;

        function fetchEmployees() {
            const search = searchInput ? searchInput.value : '';
            const status = statusFilter ? statusFilter.value : 'all';

            fetch(`{{ route('admin.employees.search') }}?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (tableWrapper) {
                    const table = tableWrapper.querySelector('table');
                    if (table) {
                        const tbody = table.querySelector('tbody');
                        if (tbody) tbody.outerHTML = data.html;
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fetchEmployees, 300);
            });
        }

        if (statusFilter) {
            statusFilter.addEventListener('change', fetchEmployees);
        }
    });

    function showQrCode(employeeId, employeeName) {
        const attendanceUrl =
            window.location.origin +
            "/employee/attendance/scan/" +
            encodeURIComponent(employeeId);

        const qrWindow = window.open('', '_blank', 'width=500,height=700');

        if (!qrWindow) {
            alert('Please allow pop-ups for this website.');
            return;
        }

        const safeName = String(employeeName)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');

        qrWindow.document.write(`
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Employee Attendance QR Code</title>

                <style>
                    * { box-sizing: border-box; }

                    body {
                        margin: 0;
                        font-family: Arial, sans-serif;
                        background: #f6f8fb;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                        text-align: center;
                    }

                    .qr-card {
                        background: white;
                        width: 90%;
                        max-width: 400px;
                        padding: 35px;
                        border-radius: 16px;
                        border: 1px solid #e5e7eb;
                    }

                    h2 { color: #023e8a; margin-bottom: 10px; }
                    h3 { color: #0077b6; margin-bottom: 10px; overflow-wrap: anywhere; }
                    p { color: #555; overflow-wrap: anywhere; line-height: 1.5; }

                    #qrcode {
                        width: 256px;
                        min-height: 256px;
                        margin: 25px auto;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                    }

                    #qrcode img, #qrcode canvas { max-width: 100%; height: auto; }

                    .print-btn {
                        padding: 12px 22px;
                        background: #0077b6;
                        color: white;
                        border: none;
                        border-radius: 8px;
                        cursor: pointer;
                        font-weight: bold;
                        font-size: 14px;
                        margin-top: 10px;
                    }

                    @media print {
                        .print-btn { display: none; }
                        body { background: white; }
                        .qr-card { border: none; }
                    }
                </style>
            </head>

            <body>
                <div class="qr-card">
                    <h2>Otirasor Beach and Resort</h2>
                    <h3>${safeName}</h3>
                    <p>Employee Attendance QR Code</p>
                    <div id="qrcode">Generating QR Code...</div>
                    <p>Scan this QR Code for attendance.</p>
                    <button class="print-btn" onclick="window.print()">Print QR Code</button>
                </div>

                <script>
                    const attendanceUrl = ${JSON.stringify(attendanceUrl)};
                    const script = document.createElement('script');

                    script.src = 'https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js';

                    script.onload = function () {
                        const target = document.getElementById('qrcode');
                        target.innerHTML = '';

                        new QRCode(target, {
                            text: attendanceUrl,
                            width: 256,
                            height: 256
                        });
                    };

                    script.onerror = function () {
                        document.getElementById('qrcode').textContent =
                            'QR library failed to load. Please check your internet connection.';
                    };

                    document.head.appendChild(script);
                <\/script>
            </body>
            </html>
        `);

        qrWindow.document.close();
    }
</script>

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

                const chatBadge = document.getElementById('admin-emp-chat-badge');
                if (chatBadge) {
                    chatBadge.textContent = knownUnreadChatCount;
                    chatBadge.style.display = knownUnreadChatCount > 0 ? 'inline-flex' : 'none';
                }
            })
            .catch(err => console.log('Chat check error:', err));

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

                const bookingBadge = document.getElementById('admin-emp-booking-badge');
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

@include('admin.attendance._employee_modal')

</body>
</html>