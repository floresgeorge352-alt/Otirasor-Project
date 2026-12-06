<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance - Otirasor Beach</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f7fb; color: #333; }
        nav { background: #023e8a; color: white; padding: 18px 30px; display: flex; justify-content: space-between; align-items: center; }
        nav .logo { font-size: 21px; font-weight: bold; }
        nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 1000px; margin: 35px auto; padding: 0 20px; }
        .back-button { display: inline-block; margin-bottom: 20px; color: #023e8a; text-decoration: none; font-weight: bold; }
        .back-button:hover { text-decoration: underline; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .header-flex h1 { color: #023e8a; margin: 0; }
        .filter-form { display: flex; gap: 10px; align-items: center; background: white; padding: 10px 15px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .filter-form select { padding: 8px; border: 1px solid #ccc; border-radius: 6px; }
        .filter-form button { padding: 8px 15px; background: #0077b6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        
        .summary-boxes { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-bottom: 30px; }
        .box { background: white; padding: 20px 15px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .box h3 { margin: 0 0 10px; font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .box .val { font-size: 22px; font-weight: bold; color: #023e8a; }
        .box .val.red { color: #dc3545; }
        .box .val.orange { color: #d97706; }
        
        .table-container { background: white; border-radius: 12px; overflow-x: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.07); border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; min-width: 650px; }
        th { background: #023e8a; color: white; padding: 14px; text-align: left; font-size: 13px; }
        td { padding: 13px 14px; border-bottom: 1px solid #eee; font-size: 13px; }
        tr:hover { background: #f8fbff; }

        .badge-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .badge-status.present { background: #e6f7ef; color: #12805c; border: 1px solid #a8e0c2; }
        .badge-status.late { background: #fff4d8; color: #b7791f; border: 1px solid #f0d58a; }
        .badge-status.undertime { background: #fff8e6; color: #d97706; border: 1px solid #fcd34d; }
        .badge-status.overtime { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-status.incomplete { background: #fff1f2; color: #b91c1c; border: 1px solid #fecaca; }
        .badge-status.absent { background: #ffe8ec; color: #c43d4b; border: 1px solid #f2b8c2; }

        .time-sub {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
        }
        .time-sub.late { background: #fff1f2; color: #dc2626; }
        .time-sub.undertime { background: #fff8e6; color: #b7791f; }
        .time-sub.overtime { background: #eff6ff; color: #2563eb; }

        .correction-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        @media print {
            nav, .back-button, .filter-form, button, .correction-section, .no-print, .action-buttons-group {
                display: none !important;
            }
            body { background: white; }
            .container { margin: 0; padding: 0; max-width: 100%; }
            .table-container { box-shadow: none; border: 1px solid #ccc; }
            th { background: #f0f0f0 !important; color: black !important; border-bottom: 2px solid #000; }
            td { border-bottom: 1px solid #ccc; }
        }
        
        @media (max-width: 900px) {
            .summary-boxes { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 700px) {
            .summary-boxes { grid-template-columns: 1fr 1fr; }
            .header-flex { flex-direction: column; align-items: flex-start; }
            .action-buttons-group { width: 100%; flex-direction: column; }
            .action-buttons-group button, .action-buttons-group a { width: 100%; text-align: center; justify-content: center; }
            nav { padding: 12px 15px; flex-direction: column; gap: 10px; text-align: center; }
            nav div { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
            nav a { margin-left: 0; }
            .correction-form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">Otirasor Beach and Resort</div>
    <div>
        <a href="/employee/dashboard">Dashboard</a>
        <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="/logout" method="POST" style="display: none;">@csrf</form>
    </div>
</nav>

<div class="container">
    <a href="/employee/dashboard" class="back-button">← Back to Dashboard</a>

    <div class="header-flex">
        <h1>My Attendance — {{ $startOfMonth->format('F Y') }}</h1>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;" class="action-buttons-group">
            <form method="GET" action="/employee/my-attendance" class="filter-form">
                <select name="month">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endfor
                </select>
                <select name="year">
                    @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <button type="submit">Filter</button>
            </form>

            <a href="{{ route('employee.my-attendance.download-pdf', ['month' => $month, 'year' => $year]) }}" target="_blank"
               style="padding: 10px 18px; background: #0077b6; color: white; border-radius: 8px; font-weight: bold; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                📄 Download Attendance PDF
            </a>

            <a href="{{ route('employee.my-attendance.download-csv', ['month' => $month, 'year' => $year]) }}" 
               style="padding: 10px 16px; background: #10b981; color: white; border-radius: 8px; font-weight: bold; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                📊 Download CSV
            </a>
        </div>
    </div>

    <!-- SUMMARY CARDS WITH ICONS -->
    <div class="summary-boxes">
        <div class="box">
            <h3>📅 Days Present</h3>
            <div class="val">{{ $summary['days_present'] }}</div>
        </div>
        <div class="box">
            <h3>⏱️ Worked Hours</h3>
            <div class="val">{{ $summary['worked_hours'] }}h</div>
        </div>
        <div class="box">
            <h3>⚠️ Late</h3>
            <div class="val {{ $summary['late_minutes'] > 0 ? 'red' : '' }}">
                {{ $summary['late_minutes'] > 0 ? (intdiv($summary['late_minutes'], 60) > 0 ? intdiv($summary['late_minutes'], 60).'h ' : '').($summary['late_minutes'] % 60).'m' : '0m' }}
            </div>
        </div>
        <div class="box">
            <h3>⏳ Undertime</h3>
            <div class="val {{ $summary['undertime_minutes'] > 0 ? 'red' : '' }}">
                {{ $summary['undertime_minutes'] > 0 ? (intdiv($summary['undertime_minutes'], 60) > 0 ? intdiv($summary['undertime_minutes'], 60).'h ' : '').($summary['undertime_minutes'] % 60).'m' : '0m' }}
            </div>
        </div>
        <div class="box">
            <h3>⚡ Overtime</h3>
            <div class="val {{ $summary['overtime_minutes'] > 0 ? 'orange' : '' }}">
                {{ $summary['overtime_minutes'] > 0 ? (intdiv($summary['overtime_minutes'], 60) > 0 ? intdiv($summary['overtime_minutes'], 60).'h ' : '').($summary['overtime_minutes'] % 60).'m' : '0m' }}
            </div>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Late</th>
                    <th>Undertime</th>
                    <th>Overtime</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $formatShortDuration = function ($minutes) {
                        $minutes = (int) $minutes;
                        if ($minutes <= 0) return '—';
                        $hours = intdiv($minutes, 60);
                        $remainingMinutes = $minutes % 60;
                        $parts = [];
                        if ($hours > 0) $parts[] = $hours . 'h';
                        if ($remainingMinutes > 0) $parts[] = $remainingMinutes . 'm';
                        return implode(' ', $parts);
                    };
                @endphp

                @forelse($records as $r)
                    @php
                        $late = (int) ($r->late_minutes ?? 0);
                        $undertime = (int) ($r->undertime_minutes ?? 0);
                        $overtime = (int) ($r->overtime_minutes ?? 0);
                        $hasTimeIn = !empty($r->time_in);
                        $hasTimeOut = !empty($r->time_out);

                        // DYNAMIC STATUS BADGE LOGIC
                        if (!$hasTimeIn) {
                            $statusLabel = 'Absent';
                            $statusClass = 'absent';
                        } elseif ($hasTimeIn && $hasTimeOut) {
                            $workedMins = \Carbon\Carbon::parse($r->time_in)->diffInMinutes(\Carbon\Carbon::parse($r->time_out));

                            if ($workedMins < 60) {
                                $statusLabel = 'Incomplete';
                                $statusClass = 'incomplete';
                            } elseif ($overtime > 0) {
                                $statusLabel = 'Overtime';
                                $statusClass = 'overtime';
                            } elseif ($undertime > 0 && $late > 0) {
                                $statusLabel = 'Late & Undertime';
                                $statusClass = 'undertime';
                            } elseif ($undertime > 0) {
                                $statusLabel = 'Undertime';
                                $statusClass = 'undertime';
                            } elseif ($late > 0) {
                                $statusLabel = 'Late';
                                $statusClass = 'late';
                            } else {
                                $statusLabel = 'Present';
                                $statusClass = 'present';
                            }
                        } else {
                            $statusLabel = 'Clocked In';
                            $statusClass = 'present';
                        }
                    @endphp
                    <tr>
                        <td><strong>{{ \Carbon\Carbon::parse($r->date)->format('M d, Y (D)') }}</strong></td>
                        <td>{{ $r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i A') : '—' }}</td>
                        <td>{{ $r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i A') : '—' }}</td>
                        <td>
                            @if($late > 0)
                                <span class="time-sub late">⚠️ {{ $formatShortDuration($late) }}</span>
                            @else — @endif
                        </td>
                        <td>
                            @if($undertime > 0)
                                <span class="time-sub undertime">⏳ {{ $formatShortDuration($undertime) }}</span>
                            @else — @endif
                        </td>
                        <td>
                            @if($overtime > 0)
                                <span class="time-sub overtime">⚡ {{ $formatShortDuration($overtime) }}</span>
                            @else — @endif
                        </td>
                        <td>
                            <span class="badge-status {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #777;">No attendance records found for this month.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="correction-section" style="background: white; border-radius: 12px; padding: 25px; margin-top: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); border: 1px solid #e2e8f0;">
        <h3 style="color: #023e8a; margin-top: 0;">Request Attendance Correction</h3>
        <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Forgot to Time In or Time Out? Submit a request for manual correction.</p>

        @if(session('success'))
            <div style="background: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background: #f8d7da; color: #842029; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-weight: bold;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('employee.my-attendance.correction') }}" class="correction-form-grid">
            @csrf
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px;">Date</label>
                <input type="date" name="date" max="{{ now()->format('Y-m-d') }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            </div>
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px;">Reason</label>
                <input type="text" name="reason" placeholder="e.g. Forgot to time in" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            </div>
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px;">Actual Time In</label>
                <input type="time" name="time_in" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            </div>
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px;">Actual Time Out</label>
                <input type="time" name="time_out" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            </div>
            <div style="grid-column: 1 / -1;">
                <button type="submit" style="background: #0077b6; color: white; padding: 12px 20px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; width: 100%;">Submit Request</button>
            </div>
        </form>

        <h4 style="color: #023e8a; margin-bottom: 15px;">My Correction Requests</h4>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px; min-width: 500px;">
                <thead>
                    <tr style="background: #f8fcfd; text-align: left;">
                        <th style="padding: 10px; border-bottom: 2px solid #eee;">Date</th>
                        <th style="padding: 10px; border-bottom: 2px solid #eee;">Time In</th>
                        <th style="padding: 10px; border-bottom: 2px solid #eee;">Time Out</th>
                        <th style="padding: 10px; border-bottom: 2px solid #eee;">Reason</th>
                        <th style="padding: 10px; border-bottom: 2px solid #eee;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($correctionRequests as $req)
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ \Carbon\Carbon::parse($req->date)->format('M d, Y') }}</td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ \Carbon\Carbon::parse($req->time_in)->format('h:i A') }}</td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ \Carbon\Carbon::parse($req->time_out)->format('h:i A') }}</td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $req->reason }}</td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee;">
                                @if($req->status === 'Pending')
                                    <span style="color: #856404; font-weight: bold;">Pending</span>
                                @elseif($req->status === 'Approved')
                                    <span style="color: #198754; font-weight: bold;">Approved</span>
                                @else
                                    <span style="color: #dc3545; font-weight: bold;">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 20px; text-align: center; color: #888;">No correction requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>