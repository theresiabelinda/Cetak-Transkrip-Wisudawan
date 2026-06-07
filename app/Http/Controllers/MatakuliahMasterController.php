<?php

namespace App\Http\Controllers;

use App\Models\MatakuliahSarjana;
use Illuminate\Http\Request;

class MatakuliahMasterController extends Controller
{
    // 1. Menampilkan Halaman Utama Master MK + Fitur Filter Searching
    public function index(Request $request)
    {
        $keyword = $request->input('search');
        $master_matakuliah = MatakuliahSarjana::query()
            ->when($keyword, function ($query, $keyword) {
                return $query->where('kode_matakuliah', 'LIKE', "%{$keyword}%")
                    ->orWhere('nama_matakuliah', 'LIKE', "%{$keyword}%");
            })
            ->orderBy('kode_matakuliah', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('backend.content.matakuliahs1', compact('master_matakuliah'));
    }

    // 2. Memproses Simpan Data Baru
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

    // 3. Memproses Perubahan Data (Update via Modal)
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

    // 4. Memproses Hapus Data
    public function destroy($id)
    {
        $master = MatakuliahSarjana::findOrFail($id);
        $master->delete();

        return redirect()->route('matakuliah-master.index')
            ->with('success', 'Master mata kuliah berhasil dihapus dari sistem!');
    }
}
