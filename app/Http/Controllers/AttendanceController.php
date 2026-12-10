<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\User;
use App\Events\AttendanceUpdated;
use App\Notifications\AttendanceCorrectionNotification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceController extends Controller
{
    private function isScheduledWorkDay(User $user, Carbon $date): bool
    {
        $workDays = $user->work_days ?? [];

        if (!is_array($workDays) || empty($workDays)) {
            return false;
        }

        return in_array($date->format('l'), $workDays, true);
    }

    private function recordTimeIn(User $user)
    {
        $today = Carbon::today();
        $isWorkDay = $this->isScheduledWorkDay($user, $today);

        $attendance = Attendance::firstOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today->toDateString(),
            ],
            [
                'status' => 'Present',
            ]
        );

        if ($attendance->time_in) {
            return [
                'status' => 'error',
                'message' => 'You have already recorded your Time In today.'
            ];
        }

        $timeIn = now();
        $lateMinutes = 0;

        if ($isWorkDay && $user->regular_time_in) {
            $scheduledTimeIn = Carbon::parse(
                $today->toDateString() . ' ' . $user->regular_time_in
            );

            $lateStartsAt = $scheduledTimeIn
                ->copy()
                ->addMinutes((int) $user->grace_period_minutes);

            if ($timeIn->greaterThan($lateStartsAt)) {
                $lateMinutes = (int) $lateStartsAt->diffInMinutes($timeIn);
            }
        }

        $attendance->update([
            'time_in' => $timeIn,
            'status' => 'Present',
            'late_minutes' => $lateMinutes,
        ]);

        // REAL-TIME ADMIN ATTENDANCE UPDATE
        event(new AttendanceUpdated($attendance->id, 'time_in'));

        return [
            'status' => 'success',
            'type' => 'time_in',
            'message' => 'Time In recorded at ' . $timeIn->format('h:i A') . ($lateMinutes > 0 ? " ({$lateMinutes}m Late)" : ''),
            'employee_name' => $user->name,
            'time' => $timeIn->format('h:i A')
        ];
    }

    private function recordTimeOut(User $user)
    {
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->whereNotNull('time_in')
            ->whereNull('time_out')
            ->first();

        if (!$attendance) {
            $attendance = Attendance::where('user_id', $user->id)
                ->whereNull('time_out')
                ->latest('date')
                ->first();
        }

        if (!$attendance || !$attendance->time_in) {
            return [
                'status' => 'error',
                'message' => 'You need to record your Time In first.'
            ];
        }

        // 1-MINUTE PROTECTION
        if (Carbon::parse($attendance->time_in)->diffInMinutes(now()) < 1) {
            return [
                'status' => 'error',
                'message' => 'You just recorded your Time In! Please wait at least 1 minute before recording Time Out.'
            ];
        }

        $attendanceDate = Carbon::parse($attendance->date);
        $isWorkDay = $this->isScheduledWorkDay($user, $attendanceDate);

        $timeOut = now();
        $undertimeMinutes = 0;
        $overtimeMinutes = 0;
        $overtimeStatus = 'Not Requested';

        $totalWorkedMinutes = Carbon::parse($attendance->time_in)->diffInMinutes($timeOut);

        if ($user->regular_time_out) {
            $scheduledTimeOut = Carbon::parse(
                $attendanceDate->toDateString() . ' ' . $user->regular_time_out
            );

            if ($scheduledTimeOut->lessThan(Carbon::parse($attendance->time_in))) {
                $scheduledTimeOut->addDay();
            }

            if ($timeOut->lessThan($scheduledTimeOut)) {
                $undertimeMinutes = (int) $timeOut->diffInMinutes($scheduledTimeOut);
            } elseif ($timeOut->greaterThan($scheduledTimeOut)) {
                $overtimeMinutes = (int) $scheduledTimeOut->diffInMinutes($timeOut);
                $overtimeStatus = 'Pending Approval';
            }
        } else {
            if ($totalWorkedMinutes < 480) {
                $undertimeMinutes = 480 - (int) $totalWorkedMinutes;
            } elseif ($totalWorkedMinutes > 480) {
                $overtimeMinutes = (int) $totalWorkedMinutes - 480;
                $overtimeStatus = 'Pending Approval';
            }
        }

        // Maximum 8 hours (480 minutes) undertime cap per shift
        $undertimeMinutes = min(480, max(0, $undertimeMinutes));

        // INCOMPLETE SHIFT PROTECTION
        $status = $totalWorkedMinutes < 60 ? 'Incomplete' : 'Present';

        $attendance->update([
            'time_out' => $timeOut,
            'status' => $status,
            'undertime_minutes' => $undertimeMinutes,
            'overtime_minutes' => $overtimeMinutes,
            'overtime_status' => $overtimeStatus,
        ]);

        // REAL-TIME ADMIN ATTENDANCE UPDATE
        event(new AttendanceUpdated($attendance->id, 'time_out'));

        return [
            'status' => 'success',
            'type' => 'time_out',
            'message' => 'Time Out recorded at ' . $timeOut->format('h:i A'),
            'employee_name' => $user->name,
            'time' => $timeOut->format('h:i A')
        ];
    }

    public function timeIn(Request $request)
    {
        $result = $this->recordTimeIn($request->user());
        if ($result['status'] === 'error') {
            return back()->with('error', $result['message']);
        }
        return back()->with('success', $result['message']);
    }

    public function timeOut(Request $request)
    {
        $result = $this->recordTimeOut($request->user());
        if ($result['status'] === 'error') {
            return back()->with('error', $result['message']);
        }
        return back()->with('success', $result['message']);
    }

    /**
     * FRONT DESK KIOSK QR SCANNER
     */
    public function kiosk()
    {
        return view('admin.kiosk');
    }

    public function processKioskScan(Request $request)
    {
        $request->validate([
            'employee_id' => 'required'
        ]);

        $rawInput = trim($request->input('employee_id'));
        $extractedId = $rawInput;

        if (filter_var($rawInput, FILTER_VALIDATE_URL) || str_contains($rawInput, '/')) {
            $path = parse_url($rawInput, PHP_URL_PATH);
            $parts = explode('/', trim($path, '/'));
            $extractedId = end($parts);
        }

        $user = User::where('id', $extractedId)
            ->orWhere('email', $rawInput)
            ->orWhere('name', $rawInput)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Employee QR Code / User Not Found!'
            ], 404);
        }

        $today = Carbon::today()->toDateString();
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance || !$attendance->time_in) {
            $res = $this->recordTimeIn($user);
        } elseif (!$attendance->time_out) {
            $res = $this->recordTimeOut($user);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Complete: {$user->name} has already recorded both Time In & Time Out for today!"
            ]);
        }

        if ($res['status'] === 'error') {
            return response()->json([
                'success' => false,
                'message' => $res['message']
            ]);
        }

        return response()->json([
            'success' => true,
            'type' => $res['type'],
            'employee_name' => $res['employee_name'],
            'time' => $res['time'],
            'message' => $res['message']
        ]);
    }

    /**
     * PUBLIC QR SCANNING METHODS
     */

    public function scan($employee)
    {
        $user = User::findOrFail($employee);

        return view('employee.attendance-scan', [
            'employee' => $user,
        ]);
    }

    public function qrTimeIn($employee)
    {
        $user = User::findOrFail($employee);
        $res = $this->recordTimeIn($user);

        if ($res['status'] === 'error') {
            return back()->with('error', $res['message']);
        }
        return back()->with('success', $res['message']);
    }

    public function qrTimeOut($employee)
    {
        $user = User::findOrFail($employee);
        $res = $this->recordTimeOut($user);

        if ($res['status'] === 'error') {
            return back()->with('error', $res['message']);
        }
        return back()->with('success', $res['message']);
    }

    public function myAttendance(Request $request)
    {
        $user = $request->user();
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $records = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString(),
            ])
            ->orderBy('date', 'desc')
            ->get();

        $daysPresent = $records->where('status', 'Present')->count();
        $daysCompleted = $records->whereNotNull('time_out')->count();
        $totalLate = (int) $records->sum('late_minutes');
        $totalUndertime = (int) $records->sum('undertime_minutes');
        $totalOvertime = (int) $records->sum('overtime_minutes');

        $unpaidBreakMinutes = (int) ($user->unpaid_break_minutes ?? 0);

        $totalWorkedMinutes = $records
            ->filter(fn ($record) => $record->time_in && $record->time_out)
            ->sum(function ($record) use ($user, $unpaidBreakMinutes) {
                $workedMinutes = Carbon::parse($record->time_in)
                    ->diffInMinutes(Carbon::parse($record->time_out));

                $isWorkDay = $this->isScheduledWorkDay(
                    $user,
                    Carbon::parse($record->date)
                );

                if ($isWorkDay) {
                    $workedMinutes -= $unpaidBreakMinutes;
                }

                return max(0, $workedMinutes);
            });

        $summary = [
            'days_present' => $daysPresent,
            'days_completed' => $daysCompleted,
            'late_minutes' => $totalLate,
            'undertime_minutes' => $totalUndertime,
            'overtime_minutes' => $totalOvertime,
            'worked_hours' => round($totalWorkedMinutes / 60, 2),
        ];

        $correctionRequests = AttendanceCorrection::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('employee.my-attendance', compact(
            'records',
            'summary',
            'month',
            'year',
            'startOfMonth',
            'endOfMonth',
            'correctionRequests'
        ));
    }

    /**
     * DOWNLOAD EMPLOYEE ATTENDANCE PDF REPORT
     */
    public function downloadMyPdf(Request $request)
    {
        $user = $request->user();
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $records = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString(),
            ])
            ->orderBy('date', 'asc')
            ->get();

        $daysPresent = $records->where('status', 'Present')->count();
        $daysCompleted = $records->whereNotNull('time_out')->count();
        $totalLate = (int) $records->sum('late_minutes');
        $totalUndertime = (int) $records->sum('undertime_minutes');
        $totalOvertime = (int) $records->sum('overtime_minutes');

        $unpaidBreakMinutes = (int) ($user->unpaid_break_minutes ?? 0);

        $totalWorkedMinutes = $records
            ->filter(fn ($record) => $record->time_in && $record->time_out)
            ->sum(function ($record) use ($user, $unpaidBreakMinutes) {
                $workedMinutes = Carbon::parse($record->time_in)
                    ->diffInMinutes(Carbon::parse($record->time_out));

                $isWorkDay = $this->isScheduledWorkDay($user, Carbon::parse($record->date));

                if ($isWorkDay) {
                    $workedMinutes -= $unpaidBreakMinutes;
                }

                return max(0, $workedMinutes);
            });

        $summary = [
            'days_present' => $daysPresent,
            'days_completed' => $daysCompleted,
            'late_minutes' => $totalLate,
            'undertime_minutes' => $totalUndertime,
            'overtime_minutes' => $totalOvertime,
            'worked_hours' => round($totalWorkedMinutes / 60, 2),
        ];

        $pdf = Pdf::loadView('employee.attendance-pdf', compact(
            'records', 'summary', 'month', 'year', 'startOfMonth', 'endOfMonth', 'user'
        ));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('My_Attendance_' . $startOfMonth->format('F_Y') . '.pdf');
    }

    public function storeCorrection(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'time_in' => 'required|date_format:H:i',
            'time_out' => 'required|date_format:H:i|after:time_in',
            'reason' => 'required|string|max:1000',
        ]);

        $existing = Attendance::where('user_id', $request->user()->id)
            ->whereDate('date', $validated['date'])
            ->first();

        // "Complete" lang kung may time in & out AT hindi bababa sa 60 minutes ang trabaho
        // (pareho sa INCOMPLETE logic ng my-attendance page)
        if ($existing && $existing->time_in && $existing->time_out) {
            $workedMinutes = abs(
                Carbon::parse($existing->time_in)->diffInMinutes(Carbon::parse($existing->time_out))
            );

            if ($workedMinutes >= 60) {
                return back()->with(
                    'error',
                    'You already have a complete attendance record for this date.'
                );
            }
        }

        // Iwas duplicate na pending request sa parehong petsa
        $hasPending = AttendanceCorrection::where('user_id', $request->user()->id)
            ->whereDate('date', $validated['date'])
            ->where('status', 'Pending')
            ->exists();

        if ($hasPending) {
            return back()->with(
                'error',
                'You already have a pending correction request for this date.'
            );
        }

        $correction = AttendanceCorrection::create([
            'user_id' => $request->user()->id,
            'date' => $validated['date'],
            'time_in' => $validated['time_in'],
            'time_out' => $validated['time_out'],
            'reason' => $validated['reason'],
            'status' => 'Pending',
        ]);

        User::where('role', 'admin')->get()->each(function ($admin) use ($correction) {
            $admin->notify(new AttendanceCorrectionNotification($correction));
        });

        return back()->with(
            'success',
            'Correction request submitted. Please wait for admin approval.'
        );
    }

    public function downloadMyCsv(Request $request)
    {
        $user = $request->user();
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $records = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString(),
            ])
            ->orderBy('date', 'asc')
            ->get();

        $filename = 'My_Attendance_' . $startOfMonth->format('F_Y') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $unpaidBreakMinutes = (int) ($user->unpaid_break_minutes ?? 0);

        $callback = function () use ($records, $user, $unpaidBreakMinutes) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Date',
                'Time In',
                'Time Out',
                'Late (min)',
                'Undertime (min)',
                'Overtime (min)',
                'Worked Hours',
                'Status',
            ]);

            foreach ($records as $record) {
                $workedHours = '—';

                if ($record->time_in && $record->time_out) {
                    $workedMinutes = Carbon::parse($record->time_in)
                        ->diffInMinutes(Carbon::parse($record->time_out));

                    $isWorkDay = $this->isScheduledWorkDay(
                        $user,
                        Carbon::parse($record->date)
                    );

                    if ($isWorkDay) {
                        $workedMinutes -= $unpaidBreakMinutes;
                    }

                    $workedMinutes = max(0, $workedMinutes);
                    $workedHours = round($workedMinutes / 60, 2);
                }

                fputcsv($file, [
                    Carbon::parse($record->date)->format('M d, Y'),
                    $record->time_in
                        ? Carbon::parse($record->time_in)->format('h:i A')
                        : '—',
                    $record->time_out
                        ? Carbon::parse($record->time_out)->format('h:i A')
                        : '—',
                    $record->late_minutes ?? 0,
                    $record->undertime_minutes ?? 0,
                    $record->overtime_minutes ?? 0,
                    $workedHours,
                    $record->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}