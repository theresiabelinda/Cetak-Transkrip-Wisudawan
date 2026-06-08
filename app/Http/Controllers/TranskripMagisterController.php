<?php

namespace App\Http\Controllers;

use App\Models\Magister;
use App\Models\MatakuliahMagister;
use App\Models\Transkrip;
use App\Models\TranskripMagister;
use Illuminate\Http\Request;

class TranskripMagisterController extends Controller
{
    public function index(Request $request, $magister_id)
    {
        $magister = Magister::findOrFail($magister_id);
        $keyword = $request->input('search');

        $matakuliahs = TranskripMagister::where('magister_id', $magister_id)
            ->when($keyword, function ($query, $keyword) {
                return $query->where(function ($innerQuery) use ($keyword) {
                    $innerQuery->where('kode_matakuliah', 'LIKE', "%{$keyword}%")
                        ->orWhere('nama_matakuliah', 'LIKE', "%{$keyword}%");
                });
            })
            ->orderBy('kode_matakuliah', 'asc')
            ->paginate(15)
            ->withQueryString();

        $master_matakuliah = MatakuliahMagister::orderBy('kode_matakuliah', 'asc')->get();

        // PERBAIKAN: Ambil transkrip aktif untuk melacak status centang di modal S2
        $existing_transkrip = TranskripMagister::where('magister_id', $magister_id)->get()->keyBy('kode_matakuliah');

        return view('backend.content.prodi-s2.transkrip',
            compact('magister', 'matakuliahs', 'master_matakuliah', 'existing_transkrip'));
    }

    public function store(Request $request, $magister_id)
    {
        $request->validate([
            'kode_matakuliah' => [
                'required',
                'string',
                'max:50',
                \Illuminate\Validation\Rule::unique('transkrip_magister')->where(function ($query) use ($magister_id) {
                    return $query->where('magister_id', $magister_id);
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

        TranskripMagister::create([
            'magister_id'      => $magister_id,
            'kode_matakuliah' => $request->kode_matakuliah,
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks'             => $request->sks,
            'nilai'           => $request->nilai,
        ]);

        return redirect()->route('magister.transkrip.index', $magister_id)
            ->with('success', 'Matakuliah berhasil ditambahkan ke transkrip!');
    }

    public function destroy($magister_id, $matakuliah_id)
    {
        $matakuliah = TranskripMagister::where('magister_id', $magister_id)->findOrFail($matakuliah_id);
        $matakuliah->delete();

        return redirect()->route('magister.transkrip.index', $magister_id)
            ->with('success', 'Matakuliah berhasil dihapus dari transkrip!');
    }

    public function storeBatch(Request $request, $id)
    {
        $request->validate([
            'matakuliah' => 'required|array',
        ], [
            'matakuliah.required' => 'Anda belum memilih matakuliah apa pun.',
        ]);

        $konversiBobot = [
            'A'  => 4.00, 'A-' => 3.70,
            'B+' => 3.30, 'B'  => 3.00, 'B-' => 2.70,
            'C+' => 2.30, 'C'  => 2.00, 'C-' => 1.70,
            'D'  => 1.00, 'E'  => 0.00
        ];

        $jumlahDisimpan = 0;
        $jumlahDiupdate = 0;
        $jumlahDihapus = 0;

        foreach ($request->matakuliah as $masterId => $item) {
            $master = MatakuliahMagister::findOrFail($masterId);

            $transkripExist = TranskripMagister::where('magister_id', $id)
                ->where('kode_matakuliah', $master->kode_matakuliah)
                ->first();

            if (isset($item['selected']) && !empty($item['nilai'])) {
                $nilaiHuruf = strtoupper($item['nilai']);
                $bobot = $konversiBobot[$nilaiHuruf] ?? 0.00;
                $sksBobot = $master->sks * $bobot;

                if ($transkripExist) {
                    if ($transkripExist->nilai !== $nilaiHuruf) {
                        $transkripExist->update([
                            'nilai'     => $nilaiHuruf,
                            'bobot'     => $bobot,
                            'sks_bobot' => $sksBobot
                        ]);
                        $jumlahDiupdate++;
                    }
                } else {
                    TranskripMagister::create([
                        'magister_id'     => $id,
                        'kode_matakuliah' => $master->kode_matakuliah,
                        'nama_matakuliah' => $master->nama_matakuliah,
                        'sks'             => $master->sks,
                        'nilai'           => $nilaiHuruf,
                        'bobot'           => $bobot,
                        'sks_bobot'       => $sksBobot,
                    ]);
                    $jumlahDisimpan++;
                }
            } else {
                if ($transkripExist) {
                    $transkripExist->delete();
                    $jumlahDihapus++;
                }
            }
        }

        $pesan = [];
        if ($jumlahDisimpan > 0) $pesan[] = "{$jumlahDisimpan} data baru ditambahkan";
        if ($jumlahDiupdate > 0) $pesan[] = "{$jumlahDiupdate} nilai diperbarui";
        if ($jumlahDihapus > 0)  $pesan[] = "{$jumlahDihapus} mata kuliah dihapus";

        if (count($pesan) > 0) {
            return redirect()->back()->with('success', implode(', ', $pesan) . '!');
        }

        return redirect()->back()->with('success', 'Tidak ada perubahan data transkrip.');
    }
}
