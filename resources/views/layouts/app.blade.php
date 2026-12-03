<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#1e3a8a">
    <title>@yield('title', 'Dashboard') - LayanIT POLDA</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- LayanIT Civic Blue Theme -->
    <link rel="stylesheet" href="{{ asset('css/redesign.css') }}?v={{ file_exists(public_path('css/redesign.css')) ? filemtime(public_path('css/redesign.css')) : time() }}">

    <style>
        :root {
            --police-navy: #0f1d38;
            --police-navy-light: #182a4d;
            --police-blue: #1e3a8a;
            --police-accent: #2563eb;
            --police-gold: #d97706;
            --police-gold-hover: #b45309;
            --sidebar-width: 198px;
            --topbar-height: 60px;
            --bg-page: #f1f5f9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: #1e293b;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--police-navy) 0%, #0a1329 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            transition: all 0.3s ease;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 0 0.85rem;
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(0, 0, 0, 0.15);
        }

        .sidebar-brand .logo-icon {
            width: 32px;
            height: 32px;
            min-width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            border-radius: 0;
            overflow: visible;
            flex-shrink: 0;
            padding: 0;
        }

        .sidebar-brand .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            filter: none;
            background: transparent;
        }

        .sidebar-brand .brand-text {
            line-height: 1.15;
            min-width: 0;
        }

        .sidebar-brand .brand-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: -0.3px;
            margin: 0;
        }

        .sidebar-brand .brand-sub {
            color: #94a3b8;
            font-size: 0.65rem;
            margin: 0;
        }

        .sidebar-nav {
            padding: 0.75rem 0.45rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-section-title {
            font-size: 0.62rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            color: #64748b;
            padding: 0.4rem 0.5rem 0.2rem;
            margin-top: 0.6rem;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.45rem 0.6rem;
            border-radius: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 500;
            font-size: 0.8125rem;
            margin-bottom: 0.2rem;
            min-height: 36px;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link i {
            font-size: 0.95rem;
            color: #94a3b8;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar .nav-link:hover i {
            color: #fbbf24;
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            font-weight: 600;
        }

        .sidebar .nav-link.active i {
            color: #ffffff;
        }

        .sidebar-footer {
            padding: 0.65rem 0.75rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(0, 0, 0, 0.2);
        }

        .sidebar-footer .btn {
            min-width: 32px;
            min-height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Main Content Wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Topbar Header */
        .topbar {
            height: var(--topbar-height);
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        .content-area {
            padding: 1.25rem 1.5rem 2.25rem;
            flex-grow: 1;
            width: 100%;
            max-width: 100%;
        }

        /* Role Badges */
        .role-badge-admin {
            background-color: #ef4444;
            color: #ffffff;
        }
        .role-badge-padal {
            background-color: #f59e0b;
            color: #000000;
        }
        .role-badge-teknisi {
            background-color: #06b6d4;
            color: #ffffff;
        }
        .role-badge-user {
            background-color: #3b82f6;
            color: #ffffff;
        }

        /* Card Custom */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            margin-bottom: 1.25rem;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 600;
            padding: 0.75rem 1.15rem;
            font-size: 0.88rem;
        }

        /* Stat Card */
        .stat-card {
            border-radius: 10px;
            background: #ffffff;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            height: 82px;
            min-height: 82px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px -2px rgba(0, 0, 0, 0.08);
        }

        .stat-card .stat-label {
            font-size: 0.72rem;
            font-weight: 500;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .stat-card .stat-value {
            font-size: 1.55rem;
            font-weight: 700;
            color: #1d4ed8;
            line-height: 1;
        }

        .stat-icon {
            display: none;
        }

        /* Responsive Mobile */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                height: 100vh;
                height: 100dvh;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                z-index: 1025;
                border: 0;
                background: rgba(15, 29, 56, 0.48);
            }
            .sidebar-overlay.show {
                display: block !important;
            }
            .topbar {
                min-height: var(--topbar-height);
                height: auto;
                padding: 0.75rem 1rem;
            }
            .content-area {
                padding: 1.25rem 1rem;
                min-width: 0;
                overflow-x: hidden;
            }
        }

        .content-area,
        .content-area .row > *,
        .content-area .card,
        .content-area .card-body {
            min-width: 0;
        }

        body.sidebar-open {
            overflow: hidden;
        }

        .content-area img,
        .content-area video,
        .content-area canvas {
            max-width: 100%;
        }

        .content-area .table-responsive {
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .content-area .table-responsive > table {
            min-width: 640px;
        }

        .content-area .text-break,
        .content-area td,
        .content-area th {
            overflow-wrap: break-word;
            word-break: normal;
        }

        .content-area .form-control,
        .content-area .form-select,
        .content-area .btn {
            min-height: 44px;
        }

        .content-area .pagination {
            flex-wrap: wrap;
            row-gap: 0.25rem;
        }

        .content-area .modal-body {
            overflow-y: auto;
        }

        @media (max-width: 575.98px) {
            .content-area {
                padding: 1rem 0.75rem;
            }
            .topbar .role-badge {
                display: none;
            }
            .content-area .card-header {
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            .content-area .btn {
                white-space: normal;
            }
            .content-area .form-control,
            .content-area .form-select {
                font-size: 16px;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                width: min(var(--sidebar-width), 85vw);
            }

            .topbar {
                gap: 0.75rem;
            }

            .topbar > .d-flex {
                min-width: 0;
            }

            .topbar > .d-flex:first-child {
                flex: 1 1 auto;
            }

            .topbar > .d-flex:first-child > div {
                min-width: 0;
            }

            .topbar h5 {
                font-size: clamp(0.95rem, 3.5vw, 1.15rem);
                line-height: 1.25;
                overflow-wrap: break-word;
            }

            .topbar .btn[aria-controls="sidebar"] {
                flex: 0 0 auto;
                min-width: 44px;
                min-height: 44px;
            }

            .topbar .dropdown > .btn {
                min-width: 44px;
                min-height: 44px;
            }

            .topbar .dropdown-item {
                min-height: 44px;
                display: flex;
                align-items: center;
            }

            .content-area .table-responsive {
                overflow: visible;
            }

            .content-area .table-responsive > table {
                display: block;
                width: 100%;
                min-width: 0;
                border-collapse: separate;
            }

            .content-area .table-responsive > table thead {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }

            .content-area .table-responsive > table tbody {
                display: block;
                width: 100%;
            }

            .content-area .table-responsive > table tbody > tr:not(.table-empty-row) {
                display: block;
                margin: 0.75rem;
                padding: 0.75rem;
                border: 1px solid #e2e8f0;
                border-radius: 0.75rem;
                background: #ffffff;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }

            .content-area .table-responsive > table tbody > tr:not(.table-empty-row) > td {
                display: grid;
                grid-template-columns: minmax(5.5rem, 35%) minmax(0, 1fr);
                align-items: start;
                gap: 0.5rem;
                width: 100%;
                padding: 0.45rem 0;
                border: 0;
                border-bottom: 1px solid #f1f5f9;
                text-align: left !important;
            }

            .content-area .table-responsive > table tbody > tr:not(.table-empty-row) > td:last-child {
                border-bottom: 0;
            }

            .content-area .table-responsive > table tbody > tr:not(.table-empty-row) > td::before {
                content: attr(data-label);
                color: #64748b;
                font-size: 0.75rem;
                font-weight: 600;
                line-height: 1.4;
            }

            .content-area .table-responsive > table tbody > tr.table-empty-row {
                display: block;
                width: 100%;
            }

            .content-area .table-responsive > table tbody > tr.table-empty-row > td {
                display: block;
                width: 100%;
                padding: 1.5rem 0.75rem;
            }

        }

        @media (max-width: 575.98px) {
            .content-area .modal-dialog {
                margin: 0.5rem;
            }

            .content-area .modal-content {
                max-height: calc(100vh - 1rem);
                max-height: calc(100dvh - 1rem);
            }

            .content-area .modal-header,
            .content-area .modal-footer {
                flex-wrap: wrap;
                gap: 0.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .content-area .table-responsive > table tbody > tr:not(.table-empty-row) > td {
                grid-template-columns: minmax(4.25rem, 30%) minmax(0, 1fr);
                gap: 0.4rem;
            }

            .content-area .table-responsive td,
            .content-area .table-responsive th {
                overflow-wrap: anywhere;
            }

            .content-area .table-responsive td[data-label="Aksi"] .btn {
                justify-self: start;
                max-width: 100%;
            }

            .content-area .badge {
                white-space: normal;
                overflow-wrap: anywhere;
            }
        }

        @media (max-width: 575.98px) {
            .topbar {
                padding: 0.5rem 0.75rem;
                gap: 0.5rem;
            }

            .topbar > .d-flex {
                gap: 0.5rem !important;
            }

            .topbar > .d-flex:last-child {
                flex: 0 0 auto;
            }

            .topbar .topbar-user-badge {
                display: none;
            }

            .content-area {
                padding: 0.875rem 0.625rem 1.5rem;
            }

            .content-area .page-header {
                margin-bottom: 1rem !important;
            }

            .content-area .page-title {
                font-size: clamp(1.15rem, 5vw, 1.4rem);
                line-height: 1.25;
                overflow-wrap: anywhere;
            }

            .content-area .page-subtitle {
                font-size: 0.8125rem;
            }

            .content-area .stat-card {
                height: auto;
                min-height: 72px;
                padding: 0.7rem;
            }

            .content-area .stat-card .stat-label {
                font-size: 0.7rem;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }

            .content-area .stat-card .stat-value,
            .content-area .stat-card h3 {
                font-size: clamp(1.2rem, 7vw, 1.4rem);
            }

            .content-area .form-control,
            .content-area .form-select {
                max-width: 100%;
            }

            .content-area .modal-dialog {
                max-width: calc(100% - 1rem);
                margin: 0.5rem auto;
            }

            .content-area .modal-content {
                max-height: calc(100dvh - 1rem);
            }
        }

        @media (max-width: 359.98px) {
            .topbar {
                padding-right: 0.5rem;
                padding-left: 0.5rem;
            }

            .topbar > .d-flex {
                gap: 0.35rem !important;
            }
        }
    </style>
    @yield('styles')
</head>
<body data-design="A">

    <!-- Sidebar Navigation -->
    <button type="button" class="sidebar-overlay d-none" id="sidebarOverlay" aria-label="Tutup menu navigasi" onclick="closeSidebar()"></button>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-icon">
                <img src="{{ asset('images/logo LAYANIT.png') }}" alt="Logo LayanIT" title="LayanIT">
            </div>
            <div class="brand-text">
                <div class="brand-title">LayanIT</div>
                <div class="brand-sub">POLDA - Bid TIK</div>
            </div>
        </div>

        <div class="sidebar-nav">
            @php
                $role = Auth::user()->role;
            @endphp

            @if($role === 'user')
                <div class="nav-section-title">Menu Pelapor</div>
                <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('user.tickets.create') }}" class="nav-link {{ request()->routeIs('user.tickets.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i>
                    <span>Buat Laporan Baru</span>
                </a>
                <a href="{{ route('user.tickets.index') }}" class="nav-link {{ request()->routeIs('user.tickets.index*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i>
                    <span>Laporan Saya</span>
                </a>
            @elseif($role === 'admin')
                <div class="nav-section-title">Menu Administrator</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-detailed"></i>
                    <span>Kelola Laporan</span>
                </a>
                <a href="{{ route('admin.reports.recap') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Rekapitulasi Laporan</span>
                </a>

                <div class="nav-section-title">Master Data</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Data Pengguna</span>
                </a>
                <a href="{{ route('admin.padals.index') }}" class="nav-link {{ request()->routeIs('admin.padals.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-shaded"></i>
                    <span>Unit Padal</span>
                </a>
                <a href="{{ route('admin.ratings.index') }}" class="nav-link {{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
                    <i class="bi bi-star"></i>
                    <span>Rating & Ulasan</span>
                </a>
            @elseif($role === 'padal')
                <div class="nav-section-title">Menu Padal (Perwira Pengendali)</div>
                <a href="{{ route('padal.dashboard') }}" class="nav-link {{ request()->routeIs('padal.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('padal.tickets.index') }}" class="nav-link {{ request()->routeIs('padal.tickets.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Tiket Penugasan</span>
                </a>
                <a href="{{ route('padal.members.index') }}" class="nav-link {{ request()->routeIs('padal.members.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Kelola Anggota Tim</span>
                </a>
                <a href="{{ route('padal.ratings.index') }}" class="nav-link {{ request()->routeIs('padal.ratings.*') ? 'active' : '' }}">
                    <i class="bi bi-star-half"></i>
                    <span>Penilaian Pelayanan</span>
                </a>
            @elseif($role === 'teknisi')
                <div class="nav-section-title">Menu Teknisi (Read-Only)</div>
                <a href="{{ route('teknisi.dashboard') }}" class="nav-link {{ request()->routeIs('teknisi.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('teknisi.tickets.index') }}" class="nav-link {{ request()->routeIs('teknisi.tickets.*') ? 'active' : '' }}">
                    <i class="bi bi-tools"></i>
                    <span>Daftar Penugasan Tim</span>
                </a>
            @endif

            <div class="nav-section-title">Akun & Pengaturan</div>
            <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.show') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>
                <span>Profil Saya</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between text-white">
                <div class="text-truncate me-2">
                    <div class="small fw-bold text-truncate">{{ Auth::user()->name }}</div>
                    <div class="text-white-50" style="font-size: 0.72rem;">{{ Auth::user()->satuan_kerja ?? 'POLDA' }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Keluar">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" type="button" aria-label="Buka menu navigasi" aria-controls="sidebar" aria-expanded="false" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="topbar-service-label d-none d-lg-inline">LAYANAN TEKNOLOGI INFORMASI</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                @php
                    $roleLabel = match(Auth::user()->role) {
                        'admin' => 'Administrator',
                        'padal' => 'Padal',
                        'teknisi' => 'Teknisi',
                        default => 'Pelapor',
                    };
                @endphp
                <div class="topbar-user-badge">
                    <span>AS / {{ $roleLabel }}</span>
                </div>

                {{-- Lonceng Notifikasi DB --}}
                @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                <div class="dropdown">
                    <button class="btn btn-light rounded-circle p-1 d-flex align-items-center justify-content-center position-relative"
                            style="width: 34px; height: 34px; border: 1px solid var(--civic-line);" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
                        <i class="bi bi-bell-fill text-secondary" style="font-size: 0.9rem;"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 p-0" style="border-radius:10px; min-width:300px; max-width:340px;">
                        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-bold small">Notifikasi</span>
                            @if($unreadCount > 0)
                                <form action="{{ route('notifications.read-all') }}" method="POST" class="mb-0">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm text-primary p-0 text-decoration-none" style="font-size:0.75rem;">Tandai semua dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="px-3 py-2 border-bottom push-notification-control">
                            <button type="button"
                                    id="push-notification-toggle"
                                    class="btn btn-sm btn-outline-secondary w-100 d-flex align-items-center justify-content-center"
                                    aria-label="Aktifkan notifikasi perangkat"
                                    title="Aktifkan notifikasi perangkat">
                                <i id="push-notification-icon" class="bi bi-phone text-secondary me-2"></i>
                                <span id="push-notification-label">Aktifkan notifikasi perangkat</span>
                            </button>
                        </div>
                        <div style="max-height:300px; overflow-y:auto;">
                            @forelse(auth()->user()->notifications()->latest()->take(10)->get() as $notif)
                                <a href="{{ route('notifications.read', $notif->id) }}" class="dropdown-item py-2 px-3 border-bottom {{ $notif->read_at ? 'text-muted' : 'fw-semibold' }}" style="white-space:normal; font-size:0.82rem;">
                                    <i class="bi bi-info-circle me-1 {{ $notif->read_at ? 'text-muted' : 'text-primary' }}"></i>
                                    {{ $notif->data['message'] ?? 'Notifikasi baru' }}
                                    <div class="text-muted" style="font-size:0.72rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="text-center text-muted py-3" style="font-size:0.82rem;">Tidak ada notifikasi.</div>
                            @endforelse
                        </div>
                        <div class="px-3 py-2 text-center border-top">
                            <a href="{{ route('notifications.index') }}" class="text-primary text-decoration-none" style="font-size:0.8rem;">Lihat semua notifikasi</a>
                        </div>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light rounded-circle p-1 d-flex align-items-center justify-content-center" 
                            style="width: 34px; height: 34px; border: 1px solid var(--civic-line);" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu profil pengguna">
                        <i class="bi bi-person-fill text-secondary" style="font-size: 0.95rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2" style="border-radius: 10px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold">{{ Auth::user()->name }}</div>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="content-area">
            <div class="page-header mb-4">
                <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
                <p class="page-subtitle text-muted mb-0">@yield('page_subtitle', 'Kelola layanan IT dengan informasi yang jelas.')</p>
            </div>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const menuButton = document.querySelector('[aria-controls="sidebar"]');
            const isOpen = sidebar.classList.toggle('show');

            overlay.classList.toggle('show', isOpen);
            document.body.classList.toggle('sidebar-open', isOpen);
            menuButton.setAttribute('aria-expanded', String(isOpen));
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const menuButton = document.querySelector('[aria-controls="sidebar"]');

            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            document.body.classList.remove('sidebar-open');
            menuButton.setAttribute('aria-expanded', 'false');
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        document.querySelectorAll('.content-area .table-responsive > table').forEach((table) => {
            const headers = Array.from(table.querySelectorAll('thead th'), (header) =>
                header.textContent.trim().replace(/\s+/g, ' ')
            );

            table.querySelectorAll('tbody tr').forEach((row) => {
                const cells = Array.from(row.children);
                if (cells.some((cell) => cell.colSpan > 1)) {
                    row.classList.add('table-empty-row');
                    return;
                }

                cells.forEach((cell, index) => {
                    if (headers[index]) {
                        cell.dataset.label = headers[index];
                    }
                });
            });
        });
    </script>
    @yield('scripts')
    <script>
    window.togglePassword = function togglePassword(inputId, btnId) {
        const input = document.getElementById(inputId);
        const button = btnId ? document.getElementById(btnId) : null;
        if (!input) return;

        const isHidden = input.getAttribute('type') === 'password';
        input.setAttribute('type', isHidden ? 'text' : 'password');

        const icon = button?.querySelector('i') || document.getElementById(btnId + '-icon');
        if (icon) icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        if (button) {
            const label = isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
        }
    };

    document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-password-target]');
        if (!button) return;
        window.togglePassword(button.dataset.passwordTarget, button.id);
    });

    (() => {
        const toggle = document.getElementById('push-notification-toggle');
        const icon = document.getElementById('push-notification-icon');
        const label = document.getElementById('push-notification-label');
        const control = toggle?.closest('.push-notification-control');
        if (!toggle || !('serviceWorker' in navigator) || !('PushManager' in window)) {
            if (control) control.classList.add('d-none');
            return;
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        let serviceWorkerRegistration;

        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
        }

        async function refreshPushState() {
            serviceWorkerRegistration = await navigator.serviceWorker.ready;
            const subscription = await serviceWorkerRegistration.pushManager.getSubscription();
            const actionLabel = subscription ? 'Nonaktifkan notifikasi perangkat' : 'Aktifkan notifikasi perangkat';
            icon.className = subscription ? 'bi bi-phone text-primary me-2' : 'bi bi-phone text-secondary me-2';
            label.textContent = actionLabel;
            toggle.setAttribute('aria-label', actionLabel);
            toggle.title = actionLabel;
        }

        navigator.serviceWorker.register('/sw.js').then(async () => {
            await refreshPushState();
        }).catch(() => {});

        toggle.addEventListener('click', async () => {
            try {
                serviceWorkerRegistration = await navigator.serviceWorker.ready;
                let subscription = await serviceWorkerRegistration.pushManager.getSubscription();

                if (subscription) {
                    const endpoint = subscription.endpoint;
                    await subscription.unsubscribe();
                    await fetch('/push/subscription', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ endpoint }),
                    });
                    await refreshPushState();
                    return;
                }

                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    alert('Izin notifikasi belum diberikan.');
                    return;
                }

                const keyResponse = await fetch('/push/vapid-public-key', { headers: { 'Accept': 'application/json' } });
                const keyData = await keyResponse.json();
                if (!keyData.enabled) {
                    alert('Notifikasi push belum dikonfigurasi oleh administrator.');
                    return;
                }

                subscription = await serviceWorkerRegistration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(keyData.publicKey),
                });
                const subscriptionJson = subscription.toJSON();

                const response = await fetch('/push/subscription', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(subscriptionJson),
                });
                if (!response.ok) throw new Error('Gagal menyimpan langganan notifikasi.');
                await refreshPushState();
            } catch (error) {
                alert(error.message || 'Perangkat tidak dapat mengaktifkan notifikasi.');
            }
        });
    })();
    </script>
</body>
</html>
