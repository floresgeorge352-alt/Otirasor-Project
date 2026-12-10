<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Otirasor Beach and Resort') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">

        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>

    </div>

    <!-- 🔔 GLOBAL REAL-TIME CUSTOMER NOTIFICATION & BADGE SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function syncLiveNotifications() {
                fetch('/notifications', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const newDoc = parser.parseFromString(html, 'text/html');

                    // 1. Live Update sa Notifications list (Kapag nasa /notifications page)
                    if (window.location.pathname.includes('/notifications')) {
                        const newContainer = newDoc.querySelector('.container');
                        const currentContainer = document.querySelector('.container');

                        if (newContainer && currentContainer && newContainer.innerHTML !== currentContainer.innerHTML) {
                            currentContainer.innerHTML = newContainer.innerHTML;
                        }
                    }

                    // 2. Live Update sa Red Badge Counter sa Navigation Bar sa lahat ng pages
                    const newBadge = newDoc.querySelector('.notification-badge');
                    const currentBadge = document.querySelector('.notification-badge');
                    const notifNavBtn = document.querySelector('a[href*="notifications"]');

                    if (newBadge && currentBadge) {
                        currentBadge.outerHTML = newBadge.outerHTML;
                    } else if (newBadge && !currentBadge && notifNavBtn) {
                        notifNavBtn.insertAdjacentHTML('beforeend', newBadge.outerHTML);
                    } else if (!newBadge && currentBadge) {
                        currentBadge.remove();
                    }
                })
                .catch(err => console.log('Live sync error:', err));
            }

            setInterval(syncLiveNotifications, 3000);
        });
    </script>

    {{-- 💬 FLOATING REAL-TIME CUSTOMER LIVE CHAT WIDGET & 3-MINUTE TOAST CARDS --}}
    <x-chat-widget />
</body>
</html>