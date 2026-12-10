<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Bookings</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', Arial, sans-serif; background: #f4f6f8; color: #1f2937; overflow-x: hidden; }
        
        nav { background: #ffffff; border-bottom: 1px solid #e5e7eb; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; gap: 20px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03); position: sticky; top: 0; z-index: 100; }
        .nav-brand { display: flex; align-items: center; gap: 12px; }
        .nav-brand img { width: 48px; height: 48px; object-fit: contain; }
        .nav-title { display: flex; flex-direction: column; gap: 3px; }
        .nav-title strong { color: #023e8a; font-size: 18px; font-family: 'Montserrat', sans-serif; }
        .nav-title span { color: #6b7280; font-size: 12px; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        nav a { color: #374151; text-decoration: none; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s; position: relative; display: inline-flex; align-items: center; }
        nav a:hover { background: #eff6ff; color: #0077b6; }
        .notification-badge { background: #e63946; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; margin-left: 5px; display: inline-flex; align-items: center; justify-content: center; min-width: 18px; height: 18px; }
        .chat-badge { background: #0284c7; color: white; }
        .logout-btn { background: none; border: none; color: #374151; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .logout-btn:hover { background: #fff1f2; color: #c62828; }
        
        .container { max-width: 1240px; margin: 35px auto; padding: 0 20px 40px; }
        
        .page-header { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; margin-bottom: 18px; flex-wrap: wrap; }
        .page-header-left h1 { color: #023e8a; font-size: 30px; margin-bottom: 7px; font-family: 'Montserrat', sans-serif; }
        .page-header-left p { color: #6b7280; font-size: 14px; }
        .header-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .back-btn, .export-csv-btn, .export-pdf-btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 16px; border-radius: 99px; font-weight: 600; font-size: 14px; transition: 0.2s; text-decoration: none; }
        .back-btn { background: #ffffff; color: #0077b6; border: 1px solid #dbeafe; }
        .back-btn:hover { background: #eff6ff; }
        .export-csv-btn { background: #10b981; color: white; }
        .export-csv-btn:hover { background: #059669; }
        .export-pdf-btn { background: #ef4444; color: white; }
        .export-pdf-btn:hover { background: #dc2626; }

        .booking-filters { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 22px; padding: 5px 0; }
        .filter-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 15px; border-radius: 99px; border: 1px solid #e5e7eb; background: #ffffff; color: #374151; text-decoration: none; font-size: 13px; font-weight: 700; transition: 0.2s ease; }
        .filter-btn:hover { background: #f8fafc; border-color: #bfdbfe; color: #023e8a; }
        .filter-btn.active { background: #023e8a; color: #ffffff; border-color: #023e8a; }
        .pending-filter.active { background: #856404; }
        .resubmission-filter.active { background: #d97706; color: white; }
        .confirmed-filter.active { background: #2e7d32; }
        .checkedin-filter.active { background: #084298; }
        .rejected-filter.active { background: #c62828; }
        .cancelled-filter.active { background: #555b61; }
        .checkedout-filter.active { background: #8b5cf6; }
        .completed-filter.active { background: #059669; }
        .refundpending-filter.active { background: #ea580c; }
        .pendingcancellation-filter.active { background: #d97706; }

        .filter-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            margin-left: 4px;
            color: white;
            line-height: 1;
        }
        .bg-pending { background: #e63946; }
        .bg-pending-cancel { background: #d97706; }
        .bg-refund { background: #ea580c; }

        .booking-search { display: flex; align-items: center; gap: 12px; margin: 0 0 8px; padding: 12px 16px; background: #ffffff; border: 1px solid #dbe5ef; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); }
        .booking-search input { width: 100%; min-width: 0; padding: 4px 0; border: none; outline: none; background: transparent; color: #183b60; font-family: 'Poppins', sans-serif; font-size: 15px; }
        .search-count { margin: 0 0 14px; color: #718096; font-size: 13px; }

        .bookings-table-container { 
            background: #ffffff; 
            border-radius: 12px; 
            border: 1px solid #e5e7eb; 
            overflow-x: auto; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
            margin-bottom: 20px; 
        }

        .bookings-table-header { 
            display: grid; 
            grid-template-columns: 1.8fr 2.2fr 2fr 0.8fr 1.2fr 1.6fr 1.2fr; 
            min-width: 1080px;
            background: #f8fafc; 
            padding: 15px 20px; 
            font-size: 11px; 
            font-weight: 700; 
            color: #64748b; 
            text-transform: uppercase; 
            border-bottom: 1px solid #e5e7eb; 
        }
        
        .booking { display: contents; }
        
        .booking-summary { 
            display: grid; 
            grid-template-columns: 1.8fr 2.2fr 2fr 0.8fr 1.2fr 1.6fr 1.2fr; 
            min-width: 1080px;
            padding: 20px; 
            border-bottom: 1px solid #f1f5f9; 
            align-items: center; 
            transition: 0.2s; 
            cursor: pointer; 
        }
        .booking-summary:hover { background: #fafcff; }
        
        .guest-info { padding-right: 15px; overflow-wrap: break-word; }
        .guest-info h2 { color: #023e8a; font-size: 15px; font-weight: 700; margin-bottom: 4px; line-height: 1.3; }
        .booking-id { color: #9ca3af; font-size: 12px; font-weight: 600; }
        
        .summary-item { display: flex; flex-direction: column; padding-right: 12px; overflow-wrap: break-word; }
        .summary-label { display: none; }
        .summary-value { color: #1e293b; font-size: 13px; font-weight: 600; line-height: 1.3; }
        .summary-total { color: #0077b6; font-size: 14px; font-weight: 800; }
        
        .summary-status { display: flex; flex-direction: column; gap: 5px; align-items: flex-start; }
        
        .status { display: inline-block; font-weight: bold; padding: 4px 10px; border-radius: 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; white-space: nowrap; }
        .pending { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .confirmed { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .rejected { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .cancelled { background: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; }
        .checked-in { background: #cfe2ff; color: #084298; border: 1px solid #b6d4fe; }
        .checked-out { background: #e0cffc; color: #432874; border: 1px solid #d0bfff; }
        .completed { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .no-show { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        .refund-pending { background: #ffedd5; color: #9a3412; border: 1px solid #fed7aa; }
        .pending-cancellation { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .needs-resubmission { background: #ffedd5; color: #9a3412; border: 1px solid #fed7aa; }

        .booking-click-hint { display: inline-flex; align-items: center; justify-content: center; padding: 8px 15px; border: 1px solid #dbeafe; border-radius: 8px; color: #0077b6; font-size: 12px; font-weight: 600; background: #ffffff; }
        .booking-click-hint:hover { background: #eff6ff; }
        .booking-click-hint span { display: none; }

        .booking-details { 
            position: fixed; 
            top: 50%; 
            left: 50%; 
            transform: translate(-50%, -50%) scale(0.95); 
            width: 92%; 
            max-width: 880px; 
            max-height: 90vh; 
            background: #ffffff; 
            z-index: 9999; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3); 
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); 
            overflow-y: auto; 
            padding: 35px; 
            border-radius: 20px;
            opacity: 0;
            visibility: hidden;
            border: 1px solid #cbd5e1;
        }

        .booking.open .booking-details { 
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, -50%) scale(1);
        }
        
        .drawer-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9998; opacity: 0; visibility: hidden; transition: 0.3s; backdrop-filter: blur(4px); }
        .booking.open .drawer-overlay { opacity: 1; visibility: visible; }

        .drawer-close-btn { position: absolute; top: 20px; right: 20px; background: #f1f5f9; border: none; width: 38px; height: 38px; border-radius: 50%; font-size: 22px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #64748b; transition: 0.2s; z-index: 10000; font-weight: bold; }
        .drawer-close-btn:hover { background: #fee2e2; color: #ef4444; }
        
        .drawer-header { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #f1f5f9; }
        .drawer-header h2 { color: #023e8a; font-size: 24px; font-family: 'Montserrat', sans-serif; }
        .drawer-header p { color: #64748b; font-size: 14px; margin-top: 5px; }

        .detail-section { margin-bottom: 20px; padding: 22px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .detail-section h3 { grid-column: 1 / -1; color: #023e8a; font-size: 16px; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #cbd5e1; display: flex; align-items: center; gap: 8px; }
        .detail-row { display: flex; flex-direction: column; gap: 4px; padding: 5px 0; }
        .detail-row strong { color: #64748b; font-size: 12px; font-weight: 600; }
        .detail-row span { color: #1e293b; font-size: 14px; font-weight: 600; }
        .single-column { grid-template-columns: 1fr; }

        .accommodation-total, .facility-total, .grand-total { margin-top: 15px; padding: 16px 20px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; }
        .accommodation-total-label, .facility-total-label, .grand-total-label { font-weight: 700; color: #475569; font-size: 13px; text-transform: uppercase; }
        .accommodation-total-value, .facility-total-value { font-size: 17px; font-weight: 800; color: #334155; }
        .grand-total { background: #ecfdf5; border-color: #a7f3d0; }
        .grand-total-label { color: #065f46; }
        .grand-total-value { font-size: 24px; color: #059669; }

        .payment-status { display: inline-block; font-weight: bold; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
        .payment-for-verification { background: #fff3cd; color: #856404; }
        .payment-verified { background: #d4edda; color: #155724; }
        .payment-rejected { background: #f8d7da; color: #721c24; }
        .payment-not-applicable { background: #e2e3e5; color: #383d41; }

        .proof-preview {
            display: block;
            max-width: 280px;
            max-height: 220px;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            margin-top: 10px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .proof-preview:hover {
            transform: scale(1.03);
        }

        .view-proof-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 16px;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }
        .view-proof-btn:hover {
            background: #bae6fd;
        }

        .actions { margin-top: 20px; display: flex; flex-wrap: wrap; gap: 10px; }
        .actions form { display: inline; }
        .approve-btn, .approve-cancellation-btn, .approve-refund-btn, .reject-btn, .reject-cancellation-btn, .reject-refund-btn, .verify-payment-btn, .reject-payment-btn, .reopen-payment-btn, .confirm-reject-btn, .cancel-reject-btn, .checkin-btn, .checkout-btn, .complete-btn, .noshow-btn, .mark-cleaned-btn, .undo-verify-btn, .reject-senior-btn { padding: 12px 22px; border-radius: 99px; cursor: pointer; font-size: 13px; font-weight: 700; transition: all 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 8px; color: white; border: none; font-family: 'Poppins', sans-serif; text-decoration: none; }
        .approve-btn, .approve-cancellation-btn, .checkin-btn, .complete-btn, .approve-refund-btn { background: #10b981; }
        .approve-btn:hover, .approve-cancellation-btn:hover, .checkin-btn:hover, .complete-btn:hover, .approve-refund-btn:hover { background: #059669; }
        .reject-btn, .reject-cancellation-btn, .reject-refund-btn, .confirm-reject-btn { background: #ef4444; }
        .reject-btn:hover, .reject-cancellation-btn:hover, .reject-refund-btn:hover, .confirm-reject-btn:hover { background: #dc2626; }
        .verify-payment-btn, .checkout-btn { background: #3b82f6; }
        .verify-payment-btn:hover, .checkout-btn:hover { background: #2563eb; }
        .mark-cleaned-btn { background: #8b5cf6; }
        .mark-cleaned-btn:hover { background: #7c3aed; }
        .reject-payment-btn, .noshow-btn, .reject-senior-btn { background: #f97316; }
        .reject-payment-btn:hover, .noshow-btn:hover, .reject-senior-btn:hover { background: #ea580c; }
        .reject-senior-btn { padding: 8px 14px; font-size: 12px; }
        .reopen-payment-btn { background: #eab308; color: #1f2937; }
        .reopen-payment-btn:hover { background: #ca8a04; }
        .undo-verify-btn { background: #f59e0b; color: #1f2937; }
        .undo-verify-btn:hover { background: #d97706; }
        .cancel-reject-btn { background: #64748b; margin-left: 8px; }
        .cancel-reject-btn:hover { background: #475569; }

        .proof-badge { display: inline-block; font-weight: 700; padding: 3px 10px; border-radius: 20px; font-size: 11px; margin-left: 6px; }
        .proof-badge-rejected { background: #f8d7da; color: #721c24; }
        .proof-badge-resubmitted { background: #cfe2ff; color: #084298; }
        .senior-reject-reason { margin-top: 8px; padding: 10px 12px; background: #fff1f2; border: 1px solid #fecaca; border-radius: 8px; color: #991b1b; font-size: 13px; }
        .senior-reject-form textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Poppins', sans-serif; font-size: 13px; margin: 8px 0; }
        .proof-issue-note { align-self: center; color: #b45309; font-size: 12px; font-weight: 600; }

        .empty { background: white; padding: 50px 30px; border-radius: 16px; text-align: center; border: 1px dashed #cbd5e1; }
        .empty h2 { color: #334155; margin-bottom: 8px; }
        .empty p { color: #64748b; }

        .proof-modal { display: none; position: fixed; z-index: 99999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.85); justify-content: center; align-items: center; padding: 30px; backdrop-filter: blur(5px); }
        .proof-modal img { max-width: 90%; max-height: 90%; width: auto; height: auto; object-fit: contain; border-radius: 12px; }
        .proof-modal-close { position: absolute; top: 20px; right: 30px; color: white; font-size: 42px; font-weight: bold; cursor: pointer; line-height: 1; z-index: 100000; opacity: 0.7; transition: 0.2s; }
        .proof-modal-close:hover { opacity: 1; transform: scale(1.1); }
        
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 12px 18px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 12px 18px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
        .search-empty { display: none; }
        
        .receipt-info { margin-top: 15px; padding: 20px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; }
        .receipt-info h3 { color: #166534; margin-bottom: 12px; }
        .receipt-number { display: inline-block; background: #dcfce7; color: #14532d; font-weight: 800; padding: 6px 12px; border-radius: 20px; letter-spacing: 1px; }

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
            border-top: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .toast-card-3min:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(0, 119, 182, 0.35);
        }

        .toast-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .toast-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 14px;
            color: #023e8a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .toast-close-btn {
            background: #f1f5f9;
            border: none;
            color: #64748b;
            font-weight: bold;
            font-size: 14px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toast-body {
            font-size: 13px;
            color: #1e293b;
            line-height: 1.45;
        }

        .toast-guest-name {
            font-weight: 700;
            color: #0f172a;
        }

        .toast-action {
            margin-top: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #0077b6;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .toast-timer-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background: #0077b6;
            border-bottom-left-radius: 16px;
            width: 100%;
            animation: shrinkBar 180s linear forwards;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes shrinkBar {
            from { width: 100%; }
            to { width: 0%; }
        }

        @media (max-width: 850px) {
            nav {
                padding: 12px 15px;
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }
            .nav-brand {
                justify-content: center;
            }
            .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 8px 10px;
            }
            nav a, .logout-btn {
                font-size: 12px;
                padding: 6px 12px;
                background: #f1f5f9;
                border-radius: 20px;
            }
            .bookings-table-header { display: none; }
            .booking-summary { display: flex; flex-direction: column; align-items: flex-start; gap: 15px; min-width: 100%; }
            .summary-item { width: 100%; border-bottom: 1px dashed #e2e8f0; padding-bottom: 8px; }
            .summary-label { display: block; font-size: 11px; color: #64748b; margin-bottom: 4px; }
            .summary-status { flex-direction: row; flex-wrap: wrap; }
            .booking-click-hint { width: 100%; text-align: center; }
            .detail-section { grid-template-columns: 1fr; }
            .booking-details { width: 95%; max-width: 100%; padding: 20px; }
            #floating-toast-container { right: 5vw; left: 5vw; width: 90vw; }
        }
    </style>
</head>

<body>

<div id="floating-toast-container"></div>

@php
    $unreadChatCount = \App\Models\Message::where('sender_type', 'customer')
        ->where('is_read', false)
        ->count();
@endphp

<nav>
    <div class="nav-brand">
        <img src="{{ asset('images/otirasor-logo.png') }}?v={{ filemtime(public_path('images/otirasor-logo.png')) }}" alt="Otirasor Beach and Resort Logo">
        <div class="nav-title">
            <strong>Otirasor Beach and Resort</strong>
            <span>Administration Portal</span>
        </div>
    </div>

    <div class="nav-links">
        @if(auth()->user()->role === 'admin')
            <a href="/admin/dashboard">🏠 Dashboard</a>
        @else
            <a href="/employee/dashboard">🏠 Dashboard</a>
        @endif
        
        <!-- 💬 LIVE CHAT WITH DYNAMIC UNREAD MESSAGE BADGE -->
        <a href="{{ route('admin.chat.index') }}" id="admin-nav-chat-link">
            💬 Live Chat
            <span class="notification-badge chat-badge" id="admin-chat-unread-badge" style="display: {{ $unreadChatCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $unreadChatCount }}
            </span>
        </a>

        <a href="/admin/bookings">
            📋 Bookings
            @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
            @endif
        </a>
        <a href="/admin/notifications">
            🔔 Notifications
            @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
            @endif
        </a>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</nav>

@php
    $countPending = \App\Models\Booking::where('status', 'Pending')->count();
    $countPendingCancel = \App\Models\Booking::where('status', 'Pending Cancellation')->count();
    $countRefundPending = \App\Models\Booking::where('refund_status', 'Pending')->count();
    
    $countResubmissionNeeded = \App\Models\Booking::where('status', 'Pending')
        ->where(function ($q) {
            $q->where('payment_status', 'Rejected')
              ->orWhere('senior_pwd_status', 'Rejected')
              ->orWhereJsonContains('senior_pwd_others', ['status' => 'Rejected']);
        })->count();
@endphp

<div class="container">

    <div class="page-header">
        <div class="page-header-left">
            <h1>
                @if($month)
                    📅 {{ date('F', mktime(0, 0, 0, $month, 1)) }} Bookings
                @elseif($filter == 'pending')
                    ⏳ Pending Bookings
                @elseif($filter == 'resubmission_needed')
                    ⚠️ Bookings Needing Proof Resubmission
                @elseif($filter == 'confirmed')
                    ✅ Confirmed Bookings
                @elseif($filter == 'checked_in')
                    🔑 Checked In Bookings
                @elseif($filter == 'checked_out')
                    🚪 Checked Out Bookings
                @elseif($filter == 'completed')
                    🏁 Completed Bookings
                @elseif($filter == 'rejected')
                    ❌ Rejected Bookings
                @elseif($filter == 'cancelled')
                    🚫 Cancelled Bookings
                @elseif($filter == 'refund_pending')
                    💸 Pending Refunds
                @elseif($filter == 'pending_cancellation')
                    ⏳ Pending Cancellations
                @else
                    📋 All Bookings
                @endif
            </h1>
            <p>Click a booking row to view complete details.</p>
        </div>

        <div class="header-actions">
            <!-- 📊 CLEAN EXPORT BUTTON -->
            <a href="{{ route('admin.bookings.export-csv') }}" class="export-csv-btn">📊 Export Excel</a>
            <a href="{{ route('admin.bookings.export-pdf') }}" class="export-pdf-btn">📄 Export PDF</a>
            <a href="/admin/management" class="back-btn">← Back to Management</a>
        </div>
    </div>

    <div class="booking-filters">
        <a href="/admin/bookings" class="filter-btn {{ ($filter == 'all' && !$month) ? 'active' : '' }}">📋 All</a>
        
        <a href="/admin/bookings?filter=pending" class="filter-btn pending-filter {{ $filter == 'pending' ? 'active' : '' }}">
            ⏳ Pending
            @if($countPending > 0)
                <span class="filter-badge bg-pending">{{ $countPending }}</span>
            @endif
        </a>

        <a href="/admin/bookings?filter=resubmission_needed" class="filter-btn resubmission-filter {{ $filter == 'resubmission_needed' ? 'active' : '' }}">
            ⚠️ Needs Resubmission
            @if($countResubmissionNeeded > 0)
                <span class="filter-badge bg-pending-cancel">{{ $countResubmissionNeeded }}</span>
            @endif
        </a>
        
        <a href="/admin/bookings?filter=confirmed" class="filter-btn confirmed-filter {{ $filter == 'confirmed' ? 'active' : '' }}">✅ Confirmed</a>
        <a href="/admin/bookings?filter=checked_in" class="filter-btn checkedin-filter {{ $filter == 'checked_in' ? 'active' : '' }}">🔑 Checked In</a>
        <a href="/admin/bookings?filter=checked_out" class="filter-btn checkedout-filter {{ $filter == 'checked_out' ? 'active' : '' }}">🚪 Checked Out</a>
        <a href="/admin/bookings?filter=completed" class="filter-btn completed-filter {{ $filter == 'completed' ? 'active' : '' }}">🏁 Completed</a>
        <a href="/admin/bookings?filter=rejected" class="filter-btn rejected-filter {{ $filter == 'rejected' ? 'active' : '' }}">❌ Rejected</a>
        <a href="/admin/bookings?filter=cancelled" class="filter-btn cancelled-filter {{ $filter == 'cancelled' ? 'active' : '' }}">🚫 Cancelled</a>
        
        <a href="/admin/bookings?filter=pending_cancellation" class="filter-btn pendingcancellation-filter {{ $filter == 'pending_cancellation' ? 'active' : '' }}">
            ⏳ Pending Cancellation
            @if($countPendingCancel > 0)
                <span class="filter-badge bg-pending-cancel">{{ $countPendingCancel }}</span>
            @endif
        </a>
        
        <a href="/admin/bookings?filter=refund_pending" class="filter-btn refundpending-filter {{ $filter == 'refund_pending' ? 'active' : '' }}">
            💸 Refund Pending
            @if($countRefundPending > 0)
                <span class="filter-badge bg-refund">{{ $countRefundPending }}</span>
            @endif
        </a>
    </div>

    <div class="booking-search">
        <span class="search-icon" aria-hidden="true">🔎</span>
        <input type="search" id="bookingSearch" placeholder="Search guest name, booking ID, contact number, or room..." autocomplete="off" aria-label="Search bookings">
    </div>

    <p class="search-count" id="searchCount" aria-live="polite">Showing {{ $bookings->count() }} booking(s)</p>

    <div class="search-empty" id="searchEmpty" role="status">
        <strong>No matching bookings found.</strong>
        <p>Try another guest name, booking ID, contact number, or room.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($bookings->count() == 0)
        <div class="empty">
            <h2>No bookings found.</h2>
            <p>There are currently no bookings in this category.</p>
        </div>
    @else
        <div class="bookings-table-container">
            <div class="bookings-table-header">
                <div>Guest / ID</div>
                <div>Accommodation</div>
                <div>Check-in / Check-out</div>
                <div>Guests</div>
                <div>Total</div>
                <div>Status</div>
                <div>Details</div>
            </div>
        @foreach($bookings as $booking)

            @php
                $accommodationTotal = (float) ($booking->accommodation_total ?? 0);
                $facilityTotal = (float) ($booking->facility_total ?? 0);

                $entranceAdultRate = (float) ($booking->entrance_adult_rate ?? 20);
                $entranceChildRate = (float) ($booking->entrance_child_rate ?? 10);
                $swimmingAdultRate = (float) ($booking->swimming_adult_rate ?? 70);
                $swimmingChildRate = (float) ($booking->swimming_child_rate ?? 50);

                $entranceAdults = (int) ($booking->number_of_adults ?? 0);
                $entranceKids = (int) ($booking->number_of_kids ?? 0);
                $poolAdults = (int) ($booking->pool_adults ?? 0);
                $poolKids = (int) ($booking->pool_kids ?? 0);

                $entranceTotal = ($entranceAdults * $entranceAdultRate) + ($entranceKids * $entranceChildRate);
                $poolTotal = ($poolAdults * $swimmingAdultRate) + ($poolKids * $swimmingChildRate);

                $breakdown = $booking->breakdown;
                $subtotal = $breakdown['subtotal'];
                $seniorDisc = $breakdown['senior_benefit'];
                $discount = (float) ($booking->discount_amount ?? 0);
                $rewardDiscount = (float) ($booking->reward_discount ?? 0);
                $grandTotal = $breakdown['total'];

                $paymentRejected = $booking->payment_status === 'Rejected';
                $rejectedSeniorCount = collect($booking->senior_entries ?? [])
                    ->filter(fn($e) => ($e['status'] ?? null) === 'Rejected')
                    ->count();
                $hasProofIssue = $paymentRejected || $rejectedSeniorCount > 0;

                $cIn = $booking->check_in ? \Carbon\Carbon::parse($booking->check_in) : null;
                $cOut = $booking->check_out ? \Carbon\Carbon::parse($booking->check_out) : null;
                $stayNights = ($cIn && $cOut) ? max(1, $cIn->diffInDays($cOut)) : 1;
            @endphp

            <div class="booking" id="booking-{{ $booking->id }}" data-booking-id="{{ $booking->id }}">

                <div class="booking-summary" onclick="toggleBooking({{ $booking->id }})">
                    <div class="guest-info">
                        <h2>{{ $booking->guest_name }}</h2>
                        <span class="booking-id">Booking #{{ $booking->id }}</span>
                    </div>

                    <div class="summary-item">
                        <span class="summary-label">Accommodation</span>
                        <span class="summary-value">{{ $booking->accommodations }}</span>
                    </div>

                    <div class="summary-item">
                        <span class="summary-label">Check-in / Check-out</span>
                        <span class="summary-value">{{ $booking->check_in }} → {{ $booking->check_out }}</span>
                    </div>

                    <div class="summary-item">
                        <span class="summary-label">Guests</span>
                        <span class="summary-value">{{ $booking->number_of_guests }}</span>
                    </div>

                    <div class="summary-item">
                        <span class="summary-label">Total</span>
                        <span class="summary-total">₱{{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <div class="summary-status">
                        @if($booking->status == 'Pending')
                            <span class="status pending">Pending</span>
                        @elseif($booking->status == 'Confirmed')
                            <span class="status confirmed">Confirmed</span>
                        @elseif($booking->status == 'Checked In')
                            <span class="status checked-in">Checked In</span>
                        @elseif($booking->status == 'Checked Out')
                            <span class="status checked-out">Checked Out</span>
                        @elseif($booking->status == 'Completed')
                            <span class="status completed">Completed</span>
                        @elseif($booking->status == 'No Show')
                            <span class="status no-show">No Show</span>
                        @elseif($booking->status == 'Rejected')
                            <span class="status rejected">Rejected</span>
                        @elseif($booking->status == 'Cancelled')
                            <span class="status cancelled">Cancelled</span>
                        @elseif($booking->status == 'Pending Cancellation')
                            <span class="status pending-cancellation">Pending Cancellation</span>
                        @else
                            <span class="status">{{ $booking->status }}</span>
                        @endif

                        @if($booking->status == 'Pending' && $hasProofIssue)
                            <span class="status needs-resubmission">Needs Resubmission</span>
                        @endif

                        @if($booking->refund_status === 'Pending')
                            <span class="status refund-pending">Refund Pending</span>
                        @endif
                    </div>

                    <div>
                        <span class="booking-click-hint">View details <span>→</span></span>
                    </div>
                </div>

                <div class="drawer-overlay" onclick="toggleBooking({{ $booking->id }})"></div>

                {{-- 🏛️ CENTERED LARGE POPUP MODAL FOR RESERVATION DETAILS --}}
                <div class="booking-details">
                    <button class="drawer-close-btn" onclick="event.stopPropagation(); toggleBooking({{ $booking->id }})">&times;</button>
                    
                    <div class="drawer-header">
                        <h2>Reservation Details</h2>
                        <p>Booking Reference #{{ $booking->id }}</p>
                    </div>

                    <!-- 👤 GUEST INFORMATION WITH DIRECT LIVE CHAT BUTTON -->
                    <div class="detail-section">
                        <h3>👤 Guest Information</h3>
                        <div class="detail-row"><strong>Guest Name</strong><span>{{ $booking->guest_name }}</span></div>
                        <div class="detail-row"><strong>Contact Number</strong><span>{{ $booking->contact_number }}</span></div>
                        <div class="detail-row"><strong>Email Address</strong><span>{{ $booking->user->email ?? 'Not available' }}</span></div>
                        <div class="detail-row"><strong>Adults / Kids</strong><span>{{ $booking->number_of_adults }} Adults, {{ $booking->number_of_kids }} Kids</span></div>
                        
                        @if($booking->user_id)
                            <div class="detail-row single-column" style="margin-top: 10px;">
                                <a href="{{ route('admin.chat.index', ['user_id' => $booking->user_id]) }}" class="back-btn" style="background: #0077b6; color: white; border: none; text-align: center; justify-content: center; width: fit-content; padding: 10px 20px; font-weight: bold;" onclick="event.stopPropagation();">
                                    💬 Live Chat Guest
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- 📅 BOOKING & STAY INFORMATION (CHECK-IN AND CHECK-OUT SIDE BY SIDE) -->
                    <div class="detail-section">
                        <h3>📅 Booking &amp; Stay Information</h3>
                        <div class="detail-row"><strong>Check-in Date</strong><span>{{ $cIn ? $cIn->format('F d, Y') : $booking->check_in }}</span></div>
                        <div class="detail-row"><strong>Check-out Date</strong><span>{{ $cOut ? $cOut->format('F d, Y') : $booking->check_out }}</span></div>
                        <div class="detail-row"><strong>Accommodation</strong><span>{{ $booking->accommodations }}</span></div>
                        <div class="detail-row"><strong>Length of Stay</strong><span>{{ $stayNights }} {{ $stayNights === 1 ? 'Night' : 'Nights' }}</span></div>
                        <div class="detail-row"><strong>Date &amp; Time Booked</strong><span>{{ $booking->created_at ? $booking->created_at->format('M d, Y • h:i A') : '—' }}</span></div>
                        <div class="detail-row">
                            <strong>Booking Status</strong>
                            <span>
                                @if($booking->status == 'Pending')
                                    <span class="status pending">Pending</span>
                                @elseif($booking->status == 'Confirmed')
                                    <span class="status confirmed">Confirmed</span>
                                @elseif($booking->status == 'Checked In')
                                    <span class="status checked-in">Checked In</span>
                                @elseif($booking->status == 'Checked Out')
                                    <span class="status checked-out">Checked Out</span>
                                @elseif($booking->status == 'Completed')
                                    <span class="status completed">Completed</span>
                                @elseif($booking->status == 'No Show')
                                    <span class="status no-show">No Show</span>
                                @elseif($booking->status == 'Rejected')
                                    <span class="status rejected">Rejected</span>
                                @elseif($booking->status == 'Cancelled')
                                    <span class="status cancelled">Cancelled</span>
                                @elseif($booking->status == 'Pending Cancellation')
                                    <span class="status pending-cancellation">Pending Cancellation</span>
                                @else
                                    <span class="status">{{ $booking->status }}</span>
                                @endif

                                @if($booking->status == 'Pending' && $hasProofIssue)
                                    <span class="status needs-resubmission">Needs Resubmission</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    {{-- 🧓 SENIOR / PWD ID SECTION (lahat ng Senior/PWD) --}}
                    @if($booking->is_senior_pwd)
                        <div class="detail-section single-column" style="background: #f0fdf4; border-color: #bbf7d0;">
                            <h3 style="color: #166534;">🧓 Senior Citizen / PWD Verification</h3>
                            
                            <div class="detail-row">
                                <strong>Status</strong>
                                <span style="color: #166534; font-weight: bold;">
                                    Applied for 20% Statutory Discount
                                </span>
                            </div>

                            <div class="detail-row">
                                <strong>Number of Senior / PWD</strong>
                                <span>{{ $booking->senior_pwd_count }}</span>
                            </div>

                            @foreach($booking->senior_entries as $n => $entry)
                                @php
                                    $entryStatus = $entry['status'] ?? null;
                                @endphp
                                <div style="margin-top: 10px; padding-top: 12px; border-top: 1px dashed #bbf7d0;">
                                    <div class="detail-row">
                                        <strong>
                                            Senior / PWD #{{ $n + 1 }} ID Number
                                            @if($entryStatus === 'Rejected')
                                                <span class="proof-badge proof-badge-rejected">Rejected</span>
                                            @elseif($entryStatus === 'Resubmitted')
                                                <span class="proof-badge proof-badge-resubmitted">Resubmitted</span>
                                            @endif
                                        </strong>
                                        <span>{{ $entry['id'] ?? 'Not provided' }}</span>
                                    </div>

                                    @if(!empty($entry['proof']))
                                        <div style="margin-top: 10px;">
                                            <strong>Senior / PWD #{{ $n + 1 }} ID Photo Proof:</strong><br>
                                            <img src="{{ asset('storage/' . $entry['proof']) }}" 
                                                 alt="Senior/PWD #{{ $n + 1 }} ID Proof" 
                                                 onclick="event.stopPropagation(); openProofModal('{{ asset('storage/' . $entry['proof']) }}')" 
                                                 class="proof-preview">
                                            <br>
                                            <button type="button" class="view-proof-btn" 
                                                    onclick="event.stopPropagation(); openProofModal('{{ asset('storage/' . $entry['proof']) }}')">
                                                View Full ID Proof Image
                                            </button>
                                        </div>
                                    @else
                                        <div style="margin-top: 8px; color: #b91c1c; font-size: 13px; font-weight: 600;">No ID photo uploaded.</div>
                                    @endif

                                    @if($entryStatus === 'Rejected' && !empty($entry['rejection_reason']))
                                        <div class="senior-reject-reason">
                                            <strong>Rejection Reason:</strong> {{ $entry['rejection_reason'] }}
                                        </div>
                                    @endif

                                    @if($booking->status == 'Pending' && $entryStatus !== 'Rejected')
                                        <div onclick="event.stopPropagation()" style="margin-top: 10px;">
                                            <button type="button" class="reject-senior-btn" onclick="showSeniorReject({{ $booking->id }}, {{ $n }})">
                                                ✖ Reject ID #{{ $n + 1 }}
                                            </button>

                                            <div id="senior-reject-form-{{ $booking->id }}-{{ $n }}" class="senior-reject-form" style="display: none;">
                                                <form method="POST" action="/admin/bookings/{{ $booking->id }}/reject-senior-proof/{{ $n }}">
                                                    @csrf
                                                    <textarea name="rejection_reason" rows="2" placeholder="Reason (e.g. Blurry ID photo, ID number does not match)" required></textarea>
                                                    <button type="submit" class="confirm-reject-btn">Confirm Reject &amp; Notify Customer</button>
                                                    <button type="button" class="cancel-reject-btn" onclick="hideSeniorReject({{ $booking->id }}, {{ $n }})">Cancel</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="accommodation-total single-column">
                        <div class="accommodation-total-label">Accommodation Total</div>
                        <div class="accommodation-total-value">₱{{ number_format($accommodationTotal, 2) }}</div>
                    </div>

                    @if($facilityTotal > 0)
                        <div class="facility-details single-column">
                            <h3>🏖️ Beach / Swimming Pool Details</h3>

                            <div class="facility-row">
                                <span class="facility-row-label">Beach Entrance - Adults</span>
                                <span class="facility-row-value">
                                    {{ $entranceAdults }} × ₱{{ number_format($entranceAdultRate, 2) }}
                                    = ₱{{ number_format($entranceAdults * $entranceAdultRate, 2) }}
                                </span>
                            </div>

                            <div class="facility-row">
                                <span class="facility-row-label">Beach Entrance - Kids</span>
                                <span class="facility-row-value">
                                    {{ $entranceKids }} × ₱{{ number_format($entranceChildRate, 2) }}
                                    = ₱{{ number_format($entranceKids * $entranceChildRate, 2) }}
                                </span>
                            </div>

                            <div class="facility-row">
                                <span class="facility-row-label">Entrance Total</span>
                                <span class="facility-row-value">₱{{ number_format($entranceTotal, 2) }}</span>
                            </div>

                            @if($poolAdults > 0 || $poolKids > 0)
                                <div class="facility-row">
                                    <span class="facility-row-label">Swimming Pool - Adults</span>
                                    <span class="facility-row-value">
                                        {{ $poolAdults }} × ₱{{ number_format($swimmingAdultRate, 2) }}
                                        = ₱{{ number_format($poolAdults * $swimmingAdultRate, 2) }}
                                    </span>
                                </div>

                                <div class="facility-row">
                                    <span class="facility-row-label">Swimming Pool - Kids</span>
                                    <span class="facility-row-value">
                                        {{ $poolKids }} × ₱{{ number_format($swimmingChildRate, 2) }}
                                        = ₱{{ number_format($poolKids * $swimmingChildRate, 2) }}
                                    </span>
                                </div>

                                <div class="facility-row">
                                    <span class="facility-row-label">Swimming Pool Total</span>
                                    <span class="facility-row-value">₱{{ number_format($poolTotal, 2) }}</span>
                                </div>
                            @else
                                <div class="facility-row">
                                    <span class="facility-row-label">Swimming Pool</span>
                                    <span class="facility-row-value" style="color:#64748b;">Not Selected</span>
                                </div>
                            @endif
                        </div>

                        <div class="facility-total single-column">
                            <div class="facility-total-label">🏖️ Beach / Swimming Pool Total</div>
                            <div class="facility-total-value">₱{{ number_format($facilityTotal, 2) }}</div>
                        </div>
                    @else
                        <div class="facility-not-selected single-column">
                            🏖️ <strong>Beach / Swimming Pool:</strong> Not Selected
                        </div>
                    @endif

                    @if($booking->is_senior_pwd)
                        <div class="facility-total single-column" style="background: #f0fdf4; border-color: #bbf7d0;">
                            <div class="facility-total-label" style="color: #166534;">🧓 Senior / PWD Discount (VAT-exempt + 20%)</div>
                            <div class="facility-total-value" style="color: #16a34a;">- ₱{{ number_format($seniorDisc, 2) }}</div>
                        </div>
                    @endif

                    @if($discount > 0)
                        <div class="facility-total single-column" style="background: #fef2f2; border-color: #fecaca;">
                            <div class="facility-total-label" style="color: #991b1b;">🎟️ Promo Discount ({{ $booking->promo_code }})</div>
                            <div class="facility-total-value" style="color: #dc2626;">- ₱{{ number_format($discount, 2) }}</div>
                        </div>
                    @endif

                    @if($rewardDiscount > 0)
                        <div class="facility-total single-column" style="background: #f3e8ff; border-color: #d8b4fe;">
                            <div class="facility-total-label" style="color: #6b21a8;">🎁 Rewards Discount ({{ number_format($booking->reward_points_used) }} points)</div>
                            <div class="facility-total-value" style="color: #8b5cf6;">- ₱{{ number_format($rewardDiscount, 2) }}</div>
                        </div>
                    @endif

                    <div class="grand-total single-column">
                        <div class="grand-total-label">Grand Total</div>
                        <div class="grand-total-value">₱{{ number_format($grandTotal, 2) }}</div>
                    </div>

                    <div class="detail-section single-column">
                        <h3>💳 Payment Information</h3>
                        <div class="detail-row"><strong>Payment Method</strong><span>{{ $booking->payment_method }}</span></div>

                        @if($booking->payment_method == 'GCash')
                            <div class="detail-row"><strong>GCash Reference</strong><span>{{ $booking->gcash_reference }}</span></div>

                            <div class="detail-row">
                                <strong>Payment Status</strong>
                                <span>
                                    @if($booking->payment_status == 'For Verification')
                                        <span class="payment-status payment-for-verification">For Verification</span>
                                    @elseif($booking->payment_status == 'Verified')
                                        <span class="payment-status payment-verified">Verified</span>
                                    @elseif($booking->payment_status == 'Rejected')
                                        <span class="payment-status payment-rejected">Rejected</span>
                                    @else
                                        <span class="payment-status payment-not-applicable">{{ $booking->payment_status }}</span>
                                    @endif
                                </span>
                            </div>
                        @endif
                    </div>

                    @if($booking->payment_method == 'GCash')
                        @if($booking->gcash_proof)
                            <div class="gcash-proof single-column">
                                <h3>📷 GCash Payment Proof</h3>
                                <p>Click the image below to view the full payment proof.</p>
                                <img src="{{ asset('storage/' . $booking->gcash_proof) }}" alt="GCash payment proof" class="proof-preview" onclick="event.stopPropagation(); openProofModal('{{ asset('storage/' . $booking->gcash_proof) }}')">
                                <button type="button" class="view-proof-btn" onclick="event.stopPropagation(); openProofModal('{{ asset('storage/' . $booking->gcash_proof) }}')">View Full Proof Image</button>
                            </div>
                        @else
                            <div class="gcash-proof single-column">
                                <h3>📷 GCash Payment Proof</h3>
                                <p>No GCash payment proof was uploaded.</p>
                            </div>
                        @endif

                        @if($booking->payment_status == 'Rejected' && $booking->payment_rejection_reason)
                            <div class="payment-rejection-reason" style="margin-top: 15px; padding: 12px; background: #fff1f2; border: 1px solid #fecaca; border-radius: 8px; color: #991b1b;">
                                <strong>Payment Rejection Reason:</strong>
                                <p>{{ $booking->payment_rejection_reason }}</p>
                            </div>
                        @endif

                        <!-- 🛠️ DYNAMIC PAYMENT ACTIONS AREA (HANDLES VERIFY, UNDO, REJECT & RE-OPEN AJAX WITHOUT CLOSING MODAL) -->
                        <div class="payment-actions-container-{{ $booking->id }}">
                            @if($booking->payment_status == 'For Verification')
                                <div class="actions" onclick="event.stopPropagation()">
                                    <form method="POST" action="/admin/bookings/{{ $booking->id }}/verify-payment" class="ajax-payment-action">
                                        @csrf
                                        <button type="submit" class="verify-payment-btn">Verify Payment</button>
                                    </form>

                                    <form method="POST" action="/admin/bookings/{{ $booking->id }}/reject-payment" class="payment-rejection-form ajax-payment-action">
                                        @csrf
                                        <label for="payment-rejection-{{ $booking->id }}">Reason for Payment Rejection</label>
                                        <small>The customer will be notified and asked to resend a correct payment proof.</small>
                                        <textarea id="payment-rejection-{{ $booking->id }}" name="payment_rejection_reason" rows="3" placeholder="Example: The GCash reference number does not match the uploaded payment proof." required></textarea>
                                        <button type="submit" class="reject-payment-btn">Reject Payment Proof</button>
                                    </form>
                                </div>
                            @elseif($booking->payment_status == 'Verified' && $booking->status == 'Pending')
                                <div class="actions undo-verify-actions" onclick="event.stopPropagation()">
                                    <form method="POST" action="{{ route('admin.bookings.unverify-payment', $booking->id) }}" class="ajax-payment-action">
                                        @csrf
                                        <button type="submit" class="undo-verify-btn">↩️ Undo Verification</button>
                                    </form>
                                </div>
                            @elseif($booking->payment_status == 'Rejected')
                                <div class="actions" onclick="event.stopPropagation()">
                                    <form method="POST" action="{{ route('admin.bookings.reopen-payment', $booking->id) }}" class="ajax-payment-action">
                                        @csrf
                                        <button type="submit" class="reopen-payment-btn">🔄 Re-open Payment</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- 🧾 ELECTRONIC RECEIPT & INVOICE PRINT BUTTONS (OPTION B: STRICTLY VISIBLE ONLY AFTER CONFIRMED / APPROVED) -->
                    @if(in_array($booking->status, ['Confirmed', 'Checked In', 'Checked Out', 'Completed'], true))
                        <div class="receipt-info single-column">
                            <h3>🧾 Printable Official Documents</h3>
                            <p style="margin-bottom: 12px; color: #475569; font-size: 13px;">Official receipt and invoice documents generated upon confirmation.</p>
                            
                            <div class="actions" onclick="event.stopPropagation()" style="margin-top: 0;">
                                <a href="/my-bookings/{{ $booking->id }}/receipt" class="approve-btn" style="background: #10b981; color: white;" target="_blank">
                                    🧾 Print Electronic Receipt
                                </a>

                                <a href="/my-bookings/{{ $booking->id }}/invoice" class="approve-btn" style="background: #0284c7; color: white;" target="_blank">
                                    📄 Print Official Invoice
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($booking->status == 'Rejected' && $booking->rejection_reason)
                        <div class="rejection-reason single-column">
                            <strong>Booking Rejection Reason:</strong>
                            <p>{{ $booking->rejection_reason }}</p>
                        </div>
                    @endif

                    @if($booking->status == 'Pending Cancellation')
                        @php
                            $cancellationService = app(\App\Services\CancellationService::class);
                            $refundData = $cancellationService->computeRefund($booking);
                        @endphp

                        <div class="cancellation-request single-column" style="background: #fff7ed; border-color: #fed7aa;">
                            <h3 style="color: #c2410c;">Cancellation Request (Pending Approval)</h3>
                            <p><strong>Policy Applied:</strong> {{ $refundData['policy'] }}</p>
                            <p style="font-size: 16px; margin-top: 5px;">
                                <strong>Refund Amount:</strong>
                                <span style="color: #c2410c; font-weight: 800;">₱{{ number_format($refundData['amount'], 2) }}</span>
                                ({{ $refundData['percentage'] }}%)
                            </p>

                            <div class="actions" onclick="event.stopPropagation()" style="margin-top: 15px;">
                                <form method="POST" action="/admin/bookings/{{ $booking->id }}/approve-cancellation" onsubmit="return confirm('Approve this cancellation? The booking will be cancelled and ₱{{ number_format($refundData['amount'], 2) }} will be refunded.');">
                                    @csrf
                                    <button type="submit" class="approve-cancellation-btn">Approve Cancellation</button>
                                </form>

                                <form method="POST" action="/admin/bookings/{{ $booking->id }}/reject-cancellation" onsubmit="return confirm('Reject this cancellation? The booking will remain confirmed.');">
                                    @csrf
                                    <button type="submit" class="reject-cancellation-btn">Reject Cancellation</button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if($booking->refund_status === 'Pending')
                        <div class="refund-section single-column pending-refund">
                            <h3>⏳ Refund Request Pending</h3>
                            <p><strong>Customer Reason:</strong> {{ $booking->refund_request_reason }}</p>

                            <div class="refund-forms-wrapper" onclick="event.stopPropagation()" style="display: block; margin-top: 15px;">
                                <form method="POST" action="{{ route('admin.bookings.approve-refund', $booking->id) }}" enctype="multipart/form-data" style="background: #f0fdf4; padding: 15px; border-radius: 8px; border: 1px solid #bbf7d0; margin-bottom: 15px;">
                                    @csrf

                                    <label style="font-weight: bold; color: #166534; display: block; margin-bottom: 5px;">GCash Reference No. (Required)</label>
                                    <input type="text" name="refund_reference" placeholder="e.g. 1234567890123" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 10px;">

                                    <label style="font-weight: bold; color: #166534; display: block; margin-bottom: 5px;">Message to Customer (Optional)</label>
                                    <input type="text" name="refund_message" placeholder="e.g. Nai-send na po mga 9:30 PM." style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 10px;">

                                    <label style="font-weight: bold; color: #166534; display: block; margin-bottom: 5px;">Upload Refund Proof (Optional)</label>
                                    <input type="file" name="refund_proof" accept=".jpg,.jpeg,.png,.pdf" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 10px; background: white;">
                                    <small style="display: block; color: #64748b; margin-bottom: 10px;">Max: 5MB (JPG, PNG, or PDF)</small>

                                    <button type="submit" class="approve-refund-btn" style="width:100%;" onclick="return confirm('Approve and mark this refund as processed?')">Approve & Mark as Refunded</button>
                                </form>

                                <form method="POST" action="{{ route('admin.bookings.reject-refund', $booking->id) }}" style="background: #fef2f2; padding: 15px; border-radius: 8px; border: 1px solid #fecaca;">
                                    @csrf

                                    <label style="font-weight: bold; color: #991b1b; display: block; margin-bottom: 5px;">Reason for Rejection (Required)</label>
                                    <input type="text" name="refund_notes" placeholder="Explain why it's rejected..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 10px;">

                                    <button type="submit" class="reject-refund-btn" style="width:100%;" onclick="return confirm('Reject this refund?')">Reject Refund</button>
                                </form>
                            </div>
                        </div>
                    @elseif($booking->refund_status === 'Refunded')
                        <div class="refund-section single-column approved-refund">
                            <h3>✅ Refund Processed</h3>
                            <p><strong>Refunded At:</strong> {{ \Carbon\Carbon::parse($booking->refunded_at)->format('M d, Y h:i A') }}</p>
                            <p><strong>GCash Ref:</strong> {{ $booking->refund_reference }}</p>

                            @if($booking->refund_message)
                                <p><strong>Message to Customer:</strong> {{ $booking->refund_message }}</p>
                            @endif

                            @if($booking->refund_proof)
                                <p><strong>Proof of Refund:</strong> <a href="{{ asset('storage/' . $booking->refund_proof) }}" target="_blank" style="color: #166534; text-decoration: underline; font-weight: bold;">Click to view file</a></p>
                            @endif
                        </div>
                    @elseif($booking->refund_status === 'Rejected')
                        <div class="refund-section single-column rejected-refund">
                            <h3>❌ Refund Request Rejected</h3>
                            <p><strong>Reason:</strong> {{ $booking->refund_notes }}</p>
                        </div>
                    @endif

                    @if($booking->status == 'Cancelled' && $booking->payment_method == 'GCash' && $booking->refund_status !== 'Pending' && $booking->refund_status !== 'Refunded' && $booking->refund_status !== 'Rejected')
                        <div class="refund-section single-column pending-refund" style="margin-top: 20px; background: #f0fdf4; border: 1px solid #bbf7d0;">
                            <h3 style="color: #166534;">💰 GCash Refund Status</h3>

                            <form method="POST" action="/admin/bookings/{{ $booking->id }}/refund" onclick="event.stopPropagation()">
                                @csrf
                                <textarea name="refund_notes" placeholder="Enter GCash reference or refund notes..." style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 10px; font-family: 'Poppins', sans-serif; font-size: 14px;"></textarea>
                                <button type="submit" class="verify-payment-btn" style="background: #10b981;" onclick="return confirm('Mark this GCash payment as refunded?')">Mark as Refunded</button>
                            </form>
                        </div>
                    @endif

                    @if($booking->status == 'Pending')
                        <div class="actions" onclick="event.stopPropagation()">
                            @if($hasProofIssue)
                                <button type="button" class="approve-btn" disabled style="opacity: .5; cursor: not-allowed;">Approve</button>
                                <span class="proof-issue-note">Waiting for the customer to resend a correct proof.</span>
                            @else
                                <form method="POST" action="/admin/bookings/{{ $booking->id }}/approve">
                                    @csrf
                                    <button type="submit" class="approve-btn">Approve</button>
                                </form>
                            @endif

                            <button type="button" class="reject-btn" onclick="showRejectForm({{ $booking->id }})">Reject</button>

                            <div id="reject-form-{{ $booking->id }}" class="rejection-form" style="display: none; width: 100%;">
                                <form method="POST" action="/admin/bookings/{{ $booking->id }}/reject" style="display: block;">
                                    @csrf
                                    <textarea name="rejection_reason" placeholder="Enter the reason for rejecting this booking..." required></textarea>
                                    <br>
                                    <button type="submit" class="confirm-reject-btn">Confirm Rejection</button>
                                    <button type="button" class="cancel-reject-btn" onclick="hideRejectForm({{ $booking->id }})">Cancel</button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if($booking->status == 'Confirmed')
                        <div class="actions" onclick="event.stopPropagation()">
                            <form method="POST" action="{{ route('admin.bookings.checkIn', $booking) }}">
                                @csrf
                                <button type="submit" class="checkin-btn">✅ Check In</button>
                            </form>

                            <form method="POST" action="{{ route('admin.bookings.noShow', $booking) }}" onsubmit="return confirm('Mark this booking as No Show?')">
                                @csrf
                                <button type="submit" class="noshow-btn">⚠️ No Show</button>
                            </form>
                        </div>
                    @endif

                    @if($booking->status == 'Checked In')
                        <div class="actions" onclick="event.stopPropagation()">
                            <form method="POST" action="{{ route('admin.bookings.checkOut', $booking) }}">
                                @csrf
                                <button type="submit" class="checkout-btn">🚪 Check Out</button>
                            </form>
                        </div>
                    @endif

                    @if($booking->status == 'Checked Out')
                        <div class="actions" onclick="event.stopPropagation()">
                            <form method="POST" action="{{ route('admin.bookings.markCleaned', $booking) }}">
                                @csrf
                                <button type="submit" class="mark-cleaned-btn">✓ Mark as Cleaned</button>
                            </form>
                        </div>
                    @endif

                </div>
            </div>
        @endforeach
        </div>
    @endif
</div>

<div id="proofModal" class="proof-modal" onclick="closeProofModal()">
    <span class="proof-modal-close" onclick="closeProofModal()">&times;</span>
    <img id="proofModalImage" src="" alt="GCash Payment Proof" onclick="event.stopPropagation()">
</div>

<script>
    function toggleBooking(bookingId) {
        const booking = document.getElementById('booking-' + bookingId);
        if (booking) booking.classList.toggle('open');
    }

    function showRejectForm(bookingId) {
        const form = document.getElementById('reject-form-' + bookingId);
        if (form) form.style.display = 'block';
    }

    function hideRejectForm(bookingId) {
        const form = document.getElementById('reject-form-' + bookingId);
        if (form) form.style.display = 'none';
    }

    function showSeniorReject(bookingId, n) {
        const form = document.getElementById('senior-reject-form-' + bookingId + '-' + n);
        if (form) form.style.display = 'block';
    }

    function hideSeniorReject(bookingId, n) {
        const form = document.getElementById('senior-reject-form-' + bookingId + '-' + n);
        if (form) form.style.display = 'none';
    }

    function openProofModal(imageUrl) {
        document.getElementById('proofModalImage').src = imageUrl;
        document.getElementById('proofModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeProofModal() {
        document.getElementById('proofModal').style.display = 'none';
        document.getElementById('proofModalImage').src = '';
        document.body.style.overflow = '';
    }

    function initializeBookingSearch() {
        const searchInput = document.getElementById('bookingSearch');
        const searchCount = document.getElementById('searchCount');
        const searchEmpty = document.getElementById('searchEmpty');

        if (!searchInput || !searchCount || !searchEmpty) return;

        const bookingCards = Array.from(document.querySelectorAll('.booking'));

        function searchBookings() {
            const query = searchInput.value.trim().toLocaleLowerCase();
            const isBookingIdSearch = /^\d+$/.test(query);
            let visibleCount = 0;

            bookingCards.forEach(function (card) {
                const searchableText = (card.innerText || card.textContent || '').toLocaleLowerCase();
                const bookingId = card.dataset.bookingId || '';

                const matches = query === '' ||
                    (isBookingIdSearch ? bookingId === query : searchableText.includes(query));

                card.style.display = matches ? '' : 'none';

                if (matches) visibleCount++;
            });

            searchCount.textContent = 'Showing ' + visibleCount + ' booking(s)';
            searchEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        searchInput.addEventListener('input', searchBookings);
        searchBookings();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeBookingSearch);
    } else {
        initializeBookingSearch();
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') closeProofModal();
    });
</script>

<script>
    function playBookingChime() {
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

    function show3MinBookingToast(guestName, totalAmount, bookingId) {
        const container = document.getElementById('floating-toast-container');
        if (!container) return;

        const card = document.createElement('div');
        card.className = 'toast-card-3min';
        
        card.innerHTML = `
            <div class="toast-header">
                <div class="toast-title">🆕 New Booking Received!</div>
                <button type="button" class="toast-close-btn" onclick="event.stopPropagation(); this.closest('.toast-card-3min').remove();">✕</button>
            </div>
            <div class="toast-body">
                <span class="toast-guest-name">${guestName}</span> submitted a new booking request. Total: <strong>₱${Number(totalAmount).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})}</strong>
            </div>
            <div class="toast-action">
                <span>Click to view booking details</span> →
            </div>
            <div class="toast-timer-bar"></div>
        `;

        card.addEventListener('click', function() {
            window.location.href = `/admin/bookings?booking_id=${bookingId}`;
        });

        container.appendChild(card);
        playBookingChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000);
    }

    // 💬 REAL-TIME 3-MINUTE LIVE CHAT TOAST NOTIFICATION CARD FOR ADMIN/STAFF
    function show3MinAdminChatToast(senderName, textMessage, userId) {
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
                <span class="toast-guest-name">${senderName}</span>: "${textMessage || 'Sent an attachment'}"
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
        playBookingChime();

        setTimeout(() => {
            if (card && card.parentNode) {
                card.style.opacity = '0';
                card.style.transition = 'opacity 0.5s ease';
                setTimeout(() => card.remove(), 500);
            }
        }, 180000);
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.body.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !form.matches('.ajax-payment-action')) return;

            e.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            if (!button) return;

            const originalText = button.innerHTML;
            button.innerHTML = 'Processing...';
            button.disabled = true;

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            })
            .then(response => {
                if (!response.ok) throw new Error('Request failed: ' + response.status);
                return response.json();
            })
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Action failed.');
                }

                const bookingCard = form.closest('.booking');
                if (!bookingCard) return;

                const bookingId = bookingCard.dataset.bookingId;

                fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const newDoc = parser.parseFromString(html, 'text/html');

                    const newActionsContainer = newDoc.querySelector(`.payment-actions-container-${bookingId}`);
                    const currentActionsContainer = bookingCard.querySelector(`.payment-actions-container-${bookingId}`);

                    if (newActionsContainer && currentActionsContainer) {
                        currentActionsContainer.innerHTML = newActionsContainer.innerHTML;
                    }

                    const newStatusBadge = newDoc.querySelector(`#booking-${bookingId} .payment-status`);
                    const currentStatusBadge = bookingCard.querySelector('.payment-status');
                    if (newStatusBadge && currentStatusBadge) {
                        currentStatusBadge.className = newStatusBadge.className;
                        currentStatusBadge.textContent = newStatusBadge.textContent;
                    }
                });
            })
            .catch(error => {
                console.error('Error:', error);
                button.innerHTML = originalText;
                button.disabled = false;
                alert('Something went wrong: ' + error.message);
            });
        });

        if (!window.Echo) {
            console.warn('Echo is not loaded.');
            return;
        }

        const userId = {{ auth()->id() }};

        window.Echo.private('admin.bookings')
            .listen('BookingCreated', (e) => {
                console.log('New Booking received via Echo:', e);

                show3MinBookingToast(e.guest_name, e.total_amount, e.id);

                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            });

        window.Echo.private(`App.Models.User.${userId}`)
            .notification((notification) => {
                console.log('New Notification:', notification);

                if (notification.type === 'cancellation_requested') {
                    if (window.showToast) {
                        window.showToast('Cancellation Request!', notification.message, 'warning', notification.url);
                    }
                    setTimeout(() => window.location.reload(), 3000);
                }

                if (notification.type === 'refund_requested') {
                    if (window.showToast) {
                        window.showToast('Refund Request!', notification.message, 'warning', notification.url);
                    }
                    setTimeout(() => window.location.reload(), 3000);
                }
            });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let existingBookingIds = new Set(
            Array.from(document.querySelectorAll('.booking')).map(el => el.dataset.bookingId)
        );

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

                        show3MinAdminChatToast(senderName, text, userId);
                    }

                    knownUnreadChatCount = data ? data.unread_count : knownUnreadChatCount;

                    // Update navbar badge live
                    const badge = document.getElementById('admin-chat-unread-badge');
                    if (badge) {
                        badge.textContent = knownUnreadChatCount;
                        badge.style.display = knownUnreadChatCount > 0 ? 'inline-flex' : 'none';
                    }
                })
                .catch(err => console.log('Chat check error:', err));
        }

        setInterval(function () {
            // 🚀 LIVE CHAT UNREAD CHECK & 3-MINUTE FLOATING TOAST CARDS
            checkAdminChatLive();

            const isDrawerOpen = document.querySelector('.booking.open');
            const isModalOpen = document.getElementById('proofModal') && document.getElementById('proofModal').style.display === 'flex';

            if (isDrawerOpen || isModalOpen) {
                return;
            }

            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                const newBookingElements = Array.from(newDoc.querySelectorAll('.booking'));
                newBookingElements.forEach(el => {
                    const id = el.dataset.bookingId;
                    if (id && !existingBookingIds.has(id)) {
                        existingBookingIds.add(id);
                        const nameEl = el.querySelector('.guest-info h2');
                        const totalEl = el.querySelector('.summary-total');
                        const guestName = nameEl ? nameEl.textContent.trim() : 'New Guest';
                        const totalStr = totalEl ? totalEl.textContent.replace('₱', '').replace(/,/g, '').trim() : '0';
                        
                        show3MinBookingToast(guestName, parseFloat(totalStr) || 0, id);
                    }
                });

                const newContainer = newDoc.querySelector('.bookings-table-container') || newDoc.querySelector('.container');
                const currentContainer = document.querySelector('.bookings-table-container') || document.querySelector('.container');

                if (newContainer && currentContainer && newContainer.innerHTML !== currentContainer.innerHTML) {
                    currentContainer.innerHTML = newContainer.innerHTML;
                    if (typeof initializeBookingSearch === 'function') {
                        initializeBookingSearch();
                    }
                }

                const newFilters = newDoc.querySelector('.booking-filters');
                const currentFilters = document.querySelector('.booking-filters');
                if (newFilters && currentFilters && newFilters.innerHTML !== currentFilters.innerHTML) {
                    currentFilters.innerHTML = newFilters.innerHTML;
                }
            })
            .catch(err => console.log('Admin live sync error:', err));
        }, 3000);
    });
</script>

</body>
</html>