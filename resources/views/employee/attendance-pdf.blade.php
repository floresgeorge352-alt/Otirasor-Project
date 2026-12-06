<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Attendance - {{ $startOfMonth->format('F Y') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 20px; font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1e293b; background: #ffffff; }

        .header {
            text-align: center;
            border-bottom: 2px solid #023e8a;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h1 {
            color: #023e8a;
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header p {
            margin: 3px 0 0;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .meta-table td {
            padding: 5px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 10px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background: #f8fafc;
        }

        .summary-table th {
            background: #023e8a;
            color: white;
            padding: 6px;
            font-size: 9px;
            text-transform: uppercase;
        }

        .summary-table td {
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            border: 1px solid #e2e8f0;
        }

        table.records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.records-table th {
            background: #023e8a;
            color: white;
            padding: 7px;
            font-size: 9px;
            text-transform: uppercase;
            text-align: left;
        }

        table.records-table td {
            padding: 7px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9.5px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8.5px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    @php
        $emp = $user ?? auth()->user();
    @endphp

    <div class="header">
        <h1>Otirasor Beach and Resort</h1>
        <p>Employee Monthly Attendance Summary</p>
    </div>

    <table class="meta-table">
        <tr>
            <td width="50%"><strong>Employee Name:</strong> {{ $emp->name }}</td>
            <td width="50%" style="text-align: right;"><strong>Period:</strong> {{ $startOfMonth->format('F Y') }}</td>
        </tr>
        <tr>
            <td><strong>Email Address:</strong> {{ $emp->email }}</td>
            <td style="text-align: right;"><strong>Generated:</strong> {{ now()->format('M d, Y h:i A') }}</td>
        </tr>
    </table>

    <table class="summary-table">
        <thead>
            <tr>
                <th>Days Present</th>
                <th>Days Completed</th>
                <th>Worked Hours</th>
                <th>Late (Mins)</th>
                <th>Undertime (Mins)</th>
                <th>Overtime (Mins)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="color: #166534;">{{ $summary['days_present'] }}</td>
                <td style="color: #0284c7;">{{ $summary['days_completed'] }}</td>
                <td style="color: #023e8a;">{{ $summary['worked_hours'] }} hrs</td>
                <td style="color: {{ $summary['late_minutes'] > 0 ? '#dc2626' : '#64748b' }}">{{ $summary['late_minutes'] }}</td>
                <td style="color: {{ $summary['undertime_minutes'] > 0 ? '#dc2626' : '#64748b' }}">{{ $summary['undertime_minutes'] }}</td>
                <td style="color: {{ $summary['overtime_minutes'] > 0 ? '#d97706' : '#64748b' }}">{{ $summary['overtime_minutes'] }}</td>
            </tr>
        </tbody>
    </table>

    <table class="records-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th style="text-align: right;">Late</th>
                <th style="text-align: right;">Undertime</th>
                <th style="text-align: right;">Overtime</th>
                <th style="text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->date)->format('M d, Y (D)') }}</td>
                    <td>{{ $r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i A') : '—' }}</td>
                    <td>{{ $r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i A') : '—' }}</td>
                    <td style="text-align: right; color: {{ $r->late_minutes > 0 ? '#dc2626' : '#64748b' }}">{{ $r->late_minutes ?? 0 }}m</td>
                    <td style="text-align: right; color: {{ $r->undertime_minutes > 0 ? '#dc2626' : '#64748b' }}">{{ $r->undertime_minutes ?? 0 }}m</td>
                    <td style="text-align: right; color: {{ $r->overtime_minutes > 0 ? '#d97706' : '#64748b' }}">{{ $r->overtime_minutes ?? 0 }}m</td>
                    <td style="text-align: center; font-weight: bold; color: {{ strtolower($r->status) === 'present' ? '#166534' : '#dc2626' }}">{{ $r->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #64748b;">No attendance records found for this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Otirasor Beach and Resort &middot; Official Employee Attendance Record &middot; System Generated
    </div>

</body>
</html>