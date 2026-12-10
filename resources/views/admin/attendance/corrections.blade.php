<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Corrections - Otirasor</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Inter, "Segoe UI", Arial, sans-serif; background: #f0f5fa; margin: 0; color: #172b4d; }

        /* NAVBAR */
        nav {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 14px max(24px, calc((100% - 1280px) / 2));
            display: flex; justify-content: space-between; align-items: center; gap: 20px;
            box-shadow: 0 2px 10px rgba(2, 62, 138, .06);
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand-title { color: #023e8a; font-size: 18px; font-weight: 800; line-height: 1.2; }
        .brand-subtitle { color: #6b7280; font-size: 12px; }
        .nav-links { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .nav-links a {
            color: #374151; text-decoration: none; padding: 9px 13px;
            border-radius: 8px; font-size: 14px; font-weight: 600; transition: .2s;
        }
        .nav-links a:hover { background: #eff6ff; color: #0077b6; }

        .container { max-width: 1280px; margin: 28px auto 56px; padding: 0 24px; }

        .back-button {
            display: inline-flex; align-items: center; gap: 7px;
            background: #fff; color: #0077b6; border: 1px solid #dbeafe;
            text-decoration: none; padding: 10px 16px; border-radius: 9px;
            font-size: 14px; font-weight: 700; margin-bottom: 20px; transition: .2s;
        }
        .back-button:hover { background: #eff6ff; border-color: #bfdbfe; }

        .header {
            background: linear-gradient(135deg, #023e8a 0%, #0077b6 60%, #00b4d8 100%);
            border-radius: 16px; padding: 28px 30px; margin-bottom: 22px; color: #fff;
            box-shadow: 0 8px 22px rgba(2, 62, 138, .22);
        }
        .header h1 { margin: 0 0 6px; font-size: 28px; }
        .header p { margin: 0; font-size: 14px; opacity: .92; }

        .alert-success {
            background: #eaf7f0; color: #126344; border: 1px solid #ccebd9;
            padding: 13px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600; font-size: 14px;
        }

        .card {
            background: #fff; border: 1px solid #e5edf5; border-radius: 15px;
            box-shadow: 0 4px 16px rgba(15, 40, 80, .06); overflow-x: auto;
        }
        table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 900px; font-size: 14px; }
        th {
            background: #023e8a; color: #fff; padding: 15px 16px; text-align: left;
            font-size: 13px; font-weight: 750; white-space: nowrap;
        }
        td { padding: 14px 16px; border-bottom: 1px solid #e5edf5; vertical-align: middle; color: #334155; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:nth-child(even) { background: #fbfdff; }
        tbody tr:hover { background: #f0f6fd; }
        td:first-child { color: #172b4d; font-weight: 700; }

        .pill {
            display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 11px;
            font-weight: 800; text-transform: uppercase; letter-spacing: .5px;
        }
        .pill-pending { background: #fff4d8; color: #b7791f; border: 1px solid #f0d58a; }
        .pill-approved { background: #e6f7ef; color: #12805c; border: 1px solid #a8e0c2; }
        .pill-rejected { background: #fff1f2; color: #b91c1c; border: 1px solid #fecaca; }

        .btn {
            padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; color: #fff;
            font-weight: 700; font-size: 13px; font-family: inherit; transition: .2s;
        }
        .btn:hover { filter: brightness(.92); transform: translateY(-1px); }
        .btn-approve { background: #10b981; }
        .btn-reject { background: #ef4444; }
        .actions { display: flex; gap: 8px; }
        .actions form { margin: 0; }

        .empty { text-align: center; padding: 42px 24px; color: #64748b; }

        @media (max-width: 700px) {
            nav { flex-direction: column; align-items: flex-start; padding: 14px 20px; }
            .container { margin: 20px auto 40px; padding: 0 14px; }
        }
    </style>
</head>
<body>

<nav>
    <div class="brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        <div>
            <div class="brand-title">Otirasor Beach and Resort</div>
            <div class="brand-subtitle">Admin Panel</div>
        </div>
    </div>

    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>
        <a href="/admin/attendance">🕒 Attendance</a>
        <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Logout</a>
        <form id="logout-form" action="/logout" method="POST" style="display: none;">@csrf</form>
    </div>
</nav>

<div class="container">
    <a href="/admin/attendance" class="back-button">← Back to Attendance</a>

    <div class="header">
        <h1>⚠️ Attendance Corrections</h1>
        <p>Review and approve or reject employee attendance correction requests.</p>
    </div>

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td>{{ $req->user->name ?? 'Unknown' }}</td>
                        <td>{{ \Carbon\Carbon::parse($req->date)->format('M d, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($req->time_in)->format('h:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($req->time_out)->format('h:i A') }}</td>
                        <td>{{ $req->reason }}</td>
                        <td>
                            @if($req->status === 'Pending') <span class="pill pill-pending">Pending</span>
                            @elseif($req->status === 'Approved') <span class="pill pill-approved">Approved</span>
                            @else <span class="pill pill-rejected">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if($req->status === 'Pending')
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.attendance.corrections.approve', $req->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-approve" onclick="return confirm('Approve this correction?')">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.attendance.corrections.reject', $req->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-reject" onclick="return confirm('Reject this correction?')">Reject</button>
                                    </form>
                                </div>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">📭 No correction requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>