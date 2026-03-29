<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Klinik')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,wght@0,300;0,500;1,300&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-950: #052e16;
            --green-900: #14532d;
            --green-800: #166534;
            --green-600: #16a34a;
            --green-500: #22c55e;
            --green-400: #4ade80;
            --green-300: #86efac;
            --green-100: #dcfce7;
            --green-50:  #f0fdf4;
            --glass-white: rgba(255,255,255,0.07);
            --glass-border: rgba(255,255,255,0.12);
            --sidebar-w: 260px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0fdf4;
            background-image:
                radial-gradient(ellipse 80% 60% at 20% -10%, rgba(34,197,94,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 110%, rgba(22,163,74,0.08) 0%, transparent 60%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            left: 0; top: 0; bottom: 0;
            width: var(--sidebar-w);
            background: linear-gradient(175deg, var(--green-950) 0%, var(--green-900) 45%, #0f3d1e 100%);
            display: flex;
            flex-direction: column;
            z-index: 50;
            border-right: 1px solid rgba(255,255,255,0.06);
            overflow: hidden;
        }

        /* Decorative orb behind sidebar */
        .sidebar::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 240px; height: 240px;
            background: radial-gradient(circle, rgba(74,222,128,0.18) 0%, transparent 70%);
            pointer-events: none;
        }
        .sidebar::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(34,197,94,0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 28px 24px 24px;
            border-bottom: 1px solid var(--glass-border);
            position: relative;
        }

        .brand-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--green-400), var(--green-600));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
            box-shadow: 0 4px 20px rgba(74,222,128,0.35);
        }

        .brand-title {
            font-family: 'Fraunces', serif;
            font-size: 18px;
            font-weight: 500;
            color: #fff;
            letter-spacing: -0.3px;
        }

        .brand-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.45);
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* Nav section label */
        .nav-section-label {
            font-size: 10px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 20px 24px 8px;
            font-weight: 600;
        }

        .nav-links {
            padding: 0 12px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-link:hover {
            background: var(--glass-white);
            color: rgba(255,255,255,0.95);
            transform: translateX(2px);
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(74,222,128,0.2), rgba(74,222,128,0.05));
            color: var(--green-300);
            border: 1px solid rgba(74,222,128,0.2);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: var(--green-400);
            border-radius: 0 2px 2px 0;
        }

        .nav-link svg {
            width: 16px; height: 16px;
            flex-shrink: 0;
            stroke-width: 2;
        }

        /* Bottom user section */
        .sidebar-footer {
            margin-top: auto;
            padding: 16px 12px;
            border-top: 1px solid var(--glass-border);
        }

        .user-card {
            background: var(--glass-white);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .user-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-400), var(--green-600));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        .user-role {
            font-size: 11px;
            color: rgba(255,255,255,0.4);
        }

        .logout-btn {
            width: 100%;
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.25);
            color: rgba(252,165,165,0.9);
            padding: 9px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex; align-items: center; justify-content: center;
            gap: 6px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .logout-btn:hover {
            background: rgba(239,68,68,0.22);
            border-color: rgba(239,68,68,0.4);
            color: #fca5a5;
        }

        /* ── Main area ── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(240,253,244,0.72);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(22,163,74,0.1);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 500;
            color: var(--green-900);
            letter-spacing: -0.3px;
        }

        .breadcrumb-dot {
            width: 4px; height: 4px;
            border-radius: 50%;
            background: var(--green-400);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-badge {
            background: var(--green-100);
            color: var(--green-800);
            border: 1px solid rgba(22,163,74,0.2);
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .notif-btn {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: rgba(22,163,74,0.08);
            border: 1px solid rgba(22,163,74,0.15);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            color: var(--green-700);
            position: relative;
        }

        .notif-btn:hover { background: rgba(22,163,74,0.15); }

        .notif-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 7px; height: 7px;
            background: #ef4444;
            border-radius: 50%;
            border: 1.5px solid #f0fdf4;
        }

        .datetime-pill {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        /* ── Content ── */
        .content-area {
            padding: 28px 32px 40px;
            flex: 1;
        }

        /* Flash messages */
        .flash {
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.35s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .flash-success {
            background: rgba(34,197,94,0.08);
            border: 1px solid rgba(34,197,94,0.25);
            color: var(--green-800);
        }

        .flash-error {
            background: rgba(239,68,68,0.07);
            border: 1px solid rgba(239,68,68,0.2);
            color: #b91c1c;
        }

        /* Main content card — glass style */
        .glass-card {
            background: rgba(255,255,255,0.72);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(22,163,74,0.12);
            border-radius: 18px;
            padding: 28px;
            box-shadow:
                0 1px 0 rgba(255,255,255,0.9) inset,
                0 4px 32px rgba(22,163,74,0.06),
                0 1px 4px rgba(0,0,0,0.04);
            animation: fadeUp 0.4s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── Scrollbar ─── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(22,163,74,0.25); border-radius: 99px; }
    </style>

    @stack('styles')
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🏥</div>
        <div class="brand-title">KlinikApp</div>
        <div class="brand-sub">Management System</div>
    </div>

    <div class="nav-section-label">Menu Utama</div>
    <nav class="nav-links">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i data-feather="home"></i> Dashboard
        </a>
        <a href="{{ route('admin.patients.index') }}"
           class="nav-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
            <i data-feather="users"></i> Pasien
        </a>
        <a href="{{ route('admin.doctors.index') }}"
           class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
            <i data-feather="user-check"></i> Dokter
        </a>
        <a href="{{ route('admin.appointments.index') }}"
           class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
            <i data-feather="calendar"></i> Janji Temu
        </a>
        <a href="{{ route('admin.medical-records.index') }}"
           class="nav-link {{ request()->routeIs('admin.medical-records.*') ? 'active' : '' }}">
            <i data-feather="file-text"></i> Rekam Medis
        </a>
    </nav>

    <div class="nav-section-label">Pengaturan</div>
    <nav class="nav-links">
        <a href="#" class="nav-link">
            <i data-feather="settings"></i> Pengaturan
        </a>
        <a href="#" class="nav-link">
            <i data-feather="bar-chart-2"></i> Laporan
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">AD</div>
            <div>
                <div class="user-name">Administrator</div>
                <div class="user-role">Super Admin</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i data-feather="log-out" style="width:14px;height:14px;"></i>
                Keluar
            </button>
        </form>
    </div>
</aside>

<!-- ═══ MAIN WRAP ═══ -->
<div class="main-wrap">

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <div class="breadcrumb-dot"></div>
            <h1 class="page-title">@yield('header', 'Dashboard')</h1>
        </div>
        <div class="topbar-right">
            <span class="datetime-pill" id="clock"></span>
            <div class="notif-btn">
                <i data-feather="bell" style="width:16px;height:16px;"></i>
                <span class="notif-dot"></span>
            </div>
            <span class="topbar-badge">Admin</span>
        </div>
    </header>

    <!-- Content -->
    <main class="content-area">
        @if(session('success'))
            <div class="flash flash-success">
                <i data-feather="check-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash flash-error">
                <i data-feather="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="glass-card">
            @yield('content')
        </div>
    </main>
</div>

<script>
    feather.replace();

    // Live clock
    function updateClock() {
        const now = new Date();
        const opts = { weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' };
        document.getElementById('clock').textContent = now.toLocaleDateString('id-ID', opts);
    }
    updateClock();
    setInterval(updateClock, 30000);
</script>

@stack('scripts')
</body>
</html>