@extends('layouts.admin')

@section('title', 'Rekomendasi')

@section('topbar_title', 'Rekomendasi')
@section('topbar_sub', 'Hasil analisis minat, bakat dan kemampuan mahasiswa untuk rekomendasi lomba yang tepat.')

@section('content')

<style>
    /* ============ DASHBOARD & REKOMENDASI PANELS ============ */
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
        margin-bottom: 16px;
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
        padding: 5px 14px;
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

    /* ============ FILTER BAR (CARD PANEL MODEL REFERENSI) ============ */
    .filter-panel-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 20px;
        margin-bottom: 18px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
    }
    .filter-label-text {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 4px;
        display: block;
    }
    .filter-input-group .input-group-text {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-right: none;
        color: #64748b;
        font-size: 13px;
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }
    .filter-input-group .form-select {
        border: 1.5px solid #cbd5e1;
        border-left: none;
        font-size: 12.5px;
        font-weight: 600;
        color: #1e293b;
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
        padding-top: 7px;
        padding-bottom: 7px;
    }
    .filter-input-group .form-select:focus {
        border-color: #081F5C;
        box-shadow: none;
    }
    .btn-filter-apply {
        background: #081F5C;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 12px;
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.15s ease;
        height: 38px;
        white-space: nowrap;
    }
    .btn-filter-apply:hover {
        background: #05143d;
    }
    .btn-filter-reset {
        background: #ffffff;
        color: #475569 !important;
        border: 1.5px solid #cbd5e1;
        font-weight: 700;
        font-size: 12px;
        padding: 8px 14px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        transition: all 0.15s ease;
        height: 38px;
        white-space: nowrap;
        text-decoration: none;
    }
    .btn-filter-reset:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a !important;
    }

    /* ============ 3 STAT CARDS (LEBIH PIPIH / SLIM) ============ */
    .stat-card-custom {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px; /* Dibuat lebih pipih sesuai permintaan */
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
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .stat-icon-blue { background: #081F5C; }
    .stat-icon-green { background: #047857; }
    .stat-icon-red { background: #b91c1c; }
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

    /* ============ MINAT MAHASISWA BERDASARKAN BIDANG (KIRI) ============ */
    .minat-bidang-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .minat-bidang-row {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .minat-row-no {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        width: 18px;
        flex-shrink: 0;
    }
    .minat-row-name {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        width: 250px;
        flex-shrink: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .minat-bar-track {
        flex: 1;
        height: 12px;
        background: #f1f5f9;
        border-radius: 6px;
        overflow: hidden;
    }
    .minat-bar-fill {
        height: 100%;
        background: #081F5C; /* Navy #081F5C */
        border-radius: 6px;
        transition: width 0.4s ease;
    }
    .minat-row-pct {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        width: 48px;
        text-align: right;
        flex-shrink: 0;
    }
    .minat-row-count {
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        width: 28px;
        text-align: right;
        flex-shrink: 0;
    }

    /* ============ SKILL & KEMAMPUAN TEKNIS (ROW 3) ============ */
    .skill-split-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 10px;
        border-bottom: 1px solid #f1f5f9;
    }
    .skill-split-item:last-child {
        border-bottom: none;
    }
    .skill-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .skill-item-no {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        width: 14px;
    }
    .skill-item-name {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
    }
    .skill-item-mhs {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        margin-right: 14px;
    }
    .badge-pill-cat {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-block;
        line-height: 1.2;
    }
    .badge-teknis {
        background: #081F5C;
        color: #ffffff !important;
        border: none;
    }
    .badge-desain {
        background: #312e81;
        color: #ffffff !important;
        border: none;
    }
    .badge-analitis {
        background: #047857;
        color: #ffffff !important;
        border: none;
    }

    /* ============ REKOMENDASI LOMBA TABLE ============ */
    .table-rekomendasi-main {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 4px;
    }
    .table-rekomendasi-main thead th {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        padding: 10px 12px;
        background: #f8fafc;
        border-bottom: 1.5px solid #e2e8f0;
        text-align: left;
    }
    .table-rekomendasi-main thead th:first-child {
        border-top-left-radius: 8px;
        text-align: center;
        width: 44px;
    }
    .table-rekomendasi-main thead th:last-child {
        border-top-right-radius: 8px;
        text-align: center;
        width: 220px;
    }
    .table-rekomendasi-main tbody td {
        padding: 12px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        vertical-align: middle;
        background: #ffffff;
    }
    .table-rekomendasi-main tbody tr:hover td {
        background: #f8fbff;
    }
    .table-rekomendasi-main tbody tr:last-child td {
        border-bottom: none;
    }
    .lomba-col-title {
        font-weight: 700;
        font-size: 12.5px;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .lomba-col-sub {
        font-size: 11px;
        color: #64748b;
    }
    .badge-tingkat-nasional {
        background: #081F5C;
        color: #ffffff !important;
        border: none;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-block;
    }
    .badge-tingkat-regional {
        background: #047857;
        color: #ffffff !important;
        border: none;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-block;
    }
    .badge-tingkat-provinsi {
        background: #b45309;
        color: #ffffff !important;
        border: none;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-block;
    }
    .btn-act-kandidat {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #081F5C !important;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-act-kandidat:hover {
        background: #e8ecf5;
        border-color: #081F5C;
    }
    .btn-act-detail {
        background: #081F5C;
        border: 1px solid #081F5C;
        color: #ffffff !important;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 14px;
        border-radius: 20px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-act-detail:hover {
        background: #05143d;
        border-color: #05143d;
    }
</style>

{{-- ================= ROW 1: FILTER BAR (SESUAI GAMBAR REFERENSI) ================= --}}
<div class="filter-panel-card">
    <form action="{{ route('admin.rekomendasi') }}" method="GET" class="row g-3 align-items-end">
        {{-- Periode --}}
        <div class="col-md-3 col-sm-6">
            <label class="filter-label-text">Periode</label>
            <div class="input-group filter-input-group">
                <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                <select name="periode" class="form-select">
                    <option value="2025/2026" {{ $periodeTerpilih === '2025/2026' ? 'selected' : '' }}>2025/2026</option>
                    <option value="2024/2025" {{ $periodeTerpilih === '2024/2025' ? 'selected' : '' }}>2024/2025</option>
                    <option value="2023/2024" {{ $periodeTerpilih === '2023/2024' ? 'selected' : '' }}>2023/2024</option>
                </select>
            </div>
        </div>

        {{-- Angkatan --}}
        <div class="col-md-3 col-sm-6">
            <label class="filter-label-text">Angkatan</label>
            <div class="input-group filter-input-group">
                <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                <select name="angkatan" class="form-select">
                    <option value="Semua Angkatan" {{ $angkatanTerpilih === 'Semua Angkatan' ? 'selected' : '' }}>Semua Angkatan</option>
                    <option value="2026" {{ $angkatanTerpilih === '2026' ? 'selected' : '' }}>Angkatan 2026</option>
                    <option value="2025" {{ $angkatanTerpilih === '2025' ? 'selected' : '' }}>Angkatan 2025</option>
                    <option value="2024" {{ $angkatanTerpilih === '2024' ? 'selected' : '' }}>Angkatan 2024</option>
                    <option value="2022" {{ $angkatanTerpilih === '2022' ? 'selected' : '' }}>Angkatan 2022</option>
                </select>
            </div>
        </div>

        {{-- Kategori Minat --}}
        <div class="col-md-3 col-sm-6">
            <label class="filter-label-text">Kategori Minat</label>
            <div class="input-group filter-input-group">
                <span class="input-group-text"><i class="bi bi-tags-fill"></i></span>
                <select name="bidang" class="form-select">
                    <option value="Semua Bidang" {{ $bidangTerpilih === 'Semua Bidang' || $bidangTerpilih === 'Semua Kategori' ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ $bidangTerpilih === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Tombol Terapkan & Reset Filter --}}
        <div class="col-md-3 col-sm-6 text-md-end">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-filter-apply flex-fill">
                    <i class="bi bi-funnel-fill"></i> Terapkan Filter
                </button>
                <a href="{{ route('admin.rekomendasi') }}" class="btn btn-filter-reset" title="Kembalikan ke filter default">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

{{-- ================= ROW 2: 3 STAT CARDS ================= --}}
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
                    <span class="trend-up">&uarr; 12</span> dari periode sebelumnya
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

    {{-- Card 3: Belum Mengisi Form (MERAH) --}}
    <div class="col-md-4">
        <div class="stat-card-custom">
            <div class="stat-icon-squircle stat-icon-red">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div class="stat-info-body">
                <div class="stat-number">{{ $stats['belum_asesmen'] }}</div>
                <div class="stat-label">Belum Mengisi Form</div>
                <div class="stat-subtext">
                    <span class="bold-red">{{ $stats['persen_belum'] }}%</span> dari total mahasiswa
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= ROW 3: MINAT BIDANG (FULL-WIDTH CARD) ================= --}}
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="dashboard-panel">
            <div class="panel-header-flex">
                <div>
                    <h2 class="panel-heading-title">
                        <i class="bi bi-bar-chart-fill"></i> Minat Mahasiswa berdasarkan Bidang
                    </h2>
                    <p class="panel-heading-sub">Top 5 bidang minat dengan jumlah mahasiswa terbanyak</p>
                </div>
                <button type="button" class="btn-panel-outline" data-bs-toggle="modal" data-bs-target="#modalSemuaBidang">
                    Lihat Semua &rarr;
                </button>
            </div>

            <div class="minat-bidang-list mt-1">
                @foreach ($minatBidang as $m)
                    <div class="minat-bidang-row" title="{{ $m['nama'] }}: {{ $m['jumlah'] }} mahasiswa ({{ $m['persen'] }}%)">
                        <div class="minat-row-no">{{ $m['no'] }}.</div>
                        <div class="minat-row-name" title="{{ $m['nama'] }}">{{ $m['nama'] }}</div>
                        <div class="minat-bar-track">
                            <div class="minat-bar-fill" style="width: {{ $m['bar_width'] ?? round(($m['persen'] / 10) * 100) }}%;"></div>
                        </div>
                        <div class="minat-row-pct">{{ $m['persen'] }}%</div>
                        <div class="minat-row-count">{{ $m['jumlah'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ================= ROW 4: SKILL & KEMAMPUAN TEKNIS (FULL-WIDTH CARD) ================= --}}
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="dashboard-panel">
            <div class="panel-header-flex">
                <div>
                    <h2 class="panel-heading-title">
                        <i class="bi bi-code-slash"></i> Skill &amp; Kemampuan Teknis
                    </h2>
                    <p class="panel-heading-sub">Top 5 skill yang paling banyak dimiliki mahasiswa</p>
                </div>
                <button type="button" class="btn-panel-outline" data-bs-toggle="modal" data-bs-target="#modalSemuaSkill">
                    Lihat Semua &rarr;
                </button>
            </div>

            {{-- 2 Kolom Split List --}}
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    @foreach (array_slice($topSkills, 0, 3) as $s)
                        <div class="skill-split-item">
                            <div class="skill-item-left">
                                <span class="skill-item-no">{{ $s['no'] }}.</span>
                                <span class="skill-item-name">{{ $s['nama'] }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="skill-item-mhs">{{ $s['mahasiswa'] }} mahasiswa</span>
                                <span class="badge-pill-cat {{ $s['badge'] }}">{{ $s['kategori'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="col-md-6">
                    @foreach (array_slice($topSkills, 3, 2) as $s)
                        <div class="skill-split-item">
                            <div class="skill-item-left">
                                <span class="skill-item-no">{{ $s['no'] }}.</span>
                                <span class="skill-item-name">{{ $s['nama'] }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="skill-item-mhs">{{ $s['mahasiswa'] }} mahasiswa</span>
                                <span class="badge-pill-cat {{ $s['badge'] }}">{{ $s['kategori'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= ROW 5: REKOMENDASI LOMBA (FULL-WIDTH TABLE) ================= --}}
<div class="row g-3">
    <div class="col-12">
        <div class="dashboard-panel">
            <div class="panel-header-flex">
                <div>
                    <h2 class="panel-heading-title">
                        <i class="bi bi-trophy-fill"></i> Rekomendasi Lomba
                    </h2>
                    <p class="panel-heading-sub">Daftar lomba yang direkomendasikan berdasarkan minat, bakat dan kemampuan mahasiswa.</p>
                </div>
                <a href="{{ route('admin.lomba') }}" class="btn-panel-outline">
                    Lihat Semua Lomba &rarr;
                </a>
            </div>

            <div class="table-responsive">
                <table class="table-rekomendasi-main">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lomba &amp; Penyelenggara</th>
                            <th>Bidang Fokus</th>
                            <th>Tingkat</th>
                            <th>Kandidat Siap Bina</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekomendasiLomba as $lomba)
                            <tr>
                                <td class="text-center text-muted fw-bold">{{ $lomba['no'] }}.</td>
                                <td>
                                    <div class="lomba-col-title">{{ $lomba['nama'] }}</div>
                                    <div class="lomba-col-sub">{{ $lomba['penyelenggara'] }}</div>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold" style="font-size: 12px;">{{ $lomba['bidang_fokus'] }}</span>
                                    @if(isset($lomba['total_cabang']) && $lomba['total_cabang'] > 0)
                                        <div class="text-muted mt-1" style="font-size: 11px;">
                                            <i class="bi bi-diagram-3-fill me-1" style="color: #081F5C;"></i>{{ $lomba['total_cabang'] }} Cabang Perlombaan
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="{{ $lomba['tingkat_badge'] }}">{{ $lomba['tingkat'] }}</span>
                                </td>
                                <td>
                                    <span class="text-dark fw-bold" style="font-size: 12px;">{{ $lomba['kandidat'] }} mahasiswa</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.rekomendasi.lomba', ['id' => $lomba['id_lomba'] ?? 1]) }}" 
                                            class="btn-act-kandidat"
                                            title="Lihat Rekomendasi Mahasiswa untuk Lomba Ini">
                                            <i class="bi bi-people-fill"></i> Lihat Kandidat
                                        </a>
                                        <a href="{{ route('admin.lomba') }}" class="btn-act-detail">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: LIHAT KANDIDAT SIAP BINA ================= --}}
<div class="modal fade" id="modalKandidat" tabindex="-1" aria-labelledby="modalKandidatLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 25px rgba(15,23,42,0.15); overflow: hidden;">
            <div class="modal-header pb-2" style="border-bottom: 1px solid #e2e8f0; background: #f8fafc;">
                <div>
                    <h5 class="modal-title fw-bold text-dark fs-5" id="modalKandidatLabel">
                        <i class="bi bi-people-fill text-primary me-2"></i> Kandidat Delegasi: <span id="modalLombaNama" class="text-primary">-</span>
                    </h5>
                    <p class="text-muted small mb-0">Daftar mahasiswa dengan skor kecocokan minat, bakat &amp; skill tertinggi</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 12px;">
                        <thead class="table-light text-muted" style="font-size: 11px; text-transform: uppercase;">
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>NIM</th>
                                <th>Skill Utama</th>
                                <th class="text-center">Skor TPK</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sampleKandidat as $kIdx => $k)
                                <tr>
                                    <td class="fw-bold text-muted">{{ $kIdx + 1 }}.</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $k['nama'] }}</div>
                                    </td>
                                    <td><code>{{ $k['nim'] }}</code></td>
                                    <td><small class="text-muted">{{ $k['skill'] }}</small></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold px-2 py-1">
                                            {{ $k['skor'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            {{ $k['status'] }}
                                        </span>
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

{{-- ================= MODAL: SEMUA BIDANG MINAT ================= --}}
<div class="modal fade" id="modalSemuaBidang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 25px rgba(15,23,42,0.12); overflow: hidden;">
            <div class="modal-header pb-2" style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0;">
                <div>
                    <h5 class="modal-title fw-bold text-dark fs-6 mb-0"><i class="bi bi-bar-chart-fill me-2" style="color: #081F5C;"></i> Seluruh Bidang Minat Mahasiswa</h5>
                    <small class="text-muted">Total {{ count($semuaMinatBidang) }} bidang minat terdata dari asesmen mahasiswa</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3" style="max-height: 440px; overflow-y: auto;">
                <ul class="list-group list-group-flush" style="font-size: 12.5px;">
                    @foreach ($semuaMinatBidang as $mb)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-1">
                            <div class="me-2 text-truncate">
                                <span class="fw-bold text-muted me-2" style="display: inline-block; width: 22px;">{{ $mb['no'] }}.</span>
                                <span class="fw-semibold text-dark">{{ $mb['nama'] }}</span>
                            </div>
                            <span class="badge rounded-pill flex-shrink-0" style="background: #081F5C; color: #ffffff; font-weight: 700; padding: 5px 10px;">{{ $mb['jumlah'] }} mhs ({{ $mb['persen'] }}%)</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="modal-footer py-2" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm px-3 fw-bold" data-bs-dismiss="modal" style="border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: SEMUA SKILL ================= --}}
<div class="modal fade" id="modalSemuaSkill" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 25px rgba(15,23,42,0.12); overflow: hidden;">
            <div class="modal-header pb-2" style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0;">
                <div>
                    <h5 class="modal-title fw-bold text-dark fs-6 mb-0"><i class="bi bi-code-slash me-2" style="color: #081F5C;"></i> Seluruh Skill &amp; Kemampuan Teknis</h5>
                    <small class="text-muted">Total {{ count($semuaTopSkills) }} keahlian teknis terverifikasi dari mahasiswa</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3" style="max-height: 440px; overflow-y: auto;">
                <ul class="list-group list-group-flush" style="font-size: 12.5px;">
                    @foreach ($semuaTopSkills as $ts)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-1">
                            <div class="me-2 text-truncate">
                                <span class="fw-bold text-muted me-2" style="display: inline-block; width: 22px;">{{ $ts['no'] }}.</span>
                                <span class="fw-semibold text-dark">{{ $ts['nama'] }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="text-muted small fw-bold">{{ $ts['mahasiswa'] }} mhs</span>
                                <span class="badge-pill-cat {{ $ts['badge'] }}">{{ $ts['kategori'] }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="modal-footer py-2" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm px-3 fw-bold" data-bs-dismiss="modal" style="border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kandidatButtons = document.querySelectorAll('.js-btn-kandidat');
        const modalLombaNama = document.getElementById('modalLombaNama');

        kandidatButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const nama = this.getAttribute('data-lomba');
                if (modalLombaNama) {
                    modalLombaNama.textContent = nama;
                }
            });
        });
    });
</script>
@endsection