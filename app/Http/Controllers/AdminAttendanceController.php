<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminAttendanceController extends Controller
{
    private function computeWorkedMinutes($records, User $employee): int
    {
        $unpaidBreakMinutes = (int) ($employee->unpaid_break_minutes ?? 0);
        $workDays = $employee->work_days ?? [];

        return $records
            ->filter(fn ($r) => $r->time_in && $r->time_out)
            ->sum(function ($r) use ($unpaidBreakMinutes, $workDays) {
                $workedMinutes = Carbon::parse($r->time_in)->diffInMinutes(Carbon::parse($r->time_out));

                $isWorkDay = in_array(Carbon::parse($r->date)->format('l'), $workDays, true);
                if ($isWorkDay) {
                    $workedMinutes -= $unpaidBreakMinutes;
                }

                return max(0, $workedMinutes);
            });
    }

    public function index(Request $request)
    {
        $month = (int) $request->query('month', now()->month);
        $year  = (int) $request->query('year', now()->year);
        $day   = $request->query('day');
        $search = trim($request->query('search', ''));

        if ($month < 1 || $month > 12) $month = now()->month;
        if ($year < 2000 || $year > 2100) $year = now()->year;

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $query = Attendance::with('user')
            ->orderBy('date', 'desc')
            ->orderBy('time_in', 'desc');

        if ($day) {
            $filterDate = Carbon::create($year, $month, (int)$day)->toDateString();
            $query->whereDate('date', $filterDate);
        }

        if ($search !== '') {
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $attendances = $query->get();

        $employeesQuery = User::where('role', 'employee')->orderBy('name');

        if ($search !== '') {
            $employeesQuery->where('name', 'like', "%{$search}%");
        }

        $employees = $employeesQuery->get();
        $summaries = [];

        foreach ($employees as $employee) {
            $records = Attendance::where('user_id', $employee->id)
                ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                ->get();

            $daysPresent    = $records->whereNotNull('time_in')->count();
            $daysCompleted  = $records->whereNotNull('time_out')->count();
            $totalLate      = (int) $records->sum('late_minutes');
            $totalUndertime = (int) $records->sum('undertime_minutes');
            $totalOvertime  = (int) $records->sum('overtime_minutes');

            $totalWorkedMinutes = $this->computeWorkedMinutes($records, $employee);

            $summaries[] = [
                'employee'          => $employee,
                'days_present'      => $daysPresent,
                'days_completed'    => $daysCompleted,
                'late_minutes'      => $totalLate,
                'undertime_minutes' => $totalUndertime,
                'overtime_minutes'  => $totalOvertime,
                'worked_hours'      => round($totalWorkedMinutes / 60, 2),
            ];
        }

        $html = view('admin.attendance.index', compact(
            'attendances',
            'summaries',
            'month',
            'year',
            'day',
            'search',
            'startOfMonth',
            'endOfMonth'
        ))->render();

        if (!str_contains($html, 'empMonthModal')) {
            $modal = view('admin.attendance._employee_modal', compact('month', 'year'))->render();
            $pos = strripos($html, '</body>');
            $html = $pos !== false
                ? substr_replace($html, $modal, $pos, 0)
                : $html . $modal;
        }

        return response($html);
    }

    public function employeeMonthlyRecords(Request $request, $employeeId)
    {
        $employee = User::where('role', 'employee')->findOrFail($employeeId);
        $month = (int) $request->query('month', now()->month);
        $year  = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) $month = now()->month;
        if ($year < 2000 || $year > 2100) $year = now()->year;

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();
        $today        = now()->startOfDay();
        $hiredAt      = $employee->created_at ? Carbon::parse($employee->created_at)->startOfDay() : null;

        $workDays = !empty($employee->work_days)
            ? $employee->work_days
            : ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $unpaidBreak = (int) ($employee->unpaid_break_minutes ?? 0);

        $records = Attendance::where('user_id', $employee->id)
            ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get()
            ->keyBy(fn ($r) => Carbon::parse($r->date)->toDateString());

        $totals = [
            'present'    => 0,
            'absent'     => 0,
            'late'       => 0,
            'undertime'  => 0,
            'overtime'   => 0,
            'rest'       => 0,
            'incomplete' => 0,
        ];

        $days = [];
        $totalWorked = 0;
        $totalLate = 0;
        $totalUndertime = 0;
        $totalOvertime = 0;

        for ($d = $startOfMonth->copy(); $d->lte($endOfMonth); $d->addDay()) {
            $key = $d->toDateString();
            $r = $records->get($key);
            $isWorkDay = in_array($d->format('l'), $workDays, true);

            $row = [
                'date'            => $key,
                'day'             => $d->day,
                'dow'             => $d->dayOfWeek,
                'label'           => $d->format('M d (D)'),
                'is_today'        => $d->isSameDay($today),
                'status'          => '',
                'time_in'         => null,
                'time_out'        => null,
                'worked'          => 0,
                'late'            => 0,
                'undertime'       => 0,
                'overtime'        => 0,
                'overtime_status' => null,
            ];

            if ($r && $r->time_in) {
                $totals['present']++;

                $row['time_in']   = Carbon::parse($r->time_in)->format('h:i A');
                $row['late']      = (int) ($r->late_minutes ?? 0);
                $row['undertime'] = (int) ($r->undertime_minutes ?? 0);
                $row['overtime']  = (int) ($r->overtime_minutes ?? 0);
                $row['overtime_status'] = $row['overtime'] > 0 ? $r->overtime_status : null;

                $totalLate      += $row['late'];
                $totalUndertime += $row['undertime'];
                $totalOvertime  += $row['overtime'];

                if ($row['late'] > 0) $totals['late']++;
                if ($row['undertime'] > 0) $totals['undertime']++;
                if ($row['overtime'] > 0) $totals['overtime']++;

                if ($r->time_out) {
                    $in  = Carbon::parse($r->time_in);
                    $out = Carbon::parse($r->time_out);
                    if ($out->lt($in)) $out->addDay();

                    $worked = (int) $in->diffInMinutes($out, true);
                    if ($isWorkDay) $worked -= $unpaidBreak;

                    $row['worked']   = max(0, $worked);
                    $row['time_out'] = $out->format('h:i A');
                    $totalWorked    += $row['worked'];

                    if ($row['undertime'] > 0) {
                        $row['status'] = 'undertime';
                    } elseif ($row['late'] > 0) {
                        $row['status'] = 'late';
                    } elseif ($row['overtime'] > 0) {
                        $row['status'] = 'overtime';
                    } else {
                        $row['status'] = 'present';
                    }
                } elseif ($row['is_today']) {
                    $row['status'] = 'ongoing';
                } else {
                    $row['status'] = 'incomplete';
                    $totals['incomplete']++;
                }
            } elseif ($r && $r->status === 'Absent') {
                $row['status'] = 'absent';
                $totals['absent']++;
            } elseif ($d->gt($today)) {
                $row['status'] = 'future';
            } elseif ($hiredAt && $d->lt($hiredAt)) {
                $row['status'] = 'not_hired';
            } elseif (!$isWorkDay) {
                $row['status'] = 'rest';
                $totals['rest']++;
            } elseif ($row['is_today']) {
                $row['status'] = 'no_time_in';
            } else {
                $row['status'] = 'absent';
                $totals['absent']++;
            }

            $days[] = $row;
        }

        $schedule = null;
        if ($employee->regular_time_in && $employee->regular_time_out) {
            $schedule = Carbon::parse($employee->regular_time_in)->format('g:i A')
                . ' – ' . Carbon::parse($employee->regular_time_out)->format('g:i A');
        }

        return response()->json([
            'employee_name'   => $employee->name,
            'position'        => $employee->position ?? 'General Staff',
            'schedule'        => $schedule,
            'work_days'       => array_values($workDays),
            'month_year'      => $startOfMonth->format('F Y'),
            'totals'          => $totals,
            'total_late'      => $totalLate,
            'total_undertime' => $totalUndertime,
            'total_overtime'  => $totalOvertime,
            'worked_hours'    => round($totalWorked / 60, 2),
            'days'            => $days,
        ]);
    }

    public function searchSummary(Request $request)
    {
        $month = (int) $request->query('month', now()->month);
        $year  = (int) $request->query('year', now()->year);
        $search = trim($request->query('search', ''));

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $employeesQuery = User::where('role', 'employee')->orderBy('name');
        if ($search !== '') {
            $employeesQuery->where('name', 'like', "%{$search}%");
        }

        $employees = $employeesQuery->get();
        $summaries = [];

        foreach ($employees as $employee) {
            $records = Attendance::where('user_id', $employee->id)
                ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                ->get();

            $daysPresent    = $records->whereNotNull('time_in')->count();
            $daysCompleted  = $records->whereNotNull('time_out')->count();
            $totalLate      = (int) $records->sum('late_minutes');
            $totalUndertime = (int) $records->sum('undertime_minutes');
            $totalOvertime  = (int) $records->sum('overtime_minutes');

            $totalWorkedMinutes = $this->computeWorkedMinutes($records, $employee);

            $summaries[] = [
                'employee'          => $employee,
                'days_present'      => $daysPresent,
                'days_completed'    => $daysCompleted,
                'late_minutes'      => $totalLate,
                'undertime_minutes' => $totalUndertime,
                'overtime_minutes'  => $totalOvertime,
                'worked_hours'      => round($totalWorkedMinutes / 60, 2),
            ];
        }

        return response()->json([
            'html' => view('admin.attendance._summary_table', compact('summaries'))->render()
        ]);
    }

    public function searchDaily(Request $request)
    {
        $month = (int) $request->query('month', now()->month);
        $year  = (int) $request->query('year', now()->year);
        $day   = $request->query('day');
        $search = trim($request->query('search', ''));

        $query = Attendance::with('user')
            ->orderBy('date', 'desc')
            ->orderBy('time_in', 'desc');

        if ($day) {
            $filterDate = Carbon::create($year, $month, (int)$day)->toDateString();
            $query->whereDate('date', $filterDate);
        }

        if ($search !== '') {
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $attendances = $query->get();

        return response()->json([
            'html' => view('admin.attendance._daily_table', compact('attendances'))->render()
        ]);
    }

    public function approveOvertime($id)
    {
        $attendance = Attendance::findOrFail($id);
        if ($attendance->overtime_minutes <= 0) return back()->with('error', 'There is no overtime to approve.');
        if ($attendance->overtime_status !== 'Pending Approval') return back()->with('error', 'This overtime is not pending approval.');
        $attendance->update(['overtime_status' => 'Approved']);
        return back()->with('success', 'Overtime approved successfully.');
    }

    public function rejectOvertime($id)
    {
        $attendance = Attendance::findOrFail($id);
        if ($attendance->overtime_minutes <= 0) return back()->with('error', 'There is no overtime to reject.');
        if ($attendance->overtime_status !== 'Pending Approval') return back()->with('error', 'This overtime is not pending approval.');
        $attendance->update(['overtime_status' => 'Rejected']);
        return back()->with('success', 'Overtime rejected successfully.');
    }

    public function downloadCsv(Request $request)
    {
        $month = (int) $request->query('month', now()->month);
        $year  = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) $month = now()->month;
        if ($year < 2000 || $year > 2100) $year = now()->year;

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $employees = User::where('role', 'employee')->orderBy('name')->get();
        $filename  = 'Attendance_Summary_' . $startOfMonth->format('F_Y') . '.xls';

        $esc = fn ($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $border = '<Borders>'
            . '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/>'
            . '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/>'
            . '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/>'
            . '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/>'
            . '</Borders>';

        $title = 'Attendance Summary - ' . $startOfMonth->format('F Y');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
              . ' xmlns:o="urn:schemas-microsoft-com:office:office"'
              . ' xmlns:x="urn:schemas-microsoft-com:office:excel"'
              . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';

        $xml .= '<Styles>'
            . '<Style ss:ID="Default" ss:Name="Normal"><Font ss:FontName="Calibri" ss:Size="11"/></Style>'
            . '<Style ss:ID="title"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/>'
            .   '<Font ss:FontName="Calibri" ss:Size="14" ss:Bold="1" ss:Color="#023E8A"/></Style>'
            . '<Style ss:ID="head"><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>' . $border
            .   '<Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/>'
            .   '<Interior ss:Color="#023E8A" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="name"><Alignment ss:Horizontal="Left" ss:Vertical="Center"/>' . $border
            .   '<Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1"/></Style>'
            . '<Style ss:ID="num"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/>' . $border
            .   '<NumberFormat ss:Format="0"/></Style>'
            . '<Style ss:ID="dec"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/>' . $border
            .   '<NumberFormat ss:Format="0.00"/></Style>'
            . '<Style ss:ID="bad"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/>' . $border
            .   '<Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#DC2626"/>'
            .   '<NumberFormat ss:Format="0"/></Style>'
            . '</Styles>';

        $xml .= '<Worksheet ss:Name="Attendance Summary"><Table>';

        $xml .= '<Column ss:Width="170"/>';
        $xml .= '<Column ss:Width="95"/>';
        $xml .= '<Column ss:Width="105"/>';
        $xml .= '<Column ss:Width="95"/>';
        $xml .= '<Column ss:Width="85"/>';
        $xml .= '<Column ss:Width="110"/>';
        $xml .= '<Column ss:Width="105"/>';

        $xml .= '<Row ss:Height="30"><Cell ss:MergeAcross="6" ss:StyleID="title"><Data ss:Type="String">'
              . $esc($title) . '</Data></Cell></Row>';

        $headers = ['Employee', 'Days Present', 'Days Completed', 'Worked Hours', 'Late (min)', 'Undertime (min)', 'Overtime (min)'];
        $xml .= '<Row ss:Height="26">';
        foreach ($headers as $h) {
            $xml .= '<Cell ss:StyleID="head"><Data ss:Type="String">' . $esc($h) . '</Data></Cell>';
        }
        $xml .= '</Row>';

        foreach ($employees as $employee) {
            $records = Attendance::where('user_id', $employee->id)
                ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                ->get();

            $daysPresent    = $records->whereNotNull('time_in')->count();
            $daysCompleted  = $records->whereNotNull('time_out')->count();
            $totalLate      = (int) $records->sum('late_minutes');
            $totalUndertime = (int) $records->sum('undertime_minutes');
            $totalOvertime  = (int) $records->sum('overtime_minutes');
            $workedHours    = round($this->computeWorkedMinutes($records, $employee) / 60, 2);

            $xml .= '<Row ss:Height="22">';
            $xml .= '<Cell ss:StyleID="name"><Data ss:Type="String">' . $esc($employee->name) . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="num"><Data ss:Type="Number">' . $daysPresent . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="num"><Data ss:Type="Number">' . $daysCompleted . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="dec"><Data ss:Type="Number">' . $workedHours . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="' . ($totalLate > 0 ? 'bad' : 'num') . '"><Data ss:Type="Number">' . $totalLate . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="' . ($totalUndertime > 0 ? 'bad' : 'num') . '"><Data ss:Type="Number">' . $totalUndertime . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="num"><Data ss:Type="Number">' . $totalOvertime . '</Data></Cell>';
            $xml .= '</Row>';
        }

        $xml .= '</Table>';

        $xml .= '<WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">'
              . '<PageSetup><Layout x:Orientation="Landscape"/></PageSetup>'
              . '<FitToPage/>'
              . '<Print><FitWidth>1</FitWidth><FitHeight>0</FitHeight></Print>'
              . '</WorksheetOptions>';

        $xml .= '</Worksheet></Workbook>';

        return response($xml, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ]);
    }

    public function downloadPdf(Request $request)
    {
        $month = (int) $request->query('month', now()->month);
        $year  = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) $month = now()->month;
        if ($year < 2000 || $year > 2100) $year = now()->year;

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $employees = User::where('role', 'employee')->orderBy('name')->get();
        $summaries = [];

        foreach ($employees as $employee) {
            $records = Attendance::where('user_id', $employee->id)
                ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                ->get();

            $daysPresent    = $records->whereNotNull('time_in')->count();
            $daysCompleted  = $records->whereNotNull('time_out')->count();
            $totalLate      = (int) $records->sum('late_minutes');
            $totalUndertime = (int) $records->sum('undertime_minutes');
            $totalOvertime  = (int) $records->sum('overtime_minutes');

            $totalWorkedMinutes = $this->computeWorkedMinutes($records, $employee);

            $summaries[] = [
                'employee'          => $employee,
                'days_present'      => $daysPresent,
                'days_completed'    => $daysCompleted,
                'late_minutes'      => $totalLate,
                'undertime_minutes' => $totalUndertime,
                'overtime_minutes'  => $totalOvertime,
                'worked_hours'      => round($totalWorkedMinutes / 60, 2),
            ];
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.attendance.pdf', compact('summaries', 'startOfMonth', 'endOfMonth', 'month', 'year'));
        $pdf->setPaper('A4', 'landscape');

        $filename = 'Attendance_Summary_' . $startOfMonth->format('F_Y') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * ADMIN: DIRECT EDIT OF AN ATTENDANCE RECORD
     */
    public function edit(Attendance $attendance)
    {
        $attendance->load('user');
        return view('admin.attendance.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'date'              => 'required|date',
            'time_in'           => 'nullable|date_format:H:i',
            'time_out'          => 'nullable|date_format:H:i',
            'late_minutes'      => 'nullable|integer|min:0',
            'undertime_minutes' => 'nullable|integer|min:0',
            'overtime_minutes'  => 'nullable|integer|min:0',
            'overtime_status'   => 'nullable|string|max:50',
        ]);

        $date = Carbon::parse($data['date'])->toDateString();

        $timeIn = !empty($data['time_in'])
            ? Carbon::parse($date . ' ' . $data['time_in'])
            : null;

        $timeOut = !empty($data['time_out'])
            ? Carbon::parse($date . ' ' . $data['time_out'])
            : null;

        if ($timeIn && $timeOut && $timeOut->lt($timeIn)) {
            $timeOut->addDay();
        }

        $overtime = (int) ($data['overtime_minutes'] ?? 0);

        $status = 'Absent';
        if ($timeIn) {
            $status = 'Present';
            if ($timeOut && abs($timeIn->diffInMinutes($timeOut)) < 60) {
                $status = 'Incomplete';
            }
        }

        $attendance->update([
            'date'              => $date,
            'time_in'           => $timeIn,
            'time_out'          => $timeOut,
            'late_minutes'      => (int) ($data['late_minutes'] ?? 0),
            'undertime_minutes' => (int) ($data['undertime_minutes'] ?? 0),
            'overtime_minutes'  => $overtime,
            'overtime_status'   => $overtime > 0
                ? (!empty($data['overtime_status']) ? $data['overtime_status'] : 'Pending Approval')
                : 'Not Requested',
            'status'            => $status,
        ]);

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance record updated successfully.');
    }

    public function corrections()
    {
        $requests = AttendanceCorrection::with('user')->latest()->get();
        return view('admin.attendance.corrections', compact('requests'));
    }

    public function approveCorrection(AttendanceCorrection $correction)
    {
        $user = $correction->user;
        $date = Carbon::parse($correction->date)->startOfDay();

        $timeIn  = Carbon::parse($date->toDateString() . ' ' . $correction->time_in);
        $timeOut = Carbon::parse($date->toDateString() . ' ' . $correction->time_out);
        if ($timeOut->lt($timeIn)) {
            $timeOut->addDay();
        }

        $workDays = is_array($user->work_days) ? $user->work_days : [];
        $isWorkDay = in_array($date->format('l'), $workDays, true);

        // LATE
        $lateMinutes = 0;
        if ($isWorkDay && $user->regular_time_in) {
            $lateStartsAt = Carbon::parse($date->toDateString() . ' ' . $user->regular_time_in)
                ->addMinutes((int) $user->grace_period_minutes);

            if ($timeIn->greaterThan($lateStartsAt)) {
                $lateMinutes = (int) abs($lateStartsAt->diffInMinutes($timeIn));
            }
        }

        // UNDERTIME / OVERTIME
        $totalWorked = (int) abs($timeIn->diffInMinutes($timeOut));
        $undertime = 0;
        $overtime = 0;

        if ($user->regular_time_out) {
            $scheduledOut = Carbon::parse($date->toDateString() . ' ' . $user->regular_time_out);
            if ($scheduledOut->lessThan($timeIn)) {
                $scheduledOut->addDay();
            }

            if ($timeOut->lessThan($scheduledOut)) {
                $undertime = (int) abs($timeOut->diffInMinutes($scheduledOut));
            } elseif ($timeOut->greaterThan($scheduledOut)) {
                $overtime = (int) abs($scheduledOut->diffInMinutes($timeOut));
            }
        } else {
            if ($totalWorked < 480) {
                $undertime = 480 - $totalWorked;
            } elseif ($totalWorked > 480) {
                $overtime = $totalWorked - 480;
            }
        }

        $undertime = min(480, max(0, $undertime));

        $correction->update(['status' => 'Approved']);

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $correction->user_id, 'date' => $date->toDateString()],
            ['status' => 'Present']
        );

        $attendance->update([
            'time_in'           => $timeIn,
            'time_out'          => $timeOut,
            'status'            => $totalWorked < 60 ? 'Incomplete' : 'Present',
            'late_minutes'      => $lateMinutes,
            'undertime_minutes' => $undertime,
            'overtime_minutes'  => $overtime,
            'overtime_status'   => $overtime > 0 ? 'Pending Approval' : 'Not Requested',
        ]);

        return back()->with('success', 'Correction approved and attendance record updated.');
    }

    public function rejectCorrection(AttendanceCorrection $correction)
    {
        $correction->update(['status' => 'Rejected']);
        return back()->with('success', 'Correction request rejected.');
    }
}