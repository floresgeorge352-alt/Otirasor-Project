<style>
    .emp-avatar-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #0284c7;
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 13px;
        margin-right: 8px;
        vertical-align: middle;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .duration-badge {
        font-weight: 700;
        font-size: 13px;
    }
    .worked-hours-pill {
        background: #e0f2fe;
        color: #0369a1;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 13px;
        border: 1px solid #bae6fd;
        display: inline-block;
    }
</style>

<div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background-color: #f5f8fc; border-bottom: 2px solid #e1e9f0;">
                <th style="padding: 12px; font-weight: bold; color: #023e8a;">Employee Name</th>
                <th style="padding: 12px; font-weight: bold; color: #10b981;">Days Present</th>
                <th style="padding: 12px; font-weight: bold; color: #ef4444;">Days Late</th>
                <th style="padding: 12px; font-weight: bold; color: #6b7280;">Days Absent</th>
                <th style="padding: 12px; font-weight: bold; color: #dc2626;">Late</th>
                <th style="padding: 12px; font-weight: bold; color: #2563eb;">Overtime</th>
                <th style="padding: 12px; font-weight: bold; color: #d97706;">Undertime</th>
                <th style="padding: 12px; font-weight: bold; color: #059669;">Total Worked</th>
            </tr>
        </thead>
        <tbody>
            @php
                $formatShort = function ($minutes) {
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

            @forelse($employeeStats as $stat)
                <tr style="border-bottom: 1px solid #edf1f5;">
                    <td style="padding: 12px; font-weight: 600; color: #263746;">
                        <span class="emp-avatar-circle">{{ strtoupper(substr($stat['name'], 0, 1)) }}</span>
                        <strong>{{ $stat['name'] }}</strong>
                    </td>
                    <td style="padding: 12px; color: #10b981; font-weight: 700;">{{ $stat['present'] }}</td>
                    <td style="padding: 12px; color: #ef4444; font-weight: 700;">{{ $stat['late_count'] }}</td>
                    <td style="padding: 12px; color: #6b7280; font-weight: 700;">{{ $stat['absent_count'] }}</td>
                    <td style="padding: 12px; color: #dc2626;" class="duration-badge">
                        {{ $formatShort($stat['late_minutes']) }}
                    </td>
                    <td style="padding: 12px; color: #2563eb;" class="duration-badge">
                        {{ $formatShort($stat['overtime_minutes']) }}
                    </td>
                    <td style="padding: 12px; color: #d97706;" class="duration-badge">
                        {{ $formatShort($stat['undertime_minutes']) }}
                    </td>
                    <td style="padding: 12px;">
                        <span class="worked-hours-pill">{{ $stat['worked_hours'] }} hrs</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding: 20px; text-align: center; color: #7a8793;">No employee records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>