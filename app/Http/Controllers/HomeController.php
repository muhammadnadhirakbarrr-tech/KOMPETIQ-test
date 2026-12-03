<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Asesmen;
use App\Models\Minat;
use App\Models\Lomba;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $totalMhs     = Mahasiswa::count();
        $sudahAsesmen = Asesmen::distinct('id_mahasiswa')->count('id_mahasiswa');
        $belumAsesmen = max(0, $totalMhs - $sudahAsesmen);
        $totalLomba   = Lomba::count();

        $stats = [
            'total_mahasiswa' => $totalMhs,
            'sudah_assesmen'  => $sudahAsesmen,
            'belum_assesmen'  => $belumAsesmen,
            'rekomendasi'     => $totalLomba,
        ];

        // Data Grafik Minat (Hitung skill yang ada di tiap minat dari DB)
        $minats = Minat::withCount('skills')->get();
        $grafik = [];
        foreach ($minats as $m) {
            $grafik[] = [
                'label' => $m->nama,
                'value' => max(15, $m->skills_count * 20), // visualisasi representatif
            ];
        }

        // Ambil data lomba riil dari database
        $lombaDb = Lomba::all();
        $lombas  = [];

        foreach ($lombaDb as $l) {
            $selesai = Carbon::parse($l->tanggal_selesai);
            $sisaHari = (int) ceil(now()->floatDiffInDays($selesai, false));

            if ($sisaHari > 0) {
                $deadline = "Sisa {$sisaHari} Hari";
            } elseif ($sisaHari === 0) {
                $deadline = "Hari Terakhir";
            } else {
                $deadline = "Selesai";
            }

            $lombas[] = [
                'id_lomba'      => $l->id_lomba,
                'nama'          => $l->nama,
                'penyelenggara' => $l->penyelenggara,
                'tingkat'       => $l->tingkat,
                'deadline'      => $deadline,
                'sisa_hari'     => $sisaHari,
                'deadline_date' => 'Deadline: ' . $selesai->translatedFormat('d F Y'),
                'kandidat'      => $l->kuota_peserta . ' Kuota',
                'tim'           => $l->jenis_lomba,
                'status'        => $sisaHari >= 0 ? 'Dibuka' : 'Ditutup',
                'deskripsi'     => $l->deskripsi,
            ];
        }

        return view('home.index', compact('stats', 'lombas', 'grafik'));
    }
}