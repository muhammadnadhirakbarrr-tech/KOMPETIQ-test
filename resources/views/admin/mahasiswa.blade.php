@extends('layouts.admin')

@section('title', session('user.role') === 'admin' ? 'Kelola Mahasiswa' : 'Data Mahasiswa')

@section('topbar_title', session('user.role') === 'admin' ? 'Kelola Mahasiswa' : 'Data Mahasiswa')

@section('topbar_sub', session('user.role') === 'admin' ? 'Manajemen data mahasiswa, NIM, email akademik, dan status pengisian asesmen' : 'Data mahasiswa, NIM, email akademik, dan status pengisian asesmen')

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
    .btn-export {
        background: #ffffff;
        border: 1.5px solid #10b981;
        color: #047857;
        padding: 6.5px 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: 0.15s;
    }
    .btn-export:hover {
        background: #ecfdf5;
        color: #065f46;
        border-color: #059669;
    }
    .btn-import {
        background: #ffffff;
        border: 1.5px solid #0284c7;
        color: #0369a1;
        padding: 6.5px 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: 0.15s;
    }
    .btn-import:hover {
        background: #f0f9ff;
        color: #075985;
        border-color: #0284c7;
    }

    /* ============ QUICK STATUS TABS (OPSI 2) ============ */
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
    .nim-badge {
        font-family: 'JetBrains Mono', 'SF Mono', Menlo, Consolas, monospace;
        font-weight: 700;
        color: #475569;
        font-size: 11.5px;
        letter-spacing: 0.3px;
    }
    .status-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.2;
        border: none;
    }
    .status-badge.sudah {
        background: #047857;
        color: #ffffff !important;
    }
    .status-badge.belum {
        background: #b91c1c;
        color: #ffffff !important;
    }

    /* Action buttons (Warna solid, tenang, tidak transparan) */
    .btn-detail,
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
    .btn-detail {
        background: #081F5C;
    }
    .btn-detail:hover {
        background: #0c2b7d;
        color: #ffffff !important;
    }
    .btn-edit {
        background: #d97706;
    }
    .btn-edit:hover {
        background: #b45309;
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

    /* ============ MODAL STYLING ============ */
    .modal-mhs .modal-content {
        border-radius: 10px;
        border: none;
        overflow: hidden;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.18);
    }
    .modal-mhs .modal-header {
        background: #081F5C;
        border-bottom: none;
        padding: 16px 22px;
    }
    .modal-mhs .modal-title {
        font-weight: 700;
        font-size: 16px;
        color: #ffffff;
    }
    .modal-mhs .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.85;
    }
    .modal-mhs .modal-header .btn-close:hover {
        opacity: 1;
    }
    .modal-mhs .modal-body {
        padding: 20px 22px;
        background: #ffffff;
    }
    .modal-mhs .form-label-custom {
        font-weight: 700;
        font-size: 12px;
        color: #1e293b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .modal-mhs .form-control-custom {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        color: #1e293b;
        transition: 0.15s;
        font-family: inherit;
        width: 100%;
    }
    .modal-mhs .form-control-custom:focus {
        border-color: #081F5C;
        box-shadow: 0 0 0 2px rgba(8, 31, 92, 0.12);
        outline: none;
    }
    .modal-mhs .form-control-custom::placeholder {
        color: #94a3b8;
        font-size: 12px;
    }
    .modal-mhs .modal-footer {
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

{{-- ================= PANEL UTAMA (IDENTIK DENGAN DASHBOARD) ================= --}}
<div class="panel">
    <div class="panel-header-wrapper">
        <div>
            <h2 class="panel-title">
                <i class="bi bi-people-fill text-primary"></i> Data Mahasiswa
            </h2>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge-total-stat">
                <i class="bi bi-people text-primary"></i> Total: <strong class="text-primary">{{ $totalMahasiswa }}</strong> Mahasiswa
            </span>
            <a href="{{ route('admin.mahasiswa.export', request()->all()) }}" class="btn-export" title="Export seluruh data mahasiswa ke file Excel (.xlsx)">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            @if(session('user.role') === 'admin')
                <button type="button" class="btn-import" data-bs-toggle="modal" data-bs-target="#modalImportMahasiswa" title="Import data mahasiswa dari file Excel">
                    <i class="bi bi-file-earmark-arrow-up"></i> Import Excel
                </button>
                <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahMahasiswa">
                    <i class="bi bi-plus-lg"></i> Tambah Mahasiswa Baru
                </button>
            @endif
        </div>
    </div>

    {{-- ================= QUICK STATUS TABS (OPSI 2) ================= --}}
    <div class="quick-tabs-wrapper">
        <a href="{{ route('admin.mahasiswa', array_filter(['search' => request('search'), 'per_page' => request('per_page')])) }}" 
           class="quick-tab-item {{ !request('status') || request('status') == 'semua' ? 'active' : '' }}">
            <i class="bi bi-people-fill me-1"></i>
            <span>Semua Mahasiswa</span>
            <span class="quick-tab-badge">{{ $totalMahasiswa }}</span>
        </a>
        <a href="{{ route('admin.mahasiswa', array_filter(['status' => 'sudah', 'search' => request('search'), 'per_page' => request('per_page')])) }}" 
           class="quick-tab-item {{ request('status') == 'sudah' ? 'active' : '' }}">
            <i class="bi bi-check-circle-fill {{ request('status') == 'sudah' ? 'text-white' : '' }}" style="{{ request('status') != 'sudah' ? 'color: #047857;' : '' }}"></i>
            <span>Sudah Mengisi</span>
            <span class="quick-tab-badge">{{ $totalSudah }}</span>
        </a>
        <a href="{{ route('admin.mahasiswa', array_filter(['status' => 'belum', 'search' => request('search'), 'per_page' => request('per_page')])) }}" 
           class="quick-tab-item {{ request('status') == 'belum' ? 'active' : '' }}">
            <i class="bi bi-x-circle-fill {{ request('status') == 'belum' ? 'text-white' : '' }}" style="{{ request('status') != 'belum' ? 'color: #b91c1c;' : '' }}"></i>
            <span>Belum Mengisi</span>
            <span class="quick-tab-badge">{{ $totalBelum }}</span>
        </a>
    </div>
</div>

{{-- ================= FILTER INSTANT ================= --}}
<div class="filter-card">
    <form action="{{ route('admin.mahasiswa') }}" method="GET" id="filterMhsForm">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="d-flex gap-2 align-items-end flex-wrap flex-md-nowrap">
            <div class="flex-grow-1">
                <label class="filter-label">
                    <i class="bi bi-search me-1 text-primary"></i> CARI MAHASISWA
                </label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="filter-input" 
                       placeholder="Cari nama, NIM, atau email mahasiswa (tekan Enter)...">
            </div>

            {{-- Hidden input for per_page --}}
            <input type="hidden" name="per_page" id="perPageInputMhs" value="{{ request('per_page', '10') }}">

            @if(request()->filled('search') || (request()->filled('status') && request('status') != 'semua'))
                <div>
                    <a href="{{ route('admin.mahasiswa') }}" class="btn-reset" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            @endif
        </div>
    </form>
</div>

{{-- ================= TABEL MAHASISWA ================= --}}
<div class="table-wrap">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">NO</th>
                    <th style="width: 130px; text-align: left;">NIM</th>
                    <th style="text-align: left;">NAMA MAHASISWA</th>
                    <th style="width: 260px; text-align: left;">EMAIL AKADEMIK</th>
                    <th style="width: 150px; text-align: center;">STATUS ASESMEN</th>
                    <th style="width: {{ session('user.role') === 'admin' ? '210px' : '90px' }}; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswas as $i => $m)
                    <tr>
                        <td class="text-muted text-center" style="font-size: 11.5px;">{{ $mahasiswas->firstItem() + $i }}</td>
                        <td>
                            <span class="nim-badge">{{ $m->nim }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: #0f172a;">{{ $m->nama }}</span>
                        </td>
                        <td>
                            <span class="text-muted" style="font-size: 12px;">{{ $m->email }}</span>
                        </td>
                        <td class="text-center">
                            @if ($m->has_asesmen)
                                <span class="status-badge sudah"><i class="bi bi-check-circle-fill me-1"></i> Sudah Mengisi</span>
                            @else
                                <span class="status-badge belum"><i class="bi bi-x-circle-fill me-1"></i> Belum Mengisi</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-center gap-1" style="white-space: nowrap;">
                                <button type="button" 
                                        class="btn-detail" 
                                        title="Lihat Detail Profil & Hasil Asesmen"
                                        onclick="openDetailAsesmen(
                                            '{{ addslashes($m->nama) }}',
                                            '{{ $m->nim }}',
                                            '{{ addslashes($m->email) }}',
                                            '{{ $m->angkatan }}',
                                            {{ $m->has_asesmen ? 'true' : 'false' }},
                                            '{{ addslashes($m->minat) }}',
                                            '{{ addslashes(implode(', ', $m->skills)) }}',
                                            '{{ addslashes($m->kesiapan) }}',
                                            '{{ addslashes($m->tgl_asesmen) }}',
                                            '{{ addslashes($m->catatan) }}'
                                        )">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                                @if(session('user.role') === 'admin')
                                    <button type="button" 
                                            class="btn-edit" 
                                            onclick="openEditModal({{ $m->id_Mahasiswa }}, '{{ addslashes($m->nim) }}', '{{ addslashes($m->nama) }}', '{{ addslashes($m->email) }}')">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button type="button" 
                                            class="btn-hapus" 
                                            onclick="openHapusModal({{ $m->id_Mahasiswa }}, '{{ addslashes($m->nim) }}', '{{ addslashes($m->nama) }}')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada data mahasiswa yang ditemukan.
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
                Menampilkan <strong>{{ $mahasiswas->firstItem() ?? 0 }}–{{ $mahasiswas->lastItem() ?? 0 }}</strong> dari <strong>{{ $totalMahasiswa }}</strong> mahasiswa
            </div>
            <span class="text-muted opacity-50 d-none d-sm-inline">•</span>
            <div class="d-flex align-items-center gap-1.5">
                <span class="text-muted" style="font-size: 11.5px;">Tampilkan:</span>
                <select class="form-select form-select-sm" 
                        style="width: 110px; min-width: 110px; font-size: 11.5px; height: 30px; padding: 2px 24px 2px 8px; border-radius: 6px; border-color: #cbd5e1; cursor: pointer;" 
                        onchange="document.getElementById('perPageInputMhs').value = this.value; document.getElementById('filterMhsForm').submit();">
                    <option value="10" {{ request('per_page', '10') == '10' ? 'selected' : '' }}>10 baris</option>
                    <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 baris</option>
                    <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua Data</option>
                </select>
            </div>
        </div>
        <div class="pagination-btns">
            @if ($mahasiswas->onFirstPage())
                <span class="page-btn disabled">Sebelumnya</span>
            @else
                <a href="{{ $mahasiswas->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
            @endif

            @php
                $totalPages = $mahasiswas->lastPage();
                $current = $mahasiswas->currentPage();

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
                <a href="{{ $mahasiswas->url($p) }}" class="page-btn {{ $current == $p ? 'active' : '' }}">{{ $p }}</a>
            @endforeach

            @if ($mahasiswas->hasMorePages())
                <a href="{{ $mahasiswas->nextPageUrl() }}" class="page-btn">Berikutnya</a>
            @else
                <span class="page-btn disabled">Berikutnya</span>
            @endif
        </div>
    </div>
</div>

@if(session('user.role') === 'admin')
{{-- ================= MODAL: IMPORT MAHASISWA EXCEL ================= --}}
<div class="modal fade modal-mhs" id="modalImportMahasiswa" tabindex="-1" aria-labelledby="modalImportMahasiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content">
            <form action="{{ route('admin.mahasiswa.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header" style="background: #0284c7;">
                    <h5 class="modal-title text-white" id="modalImportMahasiswaLabel">
                        <i class="bi bi-file-earmark-arrow-up me-1"></i> Import Data Mahasiswa
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                </div>
                <div class="modal-body">
                    {{-- Petunjuk & Download Template --}}
                    <div class="p-3 mb-3" style="background: #f0f9ff; border: 1.5px solid #bae6fd; border-radius: 8px;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
                            <div>
                                <strong style="color: #0369a1; font-size: 12.5px;">Petunjuk Format File:</strong>
                                <p class="mb-2 text-muted" style="font-size: 11.5px; line-height: 1.5;">
                                    Gunakan file Excel (<strong>.xlsx</strong> / <strong>.xls</strong>) atau <strong>.csv</strong>. Pastikan terdapat kolom <strong>NIM</strong>, <strong>Nama Lengkap</strong>, dan <strong>Email</strong> (opsional).
                                </p>
                                <a href="{{ route('admin.mahasiswa.template') }}" class="btn btn-sm btn-outline-primary fw-bold" style="font-size: 11px; border-radius: 6px; padding: 4px 10px;">
                                    <i class="bi bi-download me-1"></i> Download Template Excel
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Upload Input --}}
                    <div class="mb-2">
                        <label class="form-label-custom">
                            <i class="bi bi-file-earmark-spreadsheet text-muted"></i> Pilih File Excel / CSV <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               name="file_excel" 
                               class="form-control-custom" 
                               accept=".xlsx,.xls,.csv" 
                               required>
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;">
                            Ukuran file maksimal: 10 MB. Data NIM yang sudah ada akan diperbarui secara otomatis.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                    <button type="submit" class="btn-modal-save" style="background: #0284c7; box-shadow: 0 2px 8px rgba(2, 132, 199, 0.28);">
                        <i class="bi bi-cloud-arrow-up-fill"></i> Mulai Import Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: TAMBAH MAHASISWA BARU ================= --}}
<div class="modal fade modal-mhs" id="modalTambahMahasiswa" tabindex="-1" aria-labelledby="modalTambahMahasiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content">
            <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahMahasiswaLabel">
                        <i class="bi bi-person-plus-fill me-1"></i> Tambah Mahasiswa Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- NIM --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-upc-scan text-muted"></i> NIM <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nim" 
                               class="form-control-custom" 
                               placeholder="Contoh: 2501301082 atau 24013010102" 
                               required>
                    </div>

                    {{-- Nama Mahasiswa --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-person-fill text-muted"></i> Nama Mahasiswa <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               class="form-control-custom" 
                               placeholder="Contoh: Muhammad Rizki Pratama" 
                               required>
                    </div>

                    {{-- Email Akademik --}}
                    <div class="mb-2">
                        <label class="form-label-custom">
                            <i class="bi bi-envelope-fill text-muted"></i> Email Akademik <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               class="form-control-custom" 
                               placeholder="Contoh: rizkipratama@mhs.politala.ac.id" 
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                    <button type="submit" class="btn-modal-save">
                        <i class="bi bi-floppy-fill"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: EDIT MAHASISWA ================= --}}
<div class="modal fade modal-mhs" id="modalEditMahasiswa" tabindex="-1" aria-labelledby="modalEditMahasiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content">
            <form id="formEditMahasiswa" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: #d97706; border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalEditMahasiswaLabel">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data Mahasiswa
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                </div>
                <div class="modal-body">
                    {{-- NIM --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-upc-scan text-muted"></i> NIM <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nim" 
                               id="edit_nim"
                               class="form-control-custom" 
                               placeholder="Contoh: 2501301082" 
                               required>
                        <small class="text-muted" style="font-size: 11px;">Rumus NIM: [2 digit angkatan] + 013010 + [nomor urut]</small>
                    </div>

                    {{-- Nama Mahasiswa --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-person-fill text-muted"></i> Nama Mahasiswa <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                            name="nama" 
                            id="edit_nama"
                            class="form-control-custom" 
                            placeholder="Masukkan nama mahasiswa" 
                            required>
                    </div>

                    {{-- Email Akademik --}}
                    <div class="mb-2">
                        <label class="form-label-custom">
                            <i class="bi bi-envelope-fill text-muted"></i> Email Akademik <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               id="edit_email"
                               class="form-control-custom" 
                               placeholder="Masukkan email mahasiswa" 
                               required>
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
<div class="modal fade modal-mhs" id="modalHapusMahasiswa" tabindex="-1" aria-labelledby="modalHapusMahasiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content">
            <form id="formHapusMahasiswa" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header" style="background: #b91c1c; border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalHapusMahasiswaLabel">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Hapus Mahasiswa
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-1" style="font-size: 14.5px; color: #1e293b;">
                        Apakah Anda yakin ingin menghapus data mahasiswa:
                    </p>
                    <h6 class="fw-bold my-2" style="color: #b91c1c;" id="hapus_nama_mhs"></h6>
                    <span class="nim-badge" id="hapus_nim_mhs"></span>
                    <small class="text-muted d-block mt-3">
                        Tindakan ini tidak dapat dibatalkan dan akan menghapus data asesmen serta rekomendasi terkait mahasiswa ini.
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

{{-- ================= MODAL: DETAIL PROFIL & HASIL ASESMEN MAHASISWA ================= --}}
<div class="modal fade modal-mhs" id="modalDetailAsesmenMhs" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="dtl_nama">Detail Mahasiswa</h5>
                    <p class="small mb-0 text-white-50" id="dtl_subinfo">NIM • Angkatan</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Email & Tanggal Terdata --}}
                <div class="mb-3 pb-2 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <div style="font-size: 10.5px; font-weight: 700; color: #64748b; text-transform: uppercase;">Email Akademik Politala:</div>
                        <div style="font-size: 12.5px; color: #0f172a; font-weight: 600;" id="dtl_email">-</div>
                    </div>
                    <div id="dtl_status_badge">
                        {{-- Status text --}}
                    </div>
                </div>

                {{-- Konten Jika Sudah Mengisi Asesmen --}}
                <div id="dtl_konten_asesmen">
                    <div class="mb-3">
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 2px;">
                            Bidang Minat Terpilih:
                        </div>
                        <div style="font-size: 13px; font-weight: 600; color: #0f172a;" id="dtl_minat">-</div>
                    </div>

                    <div class="mb-2">
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 2px;">
                            Skill Teknis yang Dipilih:
                        </div>
                        <div style="font-size: 13px; font-weight: 600; color: #0f172a; line-height: 1.5;" id="dtl_skills_wrap">-</div>
                    </div>
                </div>

                {{-- Konten Jika Belum Mengisi Asesmen --}}
                <div id="dtl_konten_kosong" class="text-center py-4 d-none">
                    <p class="text-muted small mb-0">Mahasiswa ini belum mengisi formulir instrumen asesmen minat dan bakat pada periode yang dibuka.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Modal Detail Asesmen Mahasiswa (Bisa diakses oleh semua role)
    function openDetailAsesmen(nama, nim, email, angkatan, hasAsesmen, minat, skillsStr, kesiapan, tglAsesmen, catatan) {
        document.getElementById('dtl_nama').textContent = nama;
        document.getElementById('dtl_subinfo').textContent = 'NIM: ' + nim + ' • ' + angkatan;
        document.getElementById('dtl_email').textContent = email;

        const statusBadgeEl = document.getElementById('dtl_status_badge');
        const kontenAsesmen = document.getElementById('dtl_konten_asesmen');
        const kontenKosong  = document.getElementById('dtl_konten_kosong');

        if (hasAsesmen) {
            statusBadgeEl.innerHTML = '<span class="text-muted" style="font-size: 11px; font-weight: 600;">Terdata: ' + tglAsesmen + '</span>';
            kontenAsesmen.classList.remove('d-none');
            kontenKosong.classList.add('d-none');

            const minatEl = document.getElementById('dtl_minat');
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

            const skillsEl = document.getElementById('dtl_skills_wrap');
            if (skillsStr && skillsStr.trim() !== '') {
                const sList = skillsStr.split(',').map(item => item.trim()).filter(Boolean);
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
        } else {
            statusBadgeEl.innerHTML = '<span class="text-danger" style="font-size: 11px; font-weight: 600;">Belum Mengisi</span>';
            kontenAsesmen.classList.add('d-none');
            kontenKosong.classList.remove('d-none');
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailAsesmenMhs'));
        modal.show();
    }

    @if(session('user.role') === 'admin')
    function openEditModal(id, nim, nama, email) {
        document.getElementById('edit_nim').value = nim;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_email').value = email;
        document.getElementById('formEditMahasiswa').action = "{{ url('admin/mahasiswa') }}/" + id;
        
        const modal = new bootstrap.Modal(document.getElementById('modalEditMahasiswa'));
        modal.show();
    }

    function openHapusModal(id, nim, nama) {
        document.getElementById('hapus_nim_mhs').textContent = nim;
        document.getElementById('hapus_nama_mhs').textContent = nama;
        document.getElementById('formHapusMahasiswa').action = "{{ url('admin/mahasiswa') }}/" + id;
        
        const modal = new bootstrap.Modal(document.getElementById('modalHapusMahasiswa'));
        modal.show();
    }
    @endif
</script>
@endsection
