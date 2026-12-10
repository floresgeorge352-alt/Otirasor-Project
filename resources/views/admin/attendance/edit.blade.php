<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Attendance - Otirasor Beach</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f7fb; color: #333; }
        .container { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; border-radius: 12px; padding: 28px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        h2 { color: #023e8a; margin-bottom: 5px; }
        .sub { color: #666; font-size: 14px; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        label { display: block; font-weight: bold; font-size: 14px; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
        .full { grid-column: 1 / -1; }
        .btn { background: #0077b6; color: white; padding: 12px 20px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; width: 100%; }
        .back { display: inline-block; margin-bottom: 15px; color: #023e8a; font-weight: bold; text-decoration: none; }
        .err { background: #f8d7da; color: #842029; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        .hint { font-size: 12px; color: #777; margin-top: 4px; }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ route('admin.attendance.index') }}" class="back">← Back to Attendance</a>

    <div class="card">
        <h2>Edit Attendance</h2>
        <p class="sub">Employee: <strong>{{ $attendance->user->name ?? 'Unknown' }}</strong></p>

        @if($errors->any())
            <div class="err">
                @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.attendance.update', $attendance->id) }}" class="grid">
            @csrf
            @method('PUT')

            <div class="full">
                <label>Date</label>
                <input type="date" name="date" required
                       value="{{ old('date', \Carbon\Carbon::parse($attendance->date)->format('Y-m-d')) }}">
            </div>

            <div>
                <label>Time In</label>
                <input type="time" name="time_in"
                       value="{{ old('time_in', $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('H:i') : '') }}">
            </div>

            <div>
                <label>Time Out</label>
                <input type="time" name="time_out"
                       value="{{ old('time_out', $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '') }}">
            </div>

            <div>
                <label>Late (minutes)</label>
                <input type="number" min="0" name="late_minutes" value="{{ old('late_minutes', $attendance->late_minutes ?? 0) }}">
            </div>

            <div>
                <label>Undertime (minutes)</label>
                <input type="number" min="0" name="undertime_minutes" value="{{ old('undertime_minutes', $attendance->undertime_minutes ?? 0) }}">
            </div>

            <div>
                <label>Overtime (minutes)</label>
                <input type="number" min="0" name="overtime_minutes" value="{{ old('overtime_minutes', $attendance->overtime_minutes ?? 0) }}">
            </div>

            <div>
                <label>Overtime Status</label>
                <select name="overtime_status">
                    @foreach(['', 'Pending Approval', 'Approved', 'Rejected'] as $s)
                        <option value="{{ $s }}" {{ old('overtime_status', $attendance->overtime_status) === $s ? 'selected' : '' }}>
                            {{ $s === '' ? '— None —' : $s }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="full">
                <p class="hint">Ilagay mo mismo ang late/undertime/overtime minutes. Hindi ito auto-computed sa page na ito.</p>
            </div>

            <div class="full">
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>