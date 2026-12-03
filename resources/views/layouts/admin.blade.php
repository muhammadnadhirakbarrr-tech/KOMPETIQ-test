<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin')</title>

    {{-- Favicon Logo TI --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo ti.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #081F5C;
            --primary-dark: #05143d;
            --primary-light: #eff6ff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f1f5fa;
            --border: #e2e8f0;
            --card-shadow: 0 2px 12px 0 rgba(15, 23, 42, 0.05);
            --bs-primary: #081F5C;
            --bs-primary-rgb: 8, 31, 92;
        }
        .text-primary {
            color: #081F5C !important;
        }
        .btn-primary {
            background-color: #081F5C !important;
            border-color: #081F5C !important;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: #0c2b7d !important;
            border-color: #0c2b7d !important;
        }
        html {
            overflow-y: scroll;
            scrollbar-gutter: stable;
        }
        body {
            background: var(--bg-body);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            margin: 0;
        }
        body.modal-open {
            padding-right: 0 !important;
        }
        .modal {
            padding-right: 0 !important;
        }

        /* ============ LAYOUT ============ */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ============ SIDEBAR (DARK NAVY #081F5C) ============ */
        .sidebar {
            width: 185px;
            background: #081F5C;
            border-right: 1.5px solid rgba(255, 255, 255, 0.08);
            padding: 14px 10px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            box-shadow: 2px 0 16px rgba(8, 31, 92, 0.12);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 800;
            font-size: 12px;
            color: #ffffff;
            text-decoration: none;
            margin-bottom: 20px;
            padding: 4px 6px;
            background: transparent;
            border: none;
        }
        .sidebar-brand img {
            height: 28px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }
        .sidebar-brand-title {
            font-weight: 800;
            font-size: 10px;
            color: #ffffff;
            letter-spacing: 0.2px;
        }
        .sidebar-brand-sub {
            font-size: 8px;
            font-weight: 700;
            color: #ffffff;
            opacity: 0.85;
            letter-spacing: 0.6px;
            margin-top: 1px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
        }
        .sidebar-menu li {
            margin-bottom: 3px;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6.5px 8px;
            border-radius: 7px;
            color: #ffffff;
            text-decoration: none;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
            transition: all 0.18s ease;
        }
        .sidebar-menu a .menu-icon {
            font-size: 13.5px;
            width: 16px;
            text-align: center;
            color: #ffffff;
            transition: transform 0.18s ease, color 0.18s ease;
        }
        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            transform: translateX(2px);
        }
        .sidebar-menu a:hover .menu-icon {
            color: #ffffff;
            transform: scale(1.08);
        }
        .sidebar-menu a.active {
            background: #dbeafe;
            color: #081F5C !important;
            font-weight: 800;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        .sidebar-menu a.active .menu-icon {
            color: #081F5C !important;
        }

        .sidebar-bottom {
            border-top: 1.5px solid rgba(255, 255, 255, 0.12);
            padding-top: 8px;
            margin-top: 8px;
        }
        .sidebar-bottom a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6.5px 8px;
            border-radius: 7px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 10.5px;
            font-weight: 600;
            transition: 0.15s;
        }
        .sidebar-bottom a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }
        .sidebar-bottom a.logout {
            color: #f87171;
            font-weight: 700;
        }
        .sidebar-bottom a.logout:hover {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
        }

        /* ============ MAIN CONTENT ============ */
        .main-content {
            flex: 1;
            padding: 8px 24px 24px;
            overflow-x: hidden;
            background-color: var(--bg-body);
        }

        /* ============ TOPBAR APP NAVIGATION ============ */
        .admin-topbar-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 0 14px;
            margin-bottom: 16px;
            border-bottom: 1.5px solid #e2e8f0;
            gap: 16px;
            flex-wrap: wrap;
        }
        .admin-topbar-nav.topbar-kelola {
            padding: 10px 0 14px;
        }
        .topbar-left-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
            flex: 1;
            min-width: 240px;
        }
        .topbar-nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .notif-wrapper {
            position: relative;
        }
        .btn-notif {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            font-size: 16px;
            position: relative;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-notif:hover {
            background: #f8fafc;
            color: #081F5C;
            border-color: #cbd5e1;
        }
        .badge-notif {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #b91c1c;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 800;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }
        .user-nav-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            padding: 5px 12px 5px 6px;
            border-radius: 8px;
            border: 1.5px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            text-decoration: none !important;
        }
        .user-nav-pill:hover,
        .user-nav-pill[aria-expanded="true"] {
            background: #f8fafc;
            border-color: #cbd5e1;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .user-avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            background: #081F5C;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .user-nav-details {
            text-align: left;
            line-height: 1.15;
        }
        .user-nav-email {
            font-size: 11.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .user-nav-role {
            font-size: 9.5px;
            color: #64748b;
            font-weight: 600;
        }
        .user-chevron {
            font-size: 11px;
            color: #94a3b8;
            transition: transform 0.2s ease;
        }
        .user-nav-pill[aria-expanded="true"] .user-chevron {
            transform: rotate(180deg);
        }

        /* Dropdown Menu Profile */
        .dropdown-profile-menu {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 0;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 8px 10px -6px rgba(15, 23, 42, 0.08);
            width: max-content;
            min-width: 270px;
            max-width: 360px;
            margin-top: 6px !important;
            overflow: hidden;
        }
        .profile-menu-header {
            padding: 12px 16px;
            background: #ffffff;
        }
        .dropdown-profile-body {
            padding: 6px;
        }
        .dropdown-profile-divider {
            height: 0;
            margin: 0;
            border-top: 1px solid #e2e8f0;
            opacity: 1;
        }
        .dropdown-profile-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            border-radius: 6px;
            transition: all 0.12s ease;
            text-decoration: none;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
        }
        .dropdown-profile-item:hover {
            background: #f1f5f9;
            color: #081F5C;
        }
        .dropdown-profile-item.logout-item {
            color: #dc2626;
        }
        .dropdown-profile-item.logout-item:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        /* ============ PAGE TITLE ROW ============ */
        .page-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 4px;
        }
        .page-main-title {
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 1px 0;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.2;
        }
        .page-main-sub {
            font-size: 12px;
            color: #64748b;
            margin: 0;
            font-weight: 500;
            line-height: 1.3;
        }
        .page-header-meta {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }
        .meta-date {
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .meta-date i {
            font-size: 15px;
            color: #64748b;
        }
        .meta-time {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* ============ CARD PANEL ============ */
        .panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 20px;
        }
        .panel-title {
            font-weight: 800;
            font-size: 20px;
            color: var(--text-main);
            margin-bottom: 20px;
        }

        /* ============ STATUS CARDS ============ */
        .status-card {
            border-radius: 14px;
            padding: 22px 16px;
            text-align: center;
            height: 100%;
        }
        .status-card .icon {
            font-size: 26px;
            margin-bottom: 8px;
            opacity: 0.85;
        }
        .status-card .number {
            font-size: 36px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 8px;
            color: var(--text-main);
        }
        .status-card .label {
            font-size: 13px;
            color: var(--text-muted);
        }
        .status-card.biru  { background: #eef4ff; border: 2px solid #93c5fd; }
        .status-card.hijau { background: #eefbf3; border: 2px solid #86efac; }
        .status-card.pink  { background: #fdeef0; border: 2px solid #fca5a5; }

        /* ============ GRAFIK ============ */
        .chart-wrapper {
            padding: 20px 0 0;
            height: 280px;
        }

        /* ============ TABLE LOMBA ============ */
        .table-lomba {
            width: 100%;
            border-collapse: collapse;
        }
        .table-lomba thead th {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 12px;
            border-bottom: 2px solid var(--border);
            text-align: left;
        }
        .table-lomba tbody td {
            padding: 18px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
            vertical-align: middle;
        }
        .table-lomba tbody tr:last-child td {
            border-bottom: none;
        }
        .table-lomba tbody tr:hover {
            background: #fafbfc;
        }
        .lomba-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .lomba-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .lomba-nama {
            font-weight: 700;
            font-size: 13px;
            color: var(--text-main);
        }
        .lomba-penyelenggara {
            font-size: 11px;
            color: var(--text-muted);
        }
        .cell-sisa {
            font-weight: 700;
            color: var(--text-main);
            font-size: 13px;
        }
        .cell-sisa-date {
            font-size: 11px;
            color: var(--text-muted);
        }
        .cell-kandidat {
            font-weight: 700;
            font-size: 13px;
            color: var(--text-main);
        }
        .cell-tim {
            font-size: 11px;
            color: var(--text-muted);
        }
        .status-dot {
            display: inline-block;
            width: 6px;
            height: 6px;
            background: var(--text-main);
            border-radius: 50%;
            margin-right: 8px;
            vertical-align: middle;
        }
        .btn-detail {
            color: var(--text-main);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
        .btn-detail:hover {
            color: var(--primary);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="admin-wrapper">

        {{-- ================= SIDEBAR ================= --}}
        <aside class="sidebar">

            <div>
                {{-- Brand --}}
                <a href="/admin/dashboard" class="sidebar-brand">
                    <img src="{{ asset('images/logo ti.png') }}"
                         alt="Logo"
                         onerror="this.style.display='none'">
                    <div class="sidebar-brand-text">
                        <span class="sidebar-brand-title">TEKNOLOGI INFORMASI</span>
                        <span class="sidebar-brand-sub">KOMPETIQ • POLITALA</span>
                    </div>
                </a>

                {{-- Menu --}}
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" 
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-fill menu-icon icon-dashboard"></i> DASHBOARD
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.rekomendasi') }}" 
                        class="{{ request()->routeIs('admin.rekomendasi*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-data-fill menu-icon icon-rekomendasi"></i> REKOMENDASI
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.minat') }}" 
                        class="{{ request()->routeIs('admin.minat') ? 'active' : '' }}">
                            <i class="bi bi-lightbulb-fill menu-icon icon-minat"></i> {{ session('user.role') === 'admin' ? 'KELOLA MINAT' : 'DATA MINAT' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.skill') }}" 
                        class="{{ request()->routeIs('admin.skill*') ? 'active' : '' }}">
                            <i class="bi bi-tools menu-icon icon-skill"></i> {{ session('user.role') === 'admin' ? 'KELOLA SKILL' : 'DATA SKILL' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.lomba') }}" 
                        class="{{ request()->routeIs('admin.lomba') ? 'active' : '' }}">
                            <i class="bi bi-trophy-fill menu-icon icon-lomba"></i> {{ session('user.role') === 'admin' ? 'KELOLA LOMBA' : 'DATA LOMBA' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.asesmen') }}" 
                        class="{{ request()->routeIs('admin.asesmen') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-check-fill menu-icon icon-asesmen"></i> {{ session('user.role') === 'admin' ? 'KELOLA ASESMEN' : 'DATA ASESMEN' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.mahasiswa') }}" 
                        class="{{ request()->routeIs('admin.mahasiswa') ? 'active' : '' }}">
                            <i class="bi bi-people-fill menu-icon icon-mahasiswa"></i> {{ session('user.role') === 'admin' ? 'KELOLA MAHASISWA' : 'DATA MAHASISWA' }}
                        </a>
                    </li>
                    @if(session('user.role') === 'admin')
                    <li>
                        <a href="{{ route('admin.tpk') }}" 
                        class="{{ request()->routeIs('admin.tpk*') ? 'active' : '' }}">
                            <i class="bi bi-calculator-fill menu-icon"></i> SISTEM TPK
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.kriteria') }}" 
                        class="{{ request()->routeIs('admin.kriteria*') ? 'active' : '' }}">
                            <i class="bi bi-sliders menu-icon"></i> KELOLA KRITERIA
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            {{-- Bottom --}}
            <div class="sidebar-bottom">
                <a href="/logout" class="logout">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>

        </aside>

        {{-- ================= MAIN ================= --}}
        <main class="main-content">

            {{-- Modern App Navigation Bar (Top Bar) --}}
            <div class="admin-topbar-nav {{ (request()->routeIs('admin.dashboard*') || request()->is('admin/dashboard*') || request()->routeIs('admin.rekomendasi*') || request()->is('admin/rekomendasi*')) ? '' : 'topbar-kelola' }}">
                {{-- KIRI: JUDUL HALAMAN & KETERANGAN (SETARA DENGAN BAGIAN PROFIL) --}}
                <div class="topbar-left-content">
                    @hasSection('custom_header')
                        @yield('custom_header')
                    @else
                        <h1 class="page-main-title">
                            @hasSection('topbar_title')
                                @yield('topbar_title')
                            @else
                                {{ match(session('user.role')) {
                                    'koordinator' => 'Dashboard Koordinator',
                                    'dosen' => 'Dashboard Kemahasiswaan',
                                    default => 'Dashboard Admin',
                                } }}
                            @endif
                        </h1>
                        <p class="page-main-sub">
                            @yield('topbar_sub', 'Monitoring dan kelola Sistem Rekomendasi Peserta Lomba Teknologi Informasi')
                        </p>
                    @endif
                </div>

                {{-- KANAN: PROFIL --}}
                <div class="topbar-nav-actions">
                    {{-- Dropdown Akun Global --}}
                    <div class="dropdown">
                        <div class="user-nav-pill" data-bs-toggle="dropdown" aria-expanded="false" role="button">
                            <div class="user-avatar-circle">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div class="user-nav-details">
                                <div class="user-nav-email">{{ session('user.email', session('user.nama', 'admin@ti.politala.ac.id')) }}</div>
                                <div class="user-nav-role">
                                    @if(session('user.role') === 'koordinator')
                                        Koordinator
                                    @elseif(session('user.role') === 'dosen')
                                        Kemahasiswaan
                                    @else
                                        Admin
                                    @endif
                                </div>
                            </div>
                            <i class="bi bi-chevron-down user-chevron"></i>
                        </div>

                        <ul class="dropdown-menu dropdown-menu-end dropdown-profile-menu">
                            {{-- Header Akun --}}
                            <li class="profile-menu-header">
                                <div class="fw-bold text-dark" style="font-size: 13px; line-height: 1.35; word-break: break-word;">{{ session('user.nama', 'Pengguna Sistem') }}</div>
                                <div class="text-muted" style="font-size: 11px; word-break: break-all; margin-top: 2px;">{{ session('user.email', 'admin@ti.politala.ac.id') }}</div>
                                <div class="text-muted mt-1" style="font-size: 11px; font-weight: 600;">
                                    {{ session('user.role') === 'koordinator' ? 'Koordinator' : (session('user.role') === 'dosen' ? 'Kemahasiswaan' : 'Admin') }}
                                </div>
                            </li>

                            <li><hr class="dropdown-profile-divider"></li>

                            <li class="dropdown-profile-body">
                                {{-- Menu Detail Akun --}}
                                <button type="button" class="dropdown-profile-item" data-bs-toggle="modal" data-bs-target="#modalDetailAkun">
                                    <i class="bi bi-person-badge text-primary" style="font-size: 14px;"></i>
                                    <span>Detail Akun</span>
                                </button>

                                {{-- Menu Logout --}}
                                <a href="/logout" class="dropdown-profile-item logout-item mt-1">
                                    <i class="bi bi-box-arrow-right" style="font-size: 14px;"></i>
                                    <span>Keluar (Logout)</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Konten --}}
            @yield('content')

        </main>
    </div>

    {{-- ================= FLOATING TOAST NOTIFICATION CONTAINER ================= --}}
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 10050;">
        @if(session('success'))
            <div id="toastSuccess" class="toast align-items-center text-white border-0 shadow-lg" style="background: #16a34a; border-radius: 10px;" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex align-items-center p-2">
                    <div class="toast-body d-flex align-items-center gap-2" style="font-weight: 700; font-size: 13px;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div id="toastError" class="toast align-items-center text-white border-0 shadow-lg" style="background: #dc2626; border-radius: 10px;" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex align-items-center p-2">
                    <div class="toast-body d-flex align-items-center gap-2" style="font-weight: 700; font-size: 13px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div id="toastValidation" class="toast align-items-center text-white border-0 shadow-lg" style="background: #dc2626; border-radius: 10px;" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex align-items-start p-2">
                    <div class="toast-body" style="font-size: 12.5px;">
                        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
                            <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                            <span>Gagal Memproses Data:</span>
                        </div>
                        <ul class="mb-0 ps-3" style="font-weight: 500;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 mt-2" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    {{-- ================= MODAL: DETAIL AKUN PENGGUNA (GLOBAL) ================= --}}
    <div class="modal fade" id="modalDetailAkun" tabindex="-1" aria-labelledby="modalDetailAkunLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
            <div class="modal-content" style="border-radius: 14px; border: none; overflow: hidden; box-shadow: 0 15px 35px rgba(8, 31, 92, 0.2);">
                <div class="modal-header py-3 px-4" style="background: #081F5C; color: #ffffff; border: none;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle fs-5 text-white"></i>
                        <h5 class="modal-title fw-bold text-white mb-0" id="modalDetailAkunLabel" style="font-size: 15px;">Informasi Akun</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.85;"></button>
                </div>
                <div class="modal-body p-4" style="background: #ffffff;">
                    <div class="text-center mb-3">
                        <div style="width: 52px; height: 52px; background: #eff6ff; color: #081F5C; border: 2px solid #bfdbfe; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800;">
                            {{ strtoupper(substr(session('user.nama', 'A'), 0, 1)) }}
                        </div>
                        <h6 class="fw-bold text-dark mt-2 mb-0" style="font-size: 14px; line-height: 1.35; word-break: break-word;">{{ session('user.nama', 'Pengguna Sistem') }}</h6>
                        <div class="text-muted mt-1" style="font-size: 11.5px; font-weight: 600;">
                            {{ session('user.role') === 'koordinator' ? 'Koordinator' : (session('user.role') === 'dosen' ? 'Kemahasiswaan' : 'Admin') }}
                        </div>
                    </div>

                    <div class="p-3 rounded-3" style="background: #f8fafc; border: 1.5px solid #e2e8f0;">
                        <div class="d-flex flex-column gap-2.5" style="font-size: 12px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted text-nowrap me-2">Email:</span>
                                <span class="fw-bold text-dark text-end" style="font-size: 12px; word-break: break-all;">{{ session('user.email', '-') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted text-nowrap me-2">Politala ID / NIP:</span>
                                <span class="fw-bold text-dark text-end" style="font-size: 12px;">{{ session('user.politala_id', session('user.id', '-')) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted text-nowrap me-2">Peran Hak Akses:</span>
                                <span class="fw-bold text-dark text-end" style="font-size: 12px;">{{ session('user.role') === 'koordinator' ? 'Koordinator' : (session('user.role') === 'dosen' ? 'Kemahasiswaan' : 'Admin') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted text-nowrap me-2">Status Login:</span>
                                <div class="text-end">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2.5" style="font-size: 10px; font-weight: 700;">
                                        <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2.5 px-4 d-flex justify-content-between" style="border-top: 1.5px solid #f1f5f9; background: #f8fafc;">
                    <a href="/logout" class="btn btn-outline-danger btn-sm fw-bold px-3 py-1.5" style="border-radius: 6px; font-size: 12px;">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm px-3.5 py-1.5 fw-bold" data-bs-dismiss="modal" style="border-radius: 6px; font-size: 12px;">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toastSuccessEl = document.getElementById('toastSuccess');
            if (toastSuccessEl) {
                const toast = new bootstrap.Toast(toastSuccessEl, { delay: 4000 });
                toast.show();
            }
            const toastErrorEl = document.getElementById('toastError');
            if (toastErrorEl) {
                const toast = new bootstrap.Toast(toastErrorEl, { delay: 5000 });
                toast.show();
            }
            const toastValidationEl = document.getElementById('toastValidation');
            if (toastValidationEl) {
                const toast = new bootstrap.Toast(toastValidationEl, { delay: 6000 });
                toast.show();
            }
        });
    </script>

    @yield('scripts')
</body>
</html>