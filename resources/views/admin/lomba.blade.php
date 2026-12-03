@extends('layouts.admin')

@section('title', session('user.role') === 'admin' ? 'Kelola Lomba' : 'Data Lomba')

@section('topbar_title', session('user.role') === 'admin' ? 'Kelola Lomba' : 'Data Lomba')

@section('topbar_sub', session('user.role') === 'admin' ? 'Manajemen daftar kompetisi aktif, tingkat, kuota mahasiswa, dan periode pelaksanaan' : 'Informasi daftar kompetisi aktif, tingkat, kuota mahasiswa, dan periode pelaksanaan')

@section('content')

<style>
    /* ============ CARD PANEL (IDENTIK DENGAN DASHBOARD) ============ */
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
    .badge-total-stat {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 5px 12px;
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-tambah {
        background: #081F5C;
        color: #fff;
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
    }
    .btn-tambah:hover {
        background: #0c2b7d;
        transform: translateY(-1px);
        color: #fff;
        box-shadow: 0 4px 10px rgba(8, 31, 92, 0.28);
    }

    /* ============ QUICK STATUS TABS (FILTER LANGSUNG KLIK) ============ */
    .quick-tabs-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        overflow-x: auto;
        padding-bottom: 4px;
        scrollbar-width: thin;
    }
    .quick-tab-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .quick-tab-item:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .quick-tab-item.active {
        background: #081F5C;
        border-color: #081F5C;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(8, 31, 92, 0.2);
    }
    .quick-tab-badge {
        padding: 2px 7px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        background: #f1f5f9;
        color: #475569;
    }
    .quick-tab-item.active .quick-tab-badge {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }

    /* Card filter */
    .filter-card {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 14px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
    }
    .filter-label {
        font-size: 10px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
    }
    .filter-input, .filter-select {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        color: #1e293b;
        background: #fff;
        transition: 0.15s;
    }
    .filter-input:focus, .filter-select:focus {
        outline: none;
        border-color: #081F5C;
        box-shadow: 0 0 0 2px rgba(8, 31, 92, 0.12);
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

    /* Tabel */
    .table-wrap {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
        width: 100%;
    }
    .table-custom {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    .table-custom thead th {
        font-size: 10.5px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 14px;
        background: #f8fafc;
        border-bottom: 1.5px solid #e2e8f0;
    }
    .table-custom tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        color: #1e293b;
        vertical-align: middle;
    }
    .table-custom tbody tr:hover td {
        background: #f8fbff;
    }
    .badge-tingkat {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        background: #081F5C;
        color: #ffffff !important;
        border: none;
        line-height: 1.2;
    }
    .btn-edit,
    .btn-hapus {
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 11.5px;
        font-weight: 600;
        border: none;
        transition: 0.15s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        color: #ffffff !important;
    }
    .btn-edit {
        background: #d97706;
    }
    .btn-edit:hover {
        background: #b45309;
        color: #ffffff !important;
    }
    .btn-cabang {
        background: #047857;
        color: #ffffff !important;
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 6px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        transition: 0.15s;
        text-decoration: none;
    }
    .btn-cabang:hover {
        background: #065f46;
        color: #ffffff !important;
    }
    .btn-hapus {
        background: #b91c1c;
    }
    .btn-hapus:hover {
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

    /* ============ MODAL STYLING (PERSIS KELOLA MINAT) ============ */
    .modal-lomba .modal-content {
        border-radius: 10px;
        border: none;
        overflow: hidden;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.18);
    }
    .modal-lomba .modal-header {
        background: #081F5C;
        border-bottom: none;
        padding: 16px 22px;
    }
    .modal-lomba .modal-title {
        font-weight: 700;
        font-size: 16px;
        color: #ffffff;
    }
    .modal-lomba .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.85;
    }
    .modal-lomba .modal-header .btn-close:hover {
        opacity: 1;
    }
    .modal-lomba .modal-body {
        padding: 20px 22px;
        background: #ffffff;
    }
    .modal-lomba .form-label-custom {
        font-weight: 700;
        font-size: 12px;
        color: #1e293b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .modal-lomba .form-control-custom {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        color: #1e293b;
        transition: 0.15s;
        font-family: inherit;
        width: 100%;
    }
    .modal-lomba .form-control-custom:focus {
        border-color: #081F5C;
        box-shadow: 0 0 0 2px rgba(8, 31, 92, 0.12);
        outline: none;
    }
    .modal-lomba .form-control-custom::placeholder {
        color: #94a3b8;
        font-size: 12px;
    }
    .modal-lomba .modal-footer {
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
        transition: 0.15s;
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
        box-shadow: 0 2px 8px rgba(8, 31, 92, 0.25);
        transition: 0.15s;
    }
    .btn-modal-save:hover {
        background: #0c2b7d;
        transform: translateY(-1px);
        color: #ffffff;
    }

</style>

{{-- ================= PANEL UTAMA (IDENTIK DENGAN DASHBOARD) ================= --}}
<div class="panel">
    <div class="panel-header-wrapper">
        <div>
            <h2 class="panel-title">
                <i class="bi bi-trophy-fill text-primary"></i> Data Kompetisi
            </h2>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge-total-stat">
                <i class="bi bi-trophy text-primary"></i> Total: <strong class="text-primary">{{ $totalLomba }}</strong> Lomba
            </span>
            @if(session('user.role') === 'admin')
                <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahLomba">
                    <i class="bi bi-plus-lg"></i> Tambah Lomba Baru
                </button>
            @endif
        </div>
    </div>

    {{-- ================= QUICK STATUS TABS (FILTER LANGSUNG KLIK) ================= --}}
    <div class="quick-tabs-wrapper">
        <a href="{{ route('admin.lomba', array_filter(['search' => request('search'), 'per_page' => request('per_page')])) }}" 
           class="quick-tab-item {{ !request('tingkat') || request('tingkat') == 'Semua' ? 'active' : '' }}">
            <i class="bi bi-grid-fill me-1"></i>
            <span>Semua Tingkat</span>
            <span class="quick-tab-badge">{{ $tingkatCounts['Semua'] ?? $totalLomba }}</span>
        </a>
        @foreach(['Nasional', 'Regional', 'Internasional', 'Provinsi', 'Lokal'] as $t)
            <a href="{{ route('admin.lomba', array_filter(['tingkat' => $t, 'search' => request('search'), 'per_page' => request('per_page')])) }}" 
               class="quick-tab-item {{ request('tingkat') == $t ? 'active' : '' }}">
                <span>{{ $t }}</span>
                <span class="quick-tab-badge">{{ $tingkatCounts[$t] ?? 0 }}</span>
            </a>
        @endforeach
    </div>
</div>

{{-- ================= FILTER INSTANT ================= --}}
<div class="filter-card">
    <form action="{{ route('admin.lomba') }}" method="GET" id="filterLombaForm">
        @if(request('tingkat') && request('tingkat') !== 'Semua')
            <input type="hidden" name="tingkat" value="{{ request('tingkat') }}">
        @endif
        <div class="d-flex gap-2 align-items-end flex-wrap flex-md-nowrap">
            {{-- Cari Lomba --}}
            <div class="flex-grow-1">
                <label class="filter-label">
                    <i class="bi bi-search me-1 text-primary"></i> CARI LOMBA
                </label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="filter-input" 
                       placeholder="Cari nama kompetisi atau penyelenggara (tekan Enter)...">
            </div>

            {{-- Hidden input for per_page --}}
            <input type="hidden" name="per_page" id="perPageInputLomba" value="{{ request('per_page', '10') }}">

            {{-- Reset Button --}}
            @if(request()->filled('search') || (request()->filled('tingkat') && request('tingkat') != 'Semua'))
                <div>
                    <a href="{{ route('admin.lomba') }}" class="btn-reset" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            @endif
        </div>
    </form>
</div>

{{-- ================= TABEL LOMBA (PERSIS SESUAI GAMBAR) ================= --}}
<div class="table-wrap">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">NO</th>
                    <th style="min-width: 280px; text-align: left;">NAMA KOMPETISI</th>
                    <th style="width: 140px; max-width: 150px; text-align: left;">PENYELENGGARA</th>
                    <th style="width: 105px; text-align: center;">TINGKAT</th>
                    <th style="width: 85px; text-align: center;">KUOTA</th>
                    <th style="width: 150px; text-align: left;">PERIODE LOMBA</th>
                    <th style="width: {{ session('user.role') === 'admin' ? '210px' : '125px' }}; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lombas as $i => $l)
                    <tr>
                        <td class="text-muted text-center" style="font-size: 11.5px;">{{ $lombas->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 700; font-size: 12.5px; color: #0f172a;">{{ $l->nama }}</div>
                            @if(!empty($l->deskripsi))
                                <div style="font-size: 11px; font-weight: normal; color: #64748b; line-height: 1.4; margin-top: 3px;">
                                    {{ Str::limit($l->deskripsi, 110) }}
                                </div>
                            @endif
                            <div class="mt-1 d-flex align-items-center gap-1">
                                <span class="badge" style="background: #f1f5f9; color: #047857; border: 1px solid #cbd5e1; font-size: 10.5px; font-weight: 700;">
                                    <i class="bi bi-diagram-3-fill me-1"></i> {{ $l->cabang_count }} Cabang Lomba
                                </span>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #334155; line-height: 1.35; max-width: 140px; word-break: normal;">
                                {{ $l->penyelenggara }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge-tingkat">{{ $l->tingkat }}</span>
                        </td>
                        <td class="text-center">
                            <span style="font-weight: 700; color: #081F5C;">{{ $l->kuota_peserta }}</span>
                            <span class="text-muted" style="font-size: 11px;">Mhs</span>
                        </td>
                        <td>
                            <div style="font-size: 11.5px; font-weight: 600; color: #334155; white-space: nowrap;">
                                {{ \Carbon\Carbon::parse($l->tanggal_mulai)->format('d M') }} – {{ \Carbon\Carbon::parse($l->tanggal_selesai)->translatedFormat('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-center gap-1" style="white-space: nowrap;">
                                <button type="button" 
                                        class="btn-cabang" 
                                        title="{{ session('user.role') === 'admin' ? 'Kelola Cabang / Bidang Perlombaan' : 'Lihat Daftar Cabang Perlombaan' }}"
                                        onclick='openCabangModal({{ $l->id_lomba }}, @json($l->nama), @json($l->cabang))'>
                                    <i class="bi bi-diagram-3-fill"></i> {{ session('user.role') === 'admin' ? 'Cabang' : 'Lihat Cabang' }}
                                </button>
                                @if(session('user.role') === 'admin')
                                    <button type="button" 
                                            class="btn-edit" 
                                            onclick="openEditModal({{ $l->id_lomba }}, '{{ addslashes($l->nama) }}', '{{ addslashes($l->penyelenggara) }}', '{{ addslashes($l->tingkat) }}', {{ $l->kuota_peserta }}, '{{ \Carbon\Carbon::parse($l->tanggal_mulai)->format('Y-m-d') }}', '{{ \Carbon\Carbon::parse($l->tanggal_selesai)->format('Y-m-d') }}', '{{ addslashes($l->deskripsi) }}')">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button type="button" 
                                            class="btn-hapus" 
                                            onclick="openHapusModal({{ $l->id_lomba }}, '{{ addslashes($l->nama) }}')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada data kompetisi yang ditemukan.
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
                Menampilkan <strong>{{ $lombas->firstItem() ?? 0 }}–{{ $lombas->lastItem() ?? 0 }}</strong> dari <strong>{{ $totalLomba }}</strong> kompetisi
            </div>
            <span class="text-muted opacity-50 d-none d-sm-inline">•</span>
            <div class="d-flex align-items-center gap-1.5">
                <span class="text-muted" style="font-size: 11.5px;">Tampilkan:</span>
                <select class="form-select form-select-sm" 
                        style="width: 110px; min-width: 110px; font-size: 11.5px; height: 30px; padding: 2px 24px 2px 8px; border-radius: 6px; border-color: #cbd5e1; cursor: pointer;" 
                        onchange="document.getElementById('perPageInputLomba').value = this.value; document.getElementById('filterLombaForm').submit();">
                    <option value="10" {{ request('per_page', '10') == '10' ? 'selected' : '' }}>10 baris</option>
                    <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 baris</option>
                    <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua Data</option>
                </select>
            </div>
        </div>
        <div class="pagination-btns">
            @if ($lombas->onFirstPage())
                <span class="page-btn disabled">Sebelumnya</span>
            @else
                <a href="{{ $lombas->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
            @endif

            @php
                $totalPages = $lombas->lastPage();
                $current = $lombas->currentPage();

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
                <a href="{{ $lombas->url($p) }}" class="page-btn {{ $current == $p ? 'active' : '' }}">{{ $p }}</a>
            @endforeach

            @if ($lombas->hasMorePages())
                <a href="{{ $lombas->nextPageUrl() }}" class="page-btn">Berikutnya</a>
            @else
                <span class="page-btn disabled">Berikutnya</span>
            @endif
        </div>
    </div>
</div>

@if(session('user.role') === 'admin')
{{-- ================= MODAL: TAMBAH LOMBA BARU ================= --}}
<div class="modal fade modal-lomba" id="modalTambahLomba" tabindex="-1" aria-labelledby="modalTambahLombaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.lomba.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLombaLabel">
                        <i class="bi bi-trophy-fill me-1"></i> Tambah Lomba Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Nama Kompetisi --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-award-fill text-muted"></i> Nama Kompetisi <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               class="form-control-custom" 
                               placeholder="Contoh: KMIPN VII 2027 atau GEMASTIK XX" 
                               required>
                    </div>

                    {{-- Penyelenggara --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-building text-muted"></i> Penyelenggara <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="penyelenggara" 
                               class="form-control-custom" 
                               placeholder="Contoh: Bakorma Politeknik Se-Indonesia / Puspresnas" 
                               required>
                    </div>

                    {{-- Tingkat & Kuota Peserta --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-globe text-muted"></i> Tingkat <span class="text-danger">*</span>
                            </label>
                            <select name="tingkat" class="form-select form-control-custom" style="cursor: pointer;" required>
                                <option value="Nasional">Nasional</option>
                                <option value="Regional">Regional</option>
                                <option value="Internasional">Internasional</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Lokal">Lokal</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-people-fill text-muted"></i> Kuota Peserta <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="kuota_peserta" 
                                   class="form-control-custom" 
                                   placeholder="Contoh: 15" 
                                   min="1" 
                                   required>
                        </div>
                    </div>

                    {{-- Tanggal Mulai & Tanggal Selesai --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-calendar-event text-muted"></i> Tanggal Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_mulai" 
                                   class="form-control-custom" 
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-calendar-check text-muted"></i> Tanggal Selesai <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_selesai" 
                                   class="form-control-custom" 
                                   required>
                        </div>
                    </div>

                    {{-- Deskripsi Kompetisi --}}
                    <div class="mb-2">
                        <label class="form-label-custom">
                            <i class="bi bi-pencil-square text-muted"></i> Deskripsi Kompetisi <span class="text-danger">*</span>
                        </label>
                        <textarea name="deskripsi" 
                                  rows="3" 
                                  class="form-control-custom" 
                                  placeholder="Tuliskan gambaran umum, bidang lomba, dan persyaratan..." 
                                  required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                    <button type="submit" class="btn-modal-save">
                        <i class="bi bi-floppy-fill"></i> Simpan Lomba
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: EDIT LOMBA ================= --}}
<div class="modal fade modal-lomba" id="modalEditLomba" tabindex="-1" aria-labelledby="modalEditLombaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formEditLomba" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: #d97706; border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalEditLombaLabel">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data Lomba
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                </div>
                <div class="modal-body">
                    {{-- Nama Kompetisi --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-award-fill text-muted"></i> Nama Kompetisi <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               id="edit_nama" 
                               class="form-control-custom" 
                               placeholder="Masukkan nama kompetisi" 
                               required>
                    </div>

                    {{-- Penyelenggara --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-building text-muted"></i> Penyelenggara <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="penyelenggara" 
                               id="edit_penyelenggara" 
                               class="form-control-custom" 
                               placeholder="Masukkan nama penyelenggara" 
                               required>
                    </div>

                    {{-- Tingkat & Kuota Peserta --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-globe text-muted"></i> Tingkat <span class="text-danger">*</span>
                            </label>
                            <select name="tingkat" id="edit_tingkat" class="form-select form-control-custom" style="cursor: pointer;" required>
                                <option value="Nasional">Nasional</option>
                                <option value="Regional">Regional</option>
                                <option value="Internasional">Internasional</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Lokal">Lokal</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-people-fill text-muted"></i> Kuota Peserta <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   name="kuota_peserta" 
                                   id="edit_kuota_peserta" 
                                   class="form-control-custom" 
                                   min="1" 
                                   required>
                        </div>
                    </div>

                    {{-- Tanggal Mulai & Tanggal Selesai --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-calendar-event text-muted"></i> Tanggal Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_mulai" 
                                   id="edit_tanggal_mulai" 
                                   class="form-control-custom" 
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                <i class="bi bi-calendar-check text-muted"></i> Tanggal Selesai <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_selesai" 
                                   id="edit_tanggal_selesai" 
                                   class="form-control-custom" 
                                   required>
                        </div>
                    </div>

                    {{-- Deskripsi Kompetisi --}}
                    <div class="mb-2">
                        <label class="form-label-custom">
                            <i class="bi bi-pencil-square text-muted"></i> Deskripsi Kompetisi <span class="text-danger">*</span>
                        </label>
                        <textarea name="deskripsi" 
                                  id="edit_deskripsi" 
                                  rows="3" 
                                  class="form-control-custom" 
                                  placeholder="Tuliskan deskripsi lengkap" 
                                  required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                    <button type="submit" class="btn-modal-save" style="background: #d97706; box-shadow: 0 3px 10px rgba(217, 119, 6, 0.25);">
                        <i class="bi bi-floppy-fill"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: KONFIRMASI HAPUS ================= --}}
<div class="modal fade modal-lomba" id="modalHapusLomba" tabindex="-1" aria-labelledby="modalHapusLombaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content">
            <form id="formHapusLomba" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header" style="background: #b91c1c; border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalHapusLombaLabel">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Hapus Kompetisi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-1" style="font-size: 14.5px; color: #1e293b;">
                        Apakah Anda yakin ingin menghapus kompetisi:
                    </p>
                    <h6 class="fw-bold text-danger my-2" id="hapus_nama_lomba"></h6>
                    <small class="text-muted d-block mt-2">
                        Tindakan ini tidak dapat dibatalkan dan akan menghapus riwayat rekomendasi terkait lomba ini.
                    </small>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger fw-bold" style="background: #b91c1c; border-color: #b91c1c; border-radius: 8px; padding: 7px 20px; font-size: 12px;">
                        <i class="bi bi-trash-fill me-1"></i> Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ================= MODAL: KELOLA / LIHAT CABANG LOMBA ================= --}}
<div class="modal fade modal-lomba" id="modalKelolaCabang" tabindex="-1" aria-labelledby="modalKelolaCabangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered {{ session('user.role') === 'admin' ? 'modal-xl' : 'modal-lg' }}">
        <div class="modal-content">
            <div class="modal-header" style="background: #081F5C; border-bottom: none;">
                <div>
                    <h5 class="modal-title text-white d-flex align-items-center gap-2 mb-1" id="modalKelolaCabangLabel">
                        <i class="bi bi-diagram-3-fill"></i> {{ session('user.role') === 'admin' ? 'Kelola Cabang & Bidang Perlombaan' : 'Daftar Cabang & Bidang Perlombaan' }}
                    </h5>
                    <small class="text-white-50" id="cabang_lomba_subtitle">Event: -</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="background: #f8fafc;">

                <div class="row g-4">
                    @if(session('user.role') === 'admin')
                    {{-- Form Tambah / Edit Cabang (Kiri) --}}
                    <div class="col-lg-4">
                        <div class="bg-white p-3 border rounded-3 shadow-sm">
                            <h6 class="fw-bold mb-3 d-flex align-items-center justify-content-between" style="color: #081F5C;">
                                <span id="form_cabang_title"><i class="bi bi-plus-circle me-1"></i> Tambah Cabang Baru</span>
                                <button type="button" id="btn_cancel_cabang" class="btn btn-sm btn-link text-muted p-0 text-decoration-none d-none" onclick="resetCabangForm()">
                                    Batal Edit
                                </button>
                            </h6>
                            <form id="formCabangLomba" action="" method="POST">
                                @csrf
                                <input type="hidden" name="_method" id="cabang_form_method" value="POST">

                                {{-- Nama Cabang Lomba --}}
                                <div class="mb-2.5">
                                    <label class="form-label-custom">
                                        Nama Cabang / Bidang Resmi <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           name="nama_cabang" 
                                           id="cabang_nama" 
                                           class="form-control-custom" 
                                           placeholder="Misal: Bidang UX Design / Hackathon" 
                                           required>
                                    <small class="text-muted" style="font-size: 10.5px;">Sesuai penamaan resmi di panduan lomba.</small>
                                </div>

                                {{-- Kaitan Bidang Minat Sistem --}}
                                <div class="mb-2.5 mt-2">
                                    <label class="form-label-custom">
                                        Kaitan Minat &amp; Asesmen TI <span class="text-danger">*</span>
                                    </label>
                                    <select name="id_minat" id="cabang_id_minat" class="form-select form-control-custom" style="cursor: pointer;" required>
                                        <option value="">-- Pilih Bidang Minat Terkait --</option>
                                        @if(isset($minatList))
                                            @foreach($minatList->groupBy('kategori') as $kategori => $minats)
                                                <optgroup label="{{ $kategori ?: 'Lainnya' }}">
                                                    @foreach($minats as $m)
                                                        <option value="{{ $m->id_Minat }}">{{ $m->nama }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        @endif
                                    </select>
                                    <small class="text-muted" style="font-size: 10.5px;">Dipakai SPK untuk memetakan mahasiswa yang sesuai.</small>
                                </div>

                                {{-- Kuota Delegasi --}}
                                <div class="mb-2.5 mt-2">
                                    <label class="form-label-custom">
                                        Kuota Peserta Cabang (Mhs) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" 
                                           name="kuota" 
                                           id="cabang_kuota" 
                                           class="form-control-custom" 
                                           value="3" 
                                           min="1" 
                                           max="50" 
                                           required>
                                </div>

                                {{-- Deskripsi Singkat Cabang --}}
                                <div class="mb-3 mt-2">
                                    <label class="form-label-custom">Deskripsi / Catatan Cabang (Opsional)</label>
                                    <textarea name="deskripsi" 
                                              id="cabang_deskripsi" 
                                              rows="2" 
                                              class="form-control-custom" 
                                              placeholder="Batasan tema, syarat spesifik tim, dll..."></textarea>
                                </div>

                                <button type="submit" id="btn_submit_cabang" class="btn btn-primary w-100 fw-bold" style="background: #081F5C; border-color: #081F5C; border-radius: 8px; font-size: 12.5px; padding: 8px;">
                                    <i class="bi bi-save me-1"></i> Simpan Cabang
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif

                    {{-- Daftar Cabang yang Sudah Ada --}}
                    <div class="{{ session('user.role') === 'admin' ? 'col-lg-8' : 'col-12' }}">
                        <div class="bg-white p-3 border rounded-3 shadow-sm h-100 d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark">
                                    <i class="bi bi-list-check text-primary me-1"></i> Daftar Cabang / Bidang Terdaftar
                                </h6>
                                <span class="badge" id="cabang_total_badge" style="background: #e2e8f0; color: #081F5C; font-weight: 700; font-size: 11px;">
                                    0 Cabang
                                </span>
                            </div>

                            <div class="table-responsive flex-grow-1" style="max-height: 440px; overflow-y: auto;">
                                <table class="table table-hover align-middle mb-0" style="font-size: 12px;">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th style="width: 35px;" class="text-center">No</th>
                                            <th>Nama Cabang Lomba</th>
                                            <th>Minat Terkait</th>
                                            <th style="width: 80px;" class="text-center">Kuota</th>
                                            @if(session('user.role') === 'admin')
                                                <th style="width: 100px;" class="text-center">Aksi</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody id="cabang_table_body">
                                        {{-- Diisi secara dinamis via JavaScript --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer" style="background: #f1f5fa;">
                <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@if(session('user.role') === 'admin')
{{-- Form DELETE Tersembunyi untuk Cabang Lomba --}}
<form id="formHapusCabangLomba" action="" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endif

@endsection

@section('scripts')
<script>
    const IS_ADMIN_LOMBA = {{ session('user.role') === 'admin' ? 'true' : 'false' }};
    let currentLombaId = null;
    let currentCabangList = [];

    function openCabangModal(lombaId, lombaNama, cabangArray) {
        currentLombaId = lombaId;
        currentCabangList = cabangArray || [];
        
        document.getElementById('cabang_lomba_subtitle').textContent = 'Kompetisi: ' + lombaNama;
        if (IS_ADMIN_LOMBA) {
            resetCabangForm();
        }
        renderCabangTable();

        const modal = new bootstrap.Modal(document.getElementById('modalKelolaCabang'));
        modal.show();
    }

    function renderCabangTable() {
        const tbody = document.getElementById('cabang_table_body');
        const badge = document.getElementById('cabang_total_badge');
        badge.textContent = currentCabangList.length + ' Cabang';

        if (currentCabangList.length === 0) {
            const emptyColspan = IS_ADMIN_LOMBA ? 5 : 4;
            const emptyHint = IS_ADMIN_LOMBA ? ' Tambahkan melalui form di samping.' : '';
            tbody.innerHTML = `
                <tr>
                    <td colspan="${emptyColspan}" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-1 text-muted"></i>
                        Belum ada cabang lomba untuk kompetisi ini.${emptyHint}
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        currentCabangList.forEach((c, idx) => {
            const minatNama = c.minat ? c.minat.nama : '<span class="text-danger">Belum dihubungkan</span>';
            const desc = c.deskripsi ? `<div class="text-muted" style="font-size: 11px;">${escapeHtml(c.deskripsi)}</div>` : '';
            const aksiTd = IS_ADMIN_LOMBA ? `
                <td class="text-center">
                    <div class="d-flex align-items-center justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size: 11px;" title="Edit Cabang" onclick="editCabang(${idx})">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 11px;" title="Hapus Cabang" onclick="hapusCabang(${c.id_cabang}, '${escapeHtml(c.nama_cabang)}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            ` : '';
            html += `
                <tr>
                    <td class="text-center fw-bold text-muted">${idx + 1}</td>
                    <td>
                        <div class="fw-bold text-dark">${escapeHtml(c.nama_cabang)}</div>
                        ${desc}
                    </td>
                    <td>
                        <span class="badge" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 600;">
                            ${escapeHtml(minatNama)}
                        </span>
                    </td>
                    <td class="text-center fw-bold text-primary">${c.kuota} Mhs</td>
                    ${aksiTd}
                </tr>
            `;
        });
        tbody.innerHTML = html;
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    @if(session('user.role') === 'admin')
    function openEditModal(id, nama, penyelenggara, tingkat, kuota, tglMulai, tglSelesai, deskripsi) {
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_penyelenggara').value = penyelenggara;
        document.getElementById('edit_tingkat').value = tingkat;
        document.getElementById('edit_kuota_peserta').value = kuota;
        document.getElementById('edit_tanggal_mulai').value = tglMulai;
        document.getElementById('edit_tanggal_selesai').value = tglSelesai;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('formEditLomba').action = "{{ url('admin/lomba') }}/" + id;
        
        const modal = new bootstrap.Modal(document.getElementById('modalEditLomba'));
        modal.show();
    }

    function openHapusModal(id, nama) {
        document.getElementById('hapus_nama_lomba').textContent = nama;
        document.getElementById('formHapusLomba').action = "{{ url('admin/lomba') }}/" + id;
        
        const modal = new bootstrap.Modal(document.getElementById('modalHapusLomba'));
        modal.show();
    }

    function editCabang(idx) {
        const c = currentCabangList[idx];
        if (!c) return;

        document.getElementById('form_cabang_title').innerHTML = '<i class="bi bi-pencil-square me-1 text-warning"></i> Edit Cabang';
        document.getElementById('btn_cancel_cabang').classList.remove('d-none');
        document.getElementById('cabang_nama').value = c.nama_cabang;
        document.getElementById('cabang_id_minat').value = c.id_minat;
        document.getElementById('cabang_kuota').value = c.kuota;
        document.getElementById('cabang_deskripsi').value = c.deskripsi || '';

        document.getElementById('cabang_form_method').value = 'PUT';
        document.getElementById('formCabangLomba').action = "{{ url('admin/lomba/cabang') }}/" + c.id_cabang;
        document.getElementById('btn_submit_cabang').innerHTML = '<i class="bi bi-check-lg me-1"></i> Simpan Perubahan';
        document.getElementById('btn_submit_cabang').className = 'btn btn-warning w-100 fw-bold';
    }

    function resetCabangForm() {
        document.getElementById('form_cabang_title').innerHTML = '<i class="bi bi-plus-circle me-1"></i> Tambah Cabang Baru';
        document.getElementById('btn_cancel_cabang').classList.add('d-none');
        document.getElementById('cabang_nama').value = '';
        document.getElementById('cabang_id_minat').value = '';
        document.getElementById('cabang_kuota').value = '3';
        document.getElementById('cabang_deskripsi').value = '';

        document.getElementById('cabang_form_method').value = 'POST';
        document.getElementById('formCabangLomba').action = "{{ url('admin/lomba') }}/" + currentLombaId + "/cabang";
        document.getElementById('btn_submit_cabang').innerHTML = '<i class="bi bi-save me-1"></i> Simpan Cabang';
        document.getElementById('btn_submit_cabang').className = 'btn btn-primary w-100 fw-bold';
    }

    function hapusCabang(idCabang, namaCabang) {
        if (confirm('Apakah Anda yakin ingin menghapus cabang: "' + namaCabang + '"?')) {
            const form = document.getElementById('formHapusCabangLomba');
            form.action = "{{ url('admin/lomba/cabang') }}/" + idCabang;
            form.submit();
        }
    }
    @endif
</script>
@endsection
