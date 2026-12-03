@extends('layouts.admin')

@php
    $dashboardTitle = match(session('user.role')) {
        'koordinator' => 'Dashboard Koordinator',
        'dosen' => 'Dashboard Kemahasiswaan',
        default => 'Dashboard Admin',
    };
@endphp
@section('title', $dashboardTitle)

@section('topbar_title', $dashboardTitle)
@section('topbar_sub', 'Monitoring dan kelola Sistem Rekomendasi Peserta Lomba Teknologi Informasi')

@section('content')

<style>
    /* ============ DASHBOARD PANELS ============ */
    .dashboard-panel {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .panel-header-flex {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        gap: 12px;
        flex-wrap: wrap;
    }
    .panel-heading-title {
        font-weight: 800;
        font-size: 15.5px;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .panel-heading-title i {
        color: #081F5C;
        font-size: 17px;
    }
    .panel-heading-sub {
        font-size: 11.5px;
        color: #64748b;
        margin: 2px 0 0 0;
        font-weight: 500;
    }
    .btn-panel-outline {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #334155 !important;
        font-size: 11.5px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-panel-outline:hover {
        background: #f8fafc;
        border-color: #081F5C;
        color: #081F5C !important;
    }

    /* ============ 3 STAT CARDS (LEBIH PIPIH / SLIM & SOLID) ============ */
    .stat-card-custom {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 13px;
        height: 100%;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .stat-card-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    .stat-card-custom .stat-icon-squircle {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .stat-icon-blue {
        background: #081F5C;
    }
    .stat-icon-green {
        background: #047857;
    }
    .stat-icon-red {
        background: #b91c1c;
    }
    .stat-card-custom .stat-info-body {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }
    .stat-card-custom .stat-number {
        font-size: 22px;
        font-weight: 800;
        line-height: 1.1;
        color: #0f172a;
        margin-bottom: 1px;
        letter-spacing: -0.4px;
    }
    .stat-card-custom .stat-label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 1px;
        white-space: nowrap;
    }
    .stat-card-custom .stat-subtext {
        font-size: 10.5px;
        font-weight: 600;
        color: #64748b;
        line-height: 1.2;
    }
    .stat-subtext .trend-up {
        color: #047857;
        font-weight: 700;
    }
    .stat-subtext .bold-green {
        color: #047857;
        font-weight: 700;
    }
    .stat-subtext .bold-red {
        color: #b91c1c;
        font-weight: 700;
    }

    /* ============ HORIZONTAL BAR CHART ============ */
    .hbar-chart-container {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 4px;
    }
    .hbar-row {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 5px 8px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        position: relative;
    }
    .hbar-row:hover {
        background: #f8fafc;
    }
    .hbar-label-group {
        display: flex;
        align-items: center;
        width: 270px;
        flex-shrink: 0;
    }
    .hbar-title-text {
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: color 0.15s ease;
    }
    .hbar-row:hover .hbar-title-text {
        color: #081F5C;
        font-weight: 700;
    }
    .hbar-track-wrap {
        flex: 1;
        position: relative;
        display: flex;
        align-items: center;
        height: 18px;
    }
    .hbar-fill-bar {
        height: 14px;
        background: #081F5C;
        border-radius: 4px;
        transition: width 0.35s ease, background-color 0.15s ease;
    }
    .hbar-row:hover .hbar-fill-bar {
        background: #0c2b7d;
    }
    .hbar-tip-number {
        margin-left: 10px;
        font-size: 11.5px;
        font-weight: 800;
        color: #081F5C;
        min-width: 20px;
        opacity: 0;
        transform: translateX(-4px);
        transition: opacity 0.15s ease, transform 0.15s ease;
    }
    .hbar-row:hover .hbar-tip-number {
        opacity: 1;
        transform: translateX(0);
    }

    /* Sumbu X Ticks */
    .hbar-axis-row {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 6px;
        padding-top: 6px;
        border-top: 1px solid #f1f5f9;
    }
    .hbar-axis-spacer {
        width: 270px;
        flex-shrink: 0;
    }
    .hbar-axis-ticks {
        flex: 1;
        display: flex;
        justify-content: space-between;
        padding-right: 25px;
    }
    .hbar-tick {
        font-size: 10px;
        color: #94a3b8;
        font-weight: 600;
    }

    .student-pill {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        font-size: 10.5px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* ============ PEMANTAUAN LOMBA TABLE ============ */
    .table-monitoring {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 6px;
    }
    .table-monitoring thead th {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        padding: 10px 12px;
        background: #f8fafc;
        border-bottom: 1.5px solid #e2e8f0;
        text-align: left;
    }
    .table-monitoring thead th:first-child {
        border-top-left-radius: 8px;
        text-align: center;
        width: 44px;
    }
    .table-monitoring thead th:last-child {
        border-top-right-radius: 8px;
        text-align: center;
        width: 70px;
    }
    .table-monitoring tbody td {
        padding: 12px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        vertical-align: middle;
        background: #ffffff;
    }
    .table-monitoring tbody tr:hover td {
        background: #f8fafc;
    }
    .table-monitoring tbody tr:last-child td {
        border-bottom: none;
    }
    .td-number {
        text-align: center;
        font-weight: 700;
        color: #64748b;
    }
    .lomba-name-text {
        font-weight: 700;
        font-size: 12.5px;
        color: #0f172a;
    }
    .lomba-cat-text {
        color: #64748b;
        font-size: 11.5px;
        font-weight: 500;
    }
    .lomba-dates-text {
        color: #334155;
        font-size: 11.5px;
        font-weight: 500;
    }
    .status-badge-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
    }
    .badge-aktif {
        background: #047857;
        color: #ffffff;
    }
    .badge-segera {
        background: #b45309;
        color: #ffffff;
    }
    .btn-table-view {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #334155 !important;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.15s ease;
    }
    .btn-table-view:hover {
        background: #081F5C;
        color: #ffffff !important;
        border-color: #081F5C;
    }

    /* ============ LAYANAN CEPAT WIDGET ============ */
    .layanan-cepat-box {
        border-radius: 12px;
        overflow: hidden;
        border: 1.5px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        height: 100%;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }
    .lc-top-gradient {
        background: #081F5C;
        padding: 22px 20px 18px;
        color: #ffffff;
    }
    .lc-header-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 800;
        font-size: 15px;
        color: #ffffff;
        margin-bottom: 8px;
    }
    .lc-header-title i {
        font-size: 14px;
        color: #fbbf24;
    }
    .lc-desc-text {
        font-size: 12px;
        line-height: 1.5;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 16px;
    }
    .btn-lc-white {
        background: #ffffff;
        color: #081F5C !important;
        font-weight: 700;
        font-size: 12px;
        padding: 7px 16px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
    }
    .btn-lc-white:hover {
        background: #f1f5fa;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        color: #081F5C !important;
    }
    .lc-bottom-white {
        background: #ffffff;
        padding: 16px 20px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex: 1;
        position: relative;
    }
    .lc-illustration-wrap {
        display: flex;
        justify-content: flex-end;
        width: 100%;
        margin-bottom: 4px;
    }
    .lc-quote-text {
        font-size: 12px;
        font-style: italic;
        font-weight: 700;
        color: #081F5C;
        text-align: center;
        margin-bottom: 2px;
    }
    .lc-brand-sub {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-align: center;
    }
</style>

{{-- ================= ROW 1: 3 STAT CARDS ================= --}}
<div class="row g-3 mb-3">
    {{-- Card 1: Mahasiswa Aktif --}}
    <div class="col-md-4">
        <div class="stat-card-custom">
            <div class="stat-icon-squircle stat-icon-blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info-body">
                <div class="stat-number">{{ $stats['mahasiswa_aktif'] }}</div>
                <div class="stat-label">Mahasiswa Aktif</div>
                <div class="stat-subtext">
                    <span class="trend-up">&uarr; 2</span> dari minggu lalu
                </div>
            </div>
        </div>
    </div>

    {{-- Card 2: Sudah Mengisi Asesmen --}}
    <div class="col-md-4">
        <div class="stat-card-custom">
            <div class="stat-icon-squircle stat-icon-green">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div class="stat-info-body">
                <div class="stat-number">{{ $stats['sudah_asesmen'] }}</div>
                <div class="stat-label">Sudah Mengisi Asesmen</div>
                <div class="stat-subtext">
                    <span class="bold-green">{{ $stats['persen_sudah'] }}%</span> dari total mahasiswa
                </div>
            </div>
        </div>
    </div>

    {{-- Card 3: Belum Mengisi Asesmen --}}
    <div class="col-md-4">
        <div class="stat-card-custom">
            <div class="stat-icon-squircle stat-icon-red">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div class="stat-info-body">
                <div class="stat-number">{{ $stats['belum_asesmen'] }}</div>
                <div class="stat-label">Belum Mengisi Asesmen</div>
                <div class="stat-subtext">
                    <span class="bold-red">{{ $stats['persen_belum'] }}%</span> dari total mahasiswa
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= ROW 2: MINAT & BAKAT MAHASISWA ================= --}}
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="dashboard-panel">
            <div class="panel-header-flex">
                <div>
                    <h2 class="panel-heading-title">
                        <i class="bi bi-bar-chart-fill"></i> Minat &amp; Bakat Mahasiswa
                    </h2>
                    <p class="panel-heading-sub">
                        Distribusi bidang minat dan bakat mahasiswa TI Politala berdasarkan hasil asesmen
                    </p>
                </div>
                {{-- Tombol Lihat Semua (Membuka Modal Berisi Seluruh Minat yang Dipilih Mahasiswa) --}}
                <button type="button" class="btn-panel-outline" data-bs-toggle="modal" data-bs-target="#modalSemuaMinat">
                    <i class="bi bi-list-ul"></i> Lihat semua &rarr;
                </button>
            </div>

            {{-- Grafik Horizontal Bar Chart --}}
            <div class="hbar-chart-container">
                @foreach ($chartMinat as $m)
                    <div class="hbar-row" 
                            title="{{ $m['nama'] }}: Dipilih oleh {{ $m['jumlah_dipilih'] }} mahasiswa ({{ $m['persentase'] }}%)">
                        <div class="hbar-label-group">
                            <span class="hbar-title-text" title="{{ $m['nama'] }}">
                                {{ $m['nama'] }}
                            </span>
                        </div>
                        <div class="hbar-track-wrap">
                            {{-- Bar width proporsional terhadap skala maksimum tick --}}
                            <div class="hbar-fill-bar" style="width: {{ ($m['jumlah_dipilih'] / max(1, $chartMaxTick ?? 5)) * 92 }}%;"></div>
                            <span class="hbar-tip-number">{{ $m['jumlah_dipilih'] }}</span>
                        </div>
                    </div>
                @endforeach

                {{-- Sumbu X Ticks Dinamis Sesuai Data Nyata --}}
                <div class="hbar-axis-row">
                    <div class="hbar-axis-spacer"></div>
                    <div class="hbar-axis-ticks">
                        @foreach ($chartTicks as $tick)
                            <span class="hbar-tick">{{ $tick }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= ROW 3: PEMANTAUAN LOMBA (KIRI) + LAYANAN CEPAT (KANAN) ================= --}}
<div class="row g-3">
    {{-- Kiri: Pemantauan Lomba --}}
    <div class="col-lg-8">
        <div class="dashboard-panel">
            <div class="panel-header-flex">
                <div>
                    <h2 class="panel-heading-title">
                        <i class="bi bi-trophy-fill"></i> Pemantauan Lomba
                    </h2>
                    <p class="panel-heading-sub">Daftar kompetisi aktif dan jadwal batas pendaftaran peserta</p>
                </div>
                <a href="{{ route('admin.lomba') }}" class="btn-panel-outline">
                    {{ session('user.role') === 'admin' ? 'Kelola Lomba →' : 'Lihat Lomba →' }}
                </a>
            </div>

            <div class="table-responsive">
                <table class="table-monitoring">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lomba</th>
                            <th>Kategori</th>
                            <th>Tanggal Pendaftaran</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lombas as $lomba)
                            <tr>
                                <td class="td-number">{{ $lomba['no'] }}</td>
                                <td>
                                    <span class="lomba-name-text">{{ $lomba['nama'] }}</span>
                                </td>
                                <td>
                                    <span class="lomba-cat-text">{{ $lomba['kategori'] }}</span>
                                </td>
                                <td>
                                    <span class="lomba-dates-text">{{ $lomba['tanggal_pendaftaran'] }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($lomba['status'] === 'Aktif')
                                        <span class="status-badge-pill badge-aktif">Aktif</span>
                                    @else
                                        <span class="status-badge-pill badge-segera">Segera</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.lomba') }}" class="btn-table-view">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Kanan: Layanan Cepat Widget --}}
    <div class="col-lg-4">
        <div class="layanan-cepat-box">
            {{-- Top Gradient Section --}}
            <div class="lc-top-gradient">
                <div class="lc-header-title">
                    <i class="bi bi-star-fill"></i>
                    <span>Layanan Cepat</span>
                </div>
                <p class="lc-desc-text">
                    Dapatkan rekomendasi lomba yang sesuai dengan minat dan bakat mahasiswa.
                </p>
                <a href="{{ route('admin.rekomendasi') }}" class="btn-lc-white">
                    Lihat Rekomendasi &rarr;
                </a>
            </div>

            {{-- Bottom White Section with Target Graphic & Quote --}}
            <div class="lc-bottom-white">
                <div class="lc-illustration-wrap">
                    {{-- Target / Bullseye SVG Vector Illustration --}}
                    <svg width="105" height="70" viewBox="0 0 105 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        {{-- Concentric Isometric Target Circles --}}
                        <ellipse cx="65" cy="42" rx="34" ry="22" fill="#f8fafc" stroke="#cbd5e1" stroke-width="2"/>
                        <ellipse cx="65" cy="42" rx="25" ry="16" fill="#f1f5fa" stroke="#94a3b8" stroke-width="2"/>
                        <ellipse cx="65" cy="42" rx="16" ry="10" fill="#e2e8f0" stroke="#081F5C" stroke-width="2"/>
                        <ellipse cx="65" cy="42" rx="7" ry="4.5" fill="#081F5C"/>
                        {{-- Arrow piercing bullseye --}}
                        <line x1="88" y1="10" x2="65" y2="42" stroke="#081F5C" stroke-width="3" stroke-linecap="round"/>
                        <polygon points="63,40 65,42 67,40" fill="#081F5C"/>
                        {{-- Arrow fletching --}}
                        <polygon points="88,10 82,6 90,3" fill="#64748b"/>
                        <polygon points="88,10 92,14 96,8" fill="#475569"/>
                        {{-- Sparkles / Stars --}}
                        <path d="M22 28L23.5 32L27.5 33.5L23.5 35L22 39L20.5 35L16.5 33.5L20.5 32Z" fill="#cbd5e1"/>
                        <path d="M12 48L13 50.5L15.5 51.5L13 52.5L12 55L11 52.5L8.5 51.5L11 50.5Z" fill="#94a3b8"/>
                    </svg>
                </div>
                <div class="lc-quote-text">
                    &ldquo;Wujudkan Potensi, Raih Prestasi&rdquo;
                </div>
                <div class="lc-brand-sub">
                    TI Politala
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: SEMUA MINAT & BAKAT YANG TELAH DIPILIH MAHASISWA ================= --}}
<div class="modal fade" id="modalSemuaMinat" tabindex="-1" aria-labelledby="modalSemuaMinatLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 10px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 25px rgba(15,23,42,0.15); overflow: hidden;">
            <div class="modal-header pb-2" style="border-bottom: 1px solid #e2e8f0; background: #f8fafc;">
                <div>
                    <h5 class="modal-title fw-bold text-dark fs-5" id="modalSemuaMinatLabel">
                        <i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i> Semua Minat &amp; Bakat Terpilih Mahasiswa
                    </h5>
                    <p class="text-muted small mb-0">
                        Daftar lengkap bidang minat yang dipilih oleh <strong>{{ $stats['sudah_asesmen'] }}</strong> mahasiswa yang telah mengisi asesmen
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                {{-- Search Filter Bar --}}
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-color: #cbd5e1;">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="searchMinatModal" class="form-control border-start-0" 
                                placeholder="Cari bidang minat atau nama mahasiswa..." 
                                style="border-color: #cbd5e1; font-size: 13px;">
                    </div>
                </div>

                {{-- Table Semua Minat Terpilih --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tableSemuaMinat">
                        <thead class="table-light text-muted" style="font-size: 11px; text-transform: uppercase;">
                            <tr>
                                <th style="width: 40px;" class="text-center">No</th>
                                <th>Bidang Minat</th>
                                <th style="width: 130px;" class="text-center">Telah Dipilih</th>
                                <th style="width: 100px;" class="text-center">Persentase</th>
                                <th>Mahasiswa Pemilih</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 12px;">
                            @foreach ($semuaMinatTerpilih as $idx => $item)
                                <tr class="minat-item-row" data-search="{{ strtolower($item['nama'] . ' ' . implode(' ', $item['mahasiswa'])) }}">
                                    <td class="text-center text-muted fw-bold">{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $item['nama'] }}</div>
                                        <small class="text-muted">{{ $item['kategori'] ?? 'Bidang Minat TI' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge" style="background: #081F5C; color: #ffffff; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 6px;">
                                            {{ $item['jumlah_dipilih'] }} Mahasiswa
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="fw-bold text-dark">{{ $item['persentase'] }}%</div>
                                        <div class="progress mt-1" style="height: 5px; background: #e2e8f0; border-radius: 4px;">
                                            <div class="progress-bar" role="progressbar" style="background: #081F5C; border-radius: 4px; width: {{ $item['persentase'] }}%;"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @forelse ($item['mahasiswa'] as $mhsNama)
                                                <span class="student-pill">
                                                    <i class="bi bi-person text-primary"></i> {{ $mhsNama }}
                                                </span>
                                            @empty
                                                <span class="text-muted small fst-italic">Belum ada pemilih</span>
                                            @endforelse
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer pt-2 pb-2" style="border-top: 1px solid #e2e8f0; background: #f8fafc;">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ================= PENCARIAN DI MODAL SEMUA MINAT =================
        const searchInput = document.getElementById('searchMinatModal');
        const tableRows = document.querySelectorAll('#tableSemuaMinat .minat-item-row');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const keyword = this.value.toLowerCase().trim();
                tableRows.forEach(row => {
                    const searchData = row.getAttribute('data-search') || '';
                    if (searchData.includes(keyword)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
            }
    });
</script>
@endsection