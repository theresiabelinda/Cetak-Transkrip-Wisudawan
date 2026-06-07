<?php

namespace App\Http\Controllers;

use App\Models\Magister;
use App\Models\Transkrip;
use App\Models\MatakuliahSarjana; // 1. IMPORT MODEL BARU ANDA DI SINI
use Illuminate\Http\Request;

class TranskripMagisterController extends Controller
{
    public function index(Request $request, $sarjana_id)
    {
        $magister = Magister::findOrFail($sarjana_id);
        $keyword = $request->input('search');

        $matakuliahs = Transkrip::where('sarjana_id', $sarjana_id)
            ->when($keyword, function ($query, $keyword) {
                return $query->where(function ($innerQuery) use ($keyword) {
                    $innerQuery->where('kode_matakuliah', 'LIKE', "%{$keyword}%")
                        ->orWhere('nama_matakuliah', 'LIKE', "%{$keyword}%");
                });
            })
            ->orderBy('kode_matakuliah', 'asc')
            ->paginate(15)
            ->withQueryString();
        $master_matakuliah = MatakuliahSarjana::orderBy('kode_matakuliah', 'asc')->get();
        return view('backend.content.transkrip', compact('sarjana', 'matakuliahs', 'master_matakuliah'));
    }

    public function store(Request $request, $sarjana_id)
    {
        $request->validate([
            'kode_matakuliah' => [
                'required',
                'string',
                'max:50',
                \Illuminate\Validation\Rule::unique('transkrip')->where(function ($query) use ($sarjana_id) {
                    return $query->where('sarjana_id', $sarjana_id);
                })
            ],
            'nama_matakuliah' => 'required|string|max:255',
            'sks'             => 'required|integer|min:1|max:6',
            'nilai'           => 'required|string|max:2',
        ], [
            'kode_matakuliah.required' => 'Kode matakuliah wajib diisi.',
            'kode_matakuliah.unique'   => 'Mata kuliah ini sudah diambil sebelumnya di transkrip mahasiswa ini!',
            'nama_matakuliah.required' => 'Nama matakuliah wajib diisi.',
            'sks.required'             => 'SKS wajib diisi.',
            'nilai.required'           => 'Nilai wajib diisi.',
        ]);

        Transkrip::create([
            'sarjana_id'      => $sarjana_id,
            'kode_matakuliah' => $request->kode_matakuliah,
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks'             => $request->sks,
            'nilai'           => $request->nilai,
        ]);

        return redirect()->route('sarjana.transkrip.index', $sarjana_id)
            ->with('success', 'Matakuliah berhasil ditambahkan ke transkrip!');
    }

    public function destroy($sarjana_id, $matakuliah_id)
    {
        $matakuliah = Transkrip::where('sarjana_id', $sarjana_id)->findOrFail($matakuliah_id);
        $matakuliah->delete();

        return redirect()->route('sarjana.transkrip.index', $sarjana_id)
            ->with('success', 'Matakuliah berhasil dihapus dari transkrip!');
    }
}
