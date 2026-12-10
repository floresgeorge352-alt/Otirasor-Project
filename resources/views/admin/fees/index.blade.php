<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees - Otirasor Beach</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f5fa; color: #1f2937; }

        /* NAVBAR */
        .navbar {
            background: #ffffff; border-bottom: 1px solid #e5e7eb;
            padding: 15px 40px; display: flex; justify-content: space-between;
            align-items: center; gap: 20px; box-shadow: 0 2px 10px rgba(2, 62, 138, 0.06);
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand-text { display: flex; flex-direction: column; gap: 3px; }
        .brand-title { color: #023e8a; font-size: 18px; font-weight: bold; }
        .brand-subtitle { color: #6b7280; font-size: 12px; }
        .navbar-right { display: flex; align-items: center; gap: 8px; }
        .navbar-right a {
            color: #374151; text-decoration: none; padding: 9px 13px;
            border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s ease;
        }
        .navbar-right a:hover { background: #eff6ff; color: #0077b6; }

        /* CONTAINER */
        .container { max-width: 1150px; margin: 30px auto; padding: 0 20px 45px; }

        .back-btn {
            display: inline-flex; align-items: center; gap: 7px;
            background: #ffffff; color: #0077b6; border: 1px solid #dbeafe;
            text-decoration: none; padding: 10px 16px; border-radius: 9px;
            font-size: 14px; font-weight: 600; margin-bottom: 20px; transition: 0.2s ease;
        }
        .back-btn:hover { background: #eff6ff; border-color: #bfdbfe; }

        /* HEADER BANNER */
        .page-header {
            background: linear-gradient(135deg, #023e8a 0%, #0077b6 60%, #00b4d8 100%);
            border-radius: 16px; padding: 28px 30px; margin-bottom: 22px; color: #fff;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 14px; box-shadow: 0 8px 22px rgba(2, 62, 138, 0.22);
        }
        .page-title { font-size: 28px; margin-bottom: 6px; }
        .page-description { font-size: 14px; opacity: 0.9; line-height: 1.6; }
        .history-link {
            background: rgba(255, 255, 255, 0.18); color: #fff; border: 1px solid rgba(255, 255, 255, 0.4);
            text-decoration: none; padding: 10px 18px; border-radius: 10px;
            font-size: 14px; font-weight: 600; transition: 0.2s ease;
        }
        .history-link:hover { background: rgba(255, 255, 255, 0.3); }

        /* STAT CARDS */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
        .stat {
            background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05); border-left: 5px solid #0077b6;
        }
        .stat.green { border-left-color: #16a34a; }
        .stat.gray { border-left-color: #9ca3af; }
        .stat.orange { border-left-color: #f59e0b; }
        .stat-label { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; }
        .stat-value { font-size: 26px; font-weight: bold; color: #023e8a; margin-top: 6px; }
        .stat-note { font-size: 12px; color: #9ca3af; margin-top: 2px; }

        /* ALERTS */
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; transition: opacity 0.5s; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* FILTER TABS */
        .filter-tabs { display: flex; gap: 8px; margin-bottom: 18px; }
        .filter-tabs a {
            padding: 9px 18px; border-radius: 999px; font-size: 13px; font-weight: 700;
            text-decoration: none; transition: 0.2s;
        }
        .filter-tabs a.active { background: #023e8a; color: #ffffff; box-shadow: 0 4px 10px rgba(2, 62, 138, 0.25); }
        .filter-tabs a:not(.active) { background: #ffffff; color: #374151; border: 1px solid #e5e7eb; }
        .filter-tabs a:not(.active):hover { background: #eff6ff; }

        /* CARD */
        .card {
            background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px;
            padding: 22px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            margin-bottom: 22px; overflow-x: auto;
        }
        .card-title { font-size: 15px; font-weight: bold; color: #023e8a; margin-bottom: 14px; }

        /* ADD FORM */
        .add-form { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr; gap: 10px; }
        .add-form input, .add-form select, .add-form button {
            border: 1px solid #d1d5db; border-radius: 9px; padding: 11px 12px;
            font-size: 14px; background: #ffffff; outline: none;
        }
        .add-form input:focus, .add-form select:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.12); }
        .add-form button {
            background: #023e8a; color: #ffffff; font-weight: bold; cursor: pointer;
            border: none; transition: 0.2s;
        }
        .add-form button:hover { background: #0077b6; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        thead { background: #f3f6fb; }
        th {
            text-align: left; padding: 12px; font-size: 12px; color: #4b5563;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        td { padding: 12px; border-top: 1px solid #eef0f3; vertical-align: middle; }
        tbody tr { transition: 0.15s; }
        tbody tr:hover { background: #f8fbff; }
        tbody tr.inactive-row { opacity: 0.6; }
        tbody tr.dirty-row { background: #fffbeb; }

        td input, td select {
            width: 100%; border: 1px solid #d1d5db; border-radius: 8px;
            padding: 8px 10px; font-size: 13px; background: #ffffff; outline: none;
        }
        td input:focus, td select:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.12); }
        td input.amount { text-align: right; padding-left: 26px; font-weight: bold; }

        .peso-wrap { position: relative; }
        .peso-wrap .peso {
            position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
            font-size: 13px; color: #6b7280; pointer-events: none;
        }

        .btn-save {
            background: #0077b6; color: #ffffff; border: none; padding: 8px 16px;
            border-radius: 8px; font-size: 13px; font-weight: bold; cursor: pointer;
            transition: 0.2s; margin-right: 6px;
        }
        .btn-save:hover:not(:disabled) { background: #023e8a; }
        .btn-save:disabled { background: #cbd5e1; cursor: not-allowed; }

        .btn-delete {
            background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 8px 14px;
            border-radius: 8px; font-size: 13px; font-weight: bold; cursor: pointer; transition: 0.2s;
        }
        .btn-delete:hover { background: #dc2626; color: #fff; }

        .btn-toggle {
            border: none; padding: 7px 14px; border-radius: 999px;
            font-size: 12px; font-weight: bold; cursor: pointer; transition: 0.2s;
            white-space: nowrap;
        }
        .btn-toggle.on { background: #dcfce7; color: #166534; }
        .btn-toggle.on:hover { background: #bbf7d0; }
        .btn-toggle.off { background: #e5e7eb; color: #6b7280; }
        .btn-toggle.off:hover { background: #d1d5db; }

        .empty-state { padding: 30px; text-align: center; color: #6b7280; font-size: 14px; }
        .hint { font-size: 12px; color: #6b7280; margin-top: 10px; }

        /* RESPONSIVE */
        @media (max-width: 900px) { .stats { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 700px) {
            .add-form { grid-template-columns: 1fr; }
            .page-title { font-size: 22px; }
            .navbar { padding: 14px 20px; }
            .navbar-right { display: none; }
            .container { padding: 0 15px 30px; }
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="brand">
            <img src="{{ asset('images/otirasor-logo.png') }}?v={{ filemtime(public_path('images/otirasor-logo.png')) }}" alt="Logo">
            <div class="brand-text">
                <div class="brand-title">Otirasor Beach and Resort</div>
                <div class="brand-subtitle">Administration Portal</div>
            </div>
        </div>
        <div class="navbar-right">
            <a href="/admin/dashboard">🏠 Dashboard</a>
            <a href="/admin/bookings">📋 Bookings</a>
            <a href="/admin/notifications">🔔 Notifications</a>
        </div>
    </nav>

    <!-- MAIN -->
    <div class="container">

        <a href="/admin/management" class="back-btn">← Back to Management</a>

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div>
                <h1 class="page-title">🏖️ Entrance & Swimming Fees</h1>
                <p class="page-description">Manage per-head entrance and swimming fees for customers.</p>
            </div>
            <a href="{{ route('admin.fees.history') }}" class="history-link">📜 View History</a>
        </div>

        <!-- STAT CARDS -->
        <div class="stats">
            <div class="stat green">
                <div class="stat-label">Active Fees</div>
                <div class="stat-value">{{ $stats['active'] }}</div>
                <div class="stat-note">Ginagamit sa booking</div>
            </div>
            <div class="stat gray">
                <div class="stat-label">Inactive Fees</div>
                <div class="stat-value">{{ $stats['inactive'] }}</div>
                <div class="stat-note">Hindi kasama sa total</div>
            </div>
            <div class="stat">
                <div class="stat-label">Adult Total / Head</div>
                <div class="stat-value">₱{{ number_format($stats['adult_total'], 2) }}</div>
                <div class="stat-note">Entrance + Swimming</div>
            </div>
            <div class="stat orange">
                <div class="stat-label">Child Total / Head</div>
                <div class="stat-value">₱{{ number_format($stats['child_total'], 2) }}</div>
                <div class="stat-note">Entrance + Swimming</div>
            </div>
        </div>

        <!-- ALERTS -->
        @if(session('success'))
            <div class="alert alert-success" id="flash">✅ {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="list-style: disc; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FILTER TABS -->
        <div class="filter-tabs">
            @foreach(['all' => 'All', 'entrance' => 'Entrance', 'swimming' => 'Swimming'] as $key => $label)
                <a href="{{ route('admin.fees.index', ['type' => $key]) }}"
                   class="{{ $type === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- ADD FORM -->
        <div class="card">
            <div class="card-title">➕ Add New Fee</div>
            <form method="POST" action="{{ route('admin.fees.store') }}" class="add-form">
                @csrf
                <input id="add-name" name="name" placeholder="Name (auto-fill kapag pumili ng Type at Applies To)" value="{{ old('name') }}" required>
                <select id="add-type" name="type" required>
                    <option value="entrance" @selected(old('type') === 'entrance')>Entrance</option>
                    <option value="swimming" @selected(old('type') === 'swimming')>Swimming</option>
                </select>
                <select id="add-applies" name="applies_to" required>
                    <option value="adult" @selected(old('applies_to') === 'adult')>Adult</option>
                    <option value="child" @selected(old('applies_to') === 'child')>Child</option>
                    <option value="all" @selected(old('applies_to') === 'all')>All</option>
                </select>
                <input name="amount" type="number" step="0.01" min="0" placeholder="Amount (₱ per head)" value="{{ old('amount') }}" required>
                <button type="submit">+ Add Fee</button>
            </form>
            <p class="hint">💡 Bawal ang parehong Type at Applies To. Huwag mag-add ng "All" kung may Adult at Child na, para hindi madoble ang singil.</p>
        </div>

        <!-- LIST TABLE -->
        <div class="card">
            <div class="card-title">📋 Fee List</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 30%;">Name</th>
                        <th style="width: 12%;">Type</th>
                        <th style="width: 12%;">Applies To</th>
                        <th style="width: 15%; text-align: right;">Amount</th>
                        <th style="width: 13%; text-align: center;">Status</th>
                        <th style="width: 18%; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($fees as $fee)
                    <tr class="fee-row {{ $fee->is_active ? '' : 'inactive-row' }}">
                        <td>
                            <form id="update-form-{{ $fee->id }}" method="POST" action="{{ route('admin.fees.update', $fee) }}">
                                @csrf
                                @method('PUT')
                            </form>
                            <input form="update-form-{{ $fee->id }}" name="name" value="{{ $fee->name }}" required>
                        </td>

                        <td>
                            <select form="update-form-{{ $fee->id }}" name="type" required>
                                <option value="entrance" @selected($fee->type === 'entrance')>Entrance</option>
                                <option value="swimming" @selected($fee->type === 'swimming')>Swimming</option>
                            </select>
                        </td>

                        <td>
                            <select form="update-form-{{ $fee->id }}" name="applies_to" required>
                                @foreach(['adult' => 'Adult', 'child' => 'Child', 'all' => 'All'] as $v => $l)
                                    <option value="{{ $v }}" @selected($fee->applies_to === $v)>{{ $l }}</option>
                                @endforeach
                            </select>
                        </td>

                        <td>
                            <div class="peso-wrap">
                                <span class="peso">₱</span>
                                <input form="update-form-{{ $fee->id }}" name="amount" type="number" step="0.01" min="0" value="{{ $fee->amount }}" class="amount" required>
                            </div>
                        </td>

                        <td style="text-align: center;">
                            <form method="POST" action="{{ route('admin.fees.toggle', $fee) }}">
                                @csrf
                                <button type="submit" class="btn-toggle {{ $fee->is_active ? 'on' : 'off' }}">
                                    {{ $fee->is_active ? '● Active' : '○ Inactive' }}
                                </button>
                            </form>
                        </td>

                        <td style="text-align: right; white-space: nowrap;">
                            <button type="submit" form="update-form-{{ $fee->id }}" class="btn-save" disabled>Save</button>
                            <form method="POST" action="{{ route('admin.fees.destroy', $fee) }}" style="display: inline;"
                                  onsubmit='return confirm(@json("Delete \"" . $fee->name . "\"?"))'>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">🗑 Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">No fees yet. Add one above.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <script>
        // 1. Save button: enabled lang kapag may binago
        document.querySelectorAll('.fee-row').forEach(function (row) {
            var fields = row.querySelectorAll('input[name], select[name]');
            var saveBtn = row.querySelector('.btn-save');
            var initial = Array.from(fields).map(function (f) { return f.value; });

            function check() {
                var changed = Array.from(fields).some(function (f, i) { return f.value !== initial[i]; });
                saveBtn.disabled = !changed;
                row.classList.toggle('dirty-row', changed);
            }

            fields.forEach(function (f) {
                f.addEventListener('input', check);
                f.addEventListener('change', check);
            });
        });

        // 2. Auto-name sa Add form
        (function () {
            var name = document.getElementById('add-name');
            var type = document.getElementById('add-type');
            var applies = document.getElementById('add-applies');
            var touched = name.value.trim() !== '';

            name.addEventListener('input', function () { touched = name.value.trim() !== ''; });

            function fill() {
                if (touched) return;
                var t = type.value === 'entrance' ? 'Entrance Fee' : 'Swimming Fee';
                var a = applies.value.charAt(0).toUpperCase() + applies.value.slice(1);
                name.value = t + ' - ' + a;
            }

            type.addEventListener('change', fill);
            applies.addEventListener('change', fill);
        })();

        // 3. Success message nawawala after 4 seconds
        var flash = document.getElementById('flash');
        if (flash) {
            setTimeout(function () {
                flash.style.opacity = '0';
                setTimeout(function () { flash.remove(); }, 500);
            }, 4000);
        }
    </script>

</body>
</html>