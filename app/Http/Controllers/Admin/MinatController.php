<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Minat;
use App\Models\Skill;
use App\Models\Rekomendasi;
use Illuminate\Http\Request;

class MinatController extends Controller
{
    public function index(Request $request)
    {
        $query = Minat::withCount('skills'); //mengambil minat dan melihat skill berelasi

        // 1. Pencarian teks
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('deskripsi', 'like', '%' . $request->search . '%') //data boleh cocok pd kolom lain
                ->orWhere('kategori', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Filter Kategori / Rumpun Bidang
        if ($request->filled('kategori') && $request->kategori !== 'Semua Kategori') {
            $query->where('kategori', $request->kategori);
        }

        // 3. Pengurutan (Sorting)
        $sort = $request->get('sort', 'id_asc');
        switch ($sort) {
            case 'nama_asc':
                $query->orderBy('nama', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama', 'desc');
                break;
            case 'id_desc':
                $query->orderBy('id_Minat', 'desc');
                break;
            case 'skills_desc':
                $query->orderBy('skills_count', 'desc')->orderBy('nama', 'asc');
                break;
            case 'id_asc':
            default:
                $query->orderBy('id_Minat', 'asc');
                break;
        }

        $totalMinat = Minat::count(); //menghitung seluruh data minat pada database
        $filteredCount = (clone $query)->count(); //menghitung data sesuai pencarian

        // Pengaturan jumlah data per halaman (default 10, opsi: 10, 20, all)
        $perPageInput = $request->get('per_page', '10');
        if ($perPageInput === 'all') {
            $perPage = max(1, $filteredCount);
        } else {
            $perPage = in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10;
        }

        $minat = $query->paginate($perPage)->withQueryString();

        $kategoris = [
            'Teknologi & Perangkat Lunak',
            'Desain & Multimedia Kreatif',
            'Bisnis & Penalaran Ilmiah',
            'Seni, Olahraga & Bakat Khusus',
        ];

        // Ambil data seluruh skill yang ada di database untuk opsi dropdown 3 kotak skill
        $rawSkills = Skill::with('minat')->get(); 
        $kategoriSkills = [];
        foreach ($rawSkills as $s) {
            $kat = $s->minat->kategori ?? 'Bank Skill (Belum Dikaitkan)';
            $kategoriSkills[$kat][] = $s->nama;
        }
        foreach ($kategoriSkills as $kat => &$list) {
            $list = array_values(array_unique($list)); 
            sort($list);
        }
        unset($list);

        return view('admin.minat', compact('minat', 'totalMinat', 'filteredCount', 'kategoris', 'sort', 'kategoriSkills'));
    }

    public function store(Request $request) //tambah data
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'kategori'  => 'nullable|string|max:100',
            'deskripsi' => 'required|string',
            'skills'    => 'nullable|array',
            'skills.*'  => 'nullable|string|max:255',
        ]);

        $minat = Minat::create([
            'nama'      => $request->nama,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        // Simpan 3 skill yang ditarik dari database
        if ($request->has('skills')) {
            foreach ($request->skills as $skillName) {
                $trimmed = trim($skillName);
                if (!empty($trimmed)) {
                    Skill::create([
                        'id_minat' => $minat->id_Minat,
                        'nama'     => $trimmed,
                    ]);
                }
            }
        }

        return redirect()->route('admin.minat')->with('success', 'Minat baru beserta keahlian berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'kategori'  => 'nullable|string|max:100',
            'deskripsi' => 'required|string',
            'skills'    => 'nullable|array',
            'skills.*'  => 'nullable|string|max:255',
        ]);

        $minat = Minat::findOrFail($id);
        $minat->update([
            'nama'      => $request->nama,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        // Simpan pembaruan 3 skill yang diedit
        if ($request->has('skills')) {
            $selectedSkills = array_values(array_filter(array_map('trim', $request->skills)));
            $existingSkills = Skill::where('id_minat', $minat->id_Minat)->get();

            foreach ($selectedSkills as $index => $skillName) {
                if (isset($existingSkills[$index])) {
                    $existingSkills[$index]->update(['nama' => $skillName]);
                } else {
                    Skill::create([
                        'id_minat' => $minat->id_Minat,
                        'nama'     => $skillName,
                    ]);
                }
            }

            if ($existingSkills->count() > count($selectedSkills)) {
                for ($i = count($selectedSkills); $i < $existingSkills->count(); $i++) {
                    try {
                        $existingSkills[$i]->delete();
                    } catch (\Exception $e) {
                        // ignore foreign key constraint jika ada rekomendasi
                    }
                }
            }
        }

        return redirect()->back(fallback: route('admin.minat'))->with('success', 'Data minat dan keahlian berhasil diperbarui!');
    }

    public function storeSkill(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $minat = Minat::findOrFail($id);
        Skill::create([
            'id_minat' => $minat->id_Minat,
            'nama'     => trim($request->nama),
        ]);

        return redirect()->back(fallback: route('admin.minat'))->with('success', 'Keahlian baru berhasil ditambahkan!');
    }

    public function destroySkill($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->delete();

        return redirect()->back(fallback: route('admin.minat'))->with('success', 'Keahlian berhasil dihapus!');
    }

    public function destroy($id)
    {
        $minat = Minat::findOrFail($id);
        // Hapus relasi terkait jika ada
        Skill::where('id_minat', $id)->delete();
        Rekomendasi::where('id_minat', $id)->delete();
        $minat->delete();

        return redirect()->back(fallback: route('admin.minat'))->with('success', 'Minat berhasil dihapus!');
    }
}