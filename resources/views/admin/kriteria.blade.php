@extends('layouts.admin')

@section('title', session('user.role') === 'admin' ? 'Kelola Kriteria' : 'Data Kriteria')

@section('topbar_title', session('user.role') === 'admin' ? 'Kelola Kriteria' : 'Data Kriteria')

@section('topbar_sub', 'Manajemen skor penilaian kriteria untuk Minat, Skill, dan Peluang')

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

    /* ============ PILIH KRITERIA TABS ============ */
    .kriteria-tabs-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        overflow-x: auto;
        padding-bottom: 2px;
    }
    .kriteria-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 16px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .kriteria-tab-btn:hover {
        background: #f8fafc;
        border-color: #081F5C;
        color: #081F5C;
    }
    .kriteria-tab-btn.active {
        background: #081F5C;
        border-color: #081F5C;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(8, 31, 92, 0.25);
    }
    .kriteria-tab-badge {
        padding: 2px 7px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        background: #f1f5f9;
        color: #475569;
    }
    .kriteria-tab-btn.active .kriteria-tab-badge {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    /* Filter Card */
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
        font-size: 12.5px;
        vertical-align: middle;
    }
    .table-custom tbody tr:hover td {
        background: #f8fbff;
    }
    .skor-value {
        font-weight: 800;
        font-size: 14px;
        color: #081F5C;
        display: inline-block;
        padding: 2px 10px;
        background: #f1f5f9;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        min-width: 32px;
        text-align: center;
    }

    /* Tombol Aksi */
    .btn-edit {
        background: #d97706;
        color: #fff !important;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 11.5px;
        font-weight: 600;
        border: none;
        transition: 0.15s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
    }
    .btn-edit:hover {
        background: #b45309;
        color: #fff !important;
    }

    /* Footer & Pagination */
    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-top: 1.5px solid #e2e8f0;
        background: #ffffff;
        font-size: 11.5px;
        color: #64748b;
        flex-wrap: wrap;
        gap: 10px;
    }
    .pagination-btns {
        display: flex;
        gap: 4px;
        align-items: center;
    }
    .page-btn {
        background: #fff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.15s;
        display: inline-flex;
        align-items: center;
        min-height: 28px;
    }
    .page-btn:hover:not(.disabled) {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a;
    }
    .page-btn.active {
        background: #081F5C;
        border-color: #081F5C;
        color: #fff;
        font-weight: 700;
    }
    .page-btn.disabled {
        opacity: 0.45;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* Modal */
    .modal-kriteria .modal-content {
        border-radius: 10px;
        border: none;
        overflow: hidden;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.18);
    }
    .modal-kriteria .modal-header {
        background: #d97706;
        border-bottom: none;
        padding: 14px 20px;
    }
    .modal-kriteria .modal-title {
        font-weight: 700;
        font-size: 15px;
        color: #ffffff;
    }
    .modal-kriteria .btn-close {
        filter: brightness(0) invert(1);
    }
    .modal-kriteria .modal-body {
        padding: 20px;
        background: #ffffff;
    }
    .form-label-custom {
        font-weight: 700;
        font-size: 12px;
        color: #1e293b;
        margin-bottom: 6px;
        display: block;
    }
    .form-control-custom {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        color: #1e293b;
        width: 100%;
    }
    .form-control-custom:focus {
        border-color: #081F5C;
        box-shadow: 0 0 0 2px rgba(8, 31, 92, 0.12);
        outline: none;
    }
    .btn-modal-cancel {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #475569;
        font-weight: 700;
        font-size: 12px;
        border-radius: 8px;
        padding: 7px 18px;
    }
    .btn-modal-save {
        background: #d97706;
        border: none;
        color: #ffffff;
        font-weight: 700;
        font-size: 12px;
        border-radius: 8px;
        padding: 7px 20px;
        transition: 0.15s;
    }
    .btn-modal-save:hover {
        background: #b45309;
        color: #fff;
    }
</style>

{{-- ================= PANEL UTAMA ================= --}}
<div class="panel">
    <div class="panel-header-wrapper">
        <div>
            <h2 class="panel-title">
                <i class="bi bi-sliders text-primary"></i> Data Skor Kriteria
            </h2>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.tpk') }}" class="btn btn-sm fw-bold text-white" style="background: #081F5C; border-radius: 8px; padding: 6px 14px; font-size: 12px;">
                <i class="bi bi-calculator-fill me-1"></i> Lihat Kalkulasi TPK
            </a>
            <span class="badge-total-stat">
                Total Data: <strong class="text-primary ms-1">
                    {{ $kategori === 'minat' ? $countMinat : ($kategori === 'skill' ? $countSkill : $countPeluang) }}
                </strong>
            </span>
        </div>
    </div>

    {{-- ================= TOMBOL PILIH KRITERIA ================= --}}
    <div class="kriteria-tabs-wrapper">
        <a href="{{ route('admin.kriteria', array_filter(['kategori' => 'minat', 'per_page' => request('per_page')])) }}" 
           class="kriteria-tab-btn {{ $kategori === 'minat' ? 'active' : '' }}">
            <span>Minat</span>
            <span class="kriteria-tab-badge">{{ $countMinat }}</span>
        </a>
        <a href="{{ route('admin.kriteria', array_filter(['kategori' => 'skill', 'per_page' => request('per_page')])) }}" 
           class="kriteria-tab-btn {{ $kategori === 'skill' ? 'active' : '' }}">
            <span>Skill</span>
            <span class="kriteria-tab-badge">{{ $countSkill }}</span>
        </a>
        <a href="{{ route('admin.kriteria', array_filter(['kategori' => 'peluang', 'per_page' => request('per_page')])) }}" 
           class="kriteria-tab-btn {{ $kategori === 'peluang' ? 'active' : '' }}">
            <span>Peluang</span>
            <span class="kriteria-tab-badge">{{ $countPeluang }}</span>
        </a>
    </div>
</div>

{{-- ================= FILTER PENCARIAN ================= --}}
    <div class="filter-card">
        <form action="{{ route('admin.kriteria') }}" method="GET" id="filterForm">
            <input type="hidden" name="kategori" value="{{ $kategori }}">
            <div class="d-flex gap-2 align-items-end flex-wrap flex-md-nowrap">
                <div class="flex-grow-1">
                    <label class="filter-label">
                        <i class="bi bi-search me-1 text-primary"></i> CARI {{ strtoupper($kategori) }}
                    </label>
                    <input type="text" 
                           name="search" 
                           value="{{ $search }}" 
                           class="filter-input" 
                           placeholder="Cari nama {{ $kategori }}...">
                </div>

                {{-- Hidden input for per_page --}}
                <input type="hidden" name="per_page" id="perPageInputKriteria" value="{{ request('per_page', '10') }}">

                @if(!empty($search))
                    <div>
                        <a href="{{ route('admin.kriteria', ['kategori' => $kategori]) }}" class="btn-reset" title="Reset Pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>
                @endif
            </div>
        </form>
    </div>

    {{-- ================= TABEL DATA ================= --}}
    <div class="table-wrap">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">NO</th>
                        <th style="text-align: left;">NAMA {{ strtoupper($kategori) }}</th>
                        <th style="width: 120px; text-align: center;">SKOR</th>
                        @if(session('user.role') === 'admin')
                            <th style="width: 110px; text-align: center;">AKSI</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $i => $item)
                        <tr>
                            <td class="text-muted text-center" style="font-size: 11.5px;">
                                {{ $items->firstItem() + $i }}
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">
                                    {{ $item->nama }}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="skor-value">{{ $item->skor ?? 1 }}</span>
                            </td>
                            @if(session('user.role') === 'admin')
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn-edit" 
                                            onclick="openEditModal({{ $item->{$idField} }}, '{{ addslashes($item->nama) }}', {{ $item->skor ?? 1 }})">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ session('user.role') === 'admin' ? 4 : 3 }}" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada data {{ $kategori }} yang ditemukan.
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
                    Menampilkan <strong>{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}</strong> dari <strong>{{ $items->total() }}</strong> {{ $kategori }}
                </div>
                <span class="text-muted opacity-50 d-none d-sm-inline">•</span>
                <div class="d-flex align-items-center gap-1.5">
                    <span class="text-muted" style="font-size: 11.5px;">Tampilkan:</span>
                    <select class="form-select form-select-sm" 
                            style="width: 110px; min-width: 110px; font-size: 11.5px; height: 30px; padding: 2px 24px 2px 8px; border-radius: 6px; border-color: #cbd5e1; cursor: pointer;" 
                            onchange="document.getElementById('perPageInputKriteria').value = this.value; document.getElementById('filterForm').submit();">
                        <option value="10" {{ request('per_page', '10') == '10' ? 'selected' : '' }}>10 baris</option>
                        <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 baris</option>
                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua Data</option>
                    </select>
                </div>
            </div>
            <div class="pagination-btns">
                @if ($items->onFirstPage())
                    <span class="page-btn disabled">Sebelumnya</span>
                @else
                    <a href="{{ $items->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
                @endif

                @php
                    $totalPages = $items->lastPage();
                    $current = $items->currentPage();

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
                        <span class="page-btn disabled" style="border: none;">...</span>
                    @endif
                    <a href="{{ $items->url($p) }}" class="page-btn {{ $current == $p ? 'active' : '' }}">{{ $p }}</a>
                @endforeach

                @if ($items->hasMorePages())
                    <a href="{{ $items->nextPageUrl() }}" class="page-btn">Berikutnya</a>
                @else
                    <span class="page-btn disabled">Berikutnya</span>
                @endif
            </div>
        </div>
    </div>

@if(session('user.role') === 'admin')
{{-- ================= MODAL EDIT SKOR ================= --}}
<div class="modal fade modal-kriteria" id="modalEditKriteria" tabindex="-1" aria-labelledby="modalEditKriteriaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content">
            <form id="formEditKriteria" action="" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="kategori" value="{{ $kategori }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditKriteriaLabel">
                        <i class="bi bi-pencil-square me-1"></i> Edit Skor {{ ucfirst($kategori) }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label-custom">Nama {{ ucfirst($kategori) }}</label>
                        <input type="text" id="edit_nama" class="form-control-custom bg-light" readonly>
                    </div>

                    <div class="mb-2">
                        <label class="form-label-custom">Skor (1 - 5) <span class="text-danger">*</span></label>
                        <select name="skor" id="edit_skor" class="form-control-custom" required>
                            <option value="5">5</option>
                            <option value="4">4</option>
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-save">Simpan Skor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
@if(session('user.role') === 'admin')
<script>
    function openEditModal(id, nama, skor) {
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_skor').value = skor;
        document.getElementById('formEditKriteria').action = "{{ url('admin/kriteria') }}/" + id;

        const modal = new bootstrap.Modal(document.getElementById('modalEditKriteria'));
        modal.show();
    }
</script>
@endif
@endsection
