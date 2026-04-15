<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <span class="brand-text">AdminPanel</span>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        <div class="sidebar-section">Main Menu</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="#" class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Users</span>
            <span class="nav-badge">12</span>
        </a>

        <a href="#" class="nav-item">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Analytics</span>
        </a>

        <a href="#" class="nav-item">
            <i class="bi bi-layout-text-sidebar-reverse"></i>
            <span>Reports</span>
        </a>

        <div class="sidebar-section">System</div>

        <a href="#" class="nav-item">
            <i class="bi bi-toggles"></i>
            <span>Permissions</span>
        </a>

        <a href="#" class="nav-item">
            <i class="bi bi-gear-wide-connected"></i>
            <span>Settings</span>
        </a>

        <a href="#" class="nav-item">
            <i class="bi bi-patch-question-fill"></i>
            <span>Help & Support</span>
        </a>

    </nav>

    {{-- Admin Profile --}}
    <div class="sidebar-footer">
        <div class="admin-profile">
            <div class="avatar">
                {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 1)) }}
            </div>
            <div class="profile-info">
                <div class="profile-name">{{ Auth::guard('admin')->user()->name }}</div>
                <div class="profile-role">Super Admin</div>
            </div>
            <a href="#" style="color:var(--muted); font-size:16px; text-decoration:none;">
                <i class="bi bi-three-dots-vertical"></i>
            </a>
        </div>
    </div>

</aside>