<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Accommodation - Otirasor Beach</title>

    @vite(['resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', Arial, sans-serif; background: #f4f6f8; color: #1f2937; }
        
        nav { background: #023e8a; padding: 18px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .logo { color: white; font-size: 22px; font-weight: bold; font-family: Arial, sans-serif; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        nav a { color: white; text-decoration: none; padding: 8px 12px; border-radius: 6px; font-weight: 600; font-size: 14px; position: relative; display: inline-flex; align-items: center; }
        nav a:hover { background: rgba(255,255,255,0.15); }
        .notification-badge { background: #e63946; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; margin-left: 5px; display: inline-flex; align-items: center; justify-content: center; min-width: 18px; height: 18px; }
        .chat-badge { background: #0284c7; }

        .logout-btn { background: none; border: none; color: white; margin-left: 15px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: Arial, sans-serif; }
        
        .container { max-width: 720px; margin: 40px auto; padding: 0 20px; }
        .back-btn { display: inline-block; background: #ffffff; color: #0077b6; border: 1px solid #cbd5e1; text-decoration: none; padding: 10px 18px; border-radius: 8px; margin-bottom: 25px; font-weight: bold; font-size: 14px; transition: 0.2s; }
        .back-btn:hover { background: #e0f2fe; }
        .form-box { background: white; padding: 35px; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        h1 { color: #023e8a; margin-bottom: 25px; font-size: 24px; }
        .form-group { margin-bottom: 22px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; color: #334155; font-size: 14px; }
        input[type="text"], input[type="number"], select, textarea { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif; outline: none; transition: 0.2s; }
        textarea { min-height: 120px; resize: vertical; }
        input:focus, select:focus, textarea:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1); }
        .error { background: #fdecec; border: 1px solid #dc3545; color: #842029; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .error ul { margin-left: 20px; }
        .submit-btn { width: 100%; padding: 14px; background: #0077b6; color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .submit-btn:hover { background: #023e8a; }
        .cancel-btn { display: block; width: 100%; text-align: center; margin-top: 12px; padding: 12px; background: #6c757d; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 14px; }
        .cancel-btn:hover { background: #545b62; }
        .image-help { display: block; margin-top: 6px; color: #64748b; font-size: 12px; }

        /* 🖼️ PROFESSIONAL PHOTO MANAGER COMPONENT */
        .photo-manager-card {
            border: 2px dashed #93c5fd;
            background: #f0f9ff;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            position: relative;
            transition: 0.2s ease;
        }

        .photo-preview-box {
            position: relative;
            display: inline-block;
            max-width: 100%;
            margin-bottom: 15px;
        }

        .photo-preview-box img {
            width: 100%;
            max-width: 320px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            transition: opacity 0.3s, filter 0.3s;
        }

        .remove-photo-ekis {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 32px;
            height: 32px;
            background: #ef4444;
            color: white;
            border: 2px solid white;
            border-radius: 50%;
            font-size: 16px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
            transition: transform 0.2s, background 0.2s;
            z-index: 10;
        }

        .remove-photo-ekis:hover {
            background: #dc2626;
            transform: scale(1.15);
        }

        .photo-preview-box.marked-for-deletion img {
            opacity: 0.35;
            filter: grayscale(100%);
        }

        .removal-badge {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fee2e2;
            color: #991b1b;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            border: 1px solid #fca5a5;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .undo-remove-btn {
            display: none;
            margin-top: 8px;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .dropzone-label {
            display: inline-block;
            background: #0077b6;
            color: white;
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 10px;
        }

        .dropzone-label:hover {
            background: #023e8a;
        }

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
            <span class="notification-badge chat-badge" id="admin-edit-chat-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <a href="/admin/bookings">
            📋 Bookings
            <span class="notification-badge" id="admin-edit-booking-badge" style="display: {{ $pendingBookingsCount > 0 ? 'inline-flex' : 'none' }};">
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
        <h1>Edit Accommodation</h1>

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

        <form method="POST" action="/admin/accommodations/{{ $accommodation->id }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Accommodation Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $accommodation->name) }}" required>
            </div>

            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type" required>
                    <option value="">Select Type</option>
                    <option value="Room" @selected(old('type', $accommodation->type) === 'Room')>Room</option>
                    <option value="Cottage" @selected(old('type', $accommodation->type) === 'Cottage')>Cottage</option>
                    <option value="Function Hall" @selected(old('type', $accommodation->type) === 'Function Hall')>Function Hall</option>
                </select>
            </div>

            <div class="form-group" id="room_type_group" style="display: none;">
                <label for="room_type">Room Type</label>
                <select id="room_type" name="room_type">
                    <option value="">Select Room Type</option>
                    <option value="day_use" @selected(old('room_type', $accommodation->room_type) === 'day_use')>Day Use</option>
                    <option value="overnight" @selected(old('room_type', $accommodation->room_type) === 'overnight')>Overnight</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Enter accommodation description...">{{ old('description', $accommodation->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="amenities">Amenities (comma-separated)</label>
                <input type="text" id="amenities" name="amenities" value="{{ old('amenities', $accommodation->amenities ? implode(', ', $accommodation->amenities) : '') }}" placeholder="Example: Aircon, WiFi, TV, Hot Shower">
                <small class="image-help">Separate each amenity with a comma.</small>
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" value="{{ old('price', $accommodation->price) }}" min="0" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="capacity">Capacity</label>
                <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $accommodation->capacity) }}" min="1" required>
            </div>

            <!-- 🖼️ PROFESSIONAL PHOTO MANAGER WITH EKIS '✕' REMOVE BUTTON -->
            <div class="form-group">
                <label>Accommodation Photo</label>
                
                <div class="photo-manager-card">
                    @if($accommodation->image)
                        <div class="photo-preview-box" id="photoPreviewBox">
                            <button type="button" class="remove-photo-ekis" id="ekisRemoveBtn" title="Remove Photo" onclick="togglePhotoRemoval()">✕</button>
                            <img src="{{ asset('storage/' . $accommodation->image) }}" id="currentPhotoImg" alt="{{ $accommodation->name }}">
                            <span class="removal-badge" id="removalBadge">🗑️ Marked for Removal</span>
                        </div>

                        <input type="checkbox" id="remove_image" name="remove_image" value="1" style="display: none;">

                        <div>
                            <button type="button" class="undo-remove-btn" id="undoRemoveBtn" onclick="togglePhotoRemoval()">↺ Undo Photo Removal</button>
                        </div>
                    @else
                        <p style="font-size: 13px; color: #64748b; margin-bottom: 10px;">No photo uploaded yet.</p>
                    @endif

                    <div style="margin-top: 10px;">
                        <p style="font-size: 13px; font-weight: 600; color: #334155;">📷 Upload or Replace Photo</p>
                        <label for="image" class="dropzone-label">Choose New Photo</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" style="display: none;" onchange="previewNewSelectedPhoto(this)">
                        <small class="image-help">JPG, JPEG, PNG, or WEBP. Maximum 10MB.</small>
                    </div>

                    <div id="newPhotoPreviewContainer" style="display: none; margin-top: 15px; border-top: 1px dashed #cbd5e1; padding-top: 15px;">
                        <p style="font-size: 12px; font-weight: bold; color: #0284c7; margin-bottom: 8px;">New Selected Photo Preview:</p>
                        <div class="photo-preview-box">
                            <button type="button" class="remove-photo-ekis" title="Cancel New Photo" onclick="cancelNewPhoto()">✕</button>
                            <img id="newPhotoPreviewImg" src="" alt="New Preview">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="available" @selected(old('status', $accommodation->status) === 'available')>Available</option>
                    <option value="unavailable" @selected(old('status', $accommodation->status) === 'unavailable')>Unavailable</option>
                    <option value="maintenance" @selected(old('status', $accommodation->status) === 'maintenance')>Under Maintenance</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Update Accommodation</button>
            <a href="/admin/accommodations" class="cancel-btn">Cancel</a>
        </form>
    </div>
</div>

<script>
    function togglePhotoRemoval() {
        const checkbox = document.getElementById('remove_image');
        const box = document.getElementById('photoPreviewBox');
        const badge = document.getElementById('removalBadge');
        const undoBtn = document.getElementById('undoRemoveBtn');
        const ekisBtn = document.getElementById('ekisRemoveBtn');

        if (!checkbox) return;

        checkbox.checked = !checkbox.checked;

        if (checkbox.checked) {
            box.classList.add('marked-for-deletion');
            badge.style.display = 'block';
            undoBtn.style.display = 'inline-block';
            ekisBtn.style.display = 'none';
        } else {
            box.classList.remove('marked-for-deletion');
            badge.style.display = 'none';
            undoBtn.style.display = 'none';
            ekisBtn.style.display = 'flex';
        }
    }

    function previewNewSelectedPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('newPhotoPreviewImg').src = e.target.result;
                document.getElementById('newPhotoPreviewContainer').style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function cancelNewPhoto() {
        const fileInput = document.getElementById('image');
        if (fileInput) fileInput.value = '';
        document.getElementById('newPhotoPreviewContainer').style.display = 'none';
        document.getElementById('newPhotoPreviewImg').src = '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const typeField = document.getElementById('type');
        const roomTypeGroup = document.getElementById('room_type_group');
        const roomTypeField = document.getElementById('room_type');

        function toggleRoomType() {
            if (typeField.value === 'Room') {
                roomTypeGroup.style.display = 'block';
            } else {
                roomTypeGroup.style.display = 'none';
                roomTypeField.value = '';
            }
        }

        typeField.addEventListener('change', toggleRoomType);
        toggleRoomType();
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

                const badge = document.getElementById('admin-edit-chat-badge');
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