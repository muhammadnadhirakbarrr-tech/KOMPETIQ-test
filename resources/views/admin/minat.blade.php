@extends('layouts.admin')

@section('title', session('user.role') === 'admin' ? 'Kelola Minat' : 'Data Minat')

@section('topbar_title', session('user.role') === 'admin' ? 'Kelola Minat' : 'Data Minat')

@section('topbar_sub', session('user.role') === 'admin' ? 'Kelola bidang minat lomba TI, kategori bidang, dan pemetaan skill terkait' : 'Daftar bidang minat lomba TI, kategori bidang, dan pemetaan skill terkait')

@section('content')

<style>
    /* ============ PAGE-SPECIFIC: KELOLA MINAT ============ */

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

    /* Card filter 2-Baris (Filter & Sorting) */
    .filter-card {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px 10px;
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
    .filter-input,
    .filter-select {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        color: #1e293b;
        background: #fff;
        transition: 0.15s;
    }
    .filter-input:focus,
    .filter-select:focus {
        outline: none;
        border-color: #081F5C;
        box-shadow: 0 0 0 2px rgba(8, 31, 92, 0.12);
    }

    /* Tombol Terapkan Filter & Reset */
    .btn-filter {
        background: #081F5C;
        color: #fff;
        border: none;
        padding: 7px 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: 1;
        justify-content: center;
        transition: 0.15s;
        cursor: pointer;
    }
    .btn-filter:hover {
        background: #0c2b7d;
        color: #fff;
    }
    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border: 1.5px solid #cbd5e1;
        padding: 7px 12px;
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

    /* Baris 2: Sorting Chips */
    .filter-row-2 {
        border-top: 1px solid #f1f5f9;
        padding-top: 10px;
        margin-top: 10px;
    }
    .sort-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    .sort-title {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        display: inline-flex;
        align-items: center;
    }
    .sort-chips {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .chip-btn {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        padding: 3px 11px;
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s ease;
    }
    .chip-btn:hover {
        background: #f1f5fa;
        border-color: #cbd5e1;
        color: #081F5C;
    }
    .chip-btn.active {
        background: #081F5C;
        border-color: #081F5C;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(8, 31, 92, 0.22);
    }

    .badge-kategori {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 5px;
        background: #081F5C;
        color: #ffffff !important;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 3px;
        letter-spacing: 0.2px;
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
    .table-minat {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    .table-minat thead th {
        font-size: 10.5px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 14px;
        text-align: center;
        background: #f8fafc;
        border-bottom: 1.5px solid #e2e8f0;
    }
    .table-minat tbody td {
        padding: 12px 14px;
        font-size: 12px;
        color: #1e293b;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table-minat tbody tr:last-child td {
        border-bottom: none;
    }
    .table-minat tbody tr:hover {
        background: #f8fbff;
    }

    .id-minat {
        font-family: 'JetBrains Mono', 'SF Mono', Menlo, Consolas, monospace;
        font-weight: 700;
        color: #475569;
        font-size: 11.5px;
        letter-spacing: 0.3px;
    }
    .nama-minat {
        font-weight: 700;
        color: #0f172a;
        text-align: left !important;
    }
    .btn-keahlian-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #081F5C;
        color: #ffffff !important;
        border: none;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-keahlian-pill:hover {
        background: #0c2b7d;
        color: #ffffff !important;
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

    /* ============ MODAL STYLING (PERSIS GAMBAR REFERENSI) ============ */
    .modal-minat .modal-content {
        border-radius: 10px;
        border: none;
        overflow: hidden;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.18);
    }
    .modal-minat .modal-header {
        background: #081F5C;
        border-bottom: none;
        padding: 18px 24px;
    }
    .modal-minat .modal-title {
        font-weight: 700;
        font-size: 16px;
        color: #ffffff;
    }
    .modal-minat .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.85;
    }
    .modal-minat .modal-header .btn-close:hover {
        opacity: 1;
    }
    .modal-minat .modal-body {
        padding: 24px;
        background: #ffffff;
    }
    .modal-minat .form-label-custom {
        font-weight: 700;
        font-size: 13px;
        color: #1e293b;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .modal-minat .form-control-custom {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 13.5px;
        color: #1e293b;
        transition: 0.15s;
        font-family: inherit;
        width: 100%;
    }
    .modal-minat .form-control-custom:focus {
        border-color: #081F5C;
        box-shadow: 0 0 0 3px rgba(8, 31, 92, 0.12);
        outline: none;
    }
    .modal-minat .form-control-custom::placeholder {
        color: #94a3b8;
        font-size: 13px;
    }
    .modal-minat .modal-footer {
        padding: 16px 24px;
        border-top: 1.5px solid #f1f5f9;
        background: #ffffff;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    .btn-modal-cancel {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #475569;
        font-weight: 700;
        font-size: 13px;
        border-radius: 8px;
        padding: 8px 20px;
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
        font-size: 13px;
        border-radius: 8px;
        padding: 8px 22px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 10px rgba(8, 31, 92, 0.25);
        transition: 0.15s;
    }
    .btn-modal-save:hover {
        background: #0c2b7d;
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(8, 31, 92, 0.35);
        color: #ffffff;
    }

    /* Skill Select Container & Dropdown Modern */
    .skill-select-box {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
        transition: all 0.2s ease;
    }
    .skill-select-box:hover {
        border-color: #cbd5e1;
    }
    .skill-badge-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }
    .skill-badge-label .num {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #081F5C;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
    }
    .skill-badge-label .num-secondary {
        background: #475569;
    }
    .skill-select {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8.5px 34px 8.5px 11px;
        font-size: 12.5px;
        font-weight: 500;
        color: #1e293b;
        background-color: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        text-overflow: ellipsis;
        white-space: nowrap;
        overflow: hidden;
    }
    .skill-select:hover {
        border-color: #94a3b8;
        background-color: #fcfdfe;
    }
    .skill-select:focus {
        border-color: #081F5C;
        box-shadow: 0 0 0 3px rgba(8, 31, 92, 0.12);
        outline: none;
        background-color: #ffffff;
    }

    /* View-Only Skill Card List in Popup */
    .view-skill-item {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        transition: 0.15s;
    }
    .view-skill-item:hover {
        background: #f1f5fa;
        border-color: #cbd5e1;
    }
    .view-skill-pill {
        background: #081F5C;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 4px;
    }
    .view-skill-name {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

</style>

{{-- ================= PANEL UTAMA ================= --}}
<div class="panel">
    <div class="panel-header-wrapper" style="margin-bottom: 0;">
        <div>
            <h2 class="panel-title">
                <i class="bi bi-lightbulb-fill text-primary"></i> Data Bidang Minat
            </h2>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge-total-stat">
                <i class="bi bi-lightbulb text-primary"></i> Total: <strong class="text-primary">{{ $totalMinat }}</strong> Minat
            </span>
            @if(session('user.role') === 'admin')
                <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahMinat">
                    <i class="bi bi-plus-lg"></i> Tambah Minat Baru
                </button>
            @endif
        </div>
    </div>
</div>

{{-- ================= FILTER & SORTING (2 BARIS) ================= --}}
<div class="filter-card">
    <form action="{{ route('admin.minat') }}" method="GET" id="filterForm">
        {{-- Hidden input for sort --}}
        <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'id_asc') }}">

        {{-- BARIS 1: FILTER KATEGORI & PENCARIAN TEKS --}}
        <div class="d-flex gap-2 align-items-end flex-wrap flex-md-nowrap">
            {{-- 1. Cari Minat --}}
            <div class="flex-grow-1">
                <label class="filter-label">
                    <i class="bi bi-search me-1 text-primary"></i> CARI MINAT
                </label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="filter-input" 
                       placeholder="Cari nama atau deskripsi minat (tekan Enter)...">
            </div>

            {{-- 2. Kategori Minat --}}
            <div style="min-width: 250px;">
                <label class="filter-label">
                    <i class="bi bi-tags me-1 text-primary"></i> KATEGORI
                </label>
                <select name="kategori" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="Semua Kategori">Semua Kategori ({{ $totalMinat }} Minat)</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Hidden input for per_page --}}
            <input type="hidden" name="per_page" id="perPageInput" value="{{ request('per_page', '10') }}">

            {{-- 3. Tombol Reset (Hanya muncul jika ada pencarian/filter aktif) --}}
            @if(request()->hasAny(['search', 'kategori', 'sort']) && (request('search') || (request('kategori') && request('kategori') != 'Semua Kategori') || (request('sort') && request('sort') != 'id_asc')))
                <div>
                    <a href="{{ route('admin.minat') }}" class="btn-reset" title="Reset Semua Filter">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            @endif
        </div>

        {{-- BARIS 2: PENGURUTAN (SORTING) --}}
        <div class="filter-row-2">
            <div class="sort-header">
                <span class="sort-title">
                    <i class="bi bi-arrow-down-up me-1 text-primary"></i> Urutkan Berdasarkan:
                </span>
                <div class="sort-chips">
                    <button type="button" 
                            class="chip-btn {{ request('sort', 'id_asc') == 'id_asc' ? 'active' : '' }}" 
                            onclick="setSort('id_asc')">
                        <i class="bi bi-hash"></i> ID Minat
                    </button>
                    <button type="button" 
                            class="chip-btn {{ request('sort') == 'nama_asc' ? 'active' : '' }}" 
                            onclick="setSort('nama_asc')">
                        <i class="bi bi-sort-alpha-down"></i> Nama (A – Z)
                    </button>
                    <button type="button" 
                            class="chip-btn {{ request('sort') == 'nama_desc' ? 'active' : '' }}" 
                            onclick="setSort('nama_desc')">
                        <i class="bi bi-sort-alpha-up-alt"></i> Nama (Z – A)
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- ================= TABEL MINAT ================= --}}
<div class="table-wrap">
    <div class="table-responsive">
        <table class="table-minat">
            <thead>
                <tr>
                    <th style="width: 50px;">NO</th>
                    <th style="width: 105px;">ID MINAT</th>
                    <th style="text-align: left;">NAMA MINAT</th>
                    <th style="width: 125px;">JUMLAH SKILL</th>
                    @if(session('user.role') === 'admin')
                        <th style="width: 155px; text-align: center;">AKSI</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($minat as $i => $item)
                    <tr>
                        <td class="text-muted" style="font-size: 11.5px;">{{ $minat->firstItem() + $i }}</td>
                        <td>
                            <span class="id-minat">
                                MNT-{{ str_pad($item->id_Minat, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td class="nama-minat">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span style="font-size: 12.5px; font-weight: 700; color: #0f172a;">{{ $item->nama }}</span>
                                @if (!empty($item->kategori))
                                    <span class="badge-kategori">
                                        {{ $item->kategori }}
                                    </span>
                                @endif
                            </div>
                            @if (!empty($item->deskripsi))
                                <div style="font-size: 11px; font-weight: 500; color: #475569; line-height: 1.35; margin-top: 2px;">
                                    {{ Str::limit($item->deskripsi, 120) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <button type="button" 
                                    class="btn-keahlian-pill" 
                                    onclick="openSkillPopup({{ $item->id_Minat }}, '{{ addslashes($item->nama) }}', {{ json_encode($item->skills->map(function($s) { return ['id' => $s->id_skill, 'nama' => $s->nama]; })) }})"
                                    title="Klik untuk melihat keahlian di bidang ini">
                                <strong>{{ $item->skills_count }} Keahlian</strong>
                            </button>
                        </td>
                        @if(session('user.role') === 'admin')
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-1" style="white-space: nowrap;">
                                    <button type="button" 
                                            class="btn-edit" 
                                            onclick="openEditModal({{ $item->id_Minat }}, '{{ addslashes($item->nama) }}', '{{ addslashes($item->deskripsi) }}', '{{ addslashes($item->kategori ?? '') }}', {{ json_encode($item->skills->pluck('nama')) }})">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button type="button" 
                                            class="btn-hapus" 
                                            onclick="openHapusModal({{ $item->id_Minat }}, '{{ addslashes($item->nama) }}')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ session('user.role') === 'admin' ? 5 : 4 }}" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada data minat yang ditemukan.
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
                Menampilkan <strong>{{ $minat->firstItem() ?? 0 }}–{{ $minat->lastItem() ?? 0 }}</strong> dari <strong>{{ $totalMinat }}</strong> jenis minat
            </div>
            <span class="text-muted opacity-50 d-none d-sm-inline">•</span>
            <div class="d-flex align-items-center gap-1.5">
                <span class="text-muted" style="font-size: 11.5px;">Tampilkan:</span>
                <select class="form-select form-select-sm" 
                        style="width: 110px; min-width: 110px; font-size: 11.5px; height: 30px; padding: 2px 24px 2px 8px; border-radius: 6px; border-color: #cbd5e1; cursor: pointer;" 
                        onchange="document.getElementById('perPageInput').value = this.value; document.getElementById('filterForm').submit();">
                    <option value="10" {{ request('per_page', '10') == '10' ? 'selected' : '' }}>10 baris</option>
                    <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 baris</option>
                    <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua Data</option>
                </select>
            </div>
        </div>
        <div class="pagination-btns">
            @if ($minat->onFirstPage())
                <span class="page-btn disabled">Sebelumnya</span>
            @else
                <a href="{{ $minat->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
            @endif

            @php
                $totalPages = $minat->lastPage();
                $current = $minat->currentPage();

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
                <a href="{{ $minat->url($p) }}" class="page-btn {{ $current == $p ? 'active' : '' }}">{{ $p }}</a>
            @endforeach

            @if ($minat->hasMorePages())
                <a href="{{ $minat->nextPageUrl() }}" class="page-btn">Berikutnya</a>
            @else
                <span class="page-btn disabled">Berikutnya</span>
            @endif
        </div>
    </div>
</div>

@if(session('user.role') === 'admin')
{{-- ================= MODAL: TAMBAH MINAT BARU (PERSIS GAMBAR REFERENSI) ================= --}}
<div class="modal fade modal-minat" id="modalTambahMinat" tabindex="-1" aria-labelledby="modalTambahMinatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 720px;">
        <div class="modal-content">
            <form action="{{ route('admin.minat.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahMinatLabel">Tambah Minat Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Nama Minat --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-tag-fill text-muted"></i> Nama Minat <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               class="form-control-custom" 
                               placeholder="Masukkan nama bidang minat, contoh: Blockchain & Web3 Dev" 
                               required>
                    </div>

                    {{-- Kategori Minat --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-tags-fill text-muted"></i> Kategori <span class="text-danger">*</span>
                        </label>
                        <select name="kategori" class="form-select form-control-custom" style="cursor: pointer;" required>
                            <option value="">Pilih Kategori...</option>
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Deskripsi Minat --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-pencil-square text-muted"></i> Deskripsi Minat <span class="text-danger">*</span>
                        </label>
                        <textarea name="deskripsi" 
                                  rows="3" 
                                  class="form-control-custom" 
                                  placeholder="Tuliskan deskripsi lengkap, ruang lingkup kompetensi, dan relevansi kurikulum atau lomba..." 
                                  required></textarea>
                    </div>

                    {{-- Pemetaan 3 Keahlian / Skill yang ditarik dari Database --}}
                    <div class="skill-select-box mb-2">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label-custom mb-0" style="font-size: 13px; font-weight: 700;">
                                <i class="bi bi-tools text-primary me-1"></i> Pemetaan Keahlian / Skill <span class="text-danger">*</span>
                            </label>
                            <span class="badge bg-white text-secondary border px-2 py-1" style="font-size: 11px; font-weight: 600;">Wajib 3 Skill</span>
                        </div>
                        <p class="text-muted mb-2.5" style="font-size: 11.5px; line-height: 1.4;">
                            Pilih 3 keahlian yang relevan dari pangkalan data untuk bidang minat ini:
                        </p>
                        <div class="row g-2">
                            {{-- Skill 1 --}}
                            <div class="col-md-4">
                                <label class="skill-badge-label">
                                    <span class="num">1</span> Skill 1 <span class="text-danger">*</span>
                                </label>
                                <select name="skills[]" class="form-select skill-select" required>
                                    <option value="">Pilih Skill 1...</option>
                                    @foreach (($kategoriSkills ?? []) as $kat => $skillsList)
                                        <optgroup label="{{ $kat }}">
                                            @foreach ($skillsList as $sk)
                                                <option value="{{ $sk }}">{{ $sk }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Skill 2 --}}
                            <div class="col-md-4">
                                <label class="skill-badge-label">
                                    <span class="num num-secondary">2</span> Skill 2 <span class="text-danger">*</span>
                                </label>
                                <select name="skills[]" class="form-select skill-select" required>
                                    <option value="">Pilih Skill 2...</option>
                                    @foreach (($kategoriSkills ?? []) as $kat => $skillsList)
                                        <optgroup label="{{ $kat }}">
                                            @foreach ($skillsList as $sk)
                                                <option value="{{ $sk }}">{{ $sk }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Skill 3 --}}
                            <div class="col-md-4">
                                <label class="skill-badge-label">
                                    <span class="num num-secondary">3</span> Skill 3 <span class="text-danger">*</span>
                                </label>
                                <select name="skills[]" class="form-select skill-select" required>
                                    <option value="">Pilih Skill 3...</option>
                                    @foreach (($kategoriSkills ?? []) as $kat => $skillsList)
                                        <optgroup label="{{ $kat }}">
                                            @foreach ($skillsList as $sk)
                                                <option value="{{ $sk }}">{{ $sk }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                    <button type="submit" class="btn-modal-save">
                        <i class="bi bi-floppy-fill"></i> Simpan Minat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: EDIT MINAT ================= --}}
<div class="modal fade modal-minat" id="modalEditMinat" tabindex="-1" aria-labelledby="modalEditMinatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 720px;">
        <div class="modal-content">
            <form id="formEditMinat" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: #d97706;">
                    <h5 class="modal-title" id="modalEditMinatLabel">Edit Data Minat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Nama Minat --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-tag-fill text-muted"></i> Nama Minat <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               id="edit_nama"
                               class="form-control-custom" 
                               placeholder="Masukkan nama bidang minat" 
                               required>
                    </div>

                    {{-- Kategori Minat --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-tags-fill text-muted"></i> Kategori <span class="text-danger">*</span>
                        </label>
                        <select name="kategori" id="edit_kategori" class="form-select form-control-custom" style="cursor: pointer;" required>
                            <option value="">Pilih Kategori...</option>
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Deskripsi Minat --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-pencil-square text-muted"></i> Deskripsi Minat <span class="text-danger">*</span>
                        </label>
                        <textarea name="deskripsi" 
                                  id="edit_deskripsi"
                                  rows="3" 
                                  class="form-control-custom" 
                                  placeholder="Tuliskan deskripsi lengkap" 
                                  required></textarea>
                    </div>

                    {{-- Pemetaan 3 Keahlian / Skill yang ditarik dari Database --}}
                    <div class="skill-select-box mb-2">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label-custom mb-0" style="font-size: 13px; font-weight: 700;">
                                <i class="bi bi-tools text-primary me-1"></i> Pemetaan Keahlian / Skill <span class="text-danger">*</span>
                            </label>
                            <span class="badge bg-white text-secondary border px-2 py-1" style="font-size: 11px; font-weight: 600;">3 Keahlian</span>
                        </div>
                        <p class="text-muted mb-2.5" style="font-size: 11.5px; line-height: 1.4;">
                            Ubah atau pilih 3 keahlian dari database untuk bidang minat ini:
                        </p>
                        <div class="row g-2">
                            {{-- Skill 1 --}}
                            <div class="col-md-4">
                                <label class="skill-badge-label">
                                    <span class="num">1</span> Skill 1 <span class="text-danger">*</span>
                                </label>
                                <select name="skills[]" id="edit_skill_1" class="form-select skill-select" required>
                                    <option value="">Pilih Skill 1...</option>
                                    @foreach (($kategoriSkills ?? []) as $kat => $skillsList)
                                        <optgroup label="{{ $kat }}">
                                            @foreach ($skillsList as $sk)
                                                <option value="{{ $sk }}">{{ $sk }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Skill 2 --}}
                            <div class="col-md-4">
                                <label class="skill-badge-label">
                                    <span class="num num-secondary">2</span> Skill 2 <span class="text-danger">*</span>
                                </label>
                                <select name="skills[]" id="edit_skill_2" class="form-select skill-select" required>
                                    <option value="">Pilih Skill 2...</option>
                                    @foreach (($kategoriSkills ?? []) as $kat => $skillsList)
                                        <optgroup label="{{ $kat }}">
                                            @foreach ($skillsList as $sk)
                                                <option value="{{ $sk }}">{{ $sk }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Skill 3 --}}
                            <div class="col-md-4">
                                <label class="skill-badge-label">
                                    <span class="num num-secondary">3</span> Skill 3 <span class="text-danger">*</span>
                                </label>
                                <select name="skills[]" id="edit_skill_3" class="form-select skill-select" required>
                                    <option value="">Pilih Skill 3...</option>
                                    @foreach (($kategoriSkills ?? []) as $kat => $skillsList)
                                        <optgroup label="{{ $kat }}">
                                            @foreach ($skillsList as $sk)
                                                <option value="{{ $sk }}">{{ $sk }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>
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
<div class="modal fade modal-minat" id="modalHapusMinat" tabindex="-1" aria-labelledby="modalHapusMinatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content">
            <form id="formHapusMinat" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header" style="background: #b91c1c; border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalHapusMinatLabel">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Hapus Minat
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-1" style="font-size: 14.5px; color: #1e293b;">
                        Apakah Anda yakin ingin menghapus minat:
                    </p>
                    <h6 class="fw-bold text-danger my-2" id="hapus_nama_minat"></h6>
                    <small class="text-muted d-block mt-2">
                        Tindakan ini tidak dapat dibatalkan dan akan menghapus keahlian terkait.
                    </small>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger fw-bold" style="background: #b91c1c; border-color: #b91c1c; border-radius: 8px; padding: 8px 22px;">
                        <i class="bi bi-trash-fill me-1"></i> Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ================= MODAL POPUP: DAFTAR KEAHLIAN / SKILL (VIEW ONLY) ================= --}}
<div class="modal fade" id="modalSkillPopup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content" style="border-radius: 10px; border: none; box-shadow: 0 12px 36px rgba(15, 23, 42, 0.18); overflow: hidden;">
            <div class="modal-header py-3 px-4" style="background: #081F5C; border-bottom: none;">
                <div>
                    <h5 class="modal-title fw-bold text-white fs-6 d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-tools text-white"></i> Daftar Keahlian / Skill
                    </h5>
                    <p class="small mb-0 text-white-50" id="popupMinatNama" style="font-size: 12px;">-</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-bold text-muted text-uppercase" style="font-size: 11px; letter-spacing: 0.4px;">
                        Keahlian Terdaftar (3 Skill)
                    </span>
                    <span class="badge bg-secondary" style="font-size: 10px; font-weight: 700;">
                        Lihat Saja
                    </span>
                </div>
                <div id="popupSkillsList" class="d-flex flex-column gap-2 mb-3" style="min-height: 80px;">
                    {{-- Diisi secara dinamis dengan JS --}}
                </div>

                @if(session('user.role') === 'admin')
                    <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-info-circle-fill text-primary mt-1" style="font-size: 14px;"></i>
                            <div style="font-size: 11.5px; color: #475569; line-height: 1.4;">
                                Modal ini bersifat <strong>hanya untuk dilihat</strong>. Untuk mengubah, mengganti, atau memperbarui keahlian bidang ini, silakan gunakan pilihan <strong>Edit</strong> pada tabel minat.
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="modal-footer py-2 px-4" style="background: #f8fafc; border-top: 1.5px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm px-4 fw-bold" data-bs-dismiss="modal" style="border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function setSort(val) {
        document.getElementById('sortInput').value = val;
        document.getElementById('filterForm').submit();
    }

    // Modal Popup Keahlian (Lihat Saja)
    function openSkillPopup(minatId, minatNama, skills) {
        document.getElementById('popupMinatNama').textContent = 'Bidang Minat: ' + minatNama;
        const container = document.getElementById('popupSkillsList');
        container.innerHTML = '';

        if (!skills || skills.length === 0) {
            container.innerHTML = '<div class="text-center py-4 text-muted small fst-italic">Belum ada keahlian terdaftar pada minat ini.</div>';
        } else {
            skills.forEach((skill, index) => {
                const item = document.createElement('div');
                item.className = 'view-skill-item';
                item.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <span class="view-skill-pill">Skill ${index + 1}</span>
                        <span class="view-skill-name">${skill.nama}</span>
                    </div>
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 15px;"></i>
                `;
                container.appendChild(item);
            });
        }

        const modal = new bootstrap.Modal(document.getElementById('modalSkillPopup'));
        modal.show();
    }

    @if(session('user.role') === 'admin')
    function setSelectVal(selectId, val) {
        const el = document.getElementById(selectId);
        if (!el) return;
        if (!val) {
            el.value = '';
            return;
        }
        let found = false;
        for (let i = 0; i < el.options.length; i++) {
            if (el.options[i].value === val) {
                found = true;
                break;
            }
        }
        if (!found) {
            const opt = new Option(val, val, true, true);
            el.add(opt);
        }
        el.value = val;
    }

    function openEditModal(id, nama, deskripsi, kategori, skills) {
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('edit_kategori').value = kategori || '';
        document.getElementById('formEditMinat').action = "{{ url('admin/minat') }}/" + id;
        
        // Isi 3 kotak pilihan skill dari database
        const skill1 = (skills && skills[0]) ? skills[0] : '';
        const skill2 = (skills && skills[1]) ? skills[1] : '';
        const skill3 = (skills && skills[2]) ? skills[2] : '';

        setSelectVal('edit_skill_1', skill1);
        setSelectVal('edit_skill_2', skill2);
        setSelectVal('edit_skill_3', skill3);

        const modal = new bootstrap.Modal(document.getElementById('modalEditMinat'));
        modal.show();
    }

    function openHapusModal(id, nama) {
        document.getElementById('hapus_nama_minat').textContent = nama;
        document.getElementById('formHapusMinat').action = "{{ url('admin/minat') }}/" + id;
        
        const modal = new bootstrap.Modal(document.getElementById('modalHapusMinat'));
        modal.show();
    }
    @endif
</script>
@endsection