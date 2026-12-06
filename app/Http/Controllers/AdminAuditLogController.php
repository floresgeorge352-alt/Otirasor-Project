<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AdminAuditLogController extends Controller
{
    public function index(Request $request)
    {
        // Search
        $search = trim($request->query('search', ''));

        // Action Filter
        $action = trim($request->query('action', ''));

        // Date Range Filter
        $dateFrom = $request->query('date_from', '');
        $dateTo = $request->query('date_to', '');

        $query = AuditLog::with('user')->latest();

        // Live Search
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('model_type', 'like', "%{$search}%")
                    ->orWhere('model_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Action Filter
        if ($action !== '') {
            $query->where('action', $action);
        }

        // Date From
        if ($dateFrom !== '') {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        // Date To
        if ($dateTo !== '') {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Stats Summary
        $stats = [
            'total' => AuditLog::count(),
            'approvals' => AuditLog::whereIn('action', ['approve_booking', 'verify_payment', 'approve_refund', 'approve_cancellation'])->count(),
            'rejections' => AuditLog::whereIn('action', ['reject_booking', 'reject_payment', 'reject_refund', 'reject_cancellation', 'reject_senior_proof'])->count(),
            'failed_logins' => AuditLog::where('action', 'failed_login')->count(),
        ];

        // Pagination
        $logs = $query->paginate(15)->withQueryString();

        // AJAX Response
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('admin.audit-logs._table', compact('logs'))->render()
            ]);
        }

        return view('admin.audit-logs.index', compact(
            'logs',
            'stats',
            'search',
            'action',
            'dateFrom',
            'dateTo'
        ));
    }

    public function exportCsv()
    {
        $logs = AuditLog::with('user')->latest()->get();
        $filename = 'Audit_Logs_Report_' . date('Y_m_d_His') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Log ID',
                'Date & Time',
                'Admin / User',
                'Action',
                'Model / Target',
                'Model ID',
                'IP Address',
            ]);

            foreach ($logs as $log) {
                fputcsv($file, [
                    '#' . $log->id,
                    $log->created_at->format('M d, Y h:i A'),
                    $log->user->name ?? 'System/Unknown',
                    str_replace('_', ' ', strtoupper($log->action)),
                    class_basename($log->model_type),
                    '#' . $log->model_id,
                    $log->ip_address,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}