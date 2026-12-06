@auth
    @if(auth()->user()->role === 'customer')
        <!-- FLOATING CHAT BUTTON -->
        <div id="customer-chat-btn" onclick="toggleCustomerChat()">
            <div style="position: relative; font-size: 20px;">
                💬
                <span id="cust-chat-dot"></span>
            </div>
            <span>Chat with Resort Support</span>
            <span id="cust-chat-count-badge">0</span>
        </div>

        <!-- FLOATING CHAT POPUP WINDOW -->
        <div id="customer-chat-box">
            
            <!-- HEADER -->
            <div class="chat-box-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 10px; height: 10px; background: #22c55e; border-radius: 50%; border: 1px solid white;"></div>
                    <div>
                        <strong style="font-family: 'Montserrat', sans-serif; font-size: 14px; display: block; line-height: 1.2;">Otirasor Resort Support</strong>
                        <small style="font-size: 10px; opacity: 0.85;">Admin is Online</small>
                    </div>
                </div>
                <button type="button" onclick="toggleCustomerChat()" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">✕</button>
            </div>

            <!-- MESSAGES CONTAINER -->
            <div id="cust-chat-messages">
            </div>

            <!-- FILE PREVIEW -->
            <div id="cust-file-preview">
                <span id="cust-file-name"></span>
                <button type="button" onclick="clearCustFile()" style="background: none; border: none; color: #ef4444; font-weight: bold; cursor: pointer;">Remove</button>
            </div>

            <!-- INPUT FORM -->
            <form onsubmit="sendCustMessage(event)" class="chat-box-form">
                <label for="cust-chat-file" style="cursor: pointer; font-size: 20px; padding: 4px;" title="Attach photo">
                    📎
                </label>
                <input type="file" id="cust-chat-file" accept="image/*" style="display: none;" onchange="previewCustFile(this)">
                
                <input type="text" id="cust-chat-input" placeholder="Type a message or attach photo..." autocomplete="off">
                
                <button type="submit">Send</button>
            </form>
        </div>

        <style>
            #customer-chat-btn {
                position: fixed; bottom: 20px; right: 20px; z-index: 9999;
                background: linear-gradient(135deg, #0284c7, #023e8a); color: white;
                padding: 12px 20px; border-radius: 50px; display: flex; align-items: center;
                gap: 10px; font-size: 13px; font-weight: 700; font-family: 'Montserrat', sans-serif;
                box-shadow: 0 8px 25px rgba(2, 132, 199, 0.45); cursor: pointer;
                transition: transform 0.2s ease, box-shadow 0.2s ease; border: 2px solid rgba(255,255,255,0.4);
            }
            #customer-chat-btn:hover {
                transform: translateY(-3px) scale(1.02);
                box-shadow: 0 12px 30px rgba(2, 132, 199, 0.6);
            }
            #cust-chat-dot {
                position: absolute; top: -2px; right: -2px; width: 10px; height: 10px;
                background: #22c55e; border-radius: 50%; border: 2px solid white;
            }
            #cust-chat-count-badge {
                background: #e63946; color: white; border-radius: 50%; width: 22px; height: 22px;
                font-size: 11px; font-weight: 800; display: none; align-items: center; justify-content: center; flex-shrink: 0;
            }

            #customer-chat-box {
                display: none; position: fixed; bottom: 85px; right: 20px; z-index: 9999;
                width: 360px; height: 460px; background: white; border-radius: 20px;
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.22); border: 1px solid #e2e8f0;
                flex-direction: column; overflow: hidden; animation: popUp 0.25s ease;
            }

            .chat-box-header {
                background: linear-gradient(135deg, #023e8a, #0077b6); color: white;
                padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;
            }

            #cust-chat-messages {
                flex: 1; padding: 14px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background: #f8fafc;
            }

            .chat-box-form {
                padding: 10px 14px; background: white; border-top: 1px solid #e2e8f0;
                display: flex; align-items: center; gap: 8px; flex-shrink: 0;
            }
            .chat-box-form input[type="text"] {
                flex: 1; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 25px;
                outline: none; font-size: 13px; font-family: 'Poppins', sans-serif;
            }
            .chat-box-form button[type="submit"] {
                background: #0284c7; color: white; border: none; padding: 10px 16px;
                border-radius: 25px; font-weight: bold; cursor: pointer; font-size: 13px; font-family: 'Montserrat', sans-serif;
            }

            #cust-file-preview {
                display: none; padding: 6px 14px; background: #f1f5f9; font-size: 11px; color: #475569;
                justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; flex-shrink: 0;
            }

            @keyframes popUp {
                from { opacity: 0; transform: translateY(15px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .chat-img-preview { max-width: 100%; max-height: 150px; border-radius: 10px; margin-top: 6px; object-fit: cover; cursor: pointer; }

            /* MOBILE RESPONSIVE STYLING */
            @media (max-width: 480px) {
                #customer-chat-box {
                    width: 92vw; height: 75vh; bottom: 75px; right: 4vw; left: 4vw; border-radius: 16px;
                }
                #customer-chat-btn span:nth-child(2) {
                    display: none; /* Itago ang mahabang text sa napakaliit na cellphone para hindi sumobra sa laki */
                }
                #customer-chat-btn {
                    padding: 12px; border-radius: 50%;
                }
            }
        </style>

        <script>
            let custChatOpen = false;
            let custPollInterval = null;
            let selectedCustFile = null;

            function toggleCustomerChat() {
                const chatBox = document.getElementById('customer-chat-box');
                custChatOpen = !custChatOpen;

                if (custChatOpen) {
                    chatBox.style.display = 'flex';
                    fetchCustMessages();
                    
                    const badge = document.getElementById('cust-chat-count-badge');
                    if (badge) badge.style.display = 'none';

                    if (!custPollInterval) custPollInterval = setInterval(fetchCustMessages, 3000);
                } else {
                    chatBox.style.display = 'none';
                    if (custPollInterval) {
                        clearInterval(custPollInterval);
                        custPollInterval = null;
                    }
                }
            }

            function previewCustFile(input) {
                if (input.files && input.files[0]) {
                    selectedCustFile = input.files[0];
                    document.getElementById('cust-file-name').textContent = 'Attached: ' + selectedCustFile.name;
                    document.getElementById('cust-file-preview').style.display = 'flex';
                }
            }

            function clearCustFile() {
                selectedCustFile = null;
                document.getElementById('cust-chat-file').value = '';
                document.getElementById('cust-file-preview').style.display = 'none';
            }

            function checkUnreadCount() {
                if (custChatOpen) return;

                fetch('/customer/chat/unread-count')
                    .then(res => res.json())
                    .then(data => {
                        const badge = document.getElementById('cust-chat-count-badge');
                        if (badge) {
                            if (data.unread_count > 0) {
                                badge.textContent = data.unread_count;
                                badge.style.display = 'flex';
                            } else {
                                badge.style.display = 'none';
                            }
                        }
                    })
                    .catch(err => console.log('Unread count check error:', err));
            }

            function fetchCustMessages() {
                fetch('/customer/chat/messages')
                    .then(res => res.json())
                    .then(messages => {
                        const container = document.getElementById('cust-chat-messages');
                        
                        const badge = document.getElementById('cust-chat-count-badge');
                        if (badge) badge.style.display = 'none';

                        if (!custChatOpen) return;

                        container.innerHTML = '';

                        if (messages.length === 0) {
                            container.innerHTML = `<div style="text-align: center; color: #64748b; font-size: 12px; margin-top: 40px; background: white; padding: 20px; border-radius: 14px; border: 1px solid #e2e8f0;">
                                👋 <strong>Hello {{ auth()->user()->name }}!</strong><br>
                                Need assistance with your reservation or resort amenities? Send a message or photo to our Resort Admin!
                            </div>`;
                            return;
                        }

                        messages.forEach(msg => {
                            const bubble = document.createElement('div');
                            const isMe = msg.sender_type === 'customer';
                            
                            bubble.style.cssText = `
                                max-width: 80%;
                                padding: 10px 14px;
                                border-radius: 14px;
                                font-size: 13px;
                                line-height: 1.45;
                                ${isMe ? 'background: #0284c7; color: white; align-self: flex-end; border-bottom-right-radius: 2px;' : 'background: white; border: 1px solid #e2e8f0; color: #0f172a; align-self: flex-start; border-bottom-left-radius: 2px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);'}
                            `;

                            let htmlContent = '';
                            if (msg.message) {
                                htmlContent += `<div>${msg.message}</div>`;
                            }
                            if (msg.image_path) {
                                htmlContent += `<a href="/storage/${msg.image_path}" target="_blank"><img src="/storage/${msg.image_path}" class="chat-img-preview"></a>`;
                            }

                            const time = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                            htmlContent += `<span style="font-size: 9px; opacity: 0.75; display: block; text-align: right; margin-top: 4px;">${time}</span>`;
                            
                            bubble.innerHTML = htmlContent;
                            container.appendChild(bubble);
                        });

                        container.scrollTop = container.scrollHeight;
                    });
            }

            function sendCustMessage(e) {
                e.preventDefault();
                const input = document.getElementById('cust-chat-input');
                const message = input.value.trim();

                if (!message && !selectedCustFile) return;

                const formData = new FormData();
                formData.append('message', message);
                if (selectedCustFile) {
                    formData.append('image', selectedCustFile);
                }

                fetch('/customer/chat/send', {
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
                        clearCustFile();
                        fetchCustMessages();
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                setInterval(checkUnreadCount, 3000);
                checkUnreadCount();
            });
        </script>
    @endif
@endauth