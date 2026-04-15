<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary:#6c47ff; --accent:#00e5c0;
        }

        [data-theme="dark"] {
            --bg:     #0a0a14;
            --card:   #12121f;
            --border: rgba(108,71,255,0.25);
            --text:   #e2e2f0;
            --muted:  #6b6b8a;
            --input:  rgba(255,255,255,0.04);
            --input-border: rgba(255,255,255,0.08);
            --placeholder: #3a3a55;
        }

        [data-theme="light"] {
            --bg:     #f0f2f8;
            --card:   #ffffff;
            --border: rgba(108,71,255,0.15);
            --text:   #1a1a2e;
            --muted:  #7a7a9a;
            --input:  #f5f5ff;
            --input-border: rgba(108,71,255,0.15);
            --placeholder: #bbbbd0;
        }

        *, *::before, *::after {
            margin:0; padding:0; box-sizing:border-box;
            transition: background-color 0.3s, border-color 0.3s, color 0.3s !important;
        }

        body {
            font-family:'DM Sans',sans-serif;
            background: var(--bg);
            min-height:100vh;
            display:flex; align-items:center; justify-content:center;
            overflow:hidden; position:relative;
        }

        body::before, body::after {
            content:''; position:fixed; border-radius:50%;
            filter:blur(80px); opacity:0.15;
            animation:floatOrb 8s ease-in-out infinite alternate;
            pointer-events:none;
        }
        body::before { width:500px;height:500px; background:var(--primary); top:-150px;left:-150px; }
        body::after  { width:400px;height:400px; background:var(--accent);  bottom:-100px;right:-100px; animation-delay:-4s; }

        @keyframes floatOrb {
            from { transform:translate(0,0) scale(1); }
            to   { transform:translate(40px,30px) scale(1.1); }
        }

        .grid-bg {
            position:fixed; inset:0;
            background-image:
                linear-gradient(rgba(108,71,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg,rgba(108,71,255,0.04) 1px, transparent 1px);
            background-size:40px 40px;
            pointer-events:none;
        }

        /* Theme toggle on login page */
        .login-theme-btn {
            position:fixed; top:20px; right:20px;
            width:42px; height:42px;
            background:var(--card);
            border:1px solid var(--border);
            border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; color:var(--muted); font-size:18px;
            z-index:100; box-shadow:0 4px 16px rgba(0,0,0,0.15);
        }
        .login-theme-btn:hover { color:var(--primary); border-color:var(--primary); }

        [data-theme="dark"]  .login-theme-btn .icon-sun  { display:block; }
        [data-theme="dark"]  .login-theme-btn .icon-moon { display:none;  }
        [data-theme="light"] .login-theme-btn .icon-sun  { display:none;  }
        [data-theme="light"] .login-theme-btn .icon-moon { display:block; }

        .login-wrapper {
            position:relative; z-index:10;
            width:100%; max-width:440px; padding:16px;
            animation:slideUp 0.7s cubic-bezier(0.16,1,0.3,1) both;
        }

        @keyframes slideUp {
            from { opacity:0; transform:translateY(40px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .login-card {
            background: var(--card);
            border:1px solid var(--border);
            border-radius:24px;
            padding:48px 40px;
            box-shadow:0 40px 80px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.05);
        }

        .logo-area { text-align:center; margin-bottom:36px; }

        .logo-icon {
            width:64px; height:64px;
            background:linear-gradient(135deg,var(--primary),var(--accent));
            border-radius:18px;
            display:inline-flex; align-items:center; justify-content:center;
            font-size:26px; color:#fff; margin-bottom:18px;
            box-shadow:0 8px 32px rgba(108,71,255,0.4);
            animation:pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%,100% { box-shadow:0 8px 32px rgba(108,71,255,0.4); }
            50%      { box-shadow:0 8px 48px rgba(108,71,255,0.7); }
        }

        .logo-area h1 {
            font-family:'Syne',sans-serif; font-size:26px; font-weight:800;
            color:var(--text); letter-spacing:-0.5px;
        }
        .logo-area p { color:var(--muted); font-size:14px; margin-top:4px; }

        .alert-error {
            background:rgba(255,80,80,0.1);
            border:1px solid rgba(255,80,80,0.3);
            border-radius:12px; padding:12px 16px;
            color:#ff8080; font-size:14px;
            margin-bottom:24px;
            display:flex; align-items:center; gap:8px;
        }

        .form-group { margin-bottom:20px; }

        .form-group label {
            display:block; color:var(--muted);
            font-size:12px; font-weight:500;
            letter-spacing:0.8px; text-transform:uppercase; margin-bottom:8px;
        }

        .input-wrap { position:relative; }

        .input-wrap i.field-icon {
            position:absolute; left:16px; top:50%;
            transform:translateY(-50%);
            color:var(--muted); font-size:16px;
        }

        .input-wrap input {
            width:100%;
            background:var(--input);
            border:1px solid var(--input-border);
            border-radius:12px;
            padding:14px 16px 14px 46px;
            color:var(--text);
            font-family:'DM Sans',sans-serif; font-size:15px; outline:none;
        }
        .input-wrap input:focus {
            border-color:var(--primary);
            background:rgba(108,71,255,0.08);
            box-shadow:0 0 0 3px rgba(108,71,255,0.15);
        }
        .input-wrap input:focus ~ i.field-icon { color:var(--primary); }
        .input-wrap input::placeholder { color:var(--placeholder); }

        .remember-row {
            display:flex; align-items:center; justify-content:space-between; margin-bottom:28px;
        }
        .remember-row label {
            display:flex; align-items:center; gap:8px;
            color:var(--muted); font-size:14px; cursor:pointer;
        }
        .remember-row input[type="checkbox"] { width:16px;height:16px; accent-color:var(--primary); }

        .btn-login {
            width:100%; padding:15px;
            background:linear-gradient(135deg,var(--primary),#8b6aff);
            border:none; border-radius:12px;
            color:#fff; font-family:'Syne',sans-serif;
            font-size:16px; font-weight:600;
            cursor:pointer;
            box-shadow:0 4px 24px rgba(108,71,255,0.4);
        }
        .btn-login:hover { transform:translateY(-2px); box-shadow:0 8px 32px rgba(108,71,255,0.55); }
        .btn-login:active { transform:translateY(0); }

        .divider { text-align:center; margin-top:28px; color:var(--muted); font-size:13px; }
        .divider span {
            background:linear-gradient(90deg,var(--primary),var(--accent));
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; font-weight:500;
        }
    </style>
</head>
<body>
<div class="grid-bg"></div>

{{-- Theme toggle button --}}
<button class="login-theme-btn" onclick="toggleLoginTheme()" title="Toggle Theme">
    <i class="bi bi-sun-fill icon-sun"></i>
    <i class="bi bi-moon-fill icon-moon"></i>
</button>

<div class="login-wrapper">
    <div class="login-card">

        <div class="logo-area">
            <div class="logo-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h1>Admin Portal</h1>
            <p>Sign in to your control panel</p>
        </div>

        @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <input type="email" name="email" placeholder="admin@example.com"
                           value="{{ old('email') }}" required autofocus>
                    <i class="bi bi-envelope-fill field-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" placeholder="••••••••" required>
                    <i class="bi bi-lock-fill field-icon"></i>
                </div>
            </div>

            <div class="remember-row">
                <label><input type="checkbox" name="remember"> Remember me</label>
            </div>

            <button type="submit" class="btn-login">
                Sign In &nbsp;<i class="bi bi-arrow-right-short"></i>
            </button>
        </form>

        <div class="divider">Secured by <span>AdminPanel v1.0</span></div>
    </div>
</div>

<script>
    const themeKey = 'adminTheme';
    const html     = document.documentElement;

    // Load saved theme
    html.setAttribute('data-theme', localStorage.getItem(themeKey) || 'dark');

    function toggleLoginTheme() {
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem(themeKey, next);
    }
</script>
</body>
</html>