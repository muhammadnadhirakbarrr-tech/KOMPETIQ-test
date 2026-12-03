<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Minat;
use App\Models\Skill;
use App\Models\Peluang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'minat');
        if (!in_array($kategori, ['minat', 'skill', 'peluang'])) {
            $kategori = 'minat';
        }

        $search = trim($request->get('search', ''));
        $perPageInput = $request->get('per_page', '10');

        // Hitungan per kategori untuk badge tombol tab
        $countMinat   = Minat::count();
        $countSkill   = DB::table('skill')->distinct()->count('nama');
        $countPeluang = Peluang::count();

        // Ambil data sesuai kategori yang dipilih
        if ($kategori === 'minat') {
            $query = Minat::query();
            if (!empty($search)) {
                $query->where('nama', 'like', "%{$search}%");
            }
            $filteredCount = (clone $query)->count();
            $perPage = ($perPageInput === 'all') ? max(1, $filteredCount) : (in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10);
            $items = $query->orderBy('id_Minat', 'asc')->paginate($perPage)->withQueryString();
            $idField = 'id_Minat';
        } elseif ($kategori === 'skill') {
            $query = DB::table('skill')
                ->select(
                    DB::raw('MIN(id_skill) as id_skill'),
                    'nama',
                    DB::raw('MAX(skor) as skor')
                )
                ->groupBy('nama');

            if (!empty($search)) {
                $query->where('nama', 'like', "%{$search}%");
            }

            $filteredCount = (clone $query)->get()->count();
            $perPage = ($perPageInput === 'all') ? max(1, $filteredCount) : (in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10);
            $items = $query->orderBy('nama', 'asc')->paginate($perPage)->withQueryString();
            $idField = 'id_skill';
        } else { // peluang
            $query = Peluang::query();
            if (!empty($search)) {
                $query->where('nama', 'like', "%{$search}%");
            }
            $filteredCount = (clone $query)->count();
            $perPage = ($perPageInput === 'all') ? max(1, $filteredCount) : (in_array((int)$perPageInput, [10, 20]) ? (int)$perPageInput : 10);
            $items = $query->orderBy('id_peluang', 'asc')->paginate($perPage)->withQueryString();
            $idField = 'id_peluang';
        }

        return view('admin.kriteria', compact(
            'kategori',
            'items',
            'idField',
            'countMinat',
            'countSkill',
            'countPeluang',
            'search'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required|in:minat,skill,peluang',
            'skor'     => 'required|integer|min:1|max:5',
        ]);

        $kategori = $request->kategori;
        $skor = (int) $request->skor;

        if ($kategori === 'minat') {
            Minat::where('id_Minat', $id)->update(['skor' => $skor]);
        } elseif ($kategori === 'skill') {
            $skill = DB::table('skill')->where('id_skill', $id)->first();
            if ($skill) {
                DB::table('skill')->where('nama', $skill->nama)->update(['skor' => $skor]);
            }
        } elseif ($kategori === 'peluang') {
            Peluang::where('id_peluang', $id)->update(['skor' => $skor]);
        }

        return redirect()->back(fallback: route('admin.kriteria', ['kategori' => $kategori]))
            ->with('success', 'Skor kriteria berhasil diperbarui!');
    }
}
