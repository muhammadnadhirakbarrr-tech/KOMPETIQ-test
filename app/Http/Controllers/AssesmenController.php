<?php

namespace App\Http\Controllers;

use App\Models\Minat;
use App\Models\Skill;
use App\Models\Mahasiswa;
use App\Models\Asesmen;
use App\Models\PeriodeAsesmen;
use App\Models\Peluang;
use App\Mail\NotifikasiAsesmenMahasiswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AssesmenController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        // Cek periode asesmen yang sedang aktif
        $periodeAktif = PeriodeAsesmen::where('status', 'Aktif')->first();
        $isPeriodeTutup = !$periodeAktif;

        // Jika periode aktif tapi sudah melewati tanggal berakhir
        if ($periodeAktif && Carbon::parse($periodeAktif->tgl_berakhir)->endOfDay()->isPast()) {
            $isPeriodeTutup = true;
        }

        // Cek apakah ada parameter NIM untuk mode edit / pembaruan asesmen
        $existingMhs = null;
        $existingAsesmen = null;
        if ($request->filled('nim')) {
            $existingMhs = Mahasiswa::with('asesmen')->where('nim', trim($request->nim))->first();
            if ($existingMhs) {
                $existingAsesmen = $existingMhs->asesmen->last();
            }
        }

        // 1. Ambil Minat beserta Skill-nya dari Database
        $minatsFromDb = Minat::with('skills')->get();
        $bidangMinat = [];
        $minatSkillMap = [];

        $iconMap = [
            'Web Frontend Development'                                             => 'bi-browser-chrome',
            'Web Backend & Cloud Development'                                      => 'bi-cloud',
            'Mobile App Development (Android/iOS)'                                 => 'bi-phone',
            'UI/UX & Product Design'                                               => 'bi-bezier2',
            'Desain Grafis & Ilustrasi (Poster / Branding)'                        => 'bi-palette',
            'Videografi, Video Editing & Animasi'                                  => 'bi-camera-video',
            'Fotografi & Jurnalistik Konten'                                       => 'bi-camera',
            'Content Creator & Media Sosial (Reels/TikTok)'                        => 'bi-megaphone',
            'Competitive Programming & Algoritma (ICPC / LeetCode)'                => 'bi-code-slash',
            'Artificial Intelligence & Machine Learning'                           => 'bi-cpu',
            'Data Science & Data Analytics (Data Mining)'                          => 'bi-bar-chart-line',
            'Cyber Security (Hacking & CTF)'                                       => 'bi-shield-check',
            'Jaringan Komputer & System Admin'                                     => 'bi-diagram-3',
            'Internet of Things (IoT) & Smart Device'                              => 'bi-wifi',
            'Robotika, Drone & Otomasi Cerdas (KRI)'                              => 'bi-robot',
            'DevOps & MLOps Infrastructure'                                        => 'bi-gear-wide-connected',
            'Game Development & Design'                                            => 'bi-controller',
            'ICT Business Plan & Product Management'                               => 'bi-briefcase',
            'Kewirausahaan & Digital Business (Jualan, E-Commerce, Toko Online & Jasa)' => 'bi-shop',
            'Karya Tulis Ilmiah & PKM Riset'                                       => 'bi-file-earmark-text',
            'Debat & Bahasa Asing (English Debate / Speech / NUDC)'                => 'bi-chat-quote',
            'Public Speaking (MC, Moderator, Presenter)'                           => 'bi-mic',
            'Seni Peran, Monolog & Stand Up Comedy'                                => 'bi-emoji-smile',
            'Seni Musik & Menyanyi (Solo/Vocal Group)'                             => 'bi-music-note-beamed',
            'Seni Tari (Tradisional & Modern)'                                     => 'bi-person-walking',
            'Sastra (Baca/Cipta Puisi & Cerpen)'                                   => 'bi-book',
            'Keagamaan, MTQ & Seni Habsyi (Tilawah, Tartil, Syarhil, Habsyi & Dakwah)' => 'bi-journal-bookmark',
            'E-Sport (Mobile Legends, PUBG, Valorant)'                             => 'bi-joystick',
            'Olahraga Otak & Bridge (Bridge / Catur Lanjutan)'                     => 'bi-puzzle',
            'Olahraga & Atletik (Futsal, Badminton, Basket, dll)'                 => 'bi-trophy',
        ];

        foreach ($minatsFromDb as $m) {
            $bidangMinat[] = [
                'nama' => $m->nama,
                'icon' => $iconMap[$m->nama] ?? 'bi-star',
            ];
            // Petakan skill per minat untuk modal pemilih skill
            $minatSkillMap[$m->nama] = $m->skills->pluck('nama')->toArray();
        }

        // 2. Opsi Peluang / Opportunity (Karakteristik & Minat Pengembangan dari database)
        $opportunities = Peluang::orderBy('id_peluang', 'asc')->pluck('nama')->toArray();
        if (empty($opportunities)) {
            $opportunities = [
                'Lomba & Hackathon (GEMASTIK, KMIPN, PORSENI, PKM, MTQ, ITC)',
                'PILMAPRES (Mahasiswa Berprestasi Nasional)',
                'Pendanaan Usaha, Startup & HIPMI (P2MW/KMI/Expo/PKM/PIM/HTI PT)',
                'Pemuda Pelopor & Ajang Kependudukan (Dispora Tala/Kalsel/Kemendikbud)',
                'Nanang Galuh/Duta Wisata (Pariwisata & Kalsel) & Duta Kampus',
                'Volunteer, Relawan Sosial & Forum Pemuda (Youth Exchange/Ekspedisi)',
                'Beasiswa Dalam & Luar Negeri',
                'Bootcamp/Pelatihan Sertifikasi Industri',
                'Magang/MSIB/Program Industri',
                'Belum tahu, ingin diarahkan',
            ];
        }

        return view('assesmen.index', compact(
            'periodeAktif',
            'isPeriodeTutup',
            'bidangMinat',
            'minatSkillMap',
            'opportunities',
            'existingMhs',
            'existingAsesmen'
        ));
    }

    public function store(Request $request)
    {
        // Validasi ketersediaan periode asesmen aktif
        $periodeAktif = PeriodeAsesmen::where('status', 'Aktif')->first();
        if (!$periodeAktif || Carbon::parse($periodeAktif->tgl_berakhir)->endOfDay()->isPast()) {
            return redirect()->route('assesmen')->with('error', 'Mohon maaf, periode asesmen minat dan bakat saat ini sedang ditutup. Pengisian instrumen tidak dapat diproses.');
        }

        $request->validate([
            'nim'  => 'required|exists:mahasiswa,nim',
            'nama' => 'required',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.exists'    => 'NIM tidak terdaftar di pangkalan data mahasiswa Program Studi TI. Pengisian hanya diperbolehkan untuk mahasiswa aktif yang terdaftar.',
            'nama.required' => 'Nama lengkap wajib terisi otomatis dari NIM yang terdaftar.',
        ]);

        // 1. Ambil data Mahasiswa yang sudah terdaftar resmi
        $mahasiswa = Mahasiswa::where('nim', trim($request->nim))->firstOrFail();

        // 2. Catat riwayat Asesmen beserta pilihan minat, skill & peluang terpilih ke tabel asesmen
        $minatTerpilih = $request->prioritas ?? (is_array($request->minat) ? ($request->minat[0] ?? null) : $request->minat);

        $selectedSkills = $request->skills ?? [];
        if (is_string($selectedSkills)) {
            $selectedSkills = array_filter(array_map('trim', explode(',', $selectedSkills)));
        }

        // Pastikan skill_utama mengacu pada skill milik minat prioritas jika tersedia
        $prioritySkillNames = [];
        if ($minatTerpilih) {
            $minatModel = Minat::with('skills')->where('nama', $minatTerpilih)->first();
            if ($minatModel) {
                $prioritySkillNames = $minatModel->skills->pluck('nama')->toArray();
            }
        }

        $skillUtama = $request->skill_utama ?: ($selectedSkills[0] ?? null);
        if (!empty($selectedSkills) && !empty($prioritySkillNames)) {
            foreach ($selectedSkills as $sk) {
                if (in_array($sk, $prioritySkillNames)) {
                    $skillUtama = $sk;
                    break;
                }
            }
        }

        $remainingSkills = array_values(array_filter($selectedSkills, fn($sk) => $sk !== $skillUtama));
        $skillTambahan = !empty($remainingSkills)
            ? implode(', ', $remainingSkills)
            : ($request->skill_tambahan ?: null);

        // Simpan pilihan Program yang Diminati (Peluang)
        $selectedOpportunities = $request->opportunity ?? [];
        if (is_string($selectedOpportunities)) {
            $selectedOpportunities = array_filter(array_map('trim', explode(',', $selectedOpportunities)));
        }
        $peluangTerpilih = !empty($selectedOpportunities) ? implode(', ', $selectedOpportunities) : null;

        // 2. Simpan atau perbarui riwayat Asesmen
        $isUpdate = Asesmen::where('id_mahasiswa', $mahasiswa->id_Mahasiswa)->exists();

        Asesmen::updateOrCreate(
            ['id_mahasiswa' => $mahasiswa->id_Mahasiswa],
            [
                'minat_terpilih'   => $minatTerpilih,
                'skill_utama'      => $skillUtama,
                'skill_tambahan'   => $skillTambahan,
                'peluang_terpilih' => $peluangTerpilih,
                'tgl_mulai'        => now()->toDateString(),
                'tgl_selesai'      => now()->toDateString(),
            ]
        );

        // Kirim email notifikasi konfirmasi ke mahasiswa
        if (!empty($mahasiswa->email)) {
            try {
                Mail::to($mahasiswa->email)->send(
                    new NotifikasiAsesmenMahasiswa(
                        mahasiswa: $mahasiswa,
                        minatTerpilih: $minatTerpilih,
                        skillUtama: $skillUtama,
                        skillTambahan: $skillTambahan,
                        peluangTerpilih: $peluangTerpilih
                    )
                );
            } catch (\Exception $e) {
                Log::error('Gagal mengirim email notifikasi asesmen ke ' . $mahasiswa->email . ': ' . $e->getMessage());
            }
        }

        $pesanSukses = $isUpdate
            ? "Terima kasih, {$request->nama}! Jawaban asesmen minat dan bakat Anda berhasil diperbarui."
            : "Terima kasih, {$request->nama}! Formulir asesmen minat dan bakat Anda berhasil terkirim dan tersimpan ke sistem.";

        return redirect()->route('assesmen')->with('success', $pesanSukses);
    }

    /**
     * Cek data mahasiswa berdasarkan NIM untuk pengisian otomatis di formulir asesmen
     */
    public function cekNim(Request $request)
    {
        $nim = trim($request->get('nim', ''));
        if (empty($nim)) {
            return response()->json([
                'success' => false,
                'message' => 'NIM tidak boleh kosong.',
            ]);
        }

        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if ($mahasiswa) {
            return response()->json([
                'success' => true,
                'nama'    => $mahasiswa->nama,
                'nim'     => $mahasiswa->nim,
                'email'   => $mahasiswa->email,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Mahasiswa dengan NIM tersebut tidak ditemukan.',
        ]);
    }
}