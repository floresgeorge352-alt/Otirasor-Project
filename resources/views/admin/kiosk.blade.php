<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Front Desk Kiosk Scanner - Otirasor Beach</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #023e8a, #0077b6);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #1e293b;
        }

        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: white;
            padding: 2px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            transition: 0.2s;
        }

        .nav-links a:hover { background: rgba(255, 255, 255, 0.35); }

        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .kiosk-card {
            background: white;
            width: 100%;
            max-width: 560px;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .kiosk-header h1 {
            font-family: 'Montserrat', sans-serif;
            color: #023e8a;
            font-size: 22px;
            margin-bottom: 4px;
        }

        .kiosk-header p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 20px;
        }

        #qr-reader {
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            border: 2px dashed #0284c7 !important;
            background: #f8fafc;
        }

        /* FIXES MIRROR / INVERTED CAMERA FEED & INCREASES FOCUS SHARPNESS */
        #qr-reader video {
            border-radius: 12px;
            transform: scaleX(1) !important; /* Un-mirror camera feed for easy alignment */
            object-fit: cover;
        }

        .scan-alert {
            display: none;
            margin-top: 20px;
            padding: 16px 20px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            animation: popIn 0.3s ease;
        }

        .scan-alert.success {
            background: #dcfce7;
            color: #166534;
            border: 2px solid #86efac;
        }

        .scan-alert.error {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #fca5a5;
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .instruction {
            margin-top: 15px;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>

<nav>
    <div class="brand">
        <img src="{{ asset('images/otirasor-logo.png') }}" alt="Logo">
        Otirasor Front Desk Attendance Station
    </div>
    <div class="nav-links">
        <a href="/admin/attendance">← Back to Attendance</a>
    </div>
</nav>

<div class="container">
    <div class="kiosk-card">
        <div class="kiosk-header">
            <h1>📷 Attendance QR Kiosk</h1>
            <p>Scan employee QR code to record Time In / Time Out</p>
        </div>

        <!-- HIGH SENSITIVITY CAMERA SCANNER BOX -->
        <div id="qr-reader"></div>

        <!-- SUCCESS / ERROR ALERT BANNER -->
        <div id="scan-alert" class="scan-alert"></div>

        <p class="instruction">Hold your QR code steady in front of the camera.</p>
    </div>
</div>

<script>
    let isProcessing = false;

    function playBeep(isSuccess) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.type = 'sine';
            osc.frequency.value = isSuccess ? 880 : 300;
            gain.gain.setValueAtTime(0.3, ctx.currentTime);

            osc.start();
            osc.stop(ctx.currentTime + (isSuccess ? 0.2 : 0.4));
        } catch(e) {
            console.log('Audio Context error:', e);
        }
    }

    function showAlert(message, isSuccess) {
        const alertBox = document.getElementById('scan-alert');
        alertBox.className = 'scan-alert ' + (isSuccess ? 'success' : 'error');
        alertBox.innerHTML = (isSuccess ? '✅ ' : '⚠️ ') + message;
        alertBox.style.display = 'block';

        playBeep(isSuccess);

        setTimeout(() => {
            alertBox.style.display = 'none';
            isProcessing = false;
        }, 3000);
    }

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return;
        isProcessing = true;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch("{{ route('admin.kiosk.scan') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify({ employee_id: decodedText })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const action = data.type === 'time_in' ? 'TIME IN' : 'TIME OUT';
                showAlert(`<strong>${data.employee_name}</strong> - ${action} Recorded at ${data.time}`, true);
            } else {
                showAlert(data.message, false);
            }
        })
        .catch(err => {
            console.error('Scan error:', err);
            showAlert('Server error processing scan.', false);
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        const html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader", 
            { 
                fps: 25, // High frame rate for instant detection
                qrbox: function(viewfinderWidth, viewfinderHeight) {
                    // Dynamic box size for easy focus
                    const minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
                    const qrboxSize = Math.floor(minEdgeSize * 0.75);
                    return { width: qrboxSize, height: qrboxSize };
                },
                videoConstraints: {
                    facingMode: "user",
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                }
            }, 
            /* verbose= */ false
        );
        html5QrcodeScanner.render(onScanSuccess);
    });
</script>

</body>
</html>