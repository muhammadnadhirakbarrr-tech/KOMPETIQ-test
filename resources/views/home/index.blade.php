@extends('layouts.app')

@section('title', 'Home — Sistem Rekomendasi Lomba TI Politala')

@section('content')

<style>
    /* ============ HOMEPAGE STYLING ============ */
    html {
        scroll-behavior: smooth;
    }

    /* ============ HERO SECTION (NATURAL 16:9 RATIO & COMPACT TEXT) ============ */
    .home-hero {
        position: relative;
        background-image: url('{{ asset('images/gedung_ti.jpg') }}');
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        width: 100%;
        aspect-ratio: 16 / 9;
        max-height: 100vh;
        min-height: 520px;
        display: flex;
        align-items: flex-end;
        padding: 95px 0 36px;
        border-bottom: 2px solid #081F5C;
        overflow: hidden;
    }
    .home-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            180deg,
            rgba(4, 13, 38, 0.20) 0%,
            transparent 20%,
            transparent 50%,
            rgba(8, 31, 92, 0.40) 75%,
            rgba(4, 13, 38, 0.92) 100%
        );
        z-index: 1;
    }
    .hero-content-wrap {
        position: relative;
        z-index: 2;
        max-width: 580px;
        margin-bottom: 120px;
    }
    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.85);
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-bottom: 6px;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.7);
    }
    .hero-title {
        font-weight: 800;
        font-size: clamp(30px, 2.2vw, 28px);
        color: #ffffff;
        line-height: 1.2;
        letter-spacing: -0.3px;
        text-transform: uppercase;
        margin-bottom: 8px;
        text-shadow: 0 2px 14px rgba(0, 0, 0, 0.85);
    }
    .hero-desc {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.90);
        max-width: 520px;
        line-height: 1.5;
        margin: 0 0 16px 0 !important;
        padding: 0;
        text-align: left;
        text-shadow: 0 1px 8px rgba(0, 0, 0, 0.8);
    }
    .btn-ikn-primary {
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff !important;
        border: 1.2px solid rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        font-weight: 700;
        font-size: 12.5px;
        padding: 7.5px 18px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.20);
        transition: all 0.2s ease;
    }
    .btn-ikn-primary:hover {
        background: rgba(255, 255, 255, 0.24);
        border-color: #ffffff;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.30);
    }
    .btn-ikn-secondary {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff !important;
        border: 1.2px solid rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        font-weight: 700;
        font-size: 12.5px;
        padding: 7.5px 18px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.20);
        transition: all 0.2s ease;
    }
    .btn-ikn-secondary:hover {
        background: rgba(255, 255, 255, 0.22);
        border-color: #ffffff;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.30);
    }
    @media (max-width: 768px) {
        .home-hero {
            aspect-ratio: auto;
            height: auto;
            min-height: 420px;
            padding: 30px 0 24px;
        }
        .hero-title {
            font-size: 20px;
        }
        .hero-desc {
            font-size: 12.5px;
            margin-bottom: 14px;
        }
        .btn-ikn-primary,
        .btn-ikn-secondary {
            width: 100%;
            justify-content: center;
            font-size: 12px;
            padding: 9px 16px;
        }
    }

    /* Status Cards Pipih (Reduced Rounded) */
    .status-card-pipih {
        border-radius: 8px !important;
    }
    .status-card-pipih .icon-box {
        border-radius: 6px !important;
    }

    /* Section Headers */
    .home-section-header {
        text-align: center;
        margin-bottom: 34px;
    }
    .home-section-title {
        font-weight: 800;
        font-size: 24px;
        color: #0f172a;
        margin-bottom: 8px;
        letter-spacing: -0.3px;
    }
    .home-section-sub {
        font-size: 13.5px;
        color: #64748b;
        max-width: 620px;
        margin: 0 auto;
        line-height: 1.5;
    }

    /* ============ SECTION CARA KERJA (RITME BACKGROUND) ============ */
    .section-cara-kerja {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        padding: 60px 0 68px;
        position: relative;
    }

    /* Step Cards */
    .step-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 26px 22px;
        height: 100%;
        transition: all 0.2s ease;
        position: relative;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    .step-card:hover {
        transform: translateY(-3px);
        border-color: #081F5C;
        box-shadow: 0 8px 24px rgba(8, 31, 92, 0.08);
    }
    .step-number {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        background: #081F5C;
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }
    .step-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .step-desc {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.55;
        margin: 0;
    }

    /* Spacious Lomba Cards - Reduced Rounded */
    .lomba-grid-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }
    .lomba-grid-card:hover {
        transform: translateY(-3px);
        border-color: #081F5C;
        box-shadow: 0 10px 24px rgba(8, 31, 92, 0.1);
    }
    .lomba-card-top {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        margin-bottom: 12px;
    }
    .lomba-badge-status {
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 4px;
        color: #ffffff;
    }
    .lomba-badge-status.aktif {
        background: #047857;
    }
    .lomba-badge-status.tutup {
        background: #64748b;
    }
    .lomba-card-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
        margin-bottom: 6px;
    }
    .lomba-card-org {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
    }
    .lomba-card-desc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 16px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .lomba-card-footer {
        padding-top: 12px;
        border-top: 1.5px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .lomba-deadline-info {
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .lomba-quota-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 4px;
        background: #081F5C;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* Bottom CTA Banner - Reduced Rounded */
    .home-cta-banner {
        background: #081F5C;
        border-radius: 8px;
        padding: 44px 32px;
        color: #ffffff;
        text-align: center;
        box-shadow: 0 8px 30px rgba(8, 31, 92, 0.25);
        margin: 50px 0 20px;
    }
    .home-cta-title {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 10px;
        letter-spacing: -0.3px;
    }
    .home-cta-desc {
        font-size: 14px;
        color: #cbd5e1;
        max-width: 600px;
        margin: 0 auto 24px;
        line-height: 1.6;
    }
    .btn-cta-white {
        background: #ffffff;
        color: #081F5C !important;
        font-weight: 800;
        font-size: 13px;
        padding: 7px 22px;
        line-height: 1.2;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        transition: all 0.18s ease;
    }
    .btn-cta-white:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25);
    }
</style>

{{-- ================= 1. HERO SECTION (IKN EDITORIAL PORTAL STYLE) ================= --}}
<section class="home-hero">
    <div class="home-hero-overlay"></div>
    <div class="container-xl position-relative" style="z-index: 2;">
        <div class="hero-content-wrap">
            <h1 class="hero-title">
                Sistem Rekomendasi<br>
                Mahasiswa Peserta Lomba
            </h1>
            <p class="hero-desc">
                Platform pemetaan minat, bakat, dan keahlian mahasiswa untuk menentukan delegasi kompetisi akademik &amp; non-akademik terbaik.
            </p>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="/assesmen" class="btn-ikn-primary">
                    <i class="bi bi-pencil-square"></i> Isi Asesmen Minat <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="#daftar-lomba" class="btn-ikn-secondary">
                    <i class="bi bi-trophy"></i> Lihat Daftar Lomba
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. RINGKASAN STATISTIK ================= --}}
<section class="container-xl my-5">
    <div class="row g-3 g-md-4">
        {{-- Card 1: Total Mahasiswa --}}
        <div class="col-6 col-md-3">
            <div class="status-card-pipih biru">
                <div class="icon-box"><i class="bi bi-people-fill"></i></div>
                <div class="card-info">
                    <div class="number">{{ $stats['total_mahasiswa'] }}</div>
                    <div class="label">Mahasiswa Aktif</div>
                </div>
            </div>
        </div>

        {{-- Card 2: Sudah Assesmen --}}
        <div class="col-6 col-md-3">
            <div class="status-card-pipih hijau">
                <div class="icon-box"><i class="bi bi-person-check-fill"></i></div>
                <div class="card-info">
                    <div class="number">{{ $stats['sudah_assesmen'] }}</div>
                    <div class="label">Sudah Asesmen</div>
                </div>
            </div>
        </div>

        {{-- Card 3: Belum Assesmen --}}
        <div class="col-6 col-md-3">
            <div class="status-card-pipih merah">
                <div class="icon-box"><i class="bi bi-person-x-fill"></i></div>
                <div class="card-info">
                    <div class="number">{{ $stats['belum_assesmen'] }}</div>
                    <div class="label">Belum Mengisi Form</div>
                </div>
            </div>
        </div>

        {{-- Card 4: Lomba Tersedia --}}
        <div class="col-6 col-md-3">
            <div class="status-card-pipih biru">
                <div class="icon-box"><i class="bi bi-trophy-fill"></i></div>
                <div class="card-info">
                    <div class="number">{{ $stats['rekomendasi'] }}</div>
                    <div class="label">Kompetisi Tersedia</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 3. CARA KERJA REKOMENDASI (RITME BACKGROUND) ================= --}}
<section class="section-cara-kerja my-5">
    <div class="container-xl">
        <div class="home-section-header">
            <h2 class="home-section-title">Bagaimana Rekomendasi Bekerja?</h2>
            <p class="home-section-sub">Tiga tahapan terintegrasi untuk menemukan delegasi mahasiswa terbaik pada setiap kompetisi TI.</p>
        </div>

        <div class="row g-4">
            {{-- Langkah 1 --}}
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3 class="step-title">Isi Instrumen Asesmen</h3>
                    <p class="step-desc">
                        Mahasiswa mengisi kuesioner asesmen mandiri mencakup minat bidang TI, pengalaman proyek, dan tingkat penguasaan keahlian teknis.
                    </p>
                </div>
            </div>

            {{-- Langkah 2 --}}
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3 class="step-title">Pencocokan Algoritma</h3>
                    <p class="step-desc">
                        Sistem menganalisis dan menghitung skor kecocokan profil kompetensi Anda dengan kriteria keahlian setiap kompetisi yang sedang dibuka.
                    </p>
                </div>
            </div>

            {{-- Langkah 3 --}}
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3 class="step-title">Rekomendasi & Delegasi</h3>
                    <p class="step-desc">
                        Koordinator dan Dosen Kemahasiswaan memverifikasi kandidat peringkat teratas untuk dibina dan diberangkatkan mewakili kampus Politala.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 4. DAFTAR LOMBA UNGGULAN (TANPA BADGE TINGKATAN NASIONAL) ================= --}}
<section id="daftar-lomba" class="container-xl my-5 pt-3">
    <div class="home-section-header">
        <h2 class="home-section-title">Daftar Lomba Unggulan</h2>
        <p class="home-section-sub">Pilihan kompetisi bergengsi di bidang Teknologi Informasi yang dapat diikuti oleh mahasiswa TI Politala.</p>
    </div>

    @if(count($lombas) === 0)
        <div class="text-center py-5 bg-white border" style="border-radius: 8px;">
            <i class="bi bi-inbox text-muted fs-1 mb-2 d-block"></i>
            <p class="text-muted fw-semibold">Belum ada data kompetisi aktif saat ini.</p>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($lombas as $lomba)
                <div class="col">
                    <div class="lomba-grid-card">
                        <div>
                            {{-- Top Status (Tanpa Badge Tingkat Nasional) --}}
                            <div class="lomba-card-top">
                                <span class="lomba-badge-status {{ ($lomba['status'] ?? 'Dibuka') === 'Dibuka' ? 'aktif' : 'tutup' }}">
                                    {{ $lomba['deadline'] ?? 'Dibuka' }}
                                </span>
                            </div>

                            {{-- Nama Lomba --}}
                            <h3 class="lomba-card-title">{{ $lomba['nama'] }}</h3>

                            {{-- Penyelenggara --}}
                            <div class="lomba-card-org">
                                <i class="bi bi-building text-primary"></i>
                                <span>{{ $lomba['penyelenggara'] ?? 'Puspresnas / Politala' }}</span>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="lomba-card-desc">
                                {{ $lomba['deskripsi'] ?: 'Kompetisi mahasiswa bidang Teknologi Informasi untuk mengasah kompetensi teknis dan daya saing.' }}
                            </div>
                        </div>

                        {{-- Footer Info --}}
                        <div class="lomba-card-footer">
                            <div class="lomba-deadline-info">
                                <i class="bi bi-calendar-event text-primary"></i>
                                <span>{{ $lomba['deadline_date'] ?? 'Deadline Mendatang' }}</span>
                            </div>
                            <span class="lomba-quota-badge">
                                <i class="bi bi-people-fill"></i> {{ $lomba['kandidat'] ?? 'Tim' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- ================= 5. CLOSING CTA BANNER ================= --}}
<section class="container-xl">
    <div class="home-cta-banner">
        <h2 class="home-cta-title">Siap Menunjukkan Potensi Terbaikmu?</h2>
        <p class="home-cta-desc">
            Ikuti asesmen minat dan bakat sekarang untuk mengetahui rekomendasi kompetisi yang paling sesuai dengan kemampuan Anda di Program Studi Teknologi Informasi  Politala.
        </p>
        <div>
            <a href="/assesmen" class="btn-cta-white">
                <i class="bi bi-pencil-square"></i> Mulai Asesmen Sekarang <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

@endsection