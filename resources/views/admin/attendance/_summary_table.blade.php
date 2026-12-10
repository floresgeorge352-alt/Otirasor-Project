@php
    // 1406 -> "23h 26m"
    $fmt = function ($m) {
        $m = (int) round($m);
        if ($m <= 0) return '0m';
        $h = intdiv($m, 60);
        $r = $m % 60;
        return trim(($h ? $h . 'h ' : '') . ($r ? $r . 'm' : ''));
    };

    $avatarColors = ['#0284c7', '#7c3aed', '#059669', '#ea580c', '#db2777', '#0d9488', '#4f46e5', '#ca8a04'];
    $rows = collect($summaries);
@endphp

{{-- Data para sa stat cards sa itaas (binabasa ng JS) --}}
<div id="summary-data" hidden
     data-employees="{{ $rows->count() }}"
     data-present="{{ $rows->sum('days_present') }}"
     data-late="{{ $fmt($rows->sum('late_minutes')) }}"
     data-undertime="{{ $fmt($rows->sum('undertime_minutes')) }}"></div>

<table>
    <thead>
        <tr>
            <th>Employee</th>
            <th>Days Present</th>
            <th>Completed</th>
            <th>Worked Hours</th>
            <th>Late</th>
            <th>Undertime</th>
            <th>Overtime</th>
        </tr>
    </thead>
    <tbody>
        @forelse($summaries as $s)
            @php
                $color = $avatarColors[$s['employee']->id % count($avatarColors)];
            @endphp
            <tr>
                <td>
                    <div class="emp-cell">
                        <span class="emp-avatar" style="background: {{ $color }};">
                            {{ strtoupper(substr($s['employee']->name, 0, 1)) }}
                        </span>
                        <span>{{ $s['employee']->name }}</span>
                    </div>
                </td>
                <td style="color: #10b981; font-weight: 700;">{{ $s['days_present'] }}</td>
                <td style="color: #0284c7; font-weight: 700;">{{ $s['days_completed'] }}</td>
                <td>
                    <span class="summary-worked-badge">{{ $fmt($s['worked_hours'] * 60) }}</span>
                </td>
                <td class="{{ $s['late_minutes'] > 0 ? 'red' : 'gray' }}" style="font-weight: 600;"
                    title="{{ $s['late_minutes'] }} minutes">
                    {{ $s['late_minutes'] > 0 ? $fmt($s['late_minutes']) : '—' }}
                </td>
                <td class="{{ $s['undertime_minutes'] > 0 ? 'red' : 'gray' }}" style="font-weight: 600;"
                    title="{{ $s['undertime_minutes'] }} minutes">
                    {{ $s['undertime_minutes'] > 0 ? $fmt($s['undertime_minutes']) : '—' }}
                </td>
                <td class="{{ $s['overtime_minutes'] > 0 ? 'orange' : 'gray' }}" style="font-weight: 600;"
                    title="{{ $s['overtime_minutes'] }} minutes">
                    {{ $s['overtime_minutes'] > 0 ? $fmt($s['overtime_minutes']) : '—' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="empty">👥 No employees found.</td>
            </tr>
        @endforelse
    </tbody>
</table>