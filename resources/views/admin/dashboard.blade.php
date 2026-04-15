@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 24px;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.3);
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 80px; height: 80px;
        border-radius: 50%;
        filter: blur(30px);
        opacity: 0.25;
    }

    .stat-card:nth-child(1)::after { background: #6c47ff; }
    .stat-card:nth-child(2)::after { background: #00e5c0; }
    .stat-card:nth-child(3)::after { background: #ff6b6b; }
    .stat-card:nth-child(4)::after { background: #ffd93d; }

    .stat-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        margin-bottom: 16px;
    }

    .stat-value {
        font-family: 'Syne', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: var(--text);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-label { font-size: 13px; color: var(--muted); }

    .stat-change {
        margin-top: 12px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .stat-change.up   { color: #00e5c0; }
    .stat-change.down { color: #ff6b6b; }

    .data-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
    }

    .data-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .data-card-title {
        font-family: 'Syne', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
    }

    .table-wrap { overflow-x: auto; }

    table { width: 100%; border-collapse: collapse; }
    thead th {
        padding: 14px 24px;
        text-align: left;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--muted);
        background: rgba(255,255,255,0.02);
        border-bottom: 1px solid var(--border);
    }

    tbody td {
        padding: 14px 24px;
        font-size: 14px;
        color: var(--text);
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }

    tbody tr:hover td { background: rgba(108,71,255,0.05); }
    tbody tr:last-child td { border-bottom: none; }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-badge.active   { background: rgba(0,229,192,0.12); color: #00e5c0; }
    .status-badge.inactive { background: rgba(255,107,107,0.12); color: #ff8080; }
</style>
@endpush

@section('content')

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(108,71,255,0.15); color:#6c47ff;">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="stat-value">{{ $users->count() }}</div>
        <div class="stat-label">Total Users</div>
        <div class="stat-change up"><i class="bi bi-arrow-up-short"></i> +12% this month</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,229,192,0.12); color:#00e5c0;">
            <i class="bi bi-activity"></i>
        </div>
        <div class="stat-value">{{ $users->where('created_at', '>=', now()->subDays(7))->count() }}</div>
        <div class="stat-label">New This Week</div>
        <div class="stat-change up"><i class="bi bi-arrow-up-short"></i> +5% vs last week</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,107,107,0.12); color:#ff8080;">
            <i class="bi bi-shield-fill-check"></i>
        </div>
        <div class="stat-value">1</div>
        <div class="stat-label">Admins</div>
        <div class="stat-change up"><i class="bi bi-check-circle-fill"></i> All active</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,217,61,0.12); color:#ffd93d;">
            <i class="bi bi-database-fill"></i>
        </div>
        <div class="stat-value">99%</div>
        <div class="stat-label">System Health</div>
        <div class="stat-change up"><i class="bi bi-arrow-up-short"></i> All systems go</div>
    </div>
</div>

{{-- Users Table --}}
<div class="data-card">
    <div class="data-card-header">
        <span class="data-card-title"><i class="bi bi-people-fill" style="color:var(--primary);"></i> &nbsp;All Users</span>
        <a href="#" style="font-size:13px; color:var(--primary); text-decoration:none;">View all →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="color:var(--muted);">{{ $user->id }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:13px;color:#fff;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            {{ $user->name }}
                        </div>
                    </td>
                    <td style="color:var(--muted);">{{ $user->email }}</td>
                    <td>
                        <span class="status-badge active">
                            <i class="bi bi-circle-fill" style="font-size:7px;"></i> Active
                        </span>
                    </td>
                    <td style="color:var(--muted);">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:40px;color:var(--muted);">
                        <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                        No users found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection