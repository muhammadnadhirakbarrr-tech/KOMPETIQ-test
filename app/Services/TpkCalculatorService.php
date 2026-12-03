<?php

namespace App\Services;

use App\Models\AspekAsesmen;
use App\Models\Mahasiswa;
use App\Models\Minat;
use App\Models\Peluang;
use App\Models\Rekomendasi;
use Illuminate\Support\Facades\DB;

class TpkCalculatorService
{
    public const DEFAULT_MINAT_VS_SKILL = 3.0;
    public const DEFAULT_MINAT_VS_PELUANG = 5.0;
    public const DEFAULT_SKILL_VS_PELUANG = 2.0;
    public const RANDOM_INDEX_N3 = 0.58;

    /**
     * Hitung matriks perbandingan berpasangan, normalisasi, Eigen Vector, dan Consistency Ratio (AHP)
     */
    public function calculateAhp(float $mVsS, float $mVsP, float $sVsP): array
    {
        $pairwise = [
            [1.0, $mVsS, $mVsP],
            [1.0 / $mVsS, 1.0, $sVsP],
            [1.0 / $mVsP, 1.0 / $sVsP, 1.0],
        ];

        $colSums = [0.0, 0.0, 0.0];
        for ($col = 0; $col < 3; $col++) {
            for ($row = 0; $row < 3; $row++) {
                $colSums[$col] += $pairwise[$row][$col];
            }
        }

        $normalized = [];
        $weights = [];
        for ($row = 0; $row < 3; $row++) {
            $rowSum = 0.0;
            for ($col = 0; $col < 3; $col++) {
                $normVal = $colSums[$col] > 0 ? $pairwise[$row][$col] / $colSums[$col] : 0.0;
                $normalized[$row][$col] = $normVal;
                $rowSum += $normVal;
            }
            $weights[$row] = $rowSum / 3.0;
        }

        $consistencyRows = [];
        $lambdaSum = 0.0;
        for ($row = 0; $row < 3; $row++) {
            $weightedRow = [];
            $rowTotal = 0.0;
            for ($col = 0; $col < 3; $col++) {
                $val = $pairwise[$row][$col] * $weights[$col];
                $weightedRow[$col] = $val;
                $rowTotal += $val;
            }
            $ratio = $weights[$row] > 0 ? $rowTotal / $weights[$row] : 0.0;
            $consistencyRows[$row] = [
                'cells' => $weightedRow,
                'sum'   => $rowTotal,
                'ratio' => $ratio,
            ];
            $lambdaSum += $ratio;
        }

        $lambdaMax = $lambdaSum / 3.0;
        $ci = ($lambdaMax - 3.0) / 2.0;
        $cr = $ci / self::RANDOM_INDEX_N3;

        return [
            'criteria'         => ['Minat', 'Skill', 'Program'],
            'pairwise'         => $pairwise,
            'col_sums'         => $colSums,
            'normalized'       => $normalized,
            'weights'          => $weights,
            'consistency_rows' => $consistencyRows,
            'lambda_max'       => $lambdaMax,
            'ci'               => $ci,
            'ri'               => self::RANDOM_INDEX_N3,
            'cr'               => $cr,
            'is_consistent'    => $cr <= 0.10,
        ];
    }

    /**
     * Ambil bobot aktif AHP dari tabel aspek_asesmen (dalam bentuk desimal 0..1)
     */
    public function getActiveWeights(): array
    {
        $aspeks = AspekAsesmen::pluck('bobot_default', 'tipe_aspek');

        $wMinat   = isset($aspeks['Minat']) ? (float) $aspeks['Minat'] : 64.79;
        $wSkill   = isset($aspeks['Skill']) ? (float) $aspeks['Skill'] : 22.99;
        $wPeluang = isset($aspeks['Opportunity']) ? (float) $aspeks['Opportunity'] : 12.22;

        $total = $wMinat + $wSkill + $wPeluang;
        if ($total <= 0) {
            return [0.6479, 0.2299, 0.1222];
        }

        return [
            $wMinat / $total,
            $wSkill / $total,
            $wPeluang / $total,
        ];
    }

    /**
     * Susun Matriks Keputusan (X), Normalisasi (R), dan Ranking Preferensi (V) menggunakan SAW
     */
    public function buildSawData(
        array $weights,
        string $filterKategori = 'Semua',
        string $filterMinat = 'Semua',
        string $search = ''
    ): array {
        $minatMap = Minat::all()->keyBy('nama');
        $skillMap = DB::table('skill')
            ->select('nama', DB::raw('MAX(skor) as skor'))
            ->groupBy('nama')
            ->pluck('skor', 'nama');
        $peluangMap = Peluang::pluck('skor', 'nama');

        $query = Mahasiswa::has('asesmen')->with('asesmen')->orderBy('nim', 'asc');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $mahasiswas = $query->get();
        $alternatives = [];

        foreach ($mahasiswas as $mhs) {
            $asesmen = $mhs->asesmen->last();
            if (!$asesmen) {
                continue;
            }

            $minatNama  = trim((string) ($asesmen->minat_terpilih ?? ''));
            $skillUtama = trim((string) ($asesmen->skill_utama ?? ''));
            $peluangRaw = trim((string) ($asesmen->peluang_terpilih ?? ''));

            $minatRecord = $minatMap->get($minatNama);
            $kategori    = $minatRecord->kategori ?? 'Lainnya';

            if ($filterKategori !== 'Semua' && $kategori !== $filterKategori) {
                continue;
            }
            if ($filterMinat !== 'Semua' && $minatNama !== $filterMinat) {
                continue;
            }

            $c1 = $minatRecord ? (int) $minatRecord->skor : 1;
            $c2 = $skillUtama !== '' && isset($skillMap[$skillUtama]) ? (int) $skillMap[$skillUtama] : 1;

            $c3 = 1;
            $peluangLabel = $peluangRaw !== '' ? $peluangRaw : 'Belum Memilih';
            if ($peluangRaw !== '') {
                $matchedScores = [];
                foreach ($peluangMap as $pName => $pSkor) {
                    if (str_contains($peluangRaw, $pName)) {
                        $matchedScores[] = (int) $pSkor;
                    }
                }
                if (!empty($matchedScores)) {
                    $c3 = max($matchedScores);
                }
            }

            $alternatives[] = [
                'id_mahasiswa' => $mhs->id_Mahasiswa,
                'nim'          => $mhs->nim,
                'nama'         => $mhs->nama,
                'kategori'     => $kategori,
                'minat_nama'   => $minatNama ?: '-',
                'skill_nama'   => $skillUtama ?: '-',
                'peluang_nama' => $peluangLabel,
                'c1'           => $c1,
                'c2'           => $c2,
                'c3'           => $c3,
            ];
        }

        if (empty($alternatives)) {
            return [
                'items'  => [],
                'ranked' => [],
                'by_id'  => [],
                'min'    => ['c1' => 0, 'c2' => 0, 'c3' => 0],
                'max'    => ['c1' => 1, 'c2' => 1, 'c3' => 1],
            ];
        }

        $min = [
            'c1' => min(array_column($alternatives, 'c1')),
            'c2' => min(array_column($alternatives, 'c2')),
            'c3' => min(array_column($alternatives, 'c3')),
        ];
        $max = [
            'c1' => max(1, max(array_column($alternatives, 'c1'))),
            'c2' => max(1, max(array_column($alternatives, 'c2'))),
            'c3' => max(1, max(array_column($alternatives, 'c3'))),
        ];

        $w1 = $weights[0];
        $w2 = $weights[1];
        $w3 = $weights[2];

        foreach ($alternatives as &$alt) {
            $r1 = $alt['c1'] / $max['c1'];
            $r2 = $alt['c2'] / $max['c2'];
            $r3 = $alt['c3'] / $max['c3'];

            $v = ($r1 * $w1) + ($r2 * $w2) + ($r3 * $w3);

            $alt['r1']       = $r1;
            $alt['r2']       = $r2;
            $alt['r3']       = $r3;
            $alt['v']        = $v;
            $alt['skor_100'] = round($v * 100, 2);
        }
        unset($alt);

        $ranked = $alternatives;
        usort($ranked, function ($a, $b) {
            $cmp = $b['v'] <=> $a['v'];
            if ($cmp !== 0) {
                return $cmp;
            }
            return strcmp((string) $a['nim'], (string) $b['nim']);
        });

        $byId = [];
        foreach ($ranked as $index => &$item) {
            $item['rank'] = $index + 1;
            $byId[$item['id_mahasiswa']] = $item;
        }
        unset($item);

        return [
            'items'  => $alternatives,
            'ranked' => $ranked,
            'by_id'  => $byId,
            'min'    => $min,
            'max'    => $max,
        ];
    }

    /**
     * Sinkronisasi nilai skor pada tabel `rekomendasi` dengan hasil TPK terbaru
     */
    public function syncRekomendasiScores(?array $weights = null): void
    {
        $activeWeights = $weights ?? $this->getActiveWeights();
        $saw = $this->buildSawData($activeWeights);

        foreach ($saw['by_id'] as $idMhs => $data) {
            Rekomendasi::where('id_mahasiswa', $idMhs)->update([
                'skor' => $data['skor_100'],
            ]);
        }
    }
}
