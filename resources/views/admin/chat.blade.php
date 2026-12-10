<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Support Chat - Otirasor Admin &amp; Staff</title>

    @vite(['resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f1f5f9; color: #0f172a; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }

        /* 🌊 SLEEK NAVBAR */
        nav { background: linear-gradient(135deg, #023e8a, #0077b6); padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; color: white; flex-shrink: 0; box-shadow: 0 4px 15px rgba(2, 62, 138, 0.2); }
        .brand { font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
        .brand img { width: 40px; height: 40px; border-radius: 50%; background: white; padding: 2px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-links { display: flex; align-items: center; gap: 10px; }
        .nav-links a { color: white; text-decoration: none; font-weight: 600; font-size: 13px; padding: 7px 14px; background: rgba(255,255,255,0.15); border-radius: 20px; transition: 0.2s; backdrop-filter: blur(5px); }
        .nav-links a:hover { background: rgba(255,255,255,0.25); transform: translateY(-1px); }

        .chat-container { display: flex; flex: 1; height: calc(100vh - 68px); overflow: hidden; position: relative; }

        /* 📱 LEFT SIDEBAR CUSTOMER LIST */
        .sidebar { width: 350px; background: white; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; flex-shrink: 0; transition: transform 0.25s ease; }
        .sidebar-header { padding: 20px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
        .sidebar-header h2 { font-family: 'Montserrat', sans-serif; font-size: 18px; color: #023e8a; margin-bottom: 14px; font-weight: 800; }

        .search-box { position: relative; }
        .search-box input { width: 100%; padding: 11px 15px 11px 38px; border: 1px solid #cbd5e1; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 13px; outline: none; transition: 0.2s; background: #ffffff; }
        .search-box input:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15); }
        .search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }

        .customer-list { overflow-y: auto; flex: 1; }
        .customer-item { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: 0.2s; position: relative; }
        .customer-item:hover, .customer-item.active { background: #e0f2fe; }

        .avatar { width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg, #0284c7, #023e8a); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; flex-shrink: 0; box-shadow: 0 3px 10px rgba(2, 132, 199, 0.25); font-family: 'Montserrat', sans-serif; }
        .cust-details { flex: 1; min-width: 0; }
        .cust-details h4 { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cust-details p { font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .unread-badge { background: #ef4444; color: white; border-radius: 50%; padding: 2px 8px; font-size: 11px; font-weight: 800; position: absolute; right: 18px; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.35); }

        /* 💬 MAIN CHAT AREA */
        .chat-main { flex: 1; display: flex; flex-direction: column; background: #f8fafc; width: 100%; }
        .chat-header { padding: 16px 24px; background: white; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        .chat-header h3 { font-family: 'Montserrat', sans-serif; color: #023e8a; font-size: 17px; font-weight: 800; }
        .online-dot { width: 10px; height: 10px; background: #22c55e; border-radius: 50%; border: 2px solid white; display: inline-block; }

        .back-to-list-btn { display: none; background: #f1f5f9; border: none; padding: 8px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #0284c7; cursor: pointer; }

        .chat-messages { flex: 1; padding: 24px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; background: #f1f5f9; }

        /* 🎈 ENTERPRISE BUBBLE STYLING */
        .message-bubble { max-width: 72%; padding: 12px 18px; border-radius: 18px; font-size: 13.5px; line-height: 1.5; box-shadow: 0 3px 12px rgba(0,0,0,0.04); position: relative; }
        .message-bubble.customer { background: white; border: 1px solid #e2e8f0; align-self: flex-start; color: #0f172a; border-bottom-left-radius: 4px; }
        .message-bubble.admin { background: #0284c7; color: white; align-self: flex-end; border-bottom-right-radius: 4px; }
        
        .sender-tag { display: inline-flex; align-items: center; gap: 5px; font-size: 10.5px; font-weight: 800; margin-bottom: 5px; font-family: 'Montserrat', sans-serif; letter-spacing: 0.3px; padding: 3px 8px; border-radius: 12px; }
        .tag-admin { background: rgba(255,255,255,0.25); color: white; }
        .tag-frontdesk { background: rgba(255,255,255,0.25); color: white; }
        .tag-customer { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        .message-time { font-size: 9.5px; opacity: 0.8; margin-top: 5px; text-align: right; display: block; }
        .chat-img-bubble { max-width: 100%; max-height: 220px; border-radius: 12px; margin-top: 8px; object-fit: cover; cursor: pointer; border: 1px solid rgba(0,0,0,0.1); }

        .chat-input-area { padding: 14px 20px; background: white; border-top: 1px solid #e2e8f0; display: flex; align-items: center; gap: 12px; }
        .chat-input-area input[type="text"] { flex: 1; padding: 12px 18px; border: 1px solid #cbd5e1; border-radius: 30px; outline: none; font-family: 'Poppins', sans-serif; font-size: 13.5px; transition: 0.2s; }
        .chat-input-area input[type="text"]:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12); }
        .send-btn { background: linear-gradient(135deg, #0284c7, #023e8a); color: white; border: none; padding: 12px 26px; border-radius: 30px; font-weight: 800; cursor: pointer; transition: 0.2s; font-family: 'Montserrat', sans-serif; font-size: 13.5px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3); }
        .send-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(2, 132, 199, 0.4); }

        .empty-chat { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; text-align: center; padding: 20px; }
        .empty-chat div { font-size: 50px; margin-bottom: 12px; }

        /* 🔔 3-MINUTE FLOATING TOAST CARDS CONTAINER (BOTTOM RIGHT) */
        #chat-toast-container {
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

        .chat-toast-card-3min {
            pointer-events: auto;
            background: #ffffff;
            border-left: 6px solid #0284c7;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 12px 35px rgba(2, 132, 199, 0.25);
            border-top: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .chat-toast-card-3min:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(2, 132, 199, 0.35);
        }

        .toast-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .toast-title { font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 14px; color: #023e8a; display: flex; align-items: center; gap: 6px; }
        .toast-close-btn { background: #f1f5f9; border: none; color: #64748b; font-weight: bold; font-size: 14px; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .toast-body { font-size: 13px; color: #1e293b; line-height: 1.45; }
        .toast-sender { font-weight: 800; color: #0f172a; }
        .toast-action { margin-top: 10px; font-size: 12px; font-weight: 800; color: #0284c7; display: flex; align-items: center; gap: 4px; font-family: 'Montserrat', sans-serif; }
        .toast-timer-bar { position: absolute; bottom: 0; left: 0; height: 4px; background: #0284c7; border-bottom-left-radius: 16px; width: 100%; animation: shrinkBar 180s linear forwards; }

        @keyframes slideInRight { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shrinkBar { from { width: 100%; } to { width: 0%; } }

        @media (max-width: 768px) {
            nav { padding: 10px 15px; flex-direction: column; gap: 8px; text-align: center; }
            .brand { font-size: 15px; justify-content: center; }
            .brand img { width: 32px; height: 32px; }
            .nav-links { width: 100%; justify-content: center; gap: 8px; }
            .nav-links a { font-size: 11px; padding: 5px 12px; }
            .sidebar { width: 100%; position: absolute; inset: 0; z-index: 10; }
            .sidebar.hide-mobile { display: none; }
            .back-to-list-btn { display: inline-flex; align-items: center; gap: 4px; }
            .message-bubble { max-width: 85%; }
            #chat-toast-container { right: 5vw; left: 5vw; width: 90vw; }
        }
    </style>
</head>
<body>

<!-- 🔔 FLOATING 3-MINUTE CHAT TOAST CARDS CONTAINER -->
<div id="chat-toast-container"></div>

<nav>
    <div class="brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo"> Otirasor Admin &amp; Staff Live Support
    </div>
    <div class="nav-links">
        @if(auth()->user()->role === 'admin')
            <a href="/admin/dashboard">🏠 Dashboard</a>
        @else
            <a href="/employee/dashboard">🏠 Dashboard</a>
        @endif
        <a href="/admin/bookings">📋 Bookings</a>
    </div>
</nav>

<div class="chat-container">
    <div class="sidebar" id="admin-sidebar">
        <div class="sidebar-header">
            <h2>💬 Customer Messages</h2>
            <div class="search-box">
                <span class="search-icon">🔎</span>
                <input type="text" id="customerSearch" placeholder="Search name or email..." autocomplete="off" onkeyup="filterCustomers()">
            </div>
        </div>
        <div class="customer-list" id="customerList">
            @forelse($customers as $cust)
                <div class="customer-item" id="cust-item-{{ $cust->id }}" data-name="{{ strtolower($cust->name) }}" data-email="{{ strtolower($cust->email) }}" onclick="selectCustomer({{ $cust->id }}, '{{ addslashes($cust->name) }}', this)">
                    <div class="avatar">{{ strtoupper(substr($cust->name, 0, 1)) }}</div>
                    <div class="cust-details">
                        <h4>{{ $cust->name }}</h4>
                        <p>{{ $cust->email }}</p>
                    </div>
                    @if($cust->unread_count > 0)
                        <span class="unread-badge" id="badge-{{ $cust->id }}">{{ $cust->unread_count }}</span>
                    @endif
                </div>
            @empty
                <div style="padding: 30px; text-align: center; color: #94a3b8; font-size: 13px;">
                    No customers found.
                </div>
            @endforelse
            <div class="no-search-result" id="noSearchResult">No matching customers.</div>
        </div>
    </div>

    <div class="chat-main">
        <div id="no-selected" class="empty-chat">
            <div>💬</div>
            <h3>Select a customer to start chatting</h3>
            <p style="font-size: 13px; color: #94a3b8; margin-top: 5px;">Choose a guest from the left sidebar to view message history</p>
        </div>

        <div id="active-chat" style="display: none; flex-direction: column; height: 100%;">
            <div class="chat-header">
                <button type="button" class="back-to-list-btn" onclick="showSidebarMobile()">← Customers</button>
                <div class="avatar" id="header-avatar">G</div>
                <div>
                    <h3 id="header-name">Customer Name</h3>
                    <small style="color: #22c55e; font-size: 11px; font-weight: 600;"><span class="online-dot"></span> Active Conversation</small>
                </div>
            </div>

            <div class="chat-messages" id="message-container">
            </div>

            <form class="chat-input-area" id="reply-form" onsubmit="sendReply(event)">
                <label for="admin-chat-file" style="cursor: pointer; font-size: 22px; padding: 4px;" title="Attach photo">
                    📷
                </label>
                <input type="file" id="admin-chat-file" accept="image/*" style="display: none;" onchange="previewAdminFile(this)">

                <input type="text" id="reply-input" placeholder="Type your response..." autocomplete="off">
                <button type="submit" class="send-btn">Send ➔</button>
            </form>
            <div id="admin-file-preview" style="display: none; padding: 6px 20px; background: #e2e8f0; font-size: 11px; color: #334155; justify-content: space-between; align-items: center; border-top: 1px solid #cbd5e1;">
                <span id="admin-file-name"></span>
                <button type="button" onclick="clearAdminFile()" style="background: none; border: none; color: #ef4444; font-weight: bold; cursor: pointer;">Remove</button>
            </div>
        </div>
    </div>
</div>

<script>
    let activeUserId = null;
    let pollInterval = null;
    let selectedAdminFile = null;
    let knownMessageCount = 0;

    // Play Chime Audio Sound
    function playChatChime() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.type = 'sine';
            osc.frequency.setValueAtTime(659.25, ctx.currentTime); // E5
            osc.frequency.setValueAtTime(987.77, ctx.currentTime + 0.12); // B5

            gain.gain.setValueAtTime(0.25, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.5);

            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.5);
        } catch(e) {
            console.log('Audio error:', e);
        }
    }

    // Displays Floating 3-Minute Chat Toast Card (Bottom Right)
    function show3MinChatToast(senderName, textMessage, userId) {
        const container = document.getElementById('chat-toast-container');
        if (!container) return;

        const card = document.createElement('div');
        card.className = 'chat-toast-card-3min';
        
        card.innerHTML = `
            <div class="toast-header">
                <div class="toast-title">💬 New Live Chat Message!</div>
                <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.chat-toast-card-3min').remove();">✕</button>
            </div>
            <div class="toast-body">
                <span class="toast-sender">${senderName}</span>: "${textMessage || 'Attached a photo'}"
            </div>
            <div class="toast-action">
                <span>Click to open conversation</span> →
            </div>
            <div class="toast-timer-bar"></div>
        `;

        card.addEventListener('click', function() {
            const custItem = document.getElementById('cust-item-' + userId);
            if (custItem) custItem.click();
            card.remove();
        });

        container.appendChild(card);
        playChatChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000); // 3 Minutes
    }

    // Auto-Select Customer if opened via Direct Jump URL (e.g. ?user_id=14)
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const targetUserId = urlParams.get('user_id');

        if (targetUserId) {
            const targetItem = document.getElementById('cust-item-' + targetUserId);
            if (targetItem) {
                targetItem.click();
            }
        }
    });

    function filterCustomers() {
        const query = document.getElementById('customerSearch').value.toLowerCase();
        const customers = document.querySelectorAll('.customer-item');
        let visibleCount = 0;

        customers.forEach(cust => {
            const name = cust.getAttribute('data-name');
            const email = cust.getAttribute('data-email');

            if (name.includes(query) || email.includes(query)) {
                cust.style.display = 'flex';
                visibleCount++;
            } else {
                cust.style.display = 'none';
            }
        });

        const noResultMsg = document.getElementById('noSearchResult');
        if (visibleCount === 0 && customers.length > 0) {
            noResultMsg.style.display = 'block';
        } else {
            noResultMsg.style.display = 'none';
        }
    }

    function selectCustomer(userId, name, element) {
        activeUserId = userId;
        knownMessageCount = 0;

        document.querySelectorAll('.customer-item').forEach(el => el.classList.remove('active'));
        if (element) {
            element.classList.add('active');
            const badge = element.querySelector('.unread-badge');
            if (badge) badge.remove();
        }

        const sidebar = document.getElementById('admin-sidebar');
        if (sidebar && window.innerWidth <= 768) {
            sidebar.classList.add('hide-mobile');
        }

        document.getElementById('no-selected').style.display = 'none';
        const activeChat = document.getElementById('active-chat');
        activeChat.style.display = 'flex';

        document.getElementById('header-name').textContent = name;
        document.getElementById('header-avatar').textContent = name.charAt(0).toUpperCase();

        fetchMessages();

        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(fetchMessages, 3000);
    }

    function showSidebarMobile() {
        const sidebar = document.getElementById('admin-sidebar');
        if (sidebar) sidebar.classList.remove('hide-mobile');
    }

    function previewAdminFile(input) {
        if (input.files && input.files[0]) {
            selectedAdminFile = input.files[0];
            document.getElementById('admin-file-name').textContent = 'Attached: ' + selectedAdminFile.name;
            document.getElementById('admin-file-preview').style.display = 'flex';
        }
    }

    function clearAdminFile() {
        selectedAdminFile = null;
        document.getElementById('admin-chat-file').value = '';
        document.getElementById('admin-file-preview').style.display = 'none';
    }

    function fetchMessages() {
        if (!activeUserId) return;

        fetch(`/admin/chat/messages/${activeUserId}`)
            .then(res => res.json())
            .then(messages => {
                const container = document.getElementById('message-container');

                // Check for new customer messages to trigger 3-minute floating toast + chime
                if (knownMessageCount > 0 && messages.length > knownMessageCount) {
                    const latest = messages[messages.length - 1];
                    if (latest.sender_type === 'customer') {
                        const senderName = latest.sender ? latest.sender.name : 'Customer';
                        show3MinChatToast(senderName, latest.message, activeUserId);
                    }
                }

                knownMessageCount = messages.length;
                container.innerHTML = '';

                messages.forEach(msg => {
                    const bubble = document.createElement('div');
                    bubble.className = `message-bubble ${msg.sender_type}`;

                    let htmlContent = '';

                    // 🏷️ DISPLAY SENDER NAME & POSITION BADGE
                    if (msg.sender_type === 'admin') {
                        let isPrimaryAdmin = true;
                        let pos = 'Front Desk Staff';
                        let sName = 'Otirasor Support';

                        if (msg.sender) {
                            isPrimaryAdmin = msg.sender.role === 'admin';
                            pos = msg.sender.position || 'Front Desk Staff';
                            sName = msg.sender.name;
                        }

                        const badgeIcon = isPrimaryAdmin ? '👑 Admin' : ('JB ' + pos);
                        const tagClass = isPrimaryAdmin ? 'tag-admin' : 'tag-frontdesk';
                        htmlContent += `<span class="sender-tag ${tagClass}">${badgeIcon} (${sName})</span>`;
                    } else if (msg.sender_type === 'customer') {
                        const custName = msg.sender ? msg.sender.name : 'Customer';
                        htmlContent += `<span class="sender-tag tag-customer">👤 ${custName}</span>`;
                    }

                    if (msg.message) {
                        htmlContent += `<div>${msg.message}</div>`;
                    }
                    if (msg.image_path) {
                        htmlContent += `<a href="/storage/${msg.image_path}" target="_blank"><img src="/storage/${msg.image_path}" class="chat-img-bubble"></a>`;
                    }

                    const time = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    htmlContent += `<span class="message-time">${time}</span>`;

                    bubble.innerHTML = htmlContent;
                    container.appendChild(bubble);
                });

                container.scrollTop = container.scrollHeight;
            })
            .catch(err => console.log('Chat fetch error:', err));
    }

    function sendReply(e) {
        e.preventDefault();
        const input = document.getElementById('reply-input');
        const message = input.value.trim();

        if (!message && !selectedAdminFile) return;

        const formData = new FormData();
        formData.append('message', message);
        if (selectedAdminFile) {
            formData.append('image', selectedAdminFile);
        }

        fetch(`/admin/chat/send/${activeUserId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                input.value = '';
                clearAdminFile();
                fetchMessages();
            }
        });
    }
</script>

</body>
</html>