<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests - Otirasor Beach</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f8fc; color: #243b4a; min-height: 100vh; }
        h1, h2, h3, h4 { font-family: 'Montserrat', sans-serif; }
        
        nav { background: rgba(0, 119, 182, 0.95); backdrop-filter: blur(10px); padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); position: sticky; top: 0; z-index: 100; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .nav-brand { display: flex; align-items: center; gap: 12px; color: white; font-size: 18px; font-weight: 800; font-family: 'Montserrat', sans-serif; }
        .nav-brand img { width: 45px; height: 45px; object-fit: contain; border-radius: 50%; background: white; padding: 2px; }
        nav .nav-links { display: flex; align-items: center; gap: 20px; }
        nav a { color: white; text-decoration: none; font-size: 14px; font-weight: 500; transition: 0.3s; position: relative; }
        nav a:hover { color: #dff8ff; transform: translateY(-2px); }
        .logout-btn { background: none; border: none; color: white; font-size: 14px; font-weight: 500; cursor: pointer; font-family: 'Poppins', sans-serif; transition: 0.3s; }
        .logout-btn:hover { color: #dff8ff; }

        .container { max-width: 1080px; margin: 40px auto 60px; padding: 0 20px; }
        .header-title-box { text-align: center; margin-bottom: 30px; }
        .header-title-box h1 { color: #023e8a; font-size: 30px; font-weight: 800; }
        .header-title-box p { color: #64748b; font-size: 14px; margin-top: 5px; }

        /* 🔍 SEARCH BAR */
        .search-form { margin-bottom: 28px; display: flex; gap: 10px; position: relative; max-width: 700px; margin-left: auto; margin-right: auto; }
        .search-input { flex: 1; padding: 12px 20px; border: 1px solid #dce8ed; border-radius: 30px; outline: none; font-family: 'Poppins', sans-serif; font-size: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); transition: 0.2s; }
        .search-input:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.12); }
        .clear-search-btn { position: absolute; right: 120px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 16px; color: #9ca3af; }
        .search-btn { padding: 12px 25px; background: #0077b6; color: white; border: none; border-radius: 30px; font-weight: 700; cursor: pointer; font-family: 'Poppins', sans-serif; box-shadow: 0 4px 10px rgba(0,119,182,0.2); transition: 0.2s; }
        .search-btn:hover { background: #023e8a; }

        /* 📐 SLEEK 2-COLUMN GRID FOR REQUEST CARDS */
        .requests-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }

        /* 📱 SLEEK CLICKABLE CARD LINK */
        .request-card-link { display: block; text-decoration: none; color: inherit; }

        .request-card { 
            background: white; 
            border-radius: 18px; 
            padding: 22px 24px; 
            box-shadow: 0 4px 18px rgba(0,0,0,0.04); 
            border: 1px solid #e2e8f0; 
            border-top: 5px solid #cbd5e1; 
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1); 
            height: 100%; 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between;
        }

        .request-card:hover { 
            transform: translateY(-4px); 
            box-shadow: 0 12px 30px rgba(0, 119, 182, 0.12); 
            border-color: #93c5fd; 
        }

        .request-card.refund { border-top-color: #ef4444; }
        .request-card.cancellation { border-top-color: #f59e0b; }

        .request-card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; gap: 10px; }
        .request-type-title { color: #023e8a; font-size: 16px; font-weight: 800; font-family: 'Montserrat', sans-serif; display: flex; align-items: center; gap: 6px; }
        .request-date { font-size: 11px; color: #64748b; margin-top: 3px; font-weight: 500; }

        .badge { padding: 5px 11px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; white-space: nowrap; letter-spacing: 0.3px; }
        .badge-pending { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .badge-approved { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge-rejected { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .badge-refunded { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }

        .request-reason-box { background: #f8fafc; padding: 12px 14px; border-radius: 12px; border: 1px solid #e2e8f0; font-size: 13px; color: #334155; margin-bottom: 15px; line-height: 1.5; }
        .request-reason-box strong { color: #0f172a; font-size: 12px; display: block; margin-bottom: 3px; text-transform: uppercase; letter-spacing: 0.3px; }

        .admin-response-box { padding: 12px 14px; border-radius: 10px; font-size: 12px; margin-top: 10px; }
        .admin-response-box.success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .admin-response-box.danger { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

        .card-action-bar { display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed #e2e8f0; padding-top: 12px; margin-top: 10px; }
        .card-action-text { color: #0077b6; font-size: 12px; font-weight: 700; font-family: 'Montserrat', sans-serif; display: flex; align-items: center; gap: 4px; }
        .request-card:hover .card-action-text { color: #023e8a; }

        .empty { text-align: center; padding: 60px 20px; background: white; border-radius: 20px; color: #6b7280; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px dashed #cbd5e1; }
        .empty h3 { color: #023e8a; font-size: 22px; margin-bottom: 8px; }
        .back-btn { display: inline-block; margin-top: 18px; padding: 11px 24px; background: #0077b6; color: white; text-decoration: none; border-radius: 99px; font-weight: 700; font-size: 13px; transition: 0.2s; }
        .back-btn:hover { background: #023e8a; }

        /* Pagination Styles */
        .pagination-area { margin-top: 35px; display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; }
        .pagination-link { display: inline-flex; align-items: center; justify-content: center; min-width: 38px; height: 38px; padding: 0 14px; border-radius: 8px; background: white; color: #023e8a; text-decoration: none; font-weight: 700; border: 1px solid #dce8ed; transition: 0.2s; font-size: 13px; }
        .pagination-link:hover { background: #eaf8fc; border-color: #0077b6; }
        .pagination-link.active { background: #0077b6; color: white; border-color: #0077b6; }
        .pagination-link.disabled { color: #adb5bd; background: #f8f9fa; cursor: not-allowed; border-color: #e9ecef; }

        @media (max-width: 768px) {
            nav { padding: 12px 20px; flex-direction: column; gap: 12px; text-align: center; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 10px; }
            .requests-grid { grid-template-columns: 1fr; }
            .container { padding: 0 15px; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        Otirasor Beach and Resort
    </div>
    <div class="nav-links">
        <a href="/dashboard">Dashboard</a>
        <a href="/accommodations">Book Now</a>
        <a href="/my-bookings">My Bookings</a>
        <a href="/my-requests" style="font-weight: 700; border-bottom: 2px solid white;">My Requests</a>
        
        <a href="{{ route('customer.notifications') }}" style="position: relative; display: inline-flex; align-items: center;">
            🔔 Notifications
            @if(auth()->user()->unreadNotifications->count() > 0)
                <span style="position: absolute; top: -8px; right: -10px; background: #e63946; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold;">
                    {{ auth()->user()->unreadNotifications->count() }}
                </span>
            @endif
        </a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="header-title-box">
        <h1>My Refunds &amp; Cancellation Requests</h1>
        <p>Track the status of your refund requests and cancellation applications.</p>
    </div>

    <!-- 🔍 INSTANT SEARCH BAR -->
    <form method="GET" action="/my-requests" class="search-form">
        <input type="text" name="search" id="searchInput" class="search-input" value="{{ $search ?? '' }}" placeholder="Search by Booking ID or Reason..." autocomplete="off">
        
        <!-- Clear Button (✖) -->
        <button type="button" id="clearSearch" class="clear-search-btn" style="display: {{ !empty($search) ? 'block' : 'none' }};">✖</button>

        <button type="submit" class="search-btn">Search</button>
    </form>

    @if($requests->count() > 0)
        <div class="requests-grid">
            @foreach($requests as $req)
                
                <!-- 💸 REFUND REQUEST CARD -->
                @if($req->refund_status)
                    <a href="/my-bookings?open_booking={{ $req->id }}" class="request-card-link" title="Click to view Booking #{{ $req->id }} details">
                        <div class="request-card refund">
                            <div>
                                <div class="request-card-top">
                                    <div>
                                        <div class="request-type-title">💸 Refund Request</div>
                                        <div style="font-size: 14px; font-weight: 800; color: #1e293b; margin-top: 2px;">Booking #{{ $req->id }}</div>
                                        <div class="request-date">Requested {{ $req->updated_at->format('M d, Y • h:i A') }}</div>
                                    </div>
                                    @if($req->refund_status === 'Pending')
                                        <span class="badge badge-pending">⏳ Pending</span>
                                    @elseif($req->refund_status === 'Approved')
                                        <span class="badge badge-approved">✅ Approved</span>
                                    @elseif($req->refund_status === 'Refunded')
                                        <span class="badge badge-refunded">💸 Refunded</span>
                                    @elseif($req->refund_status === 'Rejected')
                                        <span class="badge badge-rejected">❌ Rejected</span>
                                    @endif
                                </div>

                                <div class="request-reason-box">
                                    <strong>Your Reason:</strong>
                                    {{ $req->refund_request_reason ?: 'No reason provided.' }}
                                </div>

                                @if($req->refund_status === 'Refunded')
                                    <div class="admin-response-box success">
                                        <strong>✅ Refund Processed</strong><br>
                                        GCash Ref: <strong>{{ $req->refund_reference }}</strong>
                                        @if($req->refund_message)
                                            <br><em>"{{ $req->refund_message }}"</em>
                                        @endif
                                    </div>
                                @elseif($req->refund_status === 'Rejected')
                                    <div class="admin-response-box danger">
                                        <strong>❌ Refund Rejected</strong><br>
                                        Reason: <em>{{ $req->refund_notes }}</em>
                                    </div>
                                @endif
                            </div>

                            <div class="card-action-bar">
                                <span class="card-action-text">View Booking &amp; Details →</span>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- 🚫 CANCELLATION REQUEST CARD -->
                @if($req->cancellation_status)
                    <a href="/my-bookings?open_booking={{ $req->id }}" class="request-card-link" title="Click to view Booking #{{ $req->id }} details">
                        <div class="request-card cancellation">
                            <div>
                                <div class="request-card-top">
                                    <div>
                                        <div class="request-type-title">🚫 Cancellation Request</div>
                                        <div style="font-size: 14px; font-weight: 800; color: #1e293b; margin-top: 2px;">Booking #{{ $req->id }}</div>
                                        <div class="request-date">Requested {{ $req->updated_at->format('M d, Y • h:i A') }}</div>
                                    </div>
                                    @if($req->cancellation_status === 'Pending')
                                        <span class="badge badge-pending">⏳ Pending</span>
                                    @elseif($req->cancellation_status === 'Approved')
                                        <span class="badge badge-approved">✅ Approved</span>
                                    @elseif($req->cancellation_status === 'Rejected')
                                        <span class="badge badge-rejected">❌ Rejected</span>
                                    @endif
                                </div>

                                <div class="request-reason-box">
                                    <strong>Your Reason:</strong>
                                    {{ $req->cancellation_reason ?: 'No reason provided.' }}
                                </div>
                            </div>

                            <div class="card-action-bar">
                                <span class="card-action-text">View Booking &amp; Details →</span>
                            </div>
                        </div>
                    </a>
                @endif

            @endforeach
        </div>

        <!-- PAGINATION -->
        <div class="pagination-area">
            @if ($requests->onFirstPage())
                <span class="pagination-link disabled">← Previous</span>
            @else
                <a href="{{ $requests->previousPageUrl() }}" class="pagination-link">← Previous</a>
            @endif

            @foreach ($requests->getUrlRange(max(1, $requests->currentPage() - 2), min($requests->lastPage(), $requests->currentPage() + 2)) as $page => $url)
                @if ($page == $requests->currentPage())
                    <span class="pagination-link active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                @endif
            @endforeach

            @if ($requests->hasMorePages())
                <a href="{{ $requests->nextPageUrl() }}" class="pagination-link">Next →</a>
            @else
                <span class="pagination-link disabled">Next →</span>
            @endif
        </div>

    @else
        <div class="empty">
            <h3>No requests found</h3>
            <p>You haven't made any refund or cancellation requests yet.</p>
            <a href="/my-bookings" class="back-btn">← Back to My Bookings</a>
        </div>
    @endif
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const clearBtn = document.getElementById('clearSearch');
    let typingTimer;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(typingTimer);
            if (clearBtn) clearBtn.style.display = this.value ? 'block' : 'none';
            
            typingTimer = setTimeout(function() {
                searchInput.form.submit();
            }, 400);
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            clearBtn.style.display = 'none';
            searchInput.form.submit();
        });
    }
</script>

</body>
</html>