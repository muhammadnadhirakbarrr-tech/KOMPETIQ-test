<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Asesmen;
use App\Models\Minat;
use App\Models\Lomba;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Riil Mahasiswa & Asesmen
        $totalMhs     = Mahasiswa::count();
        $sudahAsesmen = Asesmen::distinct('id_mahasiswa')->count('id_mahasiswa');
        $belumAsesmen = max(0, $totalMhs - $sudahAsesmen);

        $persenSudah = $totalMhs > 0 ? (int) round(($sudahAsesmen / $totalMhs) * 100) : 0;
        $persenBelum = 100 - $persenSudah;

        $stats = [
            'mahasiswa_aktif' => $totalMhs,
            'sudah_asesmen'   => $sudahAsesmen,
            'belum_asesmen'   => $belumAsesmen,
            'persen_sudah'    => $persenSudah,
            'persen_belum'    => $persenBelum,
            'trend_mhs'       => '↑ 2 dari minggu lalu',
        ];

        // 2. Data Seluruh Minat & Bakat yang Dipilih Mahasiswa Asesmen
        $minats = Minat::all();
        $asesmenGrouped = Asesmen::with('mahasiswa')
            ->whereNotNull('minat_terpilih')
            ->where('minat_terpilih', '!=', '')
            ->get()
            ->groupBy('minat_terpilih');

        $semuaMinatTerpilih = [];
        $processedMinatNames = [];

        foreach ($minats as $minat) {
            $group = $asesmenGrouped->get($minat->nama, collect());
            $jumlah = $group->count();
            $persen = $sudahAsesmen > 0 ? (int) round(($jumlah / $sudahAsesmen) * 100) : 0;
            $namaMhsList = $group->map(function ($item) {
                return $item->mahasiswa ? $item->mahasiswa->nama : 'Mahasiswa #' . $item->id_mahasiswa;
            })->values()->all();

            $semuaMinatTerpilih[] = [
                'nama'           => $minat->nama,
                'kategori'       => $minat->kategori ?: 'Teknologi Informasi',
                'jumlah_dipilih' => $jumlah,
                'persentase'     => $persen,
                'mahasiswa'      => $namaMhsList,
            ];
            $processedMinatNames[] = $minat->nama;
        }

        foreach ($asesmenGrouped as $namaMinat => $group) {
            if (!in_array($namaMinat, $processedMinatNames)) {
                $jumlah = $group->count();
                $persen = $sudahAsesmen > 0 ? (int) round(($jumlah / $sudahAsesmen) * 100) : 0;
                $namaMhsList = $group->map(function ($item) {
                    return $item->mahasiswa ? $item->mahasiswa->nama : 'Mahasiswa #' . $item->id_mahasiswa;
                })->values()->all();

                $semuaMinatTerpilih[] = [
                    'nama'           => $namaMinat,
                    'kategori'       => 'Bidang Minat Terdata',
                    'jumlah_dipilih' => $jumlah,
                    'persentase'     => $persen,
                    'mahasiswa'      => $namaMhsList,
                ];
            }
        }

        usort($semuaMinatTerpilih, function ($a, $b) {
            if ($b['jumlah_dipilih'] === $a['jumlah_dipilih']) {
                return strcmp($a['nama'], $b['nama']);
            }
            return $b['jumlah_dipilih'] - $a['jumlah_dipilih'];
        });

        $chartMinat = array_slice($semuaMinatTerpilih, 0, 10);
        $maxChartVal = max(5, collect($chartMinat)->max('jumlah_dipilih') ?? 5);
        $tickStep = max(1, (int) ceil($maxChartVal / 5));
        $chartTicks = range(0, $tickStep * 5, $tickStep);
        $chartMaxTick = end($chartTicks);

        // 3. Pemantauan Lomba
        $lombaDb = Lomba::all();
        $lombas  = [];

        if ($lombaDb->isEmpty()) {
            $lombas = [
                ['no' => 1, 'nama' => 'National ICT Competition 2025', 'kategori' => 'Web Development', 'tanggal_pendaftaran' => '10 Jun – 30 Jun 2025', 'status' => 'Aktif'],
                ['no' => 2, 'nama' => 'Indonesia AI Challenge', 'kategori' => 'Artificial Intelligence', 'tanggal_pendaftaran' => '15 Jun – 5 Jul 2025', 'status' => 'Aktif'],
                ['no' => 3, 'nama' => 'UI/UX Design Award', 'kategori' => 'UI/UX & Product Design', 'tanggal_pendaftaran' => '12 Jun – 28 Jun 2025', 'status' => 'Aktif'],
                ['no' => 4, 'nama' => 'Cyber Security Competition', 'kategori' => 'Keamanan Jaringan', 'tanggal_pendaftaran' => '1 Jul – 20 Jul 2025', 'status' => 'Segera'],
                ['no' => 5, 'nama' => 'Mobile App Innovation', 'kategori' => 'Mobile Development', 'tanggal_pendaftaran' => '5 Jul – 25 Jul 2025', 'status' => 'Segera'],
            ];
        } else {
            $kategoriMap = [
                1 => 'Web Development',
                2 => 'Artificial Intelligence',
                3 => 'UI/UX & Product Design',
                4 => 'Keamanan Jaringan',
                7 => 'Mobile Development',
            ];

            $no = 1;
            foreach ($lombaDb as $l) {
                $mulai   = $l->tanggal_mulai ? Carbon::parse($l->tanggal_mulai)->translatedFormat('d M') : '10 Jun';
                $selesai = $l->tanggal_selesai ? Carbon::parse($l->tanggal_selesai)->translatedFormat('d M Y') : '30 Jun 2025';

                $lombas[] = [
                    'no'                  => $no,
                    'id_lomba'            => $l->id_lomba,
                    'nama'                => $l->nama,
                    'kategori'            => $kategoriMap[$l->id_lomba] ?? ($l->jenis_lomba ?: 'Teknologi Informasi'),
                    'tanggal_pendaftaran' => "{$mulai} – {$selesai}",
                    'status'              => $no <= 3 ? 'Aktif' : 'Segera',
                ];
                $no++;
            }
        }

        // Tanggal dinamis (tanpa waktu)
        Carbon::setLocale('id');
        $now = Carbon::now('Asia/Makassar');
        $currentDate = $now->translatedFormat('l, d F Y');

        return view('admin.dashboard', compact(
            'stats',
            'chartMinat',
            'chartTicks',
            'chartMaxTick',
            'semuaMinatTerpilih',
            'lombas',
            'currentDate'
        ));
    }
}