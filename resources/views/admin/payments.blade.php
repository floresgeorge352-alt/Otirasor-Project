<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Tracking - Otirasor Beach</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f8fc; color: #243b4a; min-height: 100vh; }
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; font-weight: 800; }

        nav { background: #023e8a; padding: 15px 6%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
        .brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 18px; font-weight: bold; }
        .brand img { width: 40px; height: 40px; object-fit: contain; background: white; border-radius: 50%; padding: 2px; }
        .nav-links { display: flex; gap: 20px; }
        nav a { color: white; text-decoration: none; font-size: 14px; font-weight: 500; }
        nav a:hover { text-decoration: underline; }

        .container { width: 1200px; max-width: 92%; margin: 40px auto 60px; }
        h1 { color: #023e8a; text-align: center; margin-bottom: 30px; font-size: 32px; }

        .summary-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 18px; margin-bottom: 30px; }
        .summary-card {
            background: white; border: 2px solid transparent; border-radius: 16px; padding: 22px;
            text-align: center; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
            text-decoration: none; color: inherit; display: block; cursor: pointer;
            transition: all 0.3s ease;
        }
        .summary-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); border-color: #0077b6; }
        .summary-card.active { border-color: #0077b6; background: #f0fbfd; }
        .summary-card .icon { font-size: 30px; margin-bottom: 8px; }
        .summary-card h3 { color: #6c7a86; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .summary-card .value { color: #023e8a; font-size: 20px; font-weight: 800; }
        .summary-card .value.small { font-size: 16px; }

        .filter-label { text-align: center; margin-bottom: 20px; color: #6c7a86; font-size: 14px; }
        .clear-filter { color: #0077b6; text-decoration: none; font-weight: bold; }
        .clear-filter:hover { text-decoration: underline; }

        /* TOOLBAR */
        .toolbar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 18px; }
        .toolbar form { display: flex; gap: 10px; flex: 1; min-width: 260px; }
        .search-input { flex: 1; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; font-family: 'Poppins', sans-serif; outline: none; background: white; }
        .search-input:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0,119,182,0.12); }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 11px 16px; border: none; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; color: white; font-family: 'Poppins', sans-serif; }
        .btn-search { background: #023e8a; }
        .btn-print { background: #0077b6; }
        .btn-csv { background: #10b981; }
        .btn:hover { opacity: 0.9; }

        .table-wrapper { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #edf1f5; font-size: 14px; }
        th { background: #f8fcfd; color: #023e8a; font-weight: 700; font-family: 'Montserrat', sans-serif; }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fbff; }

        .booking-link { color: #0077b6; font-weight: bold; text-decoration: none; }
        .booking-link:hover { text-decoration: underline; }
        .guest-btn { background: none; border: none; color: #023e8a; font-weight: 600; font-size: 14px; font-family: 'Poppins', sans-serif; cursor: pointer; padding: 0; text-align: left; }
        .guest-btn:hover { color: #0077b6; text-decoration: underline; }

        .status { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .status-verified { background: #e6f7ef; color: #147a4b; }
        .status-pending { background: #fff4d8; color: #a36a00; }
        .status-rejected { background: #ffe8ec; color: #b52d43; }
        .status-not-applicable { background: #e5e7eb; color: #4b5563; }

        .pagination-area { margin-top: 30px; display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; }
        .pagination-link {
            display: inline-flex; align-items: center; justify-content: center; min-width: 40px; height: 40px;
            padding: 0 15px; border-radius: 8px; background: white; color: #023e8a; text-decoration: none; font-weight: 700;
            border: 1px solid #dce8ed; transition: 0.2s; font-size: 14px;
        }
        .pagination-link:hover { background: #eaf8fc; border-color: #0077b6; }
        .pagination-link.active { background: #0077b6; color: white; border-color: #0077b6; }
        .pagination-link.disabled { color: #adb5bd; background: #f8f9fa; cursor: not-allowed; border-color: #e9ecef; }
        .pagination-info { text-align: center; margin-top: 12px; color: #6c7a86; font-size: 13px; }

        /* MODAL */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 100; align-items: center; justify-content: center; padding: 20px; }
        .modal-overlay.open { display: flex; }
        .modal { background: white; border-radius: 18px; width: 640px; max-width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 50px rgba(0,0,0,0.25); }
        .modal-head { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #edf1f5; position: sticky; top: 0; background: white; }
        .modal-head h2 { color: #023e8a; font-size: 20px; }
        .modal-close { background: #f3f4f6; border: none; width: 34px; height: 34px; border-radius: 50%; font-size: 18px; cursor: pointer; }
        .modal-close:hover { background: #e5e7eb; }
        .modal-body { padding: 22px 24px 26px; }
        .modal-section { margin-bottom: 22px; }
        .modal-section h4 { color: #023e8a; font-family: 'Montserrat', sans-serif; font-size: 13px; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 10px; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 20px; }
        .detail-item span { display: block; font-size: 11px; color: #6c7a86; text-transform: uppercase; letter-spacing: 0.4px; }
        .detail-item strong { font-size: 14px; color: #111827; word-break: break-word; }
        .break-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px dashed #e5e7eb; font-size: 14px; }
        .break-row.total { border-bottom: none; border-top: 2px solid #023e8a; margin-top: 4px; font-weight: 800; color: #023e8a; font-size: 16px; }
        .proof-img { max-width: 100%; max-height: 320px; border-radius: 12px; border: 1px solid #e5e7eb; display: block; }
        .reject-box { background: #fef2f2; color: #b91c1c; padding: 10px 14px; border-radius: 10px; font-size: 13px; }
        .modal-actions { display: flex; gap: 10px; margin-top: 6px; }
        .btn-gray { background: #e5e7eb; color: #374151; }

        .print-header { display: none; }

        @media (max-width: 1100px) { .summary-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 900px) {
            .summary-grid { grid-template-columns: repeat(2, 1fr); }
            .table-wrapper { overflow-x: auto; }
            nav { flex-direction: column; gap: 10px; }
        }
        @media (max-width: 600px) {
            .summary-grid { grid-template-columns: 1fr; }
            .detail-grid { grid-template-columns: 1fr; }
        }

        /* --- PRINT STYLES (INAYOS PARA SA PERPEKTONG LAYOUT) --- */
        @media print {
            @page { 
                size: landscape; 
                margin: 10mm; 
            }
            
            /* Itago ang mga hindi kailangan sa print */
            nav, .summary-grid, .filter-label, .toolbar, .pagination-area, .pagination-info, .modal-overlay, h1 { 
                display: none !important; 
            }
            
            /* Reset ng body at container */
            body { 
                background: white !important; 
                color: black !important;
                margin: 0; 
                padding: 0;
                font-size: 12px;
            }
            .container { 
                width: 100% !important; 
                max-width: 100% !important; 
                margin: 0 !important; 
                padding: 0 !important;
            }
            
            /* Print Header */
            .print-header { 
                display: block !important; 
                text-align: center; 
                margin-bottom: 15px; 
            }
            .print-header h2 { 
                color: black !important; 
                font-size: 18px; 
                margin-bottom: 5px;
            }
            .print-header p { 
                color: #333 !important; 
                font-size: 11px; 
            }

            /* Table adjustments */
            .table-wrapper { 
                box-shadow: none !important; 
                border-radius: 0 !important; 
                overflow: visible !important;
                width: 100% !important;
            }
            table { 
                width: 100% !important; 
                border-collapse: collapse !important; 
                table-layout: auto !important; 
            }
            th, td { 
                padding: 6px 8px !important; 
                font-size: 10px !important; 
                border: 1px solid #666 !important; /* Lagyan ng border para malinaw */
                color: black !important;
                text-align: left;
                word-wrap: break-word;
            }
            th { 
                background-color: #e0e0e0 !important; 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact;
                font-weight: bold;
            }
            
            /* Reset link styles for print */
            .booking-link, .guest-btn { 
                color: black !important; 
                text-decoration: none !important; 
                font-weight: bold;
            }
            
            /* Status badge para maging simple sa print */
            .status { 
                border: 1px solid #000 !important; 
                background: transparent !important;
                color: black !important;
                padding: 2px 4px !important;
                font-size: 9px !important;
                display: inline-block;
            }
            
            /* Iwasan maputol ang row sa gitna */
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        Otirasor Beach Admin
    </div>
    <div class="nav-links">
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/bookings">Bookings</a>
        <a href="/admin/reports">Reports</a>
        <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="/logout" method="POST" style="display: none;">@csrf</form>
    </div>
</nav>

<div class="container">
    <h1>Payment Tracking</h1>

    <div class="summary-grid">
        <a href="{{ route('admin.payments', ['status' => 'Booked']) }}" class="summary-card {{ $statusFilter === 'Booked' ? 'active' : '' }}">
            <div class="icon">💰</div>
            <h3>Booked Revenue</h3>
            <div class="value small">₱{{ number_format($bookedRevenue, 2) }}</div>
        </a>

        <a href="{{ route('admin.payments', ['status' => 'Realized']) }}" class="summary-card {{ $statusFilter === 'Realized' ? 'active' : '' }}">
            <div class="icon">✅</div>
            <h3>Realized Revenue</h3>
            <div class="value small">₱{{ number_format($realizedRevenue, 2) }}</div>
        </a>

        <a href="{{ route('admin.payments', ['status' => 'Verified']) }}" class="summary-card {{ $statusFilter === 'Verified' ? 'active' : '' }}">
            <div class="icon">🟢</div>
            <h3>Verified</h3>
            <div class="value">{{ $verifiedPayments }}</div>
        </a>

        <a href="{{ route('admin.payments', ['status' => 'For Verification']) }}" class="summary-card {{ $statusFilter === 'For Verification' ? 'active' : '' }}">
            <div class="icon">⏳</div>
            <h3>Pending</h3>
            <div class="value">{{ $pendingPayments }}</div>
        </a>

        <a href="{{ route('admin.payments', ['status' => 'Rejected']) }}" class="summary-card {{ $statusFilter === 'Rejected' ? 'active' : '' }}">
            <div class="icon">❌</div>
            <h3>Rejected</h3>
            <div class="value">{{ $rejectedPayments }}</div>
        </a>
    </div>

    @if($statusFilter)
        <div class="filter-label">
            Showing only <strong>{{ $statusFilter === 'For Verification' ? 'Pending' : $statusFilter }}</strong> payments.
            <a href="{{ route('admin.payments') }}" class="clear-filter">Clear Filter</a>
        </div>
    @endif

    <!-- SEARCH / PRINT / CSV -->
    <div class="toolbar">
        <form method="GET" action="{{ route('admin.payments') }}">
            @if($statusFilter) <input type="hidden" name="status" value="{{ $statusFilter }}"> @endif
            <input type="search" name="search" class="search-input" value="{{ $search }}" placeholder="🔎 Search guest name, booking #, reference, or contact..." autocomplete="off">
            <button type="submit" class="btn btn-search">Search</button>
            @if($search)
                <a href="{{ route('admin.payments', array_filter(['status' => $statusFilter])) }}" class="btn btn-gray">Clear</a>
            @endif
        </form>

        <a href="{{ route('admin.payments', array_merge(request()->except('page', 'export'), ['print' => 1])) }}" target="_blank" class="btn btn-print">🖨️ Print</a>
        <a href="{{ route('admin.payments', array_merge(request()->except('page', 'print'), ['export' => 'csv'])) }}" class="btn btn-csv">📊 Export CSV</a>
    </div>

    <!-- PRINT-ONLY HEADER -->
    <div class="print-header">
        <h2>Otirasor Beach and Resort — Payment Tracking</h2>
        <p>
            Filter: {{ $statusFilter ? ($statusFilter === 'For Verification' ? 'Pending' : $statusFilter) : 'All' }}
            @if($search) | Search: "{{ $search }}" @endif
            | Printed: {{ now()->format('M d, Y h:i A') }}
        </p>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Booking #</th>
                    <th>Guest Name</th>
                    <th>Payment Method</th>
                    <th>Reference</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $booking)
                    @php
                        $b = $booking->breakdown;
                        $payload = [
                            'id'             => $booking->id,
                            'guest'          => $booking->guest_name,
                            'contact'        => $booking->contact_number,
                            'guests'         => $booking->number_of_guests,
                            'check_in'       => (string) $booking->check_in,
                            'check_out'      => (string) $booking->check_out,
                            'accommodation'  => (string) $booking->accommodations,
                            'method'         => $booking->payment_method,
                            'reference'      => $booking->gcash_reference,
                            'pay_status'     => $booking->payment_status === 'For Verification' ? 'Pending' : $booking->payment_status,
                            'booking_status' => $booking->status,
                            'reject_reason'  => $booking->payment_rejection_reason,
                            'proof'          => $booking->gcash_proof ? asset('storage/' . $booking->gcash_proof) : null,
                            'receipt'        => $booking->receipt_number,
                            'subtotal'       => $b['subtotal'],
                            'promo'          => $b['promo'],
                            'promo_code'     => $booking->promo_code,
                            'senior_count'   => $b['senior_applied'] ? $b['senior_count'] : 0,
                            'senior_benefit' => $b['senior_benefit'],
                            'reward'         => $b['reward'],
                            'vatable'        => $b['vatable_sales'],
                            'vat'            => $b['vat'],
                            'total'          => $b['total'],
                        ];
                    @endphp
                    <tr>
                        <td>
                            <a href="/admin/bookings?booking_id={{ $booking->id }}" class="booking-link">#{{ $booking->id }}</a>
                        </td>
                        <td>
                            <button type="button" class="guest-btn" data-booking="{{ json_encode($payload) }}" onclick="openPaymentModal(this)">
                                {{ $booking->guest_name }}
                            </button>
                        </td>
                        <td>{{ $booking->payment_method }}</td>
                        <td>{{ $booking->gcash_reference ?? '—' }}</td>
                        <td>₱{{ number_format($booking->net_total, 2) }}</td>
                        <td>
                            @if($booking->payment_status === 'Verified')
                                <span class="status status-verified">Verified</span>
                            @elseif($booking->payment_status === 'For Verification')
                                <span class="status status-pending">Pending</span>
                            @elseif($booking->payment_status === 'Rejected')
                                <span class="status status-rejected">Rejected</span>
                            @else
                                <span class="status status-not-applicable">{{ $booking->payment_status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #6b7280;">No payments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div class="pagination-area">
            @if ($payments->onFirstPage())
                <span class="pagination-link disabled">← Previous</span>
            @else
                <a href="{{ $payments->previousPageUrl() }}" class="pagination-link">← Previous</a>
            @endif

            @foreach ($payments->getUrlRange(max(1, $payments->currentPage() - 2), min($payments->lastPage(), $payments->currentPage() + 2)) as $page => $url)
                @if ($page == $payments->currentPage())
                    <span class="pagination-link active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                @endif
            @endforeach

            @if ($payments->hasMorePages())
                <a href="{{ $payments->nextPageUrl() }}" class="pagination-link">Next →</a>
            @else
                <span class="pagination-link disabled">Next →</span>
            @endif
        </div>

        <div class="pagination-info">
            Showing {{ $payments->firstItem() }} to {{ $payments->lastItem() }} of {{ $payments->total() }} results
        </div>
    @endif
</div>

<!-- PAYMENT DETAILS MODAL -->
<div class="modal-overlay" id="paymentModal" onclick="if(event.target === this) closePaymentModal()">
    <div class="modal">
        <div class="modal-head">
            <h2 id="pmTitle">Payment Details</h2>
            <button type="button" class="modal-close" onclick="closePaymentModal()">✕</button>
        </div>
        <div class="modal-body" id="pmBody"></div>
    </div>
</div>

<script>
    const peso = n => '₱' + Number(n || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const esc = s => String(s ?? '—').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const item = (label, value) => `<div class="detail-item"><span>${label}</span><strong>${esc(value || '—')}</strong></div>`;

    const line = (label, value, cls = '') => `<div class="break-row ${cls}"><span>${label}</span><span>${value}</span></div>`;

    function openPaymentModal(btn) {
        const d = JSON.parse(btn.dataset.booking);

        document.getElementById('pmTitle').textContent = 'Booking #' + d.id + ' — Payment Details';

        let html = '';

        html += `<div class="modal-section"><h4>Guest</h4><div class="detail-grid">
            ${item('Guest Name', d.guest)}
            ${item('Contact', d.contact)}
            ${item('Guests', d.guests)}
            ${item('Booking Status', d.booking_status)}
            ${item('Check-in', d.check_in)}
            ${item('Check-out', d.check_out)}
        </div>
        <div style="margin-top:10px" class="detail-grid">${item('Accommodation', d.accommodation)}</div></div>`;

        html += `<div class="modal-section"><h4>Payment</h4><div class="detail-grid">
            ${item('Method', d.method)}
            ${item('Reference No.', d.reference)}
            ${item('Payment Status', d.pay_status)}
            ${item('Receipt No.', d.receipt)}
        </div>`;

        if (d.reject_reason) {
            html += `<div class="reject-box" style="margin-top:10px"><strong>Rejection reason:</strong> ${esc(d.reject_reason)}</div>`;
        }
        html += `</div>`;

        html += `<div class="modal-section"><h4>Amount Breakdown</h4>`;
        html += line('Subtotal', peso(d.subtotal));
        if (d.promo > 0) html += line('Promo' + (d.promo_code ? ' (' + esc(d.promo_code) + ')' : ''), '− ' + peso(d.promo));
        if (d.senior_count > 0) html += line('Senior/PWD discount (' + d.senior_count + ')', '− ' + peso(d.senior_benefit));
        if (d.reward > 0) html += line('Reward points', '− ' + peso(d.reward));
        html += line('VATable sales', peso(d.vatable));
        html += line('VAT (12%)', peso(d.vat));
        html += line('Total', peso(d.total), 'total');
        html += `</div>`;

        if (d.proof) {
            html += `<div class="modal-section"><h4>GCash Proof</h4>
                <a href="${esc(d.proof)}" target="_blank"><img class="proof-img" src="${esc(d.proof)}" alt="GCash proof"></a></div>`;
        }

        html += `<div class="modal-actions">
            <a class="btn btn-print" href="/admin/bookings?booking_id=${d.id}">Open Booking</a>
            <button type="button" class="btn btn-gray" onclick="closePaymentModal()">Close</button>
        </div>`;

        document.getElementById('pmBody').innerHTML = html;
        document.getElementById('paymentModal').classList.add('open');
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.remove('open');
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closePaymentModal(); });
</script>

@if(request()->boolean('print'))
    <script>window.addEventListener('load', () => window.print());</script>
@endif

</body>
</html>