<?php

namespace App\Http\Controllers;

use App\Models\MatakuliahMagister;
use App\Models\MatakuliahSarjana;
use Illuminate\Http\Request;

class MatakuliahMasterController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('search');
        $prodi = $request->input('prodi', 's1');
        if ($prodi === 's2') {
            $query = MatakuliahMagister::query();
            $nama_prodi = "Magister (S2)";
        } else {
            $query = MatakuliahSarjana::query();
            $nama_prodi = "Sarjana (S1)";
        }

        $master_matakuliah = $query->when($keyword, function ($q, $keyword) {
            return $q->where('kode_matakuliah', 'LIKE', "%{$keyword}%")
                ->orWhere('nama_matakuliah', 'LIKE', "%{$keyword}%");
        })
            ->orderBy('kode_matakuliah', 'asc')
            ->paginate(15)
            ->withQueryString();
        return view('backend.content.matakuliahs1',
            compact('master_matakuliah', 'prodi', 'nama_prodi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|string|max:50|unique:matakuliah_sarjanas,kode_matakuliah',
            'nama_matakuliah' => 'required|string|max:255',
            'sks'             => 'required|integer|min:1|max:6',
        ], [
            'kode_matakuliah.unique' => 'Kode mata kuliah ini sudah terdaftar di sistem!',
        ]);

        MatakuliahSarjana::create([
            'kode_matakuliah' => strtoupper($request->kode_matakuliah),
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks'             => $request->sks,
        ]);

        return redirect()->route('matakuliah-master.index')
            ->with('success', 'Master mata kuliah baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $master = MatakuliahSarjana::findOrFail($id);

        $request->validate([
            'kode_matakuliah' => 'required|string|max:50|unique:matakuliah_sarjanas,kode_matakuliah,' . $id,
            'nama_matakuliah' => 'required|string|max:255',
            'sks'             => 'required|integer|min:1|max:6',
        ]);

        $master->update([
            'kode_matakuliah' => strtoupper($request->kode_matakuliah),
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks'             => $request->sks,
        ]);

        return redirect()->route('matakuliah-master.index')
            ->with('success', 'Master mata kuliah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $master = MatakuliahSarjana::findOrFail($id);
        $master->delete();

        return redirect()->route('matakuliah-master.index')
            ->with('success', 'Master mata kuliah berhasil dihapus dari sistem!');
    }
}
