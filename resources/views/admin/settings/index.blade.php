<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Settings &amp; Branding - Otirasor Beach</title>
    @vite(['resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', Arial, sans-serif; background: #f4f6f8; color: #1f2937; min-height: 100vh; }
        
        nav { background: #023e8a; min-height: 76px; padding: 0 5%; display: flex; justify-content: space-between; align-items: center; gap: 20px; color: white; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12); position: sticky; top: 0; z-index: 100; }
        .nav-brand { display: flex; align-items: center; gap: 12px; }
        .nav-brand img { width: 48px; height: 48px; object-fit: contain; }
        .nav-title { display: flex; flex-direction: column; gap: 3px; }
        .nav-title strong { color: #ffffff; font-size: 18px; font-family: 'Montserrat', sans-serif; }
        .nav-title span { color: rgba(255,255,255,0.8); font-size: 12px; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        nav a { color: white; text-decoration: none; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; }
        nav a:hover { background: rgba(255, 255, 255, 0.13); }
        .logout-btn { background: none; border: none; color: white; padding: 9px 13px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .logout-btn:hover { background: rgba(255, 255, 255, 0.13); }

        .container { max-width: 850px; margin: 35px auto; padding: 0 20px 60px; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; background: #ffffff; color: #023e8a; border: 1px solid #cbd5e1; text-decoration: none; padding: 10px 18px; border-radius: 9px; margin-bottom: 25px; font-weight: bold; font-size: 14px; transition: 0.2s; box-shadow: 0 2px 6px rgba(0,0,0,0.03); }
        .back-btn:hover { background: #e0f2fe; }

        .card { background: white; border-radius: 18px; padding: 32px; box-shadow: 0 5px 20px rgba(0,0,0,0.04); border: 1px solid #e2e8f0; margin-bottom: 28px; }
        .card-header { border-bottom: 2px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 22px; }
        .card-title { color: #023e8a; font-size: 20px; font-weight: 800; font-family: 'Montserrat', sans-serif; display: flex; align-items: center; gap: 10px; }
        .card-subtitle { color: #64748b; font-size: 13px; margin-top: 4px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 20px; }
        .full-width { grid-column: 1 / -1; }
        
        label { display: block; font-weight: 700; color: #023e8a; font-size: 13px; margin-bottom: 6px; }
        input[type="text"], input[type="email"], textarea { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 9px; font-size: 14px; outline: none; transition: 0.2s; font-family: 'Poppins', sans-serif; }
        input:focus, textarea:focus { border-color: #023e8a; box-shadow: 0 0 0 3px rgba(2, 62, 138, 0.12); }

        .photo-card-box { background: #f0f7ff; border: 2px dashed #0077b6; border-radius: 16px; padding: 22px; text-align: center; margin-bottom: 10px; }
        
        .img-wrapper-frame { 
            position: relative; 
            display: inline-block; 
            margin: 10px auto; 
            max-width: 100%;
        }

        .img-wrapper-frame img { 
            display: block;
            max-width: 260px; 
            max-height: 150px; 
            object-fit: contain; 
            border-radius: 12px; 
            background: white; 
            padding: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.08); 
            border: 1px solid #cbd5e1; 
        }

        .bg-img-frame img {
            max-width: 100%;
            width: 420px;
            height: 160px;
            object-fit: cover;
        }

        .remove-logo-ekis {
            position: absolute;
            top: -12px;
            right: -12px;
            width: 32px;
            height: 32px;
            background: #ef4444;
            color: white;
            border: 2px solid white;
            border-radius: 50%;
            font-size: 15px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.45);
            transition: transform 0.2s, background 0.2s;
            z-index: 20;
            line-height: 1;
        }
        .remove-logo-ekis:hover {
            background: #dc2626;
            transform: scale(1.15);
        }

        .btn-upload-logo { display: inline-block; background: #023e8a; color: white; padding: 10px 22px; border-radius: 8px; font-weight: bold; font-size: 13px; cursor: pointer; transition: 0.2s; margin-top: 12px; border: none; font-family: 'Poppins', sans-serif; }
        .btn-upload-logo:hover { background: #0077b6; }

        .btn-card-save { background: #023e8a; color: white; border: none; padding: 12px 24px; border-radius: 9px; font-weight: bold; font-size: 14px; cursor: pointer; transition: 0.2s; font-family: 'Poppins', sans-serif; display: inline-flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px; width: 100%; box-shadow: 0 4px 12px rgba(2, 62, 138, 0.15); }
        .btn-card-save:hover { background: #0077b6; transform: translateY(-1px); }

        .success { background: #d4edda; color: #155724; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; border: 1px solid #f5c6cb; }

        @media (max-width: 650px) {
            nav { padding: 12px 15px; flex-direction: column; gap: 12px; text-align: center; }
            .nav-links { width: 100%; justify-content: center; flex-wrap: wrap; }
            .container { padding: 0 14px; }
            .card { padding: 22px; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">
        <img src="{{ !empty($settings['resort_logo'] ?? null) ? asset('storage/' . $settings['resort_logo']) : asset('images/otirasor-logo.png') }}" alt="Resort Logo">
        <div class="nav-title">
            <strong>{{ $settings['resort_name'] ?? 'Otirasor Beach and Resort' }}</strong>
            <span>{{ $settings['resort_tagline'] ?? 'Administration Portal' }}</span>
        </div>
    </div>

    <div class="nav-links">
        <a href="/admin/dashboard">🏠 Dashboard</a>
        <a href="/admin/management">⚙️ Management</a>
        <a href="/admin/notifications">🔔 Notifications</a>
        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <a href="/admin/management" class="back-btn">← Back to Management</a>

    @if(session('success'))
        <div class="success">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $e)
                <div>⚠️ {{ $e }}</div>
            @endforeach
        </div>
    @endif

    <!-- 📷 CARD 1: RESORT PHOTOS, LOGO & AUTH BACKGROUNDS -->
    <div class="card" style="border-top: 5px solid #0077b6;">
        <div class="card-header">
            <h2 class="card-title">📷 Resort Logo, Home &amp; Login Background Photos</h2>
            <p class="card-subtitle">Upload or change resort branding images. Click the red ✕ button on the top-right corner to reset.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section_name" value="Resort Photos">

            <div class="form-grid">
                <!-- LOGO UPLOADER BOX -->
                <div class="form-group full-width">
                    <label>Resort Logo Image</label>
                    <div class="photo-card-box">
                        <p style="font-size: 12px; color: #023e8a; margin-bottom: 8px; font-weight: bold;">Active Logo Image:</p>
                        
                        <div class="img-wrapper-frame" id="logoImgWrapper">
                            <button type="button" class="remove-logo-ekis" id="ekisLogoBtn" title="Reset Selected Logo" onclick="resetSelectedLogo()">✕</button>
                            <img id="logoPreviewImg" src="{{ !empty($settings['resort_logo'] ?? null) ? asset('storage/' . $settings['resort_logo']) : asset('images/otirasor-logo.png') }}" alt="Resort Logo">
                        </div>

                        <div>
                            <button type="button" class="btn-upload-logo" onclick="document.getElementById('resort_logo').click()">📷 Choose New Logo</button>
                            <input type="file" id="resort_logo" name="resort_logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" style="display: none;" onchange="previewSelectedLogo(this)">
                        </div>
                    </div>
                </div>

                <!-- HERO BACKGROUND UPLOADER BOX -->
                <div class="form-group">
                    <label>Home Page Hero Background Photo</label>
                    <div class="photo-card-box" style="background: #fdf4ff; border-color: #c084fc;">
                        <p style="font-size: 12px; color: #6b21a8; margin-bottom: 8px; font-weight: bold;">Active Home Background Photo:</p>
                        
                        <div class="img-wrapper-frame bg-img-frame" id="bgImgWrapper">
                            <button type="button" class="remove-logo-ekis" id="ekisBgBtn" title="Reset Selected Background" onclick="resetSelectedBg()">✕</button>
                            <img id="bgPreviewImg" src="{{ !empty($settings['resort_hero_bg'] ?? null) ? asset('storage/' . $settings['resort_hero_bg']) : asset('images/Home-hero.jpeg.jpg') }}" alt="Hero Background">
                        </div>

                        <div>
                            <button type="button" class="btn-upload-logo" style="background: #6b21a8;" onclick="document.getElementById('resort_hero_bg').click()">🖼️ Choose New Home Background</button>
                            <input type="file" id="resort_hero_bg" name="resort_hero_bg" accept="image/png,image/jpeg,image/webp" style="display: none;" onchange="previewSelectedBg(this)">
                        </div>
                    </div>
                </div>

                <!-- 🔐 LOGIN & REGISTER BACKGROUND UPLOADER BOX -->
                <div class="form-group">
                    <label>🔐 Login &amp; Register Portals Background Photo</label>
                    <div class="photo-card-box" style="background: #f0fdf4; border-color: #86efac;">
                        <p style="font-size: 12px; color: #166534; margin-bottom: 8px; font-weight: bold;">Active Login Screens Background Photo:</p>
                        
                        <div class="img-wrapper-frame bg-img-frame" id="authBgImgWrapper">
                            <button type="button" class="remove-logo-ekis" id="ekisAuthBgBtn" title="Reset Selected Login Background" onclick="resetSelectedAuthBg()">✕</button>
                            <img id="authBgPreviewImg" src="{{ !empty($settings['resort_auth_bg'] ?? null) ? asset('storage/' . $settings['resort_auth_bg']) : asset('images/Home-hero.jpeg.jpg') }}" alt="Login Portals Background">
                        </div>

                        <div>
                            <button type="button" class="btn-upload-logo" style="background: #166534;" onclick="document.getElementById('resort_auth_bg').click()">🔐 Choose New Login Background</button>
                            <input type="file" id="resort_auth_bg" name="resort_auth_bg" accept="image/png,image/jpeg,image/webp" style="display: none;" onchange="previewSelectedAuthBg(this)">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-card-save" style="background: #0077b6;">💾 Save Photo Changes</button>
        </form>
    </div>

    <!-- 📝 CARD 2: RESORT NAME, HEADLINES & STORIES -->
    <div class="card" style="border-top: 5px solid #023e8a;">
        <div class="card-header">
            <h2 class="card-title">📝 Resort Name, Headlines &amp; Descriptions</h2>
            <p class="card-subtitle">Manage resort titles, home page hero text, and About Us story without touching code.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <input type="hidden" name="section_name" value="Resort Headlines & Text">

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="resort_name">Resort Name</label>
                    <input type="text" id="resort_name" name="resort_name" value="{{ old('resort_name', $settings['resort_name'] ?? 'Otirasor Beach and Resort') }}" required placeholder="e.g. Otirasor Beach and Resort">
                </div>

                <div class="form-group full-width">
                    <label for="resort_headline">🏝️ Home Page Hero Headline</label>
                    <input type="text" id="resort_headline" name="resort_headline" value="{{ old('resort_headline', $settings['resort_headline'] ?? 'Where Waves Meet Paradise') }}" placeholder="e.g. Where Waves Meet Paradise">
                </div>

                <div class="form-group full-width">
                    <label for="resort_description">📝 Home Page Description / Subtitle</label>
                    <textarea id="resort_description" name="resort_description" rows="3" placeholder="e.g. Experience the ultimate beachfront getaway. Unwind, relax, and create unforgettable memories...">{{ old('resort_description', $settings['resort_description'] ?? '') }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="resort_about_story">ℹ️ About Us Page Story Text</label>
                    <textarea id="resort_about_story" name="resort_about_story" rows="4" placeholder="Enter resort story and description for the About Us page...">{{ old('resort_about_story', $settings['resort_about_story'] ?? '') }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="resort_tagline">Admin Subtitle / Tagline</label>
                    <input type="text" id="resort_tagline" name="resort_tagline" value="{{ old('resort_tagline', $settings['resort_tagline'] ?? 'Administration Portal') }}" placeholder="e.g. Administration Portal">
                </div>
            </div>

            <button type="submit" class="btn-card-save">💾 Save Text Changes</button>
        </form>
    </div>

    <!-- 📞 CARD 3: CONTACT INFORMATION & ADDRESS -->
    <div class="card" style="border-top: 5px solid #10b981;">
        <div class="card-header">
            <h2 class="card-title">📞 Resort Contact Numbers &amp; Address</h2>
            <p class="card-subtitle">Manage Globe &amp; Smart hotlines, email address, and physical address shown on the Contact page.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <input type="hidden" name="section_name" value="Contact Details">

            <div class="form-grid">
                <div class="form-group">
                    <label for="resort_phone">📱 Globe Hotline (Primary Number)</label>
                    <input type="text" id="resort_phone" name="resort_phone" value="{{ old('resort_phone', $settings['resort_phone'] ?? '09971154140') }}" placeholder="e.g. 09971154140">
                </div>

                <div class="form-group">
                    <label for="resort_phone_secondary">📱 Smart Hotline (Secondary Number)</label>
                    <input type="text" id="resort_phone_secondary" name="resort_phone_secondary" value="{{ old('resort_phone_secondary', $settings['resort_phone_secondary'] ?? '09089765318') }}" placeholder="e.g. 09089765318">
                </div>

                <div class="form-group full-width">
                    <label for="resort_email">Contact Email Address</label>
                    <input type="email" id="resort_email" name="resort_email" value="{{ old('resort_email', $settings['resort_email'] ?? 'info@otirasorbeach.com') }}" placeholder="e.g. info@otirasorbeach.com">
                </div>

                <div class="form-group full-width">
                    <label for="resort_address">Resort Address</label>
                    <input type="text" id="resort_address" name="resort_address" value="{{ old('resort_address', $settings['resort_address'] ?? 'Brgy. Talaban, Negros Occidental, Philippines') }}" placeholder="e.g. Brgy. Talaban, Negros Occidental, Philippines">
                </div>
            </div>

            <button type="submit" class="btn-card-save" style="background: #10b981;">💾 Save Contact Details</button>
        </form>
    </div>
</div>

<script>
    const defaultLogoUrl = "{{ !empty($settings['resort_logo'] ?? null) ? asset('storage/' . $settings['resort_logo']) : asset('images/otirasor-logo.png') }}";
    const defaultBgUrl = "{{ !empty($settings['resort_hero_bg'] ?? null) ? asset('storage/' . $settings['resort_hero_bg']) : asset('images/Home-hero.jpeg.jpg') }}";
    const defaultAuthBgUrl = "{{ !empty($settings['resort_auth_bg'] ?? null) ? asset('storage/' . $settings['resort_auth_bg']) : asset('images/Home-hero.jpeg.jpg') }}";

    function previewSelectedLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoPreviewImg').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function resetSelectedLogo() {
        const fileInput = document.getElementById('resort_logo');
        if (fileInput) fileInput.value = '';
        document.getElementById('logoPreviewImg').src = defaultLogoUrl;
    }

    function previewSelectedBg(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('bgPreviewImg').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function resetSelectedBg() {
        const fileInput = document.getElementById('resort_hero_bg');
        if (fileInput) fileInput.value = '';
        document.getElementById('bgPreviewImg').src = defaultBgUrl;
    }

    function previewSelectedAuthBg(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('authBgPreviewImg').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function resetSelectedAuthBg() {
        const fileInput = document.getElementById('resort_auth_bg');
        if (fileInput) fileInput.value = '';
        document.getElementById('authBgPreviewImg').src = defaultAuthBgUrl;
    }
</script>

</body>
</html>