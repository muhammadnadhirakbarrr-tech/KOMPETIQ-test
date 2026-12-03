<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CabangLomba;
use App\Models\Lomba;
use App\Models\Minat;
use App\Models\Rekomendasi;
use Illuminate\Http\Request;

class LombaController extends Controller
{
    public function index(Request $request)
    {
        $query = Lomba::query();

        // 1. Pencarian teks
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('penyelenggara', 'like', '%' . $request->search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Filter Tingkat (dari Quick Status Tabs yang langsung klik)
        if ($request->filled('tingkat') && $request->tingkat !== 'Semua') {
            $query->where('tingkat', $request->tingkat);
        }

        $totalLomba = Lomba::count();

        // Hitungan data per tingkat untuk Quick Status Tabs
        $tingkatCounts = [
            'Semua'         => $totalLomba,
            'Nasional'      => Lomba::where('tingkat', 'Nasional')->count(),
            'Regional'      => Lomba::where('tingkat', 'Regional')->count(),
            'Internasional' => Lomba::where('tingkat', 'Internasional')->count(),
            'Provinsi'      => Lomba::where('tingkat', 'Provinsi')->count(),
            'Lokal'         => Lomba::where('tingkat', 'Lokal')->count(),
        ];

        // Pengaturan jumlah data per halaman (default 10, opsi: 10, 20, all)
        $filteredCount = (clone $query)->count();
        $perPageInput = $request->get('per_page', '10');
        if ($perPageInput === 'all') {
            $perPage = max(1, $filteredCount);
        } else {
            $perPage = in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10;
        }

        $lombas = $query->with(['cabang.minat'])->withCount('cabang')->orderBy('tanggal_selesai', 'asc')->paginate($perPage)->withQueryString();
        $minatList = Minat::orderBy('kategori')->orderBy('nama')->get();

        return view('admin.lomba', compact('lombas', 'totalLomba', 'tingkatCounts', 'minatList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:255',
            'tingkat'         => 'required|string|max:255',
            'kuota_peserta'   => 'required|integer|min:1',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi'       => 'required|string',
        ]);

        Lomba::create([
            'nama'            => $request->nama,
            'penyelenggara'   => $request->penyelenggara,
            'tingkat'         => $request->tingkat,
            'kuota_peserta'   => $request->kuota_peserta,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'deskripsi'       => $request->deskripsi,
            'jenis_lomba'     => $request->tingkat,
        ]);

        return redirect()->route('admin.lomba')->with('success', 'Kompetisi baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:255',
            'tingkat'         => 'required|string|max:255',
            'kuota_peserta'   => 'required|integer|min:1',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi'       => 'required|string',
        ]);

        $lomba = Lomba::findOrFail($id);
        $lomba->update([
            'nama'            => $request->nama,
            'penyelenggara'   => $request->penyelenggara,
            'tingkat'         => $request->tingkat,
            'kuota_peserta'   => $request->kuota_peserta,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'deskripsi'       => $request->deskripsi,
            'jenis_lomba'     => $request->tingkat,
        ]);

        return redirect()->back(fallback: route('admin.lomba'))->with('success', 'Data kompetisi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lomba = Lomba::findOrFail($id);
        // Hapus relasi rekomendasi jika ada
        Rekomendasi::where('id_lomba', $id)->delete();
        $lomba->delete();

        return redirect()->back(fallback: route('admin.lomba'))->with('success', 'Kompetisi berhasil dihapus!');
    }

    public function storeCabang(Request $request, $id)
    {
        $request->validate([
            'nama_cabang' => 'required|string|max:255',
            'id_minat'    => 'required|exists:minat,id_Minat',
            'kuota'       => 'required|integer|min:1',
            'deskripsi'   => 'nullable|string',
        ]);

        $lomba = Lomba::findOrFail($id);

        CabangLomba::create([
            'id_lomba'    => $lomba->id_lomba,
            'id_minat'    => $request->id_minat,
            'nama_cabang' => $request->nama_cabang,
            'kuota'       => $request->kuota,
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->back(fallback: route('admin.lomba'))->with('success', 'Cabang lomba baru berhasil ditambahkan!');
    }

    public function updateCabang(Request $request, $idCabang)
    {
        $request->validate([
            'nama_cabang' => 'required|string|max:255',
            'id_minat'    => 'required|exists:minat,id_Minat',
            'kuota'       => 'required|integer|min:1',
            'deskripsi'   => 'nullable|string',
        ]);

        $cabang = CabangLomba::findOrFail($idCabang);
        $cabang->update([
            'id_minat'    => $request->id_minat,
            'nama_cabang' => $request->nama_cabang,
            'kuota'       => $request->kuota,
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->back(fallback: route('admin.lomba'))->with('success', 'Data cabang lomba berhasil diperbarui!');
    }

    public function destroyCabang($idCabang)
    {
        $cabang = CabangLomba::findOrFail($idCabang);
        $cabang->delete();

        return redirect()->back(fallback: route('admin.lomba'))->with('success', 'Cabang lomba berhasil dihapus!');
    }
}
