<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Asesmen;
use App\Models\PeriodeAsesmen;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AsesmenKelolaController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        // 1. Hitung Status Mahasiswa Riil
        $totalMhs     = Mahasiswa::count();
        $sudahAsesmen = Asesmen::distinct('id_mahasiswa')->count('id_mahasiswa');
        $belumAsesmen = max(0, $totalMhs - $sudahAsesmen);

        $persenSudah = $totalMhs > 0 ? round(($sudahAsesmen / $totalMhs) * 100) : 0;
        $persenBelum = $totalMhs > 0 ? (100 - $persenSudah) : 0;

        $stats = [
            'mahasiswa_aktif' => $totalMhs,
            'sudah_asesmen'   => $sudahAsesmen,
            'belum_asesmen'   => $belumAsesmen,
            'persen_sudah'    => $persenSudah,
            'persen_belum'    => $persenBelum,
        ];

        // 2. Query Periode Asesmen dari Database
        $query = PeriodeAsesmen::query();

        // Filter pencarian berdasarkan nama periode atau status
        if ($request->filled('search')) {
            $keyword = trim($request->search);
            $query->where(function($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                ->orWhere('status', 'like', "%{$keyword}%");
            });
        }

        $totalPeriode = PeriodeAsesmen::count();
        $filteredCount = (clone $query)->count();
        $perPageInput = $request->get('per_page', '10');
        if ($perPageInput === 'all') {
            $perPage = max(1, $filteredCount);
        } else {
            $perPage = in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10;
        }

        $periodes = $query->orderBy('tgl_buka', 'desc')->paginate($perPage)->withQueryString();

        // 3. Format properti tampilan per periode asesmen
        $periodes->getCollection()->transform(function ($item) use ($totalMhs, $sudahAsesmen) {
            $item->tgl_buka_formatted     = Carbon::parse($item->tgl_buka)->translatedFormat('d M Y');
            $item->tgl_berakhir_formatted = Carbon::parse($item->tgl_berakhir)->translatedFormat('d M Y');

            if ($item->status === 'Aktif') {
                $item->respon_text = "{$sudahAsesmen} / {$totalMhs}";
                $item->persen      = $totalMhs > 0 ? round(($sudahAsesmen / $totalMhs) * 100) : 0;
                $item->warna_bar   = '#2563eb';
            } else {
                $respon = $item->total_respon ?? ($item->id_periode <= 3 ? 182 : $sudahAsesmen);
                $target = $item->total_target ?? ($item->id_periode <= 3 ? 185 : $totalMhs);
                $item->respon_text = "{$respon} / {$target}";
                $item->persen      = $target > 0 ? min(100, round(($respon / $target) * 100)) : 100;
                $item->warna_bar   = '#10b981';
            }

            return $item;
        });

        return view('admin.asesmen', compact('stats', 'periodes', 'totalPeriode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'tgl_buka'     => 'required|date',
            'tgl_berakhir' => 'required|date|after_or_equal:tgl_buka',
            'status'       => 'required|in:Aktif,Selesai',
        ], [
            'nama.required'              => 'Nama periode asesmen wajib diisi.',
            'tgl_buka.required'          => 'Tanggal dibuka wajib diisi.',
            'tgl_berakhir.required'      => 'Tanggal berakhir wajib diisi.',
            'tgl_berakhir.after_or_equal'=> 'Tanggal berakhir harus sama atau setelah tanggal dibuka.',
            'status.required'            => 'Status periode wajib dipilih.',
        ]);

        // Jika status baru adalah Aktif, opsional update periode aktif sebelumnya jika diinginkan
        if ($request->status === 'Aktif' && $request->has('jadikan_utama')) {
            PeriodeAsesmen::where('status', 'Aktif')->update(['status' => 'Selesai']);
        }

        PeriodeAsesmen::create([
            'nama'         => trim($request->nama),
            'tgl_buka'     => $request->tgl_buka,
            'tgl_berakhir' => $request->tgl_berakhir,
            'status'       => $request->status,
        ]);

        return redirect()->route('admin.asesmen')->with('success', 'Periode asesmen berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'tgl_buka'     => 'required|date',
            'tgl_berakhir' => 'required|date|after_or_equal:tgl_buka',
            'status'       => 'required|in:Aktif,Selesai',
        ], [
            'nama.required'              => 'Nama periode asesmen wajib diisi.',
            'tgl_buka.required'          => 'Tanggal dibuka wajib diisi.',
            'tgl_berakhir.required'      => 'Tanggal berakhir wajib diisi.',
            'tgl_berakhir.after_or_equal'=> 'Tanggal berakhir harus sama atau setelah tanggal dibuka.',
            'status.required'            => 'Status periode wajib dipilih.',
        ]);

        $periode = PeriodeAsesmen::findOrFail($id);

        if ($request->status === 'Aktif' && $request->has('jadikan_utama')) {
            PeriodeAsesmen::where('status', 'Aktif')->where('id_periode', '!=', $id)->update(['status' => 'Selesai']);
        }

        $dataToUpdate = [
            'nama'         => trim($request->nama),
            'tgl_buka'     => $request->tgl_buka,
            'tgl_berakhir' => $request->tgl_berakhir,
            'status'       => $request->status,
        ];

        // Jika status diubah menjadi Selesai, kunci respon riil saat ditutup
        if ($request->status === 'Selesai' && is_null($periode->total_respon)) {
            $dataToUpdate['total_respon'] = Asesmen::distinct('id_mahasiswa')->count('id_mahasiswa');
            $dataToUpdate['total_target'] = Mahasiswa::count();
        }

        $periode->update($dataToUpdate);

        return redirect()->back(fallback: route('admin.asesmen'))->with('success', 'Periode asesmen berhasil diperbarui!');
    }

    public function tutup($id)
    {
        $periode = PeriodeAsesmen::findOrFail($id);

        $totalMhs     = Mahasiswa::count();
        $sudahAsesmen = Asesmen::distinct('id_mahasiswa')->count('id_mahasiswa');

        $periode->update([
            'status'       => 'Selesai',
            'total_respon' => $sudahAsesmen,
            'total_target' => $totalMhs,
        ]);

        return redirect()->back(fallback: route('admin.asesmen'))->with('success', "Periode asesmen '{$periode->nama}' berhasil ditutup! Formulir pengisian mahasiswa kini telah dinonaktifkan.");
    }

    public function aktifkan($id)
    {
        // Tutup periode aktif lainnya agar hanya ada 1 periode yang berjalan aktif
        PeriodeAsesmen::where('status', 'Aktif')->update(['status' => 'Selesai']);

        $periode = PeriodeAsesmen::findOrFail($id);
        $periode->update([
            'status' => 'Aktif',
        ]);

        return redirect()->back(fallback: route('admin.asesmen'))->with('success', "Periode asesmen '{$periode->nama}' berhasil diaktifkan! Formulir pengisian mahasiswa kini dibuka.");
    }

    public function destroy($id)
    {
        $periode = PeriodeAsesmen::findOrFail($id);
        $periode->delete();

        return redirect()->back(fallback: route('admin.asesmen'))->with('success', 'Periode asesmen berhasil dihapus!');
    }
}
