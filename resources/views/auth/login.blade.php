<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Kompetiq</title>

    {{-- Favicon Logo TI --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo ti.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    {{-- Google Font: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f7fb;
            height: 100vh;
            overflow-x: hidden;
        }

        /* ============ LAYOUT 2 KOLOM ============ */
        .login-wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
            overflow: hidden;
        }

        /* ============ PANEL KIRI (BRANDING & AMBIENT GEDUNG TI) ============ */
        .panel-left {
            flex: 1 1 50%;
            min-width: 0;
            background: #eaf1fa;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            position: relative;
            overflow: hidden;
        }

        /* Foto Gedung TI Asli */
        .panel-left-bg {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('images/gedung_ti.jpg') }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 0.50;
            z-index: 1;
            pointer-events: none;
        }

        /* Overlay Gradien: Bening di Area Gedung/Robot, Pekat Halus di Bawah untuk Teks */
        .panel-left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(238, 244, 252, 0.55) 0%,
                rgba(238, 244, 252, 0.15) 30%,
                rgba(238, 244, 252, 0.50) 65%,
                rgba(238, 244, 252, 0.96) 100%
            );
            z-index: 2;
            pointer-events: none;
        }

        /* Logo di atas */
        .panel-left .brand {
            position: absolute;
            top: 36px;
            left: 60px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            text-decoration: none !important;
            z-index: 10;
        }
        .panel-left .brand img {
            height: 36px;
            width: auto;
            object-fit: contain;
        }
        .panel-left .brand .brand-text {
            letter-spacing: 0.5px;
        }
        .panel-left .brand .brand-text span {
            color: #081F5C;
        }

        /* Konten utama panel kiri */
        .panel-left .content {
            max-width: 480px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            position: relative;
            z-index: 10;
        }

        /* Ilustrasi robot */
        .panel-left .illustration {
            width: 100%;
            max-width: 210px;
            margin: 0 0 24px 0;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            position: relative;
        }
        .panel-left .illustration img {
            width: 100%;
            height: auto;
            max-height: 320px;
            object-fit: contain;
            object-position: left center;
            display: block;
            filter: drop-shadow(0 14px 28px rgba(8, 31, 92, 0.16));
        }

        /* Tagline Bahasa Indonesia */
        .panel-left h1 {
            font-size: clamp(24px, 2.6vw, 34px);
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.5px;
            margin-bottom: 14px;
        }
        .panel-left h1 .blue {
            color: #081F5C;
            display: block;
        }
        .panel-left h1 .dark {
            color: #0f172a;
            display: block;
        }

        /* Deskripsi */
        .panel-left p {
            color: #475569;
            font-size: 14.5px;
            line-height: 1.65;
            max-width: 460px;
            margin: 0;
        }

        /* ============ PANEL KANAN (FORM) ============ */
        .panel-right {
            flex: 1 1 50%;
            min-width: 0;
            background: #f5f7fb;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
        }

        /* Link Kembali ke Beranda di dalam Card */
        .btn-back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            padding: 4px 8px;
            margin-left: -8px;
            border-radius: 6px;
            transition: all 0.15s ease;
        }
        .btn-back-link:hover {
            color: #081F5C;
            background: #f1f5f9;
            transform: translateX(-2px);
        }

        /* Card putih */
        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 44px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 8px 40px rgba(15, 23, 42, 0.06);
            position: relative;
        }

        /* Judul card */
        .login-card h2 {
            font-size: 22px;
            font-weight: 800;
            color: #1e293b;
            text-align: center;
            margin-bottom: 8px;
        }
        .login-card .subtitle {
            font-size: 13px;
            color: #94a3b8;
            text-align: center;
            line-height: 1.5;
            margin-bottom: 26px;
        }

        /* Tombol Google */
        .btn-google,
        a.btn-google {
            width: 100%;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none !important;
        }
        .btn-google:hover,
        a.btn-google:hover,
        .btn-google:focus,
        a.btn-google:focus {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1e293b;
            text-decoration: none !important;
        }
        .btn-google img {
            width: 18px;
            height: 18px;
        }

        /* Divider "atau lanjutkan dengan" */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
            color: #cbd5e1;
            font-size: 12px;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        /* Label form */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }

        /* Input dengan ikon */
        .input-icon {
            position: relative;
            width: 100%;
        }
        .input-icon i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }
        .input-icon input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 42px 12px 42px;
            font-size: 13.5px;
            color: #1e293b;
            transition: 0.15s;
            background: #fff;
        }
        .input-icon input:focus {
            outline: none;
            border-color: #081F5C;
            box-shadow: 0 0 0 3px rgba(8, 31, 92, 0.12);
        }
        .input-icon input::placeholder {
            color: #cbd5e1;
        }

        /* Sembunyikan ikon reveal bawaan browser (Edge / IE) agar tidak double */
        .input-icon input::-ms-reveal,
        .input-icon input::-ms-clear {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
        .input-icon input::-webkit-credentials-auto-fill-button {
            visibility: hidden !important;
            pointer-events: none !important;
            position: absolute;
            right: 0;
        }

        /* Toggle password */
        .toggle-password {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            font-size: 16px;
            background: none;
            border: none;
            padding: 0;
            margin: 0;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            z-index: 2;
        }
        .toggle-password:hover {
            color: #081F5C;
        }

        /* Baris "Ingat saya" + "Lupa kata sandi" */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 16px 0 22px;
        }
        .form-check-label {
            font-size: 13px;
            color: #64748b;
        }
        .form-check-input {
            cursor: pointer;
            margin-right: 6px;
        }
        .form-check-input:checked {
            background-color: #081F5C;
            border-color: #081F5C;
        }
        .forgot-link {
            font-size: 13px;
            color: #081F5C;
            text-decoration: none;
            font-weight: 600;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Tombol submit */
        .btn-login {
            width: 100%;
            background: #081F5C;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.15s;
        }
        .btn-login:hover {
            background: #0c2b7d;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(8, 31, 92, 0.25);
        }

        /* Error alert */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            font-size: 12.5px;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        /* Footer bawah card */
        .login-footer {
            margin-top: 24px;
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
            font-weight: 500;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 900px) {
            .panel-left {
                display: none;
            }
            .panel-right {
                flex: 1;
                padding: 40px 16px 24px;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">

        {{-- ======================= PANEL KIRI (BRANDING) ======================= --}}
        <div class="panel-left">

            {{-- Ambient Background Gedung TI --}}
            <div class="panel-left-bg"></div>
            <div class="panel-left-overlay"></div>

            {{-- Logo --}}
            <a href="/" class="brand">
                <img src="{{ asset('images/logo ti.png') }}"
                     alt="Kompetiq"
                     onerror="this.style.display='none'">
                <div class="brand-text">KOMPETI<span>Q</span></div>
            </a>

            {{-- Konten --}}
            <div class="content">

                {{-- Ilustrasi robot --}}
                <div class="illustration">
                    <img src="{{ asset('images/kodex_1.png') }}"
                         alt="Robot"
                         onerror="this.style.display='none'">
                </div>

                {{-- Tagline Bahasa Indonesia --}}
                <h1>
                    <span class="blue">Kenali Bakatmu.</span>
                    <span class="dark">Raih Prestasimu.</span>
                </h1>

                {{-- Deskripsi --}}
                <p>
                    Sistem rekomendasi lomba yang membantu mahasiswa menemukan kompetisi 
                    akademik dan non-akademik berdasarkan minat, bakat, keterampilan, 
                    dan potensi mereka.
                </p>

            </div>
        </div>

        {{-- ======================= PANEL KANAN (FORM) ======================= --}}
        <div class="panel-right">

            <div class="login-card">

                {{-- Kembali ke Beranda --}}
                <div class="mb-3">
                    <a href="{{ route('home') }}" class="btn-back-link" title="Kembali ke Beranda">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>

                <h2>Masuk ke Akun Anda</h2>
                <p class="subtitle">
                    Silakan masuk menggunakan akun untuk<br>
                    melanjutkan ke sistem rekomendasi lomba
                </p>

                {{-- Error --}}
                @if($errors->any())
                    <div class="alert-error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $errors->first() }}
                    </div>
                @elseif(session('error'))
                    <div class="alert-error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Tombol Google --}}
                <a href="{{ route('auth.google') }}" class="btn-google text-decoration-none">
                    <img src="{{ asset('images/google.png') }}" alt="Google" width="18" height="18" style="object-fit: contain;">
                    <span>Masuk dengan Google</span>
                </a>

                {{-- Divider --}}
                <div class="divider">atau lanjutkan dengan</div>

                {{-- Form --}}
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    {{-- Field username/email --}}
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-icon">
                            <i class="bi bi-person"></i>
                            <input type="text" 
                                name="username" 
                                value="{{ old('username') }}"
                                placeholder="Masukkan email Anda"
                                required autofocus>
                        </div>
                    </div>

                    {{-- Field password --}}
                    <div class="mb-2">
                        <label class="form-label">Kata Sandi</label>
                        <div class="input-icon">
                            <i class="bi bi-lock"></i>
                            <input type="password" 
                                name="password" 
                                id="passwordField"
                                placeholder="Masukkan kata sandi Anda"
                                required>
                            <button type="button" 
                                    class="toggle-password" 
                                    onclick="togglePassword()"
                                    aria-label="Tampilkan / Sembunyikan Kata Sandi">
                                <i class="bi bi-eye-slash" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Ingat saya + Lupa password --}}
                    <div class="form-options">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <a href="#" class="forgot-link">Lupa kata sandi?</a>
                    </div>

                    {{-- Tombol submit --}}
                    <button type="submit" class="btn-login">Masuk</button>
                </form>

            </div>

            {{-- Footer Identitas Kampus --}}
            <div class="login-footer">
                &copy; {{ date('Y') }} Program Studi Teknologi Informasi &bull; Politeknik Negeri Tanah Laut
            </div>

        </div>

    </div>

    <script>
        // Toggle show/hide password
        function togglePassword() {
            const input = document.getElementById('passwordField');
            const icon = document.getElementById('eyeIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>

</body>
</html>
