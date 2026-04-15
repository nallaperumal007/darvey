<style>
    /* ══ LIGHT THEME VARIABLES ══ */
    [data-theme="light"] {
        --primary:    #6c47ff;
        --accent:     #00c9a7;
        --dark:       #f0f2f8;
        --sidebar-bg: #ffffff;
        --card:       #ffffff;
        --header-bg:  #ffffff;
        --border:     rgba(108,71,255,0.15);
        --text:       #1a1a2e;
        --muted:      #7a7a9a;
        --shadow:     0 4px 24px rgba(108,71,255,0.1);
    }

    /* ══ DARK THEME VARIABLES ══ */
    [data-theme="dark"] {
        --primary:    #6c47ff;
        --accent:     #00e5c0;
        --dark:       #0a0a14;
        --sidebar-bg: #0e0e1c;
        --card:       #12121f;
        --header-bg:  #0e0e1c;
        --border:     rgba(108,71,255,0.2);
        --text:       #e2e2f0;
        --muted:      #6b6b8a;
        --shadow:     0 4px 24px rgba(0,0,0,0.4);
    }

    /* ══ THEME TOGGLE BUTTON ══ */
    .theme-toggle {
        width: 38px; height: 38px;
        background: rgba(255,255,255,0.05);
        border: 1px solid var(--border);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        color: var(--muted);
        font-size: 17px;
        transition: all 0.25s;
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }

    .theme-toggle:hover {
        background: rgba(108,71,255,0.14);
        border-color: var(--primary);
        color: var(--primary);
        transform: rotate(20deg);
    }

    /* Sun/moon icon swap */
    .theme-toggle .icon-sun,
    .theme-toggle .icon-moon { transition: all 0.3s; }

    [data-theme="dark"]  .theme-toggle .icon-sun  { display: block; }
    [data-theme="dark"]  .theme-toggle .icon-moon { display: none;  }
    [data-theme="light"] .theme-toggle .icon-sun  { display: none;  }
    [data-theme="light"] .theme-toggle .icon-moon { display: block; }

    /* ══ LIGHT OVERRIDES ══ */
    [data-theme="light"] body { background: var(--dark); }

    [data-theme="light"] .sidebar {
        background: var(--sidebar-bg);
        border-right: 1px solid var(--border);
        box-shadow: 4px 0 24px rgba(108,71,255,0.06);
    }

    [data-theme="light"] .main-header {
        background: var(--header-bg);
        border-bottom: 1px solid var(--border);
        box-shadow: 0 2px 16px rgba(108,71,255,0.06);
    }

    [data-theme="light"] .hamburger,
    [data-theme="light"] .header-btn,
    [data-theme="light"] .theme-toggle {
        background: #f5f5ff;
        border-color: rgba(108,71,255,0.12);
        color: var(--muted);
    }

    [data-theme="light"] .hamburger:hover,
    [data-theme="light"] .header-btn:hover,
    [data-theme="light"] .theme-toggle:hover {
        background: rgba(108,71,255,0.1);
        border-color: var(--primary);
        color: var(--primary);
    }

    [data-theme="light"] .nav-item { color: #5a5a7a; }
    [data-theme="light"] .nav-item:hover { background: rgba(108,71,255,0.08); color: var(--primary); }
    [data-theme="light"] .nav-item.active { background: linear-gradient(135deg,rgba(108,71,255,0.12),rgba(0,201,167,0.07)); color: var(--primary); }

    [data-theme="light"] .sidebar-section { color: #aaaacc; }

    [data-theme="light"] .admin-profile {
        background: #f5f5ff;
        border-color: rgba(108,71,255,0.12);
    }

    [data-theme="light"] .profile-name { color: #1a1a2e; }
    [data-theme="light"] .profile-role { color: #9999bb; }

    [data-theme="light"] .stat-card {
        background: #ffffff;
        border-color: rgba(108,71,255,0.1);
        box-shadow: 0 2px 16px rgba(108,71,255,0.07);
    }

    [data-theme="light"] .stat-card:hover {
        box-shadow: 0 12px 40px rgba(108,71,255,0.14);
    }

    [data-theme="light"] .stat-value { color: #1a1a2e; }

    [data-theme="light"] .data-card {
        background: #ffffff;
        border-color: rgba(108,71,255,0.1);
        box-shadow: 0 2px 16px rgba(108,71,255,0.07);
    }

    [data-theme="light"] .data-card-header { border-bottom-color: rgba(108,71,255,0.08); }

    [data-theme="light"] thead th {
        background: #fafaff;
        color: #9999bb;
        border-bottom-color: rgba(108,71,255,0.08);
    }

    [data-theme="light"] tbody td { color: #2a2a4a; border-bottom-color: rgba(108,71,255,0.05); }
    [data-theme="light"] tbody tr:hover td { background: rgba(108,71,255,0.04); }

    [data-theme="light"] .main-footer {
        background: #ffffff;
        border-top-color: rgba(108,71,255,0.1);
    }

    [data-theme="light"] .page-title { color: #1a1a2e; }
    [data-theme="light"] .breadcrumb-sub { color: #9999bb; }

    [data-theme="light"] .logout-btn {
        background: rgba(255,80,80,0.06);
        border-color: rgba(255,80,80,0.15);
    }

    /* ══ SMOOTH TRANSITION ══ */
    *, *::before, *::after {
        transition:
            background-color 0.3s ease,
            border-color 0.3s ease,
            color 0.3s ease,
            box-shadow 0.3s ease !important;
    }
</style>