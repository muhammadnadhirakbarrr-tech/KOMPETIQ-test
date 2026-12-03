<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pengisian Asesmen</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 24px 12px;
            color: #1e293b;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }
        .email-header {
            background: #081F5C;
            padding: 28px 24px;
            text-align: center;
            color: #ffffff;
        }
        .email-header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .email-header p {
            margin: 6px 0 0;
            font-size: 13px;
            color: #93c5fd;
            font-weight: 500;
        }
        .email-body {
            padding: 32px 24px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .intro-text {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin-bottom: 24px;
        }
        .summary-card {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 24px;
        }
        .summary-title {
            font-size: 14px;
            font-weight: 800;
            color: #081F5C;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1.5px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .summary-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .summary-label {
            width: 170px;
            font-weight: 600;
            color: #64748b;
        }
        .summary-value {
            flex: 1;
            font-weight: 700;
            color: #1e293b;
        }
        .badge-value {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
        }
        .info-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 14px 16px;
            font-size: 13px;
            color: #166534;
            line-height: 1.5;
            margin-bottom: 24px;
        }
        .email-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px 24px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="email-container">
        {{-- Header --}}
        <div class="email-header">
            <h1>KOMPETIQ • POLITALA</h1>
            <p>Sistem Rekomendasi Lomba Program Studi Teknologi Informasi</p>
        </div>

        {{-- Body --}}
        <div class="email-body">
            <div class="greeting">Halo, {{ $mahasiswa->nama }}! 👋</div>
            <p class="intro-text">
                Terima kasih telah berpartisipasi dan melengkapi formulir <strong>Asesmen Minat, Bakat, dan Keahlian</strong>. Data Anda telah berhasil diverifikasi dan tersimpan ke dalam sistem rekomendasi lomba.
            </p>

            {{-- Summary Card --}}
            <div class="summary-card">
                <div class="summary-title">Ringkasan Hasil Asesmen Anda</div>
                
                <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 8px 0; color: #64748b; font-weight: 600; width: 40%;">NIM Mahasiswa</td>
                        <td style="padding: 8px 0; color: #0f172a; font-weight: 700;">{{ $mahasiswa->nim }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Bidang Minat Utama</td>
                        <td style="padding: 8px 0; color: #0f172a; font-weight: 700;">{{ $minatTerpilih ?? '-' }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Keahlian Teknis Utama</td>
                        <td style="padding: 8px 0; color: #0f172a; font-weight: 700;">{{ $skillUtama ?? '-' }}</td>
                    </tr>
                    @if(!empty($skillTambahan))
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Keahlian Tambahan</td>
                        <td style="padding: 8px 0; color: #475569; font-weight: 600;">{{ $skillTambahan }}</td>
                    </tr>
                    @endif
                    @if(!empty($peluangTerpilih))
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Program / Peluang Target</td>
                        <td style="padding: 8px 0; color: #475569; font-weight: 600;">{{ $peluangTerpilih }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-weight: 600;">Waktu Pengisian</td>
                        <td style="padding: 8px 0; color: #0f172a; font-weight: 700;">{{ $tglPengisian }}</td>
                    </tr>
                </table>
            </div>

            {{-- Tombol Edit Asesmen --}}
            <div style="text-align: center; margin: 26px 0 24px; padding: 20px; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 10px;">
                <p style="margin: 0 0 12px; font-size: 13.5px; font-weight: 700; color: #1e293b;">
                    Ada pilihan minat atau keahlian yang ingin Anda ubah?
                </p>
                <a href="{{ url('/assesmen?nim=' . $mahasiswa->nim) }}" 
                    style="display: inline-block; background: #081F5C; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 700; padding: 11px 26px; border-radius: 8px; box-shadow: 0 3px 10px rgba(8, 31, 92, 0.2);">
                    ✏️ Edit / Perbarui Jawaban Asesmen
                </a>
                <p style="margin: 10px 0 0; font-size: 11.5px; color: #64748b;">
                    *Pembaruan jawaban dapat dilakukan secara mandiri selama periode asesmen masih berstatus <strong>Buka/Aktif</strong>.
                </p>
            </div>

            <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin: 0;">
                Semoga sukses dan terus kembangkan bakat serta keahlian Anda di Politeknik Negeri Tanah Laut!
            </p>
        </div>

        {{-- Footer --}}
        <div class="email-footer">
            &copy; {{ date('Y') }} Program Studi Teknologi Informasi — Politeknik Negeri Tanah Laut.<br>
            Email otomatis ini dikirim oleh Sistem Rekomendasi Lomba (KOMPETIQ). Mohon tidak membalas email ini.
        </div>
    </div>

</body>
</html>
