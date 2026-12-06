<style>
    .badge-status {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }
    .badge-status.present { background: #e6f7ef; color: #12805c; border: 1px solid #a8e0c2; }
    .badge-status.late { background: #fff4d8; color: #b7791f; border: 1px solid #f0d58a; }
    .badge-status.undertime { background: #fff8e6; color: #d97706; border: 1px solid #fcd34d; }
    .badge-status.overtime { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .badge-status.incomplete { background: #fff1f2; color: #b91c1c; border: 1px solid #fecaca; }
    .badge-status.absent { background: #ffe8ec; color: #c43d4b; border: 1px solid #f2b8c2; }
    .badge-status.rest { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }
    
    .time-badge {
        font-weight: 700;
        color: #1e293b;
        font-size: 13px;
    }
    .time-sub {
        font-size: 11px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
        margin-top: 3px;
    }
    .time-sub.late { background: #fff1f2; color: #dc2626; }
    .time-sub.undertime { background: #fff8e6; color: #b7791f; }
    .time-sub.overtime { background: #eff6ff; color: #2563eb; }
</style>

<table>
    <thead>
        <tr>
            <th>Employee Name</th>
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

        @forelse ($attendances as $attendance)
            @php
                $late = (int) ($attendance->late_minutes ?? 0);
                $undertime = (int) ($attendance->undertime_minutes ?? 0);
                $overtime = (int) ($attendance->overtime_minutes ?? 0);
                $hasTimeIn = !empty($attendance->time_in);
                $hasTimeOut = !empty($attendance->time_out);

                // DYNAMIC STATUS BADGE LOGIC
                if (!$hasTimeIn) {
                    $statusLabel = 'Absent';
                    $statusClass = 'absent';
                } elseif ($hasTimeIn && $hasTimeOut) {
                    $workedMins = \Carbon\Carbon::parse($attendance->time_in)->diffInMinutes(\Carbon\Carbon::parse($attendance->time_out));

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
                <td><strong>{{ $attendance->user->name ?? 'Unknown Employee' }}</strong></td>
                <td>{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</td>
                <td class="time-badge">
                    @if ($attendance->time_in)
                        {{ \Carbon\Carbon::parse($attendance->time_in)->format('h:i A') }}
                    @else
                        —
                    @endif
                </td>
                <td class="time-badge">
                    @if ($attendance->time_out)
                        {{ \Carbon\Carbon::parse($attendance->time_out)->format('h:i A') }}
                    @else
                        —
                    @endif
                </td>
                <td>
                    @if ($late > 0)
                        <span class="time-sub late">⚠️ {{ $formatShortDuration($late) }} late</span>
                    @else
                        —
                    @endif
                </td>
                <td>
                    @if ($undertime > 0)
                        <span class="time-sub undertime">⏳ {{ $formatShortDuration($undertime) }}</span>
                    @else
                        —
                    @endif
                </td>
                <td>
                    @if ($overtime > 0)
                        <span class="time-sub overtime">⚡ {{ $formatShortDuration($overtime) }}</span>

                        @php
                            $overtimeStatus = $attendance->overtime_status ?? 'Not Requested';
                            $overtimeStatusClass = match ($overtimeStatus) {
                                'Approved' => 'approved',
                                'Rejected' => 'rejected',
                                default => '',
                            };
                        @endphp

                        <br>
                        <small class="overtime-status {{ $overtimeStatusClass }}">
                            {{ $overtimeStatus }}
                        </small>

                        @if ($overtimeStatus === 'Pending Approval')
                            <div class="overtime-actions">
                                <form method="POST" action="{{ route('admin.attendance.approve-overtime', $attendance->id) }}" onsubmit="return confirm('Approve this overtime record?')">
                                    @csrf
                                    <button type="submit" class="approve-button">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.attendance.reject-overtime', $attendance->id) }}" onsubmit="return confirm('Reject this overtime record?')">
                                    @csrf
                                    <button type="submit" class="reject-button">Reject</button>
                                </form>
                            </div>
                        @endif
                    @else
                        —
                    @endif
                </td>
                <td>
                    <span class="badge-status {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="empty">No attendance records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>