<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AspekAsesmen;
use App\Models\Minat;
use App\Services\TpkCalculatorService;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TpkController extends Controller
{
    public function __construct(private readonly TpkCalculatorService $tpkService)
    {
    }

    /**
     * Tampilkan halaman Kalkulasi Teknik Pengambilan Keputusan (AHP & SAW)
     */
    public function index(Request $request)
    {
        $ahpInputs = $this->resolveAhpInputs($request);
        $ahp = $this->tpkService->calculateAhp(
            $ahpInputs['minat_vs_skill'],
            $ahpInputs['minat_vs_peluang'],
            $ahpInputs['skill_vs_peluang']
        );

        $filterKategori = $request->get('kategori', 'Semua');
        $filterMinat    = $request->get('minat', 'Semua');
        $search         = trim($request->get('search', ''));
        $activeTab      = $request->get('tab', 'ahp');

        $saw = $this->tpkService->buildSawData($ahp['weights'], $filterKategori, $filterMinat, $search);

        $kategoris = Minat::select('kategori')
            ->whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $minatOptions = Minat::orderBy('nama')->pluck('nama');
        $saatyOptions = $this->getSaatyOptions();

        return view('admin.tpk', compact(
            'ahpInputs',
            'ahp',
            'saw',
            'kategoris',
            'minatOptions',
            'filterKategori',
            'filterMinat',
            'search',
            'activeTab',
            'saatyOptions'
        ));
    }

    /**
     * Simpan bobot hasil simulasi AHP ke database (tabel aspek_asesmen) & sinkronkan skor rekomendasi
     */
    public function saveWeights(Request $request)
    {
        $request->validate([
            'minat_vs_skill'   => 'required|numeric|min:0.111|max:9',
            'minat_vs_peluang' => 'required|numeric|min:0.111|max:9',
            'skill_vs_peluang' => 'required|numeric|min:0.111|max:9',
        ]);

        $mVsS = (float) $request->minat_vs_skill;
        $mVsP = (float) $request->minat_vs_peluang;
        $sVsP = (float) $request->skill_vs_peluang;

        $ahp = $this->tpkService->calculateAhp($mVsS, $mVsP, $sVsP);

        if (!$ahp['is_consistent']) {
            return redirect()->route('admin.tpk', [
                'minat_vs_skill'   => $mVsS,
                'minat_vs_peluang' => $mVsP,
                'skill_vs_peluang' => $sVsP,
                'tab'              => 'ahp',
            ])->with('error', 'Matriks perbandingan belum konsisten (CR = ' . number_format($ahp['cr'], 4) . ' > 0.10). Sesuaikan nilai skala Saaty terlebih dahulu.');
        }

        AspekAsesmen::where('tipe_aspek', 'Minat')->update([
            'bobot_default' => round($ahp['weights'][0] * 100, 2),
        ]);
        AspekAsesmen::where('tipe_aspek', 'Skill')->update([
            'bobot_default' => round($ahp['weights'][1] * 100, 2),
        ]);
        AspekAsesmen::where('tipe_aspek', 'Opportunity')->update([
            'bobot_default' => round($ahp['weights'][2] * 100, 2),
        ]);

        $this->tpkService->syncRekomendasiScores($ahp['weights']);

        session([
            'tpk_ahp_inputs' => [
                'minat_vs_skill'   => $mVsS,
                'minat_vs_peluang' => $mVsP,
                'skill_vs_peluang' => $sVsP,
            ],
        ]);

        return redirect()->route('admin.tpk', ['tab' => 'ahp'])
            ->with('success', 'Bobot AHP & skor Rekomendasi berhasil diperbarui (' .
                number_format($ahp['weights'][0], 4) . ' / ' .
                number_format($ahp['weights'][1], 4) . ' / ' .
                number_format($ahp['weights'][2], 4) . ').');
    }

    /**
     * Export laporan lengkap perhitungan AHP & SAW ke file Excel (.xlsx) dengan rumus aktif
     */
    public function exportExcel(Request $request)
    {
        $ahpInputs = $this->resolveAhpInputs($request);
        $ahp = $this->tpkService->calculateAhp(
            $ahpInputs['minat_vs_skill'],
            $ahpInputs['minat_vs_peluang'],
            $ahpInputs['skill_vs_peluang']
        );

        $filterKategori = $request->get('kategori', 'Semua');
        $filterMinat    = $request->get('minat', 'Semua');
        $search         = trim($request->get('search', ''));

        $saw = $this->tpkService->buildSawData($ahp['weights'], $filterKategori, $filterMinat, $search);

        $spreadsheet = new Spreadsheet();
        $this->buildAhpSheet($spreadsheet, $ahpInputs);
        $this->buildSawSheet($spreadsheet, $saw);

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Laporan_Kalkulasi_TPK_AHP_SAW_' . date('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Resolusi input matriks AHP (dari query string / reset / session / default Excel)
     */
    private function resolveAhpInputs(Request $request): array
    {
        if ($request->boolean('reset')) {
            session()->forget('tpk_ahp_inputs');
            return [
                'minat_vs_skill'   => TpkCalculatorService::DEFAULT_MINAT_VS_SKILL,
                'minat_vs_peluang' => TpkCalculatorService::DEFAULT_MINAT_VS_PELUANG,
                'skill_vs_peluang' => TpkCalculatorService::DEFAULT_SKILL_VS_PELUANG,
            ];
        }

        $saved = session('tpk_ahp_inputs', []);

        return [
            'minat_vs_skill'   => (float) ($request->get('minat_vs_skill') ?? $saved['minat_vs_skill'] ?? TpkCalculatorService::DEFAULT_MINAT_VS_SKILL),
            'minat_vs_peluang' => (float) ($request->get('minat_vs_peluang') ?? $saved['minat_vs_peluang'] ?? TpkCalculatorService::DEFAULT_MINAT_VS_PELUANG),
            'skill_vs_peluang' => (float) ($request->get('skill_vs_peluang') ?? $saved['skill_vs_peluang'] ?? TpkCalculatorService::DEFAULT_SKILL_VS_PELUANG),
        ];
    }

    /**
     * Daftar opsi Skala Saaty 1-9 (termasuk nilai kebalikan jika dibalik)
     */
    private function getSaatyOptions(): array
    {
        return [
            '1'      => '1 — Sama Penting',
            '2'      => '2 — Mendekati Sedikit Lebih Penting',
            '3'      => '3 — Sedikit Lebih Penting',
            '4'      => '4 — Mendekati Lebih Penting',
            '5'      => '5 — Lebih Penting',
            '6'      => '6 — Mendekati Sangat Penting',
            '7'      => '7 — Sangat Penting',
            '8'      => '8 — Mendekati Mutlak Penting',
            '9'      => '9 — Mutlak Lebih Penting',
            '0.5'    => '1/2 — Sedikit Kurang Penting',
            '0.3333' => '1/3 — Kurang Penting',
            '0.2'    => '1/5 — Jauh Kurang Penting',
        ];
    }

    /**
     * Bangun Sheet 1 (AHP) untuk Export Excel
     */
    private function buildAhpSheet(Spreadsheet $spreadsheet, array $ahpInputs): void
    {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('AHP');

        $headerStyle = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '081F5C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ];
        $borderStyle = [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ];

        $sheet->setCellValue('A1', 'PERHITUNGAN BOBOT KRITERIA METODE AHP');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $sheet->setCellValue('A3', '1. Matriks Perbandingan Berpasangan Antar Kriteria');
        $sheet->getStyle('A3')->getFont()->setBold(true);

        $sheet->fromArray(['Kriteria', 'Minat', 'Skill', 'Program'], null, 'A4');
        $sheet->getStyle('A4:D4')->applyFromArray($headerStyle);

        $sheet->setCellValue('A5', 'Minat');
        $sheet->setCellValue('B5', 1);
        $sheet->setCellValue('C5', $ahpInputs['minat_vs_skill']);
        $sheet->setCellValue('D5', $ahpInputs['minat_vs_peluang']);

        $sheet->setCellValue('A6', 'Skill');
        $sheet->setCellValue('B6', '=1/C5');
        $sheet->setCellValue('C6', 1);
        $sheet->setCellValue('D6', $ahpInputs['skill_vs_peluang']);

        $sheet->setCellValue('A7', 'Program');
        $sheet->setCellValue('B7', '=1/D5');
        $sheet->setCellValue('C7', '=1/D6');
        $sheet->setCellValue('D7', 1);

        $sheet->setCellValue('A8', 'Total');
        $sheet->setCellValue('B8', '=SUM(B5:B7)');
        $sheet->setCellValue('C8', '=SUM(C5:C7)');
        $sheet->setCellValue('D8', '=SUM(D5:D7)');
        $sheet->getStyle('A8:D8')->getFont()->setBold(true);
        $sheet->getStyle('A4:D8')->applyFromArray($borderStyle);

        $sheet->setCellValue('A10', '2. Matriks Perbandingan Ternormalisasi & Eigen Vector (Bobot)');
        $sheet->getStyle('A10')->getFont()->setBold(true);

        $sheet->fromArray(['Kriteria', 'Minat', 'Skill', 'Program', 'Eigen Vector (Bobot)'], null, 'A11');
        $sheet->getStyle('A11:E11')->applyFromArray($headerStyle);

        $labels = ['Minat', 'Skill', 'Program'];
        foreach ($labels as $i => $lbl) {
            $srcRow = 5 + $i;
            $dstRow = 12 + $i;
            $sheet->setCellValue("A{$dstRow}", $lbl);
            $sheet->setCellValue("B{$dstRow}", "=B{$srcRow}/\$B\$8");
            $sheet->setCellValue("C{$dstRow}", "=C{$srcRow}/\$C\$8");
            $sheet->setCellValue("D{$dstRow}", "=D{$srcRow}/\$D\$8");
            $sheet->setCellValue("E{$dstRow}", "=AVERAGE(B{$dstRow}:D{$dstRow})");
        }
        $sheet->getStyle('A11:E14')->applyFromArray($borderStyle);

        $sheet->setCellValue('A16', '3. Perhitungan Rasio Konsistensi (Consistency Ratio)');
        $sheet->getStyle('A16')->getFont()->setBold(true);

        $sheet->fromArray(['Kriteria', 'Minat', 'Skill', 'Program', 'Jumlah', 'Jumlah / Eigen'], null, 'A17');
        $sheet->getStyle('A17:F17')->applyFromArray($headerStyle);

        foreach ($labels as $i => $lbl) {
            $srcRow = 5 + $i;
            $dstRow = 18 + $i;
            $eigRow = 12 + $i;
            $sheet->setCellValue("A{$dstRow}", $lbl);
            $sheet->setCellValue("B{$dstRow}", "=B{$srcRow}*\$E\$12");
            $sheet->setCellValue("C{$dstRow}", "=C{$srcRow}*\$E\$13");
            $sheet->setCellValue("D{$dstRow}", "=D{$srcRow}*\$E\$14");
            $sheet->setCellValue("E{$dstRow}", "=SUM(B{$dstRow}:D{$dstRow})");
            $sheet->setCellValue("F{$dstRow}", "=E{$dstRow}/E{$eigRow}");
        }
        $sheet->getStyle('A17:F20')->applyFromArray($borderStyle);

        $sheet->setCellValue('A22', 'Lambda Maximum');
        $sheet->setCellValue('B22', '=AVERAGE(F18:F20)');
        $sheet->setCellValue('A23', 'Consistency Index (CI)');
        $sheet->setCellValue('B23', '=(B22-3)/(3-1)');
        $sheet->setCellValue('A24', 'Consistency Ratio (CR)');
        $sheet->setCellValue('B24', '=B23/0.58');
        $sheet->getStyle('A22:B24')->applyFromArray($borderStyle);
        $sheet->getStyle('A22:A24')->getFont()->setBold(true);

        $sheet->getStyle('B5:F24')->getNumberFormat()->setFormatCode('0.0000');

        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    /**
     * Bangun Sheet 2 (SAW) untuk Export Excel
     */
    private function buildSawSheet(Spreadsheet $spreadsheet, array $saw): void
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('SAW');

        $headerStyle = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '081F5C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ];
        $borderStyle = [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ];

        $sheet->setCellValue('A1', 'PERHITUNGAN METODE SAW & RANKING DELEGASI LOMBA');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $sheet->fromArray([
            'No', 'NIM', 'Nama Mahasiswa', 'Bidang Minat', 'Skill Utama', 'Program Terpilih',
            'Skor Minat (C1)', 'Skor Skill (C2)', 'Skor Program (C3)',
            'Norm Minat (R1)', 'Norm Skill (R2)', 'Norm Program (R3)',
            'Skor Akhir (V)', 'Ranking'
        ], null, 'A3');
        $sheet->getStyle('A3:N3')->applyFromArray($headerStyle);

        $items = $saw['ranked'];
        $count = count($items);
        $startRow = 4;
        $endRow = $startRow + max(0, $count - 1);
        $maxRow = $endRow + 2;

        foreach ($items as $idx => $item) {
            $r = $startRow + $idx;
            $sheet->setCellValue("A{$r}", $idx + 1);
            $sheet->setCellValueExplicit("B{$r}", $item['nim'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue("C{$r}", $item['nama']);
            $sheet->setCellValue("D{$r}", $item['minat_nama']);
            $sheet->setCellValue("E{$r}", $item['skill_nama']);
            $sheet->setCellValue("F{$r}", $item['peluang_nama']);
            $sheet->setCellValue("G{$r}", $item['c1']);
            $sheet->setCellValue("H{$r}", $item['c2']);
            $sheet->setCellValue("I{$r}", $item['c3']);

            $sheet->setCellValue("J{$r}", "=G{$r}/\$G\${$maxRow}");
            $sheet->setCellValue("K{$r}", "=H{$r}/\$H\${$maxRow}");
            $sheet->setCellValue("L{$r}", "=I{$r}/\$I\${$maxRow}");
            $sheet->setCellValue("M{$r}", "=(J{$r}*AHP!\$E\$12)+(K{$r}*AHP!\$E\$13)+(L{$r}*AHP!\$E\$14)");
            $sheet->setCellValue("N{$r}", "=RANK.EQ(M{$r},\$M\${$startRow}:\$M\${$endRow},0)");
        }

        if ($count > 0) {
            $minRow = $endRow + 1;
            $sheet->setCellValue("F{$minRow}", 'MIN');
            $sheet->setCellValue("G{$minRow}", "=MIN(G{$startRow}:G{$endRow})");
            $sheet->setCellValue("H{$minRow}", "=MIN(H{$startRow}:H{$endRow})");
            $sheet->setCellValue("I{$minRow}", "=MIN(I{$startRow}:I{$endRow})");

            $sheet->setCellValue("F{$maxRow}", 'MAX (Pembagi SAW)');
            $sheet->setCellValue("G{$maxRow}", "=MAX(G{$startRow}:G{$endRow})");
            $sheet->setCellValue("H{$maxRow}", "=MAX(H{$startRow}:H{$endRow})");
            $sheet->setCellValue("I{$maxRow}", "=MAX(I{$startRow}:I{$endRow})");

            $sheet->getStyle("A3:N{$maxRow}")->applyFromArray($borderStyle);
            $sheet->getStyle("F{$minRow}:I{$maxRow}")->getFont()->setBold(true);
            $sheet->getStyle("J{$startRow}:M{$endRow}")->getNumberFormat()->setFormatCode('0.0000');
        }

        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}
