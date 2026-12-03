@extends('layouts.admin')

@section('title', 'Kelola Periode Asesmen')

@section('topbar_title', 'Kelola Periode Asesmen')

@section('topbar_sub', 'Monitoring partisipasi mahasiswa dan manajemen periode pengisian instrumen asesmen minat bakat')

@section('content')

{{-- FLASH MESSAGE NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3 py-2 px-3 shadow-sm" role="alert" style="border-radius: 8px; font-size: 13px;">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3 py-2 px-3 shadow-sm" role="alert" style="border-radius: 8px; font-size: 13px;">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div>
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
        <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
    </div>
@endif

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

    /* ============ ATUR PERIODE BUTTON (HEADER) ============ */
    .top-action-bar {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 16px;
    }
    .btn-atur-periode {
        background: #081F5C;
        color: #ffffff;
        border: none;
        padding: 7px 15px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: 0.15s;
        box-shadow: 0 2px 6px rgba(8, 31, 92, 0.18);
        white-space: nowrap;
    }
    .btn-atur-periode:hover {
        background: #0c2b7d;
        transform: translateY(-1px);
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(8, 31, 92, 0.28);
    }

    /* ============ STATUS CARDS (IDENTIK DENGAN GAMBAR 1) ============ */
    .status-card-pipih {
        border-radius: 12px;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 13px;
        background: #fff;
        border: 1.5px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        height: 100%;
    }
    .status-card-pipih:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    .status-card-pipih .icon-box {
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
    .status-card-pipih.biru .icon-box { background: #081F5C; color: #ffffff; }
    .status-card-pipih.hijau .icon-box { background: #047857; color: #ffffff; }
    .status-card-pipih.pink .icon-box { background: #b91c1c; color: #ffffff; }

    .status-card-pipih .card-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }
    .status-card-pipih .card-info .number {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
        letter-spacing: -0.4px;
        margin-bottom: 1px;
    }
    .status-card-pipih .card-info .label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 1px;
        white-space: nowrap;
    }
    .status-card-pipih .card-info .subtext {
        font-size: 10.5px;
        font-weight: 600;
        color: #64748b;
        line-height: 1.2;
    }
    .status-card-pipih .subtext .trend-up {
        color: #047857;
        font-weight: 700;
    }
    .status-card-pipih .subtext .bold-green {
        color: #047857;
        font-weight: 700;
    }
    .status-card-pipih .subtext .bold-red {
        color: #b91c1c;
        font-weight: 700;
    }

    /* ============ FILTER CARD ============ */
    .filter-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 16px;
    }
    .filter-label {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        display: block;
    }
    .filter-input {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        color: #1e293b;
        background: #fff;
        transition: 0.15s;
    }
    .filter-input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
    }
    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border: 1.5px solid #cbd5e1;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        transition: 0.15s;
        white-space: nowrap;
    }
    .btn-reset:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* ============ TABLE STYLING ============ */
    .table-wrap {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }
    .table-periode {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    .table-periode thead th {
        font-size: 10.5px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 14px;
        background: #f8fafc;
        border-bottom: 1.5px solid #e2e8f0;
    }
    .table-periode tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        color: #1e293b;
        vertical-align: middle;
    }
    .table-periode tbody tr:hover td {
        background: #f8fbff;
    }
    .periode-nama {
        font-weight: 700;
        color: #0f172a;
        font-size: 12.5px;
    }

    /* Respon Progress Bar */
    .progress-box {
        display: flex;
        flex-direction: column;
        gap: 4px;
        max-width: 130px;
    }
    .progress-text {
        font-weight: 700;
        font-size: 11.5px;
        color: #1e293b;
    }
    .progress-bar-wrap {
        height: 5px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }
    .progress-bar-fill {
        height: 100%;
        border-radius: 10px;
    }

    .badge-status-selesai,
    .badge-status-aktif {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        border: none;
    }
    .badge-status-selesai {
        background: #475569;
        color: #ffffff !important;
    }
    .badge-status-aktif {
        background: #047857;
        color: #ffffff !important;
    }

    /* Action Buttons (Warna solid, tenang, tidak transparan) */
    .btn-act-edit, .btn-act-delete, .btn-act-close, .btn-act-activate {
        border: none;
        border-radius: 6px;
        padding: 5px 9px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: 0.15s;
        color: #ffffff !important;
        white-space: nowrap;
    }
    .btn-act-close {
        background: #475569;
    }
    .btn-act-close:hover {
        background: #334155;
        color: #ffffff !important;
    }
    .btn-act-activate {
        background: #059669;
    }
    .btn-act-activate:hover {
        background: #047857;
        color: #ffffff !important;
    }
    .btn-act-edit {
        background: #d97706;
    }
    .btn-act-edit:hover {
        background: #b45309;
        color: #ffffff !important;
    }
    .btn-act-delete {
        background: #b91c1c;
    }
    .btn-act-delete:hover {
        background: #991b1b;
        color: #ffffff !important;
    }

    /* Pagination footer */
    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 16px;
        background: #f8fafc;
        border-top: 1.5px solid #e2e8f0;
        font-size: 11.5px;
        color: #64748b;
    }
    .pagination-btns {
        display: flex;
        gap: 4px;
        align-items: center;
    }
    .page-btn {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        color: #475569;
        padding: 4px 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: 0.15s;
    }
    .page-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .page-btn.active {
        background: #081F5C;
        color: #fff;
        border-color: #081F5C;
        font-weight: 700;
        min-width: 28px;
        text-align: center;
    }
    .page-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
    }
    .page-dots {
        color: #94a3b8;
        font-weight: 700;
        font-size: 11.5px;
        padding: 4px 5px;
        user-select: none;
        display: inline-flex;
        align-items: center;
    }

    /* ============ MODAL STYLING (STANDAR SEMUA KELOLA) ============ */
    .modal-asesmen .modal-content {
        border-radius: 10px;
        border: none;
        overflow: hidden;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.18);
    }
    .modal-asesmen .modal-header {
        background: #081F5C;
        border-bottom: none;
        padding: 16px 22px;
    }
    .modal-asesmen .modal-title {
        font-weight: 700;
        font-size: 16px;
        color: #ffffff;
    }
    .modal-asesmen .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.85;
    }
    .modal-asesmen .modal-header .btn-close:hover {
        opacity: 1;
    }
    .modal-asesmen .modal-body {
        padding: 20px 22px;
        background: #ffffff;
    }
    .modal-asesmen .form-label-custom {
        font-weight: 700;
        font-size: 12px;
        color: #1e293b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .modal-asesmen .form-control-custom {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        color: #1e293b;
        transition: 0.15s;
        font-family: inherit;
        width: 100%;
        background-color: #fff;
    }
    .modal-asesmen .form-select-custom {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8.5px 36px 8.5px 12px;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        background-color: #fff;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        width: 100%;
    }
    .modal-asesmen .form-select-custom:hover {
        border-color: #94a3b8;
    }
    .modal-asesmen .form-control-custom:focus,
    .modal-asesmen .form-select-custom:focus {
        border-color: #081F5C;
        box-shadow: 0 0 0 3px rgba(8, 31, 92, 0.12);
        outline: none;
    }
    .modal-asesmen .form-control-custom::placeholder {
        color: #94a3b8;
        font-size: 12px;
    }
    .modal-asesmen .modal-footer {
        padding: 14px 22px;
        border-top: 1.5px solid #f1f5f9;
        background: #ffffff;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .btn-modal-cancel {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #475569;
        font-weight: 700;
        font-size: 12px;
        border-radius: 8px;
        padding: 7px 18px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: 0.15s;
        text-decoration: none;
    }
    .btn-modal-cancel:hover {
        background: #f1f5f9;
        color: #1e293b;
    }
    .btn-modal-save {
        background: #081F5C;
        border: none;
        color: #ffffff;
        font-weight: 700;
        font-size: 12px;
        border-radius: 8px;
        padding: 7px 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(8, 31, 92, 0.25);
        transition: 0.15s;
    }
    .btn-modal-save:hover {
        background: #0c2b7d;
        transform: translateY(-1px);
        color: #ffffff;
    }
</style>

{{-- ================= STATUS MAHASISWA ================= --}}
<div class="panel">
    <div class="panel-header-wrapper">
        <div>
            <h2 class="panel-title">
                <i class="bi bi-pie-chart-fill" style="color: #081F5C;"></i> Status Partisipasi Mahasiswa
            </h2>
        </div>
        @if(session('user.role') === 'admin')
            <button type="button" class="btn-atur-periode" data-bs-toggle="modal" data-bs-target="#modalTambahPeriode">
                <i class="bi bi-plus-lg"></i> Atur Periode Asesmen
            </button>
        @endif
    </div>

    <div class="row g-3 mb-1">
        <div class="col-md-4">
            <div class="status-card-pipih biru">
                <div class="icon-box"><i class="bi bi-people-fill"></i></div>
                <div class="card-info">
                    <div class="number">{{ $stats['mahasiswa_aktif'] }}</div>
                    <div class="label">Mahasiswa Aktif Terdata</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="status-card-pipih hijau">
                <div class="icon-box"><i class="bi bi-clipboard-check"></i></div>
                <div class="card-info">
                    <div class="number">{{ $stats['sudah_asesmen'] }}</div>
                    <div class="label">Sudah Mengisi Asesmen</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="status-card-pipih pink">
                <div class="icon-box"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div class="card-info">
                    <div class="number">{{ $stats['belum_asesmen'] }}</div>
                    <div class="label">Belum Mengisi Asesmen</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= FILTER PENCARIAN PERIODE ================= --}}
<div class="filter-card">
    <form action="{{ route('admin.asesmen') }}" method="GET" id="filterAsesmenForm">
        <div class="d-flex gap-2 align-items-end flex-wrap flex-md-nowrap">
            <div class="flex-grow-1">
                <label class="filter-label">
                    <i class="bi bi-search me-1" style="color: #081F5C;"></i> CARI PERIODE ASESMEN
                </label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="filter-input" 
                       placeholder="Cari nama periode asesmen (tekan Enter)...">
            </div>

            {{-- Hidden input for per_page --}}
            <input type="hidden" name="per_page" id="perPageInputAsesmen" value="{{ request('per_page', '10') }}">

            @if(request()->filled('search'))
                <div>
                    <a href="{{ route('admin.asesmen') }}" class="btn-reset" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            @endif
        </div>
    </form>
</div>

{{-- ================= TABEL RIWAYAT PERIODE ASESMEN ================= --}}
<div class="table-wrap">
    <div class="table-responsive">
        <table class="table-periode">
            <thead>
                <tr>
                    <th style="width: 25%;">NAMA PERIODE ASESMEN</th>
                    <th style="width: 15%;">TANGGAL DIBUKA</th>
                    <th style="width: 15%;">TANGGAL BERAKHIR</th>
                    <th style="width: 18%;">RESPON MAHASISWA</th>
                    <th style="width: 8%; text-align: center;">STATUS</th>
                    @if(session('user.role') === 'admin')
                        <th style="width: 19%; min-width: 170px; text-align: center;">AKSI</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($periodes as $item)
                    <tr>
                        <td>
                            <div class="periode-nama">{{ $item->nama }}</div>
                        </td>
                        <td class="text-muted" style="font-size: 11.5px;">
                            <i class="bi bi-calendar-event me-1"></i>{{ $item->tgl_buka_formatted }}
                        </td>
                        <td class="text-muted" style="font-size: 11.5px;">
                            <i class="bi bi-calendar-check me-1"></i>{{ $item->tgl_berakhir_formatted }}
                        </td>
                        <td>
                            <div class="progress-box">
                                <span class="progress-text">{{ $item->respon_text }}</span>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill" 
                                         style="width: {{ $item->persen }}%; background-color: {{ $item->warna_bar }};">
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            @if ($item->status === 'Aktif')
                                <span class="badge-status-aktif">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 7px;"></i>Aktif
                                </span>
                            @else
                                <span class="badge-status-selesai">Selesai</span>
                            @endif
                        </td>
                        @if(session('user.role') === 'admin')
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    @if ($item->status === 'Aktif')
                                        <button type="button" 
                                                class="btn-act-close" 
                                                title="Tutup Periode Asesmen Ini"
                                                onclick="openTutupPeriodeModal({{ $item->id_periode }}, '{{ addslashes($item->nama) }}')">
                                            <i class="bi bi-lock-fill"></i> Tutup
                                        </button>
                                    @else
                                        <button type="button" 
                                                class="btn-act-activate" 
                                                title="Buka / Aktifkan Kembali Periode Ini"
                                                onclick="openAktifkanPeriodeModal({{ $item->id_periode }}, '{{ addslashes($item->nama) }}')">
                                            <i class="bi bi-unlock-fill"></i> Buka
                                        </button>
                                    @endif
                                    <button type="button" 
                                            class="btn-act-edit" 
                                            title="Edit Periode"
                                            onclick="openEditPeriodeModal({{ $item->id_periode }}, '{{ addslashes($item->nama) }}', '{{ $item->tgl_buka }}', '{{ $item->tgl_berakhir }}', '{{ $item->status }}')">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn-act-delete" 
                                            title="Hapus Periode"
                                            onclick="openHapusPeriodeModal({{ $item->id_periode }}, '{{ addslashes($item->nama) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ session('user.role') === 'admin' ? 6 : 5 }}" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada riwayat periode asesmen yang sesuai pencarian. 
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer: info + per_page + pagination --}}
    <div class="table-footer">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div>
                Menampilkan <strong>{{ $periodes->firstItem() ?? 0 }}–{{ $periodes->lastItem() ?? 0 }}</strong> dari <strong>{{ $totalPeriode ?? $stats['total_periode'] ?? $periodes->total() }}</strong> periode asesmen
            </div>
            <span class="text-muted opacity-50 d-none d-sm-inline">•</span>
            <div class="d-flex align-items-center gap-1.5">
                <span class="text-muted" style="font-size: 11.5px;">Tampilkan:</span>
                <select class="form-select form-select-sm" 
                        style="width: 110px; min-width: 110px; font-size: 11.5px; height: 30px; padding: 2px 24px 2px 8px; border-radius: 6px; border-color: #cbd5e1; cursor: pointer;" 
                        onchange="document.getElementById('perPageInputAsesmen').value = this.value; document.getElementById('filterAsesmenForm').submit();">
                    <option value="10" {{ request('per_page', '10') == '10' ? 'selected' : '' }}>10 baris</option>
                    <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 baris</option>
                    <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua Data</option>
                </select>
            </div>
        </div>
        <div class="pagination-btns">
            @if ($periodes->onFirstPage())
                <span class="page-btn disabled">Sebelumnya</span>
            @else
                <a href="{{ $periodes->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
            @endif

            @php
                $totalPages = $periodes->lastPage();
                $current = $periodes->currentPage();

                if ($totalPages <= 5) {
                    $pagesToShow = range(1, $totalPages);
                } elseif ($current <= 3) {
                    $pagesToShow = [1, 2, 3, 4, $totalPages];
                } elseif ($current >= $totalPages - 2) {
                    $pagesToShow = [1, $totalPages - 3, $totalPages - 2, $totalPages - 1, $totalPages];
                } else {
                    $pagesToShow = [1, $current - 1, $current, $current + 1, $totalPages];
                }
                $pagesToShow = array_values(array_unique($pagesToShow));
                sort($pagesToShow);
            @endphp

            @foreach ($pagesToShow as $idx => $p)
                @if ($idx > 0 && $p > $pagesToShow[$idx - 1] + 1)
                    <span class="page-dots">...</span>
                @endif
                <a href="{{ $periodes->url($p) }}" class="page-btn {{ $current == $p ? 'active' : '' }}">{{ $p }}</a>
            @endforeach

            @if ($periodes->hasMorePages())
                <a href="{{ $periodes->nextPageUrl() }}" class="page-btn">Berikutnya</a>
            @else
                <span class="page-btn disabled">Berikutnya</span>
            @endif
        </div>
    </div>
</div>

{{-- ================= MODAL: TAMBAH PERIODE ASESMEN ================= --}}
@if(session('user.role') === 'admin')
<div class="modal fade modal-asesmen" id="modalTambahPeriode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.asesmen.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-calendar-plus me-2"></i> Atur Periode Asesmen Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Nama Periode --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Nama Periode Asesmen <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               class="form-control form-control-sm" 
                               placeholder="Contoh: Semester Ganjil 2025/2026" 
                               required 
                               style="border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 7px 12px;">
                    </div>

                    {{-- Tanggal Buka --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Tanggal Dibuka <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               name="tgl_buka" 
                               class="form-control form-control-sm" 
                               value="{{ date('Y-m-d') }}" 
                               required 
                               style="border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 7px 12px;">
                    </div>

                    {{-- Tanggal Berakhir --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Tanggal Berakhir <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               name="tgl_berakhir" 
                               class="form-control form-control-sm" 
                               value="{{ date('Y-m-d', strtotime('+14 days')) }}" 
                               required 
                               style="border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 7px 12px;">
                    </div>

                    {{-- Status Periode --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Status Periode <span class="text-danger">*</span>
                        </label>
                        <select name="status" class="form-select form-select-custom" required>
                            <option value="Aktif" selected>Aktif (Bisa Diisi Mahasiswa)</option>
                            <option value="Selesai">Selesai (Ditutup / Arsip)</option>
                        </select>
                    </div>

                    <div class="form-check mt-2.5 d-flex align-items-center gap-2">
                        <input class="form-check-input mt-0" type="checkbox" name="jadikan_utama" value="1" id="jadikanUtamaTambah" checked style="cursor: pointer; width: 17px; height: 17px;">
                        <label class="form-check-label text-muted" for="jadikanUtamaTambah" style="cursor: pointer; font-size: 12.5px; user-select: none;">
                            Tutup periode aktif lainnya jika periode ini diaktifkan
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-save">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Periode
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: EDIT PERIODE ASESMEN ================= --}}
<div class="modal fade modal-asesmen" id="modalEditPeriode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formEditPeriode" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: #d97706;">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i> Edit Data Periode Asesmen
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Nama Periode --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Nama Periode Asesmen <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               id="edit_nama"
                               class="form-control form-control-sm" 
                               required 
                               style="border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 7px 12px;">
                    </div>

                    {{-- Tanggal Buka --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Tanggal Dibuka <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               name="tgl_buka" 
                               id="edit_tgl_buka"
                               class="form-control form-control-sm" 
                               required 
                               style="border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 7px 12px;">
                    </div>

                    {{-- Tanggal Berakhir --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Tanggal Berakhir <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               name="tgl_berakhir" 
                               id="edit_tgl_berakhir"
                               class="form-control form-control-sm" 
                               required 
                               style="border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 7px 12px;">
                    </div>

                    {{-- Status Periode --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            Status Periode <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="edit_status" class="form-select form-select-custom" required>
                            <option value="Aktif">Aktif (Bisa Diisi Mahasiswa)</option>
                            <option value="Selesai">Selesai (Ditutup / Arsip)</option>
                        </select>
                    </div>

                    <div class="form-check mt-2.5 d-flex align-items-center gap-2">
                        <input class="form-check-input mt-0" type="checkbox" name="jadikan_utama" value="1" id="jadikanUtamaEdit" style="cursor: pointer; width: 17px; height: 17px;">
                        <label class="form-check-label text-muted" for="jadikanUtamaEdit" style="cursor: pointer; font-size: 12.5px; user-select: none;">
                            Tutup periode aktif lainnya jika periode ini diaktifkan
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-save" style="background: #d97706; box-shadow: 0 3px 10px rgba(217, 119, 6, 0.25);">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: HAPUS PERIODE ASESMEN ================= --}}
<div class="modal fade modal-asesmen" id="modalHapusPeriode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content">
            <form id="formHapusPeriode" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header" style="background: #b91c1c;">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Hapus Periode Asesmen
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-1" style="font-size: 14px; color: #1e293b;">
                        Apakah Anda yakin ingin menghapus data periode:
                    </p>
                    <h6 class="fw-bold text-danger my-2" id="hapus_nama_periode">-</h6>
                    <small class="text-muted d-block mt-2">
                        Riwayat pengaturan periode asesmen ini akan dihapus dari sistem.
                    </small>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold" style="background: #b91c1c; border-color: #b91c1c; border-radius: 8px; padding: 7px 20px; font-size: 12px;">
                        <i class="bi bi-trash-fill me-1"></i> Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- ================= MODAL: TUTUP PERIODE ASESMEN ================= --}}
<div class="modal fade modal-asesmen" id="modalTutupPeriode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content">
            <form id="formTutupPeriode" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: #475569;">
                    <h5 class="modal-title">
                        <i class="bi bi-lock-fill me-2"></i> Tutup Periode Asesmen
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-1" style="font-size: 14px; color: #1e293b;">
                        Apakah Anda yakin ingin menutup periode asesmen:
                    </p>
                    <h6 class="fw-bold my-2" style="color: #081F5C; font-size: 15px;" id="tutup_nama_periode">-</h6>
                    <small class="text-muted d-block mt-2" style="font-size: 11.5px; line-height: 1.5;">
                        Setelah periode ditutup, formulir pengisian asesmen minat & bakat untuk mahasiswa akan dinonaktifkan.
                    </small>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn fw-bold text-white" style="background: #475569; border-radius: 8px; padding: 7px 20px; font-size: 12px;">
                        <i class="bi bi-lock-fill me-1"></i> Ya, Tutup Periode
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: AKTIFKAN PERIODE ASESMEN ================= --}}
<div class="modal fade modal-asesmen" id="modalAktifkanPeriode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content">
            <form id="formAktifkanPeriode" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: #059669;">
                    <h5 class="modal-title">
                        <i class="bi bi-unlock-fill me-2"></i> Buka / Aktifkan Periode
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-1" style="font-size: 14px; color: #1e293b;">
                        Apakah Anda yakin ingin membuka / mengaktifkan periode:
                    </p>
                    <h6 class="fw-bold text-success my-2" style="font-size: 15px;" id="aktifkan_nama_periode">-</h6>
                    <small class="text-muted d-block mt-2" style="font-size: 11.5px; line-height: 1.5;">
                        Periode aktif lainnya akan otomatis diselesaikan, dan formulir asesmen mahasiswa dapat kembali diisi.
                    </small>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold text-white" style="background: #059669; border-radius: 8px; padding: 7px 20px; font-size: 12px;">
                        <i class="bi bi-unlock-fill me-1"></i> Ya, Aktifkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    @if(session('user.role') === 'admin')
    function openEditPeriodeModal(id, nama, tglBuka, tglBerakhir, status) {
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_tgl_buka').value = tglBuka;
        document.getElementById('edit_tgl_berakhir').value = tglBerakhir;
        document.getElementById('edit_status').value = status;
        document.getElementById('formEditPeriode').action = "{{ url('admin/asesmen') }}/" + id;

        const modal = new bootstrap.Modal(document.getElementById('modalEditPeriode'));
        modal.show();
    }

    function openTutupPeriodeModal(id, nama) {
        document.getElementById('tutup_nama_periode').textContent = nama;
        document.getElementById('formTutupPeriode').action = "{{ url('admin/asesmen') }}/" + id + "/tutup";

        const modal = new bootstrap.Modal(document.getElementById('modalTutupPeriode'));
        modal.show();
    }

    function openAktifkanPeriodeModal(id, nama) {
        document.getElementById('aktifkan_nama_periode').textContent = nama;
        document.getElementById('formAktifkanPeriode').action = "{{ url('admin/asesmen') }}/" + id + "/aktifkan";

        const modal = new bootstrap.Modal(document.getElementById('modalAktifkanPeriode'));
        modal.show();
    }

    function openHapusPeriodeModal(id, nama) {
        document.getElementById('hapus_nama_periode').textContent = nama;
        document.getElementById('formHapusPeriode').action = "{{ url('admin/asesmen') }}/" + id;

        const modal = new bootstrap.Modal(document.getElementById('modalHapusPeriode'));
        modal.show();
    }
    @endif
</script>
@endsection
