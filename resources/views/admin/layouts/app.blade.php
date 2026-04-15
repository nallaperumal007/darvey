<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Dashboard') — AdminPanel</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --primary:    #6c47ff;
            --accent:     #00e5c0;
            --dark:       #0a0a14;
            --sidebar-bg: #0e0e1c;
            --card:       #12121f;
            --header-bg:  #0e0e1c;
            --border:     rgba(108,71,255,0.2);
            --text:       #e2e2f0;
            --muted:      #6b6b8a;
            --sidebar-w:  260px;
            --header-h:   64px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top:0; left:0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 1000;
            transition: transform 0.35s cubic-bezier(0.16,1,0.3,1);
        }
        .sidebar.collapsed { transform: translateX(calc(-1 * var(--sidebar-w))); }

        .sidebar-brand {
            height: var(--header-h);
            display: flex; align-items: center; gap: 12px;
            padding: 0 20px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .brand-icon {
            width:38px; height:38px;
            background: linear-gradient(135deg,var(--primary),var(--accent));
            border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            font-size:18px; color:#fff; flex-shrink:0;
            box-shadow: 0 4px 16px rgba(108,71,255,0.4);
        }

        .brand-text {
            font-family:'Syne',sans-serif;
            font-size:18px; font-weight:800; letter-spacing:-0.3px;
            color: var(--text);
        }

        .sidebar-section {
            padding: 20px 14px 8px;
            font-size:10px; font-weight:600;
            letter-spacing:1.2px; text-transform:uppercase;
            color: var(--muted);
        }

        .sidebar-nav { flex:1; overflow-y:auto; padding:8px 12px; }
        .sidebar-nav::-webkit-scrollbar { width:3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background:var(--border); border-radius:2px; }

        .nav-item {
            display:flex; align-items:center; gap:12px;
            padding:11px 14px; border-radius:10px;
            color:var(--muted); text-decoration:none;
            font-size:14px; font-weight:500;
            margin-bottom:2px; position:relative; overflow:hidden;
        }
        .nav-item i { font-size:17px; flex-shrink:0; }
        .nav-item:hover { background:rgba(108,71,255,0.1); color:var(--text); }
        .nav-item.active {
            background:linear-gradient(135deg,rgba(108,71,255,0.2),rgba(0,229,192,0.08));
            color:#fff;
            border:1px solid rgba(108,71,255,0.3);
        }
        .nav-item.active::before {
            content:''; position:absolute;
            left:0; top:20%; bottom:20%; width:3px;
            background:linear-gradient(var(--primary),var(--accent));
            border-radius:0 3px 3px 0;
        }
        .nav-badge {
            margin-left:auto;
            background:var(--primary); color:#fff;
            font-size:10px; font-weight:700;
            padding:2px 7px; border-radius:20px;
        }

        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); }

        .admin-profile {
            display:flex; align-items:center; gap:10px;
            padding:10px 12px; border-radius:10px;
            background:rgba(255,255,255,0.03);
            border:1px solid var(--border);
        }
        .avatar {
            width:36px; height:36px;
            background:linear-gradient(135deg,var(--primary),var(--accent));
            border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            font-size:14px; color:#fff;
            font-family:'Syne',sans-serif; font-weight:700; flex-shrink:0;
        }
        .profile-info { flex:1; min-width:0; }
        .profile-name { font-size:13px; font-weight:600; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .profile-role { font-size:11px; color:var(--muted); }

        /* HEADER */
        .main-header {
            position:fixed; top:0;
            left:var(--sidebar-w); right:0;
            height:var(--header-h);
            background:var(--header-bg);
            border-bottom:1px solid var(--border);
            display:flex; align-items:center;
            padding:0 24px; z-index:900; gap:14px;
            backdrop-filter:blur(12px);
            transition:left 0.35s cubic-bezier(0.16,1,0.3,1);
        }
        .main-header.expanded { left:0; }

        .hamburger {
            width:38px; height:38px;
            background:rgba(255,255,255,0.05);
            border:1px solid var(--border); border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; flex-shrink:0; color:var(--text); font-size:18px;
        }
        .hamburger:hover { background:rgba(108,71,255,0.15); border-color:var(--primary); color:var(--primary); }

        .breadcrumb-area { flex:1; }
        .page-title { font-family:'Syne',sans-serif; font-size:17px; font-weight:700; color:var(--text); }
        .breadcrumb-sub { font-size:12px; color:var(--muted); margin-top:1px; }

        .header-actions { display:flex; align-items:center; gap:10px; }

        .header-btn {
            width:38px; height:38px;
            background:rgba(255,255,255,0.04);
            border:1px solid var(--border); border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; color:var(--muted); font-size:16px;
            text-decoration:none; position:relative;
        }
        .header-btn:hover { background:rgba(108,71,255,0.12); color:var(--primary); border-color:var(--primary); }

        .notif-dot {
            position:absolute; top:8px; right:8px;
            width:7px; height:7px;
            background:var(--accent); border-radius:50%;
            border:1.5px solid var(--header-bg);
        }

        .logout-btn {
            display:flex; align-items:center; gap:8px;
            padding:8px 16px;
            background:rgba(255,80,80,0.08);
            border:1px solid rgba(255,80,80,0.2);
            border-radius:10px; color:#ff8080;
            font-size:13px; font-weight:500;
            cursor:pointer; text-decoration:none;
        }
        .logout-btn:hover { background:rgba(255,80,80,0.16); border-color:rgba(255,80,80,0.4); }

        /* MAIN */
        .main-content {
            margin-left:var(--sidebar-w);
            margin-top:var(--header-h);
            padding:28px;
            min-height:calc(100vh - var(--header-h));
            transition:margin-left 0.35s cubic-bezier(0.16,1,0.3,1);
        }
        .main-content.expanded { margin-left:0; }

        /* FOOTER */
        .main-footer {
            margin-left:var(--sidebar-w);
            border-top:1px solid var(--border);
            padding:18px 28px;
            display:flex; align-items:center; justify-content:space-between;
            font-size:13px; color:var(--muted);
            background:var(--sidebar-bg);
            transition:margin-left 0.35s cubic-bezier(0.16,1,0.3,1);
        }
        .main-footer.expanded { margin-left:0; }

        .footer-brand {
            font-family:'Syne',sans-serif; font-weight:700;
            background:linear-gradient(90deg,var(--primary),var(--accent));
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
        }

        .sidebar-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.5); z-index:999;
            backdrop-filter:blur(2px);
        }
        .sidebar-overlay.show { display:block; }

        @media(max-width:900px){
            .sidebar { transform:translateX(calc(-1 * var(--sidebar-w))); }
            .sidebar.open { transform:translateX(0); }
            .main-header { left:0 !important; }
            .main-content, .main-footer { margin-left:0 !important; }
        }
    </style>

    {{-- Theme styles --}}
    @include('admin.layouts.theme')
    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

@include('admin.layouts.sidebar')
@include('admin.layouts.header')

<main class="main-content" id="mainContent">
    @yield('content')
</main>

@include('admin.layouts.footer')

<script>
    // ── Sidebar toggle ──────────────────────────────
    let sidebarOpen = true;

    function toggleSidebar() {
        const sidebar  = document.getElementById('sidebar');
        const header   = document.getElementById('mainHeader');
        const content  = document.getElementById('mainContent');
        const footer   = document.getElementById('mainFooter');
        const overlay  = document.getElementById('sidebarOverlay');
        const isMobile = window.innerWidth <= 900;

        if (isMobile) {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        } else {
            sidebarOpen = !sidebarOpen;
            sidebar.classList.toggle('collapsed', !sidebarOpen);
            header.classList.toggle('expanded', !sidebarOpen);
            content.classList.toggle('expanded', !sidebarOpen);
            footer.classList.toggle('expanded', !sidebarOpen);
        }
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) {
            document.getElementById('sidebarOverlay').classList.remove('show');
            document.getElementById('sidebar').classList.remove('open');
        }
    });

    // ── Theme toggle ────────────────────────────────
    const html       = document.documentElement;
    const themeKey   = 'adminTheme';

    // Load saved theme
    const saved = localStorage.getItem(themeKey) || 'dark';
    html.setAttribute('data-theme', saved);

    function toggleTheme() {
        const current = html.getAttribute('data-theme');
        const next    = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem(themeKey, next);
    }
</script>
@stack('scripts')
</body>
</html>