@extends('layouts.admin')

@section('title', 'Kandidat Rekomendasi - ' . ($lomba->nama ?? 'Lomba'))

@section('custom_header')
{{-- Navigation & Top Breadcrumb --}}
<div class="d-flex flex-wrap align-items-center gap-3">
    <a href="{{ route('admin.rekomendasi') }}" class="btn-top-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Rekomendasi
    </a>
    <nav aria-label="breadcrumb" class="d-none d-md-block">
        <ol class="breadcrumb mb-0 custom-breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.rekomendasi') }}">Rekomendasi Lomba</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width: 260px;" aria-current="page">{{ $lomba->nama }}</li>
        </ol>
    </nav>
</div>
@endsection

@section('content')

<style>
    /* ============ LAYOUT & CARD STYLES ============ */
    .btn-top-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        text-decoration: none;
        padding: 6px 12px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        transition: all 0.15s ease;
    }
    .btn-top-back:hover {
        background: #f1f5f9;
        color: #081F5C;
        border-color: #081F5C;
    }
    .custom-breadcrumb {
        font-size: 12px;
        font-weight: 600;
    }
    .custom-breadcrumb a {
        color: #64748b;
        text-decoration: none;
    }
    .custom-breadcrumb a:hover {
        color: #081F5C;
    }

    /* ============ LOMBA BANNER CARD ============ */
    .lomba-header-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 18px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .badge-kompetisi-pill {
        background: #081F5C;
        color: #ffffff !important;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3.5px 10px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        margin-bottom: 8px;
        letter-spacing: 0.3px;
    }
    .lomba-title {
        font-size: 20px;
        font-weight: 800;
        color: #081F5C;
        margin: 0;
        letter-spacing: -0.3px;
    }
    .lomba-desc {
        font-size: 13px;
        color: #475569;
        line-height: 1.5;
        margin-top: 6px;
        margin-bottom: 14px;
        max-width: 850px;
    }
    .lomba-meta-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: #475569;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
    }
    .lomba-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
    }
    .lomba-meta-item i {
        color: #081F5C;
        font-size: 13px;
    }

    /* ============ DROPDOWN GANTI LOMBA (SENADA DENGAN TEKS JUDUL #081F5C) ============ */
    .btn-ganti-lomba {
        background: #ffffff;
        color: #081F5C;
        border: 1.5px solid #cbd5e1;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .btn-ganti-lomba i {
        color: #081F5C;
        transition: color 0.15s ease;
    }
    .btn-ganti-lomba:hover,
    .btn-ganti-lomba:focus,
    .btn-ganti-lomba.show,
    .btn-ganti-lomba[aria-expanded="true"] {
        background: #081F5C !important;
        color: #ffffff !important;
        border-color: #081F5C !important;
        box-shadow: 0 2px 8px rgba(8, 31, 92, 0.25);
    }
    .btn-ganti-lomba:hover i,
    .btn-ganti-lomba:focus i,
    .btn-ganti-lomba.show i,
    .btn-ganti-lomba[aria-expanded="true"] i {
        color: #ffffff !important;
    }

    .dropdown-menu-lomba {
        font-size: 12px;
        border-radius: 10px;
        min-width: 260px;
        border: 1.5px solid #e2e8f0;
        box-shadow: 0 10px 25px rgba(8, 31, 92, 0.12);
        padding: 6px;
    }
    .dropdown-menu-lomba .dropdown-item {
        font-weight: 600;
        color: #334155;
        padding: 8px 12px;
        border-radius: 6px;
        transition: all 0.15s ease;
    }
    .dropdown-menu-lomba .dropdown-item:hover {
        background-color: #f1f5f9;
        color: #081F5C;
    }
    .dropdown-menu-lomba .dropdown-item.active,
    .dropdown-menu-lomba .dropdown-item:active,
    .dropdown-item.active,
    .dropdown-item:active {
        background-color: #081F5C !important;
        color: #ffffff !important;
        font-weight: 700;
    }

    /* ============ KPI STAT METRIC CARDS (IDENTIK DENGAN GAMBAR 1) ============ */
    .stat-metric-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
        height: 100%;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .stat-metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    .stat-metric-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .icon-blue   { background: #081F5C; color: #ffffff !important; }
    .icon-purple { background: #312e81; color: #ffffff !important; }
    .icon-green  { background: #047857; color: #ffffff !important; }
    .icon-amber  { background: #b45309; color: #ffffff !important; }

    .stat-metric-label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 1px;
        white-space: nowrap;
    }
    .stat-metric-val {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
        letter-spacing: -0.4px;
    }

    /* ============ FILTER CARD ============ */
    .filter-box-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 16px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    }
    .form-control-filter, .form-select-filter {
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 7px 12px;
        color: #1e293b;
    }
    .form-control-filter:focus, .form-select-filter:focus {
        border-color: #081F5C;
        box-shadow: none;
    }

    /* ============ DELEGATION TOOLBAR ============ */
    .delegation-toolbar {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 16px;
        margin-bottom: 14px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .delegation-info {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-delegasi-submit {
        background: #047857;
        color: #ffffff;
        border: 1px solid #047857;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .btn-delegasi-submit:hover {
        background: #065f46;
        border-color: #065f46;
    }
    .btn-delegasi-reset {
        background: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-delegasi-reset:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    /* ============ CANDIDATE TABLE ============ */
    .kandidat-table-container {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }
    .clean-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }
    .clean-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 12px 14px;
        border-bottom: 1px solid #cbd5e1;
        vertical-align: middle;
    }
    .clean-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }
    .kandidat-row:hover {
        background-color: #f8fafc;
    }
    .kandidat-row.is-selected {
        background-color: #f0fdf4 !important;
    }

    /* Avatar Inisial */
    .avatar-mhs {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #081F5C;
        color: #ffffff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 11.5px;
        flex-shrink: 0;
    }

    /* Mahasiswa Info */
    .mhs-nama {
        font-weight: 700;
        font-size: 13px;
        color: #0f172a;
        line-height: 1.3;
    }
    .mhs-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    /* Badges */
    .badge-minat-clean {
        background: #081F5C;
        color: #ffffff !important;
        border: none;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 5px;
        display: inline-block;
    }
    .skill-pills-list {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    .skill-pill {
        background: #e2e8f0;
        color: #1e293b;
        border: none;
        font-size: 11px;
        font-weight: 600;
        padding: 2.5px 8px;
        border-radius: 4px;
    }

    /* Status Komitmen & Delegasi (Warna Solid) */
    .badge-kesiapan {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none;
    }
    .kesiapan-fleksibel {
        background: #047857;
        color: #ffffff !important;
    }
    .kesiapan-penuh {
        background: #081F5C;
        color: #ffffff !important;
    }
    .kesiapan-jadwal {
        background: #b45309;
        color: #ffffff !important;
    }

    .badge-status-tim {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none;
    }
    .status-terpilih {
        background: #047857;
        color: #ffffff !important;
    }
    .status-kandidat {
        background: #475569;
        color: #ffffff !important;
    }

    /* Tombol Aksi */
    .btn-act-toggle {
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }
    .btn-act-toggle.btn-pilih {
        background: #ffffff;
        border: 1px solid #081F5C;
        color: #081F5C;
    }
    .btn-act-toggle.btn-pilih:hover {
        background: #081F5C;
        color: #ffffff;
    }
    .btn-act-toggle.btn-terpilih {
        background: #047857;
        border: 1px solid #047857;
        color: #ffffff;
    }
    .btn-act-toggle.btn-terpilih:hover {
        background: #065f46;
        border-color: #065f46;
    }
    .btn-act-detail-info {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 11.5px;
        font-weight: 600;
        padding: 5px 9px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-act-detail-info:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
</style>

{{-- ================= 1. INFORMASI LOMBA TERPILIH ================= --}}
<div class="lomba-header-card">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2">
        <div>
            <span class="badge-kompetisi-pill">
                <i class="bi bi-trophy-fill me-1"></i> Kompetisi Terdaftar
            </span>
            <h1 class="lomba-title">{{ $lomba->nama }}</h1>
        </div>
        
        {{-- Dropdown Ganti Lomba --}}
        @if(isset($allLomba) && count($allLomba) > 1)
            <div class="dropdown">
                <button class="btn btn-ganti-lomba dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-arrow-left-right"></i> Ganti Lomba
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-lomba shadow-sm">
                    @foreach ($allLomba as $alb)
                        <li>
                            <a class="dropdown-item py-2 d-flex justify-content-between align-items-center {{ $alb->id_lomba == $lomba->id_lomba ? 'active' : '' }}" 
                                href="{{ route('admin.rekomendasi.lomba', ['id' => $alb->id_lomba]) }}">
                                <span>{{ $alb->nama }}</span>
                                @if($alb->id_lomba == $lomba->id_lomba)
                                    <i class="bi bi-check-lg ms-2"></i>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <p class="lomba-desc">
        {{ $lomba->deskripsi ?? 'Kompetisi mahasiswa bidang teknologi dan vokasi untuk mengasah daya saing serta kreativitas mahasiswa Politeknik.' }}
    </p>

    {{-- Meta Informasi Lomba --}}
    <div class="lomba-meta-bar">
        <span class="lomba-meta-item">
            <i class="bi bi-award"></i> Tingkat: <strong>{{ $lomba->tingkat ?? 'Nasional' }}</strong>
        </span>
        <span class="lomba-meta-item">
            <i class="bi bi-building"></i> Penyelenggara: <strong>{{ $lomba->penyelenggara ?? 'Puspresnas / Balai Pengembangan Talenta' }}</strong>
        </span>
        <span class="lomba-meta-item">
            <i class="bi bi-tag"></i> Jenis / Kategori: <strong>{{ $lomba->jenis_lomba ?? 'Akademik' }}</strong>
        </span>
        <span class="lomba-meta-item">
            <i class="bi bi-calendar-event"></i> Batas Pendaftaran: <strong>{{ $deadlineText }}</strong>
        </span>
    </div>
</div>

{{-- ================= 2. KPI SUMMARY METRIC CARDS ================= --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat-metric-card">
            <div class="stat-metric-icon icon-blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-metric-label">Total Mahasiswa</div>
                <div class="stat-metric-val">{{ $totalKandidat }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-metric-card">
            <div class="stat-metric-icon icon-purple">
                <i class="bi bi-flag-fill"></i>
            </div>
            <div>
                <div class="stat-metric-label">Target Kuota Lomba</div>
                <div class="stat-metric-val">{{ $kuotaLomba }} <span style="font-size: 13px; font-weight: 600; color: #64748b;">Orang</span></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-metric-card">
            <div class="stat-metric-icon icon-green">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <div class="stat-metric-label">Mahasiswa Terpilih</div>
                <div class="stat-metric-val text-success" id="kpiTerpilihVal">{{ $terpilihCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-metric-card">
            <div class="stat-metric-icon icon-amber">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div>
                <div class="stat-metric-label">Sisa Slot Kuota</div>
                <div class="stat-metric-val text-warning" id="kpiSisaVal">{{ $sisaKuota }}</div>
            </div>
        </div>
    </div>
</div>

{{-- ================= 3. FILTER & PENCARIAN KANDIDAT ================= --}}
<div class="filter-box-card">
    <form action="{{ route('admin.rekomendasi.lomba', ['id' => $lomba->id_lomba]) }}" method="GET" id="filterForm">
        <div class="row g-2 align-items-center">
            {{-- Search Input --}}
            <div class="col-lg-5 col-md-12">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 7px 0 0 7px; border: 1px solid #cbd5e1; border-right: none;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" 
                            name="search" 
                            value="{{ $searchKeyword }}" 
                            class="form-control form-control-filter border-start-0" 
                            placeholder="Cari nama mahasiswa, NIM, atau skill..."
                            style="border-radius: 0 7px 7px 0;">
                </div>
            </div>

            {{-- Filter Angkatan Mahasiswa --}}
            <div class="col-lg-3 col-md-6">
                <select name="angkatan" class="form-select form-select-filter" onchange="this.form.submit()">
                    <option value="Semua Angkatan" {{ $filterAngkatan === 'Semua Angkatan' ? 'selected' : '' }}>Semua Angkatan Mahasiswa</option>
                    @foreach ($angkatanOptions as $angOpt)
                        <option value="{{ $angOpt }}" {{ $filterAngkatan === $angOpt ? 'selected' : '' }}>{{ $angOpt }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Cabang Lomba --}}
            <div class="col-lg-4 col-md-6">
                <select name="cabang" class="form-select form-select-filter" onchange="this.form.submit()">
                    <option value="Semua" {{ $cabangTerpilih === 'Semua' ? 'selected' : '' }}>Semua Cabang Lomba</option>
                    @if(isset($cabangLombaList))
                        @foreach ($cabangLombaList as $cbg)
                            <option value="{{ $cbg->id_cabang }}" {{ (string)$cabangTerpilih === (string)$cbg->id_cabang ? 'selected' : '' }}>
                                {{ $cbg->nama_cabang }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
    </form>
</div>

{{-- ================= 4. DELEGATION SELECTION TOOLBAR ================= --}}
<div class="delegation-toolbar">
    <div class="delegation-info">
        <i class="bi bi-info-circle-fill text-primary"></i>
        <span>
            Terpilih <strong id="selectedCountText" class="text-primary">{{ $terpilihCount }}</strong> dari <strong>{{ count($filteredKandidat) }}</strong> mahasiswa ditampilkan (Target Kuota: {{ $kuotaLomba }} Orang)
        </span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn-delegasi-reset" onclick="resetSemuaCentang()">
            <i class="bi bi-arrow-counterclockwise"></i> Reset Centang
        </button>
        <button type="button" class="btn-delegasi-submit" onclick="bukaModalDelegasi()">
            <i class="bi bi-check2-circle"></i> Tetapkan Tim Delegasi (<span id="btnTeamCount">{{ $terpilihCount }}</span>)
        </button>
    </div>
</div>

{{-- ================= 5. TABEL KANDIDAT REKOMENDASI (BERSIH & MATANG) ================= --}}
<div class="kandidat-table-container">
    <div class="table-responsive">
        <table class="clean-table" id="tableKandidat">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">
                        <input type="checkbox" id="checkAll" class="form-check-input" style="cursor: pointer;" title="Pilih Semua">
                    </th>
                    <th style="width: 45px;" class="text-center">NO</th>
                    <th>MAHASISWA</th>
                    <th>BIDANG MINAT</th>
                    <th>KEAHLIAN / SKILL TEKNIS</th>
                    <th class="text-center" style="width: 110px;">SKOR TPK</th>
                    <th class="text-center" style="width: 120px;">STATUS TIM</th>
                    <th class="text-center" style="width: 150px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($filteredKandidat as $index => $item)
                    <tr class="kandidat-row {{ $item['terpilih'] ? 'is-selected' : '' }}" data-id="{{ $item['id'] }}">
                        {{-- Checkbox --}}
                        <td class="text-center">
                            <input type="checkbox" 
                                class="form-check-input row-checkbox" 
                                data-id="{{ $item['id'] }}" 
                                data-nama="{{ $item['nama'] }}"
                                data-nim="{{ $item['nim'] }}"
                                data-angkatan="{{ $item['angkatan'] }}"
                                data-minat="{{ $item['minat'] }}"
                                {{ $item['terpilih'] ? 'checked' : '' }}
                                style="cursor: pointer;">
                        </td>

                        {{-- Nomor Urut --}}
                        <td class="text-center text-muted fw-bold">
                            {{ $loop->iteration }}
                        </td>

                        {{-- Mahasiswa --}}
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-mhs">
                                    {{ $item['inisial'] }}
                                </div>
                                <div>
                                    <div class="mhs-nama">{{ $item['nama'] }}</div>
                                    <div class="mhs-sub">
                                        <span>NIM: <code>{{ $item['nim'] }}</code></span>
                                        <span>•</span>
                                        <span class="badge bg-light text-dark border">{{ $item['angkatan'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Bidang Minat --}}
                        <td>
                            <span class="badge-minat-clean">
                                {{ $item['primary_minat'] ?? $item['minat'] }}
                            </span>
                        </td>

                        {{-- Skill Teknis --}}
                        <td>
                            <div class="skill-pills-list">
                                @foreach ($item['skills'] as $skill)
                                    <span class="skill-pill">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </td>

                        {{-- Skor TPK (SAW-AHP) --}}
                        <td class="text-center">
                            @if($item['skor'] > 0)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold" style="font-size: 12px; padding: 5px 9px;">
                                    {{ number_format($item['skor'], 1) }}
                                </span>
                                <div class="text-muted mt-1" style="font-size: 10px; font-weight: 700;">Rank #{{ $item['tpk_rank'] ?? '-' }}</div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>

                        {{-- Status Seleksi --}}
                        <td class="text-center">
                            @if($item['terpilih'])
                                <span class="badge-status-tim status-terpilih badge-status-indicator">
                                    <i class="bi bi-check-circle-fill"></i> Terpilih
                                </span>
                            @else
                                <span class="badge-status-tim status-kandidat badge-status-indicator">
                                    Kandidat
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" 
                                        class="btn-act-toggle {{ $item['terpilih'] ? 'btn-terpilih' : 'btn-pilih' }}"
                                        data-id="{{ $item['id'] }}"
                                        onclick="toggleStatusPilih({{ $item['id'] }}, this)">
                                    <i class="bi {{ $item['terpilih'] ? 'bi-check-lg' : 'bi-plus-lg' }}"></i>
                                    <span>{{ $item['terpilih'] ? 'Terpilih' : 'Pilih' }}</span>
                                </button>
                                
                                <button type="button" 
                                        class="btn-act-detail-info"
                                        title="Lihat Detail Profil & Asesmen"
                                        onclick="bukaDetailMhs(
                                            '{{ addslashes($item['nama']) }}',
                                            '{{ $item['nim'] }}',
                                            '{{ addslashes($item['email']) }}',
                                            '{{ addslashes($item['angkatan']) }}',
                                            '{{ addslashes($item['minat']) }}',
                                            '{{ addslashes(implode(', ', $item['skills'])) }}',
                                            '{{ addslashes($item['kesiapan']) }}',
                                            '{{ addslashes($item['tgl_asesmen']) }}',
                                            '{{ addslashes($item['catatan']) }}'
                                        )">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-search fs-2 d-block mb-2 text-secondary"></i>
                            <div class="fw-bold fs-6">Tidak ada mahasiswa yang sesuai dengan filter.</div>
                            <small>Silakan coba atur ulang filter atau kata kunci pencarian.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ================= MODAL 1: DETAIL PROFIL & ASESMEN MAHASISWA ================= --}}
<div class="modal fade" id="modalDetailMhs" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content" style="border-radius: 10px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 30px rgba(15,23,42,0.12); overflow: hidden;">
            <div class="modal-header py-3" style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0;">
                <div>
                    <h5 class="modal-title fw-bold text-dark fs-6" id="mNamaMhs">Detail Mahasiswa</h5>
                    <p class="text-muted small mb-0" id="mNimAngkatan">NIM • Angkatan</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                {{-- Email & Tanggal Terdata --}}
                <div class="mb-3 pb-2 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <div style="font-size: 10.5px; font-weight: 700; color: #64748b; text-transform: uppercase;">Email Akademik Politala:</div>
                        <div style="font-size: 12.5px; color: #0f172a; font-weight: 600;" id="mEmail">-</div>
                    </div>
                    <div id="mTerdataBadge">
                        {{-- Tanggal asesmen --}}
                    </div>
                </div>

                {{-- Bidang Minat Terpilih --}}
                <div class="mb-3">
                    <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 2px;">
                        Bidang Minat Terpilih:
                    </div>
                    <div style="font-size: 13px; font-weight: 600; color: #0f172a;" id="mMinat">-</div>
                </div>

                {{-- Skill Teknis yang Dipilih --}}
                <div class="mb-2">
                    <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 2px;">
                        Skill Teknis yang Dipilih:
                    </div>
                    <div style="font-size: 13px; font-weight: 600; color: #0f172a; line-height: 1.5;" id="mSkills">-</div>
                </div>
            </div>
            <div class="modal-footer py-2" style="background: #f8fafc; border-top: 1.5px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm px-3 fw-bold" data-bs-dismiss="modal" style="border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL 2: KONFIRMASI TIM DELEGASI ================= --}}
<div class="modal fade" id="modalDelegasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 30px rgba(15,23,42,0.12); overflow: hidden;">
            <div class="modal-header py-3" style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0;">
                <div>
                    <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-people-fill me-1" style="color: #081F5C;"></i> Konfirmasi Tim Delegasi Lomba</h5>
                    <p class="text-muted small mb-0">{{ $lomba->nama }}</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <p class="small text-muted mb-2">Mahasiswa terpilih berikut akan didaftarkan sebagai tim perwakilan kampus:</p>
                <div class="list-group mb-3" id="daftarAnggotaTim" style="font-size: 12px; max-height: 220px; overflow-y: auto;">
                    {{-- Diisi otomatis oleh JavaScript --}}
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-muted">Nama Tim (Opsional):</label>
                    <input type="text" class="form-control form-control-sm" id="inputNamaTim" value="Tim Politala {{ explode(' ', $lomba->nama)[0] ?? 'Informatika' }}" style="border-radius: 8px;">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-muted">Dosen Pembimbing yang Ditunjuk:</label>
                    <select class="form-select form-select-sm" id="inputDosen" style="border-radius: 8px;">
                        <option value="1">Ahmad Ridho, M.Kom (Koordinator Lomba)</option>
                        <option value="2">Nurul Hidayah, M.Kom (Pembina Kemahasiswaan)</option>
                        <option value="3">Bambang Wijaya, M.T (Kepala Program Studi)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer py-2" style="background: #f8fafc; border-top: 1.5px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm px-3 fw-bold" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                <button type="button" class="btn btn-sm px-3 fw-bold" style="background: #081F5C; color: #ffffff; border-radius: 8px;" onclick="submitPenetapanTim()">Simpan &amp; Tetapkan Tim</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const TARGET_KUOTA = {{ $kuotaLomba }};

    document.addEventListener('DOMContentLoaded', function() {
        updateSelectionCounter();

        // Check All toggle
        const checkAll = document.getElementById('checkAll');
        if (checkAll) {
            checkAll.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.row-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = checkAll.checked;
                    sinkronkanBaris(cb);
                });
                updateSelectionCounter();
            });
        }

        // Row checkbox individual toggle
        document.querySelectorAll('.row-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                sinkronkanBaris(this);
                updateSelectionCounter();
            });
        });
    });

    // Sinkronkan styling baris dan tombol aksi dengan checkbox
    function sinkronkanBaris(cb) {
        const row = cb.closest('.kandidat-row');
        const btnToggle = row ? row.querySelector('.btn-act-toggle') : null;
        const statusBadge = row ? row.querySelector('.badge-status-indicator') : null;

        if (cb.checked) {
            row && row.classList.add('is-selected');
            if (btnToggle) {
                btnToggle.classList.remove('btn-pilih');
                btnToggle.classList.add('btn-terpilih');
                btnToggle.innerHTML = '<i class="bi bi-check-lg"></i> <span>Terpilih</span>';
            }
            if (statusBadge) {
                statusBadge.className = 'badge-status-tim status-terpilih badge-status-indicator';
                statusBadge.innerHTML = '<i class="bi bi-check-circle-fill"></i> Terpilih';
            }
        } else {
            row && row.classList.remove('is-selected');
            if (btnToggle) {
                btnToggle.classList.remove('btn-terpilih');
                btnToggle.classList.add('btn-pilih');
                btnToggle.innerHTML = '<i class="bi bi-plus-lg"></i> <span>Pilih</span>';
            }
            if (statusBadge) {
                statusBadge.className = 'badge-status-tim status-kandidat badge-status-indicator';
                statusBadge.innerHTML = 'Kandidat';
            }
        }
    }

    // Toggle button aksi
    function toggleStatusPilih(id, btn) {
        const row = btn.closest('.kandidat-row');
        const cb = row.querySelector('.row-checkbox');
        cb.checked = !cb.checked;
        sinkronkanBaris(cb);
        updateSelectionCounter();
    }

    // Hitung berapa yang terpilih & update metrik
    function updateSelectionCounter() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        const count = checked.length;
        const sisa = Math.max(0, TARGET_KUOTA - count);

        // Update toolbar
        const textCount = document.getElementById('selectedCountText');
        const btnTeamCount = document.getElementById('btnTeamCount');
        if (textCount) textCount.textContent = count;
        if (btnTeamCount) btnTeamCount.textContent = count;

        // Update KPI metrics
        const kpiTerpilih = document.getElementById('kpiTerpilihVal');
        const kpiSisa = document.getElementById('kpiSisaVal');
        if (kpiTerpilih) kpiTerpilih.textContent = count;
        if (kpiSisa) kpiSisa.textContent = sisa;
    }

    // Reset centang semua
    function resetSemuaCentang() {
        const checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = false;
            sinkronkanBaris(cb);
        });
        const checkAll = document.getElementById('checkAll');
        if (checkAll) checkAll.checked = false;
        updateSelectionCounter();
    }

    // Modal Detail Mahasiswa (Model rapi identik dengan Kelola Mahasiswa)
    function bukaDetailMhs(nama, nim, email, angkatan, minat, skills, kesiapan, tgl, catatan) {
        document.getElementById('mNamaMhs').textContent = nama;
        document.getElementById('mNimAngkatan').textContent = 'NIM: ' + nim + ' • ' + angkatan;
        document.getElementById('mEmail').textContent = email;

        const terdataBadgeEl = document.getElementById('mTerdataBadge');
        if (terdataBadgeEl) {
            terdataBadgeEl.innerHTML = '<span class="text-muted" style="font-size: 11px; font-weight: 600;">Terdata: ' + (tgl || 'Terdata') + '</span>';
        }

        const minatEl = document.getElementById('mMinat');
        if (minat && minat.trim() !== '' && minat !== 'Belum Memilih') {
            const list = minat.split(',').map(item => item.trim()).filter(Boolean);
            if (list.length > 1) {
                minatEl.innerHTML = '<ol class="mb-0 ps-3" style="font-size: 12.5px; font-weight: 600; color: #0f172a; line-height: 1.6;">' +
                    list.map(item => '<li>' + item + '</li>').join('') +
                    '</ol>';
            } else {
                minatEl.innerHTML = '<div style="font-size: 12.5px; font-weight: 600; color: #0f172a;">' + list[0] + '</div>';
            }
        } else {
            minatEl.innerHTML = '<div style="font-size: 12.5px; font-weight: 600; color: #0f172a;">-</div>';
        }

        const skillsEl = document.getElementById('mSkills');
        if (skills && skills.trim() !== '') {
            const sList = skills.split(',').map(item => item.trim()).filter(Boolean);
            if (sList.length > 1) {
                skillsEl.innerHTML = '<ol class="mb-0 ps-3" style="font-size: 12.5px; font-weight: 600; color: #0f172a; line-height: 1.6;">' +
                    sList.map(item => '<li>' + item + '</li>').join('') +
                    '</ol>';
            } else {
                skillsEl.innerHTML = '<div style="font-size: 12.5px; font-weight: 600; color: #0f172a;">' + sList[0] + '</div>';
            }
        } else {
            skillsEl.innerHTML = '<div style="font-size: 12.5px; font-weight: 600; color: #0f172a;">-</div>';
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailMhs'));
        modal.show();
    }

    // Modal Delegasi
    function bukaModalDelegasi() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        const container = document.getElementById('daftarAnggotaTim');
        container.innerHTML = '';

        if (checked.length === 0) {
            alert('Silakan pilih minimal 1 mahasiswa terlebih dahulu dengan mencentang kotak seleksi.');
            return;
        }

        checked.forEach((cb, idx) => {
            const nama = cb.getAttribute('data-nama');
            const nim = cb.getAttribute('data-nim');
            const angkatan = cb.getAttribute('data-angkatan');
            const minat = cb.getAttribute('data-minat');

            const item = document.createElement('div');
            item.className = 'list-group-item d-flex justify-content-between align-items-center py-2';
            item.innerHTML = `
                <div>
                    <strong>${idx + 1}. ${nama}</strong> <span class="text-muted small">(${nim})</span>
                    <div class="text-muted small" style="font-size: 11px;">${angkatan} • ${minat}</div>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Terpilih</span>
            `;
            container.appendChild(item);
        });

        const modal = new bootstrap.Modal(document.getElementById('modalDelegasi'));
        modal.show();
    }

    function submitPenetapanTim() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        const namaTim = document.getElementById('inputNamaTim').value;
        alert('Berhasil! Tim delegasi "' + namaTim + '" beranggotakan ' + checked.length + ' mahasiswa berhasil ditetapkan untuk {{ $lomba->nama }}.');
        const modalEl = document.getElementById('modalDelegasi');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
    }
</script>
@endsection
