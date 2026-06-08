<?php

namespace App\Http\Controllers;

use App\Models\Sarjana;
use App\Models\Transkrip;
use App\Models\MatakuliahSarjana;
use Illuminate\Http\Request;

class TranskripController extends Controller
{
    public function index(Request $request, $sarjana_id)
    {
        $sarjana = Sarjana::findOrFail($sarjana_id);
        $matakuliahs = Transkrip::where('sarjana_id', $sarjana_id)
            ->when($request->search, function($query, $search) {
                return $query->where('nama_matakuliah', 'like', "%{$search}%")
                    ->orWhere('kode_matakuliah', 'like', "%{$search}%");
            })
            ->orderBy('kode_matakuliah', 'asc')
            ->paginate(15);

        $master_matakuliah = MatakuliahSarjana::orderBy('kode_matakuliah', 'asc')->get();
        $existing_transkrip = Transkrip::where('sarjana_id', $sarjana_id)->get()->keyBy('kode_matakuliah');

        return view('backend.content.transkrip', compact('sarjana', 'matakuliahs', 'master_matakuliah', 'existing_transkrip'));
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
            $master = MatakuliahSarjana::findOrFail($masterId);

            // Cari tahu apakah data transkrip untuk MK ini sudah ada sebelumnya
            $transkripExist = Transkrip::where('sarjana_id', $id)
                ->where('kode_matakuliah', $master->kode_matakuliah)
                ->first();

            if (isset($item['selected']) && !empty($item['nilai'])) {
                // JIKA DICENTANG DAN ADA NILAINYA
                $nilaiHuruf = strtoupper($item['nilai']);
                $bobot = $konversiBobot[$nilaiHuruf] ?? 0.00;
                $sksBobot = $master->sks * $bobot;

                if ($transkripExist) {
                    // Jika sudah ada tapi nilai huruf berubah, kita update nilainya
                    if ($transkripExist->nilai !== $nilaiHuruf) {
                        $transkripExist->update([
                            'nilai'     => $nilaiHuruf,
                            'bobot'     => $bobot,
                            'sks_bobot' => $sksBobot
                        ]);
                        $jumlahDiupdate++;
                    }
                } else {
                    // Jika belum ada, buat data transkrip baru
                    Transkrip::create([
                        'sarjana_id'      => $id,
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
                // JIKA UNCHECKED (ATAU DICENTANG TAPI NILAI DIKOSONGKAN): Hapus dari transkrip
                if ($transkripExist) {
                    $transkripExist->delete();
                    $jumlahDihapus++;
                }
            }
        }

        // Menyusun pesan sukses yang informatif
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
