<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\Minat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SkillController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = DB::table('skill')
            ->leftJoin('minat', 'skill.id_minat', '=', 'minat.id_Minat');

        // 1. Pencarian teks (Nama skill atau Bidang Minat)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $matchingNames = DB::table('skill')
                ->leftJoin('minat', 'skill.id_minat', '=', 'minat.id_Minat')
                ->where(function($q) use ($search) {
                    $q->where('skill.nama', 'like', "%{$search}%")
                      ->orWhere('minat.nama', 'like', "%{$search}%")
                      ->orWhere('minat.kategori', 'like', "%{$search}%");
                })
                ->pluck('skill.nama')
                ->unique();

            $baseQuery->whereIn('skill.nama', $matchingNames);
        }

        // 2. Filter berdasarkan Bidang Minat
        if ($request->filled('id_minat') && $request->id_minat !== 'semua') {
            if ($request->id_minat === 'belum') {
                $matchingNames = DB::table('skill')
                    ->whereNull('id_minat')
                    ->pluck('nama')
                    ->unique();
                $baseQuery->whereIn('skill.nama', $matchingNames);
            } else {
                $matchingNames = DB::table('skill')
                    ->where('id_minat', $request->id_minat)
                    ->pluck('nama')
                    ->unique();
                $baseQuery->whereIn('skill.nama', $matchingNames);
            }
        }

        // Select agregat agar 1 nama skill menjadi 1 baris
        if (DB::getDriverName() === 'sqlite') {
            $minatIdsExpr  = 'GROUP_CONCAT(minat.id_Minat, "||") as minat_ids';
            $minatNameExpr = 'GROUP_CONCAT(minat.nama, "||") as minat_names';
            $minatKatExpr  = 'GROUP_CONCAT(COALESCE(minat.kategori, ""), "||") as minat_kategoris';
        } else {
            $minatIdsExpr  = 'GROUP_CONCAT(minat.id_Minat ORDER BY minat.nama SEPARATOR "||") as minat_ids';
            $minatNameExpr = 'GROUP_CONCAT(minat.nama ORDER BY minat.nama SEPARATOR "||") as minat_names';
            $minatKatExpr  = 'GROUP_CONCAT(COALESCE(minat.kategori, "") ORDER BY minat.nama SEPARATOR "||") as minat_kategoris';
        }

        $baseQuery->select(
            DB::raw('MIN(skill.id_skill) as id_skill'),
            'skill.nama',
            DB::raw($minatIdsExpr),
            DB::raw($minatNameExpr),
            DB::raw($minatKatExpr),
            DB::raw('COUNT(minat.id_Minat) as total_minat')
        )->groupBy('skill.nama');

        // 3. Pengurutan (Sorting)
        $sort = $request->get('sort', 'id_asc');
        switch ($sort) {
            case 'nama_asc':
                $baseQuery->orderBy('skill.nama', 'asc');
                break;
            case 'nama_desc':
                $baseQuery->orderBy('skill.nama', 'desc');
                break;
            case 'id_desc':
                $baseQuery->orderByRaw('MIN(skill.id_skill) DESC');
                break;
            case 'minat_asc':
                $baseQuery->orderByRaw('CASE WHEN COUNT(minat.id_Minat) = 0 THEN 1 ELSE 0 END, MIN(minat.nama) ASC, skill.nama ASC');
                break;
            case 'id_asc':
            default:
                $baseQuery->orderByRaw('MIN(skill.id_skill) ASC');
                break;
        }

        // Statistik (Hitung jumlah nama keahlian unik, bukan total baris)
        $totalSkill = DB::table('skill')->distinct()->count('nama');
        $totalBelumTerkait = DB::table('skill')->whereNull('id_minat')->distinct()->count('nama');

        // Pengaturan jumlah data per halaman (default 10, opsi: 10, 20, all)
        $perPageInput = $request->get('per_page', '10');
        if ($perPageInput === 'all') {
            $totalCount = (clone $baseQuery)->get()->count();
            $perPage = max(1, $totalCount);
        } else {
            $perPage = in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10;
        }

        // Pagination item per halaman
        $skills = $baseQuery->paginate($perPage)->withQueryString();
        $filteredCount = $skills->total();

        // Transform collection untuk mem-parsing daftar minat
        $skills->getCollection()->transform(function($item) {
            $minatList = [];
            $idsArray = [];
            if (!empty($item->minat_ids)) {
                $ids = explode('||', $item->minat_ids);
                $names = explode('||', $item->minat_names);
                $kats = explode('||', $item->minat_kategoris);
                for ($i = 0; $i < count($ids); $i++) {
                    $idsArray[] = (int)$ids[$i];
                    $minatList[] = [
                        'id' => (int)$ids[$i],
                        'nama' => $names[$i] ?? '',
                        'kategori' => $kats[$i] ?? ''
                    ];
                }
            }
            $item->minat_list = $minatList;
            $item->minat_ids_array = $idsArray;
            return $item;
        });

        // Ambil daftar seluruh minat untuk opsi filter & modal
        $minats = Minat::orderBy('nama', 'asc')->get();

        return view('admin.skill', compact('skills', 'totalSkill', 'totalBelumTerkait', 'filteredCount', 'minats', 'sort'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'id_minat' => 'nullable',
        ], [
            'nama.required' => 'Nama keahlian / skill wajib diisi.',
        ]);

        $nama = trim($request->nama);

        // Ambil array id_minat
        $minatIds = [];
        if ($request->has('id_minat')) {
            $raw = is_array($request->id_minat) ? $request->id_minat : [$request->id_minat];
            foreach ($raw as $val) {
                if (!empty($val) && $val !== 'belum') {
                    $minatIds[] = (int)$val;
                }
            }
        }
        $minatIds = array_values(array_unique(array_filter($minatIds)));

        if (empty($minatIds)) {
            // Simpan ke Bank Skill (tanpa minat)
            Skill::create([
                'nama'     => $nama,
                'id_minat' => null,
            ]);
            $msg = 'Keahlian baru berhasil ditambahkan ke Bank Skill (Belum Dikaitkan)!';
        } else {
            // Kaitkan ke minat-minat terpilih
            foreach ($minatIds as $mId) {
                Skill::create([
                    'nama'     => $nama,
                    'id_minat' => $mId,
                ]);
            }
            $msg = 'Keahlian baru berhasil ditambahkan dan dikaitkan ke bidang minat terkait!';
        }

        return redirect()->route('admin.skill')->with('success', $msg);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'id_minat' => 'nullable',
        ], [
            'nama.required' => 'Nama keahlian / skill wajib diisi.',
        ]);

        $currentSkill = Skill::findOrFail($id);
        $oldNama = $currentSkill->nama;
        $newNama = trim($request->nama);

        // Ambil array id_minat baru
        $newMinatIds = [];
        if ($request->has('id_minat')) {
            $raw = is_array($request->id_minat) ? $request->id_minat : [$request->id_minat];
            foreach ($raw as $val) {
                if (!empty($val) && $val !== 'belum') {
                    $newMinatIds[] = (int)$val;
                }
            }
        }
        $newMinatIds = array_values(array_unique(array_filter($newMinatIds)));

        // Ambil baris-baris skill yang saat ini memiliki nama yang sama
        $existingRows = Skill::where('nama', $oldNama)->get();

        if (empty($newMinatIds)) {
            // Jika dikosongkan (masuk ke Bank Skill)
            // Sisakan 1 baris dengan id_minat = null
            $first = true;
            foreach ($existingRows as $row) {
                if ($first) {
                    $row->update(['nama' => $newNama, 'id_minat' => null]);
                    $first = false;
                } else {
                    $row->delete();
                }
            }
            if ($existingRows->isEmpty()) {
                Skill::create(['nama' => $newNama, 'id_minat' => null]);
            }
        } else {
            // Hapus baris yang minatnya tidak lagi dicentang
            foreach ($existingRows as $row) {
                if ($row->id_minat && !in_array($row->id_minat, $newMinatIds)) {
                    $row->delete();
                } else {
                    $row->update(['nama' => $newNama]);
                }
            }

            // Tambahkan minat baru yang belum ada sebelumnya
            $existingMinatIds = $existingRows->pluck('id_minat')->filter()->all();
            foreach ($newMinatIds as $mId) {
                if (!in_array($mId, $existingMinatIds)) {
                    Skill::create(['nama' => $newNama, 'id_minat' => $mId]);
                }
            }
        }

        return redirect()->back(fallback: route('admin.skill'))->with('success', 'Data keahlian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);
        $namaSkill = $skill->nama;

        // Hapus seluruh pemetaan untuk nama skill ini
        Skill::where('nama', $namaSkill)->delete();

        return redirect()->back(fallback: route('admin.skill'))->with('success', "Keahlian \"{$namaSkill}\" berhasil dihapus!");
    }
}
