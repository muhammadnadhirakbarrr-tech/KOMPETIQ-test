@extends('layouts.admin')

@section('title', 'Kalkulasi TPK (AHP & SAW)')

@section('topbar_title', 'Kalkulasi TPK (AHP & SAW)')

@section('topbar_sub', 'Transparansi pembobotan kriteria AHP dan perankingan delegasi metode SAW')

@section('content')

<style>
    /* ============ CARD PANEL ============ */
    .panel {
        background: #ffffff !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }
    .panel-header-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        gap: 12px;
        flex-wrap: wrap;
    }
    .panel-title {
        font-weight: 800;
        font-size: 15px;
        color: #0f172a;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .panel-subtitle {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
        margin-bottom: 0;
    }

    /* ============ KPI WEIGHT CARDS ============ */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        width: 100%;
        margin-bottom: 16px;
    }
    @media (max-width: 991.98px) {
        .kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 575.98px) {
        .kpi-grid {
            grid-template-columns: 1fr;
        }
    }
    .kpi-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 18px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }
    .kpi-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.4px;
        white-space: nowrap;
    }
    .kpi-value {
        font-size: 20px;
        font-weight: 800;
        color: #081F5C;
        margin: 2px 0 0;
        line-height: 1.2;
    }
    .ahp-calc-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
        height: 100%;
    }
    .ahp-calc-formula {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 6px 8px;
        color: #334155;
        margin-top: 6px;
        word-break: break-word;
    }

    /* ============ STEPPER / TABS ============ */
    .tpk-tabs-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        overflow-x: auto;
        padding-bottom: 2px;
    }
    .tpk-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
        text-decoration: none;
    }
    .tpk-tab-btn:hover {
        background: #f8fafc;
        border-color: #081F5C;
        color: #081F5C;
    }
    .tpk-tab-btn.active {
        background: #081F5C;
        border-color: #081F5C;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(8, 31, 92, 0.25);
    }
    .tpk-tab-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        font-size: 11px;
        font-weight: 800;
        background: #f1f5f9;
        color: #475569;
    }
    .tpk-tab-btn.active .tpk-tab-num {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    /* ============ TABLES ============ */
    .tpk-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }
    .tpk-table thead th {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 12px;
        border-bottom: 1.5px solid #e2e8f0;
        background: #f8fafc;
        white-space: nowrap;
    }
    .tpk-table tbody td {
        padding: 10px 12px;
        font-size: 12.5px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .tpk-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .tpk-table tfoot td {
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 700;
        background: #f1f5f9;
        color: #0f172a;
        border-top: 1.5px solid #cbd5e1;
    }

    .score-num {
        display: inline-block;
        font-size: 14px;
        font-weight: 800;
        color: #081F5C;
    }
    .trace-label {
        display: block;
        font-size: 10.5px;
        color: #64748b;
        line-height: 1.25;
        max-width: 190px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin: 2px auto 0;
    }
    .rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        background: #f1f5f9;
        color: #334155;
    }

    .formula-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #081F5C;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 12px;
        color: #334155;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* ============ BUTTONS ============ */
    .btn-navy {
        background: #081F5C;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.15s;
    }
    .btn-navy:hover {
        background: #051642;
        color: #ffffff;
    }
    .btn-excel {
        background: #047857;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.15s;
    }
    .btn-excel:hover {
        background: #065f46;
        color: #ffffff;
    }
    .btn-outline-slate {
        background: #ffffff;
        color: #475569;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .btn-outline-slate:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
    }
</style>

{{-- ================= ALERTS ================= --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" style="border-radius: 10px; font-size: 13px;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" style="border-radius: 10px; font-size: 13px;">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ================= FILTER & EXPORT BAR ================= --}}
<div class="panel">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
        <form method="GET" action="{{ route('admin.tpk') }}" class="d-flex flex-wrap gap-2 align-items-end flex-grow-1">
            <input type="hidden" name="minat_vs_skill" value="{{ $ahpInputs['minat_vs_skill'] }}">
            <input type="hidden" name="minat_vs_peluang" value="{{ $ahpInputs['minat_vs_peluang'] }}">
            <input type="hidden" name="skill_vs_peluang" value="{{ $ahpInputs['skill_vs_peluang'] }}">
            <input type="hidden" name="tab" id="filter_active_tab" value="{{ $activeTab }}">

            <div>
                <label class="form-label mb-1" style="font-size: 11px; font-weight: 700; color: #64748b;">RUMPUN KATEGORI</label>
                <select name="kategori" class="form-select form-select-sm" style="min-width: 190px; border-radius: 8px;" onchange="this.form.submit()">
                    <option value="Semua" {{ $filterKategori === 'Semua' ? 'selected' : '' }}>Semua Rumpun</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" {{ $filterKategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label mb-1" style="font-size: 11px; font-weight: 700; color: #64748b;">BIDANG MINAT</label>
                <select name="minat" class="form-select form-select-sm" style="min-width: 210px; max-width: 260px; border-radius: 8px;" onchange="this.form.submit()">
                    <option value="Semua" {{ $filterMinat === 'Semua' ? 'selected' : '' }}>Semua Bidang Minat</option>
                    @foreach($minatOptions as $mOpt)
                        <option value="{{ $mOpt }}" {{ $filterMinat === $mOpt ? 'selected' : '' }}>{{ $mOpt }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label mb-1" style="font-size: 11px; font-weight: 700; color: #64748b;">CARI MAHASISWA</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="NIM atau Nama..." style="border-radius: 8px 0 0 8px;">
                    <button type="submit" class="btn btn-navy" style="border-radius: 0 8px 8px 0;">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            @if($filterKategori !== 'Semua' || $filterMinat !== 'Semua' || $search !== '')
                <a href="{{ route('admin.tpk', ['tab' => $activeTab]) }}" class="btn-outline-slate">
                    <i class="bi bi-x-circle"></i> Reset Filter
                </a>
            @endif
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.tpk.export', request()->query()) }}" class="btn-excel">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel TPK
            </a>
        </div>
    </div>
</div>

{{-- ================= TAB NAVIGASI 4 TAHAP ================= --}}
<div class="tpk-tabs-wrapper" role="tablist">
    <button type="button" class="tpk-tab-btn {{ $activeTab === 'ahp' ? 'active' : '' }}" data-tab-target="ahp">
        <span class="tpk-tab-num">1</span> Pembobotan AHP
    </button>
    <button type="button" class="tpk-tab-btn {{ $activeTab === 'matriks' ? 'active' : '' }}" data-tab-target="matriks">
        <span class="tpk-tab-num">2</span> Matriks Keputusan (X)
    </button>
    <button type="button" class="tpk-tab-btn {{ $activeTab === 'normalisasi' ? 'active' : '' }}" data-tab-target="normalisasi">
        <span class="tpk-tab-num">3</span> Normalisasi SAW (R)
    </button>
    <button type="button" class="tpk-tab-btn {{ $activeTab === 'ranking' ? 'active' : '' }}" data-tab-target="ranking">
        <span class="tpk-tab-num">4</span> Perankingan Akhir (V)
    </button>
</div>

{{-- ================= TAB 1: PEMBOBOTAN AHP ================= --}}
<div class="tpk-tab-pane {{ $activeTab === 'ahp' ? '' : 'd-none' }}" id="pane-ahp">
    {{-- LANGKAH 1: MATRIKS PERBANDINGAN BERPASANGAN & PETUNJUK SKALA SAATY --}}
    <div class="panel">
        <div class="panel-header-wrapper">
            <div>
                <h6 class="panel-title">1. Matriks Perbandingan Berpasangan</h6>
            </div>
        </div>

        <div class="row g-3 align-items-stretch">
            <div class="col-lg-8">
                <form method="GET" action="{{ route('admin.tpk') }}" id="formSimulasiAhp">
                    <input type="hidden" name="kategori" value="{{ $filterKategori }}">
                    <input type="hidden" name="minat" value="{{ $filterMinat }}">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="tab" value="ahp">

                    <div class="table-responsive mb-3">
                        <table class="tpk-table">
                            <thead>
                                <tr>
                                    <th>Kriteria</th>
                                    <th class="text-center">C1 - Minat</th>
                                    <th class="text-center">C2 - Skill</th>
                                    <th class="text-center">C3 - Program</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold">C1 - Minat</td>
                                    <td class="text-center">
                                        <span class="score-num">1.0000</span>
                                    </td>
                                    <td class="text-center">
                                        <select name="minat_vs_skill" class="form-select form-select-sm text-center fw-bold mx-auto" style="max-width: 110px; border-radius: 6px;">
                                            @foreach($saatyOptions as $val => $lbl)
                                                <option value="{{ $val }}" {{ abs((float)$val - $ahpInputs['minat_vs_skill']) < 0.01 ? 'selected' : '' }}>{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <select name="minat_vs_peluang" class="form-select form-select-sm text-center fw-bold mx-auto" style="max-width: 110px; border-radius: 6px;">
                                            @foreach($saatyOptions as $val => $lbl)
                                                <option value="{{ $val }}" {{ abs((float)$val - $ahpInputs['minat_vs_peluang']) < 0.01 ? 'selected' : '' }}>{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">C2 - Skill</td>
                                    <td class="text-center">
                                        <span class="fw-bold text-dark">{{ number_format($ahp['pairwise'][1][0], 4) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="score-num">1.0000</span>
                                    </td>
                                    <td class="text-center">
                                        <select name="skill_vs_peluang" class="form-select form-select-sm text-center fw-bold mx-auto" style="max-width: 110px; border-radius: 6px;">
                                            @foreach($saatyOptions as $val => $lbl)
                                                <option value="{{ $val }}" {{ abs((float)$val - $ahpInputs['skill_vs_peluang']) < 0.01 ? 'selected' : '' }}>{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">C3 - Peluang</td>
                                    <td class="text-center">
                                        <span class="fw-bold text-dark">{{ number_format($ahp['pairwise'][2][0], 4) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-bold text-dark">{{ number_format($ahp['pairwise'][2][1], 4) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="score-num">1.0000</span>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td>Total Kolom (&Sigma; Kolom)</td>
                                    <td class="text-center">{{ number_format($ahp['col_sums'][0], 4) }}</td>
                                    <td class="text-center">{{ number_format($ahp['col_sums'][1], 4) }}</td>
                                    <td class="text-center">{{ number_format($ahp['col_sums'][2], 4) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn-navy">
                                <i class="bi bi-calculator"></i> Hitung Simulasi AHP
                            </button>
                            <a href="{{ route('admin.tpk', ['reset' => 1, 'tab' => 'ahp']) }}" class="btn-outline-slate">
                                <i class="bi bi-arrow-counterclockwise"></i> Default (3, 5, 2)
                            </a>
                        </div>
                    </div>
                </form>

                @if(session('user.role') === 'admin')
                    <hr class="my-3" style="border-color: #e2e8f0;">
                    <form method="POST" action="{{ route('admin.tpk.save_weights') }}" class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        @csrf
                        <input type="hidden" name="minat_vs_skill" value="{{ $ahpInputs['minat_vs_skill'] }}">
                        <input type="hidden" name="minat_vs_peluang" value="{{ $ahpInputs['minat_vs_peluang'] }}">
                        <input type="hidden" name="skill_vs_peluang" value="{{ $ahpInputs['skill_vs_peluang'] }}">

                        <button type="submit" class="btn btn-sm fw-bold text-white" style="border-radius: 8px; background-color: #047857; border-color: #047857;" {{ $ahp['is_consistent'] ? '' : 'disabled' }}>
                            <i class="bi bi-save me-1"></i> Simpan Bobot ke Database
                        </button>
                    </form>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="ahp-calc-card">
                    <div class="fw-bold text-dark small mb-2">
                        <i class="bi bi-info-circle-fill text-primary me-1"></i> Petunjuk Skala Saaty (1–9)
                    </div>
                    <div class="small text-muted d-flex flex-column gap-1" style="font-size: 11.5px; line-height: 1.45;">
                        <div><strong>Nilai 1</strong> : Kedua kriteria sama penting</div>
                        <div><strong>Nilai 3</strong> : Kriteria baris sedikit lebih penting</div>
                        <div><strong>Nilai 5</strong> : Kriteria baris jelas lebih penting</div>
                        <div><strong>Nilai 7</strong> : Kriteria baris sangat lebih penting</div>
                        <div><strong>Nilai 9</strong> : Kriteria baris mutlak lebih penting</div>
                        <div><strong>Nilai 2, 4, 6, 8</strong> : Nilai kompromi di antara dua skala berdekatan</div>
                    </div>
                    <hr class="my-2" style="border-color: #cbd5e1;">
                    <div class="small text-muted" style="font-size: 11px;">
                        <strong>Konfigurasi Input Aktif:</strong><br>
                        Minat vs Skill = <strong>{{ number_format($ahpInputs['minat_vs_skill'], 2) }}</strong> |
                        Minat vs Program = <strong>{{ number_format($ahpInputs['minat_vs_peluang'], 2) }}</strong> |
                        Skill vs Program = <strong>{{ number_format($ahpInputs['skill_vs_peluang'], 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- LANGKAH 2: MATRIKS PERBANDINGAN TERNORMALISASI & EIGEN VECTOR --}}
    <div class="panel">
        <div class="panel-header-wrapper">
            <div>
                <h6 class="panel-title">2. Matriks Perbandingan Ternormalisasi &amp; Eigen Vector</h6>
            </div>
            <span class="small text-muted" style="padding-right: 12px;">
                Total Eigen Vector: <strong class="text-dark">{{ number_format(array_sum($ahp['weights']), 4) }}</strong>
            </span>
        </div>

        <div class="table-responsive mb-3">
            <table class="tpk-table">
                <thead>
                    <tr>
                        <th>Kriteria</th>
                        <th class="text-center">C1 - Minat</th>
                        <th class="text-center">C2 - Skill</th>
                        <th class="text-center">C3 - Program</th>
                        <th class="text-center">Jumlah Baris (&Sigma;)</th>
                        <th class="text-center">Eigen Vector (W = &Sigma; / 3)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ahp['criteria'] as $i => $cName)
                        @php
                            $rowSum = array_sum($ahp['normalized'][$i]);
                        @endphp
                        <tr>
                            <td class="fw-bold">C{{ $i + 1 }} - {{ $cName }}</td>
                            @for($j = 0; $j < 3; $j++)
                                <td class="text-center">
                                    <span class="fw-bold text-dark">{{ number_format($ahp['normalized'][$i][$j], 4) }}</span>
                                </td>
                            @endfor
                            <td class="text-center">
                                <span class="fw-bold text-dark">{{ number_format($rowSum, 4) }}</span>
                            </td>
                            <td class="text-center" style="background: #f8fafc;">
                                <span class="score-num">{{ number_format($ahp['weights'][$i], 4) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row g-2">
            @foreach($ahp['criteria'] as $i => $cName)
                <div class="col-md-4">
                    <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded border bg-light">
                        <div>
                            <div class="fw-bold text-dark small">C{{ $i + 1 }} - {{ $cName }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-primary" style="font-size: 14px;">{{ number_format($ahp['weights'][$i], 4) }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- LANGKAH 3: PERKALIAN MATRIKS AWAL x EIGEN VECTOR (CONSISTENCY VECTOR) --}}
    <div class="panel">
        <div class="panel-header-wrapper">
            <div>
                <h6 class="panel-title">3. Perkalian Matriks Awal &times; Eigen Vector</h6>
            </div>
        </div>

        <div class="table-responsive">
            <table class="tpk-table">
                <thead>
                    <tr>
                        <th>Kriteria</th>
                        <th class="text-center">C1 &times; W1</th>
                        <th class="text-center">C2 &times; W2</th>
                        <th class="text-center">C3 &times; W3</th>
                        <th class="text-center">Jumlah Baris (A&middot;W)</th>
                        <th class="text-center">Rasio (Jumlah / Eigen Vector)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ahp['criteria'] as $i => $cName)
                        @php $row = $ahp['consistency_rows'][$i]; @endphp
                        <tr>
                            <td class="fw-bold">C{{ $i + 1 }} - {{ $cName }}</td>
                            @for($j = 0; $j < 3; $j++)
                                <td class="text-center">
                                    <span class="fw-bold text-dark">{{ number_format($row['cells'][$j], 4) }}</span>
                                </td>
                            @endfor
                            <td class="text-center">
                                <span class="fw-bold text-dark">{{ number_format($row['sum'], 4) }}</span>
                            </td>
                            <td class="text-center" style="background: #f8fafc;">
                                <span class="score-num">{{ number_format($row['ratio'], 4) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- LANGKAH 4: PENGUJIAN KONSISTENSI (LAMBDA MAX, CI, RI, CR) --}}
    <div class="panel">
        <div class="panel-header-wrapper">
            <div>
                <h6 class="panel-title">4. Pengujian Konsistensi Matriks (&lambda; Max, CI, RI &amp; CR)</h6>
            </div>
            @if($ahp['is_consistent'])
                <span class="small fw-bold" style="color: #047857;">
                    <i class="bi bi-check-circle-fill me-1"></i> Konsisten (CR = {{ number_format($ahp['cr'], 4) }} &le; 0.10)
                </span>
            @else
                <span class="small fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Tidak Konsisten (CR = {{ number_format($ahp['cr'], 4) }} &gt; 0.10)
                </span>
            @endif
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-4">
                <div class="ahp-calc-card">
                    <div class="text-muted fw-bold" style="font-size: 10.5px; text-transform: uppercase;">1. Eigen Value Maksimum (&lambda; Max)</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($ahp['lambda_max'], 4) }}</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ahp-calc-card">
                    <div class="text-muted fw-bold" style="font-size: 10.5px; text-transform: uppercase;">2. Consistency Index (CI)</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($ahp['ci'], 4) }}</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ahp-calc-card">
                    <div class="text-muted fw-bold" style="font-size: 10.5px; text-transform: uppercase;">3. Consistency Ratio (CR)</div>
                    <div class="fs-4 fw-bold mt-1" style="color: {{ $ahp['is_consistent'] ? '#047857' : '#dc2626' }};">
                        {{ number_format($ahp['cr'], 4) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3 rounded-3 border bg-light">
            <div class="fw-bold small text-dark mb-2">Referensi Nilai Random Index (RI) Saaty</div>
            <div class="table-responsive">
                <table class="tpk-table text-center bg-white">
                    <thead>
                        <tr>
                            <th>Ordo Matriks (n)</th>
                            <th>1</th>
                            <th>2</th>
                            <th style="background: #eff6ff; color: #081F5C;">3 (Aktif)</th>
                            <th>4</th>
                            <th>5</th>
                            <th>6</th>
                            <th>7</th>
                            <th>8</th>
                            <th>9</th>
                            <th>10</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold text-muted">Random Index (RI)</td>
                            <td>0.00</td>
                            <td>0.00</td>
                            <td class="fw-bold text-primary" style="background: #eff6ff;">0.58</td>
                            <td>0.90</td>
                            <td>1.12</td>
                            <td>1.24</td>
                            <td>1.32</td>
                            <td>1.41</td>
                            <td>1.45</td>
                            <td>1.49</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ================= TAB 2: MATRIKS KEPUTUSAN (X) ================= --}}
<div class="tpk-tab-pane {{ $activeTab === 'matriks' ? '' : 'd-none' }}" id="pane-matriks">
    <div class="panel">
        <div class="panel-header-wrapper">
            <div>
                <h6 class="panel-title">Matriks Keputusan Awal (X)</h6>
                <p class="panel-subtitle">Nilai mentah kriteria tiap mahasiswa berdasarkan pilihan asesmen dan skor master kriteria (1–5).</p>
            </div>
            <span class="badge bg-light text-dark border px-3 py-2" style="font-size: 12px;">
                Total Kandidat: <strong>{{ count($saw['items']) }} Mahasiswa</strong>
            </span>
        </div>

        <div class="table-responsive">
            <table class="tpk-table">
                <thead>
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th width="120">NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th class="text-center">C1: Minat (Benefit)</th>
                        <th class="text-center">C2: Skill Utama (Benefit)</th>
                        <th class="text-center">C3: Program (Benefit)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($saw['items'] as $idx => $item)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-semibold">{{ $item['nim'] }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item['nama'] }}</div>
                                <span class="text-muted" style="font-size: 11px;">{{ $item['kategori'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="score-num">{{ $item['c1'] }}</span>
                                <span class="trace-label" title="{{ $item['minat_nama'] }}">{{ $item['minat_nama'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="score-num">{{ $item['c2'] }}</span>
                                <span class="trace-label" title="{{ $item['skill_nama'] }}">{{ $item['skill_nama'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="score-num">{{ $item['c3'] }}</span>
                                <span class="trace-label" title="{{ $item['peluang_nama'] }}">{{ $item['peluang_nama'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data mahasiswa sesuai filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if(count($saw['items']) > 0)
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end">Nilai Minimum (MIN)</td>
                            <td class="text-center">{{ $saw['min']['c1'] }}</td>
                            <td class="text-center">{{ $saw['min']['c2'] }}</td>
                            <td class="text-center">{{ $saw['min']['c3'] }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end">Nilai Maksimum (MAX / Pembagi SAW)</td>
                            <td class="text-center text-primary">{{ $saw['max']['c1'] }}</td>
                            <td class="text-center text-primary">{{ $saw['max']['c2'] }}</td>
                            <td class="text-center text-primary">{{ $saw['max']['c3'] }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

{{-- ================= TAB 3: NORMALISASI MATRIKS SAW (R) ================= --}}
<div class="tpk-tab-pane {{ $activeTab === 'normalisasi' ? '' : 'd-none' }}" id="pane-normalisasi">
    <div class="panel">
        <div class="panel-header-wrapper">
            <div>
                <h6 class="panel-title">Matriks Normalisasi SAW (R)</h6>
                <p class="panel-subtitle">Standarisasi skala kriteria ke rentang 0 – 1 menggunakan nilai pembagi maksimum tiap kriteria.</p>
            </div>
        </div>

        <div class="formula-box">
            <span><strong>Rumus Kriteria Benefit:</strong> <code>R_ij = X_ij / MAX(X_j)</code></span>
            <span>Pembagi MAX: <strong>C1 = {{ $saw['max']['c1'] }}</strong> | <strong>C2 = {{ $saw['max']['c2'] }}</strong> | <strong>C3 = {{ $saw['max']['c3'] }}</strong></span>
        </div>

        <div class="table-responsive">
            <table class="tpk-table">
                <thead>
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th width="120">NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th class="text-center">R1 (Minat)</th>
                        <th class="text-center">R2 (Skill)</th>
                        <th class="text-center">R3 (Peluang)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($saw['items'] as $idx => $item)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-semibold">{{ $item['nim'] }}</td>
                            <td class="fw-bold text-dark">{{ $item['nama'] }}</td>
                            <td class="text-center fw-semibold">
                                {{ number_format($item['r1'], 4) }}
                                <span class="trace-label">{{ $item['c1'] }} / {{ $saw['max']['c1'] }}</span>
                            </td>
                            <td class="text-center fw-semibold">
                                {{ number_format($item['r2'], 4) }}
                                <span class="trace-label">{{ $item['c2'] }} / {{ $saw['max']['c2'] }}</span>
                            </td>
                            <td class="text-center fw-semibold">
                                {{ number_format($item['r3'], 4) }}
                                <span class="trace-label">{{ $item['c3'] }} / {{ $saw['max']['c3'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data mahasiswa sesuai filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ================= TAB 4: PERANKINGAN AKHIR (V) ================= --}}
<div class="tpk-tab-pane {{ $activeTab === 'ranking' ? '' : 'd-none' }}" id="pane-ranking">
    <div class="panel">
        <div class="panel-header-wrapper">
            <div>
                <h6 class="panel-title">Hasil Perankingan Akhir & Skor Preferensi (V)</h6>
                <p class="panel-subtitle">Urutan kandidat terbaik hasil penjumlahan perkalian matriks ternormalisasi SAW dengan bobot AHP.</p>
            </div>
        </div>

        <div class="formula-box">
            <span><strong>Rumus Preferensi:</strong> <code>V_i = (R1 &times; {{ number_format($ahp['weights'][0], 4) }}) + (R2 &times; {{ number_format($ahp['weights'][1], 4) }}) + (R3 &times; {{ number_format($ahp['weights'][2], 4) }})</code></span>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Total Bobot = 1.0000</span>
        </div>

        <div class="table-responsive">
            <table class="tpk-table">
                <thead>
                    <tr>
                        <th class="text-center" width="80">Rank</th>
                        <th width="120">NIM</th>
                        <th>Nama Mahasiswa & Bidang Minat</th>
                        <th class="text-center">Detail Perkalian Bobot</th>
                        <th class="text-center" width="130">Skor Akhir (V)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($saw['ranked'] as $item)
                        <tr>
                            <td class="text-center">
                                <span class="rank-badge">
                                    {{ $item['rank'] }}
                                </span>
                            </td>
                            <td class="fw-semibold">{{ $item['nim'] }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item['nama'] }}</div>
                                <div class="text-muted" style="font-size: 11px;">
                                    {{ $item['minat_nama'] }} &bull; {{ $item['skill_nama'] }}
                                </div>
                            </td>
                            <td class="text-center" style="font-size: 11.5px; color: #475569;">
                                ({{ number_format($item['r1'], 2) }} &times; {{ number_format($ahp['weights'][0], 4) }}) +
                                ({{ number_format($item['r2'], 2) }} &times; {{ number_format($ahp['weights'][1], 4) }}) +
                                ({{ number_format($item['r3'], 2) }} &times; {{ number_format($ahp['weights'][2], 4) }})
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border" style="font-size: 13px; font-weight: 800; padding: 6px 12px;">
                                    {{ number_format($item['v'], 4) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Tidak ada data mahasiswa sesuai filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabButtons = document.querySelectorAll('.tpk-tab-btn');
        const tabPanes = document.querySelectorAll('.tpk-tab-pane');
        const filterTabInput = document.getElementById('filter_active_tab');

        tabButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const target = this.getAttribute('data-tab-target');

                tabButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                tabPanes.forEach(pane => {
                    if (pane.id === 'pane-' + target) {
                        pane.classList.remove('d-none');
                    } else {
                        pane.classList.add('d-none');
                    }
                });

                if (filterTabInput) {
                    filterTabInput.value = target;
                }

                // Update URL query param without reload so tab persists on refresh
                const url = new URL(window.location.href);
                url.searchParams.set('tab', target);
                window.history.replaceState({}, '', url);
            });
        });
    });
</script>

@endsection
