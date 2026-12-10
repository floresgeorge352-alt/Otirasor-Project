<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add Accommodation - Otirasor Beach</title>

    @vite(['resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; }
        
        nav { background: #0077b6; padding: 18px 50px; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: white; font-size: 22px; font-weight: bold; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        nav a { color: white; text-decoration: none; padding: 8px 12px; border-radius: 6px; font-size: 14px; font-weight: 600; position: relative; display: inline-flex; align-items: center; }
        nav a:hover { background: rgba(255,255,255,0.15); }
        .notification-badge { background: #e63946; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; margin-left: 5px; display: inline-flex; align-items: center; justify-content: center; min-width: 18px; height: 18px; }
        .chat-badge { background: #0284c7; }

        .logout-btn { background: none; border: none; color: white; margin-left: 15px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: Arial, sans-serif; }
        
        .container { max-width: 700px; margin: 40px auto; padding: 20px; }
        
        .back-btn { display: inline-block; background: #6c757d; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px; margin-bottom: 25px; font-weight: bold; }
        .back-btn:hover { background: #545b62; }
        
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); }
        h1 { color: #023e8a; margin-bottom: 25px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 11px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; font-family: Arial, sans-serif; }
        textarea { min-height: 120px; resize: vertical; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #0077b6; }
        
        .error { background: #fdecec; border: 1px solid #dc3545; color: #842029; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .error ul { margin-left: 20px; }
        
        .submit-btn { width: 100%; padding: 13px; background: #0077b6; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .submit-btn:hover { background: #005f8f; }
        
        .cancel-btn { display: block; width: 100%; text-align: center; margin-top: 12px; padding: 11px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; }
        .cancel-btn:hover { background: #545b62; }
        
        .image-help { display: block; margin-top: 6px; color: #666; font-size: 13px; }

        .maintenance-box { background: #fff7ed; border: 1px solid #fed7aa; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: none; }
        .maintenance-box h3 { color: #c2410c; margin-bottom: 15px; font-size: 16px; }

        /* 🔔 3-MINUTE FLOATING TOAST NOTIFICATION CARDS CONTAINER */
        #floating-toast-container {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 999999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 380px;
            width: 90%;
            pointer-events: none;
        }

        .toast-card-3min {
            pointer-events: auto;
            background: #ffffff;
            border-left: 6px solid #0077b6;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 12px 35px rgba(0, 119, 182, 0.25);
            border: 1px solid #cbd5e1;
            border-left-width: 6px;
            animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .toast-card-3min:hover { transform: translateY(-3px); box-shadow: 0 16px 40px rgba(0, 119, 182, 0.35); }
        .toast-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .toast-title { font-weight: 800; font-size: 14px; color: #023e8a; }
        .toast-close-btn { background: #f1f5f9; border: none; color: #64748b; font-weight: bold; font-size: 14px; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .toast-body { font-size: 13px; color: #1e293b; line-height: 1.45; }
        .toast-guest-name { font-weight: 700; color: #0f172a; }
        .toast-action { margin-top: 10px; font-size: 12px; font-weight: 700; color: #0077b6; display: flex; align-items: center; gap: 4px; }
        .toast-timer-bar { position: absolute; bottom: 0; left: 0; height: 4px; background: #0077b6; border-bottom-left-radius: 16px; width: 100%; animation: shrinkBar 180s linear forwards; }

        @keyframes slideInRight { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shrinkBar { from { width: 100%; } to { width: 0%; } }
    </style>
</head>

<body>

<div id="floating-toast-container"></div>

@php
    $unreadChatCount = \App\Models\Message::where('sender_type', 'customer')->where('is_read', false)->count();
    $pendingBookingsCount = \App\Models\Booking::where('status', 'Pending')->count();
@endphp

<nav>
    <div class="logo">Otirasor Beach Admin</div>
    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>
        
        <a href="{{ route('admin.chat.index') }}">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-create-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-create-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $pendingBookingsCount }}
            </span>
        </a>

        <a href="/admin/reports">📊 Reports</a>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <a href="/admin/accommodations" class="back-btn">← Back to Accommodations</a>

    <div class="form-box">
        <h1>Add New Accommodation</h1>

        @if($errors->any())
            <div class="error">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top:10px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/accommodations" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name">Accommodation Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Example: Room 1" required>
            </div>

            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type" required>
                    <option value="">Select Type</option>
                    <option value="Room" @selected(old('type') === 'Room')>Room</option>
                    <option value="Cottage" @selected(old('type') === 'Cottage')>Cottage</option>
                    <option value="Function Hall" @selected(old('type') === 'Function Hall')>Function Hall</option>
                </select>
            </div>

            <div class="form-group" id="room_type_group" style="display: {{ old('type') === 'Room' ? 'block' : 'none' }};">
                <label for="room_type">Room Type</label>
                <select id="room_type" name="room_type">
                    <option value="">Select Room Type</option>
                    <option value="day_use" @selected(old('room_type') === 'day_use')>Day Use</option>
                    <option value="overnight" @selected(old('room_type') === 'overnight')>Overnight</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Enter accommodation description...">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="amenities">Amenities (comma-separated)</label>
                <input type="text" id="amenities" name="amenities" value="{{ old('amenities') }}" placeholder="Example: Aircon, WiFi, TV, Hot Shower">
                <small class="image-help">Separate each amenity with a comma.</small>
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="0.01" placeholder="0.00" required>
            </div>

            <div class="form-group">
                <label for="capacity">Capacity</label>
                <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}" min="1" placeholder="Number of persons" required>
            </div>

            <div class="form-group">
                <label for="image">Accommodation Photo</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                <small class="image-help">JPG, JPEG, PNG, or WEBP. Maximum 10MB.</small>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="available" @selected(old('status') === 'available')>Available</option>
                    <option value="unavailable" @selected(old('status') === 'unavailable')>Unavailable</option>
                    <option value="maintenance" @selected(old('status') === 'maintenance')>Under Maintenance</option>
                </select>
            </div>

            <div id="maintenance-fields" class="maintenance-box" style="display: {{ old('status') === 'maintenance' ? 'block' : 'none' }};">
                <h3>🔧 Maintenance Schedule</h3>

                <div class="form-group">
                    <label for="maintenance_start">Start Date</label>
                    <input type="date" id="maintenance_start" name="maintenance_start" value="{{ old('maintenance_start') }}">
                </div>

                <div class="form-group">
                    <label for="maintenance_end">End Date</label>
                    <input type="date" id="maintenance_end" name="maintenance_end" value="{{ old('maintenance_end') }}">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="maintenance_reason">Reason</label>
                    <input type="text" id="maintenance_reason" name="maintenance_reason" value="{{ old('maintenance_reason') }}" placeholder="e.g., Aircon repair, Roof fixing">
                </div>
            </div>

            <button type="submit" class="submit-btn">Save Accommodation</button>
            <a href="/admin/accommodations" class="cancel-btn">Cancel</a>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeField = document.getElementById('type');
        const roomTypeGroup = document.getElementById('room_type_group');
        const roomTypeField = document.getElementById('room_type');
        const statusField = document.getElementById('status');
        const maintenanceFields = document.getElementById('maintenance-fields');

        function toggleRoomType() {
            if (typeField.value === 'Room') {
                roomTypeGroup.style.display = 'block';
            } else {
                roomTypeGroup.style.display = 'none';
                roomTypeField.value = '';
            }
        }

        function toggleMaintenance() {
            if (statusField.value === 'maintenance') {
                maintenanceFields.style.display = 'block';
            } else {
                maintenanceFields.style.display = 'none';
            }
        }

        typeField.addEventListener('change', toggleRoomType);
        statusField.addEventListener('change', toggleMaintenance);
    });
</script>

<!-- 🔔 AUDIO CHIME & 3-MINUTE FLOATING TOAST NOTIFICATION CARD SCRIPT -->
<script>
    function playChime() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, ctx.currentTime);
            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.15);

            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.6);

            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.6);
        } catch(e) {
            console.log('Audio error:', e);
        }
    }

    function show3MinChatToast(senderName, textMessage, userId) {
        const container = document.getElementById('floating-toast-container');
        if (!container) return;

        const card = document.createElement('div');
        card.className = 'toast-card-3min';
        card.style.borderLeftColor = '#0284c7';

        card.innerHTML = `
            <div class="toast-header">
                <div class="toast-title" style="color: #023e8a;">💬 New Live Chat Message!</div>
                <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.toast-card-3min').remove();">✕</button>
            </div>
            <div class="toast-body">
                <span class="toast-guest-name">${senderName}</span>: "${textMessage}"
            </div>
            <div class="toast-action" style="color: #0284c7;">
                <span>Click to open Live Chat</span> →
            </div>
            <div class="toast-timer-bar" style="background: #0284c7;"></div>
        `;

        card.addEventListener('click', function() {
            window.location.href = `/admin/chat?user_id=${userId}`;
        });

        container.appendChild(card);
        playChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000);
    }

    let knownUnreadChatCount = {{ $unreadChatCount }};

    function checkAdminChatLive() {
        fetch('/admin/chat/messages/unread-check', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => {
                if (data && data.unread_count > knownUnreadChatCount) {
                    const latest = data.latest_message;
                    const senderName = latest ? (latest.sender ? latest.sender.name : 'Customer') : 'Customer';
                    const text = latest ? (latest.message || 'Sent an attachment') : 'Sent a message';
                    const userId = latest ? latest.user_id : '';

                    show3MinChatToast(senderName, text, userId);
                }

                knownUnreadChatCount = data ? data.unread_count : knownUnreadChatCount;

                const badge = document.getElementById('admin-create-chat-badge');
                if (badge) {
                    badge.textContent = knownUnreadChatCount;
                    badge.style.display = knownUnreadChatCount > 0 ? 'inline-flex' : 'none';
                }
            })
            .catch(err => console.log('Chat check error:', err));
    }

    document.addEventListener('DOMContentLoaded', function() {
        setInterval(checkAdminChatLive, 3000);
    });
</script>

</body>
</html>