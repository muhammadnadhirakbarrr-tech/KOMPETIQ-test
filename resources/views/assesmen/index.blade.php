@extends('layouts.app')

@section('title', 'Formulir Assesmen')

@section('content')

<style>
    /* ============ PERIODE AKTIF PILL (MODERN SAAS STYLE) ============ */
    .periode-pill-modern {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        padding: 5px 16px;
        border-radius: 50px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        font-size: 12px;
        transition: all 0.2s ease;
    }
    .periode-pill-modern .live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        display: inline-block;
        flex-shrink: 0;
    }
    .periode-pill-modern .periode-label {
        font-weight: 800;
        color: #047857;
        text-transform: uppercase;
        font-size: 10px;
        letter-spacing: 0.6px;
    }
    .periode-pill-modern .periode-sep {
        color: #cbd5e1;
        font-size: 11px;
    }
    .periode-pill-modern .periode-name {
        font-weight: 700;
        color: #081F5C;
        font-size: 12px;
    }
    .periode-pill-modern .periode-deadline {
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 4px;
        margin-left: 2px;
    }

    /* ============ STYLE SKILL PICKER & MODAL POP UP ============ */
    .skill-picker-box {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 14px;
        cursor: pointer;
        transition: all 0.15s ease;
        min-height: 42px;
        display: flex;
        align-items: center;
        user-select: none;
    }
    .skill-picker-box:hover {
        border-color: #081F5C;
        background: #f8fafc;
        box-shadow: 0 0 0 3px rgba(8, 31, 92, 0.08);
    }
    .skill-badge-chip {
        background: #081F5C;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 1px 3px rgba(8, 31, 92, 0.15);
    }
    .skill-badge-chip.utama {
        background: #047857;
    }
    .skill-badge-chip .btn-remove-chip {
        cursor: pointer;
        opacity: 0.8;
        font-size: 15px;
        line-height: 1;
        margin-left: 2px;
        transition: opacity 0.15s, color 0.15s;
    }
    .skill-badge-chip .btn-remove-chip:hover {
        opacity: 1;
        color: #fca5a5;
    }
    .modal-skill-group {
        margin-bottom: 22px;
    }
    .modal-skill-group:last-child {
        margin-bottom: 0;
    }
    .modal-skill-group-title {
        font-size: 13px;
        font-weight: 800;
        color: #081F5C;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 6px;
        border-bottom: 1.5px solid #f1f5f9;
    }
    .skill-checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 10px;
    }
    .skill-checkbox-item {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        user-select: none;
    }
    .skill-checkbox-item:hover {
        background: #f1f5fa;
        border-color: #081F5C;
    }
    .skill-checkbox-item.checked {
        background: #eef2f9;
        border-color: #081F5C;
    }
    .skill-checkbox-item input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: #081F5C;
        cursor: pointer;
        margin: 0;
        flex-shrink: 0;
    }
    .skill-checkbox-item .skill-text {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
    }

    /* ============ MODAL PILIH SKILL STYLING ============ */
    .modal-pilih-skill .modal-content {
        border-radius: 10px;
        border: none !important;
        overflow: hidden;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.18);
        background-color: #ffffff;
    }
    .modal-pilih-skill .modal-header {
        background: #081F5C;
        border-bottom: none;
        padding: 16px 22px;
        color: #ffffff;
    }
    .modal-pilih-skill .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.85;
    }
    .modal-pilih-skill .modal-header .btn-close:hover {
        opacity: 1;
    }
    .modal-pilih-skill .modal-body {
        padding: 20px 22px;
        background: #ffffff;
    }
    .modal-pilih-skill .modal-footer {
        padding: 14px 22px;
        border-top: 1.5px solid #f1f5f9;
        background: #ffffff;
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

    @if ($isPeriodeTutup)
        {{-- ================= TAMPILAN KETIKA PERIODE ASESMEN DITUTUP ================= --}}
        <section class="assesmen-hero pb-4">
            <div class="badge-top">SISTEM MONITORING & PENJURUSAN DELEGASI LOMBA</div>
            <h1>Formulir Assesmen Minat &<br>Bakat Mahasiswa</h1>
            <p>Pemetaan minat bidang TI, pengalaman keahlian, dan preferensi delegasi kompetisi</p>
        </section>

        <div class="container my-5" style="max-width: 680px;">
            <div class="card text-center p-4 p-md-5" style="border-radius: 14px; border: 1.5px solid #e2e8f0; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04); background: #ffffff;">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px; border-radius: 50%; background: #fef2f2; color: #dc2626;">
                    <i class="bi bi-calendar-x-fill" style="font-size: 32px;"></i>
                </div>
                <h3 class="fw-bold mb-2" style="color: #081F5C; font-size: 20px;">Periode Asesmen Saat Ini Sedang Ditutup</h3>
                <p class="text-muted mb-4" style="font-size: 13.5px; line-height: 1.6;">
                    Mohon maaf, saat ini pengisian instrumen kuesioner minat dan bakat sedang tidak menerima pengisian karena periode pengisian ditutup atau telah berakhir. Silakan tunggu informasi jadwal periode berikutnya dari pihak program studi.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ url('/') }}" class="btn fw-bold px-4 py-2" style="background: #081F5C; color: #ffffff; border-radius: 8px; font-size: 13px;">
                        <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    @else
        {{-- ================= HERO KETIKA AKTIF ================= --}}
        <section class="assesmen-hero">
            @if ($periodeAktif)
                <div class="mb-3">
                    <div class="periode-pill-modern">
                        <span class="live-dot"></span>
                        <span class="periode-label">Periode Aktif</span>
                        <span class="periode-sep">•</span>
                        <span class="periode-name">{{ $periodeAktif->nama }}</span>
                        <span class="periode-deadline">s/d {{ \Carbon\Carbon::parse($periodeAktif->tgl_berakhir)->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
            @endif
            <div class="badge-top">SISTEM MONITORING & PENJURUSAN DELEGASI LOMBA</div>
            <h1>Formulir Assesmen Minat &<br>Bakat Mahasiswa</h1>
            <p>Isi instrumen pemetaan minat, keahlian teknis, dan preferensi</p>
        </section>

        <form action="{{ route('assesmen.store') }}" method="POST" id="form-assesmen" class="form-container">
        @csrf

        @if(!empty($existingAsesmen) && !$isPeriodeTutup)
            <div class="alert alert-info d-flex align-items-center gap-2 mb-4" style="background: #e0f2fe; border: 1.5px solid #7dd3fc; border-radius: 10px; color: #0369a1; padding: 14px 18px;">
                <i class="bi bi-info-circle-fill fs-5"></i>
                <div>
                    <strong>Mode Pembaruan Jawaban:</strong> Anda sedang meninjau jawaban asesmen untuk NIM <strong>{{ $existingMhs->nim }}</strong> ({{ $existingMhs->nama }}). Silakan sesuaikan pilihan minat atau keahlian Anda, lalu klik tombol <strong>Perbarui Jawaban</strong> di bagian bawah.
                </div>
            </div>
        @endif

        {{-- ================= 1. IDENTITAS ================= --}}
        <div class="form-section">
            <h5>Data Identitas Mahasiswa</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label>NIM <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" 
                               name="nim" 
                               id="input-nim" 
                               class="form-control" 
                               placeholder="Ketik NIM lalu tekan Enter ..." 
                               value="{{ old('nim', $existingMhs->nim ?? '') }}" 
                               required 
                               autocomplete="off">
                        <button type="button" 
                                class="btn btn-outline-secondary" 
                                id="btn-cari-nim" 
                                title="Cari Nama berdasarkan NIM" 
                                style="border-color: #cbd5e1; background: #f8fafc;">
                            <i class="bi bi-search" id="icon-cari-nim"></i>
                        </button>
                    </div>
                    <div id="nim-feedback" class="mt-1" style="font-size: 12px; min-height: 18px;"></div>
                </div>
                <div class="col-md-6">
                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" 
                        name="nama" 
                        id="input-nama" 
                        class="form-control" 
                        placeholder="Otomatis terisi jika NIM terdaftar..." 
                        value="{{ old('nama', $existingMhs->nama ?? '') }}" 
                        required
                        readonly
                        style="background-color: #f8fafc; cursor: not-allowed;">
                    <div class="form-text text-muted" style="font-size: 11.5px;">
                        <i class="bi bi-lock-fill text-secondary me-1"></i>Terkunci otomatis sesuai pangkalan data mahasiswa.
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= 2. BIDANG MINAT ================= --}}
        <div class="form-section">
            <h5>Bidang Minat <span class="text-danger">*</span></h5>
            <div class="checkbox-grid">
                @foreach ($bidangMinat as $item)
                    <label class="check-item">
                        <input type="checkbox" 
                            name="minat[]" 
                            value="{{ $item['nama'] }}"
                            data-icon="{{ $item['icon'] }}">
                        <span class="icon"><i class="bi {{ $item['icon'] }}"></i></span>
                        <span class="label">{{ $item['nama'] }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- ================= 3. PRIORITAS KARIR (HIDDEN BY DEFAULT) ================= --}}
        <div class="form-section d-none" id="prioritas-section">
            <h5>Prioritas Pilihan Jalur Karir <span class="text-danger">*</span></h5>
            <p class="text-muted small mb-3">
                Pilih <strong>satu</strong> dari bidang minat yang kamu centang sebagai prioritas utama.
            </p>
            <div class="checkbox-grid" id="prioritas-list">
                {{-- Opsi di-generate otomatis oleh JavaScript --}}
            </div>
        </div>

        {{-- ================= 4. SKILL TEKNIS (1 KOLOM DENGAN POP UP MODAL CHECKBOX) ================= --}}
        <div class="form-section">
            <h5>Skill Teknis <span class="text-danger">*</span></h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="d-flex justify-content-between align-items-center mb-2">
                        <span>Pilih Keahlian / Skill Teknis yang Dikuasai <span class="text-danger">*</span></span>
                        <span class="text-muted small fw-normal" id="skill-count-badge">0 skill dipilih</span>
                    </label>

                    {{-- 1 Kolom Box Trigger Pop Up & Preview Badges (Ramping & Sleek) --}}
                    <div id="skill-selector-box" class="skill-picker-box" data-bs-toggle="modal" data-bs-target="#modalPilihSkill">
                        <div id="skill-empty-placeholder" class="d-flex align-items-center justify-content-between w-100 text-muted" style="font-size: 13px;">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-ui-checks-grid text-primary"></i>
                                <span>Pilih skill yang Anda kuasai (klik di sini)...</span>
                            </span>
                            <i class="bi bi-chevron-down text-muted" style="font-size: 11px;"></i>
                        </div>
                        <div id="skill-selected-badges" class="d-none w-100 flex-wrap gap-2 align-items-center py-1">
                            {{-- Badges di-render via JS --}}
                        </div>
                    </div>

                    {{-- Hidden Inputs untuk Form Submit --}}
                    <input type="hidden" name="skill_utama" id="skill_utama">
                    <input type="hidden" name="skill_tambahan" id="skill_tambahan">
                    <div id="hidden-skills-container"></div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted" id="skill-hint-text">
                            <i class="bi bi-info-circle me-1"></i> Pilihan skill otomatis dimuat berdasarkan Bidang Minat yang Anda centang di atas.
                        </small>
                        <button type="button" id="btn-ubah-skill" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold d-none" data-bs-toggle="modal" data-bs-target="#modalPilihSkill" style="color: #081F5C; font-size: 12px;">
                            <i class="bi bi-pencil-square me-1"></i> Ubah Pilihan Skill
                        </button>
                    </div>
                </div>

                {{-- Bukti Keahlian --}}
                <div class="col-12 mt-2">
                    <label>Bukti Keahlian / Portofolio / Sertifikasi <small class="text-muted">(Opsional)</small></label>
                    <input type="text" name="sertifikasi" class="form-control"
                        placeholder="Tempelkan tautan (link Google Drive / GitHub / Portofolio)...">
                </div>
            </div>
        </div>

        {{-- ================= 5.  PROGRAM ================= --}}
        <div class="form-section">
            <h5>Program yang Diminati <span class="text-danger">*</span></h5>
            <div class="checkbox-grid">
                @foreach ($opportunities as $item)
                    <label class="check-item no-icon">
                        <input type="checkbox" name="opportunity[]" value="{{ $item }}">
                        <span class="label">{{ $item }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- ================= TOMBOL SUBMIT ================= --}}
        <button type="submit" class="btn-submit-assesmen">
            {{ !empty($existingAsesmen) ? 'Perbarui Jawaban Assesmen' : 'Kirim Assesmen Minat' }}
        </button>
    </form>

    {{-- ================= MODAL POP UP PILIH SKILL ================= --}}
    <div class="modal fade modal-pilih-skill" id="modalPilihSkill" tabindex="-1" aria-labelledby="modalPilihSkillLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-white" id="modalPilihSkillLabel">
                            <i class="bi bi-check2-square me-2"></i> Pilih Skill Teknis
                        </h6>
                        <div style="color: #cbd5e1; font-size: 11.5px; margin-top: 2px;">
                            Centang skill yang Anda kuasai. Opsi otomatis menyesuaikan dengan Bidang Minat yang Anda pilih.
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    {{-- Alert jika belum centang minat --}}
                    <div id="modal-no-minat-alert" class="alert alert-warning mb-0 d-none" style="border-radius: 8px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
                            <strong style="font-size: 13.5px;">Belum ada Bidang Minat yang dicentang</strong>
                        </div>
                        <div class="small text-muted">
                            Silakan tutup pop up ini dan centang minimal satu pilihan pada bagian <strong>Bidang Minat</strong> terlebih dahulu agar pilihan skill teknis dapat dimuat.
                        </div>
                    </div>

                    {{-- Kontainer Daftar Skill per Minat dengan Checkbox --}}
                    <div id="modal-skills-container"></div>
                </div>
                <div class="modal-footer px-4 py-2 d-flex justify-content-between align-items-center">
                    <span class="small fw-bold text-muted" id="modal-selected-summary">
                        0 skill dipilih
                    </span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="button" id="btn-apply-skills" class="btn-modal-save">
                            <i class="bi bi-check-lg me-1"></i> Terapkan Skill
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ================= SCRIPT: DINAMIS PRIORITAS, FILTER & POP-UP SKILL ================= --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const formAssesmen = document.getElementById('form-assesmen');
        if (!formAssesmen) return;

        // ================= AUTOFILL NAMA BERDASARKAN NIM (ENTER / BLUR) =================
        const inputNim     = document.getElementById('input-nim');
        const inputNama    = document.getElementById('input-nama');
        const btnCariNim   = document.getElementById('btn-cari-nim');
        const iconCariNim  = document.getElementById('icon-cari-nim');
        const nimFeedback  = document.getElementById('nim-feedback');

        function cariMahasiswaByNim() {
            if (!inputNim) return;
            const nim = inputNim.value.trim();
            if (!nim) {
                if (nimFeedback) {
                    nimFeedback.innerHTML = '<span class="text-muted"><i class="bi bi-info-circle"></i> Silakan ketik NIM terlebih dahulu.</span>';
                }
                return;
            }

            // Indikator loading
            if (iconCariNim) {
                iconCariNim.className = 'spinner-border spinner-border-sm text-primary';
            }
            if (nimFeedback) {
                nimFeedback.innerHTML = '<span class="text-primary"><i class="bi bi-arrow-repeat"></i> Memeriksa data mahasiswa...</span>';
            }

            fetch(`{{ route('assesmen.cek-nim') }}?nim=${encodeURIComponent(nim)}`)
                .then(res => res.json())
                .then(data => {
                    if (iconCariNim) {
                        iconCariNim.className = 'bi bi-search';
                    }

                    if (data.success && data.nama) {
                        inputNama.value = data.nama;
                        inputNim.classList.remove('is-invalid');
                        inputNim.classList.add('is-valid');
                        if (nimFeedback) {
                            nimFeedback.innerHTML = `<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> Data ditemukan: ${data.nama}</span>`;
                        }
                        
                        // Efek highlight sukses pada input nama
                        inputNama.classList.add('is-valid');
                        setTimeout(() => inputNama.classList.remove('is-valid'), 2500);
                    } else {
                        inputNama.value = '';
                        inputNim.classList.remove('is-valid');
                        inputNim.classList.add('is-invalid');
                        if (nimFeedback) {
                            nimFeedback.innerHTML = `<span class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle-fill"></i> ${data.message || 'NIM tidak terdaftar di sistem. Mahasiswa harus terdaftar resmi di Program Studi TI.'}</span>`;
                        }
                    }
                })
                .catch(err => {
                    console.error('Error cek NIM:', err);
                    if (iconCariNim) {
                        iconCariNim.className = 'bi bi-search';
                    }
                    if (nimFeedback) {
                        nimFeedback.innerHTML = '';
                    }
                });
        }

        if (inputNim) {
            // 1. Tangkap saat mahasiswa menekan tombol ENTER di laptop
            inputNim.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault(); // Mencegah form auto-submit saat masih di input NIM
                    cariMahasiswaByNim();
                }
            });

            // 2. Klik tombol icon cari
            if (btnCariNim) {
                btnCariNim.addEventListener('click', function () {
                    cariMahasiswaByNim();
                });
            }

            // 3. Otomatis cari saat blur jika nama masih kosong
            inputNim.addEventListener('blur', function () {
                if (inputNim.value.trim() && (!inputNama.value.trim() || inputNama.value === 'Nama ...')) {
                    cariMahasiswaByNim();
                }
            });

            // 4. Reset nama otomatis jika NIM diubah
            inputNim.addEventListener('input', function () {
                if (inputNama.value) {
                    inputNama.value = '';
                }
                inputNim.classList.remove('is-valid');
                inputNim.classList.remove('is-invalid');
            });
        }

        const minatCheckboxes      = document.querySelectorAll('input[name="minat[]"]');
        const prioritasSection     = document.getElementById('prioritas-section');
        const prioritasList        = document.getElementById('prioritas-list');

        // Elemen Skill di Form Utama
        const skillEmptyPlaceholder = document.getElementById('skill-empty-placeholder');
        const skillSelectedBadges   = document.getElementById('skill-selected-badges');
        const skillCountBadge       = document.getElementById('skill-count-badge');
        const btnUbahSkill          = document.getElementById('btn-ubah-skill');
        const inputSkillUtama       = document.getElementById('skill_utama');
        const inputSkillTambahan    = document.getElementById('skill_tambahan');
        const hiddenSkillsContainer = document.getElementById('hidden-skills-container');

        // Elemen di Modal Pop Up
        const modalPilihSkill       = document.getElementById('modalPilihSkill');
        const modalNoMinatAlert     = document.getElementById('modal-no-minat-alert');
        const modalSkillsContainer  = document.getElementById('modal-skills-container');
        const modalSelectedSummary  = document.getElementById('modal-selected-summary');
        const btnApplySkills        = document.getElementById('btn-apply-skills');

        // Peta Minat ke Daftar Skill dari Database (Blade JSON)
        const minatSkillMap = @json($minatSkillMap);

        // State Daftar Skill Terpilih Saat Ini
        let currentSelectedSkills = [];

        // 1. UPDATE BIDANG MINAT & PRIORITAS
        function updateMinatDanPrioritas() {
            const checkedMinat = Array.from(minatCheckboxes).filter(cb => cb.checked);

            if (checkedMinat.length === 0) {
                prioritasSection.classList.add('d-none');
                prioritasList.innerHTML = '';
            } else {
                const previousValue = document.querySelector('input[name="prioritas"]:checked')?.value || '';
                prioritasSection.classList.remove('d-none');

                prioritasList.innerHTML = checkedMinat.map(cb => {
                    const icon = cb.dataset.icon || 'bi-trophy';
                    return `
                        <label class="check-item">
                            <input type="radio" name="prioritas" value="${cb.value}"
                                ${cb.value === previousValue ? 'checked' : ''}>
                            <span class="icon"><i class="bi ${icon}"></i></span>
                            <span class="label">${cb.value}</span>
                        </label>
                    `;
                }).join('');
            }

            // Bersihkan skill terpilih yang minatnya sudah tidak dicentang lagi
            const checkedMinatNames = checkedMinat.map(cb => cb.value);
            let validSkills = [];
            checkedMinatNames.forEach(m => {
                const skills = minatSkillMap[m] || [];
                validSkills = validSkills.concat(skills);
            });
            validSkills = [...new Set(validSkills)];

            // Filter skill yang masih relevan
            currentSelectedSkills = currentSelectedSkills.filter(s => validSkills.includes(s));
            renderSelectedSkillBadges();
        }

        // 2. RENDER KONTEN DI DALAM MODAL SAAT DIBUKA
        function renderModalSkillOptions() {
            const checkedMinat = Array.from(minatCheckboxes).filter(cb => cb.checked);
            const selectedPriority = document.querySelector('input[name="prioritas"]:checked')?.value || '';

            if (checkedMinat.length === 0) {
                modalNoMinatAlert.classList.remove('d-none');
                modalSkillsContainer.innerHTML = '';
                btnApplySkills.disabled = true;
                updateModalSummaryCount();
                return;
            }

            modalNoMinatAlert.classList.add('d-none');
            btnApplySkills.disabled = false;

            // Urutkan agar Minat Prioritas tampil paling atas di dalam modal
            const sortedMinat = [...checkedMinat].sort((a, b) => {
                if (a.value === selectedPriority) return -1;
                if (b.value === selectedPriority) return 1;
                return 0;
            });

            let html = '';
            sortedMinat.forEach(cb => {
                const minatName = cb.value;
                const isPriority = (minatName === selectedPriority);
                const icon = cb.dataset.icon || 'bi-bookmark-check';
                const skills = minatSkillMap[minatName] || [];

                if (skills.length > 0) {
                    html += `
                        <div class="modal-skill-group">
                            <div class="modal-skill-group-title d-flex align-items-center justify-content-between">
                                <span><i class="bi ${icon}"></i> ${minatName}</span>
                                ${isPriority ? '<span class="badge bg-primary" style="font-size: 10px;">Prioritas Utama</span>' : ''}
                            </div>
                            <div class="skill-checkbox-grid">
                    `;

                    skills.forEach(skill => {
                        const isChecked = currentSelectedSkills.includes(skill);
                        html += `
                            <label class="skill-checkbox-item ${isChecked ? 'checked' : ''}">
                                <input type="checkbox" class="modal-skill-cb" value="${skill}" ${isChecked ? 'checked' : ''}>
                                <span class="skill-text">${skill}</span>
                            </label>
                        `;
                    });

                    html += `
                            </div>
                        </div>
                    `;
                }
            });

            modalSkillsContainer.innerHTML = html;

            // Bind change event ke checkbox dalam modal (sinkronkan skill yang sama lintas grup)
            const modalCbs = modalSkillsContainer.querySelectorAll('.modal-skill-cb');
            modalCbs.forEach(cb => {
                cb.addEventListener('change', function () {
                    const val = this.value;
                    const state = this.checked;
                    modalCbs.forEach(other => {
                        if (other.value === val) {
                            other.checked = state;
                            const item = other.closest('.skill-checkbox-item');
                            if (state) item.classList.add('checked');
                            else item.classList.remove('checked');
                        }
                    });
                    updateModalSummaryCount();
                });
            });

            updateModalSummaryCount();
        }

        function updateModalSummaryCount() {
            const checkedCbs = modalSkillsContainer.querySelectorAll('.modal-skill-cb:checked');
            const uniqueCount = new Set(Array.from(checkedCbs).map(cb => cb.value)).size;
            modalSelectedSummary.textContent = `${uniqueCount} skill dipilih`;
        }

        // 3. TERAPKAN SKILL DARI MODAL KE FORM UTAMA
        btnApplySkills.addEventListener('click', function () {
            const checkedCbs = modalSkillsContainer.querySelectorAll('.modal-skill-cb:checked');
            const uniqueSelected = [...new Set(Array.from(checkedCbs).map(cb => cb.value))];

            // Prioritaskan skill milik Minat Prioritas berada di posisi pertama (skill_utama)
            const selectedPriority = document.querySelector('input[name="prioritas"]:checked')?.value || '';
            const prioritySkills = minatSkillMap[selectedPriority] || [];
            uniqueSelected.sort((a, b) => {
                const aPrio = prioritySkills.includes(a);
                const bPrio = prioritySkills.includes(b);
                if (aPrio && !bPrio) return -1;
                if (!aPrio && bPrio) return 1;
                return 0;
            });

            currentSelectedSkills = uniqueSelected;
            renderSelectedSkillBadges();

            // Tutup modal
            const bsModal = bootstrap.Modal.getInstance(modalPilihSkill);
            if (bsModal) {
                bsModal.hide();
            }
        });

        // 4. RENDER BADGES DI FORM UTAMA
        function renderSelectedSkillBadges() {
            if (currentSelectedSkills.length === 0) {
                skillEmptyPlaceholder.classList.remove('d-none');
                skillSelectedBadges.classList.add('d-none');
                btnUbahSkill.classList.add('d-none');
                skillCountBadge.textContent = '0 skill dipilih';

                inputSkillUtama.value = '';
                inputSkillTambahan.value = '';
                hiddenSkillsContainer.innerHTML = '';
            } else {
                skillEmptyPlaceholder.classList.add('d-none');
                skillSelectedBadges.classList.remove('d-none');
                btnUbahSkill.classList.remove('d-none');
                skillCountBadge.textContent = `${currentSelectedSkills.length} skill dipilih`;

                // Set nilai skill utama dan tambahan
                inputSkillUtama.value = currentSelectedSkills[0] || '';
                inputSkillTambahan.value = currentSelectedSkills.slice(1).join(', ');

                // Hidden inputs untuk array skills
                hiddenSkillsContainer.innerHTML = currentSelectedSkills.map(s => `
                    <input type="hidden" name="skills[]" value="${s}">
                `).join('');

                // Render badge chips
                let badgesHtml = '';
                currentSelectedSkills.forEach((skill, index) => {
                    const isUtama = (index === 0);
                    badgesHtml += `
                        <span class="skill-badge-chip ${isUtama ? 'utama' : ''}">
                            <span class="chip-label">
                                ${isUtama ? '<i class="bi bi-star-fill me-1" style="font-size: 11px;"></i>' : ''}
                                ${skill}
                            </span>
                            <span class="btn-remove-chip" data-skill="${skill}" title="Hapus skill">&times;</span>
                        </span>
                    `;
                });

                skillSelectedBadges.innerHTML = badgesHtml;

                // Event listener tombol hapus chip langsung di form
                skillSelectedBadges.querySelectorAll('.btn-remove-chip').forEach(btn => {
                    btn.addEventListener('click', function (e) {
                        e.stopPropagation(); // Cegah modal terbuka saat klik hapus
                        const skillToRemove = this.dataset.skill;
                        currentSelectedSkills = currentSelectedSkills.filter(s => s !== skillToRemove);
                        renderSelectedSkillBadges();
                    });
                });
            }
        }

        // Listener saat Modal Akan Dibuka
        modalPilihSkill.addEventListener('show.bs.modal', function () {
            renderModalSkillOptions();
        });

        // Event listener saat minat dicentang / diubah
        minatCheckboxes.forEach(cb => cb.addEventListener('change', updateMinatDanPrioritas));

        // Validasi saat form di-submit
        formAssesmen.addEventListener('submit', function (e) {
            const nimVal = inputNim ? inputNim.value.trim() : '';
            const namaVal = inputNama ? inputNama.value.trim() : '';

            if (!nimVal) {
                e.preventDefault();
                alert('Silakan isi NIM Anda terlebih dahulu.');
                inputNim.focus();
                inputNim.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            if (!namaVal) {
                e.preventDefault();
                alert('Mahasiswa dengan NIM tersebut belum terverifikasi di sistem. Pastikan NIM Anda sudah terdaftar resmi di Program Studi TI.');
                if (inputNim) {
                    inputNim.classList.add('is-invalid');
                    inputNim.focus();
                    inputNim.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            const checkedMinat = document.querySelectorAll('input[name="minat[]"]:checked');
            if (checkedMinat.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal 1 Bidang Minat terlebih dahulu.');
                const firstMinat = document.querySelector('input[name="minat[]"]');
                if (firstMinat) firstMinat.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            if (!prioritasSection.classList.contains('d-none')) {
                const checkedPrioritas = document.querySelector('input[name="prioritas"]:checked');
                if (!checkedPrioritas) {
                    e.preventDefault();
                    alert('Silakan tentukan satu pilihan pada Prioritas Pilihan Jalur Karir.');
                    prioritasSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
            }

            if (currentSelectedSkills.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal 1 Skill Teknis yang Anda kuasai.');
                const bsModal = new bootstrap.Modal(modalPilihSkill);
                bsModal.show();
                return;
            }

            const checkedOpportunity = document.querySelectorAll('input[name="opportunity[]"]:checked');
            if (checkedOpportunity.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal 1 Program yang Diminati.');
                const firstOpp = document.querySelector('input[name="opportunity[]"]');
                if (firstOpp) firstOpp.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
        });

        // Inisialisasi awal
        updateMinatDanPrioritas();

        @if(!empty($existingAsesmen))
            @php
                $oldMinat = array_values(array_filter([$existingAsesmen->minat_terpilih]));
                $oldPriority = $existingAsesmen->minat_terpilih ?? '';
                $oldTambahan = !empty($existingAsesmen->skill_tambahan) ? explode(',', $existingAsesmen->skill_tambahan) : [];
                $oldSkills = array_values(array_filter(array_merge([$existingAsesmen->skill_utama], $oldTambahan)));
                $oldPeluang = !empty($existingAsesmen->peluang_terpilih) ? array_map('trim', explode(',', $existingAsesmen->peluang_terpilih)) : [];
            @endphp
            // Inisialisasi Data Asesmen Lama (Mode Edit / Pembaruan)
            try {
                const initialMinat = @json($oldMinat);
                const initialPriority = @json($oldPriority);
                const rawSkills = @json($oldSkills);
                const initialPeluang = @json($oldPeluang);

                // 1. Centang Minat
                minatCheckboxes.forEach(cb => {
                    if (initialMinat.includes(cb.value)) {
                        cb.checked = true;
                    }
                });
                updateMinatDanPrioritas();

                // 2. Pilih Prioritas
                if (initialPriority) {
                    document.querySelectorAll('input[name="prioritas"]').forEach(radio => {
                        if (radio.value === initialPriority) {
                            radio.checked = true;
                        }
                    });
                }

                // 3. Set Skill yang Terpilih
                currentSelectedSkills = rawSkills.map(s => (s || '').trim()).filter(Boolean);
                renderSelectedSkillBadges();

                // 4. Centang Peluang yang Diminati
                document.querySelectorAll('input[name="opportunity[]"]').forEach(cb => {
                    if (initialPeluang.includes(cb.value)) {
                        cb.checked = true;
                    }
                });
            } catch (err) {
                console.warn('Gagal memuat data asesmen sebelumnya:', err);
            }
        @endif
    });
</script>

@endsection