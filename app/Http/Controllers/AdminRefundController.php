<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminRefundController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $filter = $request->query('filter', 'successful');

        $query = Booking::query();

        if ($filter === 'rejected') {
            $query->where('refund_status', 'Rejected');
        } else {
            $query->where('refund_status', 'Refunded');
        }

        if ($search !== '') {
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhere('refund_reference', 'like', "%{$search}%");
            });
        }

        $refunds = $query->latest('refunded_at')->paginate(10)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('admin.refunds._table', compact('refunds', 'filter'))->render()
            ]);
        }

        return view('admin.refunds.index', compact('refunds', 'search', 'filter'));
    }

    public function exportCsv(Request $request)
    {
        $search = trim($request->query('search', ''));
        $filter = $request->query('filter', 'successful');

        $query = Booking::query();

        if ($filter === 'rejected') {
            $query->where('refund_status', 'Rejected');
        } else {
            $query->where('refund_status', 'Refunded');
        }

        if ($search !== '') {
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhere('refund_reference', 'like', "%{$search}%");
            });
        }

        $refunds = $query->latest('refunded_at')->get();

        // Gumamit tayo ng .xls (Excel XML) para siguradong may borders at pantay-pantay ang layout
        $filename = 'refund-history-' . $filter . '-' . now()->format('Y-m-d_His') . '.xls';

        $headers = [
            "Content-type"        => "application/vnd.ms-excel",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($refunds, $filter) {
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta charset="UTF-8"></head>';
            echo '<body>';
            echo '<table border="1" cellspacing="0" cellpadding="5" style="font-family: Arial, sans-serif; font-size: 12px;">';
            
            // Headers
            echo '<tr style="background-color: #f0f0f0; font-weight: bold; text-align: center;">';
            echo '<th style="width: 150px;">Date Processed</th>';
            echo '<th style="width: 100px;">Booking ID</th>';
            echo '<th style="width: 200px;">Guest Name</th>';
            echo '<th style="width: 100px;">Amount</th>';
            
            if ($filter === 'rejected') {
                echo '<th style="width: 300px;">Reason for Rejection</th>';
            } else {
                echo '<th style="width: 150px;">GCash Ref</th>';
                echo '<th style="width: 200px;">Message to Customer</th>';
                echo '<th style="width: 100px;">Proof of Refund</th>';
            }
            echo '</tr>';

            // Data
            foreach ($refunds as $refund) {
                $date = $refund->refunded_at
                    ? \Carbon\Carbon::parse($refund->refunded_at)->format('M d, Y h:i A')
                    : \Carbon\Carbon::parse($refund->updated_at)->format('M d, Y h:i A');

                echo '<tr>';
                // Ginawang "Text" format (@) para hindi maging ####### at hindi mabago ang number format
                echo '<td style="mso-number-format:\'@\';">' . $date . '</td>';
                echo '<td style="text-align: center;">#' . $refund->id . '</td>';
                echo '<td>' . $refund->guest_name . '</td>';
                echo '<td style="text-align: right;">' . number_format($refund->net_total, 2) . '</td>';

                if ($filter === 'rejected') {
                    echo '<td>' . ($refund->refund_notes ?? 'No reason provided.') . '</td>';
                } else {
                    echo '<td style="mso-number-format:\'@\';">' . ($refund->refund_reference ?? '—') . '</td>';
                    echo '<td style="mso-number-format:\'@\';">' . ($refund->refund_message ?? '—') . '</td>';
                    echo '<td style="text-align: center;">' . ($refund->refund_proof ? 'Available' : 'No File') . '</td>';
                }
                echo '</tr>';
            }

            echo '</table>';
            echo '</body></html>';
        };

        return response()->stream($callback, 200, $headers);
    }
}