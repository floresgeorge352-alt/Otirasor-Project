<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #f4f7fb; padding: 30px; }
        .container { max-width: 900px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px; }
        .header h1 { color: #023e8a; font-size: 28px; }
        .header-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .back-btn { background: #6c757d; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 13px; }
        .trash-btn { background: #f97316; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 13px; }
        .trash-btn:hover { background: #ea580c; }
        
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.05); margin-bottom: 25px; border: 1px solid #e2e8f0; }
        .card h2 { color: #023e8a; margin-bottom: 15px; font-size: 20px; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { font-weight: 600; font-size: 14px; margin-bottom: 5px; color: #334155; }
        .form-group input { padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-family: 'Poppins', sans-serif; }
        .form-group input:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0,119,182,0.1); }
        
        .btn-submit { grid-column: 1 / -1; padding: 12px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; font-family: 'Poppins', sans-serif; font-size: 14px; transition: 0.2s; }
        .btn-submit:hover { background: #059669; }

        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; min-width: 500px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f8fcfd; color: #023e8a; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; display: inline-block; }
        .badge-active { background: #e6f7ef; color: #168a4a; }
        .badge-inactive { background: #ffe8ec; color: #b52d43; }
        
        .action-btn { padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 12px; color: white; margin-right: 5px; text-decoration: none; display: inline-block; font-family: 'Poppins', sans-serif; }
        .btn-toggle { background: #f59e0b; }
        .btn-delete { background: #ef4444; }
        
        .success { background: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-weight: bold; }
        .error { background: #f8d7da; color: #842029; padding: 12px; border-radius: 8px; margin-bottom: 15px; }

        /* RESPONSIVE MOBILE STYLING (No manual zoom-out needed on cellphones) */
        @media (max-width: 768px) {
            body { padding: 15px 10px; }
            .header { flex-direction: column; align-items: flex-start; }
            .header-actions { width: 100%; justify-content: space-between; }
            .form-grid { grid-template-columns: 1fr; }
            .card { padding: 18px; }
            th, td { padding: 10px 8px; font-size: 12px; }
            .action-btn { padding: 8px 10px; font-size: 11px; margin-bottom: 4px; display: inline-block; width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎟️ Promotions & Discounts</h1>
            <div class="header-actions">
                <a href="{{ route('admin.promotions.trash') }}" class="trash-btn">🗑️ View Trash</a>
                <a href="/admin/dashboard" class="back-btn">← Back to Dashboard</a>
            </div>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h2>Create New Promotion</h2>
            <form method="POST" action="/admin/promotions">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Promo Code (e.g., SUMMER10)</label>
                        <input type="text" name="code" required placeholder="SUMMER10" style="text-transform: uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Discount Percentage (%)</label>
                        <input type="number" name="discount_percentage" min="1" max="100" step="0.01" required placeholder="10">
                    </div>
                    <div class="form-group">
                        <label>Valid Until</label>
                        <input type="date" name="valid_until" required>
                    </div>
                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <input type="text" name="description" placeholder="Summer promo discount">
                    </div>
                    <button type="submit" class="btn-submit">Create Promotion</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Active & Inactive Promotions</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Valid Until</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $promo)
                            <tr>
                                <td><strong>{{ $promo->code }}</strong><br><small style="color:#666;">{{ $promo->description }}</small></td>
                                <td>{{ $promo->discount_percentage }}%</td>
                                <td>{{ $promo->valid_until->format('M d, Y') }}</td>
                                <td>
                                    @if($promo->is_active && $promo->valid_until->isFuture())
                                        <span class="badge badge-active">Active</span>
                                    @else
                                        <span class="badge badge-inactive">Inactive/Expired</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="/admin/promotions/{{ $promo->id }}/toggle" method="POST" style="display:inline-block; width:100%; margin-bottom:4px;">
                                        @csrf
                                        <button type="submit" class="action-btn btn-toggle">
                                            {{ $promo->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form action="/admin/promotions/{{ $promo->id }}" method="POST" style="display:inline-block; width:100%;" onsubmit="return confirm('Delete this promo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 20px;">No promotions created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>