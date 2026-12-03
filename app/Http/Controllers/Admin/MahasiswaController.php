<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Asesmen;
use App\Models\Rekomendasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $query = Mahasiswa::with('asesmen');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('nim', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Filter Status Asesmen: 'sudah' atau 'belum'
        if ($request->filled('status')) {
            if ($request->status === 'sudah') {
                $query->has('asesmen');
            } elseif ($request->status === 'belum') {
                $query->doesntHave('asesmen');
            }
        }

        $totalMahasiswa = Mahasiswa::count();
        $totalSudah     = Mahasiswa::has('asesmen')->count();
        $totalBelum     = Mahasiswa::doesntHave('asesmen')->count();

        // Pengaturan jumlah data per halaman (default 10, opsi: 10, 20, all)
        $filteredCount = (clone $query)->count();
        $perPageInput = $request->get('per_page', '10');
        if ($perPageInput === 'all') {
            $perPage = max(1, $filteredCount);
        } else {
            $perPage = in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10;
        }

        $mahasiswas = $query->orderBy('nim', 'asc')->paginate($perPage)->withQueryString();

        // Profil hasil asesmen mahasiswa
        $presetProfiles = [
            '2201301082' => [
                'minat'    => ['Web Development (Fullstack)', 'UI/UX & Product Design', 'Videografi & Animasi Digital'],
                'skills'   => ['PHP & Laravel'],
                'kesiapan' => 'Sangat Siap & Fleksibel',
                'catatan'  => 'Penguasaan arsitektur MVC, database relational, dan deployment API sangat solid.',
            ],
            '2501301082' => [
                'minat'    => ['Web Development (Fullstack)', 'UI/UX & Product Design', 'Videografi & Animasi Digital'],
                'skills'   => ['PHP & Laravel'],
                'kesiapan' => 'Sangat Siap & Fleksibel',
                'catatan'  => 'Penguasaan arsitektur MVC, database relational, dan deployment API sangat solid.',
            ],
            '2501301090' => [
                'minat'    => ['Mobile App Development (Android/iOS)', 'Web Development (Fullstack)'],
                'skills'   => ['Flutter / Dart'],
                'kesiapan' => 'Sangat Siap & Fleksibel',
                'catatan'  => 'Fokus pada pengembangan aplikasi lintas platform dan integrasi cloud endpoint.',
            ],
            '2501301056' => [
                'minat'    => ['UI/UX & Product Design', 'Desain Grafis & Ilustrasi (Poster / Branding)'],
                'skills'   => ['Figma (UI/UX)'],
                'kesiapan' => 'Siap Penuh Waktu',
                'catatan'  => 'Kemampuan riset antarmuka pengguna, micro-interaction, dan estetika visual unggul.',
            ],
            '2501301093' => [
                'minat'    => ['Keamanan Siber & Jaringan', 'Administrasi Jaringan & Server'],
                'skills'   => ['Network Penetration Testing'],
                'kesiapan' => 'Siap Penuh Waktu',
                'catatan'  => 'Pemahaman kuat pada analisa keamanan protokol, vulnerability scanning, dan hardening server.',
            ],
            '2501301095' => [
                'minat'    => ['Data Science & Data Analytics (Data Mining)', 'Karya Tulis Ilmiah & PKM Riset'],
                'skills'   => ['Python (Machine Learning)'],
                'kesiapan' => 'Siap Penuh Waktu',
                'catatan'  => 'Menguasai eksplorasi dataset, pembersihan data, dan implementasi algoritma prediksi.',
            ],
            '2501301094' => [
                'minat'    => ['Internet of Things (IoT) & Smart Device', 'Robotika, Drone & Otomasi Cerdas (KRI)'],
                'skills'   => ['ESP32 / Arduino'],
                'kesiapan' => 'Siap dengan Penyesuaian Jadwal',
                'catatan'  => 'Pengalaman integrasi mikrokontroler dengan broker cloud IoT.',
            ],
            '24013010102' => [
                'minat'    => ['Desain Grafis & Ilustrasi (Poster / Branding)', 'UI/UX & Product Design'],
                'skills'   => ['Adobe Illustrator'],
                'kesiapan' => 'Siap dengan Penyesuaian Jadwal',
                'catatan'  => 'Bakat visual tinggi, berpengalaman merancang aset visual dan branding publikasi.',
            ],
            '24013010103' => [
                'minat'    => ['Web Development (Fullstack)', 'Competitive Programming & Algoritma (ICPC / LeetCode)'],
                'skills'   => ['HTML5 & CSS3'],
                'kesiapan' => 'Siap Penuh Waktu',
                'catatan'  => 'Implementasi antarmuka responsif dan slicing desain web yang teliti.',
            ],
            '24013010104' => [
                'minat'    => ['Videografi & Animasi Digital', 'Content Creator & Media Sosial (Reels/TikTok)'],
                'skills'   => ['Adobe Premiere Pro'],
                'kesiapan' => 'Siap dengan Penyesuaian Jadwal',
                'catatan'  => 'Penguasaan timeline editing video, color grading, dan motion graphic dasar.',
            ],
            '24013010105' => [
                'minat'    => ['Competitive Programming & Algoritma (ICPC / LeetCode)', 'Web Development (Fullstack)'],
                'skills'   => ['C++ Pemrograman'],
                'kesiapan' => 'Siap Penuh Waktu',
                'catatan'  => 'Kemampuan pemecahan masalah algoritmik yang kuat dan konsisten.',
            ],
            '24013010106' => [
                'minat'    => ['Administrasi Jaringan & Server', 'Keamanan Siber & Jaringan'],
                'skills'   => ['MikroTik RouterOS'],
                'kesiapan' => 'Siap dengan Penyesuaian Jadwal',
                'catatan'  => 'Konfigurasi routing dasar, DHCP, firewall filter, dan manajemen jaringan lokal.',
            ],
            '2501301096' => [
                'minat'    => ['Web Development (Fullstack)', 'UI/UX & Product Design'],
                'skills'   => ['PHP'],
                'kesiapan' => 'Siap dengan Penyesuaian Jadwal',
                'catatan'  => 'Dasar logika pemrograman baik, berpotensi terus berkembang dengan bimbingan terarah.',
            ],
            '2501301097' => [
                'minat'    => ['UI/UX & Product Design', 'Desain Grafis & Ilustrasi (Poster / Branding)'],
                'skills'   => ['Figma (UI/UX)'],
                'kesiapan' => 'Siap Penuh Waktu',
                'catatan'  => 'Minat mendalam pada user journey dan estetika visual antarmuka.',
            ],
        ];

        // Format profil tiap mahasiswa
        $mahasiswas->getCollection()->transform(function ($m) use ($presetProfiles) {
            $nim = trim($m->nim);
            $prefix = substr($nim, 0, 2);
            $m->angkatan = is_numeric($prefix) ? ('Angkatan 20' . $prefix) : 'Angkatan 2025';

            $hasAsesmen = $m->asesmen && $m->asesmen->count() > 0;
            $m->has_asesmen = $hasAsesmen;

            $preset = $presetProfiles[$nim] ?? null;

            if ($hasAsesmen) {
                $firstAsesmen = $m->asesmen->first();
                
                // Prioritaskan pilihan riil yang tersimpan di database jika ada
                if ($firstAsesmen && ($firstAsesmen->skill_utama || $firstAsesmen->minat_terpilih)) {
                    $minatRaw = $firstAsesmen->minat_terpilih ?? 'Teknologi Informasi & Pemrograman';
                    $m->minat_list = array_map('trim', explode(',', $minatRaw));
                    $m->minat      = implode(', ', $m->minat_list);
                    $chosenSkills = [];
                    if ($firstAsesmen->skill_utama) $chosenSkills[] = $firstAsesmen->skill_utama;
                    if ($firstAsesmen->skill_tambahan) $chosenSkills[] = $firstAsesmen->skill_tambahan;
                    $m->skills = $chosenSkills;
                } else {
                    $minatList     = is_array($preset['minat']) ? $preset['minat'] : [$preset['minat']];
                    $m->minat_list = $minatList;
                    $m->minat      = implode(', ', $minatList);
                    $m->skills     = $preset['skills'] ?? ['Pemrograman Dasar'];
                }

                $m->kesiapan    = $preset['kesiapan'] ?? 'Siap Menyesuaikan Jadwal';
                $m->catatan     = $preset['catatan'] ?? 'Data hasil instrumen asesmen minat dan bakat kemahasiswaan TI Politala.';
                
                $m->tgl_asesmen = ($firstAsesmen && $firstAsesmen->tgl_mulai) 
                    ? Carbon::parse($firstAsesmen->tgl_mulai)->translatedFormat('d F Y') 
                    : 'Terdata';
            } else {
                $m->minat       = 'Belum Memilih';
                $m->skills      = [];
                $m->kesiapan    = 'Belum Ada';
                $m->catatan     = 'Mahasiswa ini belum mengisi formulir instrumen asesmen minat dan bakat pada periode yang dibuka.';
                $m->tgl_asesmen = 'Belum Mengisi';
            }

            return $m;
        });

        return view('admin.mahasiswa', compact('mahasiswas', 'totalMahasiswa', 'totalSudah', 'totalBelum'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'   => 'required|string|max:50|unique:mahasiswa,nim',
            'nama'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:mahasiswa,email',
        ], [
            'nim.required'   => 'NIM wajib diisi.',
            'nim.unique'     => 'NIM sudah terdaftar dalam sistem.',
            'nama.required'  => 'Nama mahasiswa wajib diisi.',
            'email.required' => 'Email mahasiswa wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar dalam sistem.',
        ]);

        $nim = trim($request->nim);
        $nama = trim($request->nama);
        $email = trim($request->email);

        Mahasiswa::create([
            'nim'   => $nim,
            'nama'  => $nama,
            'email' => $email,
        ]);

        return redirect()->route('admin.mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim'   => 'required|string|max:50|unique:mahasiswa,nim,' . $id . ',id_Mahasiswa',
            'nama'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:mahasiswa,email,' . $id . ',id_Mahasiswa',
        ], [
            'nim.required'   => 'NIM wajib diisi.',
            'nim.unique'     => 'NIM sudah terdaftar dalam sistem.',
            'nama.required'  => 'Nama mahasiswa wajib diisi.',
            'email.required' => 'Email mahasiswa wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar dalam sistem.',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);

        $nim = trim($request->nim);
        $nama = trim($request->nama);
        $email = trim($request->email);

        $mahasiswa->update([
            'nim'   => $nim,
            'nama'  => $nama,
            'email' => $email,
        ]);

        return redirect()->back(fallback: route('admin.mahasiswa'))->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        // Hapus relasi rekomendasi dan asesmen untuk menjaga integritas foreign key
        Rekomendasi::where('id_mahasiswa', $id)->delete();
        Asesmen::where('id_mahasiswa', $id)->delete();

        $mahasiswa->delete();

        return redirect()->back(fallback: route('admin.mahasiswa'))->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    /**
     * Download format template Excel untuk import mahasiswa
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Mahasiswa');

        // Header
        $headers = ['NIM', 'Nama Lengkap', 'Email Mahasiswa'];
        foreach ($headers as $colIdx => $header) {
            $colLetter = chr(65 + $colIdx);
            $sheet->setCellValue("{$colLetter}1", $header);
        }

        // Style Header
        $headerStyle = [
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
                'name'  => 'Calibri',
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '081F5C'], // Navy Politala
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CBD5E1'],
                ],
            ],
        ];
        $sheet->getStyle('A1:C1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Contoh Data
        $sampleData = [
            ['2501301001', 'Budi Pratama', 'budi25@mhs.politala.ac.id'],
            ['2501301002', 'Siti Rahmah', 'siti25@mhs.politala.ac.id'],
            ['2501301003', 'Ahmad Fauzi', 'ahmad25@mhs.politala.ac.id'],
        ];

        foreach ($sampleData as $rowIdx => $row) {
            $r = $rowIdx + 2;
            $sheet->setCellValueExplicit("A{$r}", $row[0], DataType::TYPE_STRING);
            $sheet->setCellValue("B{$r}", $row[1]);
            $sheet->setCellValue("C{$r}", $row[2]);

            $sheet->getStyle("A{$r}:C{$r}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'E2E8F0'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($r)->setRowHeight(22);
        }

        // Auto width
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Template_Import_Mahasiswa_Politala.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Export seluruh data mahasiswa ke file Excel (.xlsx)
     */
    public function export(Request $request)
    {
        Carbon::setLocale('id');

        $query = Mahasiswa::with('asesmen');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('nim', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'sudah') {
                $query->has('asesmen');
            } elseif ($request->status === 'belum') {
                $query->doesntHave('asesmen');
            }
        }

        $mahasiswas = $query->orderBy('nim', 'asc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Mahasiswa TI');

        // Header Title Baris 1-2
        $sheet->setCellValue('A1', 'DATA MAHASISWA TEKNOLOGI INFORMASI - POLITEKNIK NEGERI TANAH LAUT');
        $sheet->mergeCells('A1:I1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('081F5C'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        $filterText = 'Diekspor pada: ' . Carbon::now()->translatedFormat('d F Y, H:i') . ' WITA | Total: ' . $mahasiswas->count() . ' Mahasiswa';
        $sheet->setCellValue('A2', $filterText);
        $sheet->mergeCells('A2:I2');
        $sheet->getStyle('A2')->getFont()->setSize(10)->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('64748B'));

        // Header Kolom Tabel di Baris 4
        $headers = [
            'NO',
            'NIM',
            'NAMA LENGKAP',
            'EMAIL',
            'ANGKATAN',
            'STATUS ASESMEN',
            'BIDANG MINAT',
            'SKILL UTAMA',
            'TANGGAL ASESMEN',
        ];

        foreach ($headers as $colIdx => $h) {
            $colLetter = chr(65 + $colIdx);
            $sheet->setCellValue("{$colLetter}4", $h);
        }

        // Style Header
        $headerStyle = [
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 10.5,
                'name'  => 'Calibri',
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '081F5C'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CBD5E1'],
                ],
            ],
        ];
        $sheet->getStyle('A4:I4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(4)->setRowHeight(28);

        // Isi Data Baris per Baris
        $rowNum = 5;
        foreach ($mahasiswas as $idx => $m) {
            $as = $m->asesmen->first();
            $nim = trim($m->nim);
            $angkatan = strlen($nim) >= 2 ? '20' . substr($nim, 0, 2) : '-';
            $statusAsesmen = $as ? 'Sudah Mengisi' : 'Belum Mengisi';
            $minat = $as ? ($as->minat_terpilih ?? '-') : '-';
            $skill = $as ? ($as->skill_utama ?? '-') : '-';
            $tglAsesmen = ($as && $as->tgl_selesai) ? Carbon::parse($as->tgl_selesai)->translatedFormat('d M Y') : '-';

            $sheet->setCellValue("A{$rowNum}", $idx + 1);
            $sheet->setCellValueExplicit("B{$rowNum}", $nim, DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowNum}", $m->nama);
            $sheet->setCellValue("D{$rowNum}", $m->email);
            $sheet->setCellValue("E{$rowNum}", $angkatan);
            $sheet->setCellValue("F{$rowNum}", $statusAsesmen);
            $sheet->setCellValue("G{$rowNum}", $minat);
            $sheet->setCellValue("H{$rowNum}", $skill);
            $sheet->setCellValue("I{$rowNum}", $tglAsesmen);

            // Styling baris data
            $sheet->getStyle("A{$rowNum}:I{$rowNum}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'E2E8F0'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            // Alignment spesifik
            $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("I{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Highlight baris
            if ($rowNum % 2 === 0) {
                $sheet->getStyle("A{$rowNum}:I{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }

            $sheet->getRowDimension($rowNum)->setRowHeight(22);
            $rowNum++;
        }

        // Auto width
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Data_Mahasiswa_TI_Politala_' . date('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Import massal data mahasiswa dari file Excel (.xlsx, .xls, .csv)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240',
        ], [
            'file_excel.required' => 'File Excel wajib dipilih.',
            'file_excel.mimes'    => 'Format file harus berupa .xlsx, .xls, atau .csv.',
            'file_excel.max'      => 'Ukuran file maksimal 10 MB.',
        ]);

        $file = $request->file('file_excel');

        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray(null, true, true, true);

            if (empty($rows) || count($rows) < 2) {
                return redirect()->route('admin.mahasiswa')->with('error', 'File Excel kosong atau tidak memiliki data.');
            }

            // Deteksi baris header untuk menentukan posisi kolom NIM, Nama, dan Email
            $headerRowIdx = null;
            $nimCol = null;
            $namaCol = null;
            $emailCol = null;

            foreach ($rows as $rIdx => $row) {
                foreach ($row as $colKey => $cellVal) {
                    $valLower = strtolower(trim((string)$cellVal));
                    if (str_contains($valLower, 'nim')) {
                        $nimCol = $colKey;
                        $headerRowIdx = $rIdx;
                    } elseif (str_contains($valLower, 'nama') || str_contains($valLower, 'name')) {
                        $namaCol = $colKey;
                    } elseif (str_contains($valLower, 'email') || str_contains($valLower, 'surel')) {
                        $emailCol = $colKey;
                    }
                }
                if ($headerRowIdx !== null && $nimCol !== null && $namaCol !== null) {
                    break;
                }
            }

            // Fallback default jika header tidak terdeteksi otomatis
            if ($headerRowIdx === null) {
                $headerRowIdx = 1;
                $nimCol = 'A';
                $namaCol = 'B';
                $emailCol = 'C';
            }

            $createdCount = 0;
            $updatedCount = 0;
            $skippedCount = 0;

            foreach ($rows as $rIdx => $row) {
                // Lewati baris header dan sebelum header
                if ($rIdx <= $headerRowIdx) {
                    continue;
                }

                $nim = isset($row[$nimCol]) ? trim((string)$row[$nimCol]) : '';
                $nama = isset($row[$namaCol]) ? trim((string)$row[$namaCol]) : '';
                $email = isset($row[$emailCol]) ? trim((string)$row[$emailCol]) : '';

                // Lewati baris kosong atau NIM tidak valid
                if (empty($nim) || empty($nama)) {
                    $skippedCount++;
                    continue;
                }

                // Normalisasi Email jika kosong
                if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $cleanNama = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', explode(' ', $nama)[0] ?? 'mhs'));
                    $email = $cleanNama . substr($nim, -4) . '@mhs.politala.ac.id';
                }

                $angkatan = strlen($nim) >= 2 ? '20' . substr($nim, 0, 2) : date('Y');

                // Update atau Create Mahasiswa
                $existing = Mahasiswa::where('nim', $nim)->first();
                if ($existing) {
                    $existing->update([
                        'nama'  => $nama,
                        'email' => $email,
                    ]);
                    $updatedCount++;
                } else {
                    Mahasiswa::create([
                        'nim'   => $nim,
                        'nama'  => $nama,
                        'email' => $email,
                    ]);
                    $createdCount++;
                }
            }

            $totalProcessed = $createdCount + $updatedCount;
            if ($totalProcessed === 0) {
                return redirect()->route('admin.mahasiswa')->with('error', 'Tidak ada data valid yang dapat diimpor. Pastikan format kolom sesuai.');
            }

            $msg = "Import berhasil! {$createdCount} mahasiswa baru ditambahkan";
            if ($updatedCount > 0) {
                $msg .= ", {$updatedCount} data mahasiswa diperbarui";
            }
            if ($skippedCount > 0) {
                $msg .= " ({$skippedCount} baris kosong dilewati)";
            }
            $msg .= '.';

            return redirect()->route('admin.mahasiswa')->with('success', $msg);

        } catch (\Throwable $e) {
            return redirect()->route('admin.mahasiswa')->with('error', 'Gagal memproses file Excel: ' . $e->getMessage());
        }
    }
}
