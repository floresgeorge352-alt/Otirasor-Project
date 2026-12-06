<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Support Chat - Otirasor Admin</title>

    @vite(['resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f4f7fc; color: #1e293b; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }

        nav { background: #023e8a; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; flex-shrink: 0; }
        .brand { font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
        .brand img { width: 40px; height: 40px; border-radius: 50%; background: white; padding: 2px; }
        .nav-links { display: flex; align-items: center; gap: 10px; }
        .nav-links a { color: white; text-decoration: none; font-weight: 600; font-size: 13px; padding: 6px 12px; background: rgba(255,255,255,0.15); border-radius: 20px; transition: 0.2s; }
        .nav-links a:hover { background: rgba(255,255,255,0.25); }

        .chat-container { display: flex; flex: 1; height: calc(100vh - 70px); overflow: hidden; position: relative; }

        .sidebar { width: 340px; background: white; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; flex-shrink: 0; transition: transform 0.25s ease; }
        .sidebar-header { padding: 18px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
        .sidebar-header h2 { font-family: 'Montserrat', sans-serif; font-size: 17px; color: #023e8a; margin-bottom: 12px; }
        
        .search-box { position: relative; }
        .search-box input { width: 100%; padding: 10px 15px 10px 35px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Poppins', sans-serif; font-size: 13px; outline: none; transition: 0.2s; background: #ffffff; }
        .search-box input:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1); }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }

        .customer-list { overflow-y: auto; flex: 1; }
        .customer-item { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: 0.2s; position: relative; }
        .customer-item:hover, .customer-item.active { background: #e0f2fe; }

        .avatar { width: 44px; height: 44px; border-radius: 50%; background: #0284c7; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; flex-shrink: 0; }
        .cust-details h4 { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
        .cust-details p { font-size: 12px; color: #64748b; }

        .unread-badge { background: #ef4444; color: white; border-radius: 50%; padding: 2px 8px; font-size: 10px; font-weight: 800; position: absolute; right: 20px; }

        .chat-main { flex: 1; display: flex; flex-direction: column; background: #f8fafc; width: 100%; }
        .chat-header { padding: 16px 20px; background: white; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 12px; }
        .chat-header h3 { font-family: 'Montserrat', sans-serif; color: #023e8a; font-size: 16px; }

        .back-to-list-btn { display: none; background: #f1f5f9; border: none; padding: 8px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #0284c7; cursor: pointer; }

        .chat-messages { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; }
        
        .message-bubble { max-width: 75%; padding: 11px 16px; border-radius: 16px; font-size: 13.5px; line-height: 1.45; box-shadow: 0 2px 6px rgba(0,0,0,0.02); }
        .message-bubble.customer { background: white; border: 1px solid #e2e8f0; align-self: flex-start; color: #0f172a; border-bottom-left-radius: 3px; }
        .message-bubble.admin { background: #0284c7; color: white; align-self: flex-end; border-bottom-right-radius: 3px; }
        .message-time { font-size: 9.5px; opacity: 0.75; margin-top: 4px; text-align: right; display: block; }
        .chat-img-bubble { max-width: 100%; max-height: 180px; border-radius: 10px; margin-top: 6px; object-fit: cover; cursor: pointer; }

        .chat-input-area { padding: 12px 18px; background: white; border-top: 1px solid #e2e8f0; display: flex; align-items: center; gap: 10px; }
        .chat-input-area input[type="text"] { flex: 1; padding: 11px 16px; border: 1px solid #cbd5e1; border-radius: 25px; outline: none; font-family: 'Poppins', sans-serif; font-size: 13.5px; }
        .chat-input-area input[type="text"]:focus { border-color: #0284c7; }
        .send-btn { background: #0284c7; color: white; border: none; padding: 11px 22px; border-radius: 25px; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: 'Montserrat', sans-serif; }
        .send-btn:hover { background: #0369a1; }

        .empty-chat { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; text-align: center; padding: 20px; }
        .empty-chat div { font-size: 45px; margin-bottom: 10px; }
        
        .no-search-result { padding: 30px; text-align: center; color: #94a3b8; font-size: 13px; display: none; }

        /* RESPONSIVE MOBILE FIX FOR NAVBAR & CHAT SLIDER */
        @media (max-width: 768px) {
            nav {
                padding: 10px 15px;
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
            .brand {
                font-size: 15px;
                justify-content: center;
            }
            .brand img {
                width: 32px;
                height: 32px;
            }
            .nav-links {
                width: 100%;
                justify-content: center;
                gap: 8px;
            }
            .nav-links a {
                font-size: 11px;
                padding: 5px 12px;
            }
            .sidebar { width: 100%; position: absolute; inset: 0; z-index: 10; }
            .sidebar.hide-mobile { display: none; }
            .back-to-list-btn { display: inline-flex; align-items: center; gap: 4px; }
            .message-bubble { max-width: 85%; }
        }
    </style>
</head>
<body>

<nav>
    <div class="brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo"> Otirasor Admin Live Support
    </div>
    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>
        <a href="/admin/bookings">📋 Bookings</a>
    </div>
</nav>

<div class="chat-container">
    <!-- LEFT SIDEBAR -->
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

    <!-- MAIN CHAT AREA -->
    <div class="chat-main">
        <div id="no-selected" class="empty-chat">
            <div>💬</div>
            <h3>Select a customer to start chatting</h3>
        </div>

        <div id="active-chat" style="display: none; flex-direction: column; height: 100%;">
            <div class="chat-header">
                <!-- MOBILE BACK BUTTON -->
                <button type="button" class="back-to-list-btn" onclick="showSidebarMobile()">← Customers</button>
                <div class="avatar" id="header-avatar">G</div>
                <h3 id="header-name">Customer Name</h3>
            </div>

            <div class="chat-messages" id="message-container">
            </div>

            <form class="chat-input-area" id="reply-form" onsubmit="sendReply(event)">
                <label for="admin-chat-file" style="cursor: pointer; font-size: 22px; padding: 4px;" title="Attach photo">
                    📎
                </label>
                <input type="file" id="admin-chat-file" accept="image/*" style="display: none;" onchange="previewAdminFile(this)">

                <input type="text" id="reply-input" placeholder="Type your response..." autocomplete="off">
                <button type="submit" class="send-btn">Send 📤</button>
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

        document.querySelectorAll('.customer-item').forEach(el => el.classList.remove('active'));
        if (element) {
            element.classList.add('active');
            const badge = element.querySelector('.unread-badge');
            if (badge) badge.remove();
        }

        // Hide sidebar on mobile phones when customer is selected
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
                container.innerHTML = '';

                messages.forEach(msg => {
                    const bubble = document.createElement('div');
                    bubble.className = `message-bubble ${msg.sender_type}`;
                    
                    let htmlContent = '';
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