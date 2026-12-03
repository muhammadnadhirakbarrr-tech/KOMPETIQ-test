<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Asesmen;
use App\Models\Minat;
use App\Models\Lomba;
use App\Models\CabangLomba;
use App\Models\Rekomendasi;
use App\Services\TpkCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekomendasiController extends Controller
{
    public function __construct(private readonly TpkCalculatorService $tpkService)
    {
    }

    public function index(Request $request)
    {
        // 1. Data Filter
        $periodeTerpilih  = $request->get('periode', '2025/2026');
        $angkatanTerpilih = $request->get('angkatan', 'Semua Angkatan');
        $bidangTerpilih   = $request->get('bidang', 'Semua Bidang');

        // Query Mahasiswa berdasarkan filter Angkatan
        $mhsQuery = Mahasiswa::query();
        if ($angkatanTerpilih !== 'Semua Angkatan') {
            $prefix = substr($angkatanTerpilih, -2);
            $mhsQuery->where('nim', 'like', $prefix . '%');
        }
        $filteredMhsIds = $mhsQuery->pluck('id_Mahasiswa')->toArray();
        $totalMhs = count($filteredMhsIds);

        // Query Asesmen
        $asesmenQuery = Asesmen::whereIn('id_mahasiswa', $filteredMhsIds);
        if ($bidangTerpilih !== 'Semua Bidang' && $bidangTerpilih !== 'Semua Kategori') {
            $minatNames = Minat::where('kategori', $bidangTerpilih)->pluck('nama')->toArray();
            if (!empty($minatNames)) {
                $asesmenQuery->whereIn('minat_terpilih', $minatNames);
            } else {
                $asesmenQuery->where('minat_terpilih', 'like', '%' . $bidangTerpilih . '%');
            }
        }
        $asesmenList = $asesmenQuery->get();
        $sudahAsesmen = $asesmenList->pluck('id_mahasiswa')->unique()->count();
        $belumAsesmen = max(0, $totalMhs - $sudahAsesmen);
        $persenSudah  = $totalMhs > 0 ? (int) round(($sudahAsesmen / $totalMhs) * 100) : 0;
        $persenBelum  = 100 - $persenSudah;

        $stats = [
            'mahasiswa_aktif' => $totalMhs,
            'sudah_asesmen'   => $sudahAsesmen,
            'belum_asesmen'   => $belumAsesmen,
            'persen_sudah'    => $persenSudah,
            'persen_belum'    => $persenBelum,
            'trend_mhs'       => '↑ ' . $sudahAsesmen . ' mahasiswa terdata pada periode ini',
        ];

        // 3. Minat Mahasiswa Berdasarkan Bidang (Dinamis dari Tabel Asesmen)
        $minatMap = [];
        foreach ($asesmenList as $as) {
            if ($as->minat_terpilih) {
                $m = trim($as->minat_terpilih);
                $minatMap[$m] = ($minatMap[$m] ?? 0) + 1;
            }
        }
        arsort($minatMap);

        $semuaMinatBidang = [];
        $no = 1;
        $maxMinatCount = !empty($minatMap) ? max(array_values($minatMap)) : 1;
        foreach ($minatMap as $namaMinat => $totalMhsMinat) {
            $pct = $sudahAsesmen > 0 ? round(($totalMhsMinat / $sudahAsesmen) * 100, 1) : 0;
            $barWidth = round(($totalMhsMinat / $maxMinatCount) * 85) + 10;
            $semuaMinatBidang[] = [
                'no'        => $no++,
                'nama'      => $namaMinat,
                'persen'    => $pct,
                'jumlah'    => $totalMhsMinat,
                'bar_width' => $barWidth,
            ];
        }
        $minatBidang = array_slice($semuaMinatBidang, 0, 5);

        // 4. Skill & Kemampuan Teknis
        $skillFreq = [];
        foreach ($asesmenList as $as) {
            $parts = [];
            if (!empty($as->skill_utama)) {
                $parts = array_merge($parts, explode(',', $as->skill_utama));
            }
            if (!empty($as->skill_tambahan)) {
                $parts = array_merge($parts, explode(',', $as->skill_tambahan));
            }
            foreach ($parts as $p) {
                $p = trim($p);
                if (!empty($p)) {
                    $skillFreq[$p] = ($skillFreq[$p] ?? 0) + 1;
                }
            }
        }
        arsort($skillFreq);

        $semuaTopSkills = [];
        $noSkill = 1;
        foreach ($skillFreq as $namaSkill => $totalMhsSkill) {
            $sLower = strtolower($namaSkill);
            if (str_contains($sLower, 'desain') || str_contains($sLower, 'ui/ux') || str_contains($sLower, 'figma') || str_contains($sLower, 'video') || str_contains($sLower, 'fotografi') || str_contains($sLower, 'animasi') || str_contains($sLower, 'canva') || str_contains($sLower, 'photoshop')) {
                $kategori = 'Desain & Media';
                $badge = 'badge-desain';
            } elseif (str_contains($sLower, 'data') || str_contains($sLower, 'bi') || str_contains($sLower, 'excel') || str_contains($sLower, 'analisis') || str_contains($sLower, 'machine learning') || str_contains($sLower, 'ai')) {
                $kategori = 'Data & Analitika';
                $badge = 'badge-analitis';
            } elseif (str_contains($sLower, 'public speaking') || str_contains($sLower, 'presentasi') || str_contains($sLower, 'debat') || str_contains($sLower, 'copywriting') || str_contains($sLower, 'karya tulis') || str_contains($sLower, 'penulisan')) {
                $kategori = 'Komunikasi & Riset';
                $badge = 'badge-analitis';
            } else {
                $kategori = 'Keahlian Teknis';
                $badge = 'badge-teknis';
            }

            $semuaTopSkills[] = [
                'no'        => $noSkill++,
                'nama'      => $namaSkill,
                'mahasiswa' => $totalMhsSkill,
                'kategori'  => $kategori,
                'badge'     => $badge,
            ];
        }

        $topSkills = array_slice($semuaTopSkills, 0, 5);

        // 6. Rekomendasi Lomba (Dinamis dari Tabel Lomba & Tabel Rekomendasi)
        $lombasFromDb = Lomba::all();
        $rekomendasiLomba = [];
        foreach ($lombasFromDb as $idx => $lmb) {
            $tingkatBadge = 'badge-tingkat-nasional';
            if ($lmb->tingkat === 'Regional') $tingkatBadge = 'badge-tingkat-regional';
            elseif ($lmb->tingkat === 'Provinsi') $tingkatBadge = 'badge-tingkat-provinsi';

            $kandidatCount = Rekomendasi::where('id_lomba', $lmb->id_lomba)->count();
            if ($kandidatCount === 0) {
                $kandidatCount = min($lmb->kuota_peserta * 2, 10);
            }

            $totalCabang = CabangLomba::where('id_lomba', $lmb->id_lomba)->count();

            $rekomendasiLomba[] = [
                'no'            => $idx + 1,
                'id_lomba'      => $lmb->id_lomba,
                'nama'          => $lmb->nama,
                'penyelenggara' => $lmb->penyelenggara,
                'bidang_fokus'  => $lmb->jenis_lomba ?? 'Teknologi Informasi',
                'tingkat'       => $lmb->tingkat,
                'tingkat_badge' => $tingkatBadge,
                'kandidat'      => $kandidatCount,
                'total_cabang'  => $totalCabang,
            ];
        }

        // Sample data kandidat untuk modal "Lihat Kandidat" (Menggunakan Skor Real-time TPK AHP & SAW)
        $tpkData = $this->tpkService->buildSawData($this->tpkService->getActiveWeights());
        $tpkById = $tpkData['by_id'];

        $topRecs = Rekomendasi::with(['mahasiswa.asesmen'])->get();
        $sampleKandidat = [];
        foreach ($topRecs as $rec) {
            $m = $rec->mahasiswa;
            if (!$m) continue;
            $as = $m->asesmen->first();
            $skills = [];
            if ($as && $as->skill_utama) $skills[] = $as->skill_utama;
            if ($as && $as->skill_tambahan) $skills[] = $as->skill_tambahan;

            $tpkItem = $tpkById[$m->id_Mahasiswa] ?? null;
            $realSkor = $tpkItem ? $tpkItem['skor_100'] : ($rec->skor ? (float)$rec->skor : 0.0);
            $statusLabel = $realSkor >= 85 ? 'Sangat Sesuai' : ($realSkor >= 70 ? 'Sesuai' : 'Cukup Sesuai');

            $sampleKandidat[] = [
                'nama'   => $m->nama,
                'nim'    => $m->nim,
                'skor'   => number_format($realSkor, 1),
                'raw_v'  => $realSkor,
                'rank'   => $tpkItem['rank'] ?? '-',
                'skill'  => !empty($skills) ? implode(', ', $skills) : 'Keahlian Teknis Terverifikasi',
                'status' => $statusLabel,
            ];
        }

        usort($sampleKandidat, fn($a, $b) => $b['raw_v'] <=> $a['raw_v']);
        $sampleKandidat = array_slice($sampleKandidat, 0, 5);

        // Tanggal dan waktu dinamis sesuai zona waktu lokal nyata (WITA / UTC+8)
        Carbon::setLocale('id');
        $now = Carbon::now('Asia/Makassar');
        $currentDate = $now->translatedFormat('l, d F Y');


        // Kategori Minat dinamis dari database (Kelola Minat)
        $kategoriList = Minat::distinct()->whereNotNull('kategori')->orderBy('kategori')->pluck('kategori')->toArray();

        return view('admin.rekomendasi', compact(
            'periodeTerpilih',
            'angkatanTerpilih',
            'bidangTerpilih',
            'kategoriList',
            'stats',
            'minatBidang',
            'semuaMinatBidang',
            'topSkills',
            'semuaTopSkills',
            'rekomendasiLomba',
            'sampleKandidat',
            'currentDate',

        ));
    }

    public function kandidatLomba($id, Request $request)
    {
        Carbon::setLocale('id');

        // 1. Ambil data lomba riil dari database (fallback ke lomba pertama)
        $lomba = Lomba::with('cabang.minat')->find($id);
        if (!$lomba) {
            $lomba = Lomba::with('cabang.minat')->first();
        }

        if (!$lomba) {
            $lomba = (object) [
                'id_lomba'        => 1,
                'nama'            => 'GEMASTIK XIX 2026',
                'tingkat'         => 'Nasional',
                'deskripsi'       => 'Pagelaran Mahasiswa Nasional Bidang Teknologi Informasi dan Komunikasi yang diselenggarakan oleh Puspresnas / Balai Pengembangan Talenta Indonesia.',
                'penyelenggara'   => 'Puspresnas / BPTI Kemendikbud',
                'kuota_peserta'   => 15,
                'tanggal_mulai'   => '2026-08-01',
                'tanggal_selesai' => '2026-08-14',
                'jenis_lomba'     => 'Akademik',
            ];
        }

        // Ambil semua daftar lomba terdaftar untuk dropdown "Ganti Lomba"
        $allLomba = Lomba::orderBy('id_lomba')->get();

        // Ambil cabang / bidang lomba yang terdaftar untuk lomba ini
        $cabangLombaList = CabangLomba::with('minat')
            ->where('id_lomba', $lomba->id_lomba)
            ->orderBy('id_cabang')
            ->get();

        // Tangkap parameter filter dari Request
        $cabangTerpilih = $request->get('cabang', 'Semua');
        $searchKeyword  = $request->get('search', '');
        $filterAngkatan = $request->get('angkatan', 'Semua Angkatan');
        $filterMinat    = $request->get('minat', 'Semua Minat');
        $filterStatus   = $request->get('status', 'Semua Status');

        $selectedCabang = null;
        $targetMinatNama = null;

        if ($cabangTerpilih !== 'Semua') {
            $selectedCabang = $cabangLombaList->firstWhere('id_cabang', (int) $cabangTerpilih);
            if ($selectedCabang && $selectedCabang->minat) {
                $targetMinatNama = $selectedCabang->minat->nama;
            }
        }

        // Tanggal deadline format ramah
        $deadlineText = $lomba->tanggal_selesai
            ? Carbon::parse($lomba->tanggal_selesai)->translatedFormat('d F Y')
            : '14 Agustus 2026';

        // 2. Ambil ID mahasiswa yang sudah direkomendasikan untuk lomba ini dari tabel rekomendasi
        $rekomendasiMhsIds = Rekomendasi::where('id_lomba', $lomba->id_lomba)
            ->pluck('id_mahasiswa')
            ->toArray();

        // 3. Ambil skor real-time TPK (AHP & SAW) sesuai filter cabang/minat yang aktif agar ranking berurutan
        $effectiveMinatFilter = $targetMinatNama ?: ($filterMinat !== 'Semua Minat' ? $filterMinat : 'Semua');
        $tpkData = $this->tpkService->buildSawData($this->tpkService->getActiveWeights(), 'Semua', $effectiveMinatFilter);
        $tpkById = $tpkData['by_id'];

        $rawMahasiswa = Mahasiswa::with('asesmen')->get();

        $kandidatList = [];
        $colorPalette = ['avatar-navy', 'avatar-emerald', 'avatar-indigo', 'avatar-purple', 'avatar-amber', 'avatar-teal', 'avatar-crimson', 'avatar-rose'];
        $colorIdx = 0;

        foreach ($rawMahasiswa as $mhs) {
            $nim = trim($mhs->nim);

            // Inisial nama (maksimal 2 karakter huruf kapital)
            $words = array_values(array_filter(explode(' ', trim($mhs->nama))));
            $inisial = '';
            if (count($words) >= 2) {
                $inisial = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
            } elseif (count($words) === 1) {
                $inisial = strtoupper(substr($words[0], 0, 2));
            } else {
                $inisial = 'MH';
            }

            // Angkatan deteksi dari NIM
            if (str_starts_with($nim, '26')) {
                $angkatan = 'Angkatan 2026';
            } elseif (str_starts_with($nim, '25')) {
                $angkatan = 'Angkatan 2025';
            } elseif (str_starts_with($nim, '22')) {
                $angkatan = 'Angkatan 2022';
            } else {
                $prefix = substr($nim, 0, 2);
                $angkatan = is_numeric($prefix) ? 'Angkatan 20' . $prefix : 'Angkatan 2025';
            }

            // Data Asesmen Mahasiswa
            $asesmen = $mhs->asesmen->first();
            $terpilih = in_array($mhs->id_Mahasiswa, $rekomendasiMhsIds);
            $tpkItem = $tpkById[$mhs->id_Mahasiswa] ?? null;

            if ($asesmen) {
                $minat = $asesmen->minat_terpilih ?? 'Teknologi Informasi & Pemrograman';
                $skillParts = [];
                if (!empty($asesmen->skill_utama)) {
                    $skillParts = array_merge($skillParts, explode(',', $asesmen->skill_utama));
                }
                if (!empty($asesmen->skill_tambahan)) {
                    $skillParts = array_merge($skillParts, explode(',', $asesmen->skill_tambahan));
                }
                $skills = array_values(array_filter(array_map('trim', $skillParts)));
                if (empty($skills)) {
                    $skills = ['Pemrograman Teknis', 'Analisis Data'];
                }

                $tglAsesmen = $asesmen->tgl_selesai
                    ? Carbon::parse($asesmen->tgl_selesai)->translatedFormat('d M Y')
                    : '11 Okt 2026';

                $skor = $tpkItem ? $tpkItem['skor_100'] : 0.0;
                $tpkRank = $tpkItem['rank'] ?? '-';

                if ($terpilih) {
                    $kesiapan = 'Siap Didelegasikan';
                    $catatan = "Kompetensi mahasiswa relevan dengan lomba {$lomba->nama} (Skor TPK: {$skor}).";
                } else {
                    $kesiapan = 'Kandidat Potensial';
                    $catatan = "Telah menyelesaikan asesmen minat & skill (Skor TPK: {$skor}).";
                }
            } else {
                $minat = 'Belum Memilih';
                $skills = ['Belum Mengisi Asesmen'];
                $tglAsesmen = '-';
                $kesiapan = 'Belum Asesmen';
                $catatan = 'Belum mengisi instrumen asesmen minat dan keahlian mahasiswa.';
                $skor = 0.0;
                $tpkRank = '-';
            }

            $avatarColor = $colorPalette[$colorIdx % count($colorPalette)];
            $colorIdx++;

            // Cek apakah mahasiswa cocok dengan target cabang yang dipilih
            $cocokCabang = false;
            if ($targetMinatNama) {
                $mNama = strtolower(trim($minat));
                $tNama = strtolower(trim($targetMinatNama));
                if ($mNama === $tNama || str_contains($mNama, $tNama) || str_contains($tNama, $mNama)) {
                    $cocokCabang = true;
                }
            }

            // Jika cabang dipilih dan memiliki pemetaan minat, tampilkan hanya kandidat yang sesuai
            if ($selectedCabang && $targetMinatNama && !$cocokCabang) {
                continue;
            }

            $kandidatList[] = [
                'id'            => $mhs->id_Mahasiswa,
                'nama'          => $mhs->nama,
                'nim'           => $mhs->nim,
                'email'         => $mhs->email ?? (strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $words[0] ?? 'mhs')) . '@mhs.politala.ac.id'),
                'inisial'       => $inisial,
                'avatar_color'  => $avatarColor,
                'angkatan'      => $angkatan,
                'minat'         => $minat,
                'primary_minat' => $minat,
                'skills'        => $skills,
                'kesiapan'      => $kesiapan,
                'tgl_asesmen'   => $tglAsesmen,
                'catatan'       => $catatan,
                'skor'          => $skor,
                'tpk_rank'      => $tpkRank,
                'terpilih'      => $terpilih,
                'cocok_cabang'  => $cocokCabang,
            ];
        }

        // Urutkan kandidat: 
        // 1. Terpilih paling atas
        // 2. Mahasiswa yang sudah asesmen di atas yang belum
        // 3. Skor TPK tertinggi
        // 4. NIM (selaras dengan pengurutan di Sistem TPK agar ranking tetap berurutan)
        usort($kandidatList, function ($a, $b) {
            if ($a['terpilih'] !== $b['terpilih']) {
                return $b['terpilih'] <=> $a['terpilih'];
            }
            $aHasMinat = ($a['minat'] !== 'Belum Memilih');
            $bHasMinat = ($b['minat'] !== 'Belum Memilih');
            if ($aHasMinat !== $bHasMinat) {
                return $bHasMinat <=> $aHasMinat;
            }
            if ($a['skor'] !== $b['skor']) {
                return $b['skor'] <=> $a['skor'];
            }
            return strcmp((string) $a['nim'], (string) $b['nim']);
        });

        // Opsi-opsi filter untuk dropdown
        $angkatanOptions = collect($kandidatList)->pluck('angkatan')->unique()->sortDesc()->values()->toArray();
        $minatOptions = collect($kandidatList)->pluck('minat')->reject(fn($m) => $m === 'Belum Memilih')->unique()->sort()->values()->toArray();

        $filteredKandidat = collect($kandidatList);

        if ($filterAngkatan && $filterAngkatan !== 'Semua Angkatan') {
            $filteredKandidat = $filteredKandidat->where('angkatan', $filterAngkatan);
        }

        if ($filterMinat && $filterMinat !== 'Semua Minat') {
            $filteredKandidat = $filteredKandidat->filter(function ($item) use ($filterMinat) {
                return str_contains($item['minat'], $filterMinat);
            });
        }

        if ($filterStatus && $filterStatus !== 'Semua Status') {
            $isTerpilih = ($filterStatus === 'Terpilih');
            $filteredKandidat = $filteredKandidat->where('terpilih', $isTerpilih);
        }

        if (!empty($searchKeyword)) {
            $keyword = strtolower(trim($searchKeyword));
            $filteredKandidat = $filteredKandidat->filter(function ($item) use ($keyword) {
                return str_contains(strtolower($item['nama']), $keyword)
                    || str_contains(strtolower($item['nim']), $keyword)
                    || str_contains(strtolower($item['minat']), $keyword)
                    || str_contains(strtolower(implode(' ', $item['skills'])), $keyword);
            });
        }

        // Statistik Ringkasan KPI
        $totalKandidat = count($kandidatList);
        $kuotaLomba    = $selectedCabang ? (int) $selectedCabang->kuota : (int) ($lomba->kuota_peserta ?? 15);
        $terpilihCount = collect($kandidatList)->where('terpilih', true)->count();
        $sisaKuota     = max(0, $kuotaLomba - $terpilihCount);

        return view('admin.rekomendasi_kandidat', compact(
            'lomba',
            'allLomba',
            'cabangLombaList',
            'cabangTerpilih',
            'selectedCabang',
            'targetMinatNama',
            'deadlineText',
            'totalKandidat',
            'kuotaLomba',
            'terpilihCount',
            'sisaKuota',
            'angkatanOptions',
            'filterAngkatan',
            'minatOptions',
            'filterMinat',
            'filterStatus',
            'searchKeyword',
            'filteredKandidat'
        ));
    }
}