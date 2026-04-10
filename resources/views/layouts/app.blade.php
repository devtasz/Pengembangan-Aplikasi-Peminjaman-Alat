<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ToolLend') — ToolLend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue:        #3B6FE8;
            --blue-dark:   #2D5DD4;
            --blue-light:  #EEF2FF;
            --blue-soft:   #DBEAFE;
            --sidebar-w:   256px;
            --bg:          #F1F5F9;
            --card-bg:     #FFFFFF;
            --text:        #111827;
            --text-muted:  #6B7280;
            --border:      #E5E7EB;
            --radius:      14px;
        }
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: var(--bg); color: var(--text); margin: 0; }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: white;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand .logo-box {
            width: 40px; height: 40px;
            background: var(--blue);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(59,111,232,0.3);
        }
        .sidebar-brand .logo-box i { color: white; font-size: 18px; }
        .sidebar-brand .brand-text { font-size: 18px; font-weight: 800; color: var(--text); letter-spacing: -0.3px; }
        .sidebar-brand .brand-sub  { font-size: 11px; color: var(--text-muted); }

        .sidebar-user {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid var(--border);
            background: #FAFAFA;
        }
        .sidebar-user .avatar {
            width: 36px; height: 36px;
            background: var(--blue);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; color: white;
            flex-shrink: 0;
        }
        .sidebar-user .u-name  { font-size: 13px; font-weight: 600; color: var(--text); }
        .sidebar-user .u-role  {
            font-size: 11px; font-weight: 500;
            padding: 2px 8px; border-radius: 20px;
            display: inline-block; margin-top: 2px;
        }
        .role-admin    { background: #FEF3C7; color: #92400E; }
        .role-petugas  { background: #DBEAFE; color: #1E40AF; }
        .role-peminjam { background: #D1FAE5; color: #065F46; }

        .sidebar-nav { padding: 12px 0; flex: 1; }
        .nav-section-label {
            font-size: 10px; font-weight: 600;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 10px 20px 4px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 0;
            transition: all 0.15s;
            position: relative;
        }
        .nav-item i { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }
        .nav-item:hover {
            background: var(--blue-light);
            color: var(--blue);
        }
        .nav-item.active {
            background: var(--blue-light);
            color: var(--blue);
            font-weight: 600;
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 4px; bottom: 4px;
            width: 3px;
            background: var(--blue);
            border-radius: 0 3px 3px 0;
        }

        /* ── MAIN ── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }
        .topbar-left .page-title { font-size: 16px; font-weight: 700; color: var(--text); }
        .topbar-left .breadcrumb { font-size: 12px; margin: 0; }
        .topbar-left .breadcrumb-item + .breadcrumb-item::before { color: #D1D5DB; }
        .topbar-left .breadcrumb-item.active { color: var(--text-muted); }
        .topbar-left .breadcrumb a { color: var(--blue); text-decoration: none; }

        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-date { font-size: 12px; color: var(--text-muted); }
        .btn-logout {
            display: flex; align-items: center; gap: 6px;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #DC2626;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-logout:hover { background: #FEE2E2; }

        /* ── CONTENT ── */
        .content-area { padding: 24px; flex: 1; }

        /* ── CARDS ── */
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .card-header {
            background: white;
            border-bottom: 1px solid var(--border);
            border-radius: var(--radius) var(--radius) 0 0 !important;
            padding: 16px 20px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }
        .card-body { padding: 20px; }

        /* ── STAT CARDS ── */
        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .stat-card .stat-icon-bg {
            position: absolute;
            right: -8px; top: -8px;
            width: 72px; height: 72px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
            opacity: 0.12;
        }
        .stat-card .stat-label { font-size: 12px; font-weight: 500; color: var(--text-muted); margin-bottom: 6px; }
        .stat-card .stat-value { font-size: 28px; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-card .stat-badge {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 11px; font-weight: 500;
            padding: 3px 8px; border-radius: 20px;
            margin-top: 8px;
        }
        .stat-blue   .stat-icon-bg { background: #3B6FE8; }
        .stat-blue   .stat-badge   { background: #EEF2FF; color: #3B6FE8; }
        .stat-green  .stat-icon-bg { background: #10B981; }
        .stat-green  .stat-badge   { background: #D1FAE5; color: #065F46; }
        .stat-orange .stat-icon-bg { background: #F59E0B; }
        .stat-orange .stat-badge   { background: #FEF3C7; color: #92400E; }
        .stat-red    .stat-icon-bg { background: #EF4444; }
        .stat-red    .stat-badge   { background: #FEE2E2; color: #991B1B; }
        .stat-purple .stat-icon-bg { background: #8B5CF6; }
        .stat-purple .stat-badge   { background: #EDE9FE; color: #5B21B6; }

        /* ── BUTTONS ── */
        .btn-primary {
            background: var(--blue) !important;
            border-color: var(--blue) !important;
            color: white !important;
            font-weight: 500;
            border-radius: 8px;
            font-size: 13px;
        }
        .btn-primary:hover { background: var(--blue-dark) !important; border-color: var(--blue-dark) !important; }
        .btn-outline-primary {
            border-color: var(--blue) !important;
            color: var(--blue) !important;
            border-radius: 8px;
            font-size: 13px;
        }
        .btn-outline-primary:hover { background: var(--blue) !important; color: white !important; }
        .btn-outline-secondary { border-radius: 8px; font-size: 13px; }
        .btn-warning  { border-radius: 8px; font-size: 13px; }
        .btn-danger   { border-radius: 8px; font-size: 13px; }
        .btn-success  { border-radius: 8px; font-size: 13px; }
        .btn-info     { border-radius: 8px; font-size: 13px; }

        /* ── TABLE ── */
        .table { font-size: 13px; }
        .table thead th {
            background: #F9FAFB;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
            padding: 10px 16px;
        }
        .table tbody td { padding: 12px 16px; border-bottom: 1px solid #F3F4F6; vertical-align: middle; }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover td { background: #F9FAFB; }

        /* ── FORM ── */
        .form-control, .form-select {
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            padding: 8px 12px;
            color: var(--text);
            background: white;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(59,111,232,0.12);
        }
        .form-label { font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 6px; }

        /* ── ALERTS ── */
        .alert { border-radius: 10px; font-size: 13px; border: none; }
        .alert-success { background: #F0FDF4; color: #166534; border: 1px solid #BBF7D0; }
        .alert-danger  { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }
        .alert-warning { background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; }
        .alert-info    { background: #EFF6FF; color: #1E40AF; border: 1px solid #BFDBFE; }

        /* ── BADGES ── */
        .badge { font-weight: 500; font-size: 11px; border-radius: 6px; }

        /* ── PAGINATION ── */
        .page-link { color: var(--blue); border-radius: 6px !important; font-size: 13px; }
        .page-item.active .page-link { background: var(--blue); border-color: var(--blue); }

        /* ── MOBILE ── */
        .sidebar-toggle { display: none; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.open { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
            .sidebar-toggle { display: flex; }
            .topbar-date { display: none; }
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #9CA3AF; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-box"><i class="bi bi-wrench-adjustable"></i></div>
        <div>
            <div class="brand-text">ToolLend</div>
            <div class="brand-sub">Peminjaman Alat</div>
        </div>
    </div>
    <div class="sidebar-user">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}</div>
        <div>
            <div class="u-name">{{ auth()->user()->nama }}</div>
            <span class="u-role role-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </div>
    <nav class="sidebar-nav">
        @include('layouts.sidebar-menu')
    </nav>
</aside>

<!-- Main -->
<div class="main-wrap">
    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left d-flex align-items-center gap-3">
            <button class="sidebar-toggle btn btn-sm btn-outline-secondary" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <nav aria-label="breadcrumb" class="d-none d-md-block">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
        </div>
        <div class="topbar-right">
            <span class="topbar-date">{{ now()->isoFormat('D MMM Y') }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-md-inline">Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <!-- Content -->
    <main class="content-area">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            try { bootstrap.Alert.getOrCreateInstance(a).close(); } catch(e) {}
        });
    }, 5000);
</script>
@stack('scripts')
</body>
</html>
