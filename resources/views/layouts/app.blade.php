<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Rekomendasi Lomba')</title>

    {{-- Favicon Logo TI --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo ti.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    {{-- Google Font: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* ============ VARIABLES & ROOT ============ */
        :root {
            --primary: #081F5C;
            --primary-dark: #05143d;
            --primary-light: #eff6ff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f1f5fa;
            --bg-card: #ffffff;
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

        /* ============ BASE ============ */
        body {
            background: var(--bg-body);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            margin: 0;
        }

        /* ============ NAVBAR BASE ============ */
        .navbar-guest {
            background: #ffffff;
            border-bottom: 1.5px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            padding: 14px 0;
            transition: all 0.25s ease;
        }
        .navbar-brand-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .navbar-brand-wrapper img {
            height: 38px;
            width: auto;
            object-fit: contain;
        }
        .brand-text-col {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }
        .brand-title {
            font-weight: 800;
            font-size: 14px;
            color: #1e293b;
            letter-spacing: 0.5px;
        }
        .brand-sub {
            font-size: 10px;
            font-weight: 700;
            color: #081F5C;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        .navbar-guest .nav-link {
            font-size: 13.5px;
            font-weight: 600;
            color: #475569;
            padding: 7px 12px;
            border-radius: 6px;
            background: transparent !important;
            transition: all 0.18s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .navbar-guest .nav-link:hover {
            color: #081F5C;
            background: rgba(8, 31, 92, 0.05) !important;
        }
        .navbar-guest .nav-link.active {
            color: #081F5C !important;
            font-weight: 800;
            background: rgba(8, 31, 92, 0.08) !important;
        }
        .navbar-nav .dropdown:hover > .dropdown-menu {
            display: block;
            margin-top: 0;
        }

        .nav-search-btn {
            color: #64748b;
            font-size: 14px;
            padding: 6px 10px;
            border-radius: 6px;
            transition: 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .nav-search-btn:hover {
            color: #081F5C;
            background: rgba(8, 31, 92, 0.06);
        }
        .nav-divider-v {
            width: 1px;
            height: 18px;
            background: #cbd5e1;
            margin: 0 4px;
        }
        .btn-portal-login {
            background: #081F5C;
            color: #ffffff !important;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.18s ease;
            box-shadow: 0 1px 3px rgba(8, 31, 92, 0.2);
        }
        .btn-portal-login:hover {
            background: #0c2b7d;
            transform: translateY(-1px);
        }

        /* ============ NAVBAR IKN EDITORIAL OVERLAY (ON HOMEPAGE) ============ */
        .navbar-hero-ikn {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: transparent !important;
            border-bottom: none !important;
            box-shadow: none !important;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            padding: 18px 0;
        }
        .navbar-hero-ikn .navbar-brand-wrapper img {
            filter: none;
        }
        .navbar-hero-ikn .brand-title {
            color: #ffffff !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.75);
        }
        .navbar-hero-ikn .brand-sub {
            color: #ffffff !important;
            opacity: 0.92;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.75);
        }
        .navbar-hero-ikn .nav-link {
            color: rgba(255, 255, 255, 0.95) !important;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.75);
            font-size: 14px;
        }
        .navbar-hero-ikn .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.18) !important;
        }
        .navbar-hero-ikn .nav-link.active {
            color: #ffffff !important;
            font-weight: 800;
            background: rgba(255, 255, 255, 0.22) !important;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
        @media (max-width: 991.98px) {
            .navbar-hero-ikn .navbar-collapse {
                background: rgba(4, 13, 38, 0.95);
                border-radius: 10px;
                padding: 16px;
                margin-top: 10px;
                border: 1px solid rgba(255, 255, 255, 0.15);
            }
        }
        .navbar-hero-ikn .btn-portal-login {
            background: #081F5C !important;
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(8, 31, 92, 0.40);
            text-shadow: none;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            transition: all 0.2s ease;
        }
        .navbar-hero-ikn .btn-portal-login:hover {
            background: #0c2b7d !important;
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.6) !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(8, 31, 92, 0.50);
        }

        /* ============ HERO (CLEAN, SOLID, GROUNDED) ============ */
        .hero {
            background: #ffffff;
            padding: 42px 20px 36px;
            border-bottom: 1.5px solid #e2e8f0;
        }
        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #081F5C;
            background: transparent !important;
            border: none !important;
            border-bottom: 2px solid #081F5C !important;
            padding: 0 0 5px 0 !important;
            border-radius: 0 !important;
            margin-bottom: 14px;
            text-transform: uppercase;
        }
        .hero-title {
            font-weight: 800;
            font-size: 36px;
            color: #0f172a;
            line-height: 1.25;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }
        .hero-title span {
            color: #081F5C;
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 28px;
            }
        }
        .hero-desc {
            font-size: 13.5px;
            color: #64748b;
            max-width: 580px;
            margin: 0 auto 20px;
            line-height: 1.55;
        }
        .hero-btn-primary {
            background: #081F5C;
            color: #ffffff !important;
            border: 1px solid #081F5C;
            font-weight: 700;
            font-size: 13px;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
        }
        .hero-btn-primary:hover {
            background: #0c2b7d;
            border-color: #0c2b7d;
            color: #ffffff !important;
        }
        .hero-btn-secondary {
            background: #ffffff;
            color: #1e293b !important;
            border: 1.5px solid #cbd5e1;
            font-weight: 700;
            font-size: 13px;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .hero-btn-secondary:hover {
            background: #f8fafc;
            border-color: #081F5C;
            color: #081F5C !important;
        }

        /* ============ CARD PANEL (MODEL DASHBOARD ADMIN) ============ */
        .panel {
            background: #ffffff !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
        }
        .panel-header-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .panel-title {
            font-weight: 800;
            font-size: 16px;
            color: #0f172a;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .panel-subtitle {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
            margin-bottom: 0;
        }
        .btn-panel-action {
            border: 1.5px solid #cbd5e1 !important;
            background: #ffffff !important;
            color: #1e293b !important;
            border-radius: 8px;
            font-weight: 700;
            font-size: 11.5px;
            padding: 6px 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.15s;
        }
        .btn-panel-action:hover {
            background: #f8fafc !important;
            color: #081F5C !important;
            border-color: #081F5C !important;
        }

        /* ============ STATUS CARDS PIPIH (MODEL DASHBOARD ADMIN) ============ */
        .status-card-pipih {
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            height: 100%;
            background: #ffffff !important;
            border: 1.5px solid #e2e8f0 !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }
        .status-card-pipih:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        .status-card-pipih .icon-box {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #ffffff !important;
            flex-shrink: 0;
            border: none !important;
        }
        .status-card-pipih.biru .icon-box {
            background: #081F5C !important;
        }
        .status-card-pipih.hijau .icon-box {
            background: #047857 !important;
        }
        .status-card-pipih.merah .icon-box,
        .status-card-pipih.pink .icon-box {
            background: #b91c1c !important;
        }
        .status-card-pipih.amber .icon-box {
            background: #b45309 !important;
        }
        .status-card-pipih .card-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }
        .status-card-pipih .number {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 2px;
            letter-spacing: -0.5px;
            color: #0f172a !important;
        }
        .status-card-pipih .label {
            font-size: 11.5px;
            font-weight: 600;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #64748b !important;
        }

        /* ============ TOPBAR / HEADER DASHBOARD ============ */
        .topbar-title {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 13.5px;
            font-weight: 800;
            color: #0f172a;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
            margin-bottom: 4px;
        }
        .topbar-title i {
            color: #081F5C;
        }
        .topbar-sub {
            color: #64748b;
            font-size: 11.5px;
            margin: 0;
            padding-left: 2px;
            font-weight: 500;
        }

        /* ============ GRAFIK (SOLID BLUE TANPA TRANSPARANSI) ============ */
        .chart-wrapper {
            background: #ffffff;
            border-radius: 10px;
            padding: 14px 14px 6px;
            height: 260px;
            border: 1.5px solid #e2e8f0;
            position: relative;
        }
        .chart-badge-info {
            background: #081F5C;
            color: #ffffff !important;
            border: none;
            font-size: 10.5px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .chart-badge-info i {
            color: #ffffff !important;
        }

        /* ============ TABLE LOMBA (MODEL DASHBOARD ADMIN) ============ */
        .table-wrap-guest {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
        }
        .table-lomba {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }
        .table-lomba thead th {
            font-size: 10.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 11px 14px;
            background: #f8fafc;
            border-bottom: 1.5px solid #e2e8f0;
            text-align: left;
        }
        .table-lomba tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            background: #ffffff;
            font-size: 12px;
        }
        .table-lomba tbody tr:hover td {
            background: #f8fbff;
        }
        .table-lomba tbody tr:last-child td {
            border-bottom: none;
        }
        .lomba-nama {
            font-weight: 700;
            font-size: 12.5px;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .tingkat-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 4px;
            display: inline-block;
            margin-left: 6px;
            vertical-align: middle;
            border: none;
            color: #ffffff !important;
            line-height: 1.2;
        }
        .tingkat-aktif    { background: #047857; }
        .tingkat-nasional { background: #081F5C; }
        .tingkat-provinsi { background: #b45309; }
        .tingkat-regional { background: #312e81; }
        .tingkat-selesai  { background: #64748b; }

        .lomba-penyelenggara {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .deadline-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2.5px 8px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 10.5px;
            border: none;
            color: #ffffff !important;
            line-height: 1.2;
        }
        .deadline-pill i { color: #ffffff !important; }
        .deadline-pill.selesai { background: #64748b; }
        .deadline-pill.aktif   { background: #081F5C; }
        .deadline-pill.mepet   { background: #b45309; }

        .status-badge-open {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2.5px 8px;
            border-radius: 4px;
            background: #047857;
            color: #ffffff !important;
            border: none;
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1.2;
        }
        .status-badge-closed {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2.5px 8px;
            border-radius: 4px;
            background: #64748b;
            color: #ffffff !important;
            border: none;
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1.2;
        }
        .btn-action-detail {
            background: #081F5C;
            color: #ffffff !important;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            padding: 4px 10px;
            border-radius: 4px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            transition: all 0.15s ease;
        }
        .btn-action-detail:hover {
            background: #0c2b7d;
            color: #ffffff !important;
        }

        /* ============ SECTION LOMBA ============ */
        .section-lomba {
            text-align: center;
            margin-bottom: 30px;
        }
        .section-lomba h3 {
            font-weight: 800;
            font-size: 24px;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .section-lomba p {
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 14px;
        }
        .section-lomba .garis {
            width: 320px;
            height: 4px;
            background: #081F5C;
            border-radius: 4px;
            margin: 12px auto 0;
        }

        /* ============ CARD LOMBA (5 KOLOM UNGGULAN) ============ */
        .card-lomba {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all 0.2s ease;
            height: 100%;
            min-height: 96px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }
        .card-lomba:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(8, 31, 92, 0.12);
            border-color: #081F5C;
        }
        .card-lomba .lomba-info {
            flex: 1;
            text-align: left;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card-lomba .lomba-nama {
            font-size: 13.5px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 3px;
            line-height: 1.25;
        }
        .card-lomba .lomba-desc {
            font-size: 11px;
            color: #64748b;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ============ FORM ASSESMEN ============ */
        .assesmen-hero {
            text-align: center;
            padding: 40px 20px 24px;
        }
        .assesmen-hero .badge-top {
            background: transparent !important;
            color: #081F5C;
            border: none !important;
            border-bottom: 2px solid #081F5C !important;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.8px;
            padding: 0 0 5px 0 !important;
            border-radius: 0 !important;
            text-transform: uppercase;
            margin-bottom: 14px;
            display: inline-block;
        }
        .assesmen-hero h1 {
            font-weight: 800;
            font-size: 32px;
            color: #0f172a;
            line-height: 1.2;
        }
        .assesmen-hero p {
            color: #64748b;
            font-size: 13.5px;
            margin-top: 8px;
        }

        .form-container {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 16px;
        }
        .form-section {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px 28px;
            margin-bottom: 22px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .form-section h5 {
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 18px;
            color: #0f172a;
            padding-bottom: 12px;
            border-bottom: 1.5px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-section label {
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
            font-family: inherit;
        }
        .form-control:focus, .form-select:focus {
            border-color: #081F5C;
            box-shadow: 0 0 0 3px rgba(8, 31, 92, 0.12);
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px;
        }
        .check-item {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .check-item:hover {
            background: #f1f5fa;
            border-color: #081F5C;
        }
        .check-item input[type="checkbox"],
        .check-item input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #081F5C;
            cursor: pointer;
            margin: 0;
            flex-shrink: 0;
        }
        .check-item .icon {
            font-size: 18px;
            color: #081F5C;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
        }
        .check-item .label {
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .btn-submit-assesmen {
            background: #081F5C;
            color: #ffffff !important;
            border: none;
            padding: 13px 44px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            display: block;
            margin: 30px auto 60px;
            box-shadow: 0 4px 14px rgba(8, 31, 92, 0.25);
            transition: all 0.18s ease;
        }
        .btn-submit-assesmen:hover {
            background: #0c2b7d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8, 31, 92, 0.35);
            color: #ffffff;
        }

        /* ============ FOOTER ============ */
        .footer-guest {
            background: #081F5C;
            color: #cbd5e1;
            padding: 30px 20px;
            text-align: center;
            font-size: 13px;
            border-top: 1px solid #05143d;
            margin-top: 60px;
        }
        .footer-guest a {
            color: #ffffff;
            text-decoration: underline;
        }
        .footer-guest a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    {{-- NAVBAR (MINIMALIST & CLEAN) --}}
    <nav class="navbar navbar-guest {{ request()->is('/') ? 'navbar-hero-ikn' : '' }}">
        <div class="container-xl px-3 px-md-4 d-flex align-items-center justify-content-between position-relative">

            {{-- KIRI: LOGO TI & BRAND --}}
            <a class="navbar-brand-wrapper" href="/">
                <img src="{{ asset('images/logo ti.png') }}"
                    alt="Logo TI"
                    onerror="this.style.display='none'">
                <div class="brand-text-col">
                    <span class="brand-title">TEKNOLOGI INFORMASI</span>
                    <span class="brand-sub">KOMPETIQ • POLITALA</span>
                </div>
            </a>

            {{-- TENGAH: MATEMATIS PAS DI TENGAH LAYAR/CONTAINER --}}
            @if(!request()->is('/'))
                <ul class="navbar-nav d-none d-md-flex flex-row align-items-center gap-1 gap-md-2 my-0 position-absolute start-50 translate-middle-x">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('assesmen*') ? 'active' : '' }}" href="/assesmen">
                            Asesmen Minat
                        </a>
                    </li>
                </ul>
            @endif

            {{-- KANAN: TOMBOL MASUK --}}
            <div class="d-flex align-items-center">
                <a class="btn-portal-login" href="/login">
                    <i class="bi bi-box-arrow-in-right"></i> <span>Masuk</span>
                </a>
            </div>

        </div>
    </nav>

    {{-- FLASH MESSAGES --}}
    @if(session('success') || session('error'))
    <div class="container mt-3" style="position: relative; z-index: 105; max-width: 860px;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert" style="border-radius: 10px; font-weight: 600; font-size: 13.5px;">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <div class="flex-grow-1">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert" style="border-radius: 10px; font-weight: 600; font-size: 13.5px;">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                <div class="flex-grow-1">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
    @endif

    {{-- CONTENT --}}
    @yield('content')

    {{-- FOOTER --}}
    <footer class="footer-guest">
        <div class="container">
            <div class="fw-bold text-white mb-1">
                Sistem Rekomendasi Peserta Lomba Mahasiswa Teknologi Informasi
            </div>
            <div>
                &copy; {{ date('Y') }} Politeknik Negeri Tanah Laut &bull; Program Studi Teknologi Informasi
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @yield('scripts')
</body>
</html>