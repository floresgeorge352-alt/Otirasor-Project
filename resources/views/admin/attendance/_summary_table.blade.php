<style>
    .summary-worked-badge {
        display: inline-block;
        background: #e0f2fe;
        color: #0369a1;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 13px;
        border: 1px solid #bae6fd;
    }
    .emp-avatar-initial {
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
    }
</style>

<table>
    <thead>
        <tr>
            <th>Employee</th>
            <th>Days Present</th>
            <th>Completed</th>
            <th>Worked Hours</th>
            <th>Late (min)</th>
            <th>Undertime (min)</th>
            <th>Overtime (min)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($summaries as $s)
            <tr>
                <td>
                    <span class="emp-avatar-initial">{{ strtoupper(substr($s['employee']->name, 0, 1)) }}</span>
                    <strong>{{ $s['employee']->name }}</strong>
                </td>
                <td style="color: #10b981; font-weight: 700;">{{ $s['days_present'] }}</td>
                <td style="color: #0284c7; font-weight: 700;">{{ $s['days_completed'] }}</td>
                <td>
                    <span class="summary-worked-badge">{{ $s['worked_hours'] }}h</span>
                </td>
                <td class="{{ $s['late_minutes'] > 0 ? 'red' : 'gray' }}" style="font-weight: 600;">
                    {{ $s['late_minutes'] > 0 ? $s['late_minutes'] . 'm' : '—' }}
                </td>
                <td class="{{ $s['undertime_minutes'] > 0 ? 'red' : 'gray' }}" style="font-weight: 600;">
                    {{ $s['undertime_minutes'] > 0 ? $s['undertime_minutes'] . 'm' : '—' }}
                </td>
                <td class="{{ $s['overtime_minutes'] > 0 ? 'orange' : 'gray' }}" style="font-weight: 600;">
                    {{ $s['overtime_minutes'] > 0 ? $s['overtime_minutes'] . 'm' : '—' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="empty">No employee attendance summaries found.</td>
            </tr>
        @endforelse
    </tbody>
</table>