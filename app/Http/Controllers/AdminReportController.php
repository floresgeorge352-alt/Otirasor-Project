<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $totalBookings = Booking::count();

        $confirmedBookings = Booking::where('status', 'Confirmed')->count();
        $pendingBookings   = Booking::where('status', 'Pending')->count();
        $cancelledBookings = Booking::where('status', 'Cancelled')->count();
        $rejectedBookings  = Booking::where('status', 'Rejected')->count();

        $totalGuests = Booking::whereIn('status', ['Pending', 'Confirmed'])
            ->sum('number_of_guests');

        $gcashBookings = Booking::where('payment_method', 'GCash')->count();

        $recentBookings = Booking::latest()->take(10)->get();

        $paymentMethod = $request->query('payment_method');
        $details       = $request->query('details');
        $search        = $request->query('search');

        $detailBookings = null;
        $detailTitle    = null;

        $query = null;

        if ($paymentMethod === 'GCash') {
            $query = Booking::where('payment_method', 'GCash');
            $detailTitle = 'GCash Payment Bookings';
        } elseif ($details === 'guests') {
            $query = Booking::whereIn('status', ['Pending', 'Confirmed']);
            $detailTitle = 'Guest Booking Details';
        } elseif ($details === 'all') {
            $query = Booking::query();
            $detailTitle = 'All Booking Details';
        }

        if ($query) {
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('guest_name', 'like', "%{$search}%")
                      ->orWhere('id', $search)
                      ->orWhere('contact_number', 'like', "%{$search}%")
                      ->orWhere('accommodations', 'like', "%{$search}%");
                });
            }

            $detailBookings = $query->latest()->paginate(10)->withQueryString();
        }

        return view('admin.reports', compact(
            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'cancelledBookings',
            'rejectedBookings',
            'totalGuests',
            'gcashBookings',
            'recentBookings',
            'detailBookings',
            'detailTitle',
            'search',
            'paymentMethod',
            'details'
        ));
    }

    public function payments(Request $request)
    {
        $statusFilter = $request->query('status');
        $search       = trim((string) $request->query('search', ''));

        $query = Booking::whereNotNull('payment_method');

        if ($statusFilter === 'Booked') {
            $query->whereIn('status', [
                'Pending',
                'Confirmed',
                'Checked In',
                'Checked Out',
                'Completed'
            ]);
        } elseif ($statusFilter === 'Realized') {
            $query->whereIn('status', [
                'Confirmed',
                'Checked In',
                'Checked Out',
                'Completed'
            ]);
        } elseif (in_array($statusFilter, [
            'Verified',
            'For Verification',
            'Rejected'
        ])) {
            $query->where('payment_status', $statusFilter);
        }

        // SEARCH PAYMENTS
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                  ->orWhere('gcash_reference', 'like', "%{$search}%")
                  ->orWhere('contact_number', 'like', "%{$search}%");

                $idSearch = ltrim($search, '#');

                if (ctype_digit($idSearch)) {
                    $q->orWhere('id', (int) $idSearch);
                }
            });
        }

        // EXPORT EXCEL (.xls) WITH AUTO FORMATTING FOR PRINTING
        if ($request->query('export') === 'csv') {
            $rows = (clone $query)->latest()->get();

            $filename = 'payments-' . now()->format('Ymd-His') . '.xls';

            // Ginagawa nating HTML table na may Excel formatting
            $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            $html .= '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>';
            $html .= '<table border="1" style="border-collapse: collapse; font-family: Calibri, sans-serif; font-size: 11pt;">';
            
            // Header Row na naka-bold at may background color
            $html .= '<thead><tr style="background-color: #d9e1f2; font-weight: bold;">';
            $html .= '<th>Booking #</th><th>Guest Name</th><th>Contact</th><th>Payment Method</th><th>Reference</th><th>Amount</th><th>Payment Status</th><th>Booking Status</th><th>Check-in</th><th>Check-out</th>';
            $html .= '</tr></thead><tbody>';

            foreach ($rows as $b) {
                $contact = $b->contact_number ? "'" . $b->contact_number : '';
                $reference = $b->gcash_reference ? "'" . $b->gcash_reference : '';

                $html .= '<tr>';
                $html .= '<td>' . $b->id . '</td>';
                $html .= '<td>' . htmlspecialchars($b->guest_name) . '</td>';
                $html .= '<td>' . $contact . '</td>';
                $html .= '<td>' . $b->payment_method . '</td>';
                $html .= '<td>' . $reference . '</td>';
                $html .= '<td align="right">' . number_format($b->net_total, 2, '.', '') . '</td>';
                $html .= '<td>' . ($b->payment_status === 'For Verification' ? 'Pending' : $b->payment_status) . '</td>';
                $html .= '<td>' . $b->status . '</td>';
                $html .= '<td>' . $b->check_in . '</td>';
                $html .= '<td>' . $b->check_out . '</td>';
                $html .= '</tr>';
            }

            $html .= '</tbody></table>';
            
            // Dito natin iseset ang Page Layout para awtomatikong mag-Fit to 1 Page Wide
            $html .= '<style>
                @page { 
                    size: landscape; 
                    margin: 0.5in; 
                    mso-page-orientation: landscape; 
                }
                table { 
                    width: 100%; 
                    mso-cellspacing: 0; 
                }
                th, td { 
                    padding: 5px; 
                    border: 1px solid #000; 
                }
            </style>';
            
            $html .= '</body></html>';

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'max-age=0',
            ]);
        }

        // PRINT MODE: LAHAT NG ROWS SA ISANG PAGE
        $perPage = $request->boolean('print') ? 1000 : 10;

        $payments = $query->latest()
            ->paginate($perPage)
            ->withQueryString();

        // PAYMENT SUMMARY
        $allPayments = Booking::whereNotNull('payment_method')->get();

        $bookedRevenue = $allPayments
            ->whereIn('status', [
                'Pending',
                'Confirmed',
                'Checked In',
                'Checked Out',
                'Completed'
            ])
            ->sum(fn ($booking) => $booking->net_total);

        $realizedRevenue = $allPayments
            ->whereIn('status', [
                'Confirmed',
                'Checked In',
                'Checked Out',
                'Completed'
            ])
            ->sum(fn ($booking) => $booking->net_total);

        $verifiedPayments = $allPayments
            ->where('payment_status', 'Verified')
            ->count();

        $pendingPayments = $allPayments
            ->where('payment_status', 'For Verification')
            ->count();

        $rejectedPayments = $allPayments
            ->where('payment_status', 'Rejected')
            ->count();

        return view('admin.payments', compact(
            'payments',
            'bookedRevenue',
            'realizedRevenue',
            'verifiedPayments',
            'pendingPayments',
            'rejectedPayments',
            'statusFilter',
            'search'
        ));
    }

    public function reviews(Request $request)
    {
        $ratingFilter = $request->query('rating');

        $query = \App\Models\Review::with(['user', 'booking']);

        if (in_array($ratingFilter, ['1', '2', '3', '4', '5'])) {
            $query->where('rating', $ratingFilter);
        }

        $reviews = $query->latest()->get();

        $starCounts = [
            '5' => \App\Models\Review::where('rating', 5)->count(),
            '4' => \App\Models\Review::where('rating', 4)->count(),
            '3' => \App\Models\Review::where('rating', 3)->count(),
            '2' => \App\Models\Review::where('rating', 2)->count(),
            '1' => \App\Models\Review::where('rating', 1)->count(),
        ];

        return view('admin.reviews', compact(
            'reviews',
            'ratingFilter',
            'starCounts'
        ));
    }
}