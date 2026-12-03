@extends('layouts.admin')

@section('title', session('user.role') === 'admin' ? 'Kelola Skill' : 'Data Skill')

@section('topbar_title', session('user.role') === 'admin' ? 'Kelola Skill' : 'Data Skill')

@section('topbar_sub', session('user.role') === 'admin' ? 'Kelola bank keahlian teknis dan pemetaannya ke bidang minat terkait' : 'Daftar keahlian teknis dan pemetaannya ke bidang minat terkait')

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
        background: #05143d;
        color: #fff;
    }

    /* ============ FILTER CARD ============ */
    .filter-card {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px 12px;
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
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        color: #1e293b;
        background: #fff;
        transition: 0.15s;
        width: 100%;
    }
    .filter-input:focus,
    .filter-select:focus {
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

    /* Sort Bar */
    .filter-row-2 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px;
        padding-top: 8px;
        border-top: 1px dashed #e2e8f0;
        gap: 10px;
        flex-wrap: wrap;
    }
    .sort-header {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .sort-title {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .sort-chips {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .chip-btn {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
    }
    .chip-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .chip-btn.active {
        background: #081F5C;
        border-color: #081F5C;
        color: #fff;
    }

    /* ============ TABEL SKILL ============ */
    .table-wrap {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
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
    .id-badge {
        font-family: 'JetBrains Mono', 'SF Mono', Menlo, Consolas, monospace;
        font-weight: 700;
        color: #475569;
        font-size: 11.5px;
        letter-spacing: 0.3px;
    }
    .badge-minat-tag {
        display: inline-flex;
        align-items: center;
        background: #081F5C;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 11px;
        padding: 4px 9px;
        border-radius: 6px;
        border: none;
        box-shadow: 0 1px 3px rgba(8, 31, 92, 0.12);
        line-height: 1.3;
        margin: 2px 0;
    }
    .badge-kategori-sub {
        font-size: 10.5px;
        font-weight: 600;
        color: #64748b;
        margin-top: 3px;
    }
    .badge-unassigned {
        display: inline-flex;
        align-items: center;
        background: #64748b;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 11px;
        padding: 4px 9px;
        border-radius: 6px;
        border: none;
    }

    /* Checklist Minat Container (Modal) */
    .minat-checklist-container {
        max-height: 220px;
        overflow-y: auto;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .minat-check-item {
        display: flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: 0.15s;
        margin-bottom: 0;
    }
    .minat-check-item:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .minat-check-item input[type="checkbox"] {
        cursor: pointer;
        width: 16px;
        height: 16px;
    }

    /* Action buttons (Warna solid, tenang, tidak transparan) */
    .btn-edit,
    .btn-hapus {
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 11.5px;
        font-weight: 600;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        transition: 0.15s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        color: #ffffff !important;
    }
    .btn-edit {
        background: #d97706 !important;
    }
    .btn-edit:hover {
        background: #b45309 !important;
        color: #ffffff !important;
    }
    .btn-hapus {
        background: #b91c1c !important;
    }
    .btn-hapus:hover {
        background: #991b1b !important;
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

    /* ============ MODAL STYLING (MODAL-MHS STANDARD) ============ */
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
    .modal-mhs .modal-body {
        padding: 20px 22px;
        background: #ffffff;
    }
    .modal-mhs .modal-footer {
        border-top: 1px solid #f1f5f9;
        padding: 14px 22px;
        background: #f8fafc;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .form-label-custom {
        font-weight: 700;
        font-size: 12px;
        color: #334155;
        margin-bottom: 6px;
        display: block;
    }
    .form-control-custom,
    .form-select-custom {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        color: #1e293b;
        background: #ffffff;
        width: 100%;
        transition: 0.15s;
    }
    .form-control-custom:focus,
    .form-select-custom:focus {
        outline: none;
        border-color: #081F5C;
        box-shadow: 0 0 0 2px rgba(8, 31, 92, 0.12);
    }
    .btn-modal-cancel {
        background: #f1f5f9;
        color: #475569;
        border: 1.5px solid #cbd5e1;
        padding: 7px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        transition: 0.15s;
    }
    .btn-modal-cancel:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .btn-modal-save {
        background: #081F5C;
        color: #ffffff;
        border: none;
        padding: 7px 18px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        transition: 0.15s;
    }
    .btn-modal-save:hover {
        background: #05143d;
    }
    .btn-modal-edit {
        background: #d97706;
        color: #ffffff;
        border: none;
        padding: 7px 18px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        transition: 0.15s;
    }
    .btn-modal-edit:hover {
        background: #b45309;
    }
    .btn-modal-danger {
        background: #b91c1c;
        color: #ffffff;
        border: none;
        padding: 7px 18px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        transition: 0.15s;
    }
    .btn-modal-danger:hover {
        background: #991b1b;
    }
</style>

{{-- Notifikasi Sukses / Error --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert" style="border-radius: 10px; font-size: 13px;">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="border-radius: 10px; font-size: 13px;">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan pada input form:</div>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- ================= PANEL UTAMA ================= --}}
<div class="panel">
    <div class="panel-header-wrapper" style="margin-bottom: 0;">
        <div>
            <h2 class="panel-title">
                <i class="bi bi-tools text-primary"></i> Data Keahlian Teknis
            </h2>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge-total-stat">
                <i class="bi bi-cpu text-primary"></i> Total: <strong class="text-primary">{{ $totalSkill }}</strong> Skill
                @if($totalBelumTerkait > 0)
                    <span class="badge bg-warning text-dark ms-1" style="font-size: 10px; font-weight: 700;">
                        {{ $totalBelumTerkait }} Bank Skill
                    </span>
                @endif
            </span>
            @if(session('user.role') === 'admin')
                <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahSkill">
                    <i class="bi bi-plus-lg"></i> Tambah Skill Baru
                </button>
            @endif
        </div>
    </div>
</div>

    {{-- ================= FILTER & PENCARIAN ================= --}}
    <div class="filter-card">
        <form action="{{ route('admin.skill') }}" method="GET" id="filterSkillForm">
            {{-- Hidden input for sort --}}
            <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'id_asc') }}">

            <div class="d-flex gap-2 align-items-end flex-wrap flex-md-nowrap">
                {{-- 1. Cari Skill --}}
                <div class="flex-grow-1">
                    <label class="filter-label">
                        <i class="bi bi-search me-1 text-primary"></i> CARI KEAHLIAN / SKILL
                    </label>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           class="filter-input" 
                           placeholder="Cari nama skill atau bidang minat (tekan Enter)...">
                </div>

                {{-- 2. Filter Status & Bidang Minat --}}
                <div style="min-width: 250px;">
                    <label class="filter-label">
                        <i class="bi bi-lightbulb me-1 text-primary"></i> STATUS & BIDANG MINAT
                    </label>
                    <select name="id_minat" class="filter-select" onchange="document.getElementById('filterSkillForm').submit()">
                        <option value="semua">Semua Keahlian ({{ $totalSkill }} Skill)</option>
                        <optgroup label="Status Keahlian:">
                            <option value="belum" {{ request('id_minat') === 'belum' ? 'selected' : '' }}>
                                Belum Dikaitkan / Bank Skill ({{ $totalBelumTerkait }})
                            </option>
                        </optgroup>
                        <optgroup label="Berdasarkan Bidang Minat:">
                            @foreach ($minats as $mnt)
                                <option value="{{ $mnt->id_Minat }}" {{ request('id_minat') == $mnt->id_Minat ? 'selected' : '' }}>
                                    {{ $mnt->nama }}
                                </option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                {{-- Hidden input for per_page --}}
            <input type="hidden" name="per_page" id="perPageInputSkill" value="{{ request('per_page', '10') }}">

                {{-- 3. Tombol Reset --}}
                @if(request()->hasAny(['search', 'id_minat', 'sort']) && (request('search') || (request('id_minat') && request('id_minat') !== 'semua') || (request('sort') && request('sort') !== 'id_asc')))
                    <div>
                        <a href="{{ route('admin.skill') }}" class="btn-reset" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>
                @endif
            </div>

            {{-- BARIS 2: SORTING --}}
            <div class="filter-row-2">
                <div class="sort-header">
                    <span class="sort-title">
                        <i class="bi bi-arrow-down-up me-1 text-primary"></i> Urutkan:
                    </span>
                    <div class="sort-chips">
                        <button type="button" 
                                class="chip-btn {{ request('sort', 'id_asc') == 'id_asc' ? 'active' : '' }}" 
                                onclick="setSort('id_asc')">
                            <i class="bi bi-hash"></i> ID Skill
                        </button>
                        <button type="button" 
                                class="chip-btn {{ request('sort') == 'nama_asc' ? 'active' : '' }}" 
                                onclick="setSort('nama_asc')">
                            <i class="bi bi-sort-alpha-down"></i> Nama Skill (A – Z)
                        </button>
                        <button type="button" 
                                class="chip-btn {{ request('sort') == 'minat_asc' ? 'active' : '' }}" 
                                onclick="setSort('minat_asc')">
                            <i class="bi bi-lightbulb"></i> Bidang Minat
                        </button>
                    </div>
                </div>

                <div class="text-muted" style="font-size: 11px;">
                    Ditemukan: <strong>{{ $filteredCount }}</strong> keahlian
                </div>
            </div>
        </form>
    </div>

    {{-- ================= TABEL SKILL ================= --}}
    <div class="table-wrap">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">NO</th>
                        <th style="width: 110px;">ID SKILL</th>
                        <th>NAMA KEAHLIAN / SKILL</th>
                        <th style="min-width: 250px;">BIDANG MINAT TERKAIT</th>
                        @if(session('user.role') === 'admin')
                            <th style="width: 150px; text-align: center;">AKSI</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($skills as $i => $item)
                        <tr>
                            <td class="text-muted text-center" style="font-size: 11.5px;">
                                {{ $skills->firstItem() + $i }}
                            </td>
                            <td>
                                <span class="id-badge">
                                    SKL-{{ str_pad($item->id_skill, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 12.5px; font-weight: 700; color: #0f172a;">
                                    {{ $item->nama }}
                                </div>
                            </td>
                            <td>
                                @if(count($item->minat_list) > 0)
                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                        @foreach($item->minat_list as $mnt)
                                            <span class="badge-minat-tag" title="{{ $mnt['kategori'] ?? '' }}">
                                                <i class="bi bi-tag-fill me-1" style="font-size: 9.5px; opacity: 0.85;"></i>
                                                {{ $mnt['nama'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="badge-unassigned" title="Skill ini ada di database dan belum dikaitkan ke minat">
                                        Belum Dikaitkan (Bank Skill)
                                    </span>
                                @endif
                            </td>
                            @if(session('user.role') === 'admin')
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-1" style="white-space: nowrap;">
                                        <button type="button" 
                                                class="btn-edit" 
                                                onclick='openEditSkillModal({{ $item->id_skill }}, @json($item->nama), @json($item->minat_ids_array))'>
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <button type="button" 
                                                class="btn-hapus" 
                                                onclick='openHapusSkillModal({{ $item->id_skill }}, @json($item->nama))'>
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
                                Tidak ada data keahlian/skill yang sesuai dengan filter.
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
                    Menampilkan <strong>{{ $skills->firstItem() ?? 0 }}–{{ $skills->lastItem() ?? 0 }}</strong> dari <strong>{{ $totalSkill }}</strong> keahlian
                </div>
                <span class="text-muted opacity-50 d-none d-sm-inline">•</span>
                <div class="d-flex align-items-center gap-1.5">
                    <span class="text-muted" style="font-size: 11.5px;">Tampilkan:</span>
                    <select class="form-select form-select-sm" 
                            style="width: 110px; min-width: 110px; font-size: 11.5px; height: 30px; padding: 2px 24px 2px 8px; border-radius: 6px; border-color: #cbd5e1; cursor: pointer;" 
                            onchange="document.getElementById('perPageInputSkill').value = this.value; document.getElementById('filterSkillForm').submit();">
                        <option value="10" {{ request('per_page', '10') == '10' ? 'selected' : '' }}>10 baris</option>
                        <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 baris</option>
                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua Data</option>
                    </select>
                </div>
            </div>
            <div class="pagination-btns">
                @if ($skills->onFirstPage())
                    <span class="page-btn disabled">Sebelumnya</span>
                @else
                    <a href="{{ $skills->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
                @endif

                @php
                    $totalPages = $skills->lastPage();
                    $current = $skills->currentPage();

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
                    <a href="{{ $skills->url($p) }}" class="page-btn {{ $current == $p ? 'active' : '' }}">{{ $p }}</a>
                @endforeach

                @if ($skills->hasMorePages())
                    <a href="{{ $skills->nextPageUrl() }}" class="page-btn">Selanjutnya</a>
                @else
                    <span class="page-btn disabled">Selanjutnya</span>
                @endif
            </div>
        </div>
    </div>

{{-- ================= MODAL: TAMBAH SKILL BARU ================= --}}
@if(session('user.role') === 'admin')
<div class="modal fade modal-mhs" id="modalTambahSkill" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content">
            <form action="{{ route('admin.skill.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i> Tambah Keahlian / Skill Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- 1. Nama Keahlian --}}
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-cpu text-primary"></i> Nama Keahlian / Skill <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               class="form-control-custom" 
                               placeholder="Contoh: Docker & Container, Flutter Mobile, Penetration Testing" 
                               required>
                    </div>

                    {{-- 2. Bidang Minat (Bisa pilih lebih dari satu) --}}
                    <div class="mb-2">
                        <label class="form-label-custom">
                            <i class="bi bi-lightbulb text-primary"></i> Bidang Minat Terkait <span class="text-muted fw-normal" style="font-size: 11px;">(Pilih satu atau lebih)</span>
                        </label>
                        <div class="minat-checklist-container">
                            @foreach ($minats as $mnt)
                                <label class="minat-check-item" for="tambah_minat_{{ $mnt->id_Minat }}">
                                    <input type="checkbox" name="id_minat[]" value="{{ $mnt->id_Minat }}" id="tambah_minat_{{ $mnt->id_Minat }}" class="form-check-input mt-0 me-2">
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 12px; line-height: 1.3;">{{ $mnt->nama }}</div>
                                        @if(!empty($mnt->kategori))
                                            <div class="text-muted" style="font-size: 10.5px;">{{ $mnt->kategori }}</div>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <small class="text-muted mt-1 d-block" style="font-size: 11px; line-height: 1.4;">
                            <i class="bi bi-info-circle me-1"></i> Centang satu atau beberapa bidang minat terkait, atau kosongkan jika ingin disimpan ke <strong>Bank Skill</strong> terlebih dahulu.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-save">
                        <i class="bi bi-plus-lg me-1"></i> Simpan Skill
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: EDIT SKILL ================= --}}
<div class="modal fade modal-mhs" id="modalEditSkill" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content">
            <form id="formEditSkill" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: #d97706;">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i> Edit Data Keahlian / Skill
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-cpu text-primary"></i> Nama Keahlian / Skill <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               id="edit_nama_skill" 
                               class="form-control-custom" 
                               required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label-custom">
                            <i class="bi bi-lightbulb text-primary"></i> Bidang Minat Terkait <span class="text-muted fw-normal" style="font-size: 11px;">(Pilih satu atau lebih)</span>
                        </label>
                        <div class="minat-checklist-container">
                            @foreach ($minats as $mnt)
                                <label class="minat-check-item" for="edit_minat_{{ $mnt->id_Minat }}">
                                    <input type="checkbox" name="id_minat[]" value="{{ $mnt->id_Minat }}" id="edit_minat_{{ $mnt->id_Minat }}" class="form-check-input edit-minat-checkbox mt-0 me-2">
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 12px; line-height: 1.3;">{{ $mnt->nama }}</div>
                                        @if(!empty($mnt->kategori))
                                            <div class="text-muted" style="font-size: 10.5px;">{{ $mnt->kategori }}</div>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <small class="text-muted mt-1 d-block" style="font-size: 11px; line-height: 1.4;">
                            <i class="bi bi-info-circle me-1"></i> Sesuaikan centang bidang minat yang terkait dengan keahlian ini.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-edit">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: HAPUS SKILL ================= --}}
<div class="modal fade modal-mhs" id="modalHapusSkill" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content">
            <form id="formHapusSkill" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header" style="background: #b91c1c;">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Hapus Keahlian / Skill
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-1" style="font-size: 13.5px; color: #1e293b;">
                        Apakah Anda yakin ingin menghapus keahlian:
                    </p>
                    <h6 class="fw-bold text-danger my-2" id="hapus_nama_skill">-</h6>
                    <small class="text-muted d-block mt-2" style="font-size: 11.5px;">
                        Data keahlian ini akan dihapus dari bank skill dan pemetaan bidang minat.
                    </small>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-danger">
                        <i class="bi bi-trash-fill me-1"></i> Ya, Hapus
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
    function setSort(val) {
        document.getElementById('sortInput').value = val;
        document.getElementById('filterSkillForm').submit();
    }

    @if(session('user.role') === 'admin')
    function openEditSkillModal(id, nama, minatIds) {
        document.getElementById('edit_nama_skill').value = nama;
        document.getElementById('formEditSkill').action = "{{ url('admin/skill') }}/" + id;

        const checkboxes = document.querySelectorAll('.edit-minat-checkbox');
        checkboxes.forEach(cb => {
            const val = parseInt(cb.value);
            cb.checked = Array.isArray(minatIds) && minatIds.includes(val);
        });

        const modal = new bootstrap.Modal(document.getElementById('modalEditSkill'));
        modal.show();
    }

    function openHapusSkillModal(id, nama) {
        document.getElementById('hapus_nama_skill').textContent = nama;
        document.getElementById('formHapusSkill').action = "{{ url('admin/skill') }}/" + id;

        const modal = new bootstrap.Modal(document.getElementById('modalHapusSkill'));
        modal.show();
    }
    @endif
</script>
@endsection
