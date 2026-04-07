<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Manajemen Izin') }} — @yield('title', 'Dashboard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #0f1f3d;
            --navy-mid: #152847;
            --navy-light: #1a3461;
            --blue: #1e4db7;
            --blue-mid: #2557cc;
            --blue-light: #2563eb;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --surface: #f1f5f9;
            --surface-card: #ffffff;
            --border: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --sidebar-w: 260px;
        }

        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
        body { background: var(--surface); color: var(--text-primary); min-height: 100vh; }

        /* ─── Sidebar ─── */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: linear-gradient(180deg, #0f1f3d 0%, #0c1832 100%);
            display: flex;
            flex-direction: column;
            z-index: 50;
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }
        .sidebar-closed { transform: translateX(-100%); }

        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .sidebar-logo-inner {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .logo-text { line-height: 1.2; }
        .logo-title { font-size: 14px; font-weight: 700; color: #fff; }
        .logo-sub { font-size: 11px; color: #6b8ab5; font-weight: 500; }

        /* User card in sidebar */
        .sidebar-user {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 9px;
            background: linear-gradient(135deg, #1e4db7, #7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; color: #e2e8f0; line-height: 1.3; }
        .user-meta { font-size: 11px; color: #6b8ab5; font-weight: 500; }
        .user-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .badge-admin { background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.25); }
        .badge-karyawan { background: rgba(16,185,129,0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.25); }

        /* Nav */
        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #3d5a80;
            padding: 8px 10px 6px;
            margin-top: 8px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #7b9cc4;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.15s ease;
            margin-bottom: 2px;
            position: relative;
        }
        .nav-item:hover {
            background: rgba(255,255,255,0.06);
            color: #e2e8f0;
        }
        .nav-item.active {
            background: rgba(37,99,235,0.2);
            color: #60a5fa;
            font-weight: 600;
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: #60a5fa;
            border-radius: 0 3px 3px 0;
        }
        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #7b9cc4;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .logout-btn:hover {
            background: rgba(239,68,68,0.1);
            color: #fca5a5;
        }

        /* ─── Main Content ─── */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(0.4,0,0.2,1);
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .topbar-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .topbar-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .menu-toggle {
            display: none;
            width: 36px; height: 36px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #fff;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-secondary);
        }
        .menu-toggle:hover { background: var(--surface); }

        /* Notification bell */
        .notif-btn {
            position: relative;
            width: 36px; height: 36px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #fff;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-secondary);
            transition: all 0.15s;
        }
        .notif-btn:hover { background: var(--surface); }
        .notif-dot {
            position: absolute;
            top: 7px; right: 7px;
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #ef4444;
            border: 1.5px solid #fff;
        }

        /* Page content */
        .page-content { padding: 28px; flex: 1; }

        /* ─── Cards ─── */
        .card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--border);
            overflow: hidden;
        }
        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-title { font-size: 15px; font-weight: 700; color: var(--text-primary); }
        .card-body { padding: 22px; }

        /* ─── Stat Cards ─── */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 20px 22px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .stat-card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        .stat-icon-wrap {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .stat-value { font-size: 26px; font-weight: 800; color: var(--text-primary); line-height: 1.1; }
        .stat-label { font-size: 12.5px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }
        .stat-trend { font-size: 11.5px; font-weight: 600; margin-top: 6px; }

        /* ─── Table ─── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            padding: 11px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }
        .data-table thead th:first-child { border-radius: 0; }
        .data-table tbody td {
            padding: 13px 16px;
            font-size: 13.5px;
            color: var(--text-primary);
            border-bottom: 1px solid #f1f5f9;
        }
        .data-table tbody tr { transition: background 0.12s; }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody tr:last-child td { border-bottom: none; }

        /* Avatar */
        .avatar {
            width: 34px; height: 34px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }

        /* ─── Badges ─── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-pending { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-approved { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-izin { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .badge-sakit { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-cuti { background: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe; }

        /* ─── Buttons ─── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.15s ease;
            text-decoration: none;
            white-space: nowrap;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-blue {
            background: var(--blue-light);
            color: #fff;
        }
        .btn-blue:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(37,99,235,0.35);
        }
        .btn-green {
            background: #10b981;
            color: #fff;
        }
        .btn-green:hover { background: #059669; box-shadow: 0 4px 12px rgba(16,185,129,0.35); }
        .btn-red {
            background: #ef4444;
            color: #fff;
        }
        .btn-red:hover { background: #dc2626; box-shadow: 0 4px 12px rgba(239,68,68,0.35); }
        .btn-outline {
            background: #fff;
            color: var(--text-secondary);
            border: 1.5px solid var(--border);
        }
        .btn-outline:hover { background: var(--surface); border-color: #cbd5e1; }
        .btn-sm { padding: 6px 13px; font-size: 12.5px; }

        /* ─── Form Inputs ─── */
        .form-input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: 13.5px;
            color: var(--text-primary);
            background: #fff;
            transition: all 0.15s;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .form-input:focus {
            border-color: var(--blue-light);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
        }
        .form-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #374151;
            display: block;
            margin-bottom: 5px;
        }

        /* ─── Alerts ─── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 20px;
        }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 45;
        }

        /* ─── Responsive ─── */
        @media (max-width: 1023px) {
            .main-content { margin-left: 0; }
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .menu-toggle { display: flex; }
            .sidebar-overlay.show { display: block; }
            .page-content { padding: 20px 16px; }
            .topbar { padding: 0 16px; }
        }

        /* Tablet */
        @media (max-width: 900px) {
            .resp-grid-4 { grid-template-columns: repeat(2, 1fr) !important; }
            .resp-grid-2 { grid-template-columns: 1fr !important; }
            .resp-grid-3-2 { grid-template-columns: 1fr !important; }
            .resp-grid-1-2 { grid-template-columns: 1fr !important; }
            .resp-filter-grid { grid-template-columns: 1fr 1fr !important; }
            .resp-form-grid { grid-template-columns: 1fr !important; }
            .topbar-meta { display: none !important; }
            .topbar-profile-name { display: none !important; }
            .card-header { flex-wrap: wrap; gap: 10px; }
            .stat-value { font-size: 22px; }
            .welcome-banner { padding: 20px 18px !important; }
            .welcome-banner h1 { font-size: 20px !important; }
            .profile-header { flex-direction: column; text-align: center; padding: 24px 20px !important; }
            .profile-header .profile-avatar { margin: 0 auto; }
            .profile-header .profile-badges { justify-content: center; }
        }

        /* Small tablet / large phone */
        @media (max-width: 600px) {
            .resp-filter-grid { grid-template-columns: 1fr !important; }
            .resp-grid-jenis { grid-template-columns: 1fr !important; }
            .page-content { padding: 16px 12px; }
            .topbar { height: 56px; }
            .topbar-title { font-size: 15px; }
            .card-body { padding: 16px; }
            .card-header { padding: 14px 16px; }
            .data-table thead th { padding: 10px 12px; font-size: 10px; }
            .data-table tbody td { padding: 10px 12px; font-size: 12.5px; }
            .btn { padding: 8px 14px; font-size: 12.5px; }
            .btn-sm { padding: 5px 10px; font-size: 11.5px; }
            .stat-card { padding: 14px 16px; gap: 12px; }
            .stat-icon-wrap { width: 40px; height: 40px; }
            .stat-value { font-size: 20px; }
            .stat-label { font-size: 11.5px; }
            .badge { font-size: 11px; padding: 2px 8px; }
            #flashMessages { padding: 0 12px !important; }
            .status-banner { padding: 14px 16px !important; }
            .status-banner-icon { width: 36px !important; height: 36px !important; }
        }

        /* Phone */
        @media (max-width: 480px) {
            .resp-grid-4 { grid-template-columns: 1fr !important; }
            .resp-grid-detail { grid-template-columns: 1fr !important; }
            .resp-grid-detail [style*="grid-column:span 2"],
            .resp-grid-detail [style*="grid-column: span 2"] {
                grid-column: span 1 !important;
            }
            .page-content { padding: 12px 10px; }
            .topbar { padding: 0 12px; }
            .welcome-banner { padding: 18px 16px !important; }
            .welcome-banner h1 { font-size: 18px !important; }
            .welcome-cta { width: 100%; justify-content: center; }
            .submit-actions { flex-direction: column; }
            .submit-actions .btn { width: 100%; justify-content: center; }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .page-content > * { animation: slideIn 0.3s ease forwards; }

        /* Utility: sr-only for screen readers */
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border-width: 0; }
    </style>
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ─── Sidebar ─── -->
    <aside class="sidebar" id="sidebar">
        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="sidebar-logo-inner">
                <div class="logo-icon">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <div class="logo-title">Manajemen Izin</div>
                    <div class="logo-sub">PT Pertamina (Persero)</div>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="sidebar-user">
            <div style="display:flex; align-items:center; gap:10px;">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div style="flex:1; min-width:0;">
                    <div class="user-name" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ Auth::user()->name }}</div>
                    <div class="user-meta" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ Auth::user()->nip }}</div>
                </div>
                <span class="user-badge {{ Auth::user()->isAdmin() ? 'badge-admin' : 'badge-karyawan' }}">
                    {{ Auth::user()->isAdmin() ? 'Admin' : 'Staff' }}
                </span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            @if(Auth::user()->isAdmin())
                <div class="nav-section-label">Menu Utama</div>

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z"/>
                    </svg>
                    Dashboard
                </a>

                <div class="nav-section-label">Manajemen</div>

                <a href="{{ route('admin.leave-requests.index') }}"
                   class="nav-item {{ request()->routeIs('admin.leave-requests.*') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Semua Pengajuan
                </a>

                <div class="nav-section-label">Laporan</div>

                <a href="{{ route('admin.export', request()->query()) }}"
                   class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </a>

            @else
                <div class="nav-section-label">Menu Utama</div>

                <a href="{{ route('karyawan.dashboard') }}"
                   class="nav-item {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z"/>
                    </svg>
                    Dashboard
                </a>

                <div class="nav-section-label">Pengajuan Izin</div>

                <a href="{{ route('karyawan.leave-requests.index') }}"
                   class="nav-item {{ request()->routeIs('karyawan.leave-requests.index') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Riwayat Pengajuan
                </a>

                <a href="{{ route('karyawan.leave-requests.create') }}"
                   class="nav-item {{ request()->routeIs('karyawan.leave-requests.create') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Pengajuan Baru
                </a>
            @endif
        </nav>

        <!-- Footer -->
        <div class="sidebar-footer" style="padding:12px; border-top:1px solid rgba(255,255,255,0.06);">
            <!-- Profile link -->
            <a href="{{ route('profile.edit') }}"
               class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"
               style="margin-bottom:4px;">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profil & Keamanan
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar dari Sistem
                </button>
            </form>

            <!-- Version -->
            <p style="font-size:10.5px; color:#2a4a70; text-align:center; margin-top:12px; font-weight:500;">
                Manajemen Izin v1.0 · {{ date('Y') }}
            </p>
        </div>
    </aside>

    <!-- ─── Main Content ─── -->
    <div class="main-content" id="mainContent">

        <!-- Topbar -->
        <header class="topbar">
            <div style="display:flex; align-items:center; gap:14px;">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                    @hasSection('page-subtitle')
                        <div class="topbar-subtitle">@yield('page-subtitle')</div>
                    @endif
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:12px;">
                <div class="topbar-meta" style="font-size:12px; color:var(--text-muted); font-weight:500;">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                <a href="{{ route('profile.edit') }}" style="display:flex; align-items:center; gap:8px; padding:5px 12px 5px 6px; background:var(--surface); border:1px solid var(--border); border-radius:10px; text-decoration:none; transition:background 0.15s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='var(--surface)'">
                    <div style="width:28px; height:28px; border-radius:7px; background:linear-gradient(135deg,#1e4db7,#7c3aed); display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:700; color:#fff;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <span class="topbar-profile-name" style="font-size:13px; font-weight:600; color:var(--text-primary); max-width:120px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                        {{ Auth::user()->name }}
                    </span>
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        <div id="flashMessages" style="padding: 0 28px; margin-top: 0;">
            @if(session('success'))
                <div class="alert alert-success" style="margin-top: 20px;">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error" style="margin-top: 20px;">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="page-content">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }

        // Auto-hide flash messages
        setTimeout(() => {
            const flash = document.getElementById('flashMessages');
            if (flash && flash.innerHTML.trim()) {
                flash.style.transition = 'opacity 0.5s ease';
                flash.style.opacity = '0';
                setTimeout(() => flash.style.display = 'none', 500);
            }
        }, 4000);
    </script>

    @stack('scripts')
</body>
</html>