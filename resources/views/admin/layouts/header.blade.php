<header class="main-header" id="mainHeader">

    {{-- Hamburger --}}
    <button class="hamburger" onclick="toggleSidebar()" title="Toggle Sidebar">
        <i class="bi bi-list"></i>
    </button>

    {{-- Breadcrumb --}}
    <div class="breadcrumb-area">
        <div class="page-title">@yield('page_title','Dashboard')</div>
        <div class="breadcrumb-sub">Admin / @yield('page_title','Dashboard')</div>
    </div>

    {{-- Actions --}}
    <div class="header-actions">

        {{-- Search --}}
        <a href="#" class="header-btn" title="Search">
            <i class="bi bi-search"></i>
        </a>

        {{-- Notifications --}}
        <a href="#" class="header-btn" title="Notifications">
            <i class="bi bi-bell-fill"></i>
            <span class="notif-dot"></span>
        </a>

        {{-- 🌙 / ☀️ Theme Toggle --}}
        <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Theme">
            <i class="bi bi-sun-fill icon-sun"></i>
            <i class="bi bi-moon-fill icon-moon"></i>
        </button>

        {{-- Settings --}}
        <a href="#" class="header-btn" title="Settings">
            <i class="bi bi-gear-fill"></i>
        </a>

        {{-- Logout --}}
        <form method="POST" action="{{ route('admin.logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>

    </div>
</header>