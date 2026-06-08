<?php

namespace App\Http\Controllers;

use App\Models\Doktor;
use App\Models\MatakuliahDoktor;
use App\Models\TranskripDoktor;
use Illuminate\Http\Request;

class TranskripDoktorController extends Controller
{
    public function index(Request $request, $doktor_id)
    {
        $doktor = Doktor::findOrFail($doktor_id);
        $keyword = $request->input('search');

        $matakuliahs = TranskripDoktor::where('doktor_id', $doktor_id)
            ->when($keyword, function ($query, $keyword) {
                return $query->where(function ($innerQuery) use ($keyword) {
                    $innerQuery->where('kode_matakuliah', 'LIKE', "%{$keyword}%")
                        ->orWhere('nama_matakuliah', 'LIKE', "%{$keyword}%");
                });
            })
            ->orderBy('kode_matakuliah', 'asc')
            ->paginate(15)
            ->withQueryString();

        $master_matakuliah = MatakuliahDoktor::orderBy('kode_matakuliah', 'asc')->get();

        // Mengambil data transkrip doktor yang ada saat ini untuk check/uncheck otomatis di modal
        $existing_transkrip = TranskripDoktor::where('doktor_id', $doktor_id)->get()->keyBy('kode_matakuliah');

        return view('backend.content.prodi-s3.transkrip',
            compact('doktor', 'matakuliahs', 'master_matakuliah', 'existing_transkrip'));
    }

    public function store(Request $request, $doktor_id)
    {
        $request->validate([
            'kode_matakuliah' => [
                'required',
                'string',
                'max:50',
                \Illuminate\Validation\Rule::unique('transkrip_doktor')->where(function ($query) use ($doktor_id) {
                    return $query->where('doktor_id', $doktor_id);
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

        TranskripDoktor::create([
            'doktor_id'      => $doktor_id,
            'kode_matakuliah' => $request->kode_matakuliah,
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks'             => $request->sks,
            'nilai'           => $request->nilai,
        ]);

        return redirect()->route('doktor.transkrip.index', $doktor_id)
            ->with('success', 'Matakuliah berhasil ditambahkan ke transkrip!');
    }

    public function destroy($doktor_id, $matakuliah_id)
    {
        $matakuliah = TranskripDoktor::where('doktor_id', $doktor_id)->findOrFail($matakuliah_id);
        $matakuliah->delete();

        return redirect()->route('doktor.transkrip.index', $doktor_id)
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
            $master = MatakuliahDoktor::findOrFail($masterId);

            $transkripExist = TranskripDoktor::where('doktor_id', $id)
                ->where('kode_matakuliah', $master->kode_matakuliah)
                ->first();

            // Jika dicentang dan nilai hurufnya diisi
            if (isset($item['selected']) && !empty($item['nilai'])) {
                $nilaiHuruf = strtoupper($item['nilai']);
                $bobot = $konversiBobot[$nilaiHuruf] ?? 0.00;
                $sksBobot = $master->sks * $bobot;

                if ($transkripExist) {
                    // Update kalau nilainya beda
                    if ($transkripExist->nilai !== $nilaiHuruf) {
                        $transkripExist->update([
                            'nilai'     => $nilaiHuruf,
                            'bobot'     => $bobot,
                            'sks_bobot' => $sksBobot
                        ]);
                        $jumlahDiupdate++;
                    }
                } else {
                    // Buat baru jika belum ada di transkrip
                    TranskripDoktor::create([
                        'doktor_id'       => $id,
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
                // Jika uncheck tapi datanya dulu ada di transkrip, maka dihapus
                if ($transkripExist) {
                    $transkripExist->delete();
                    $jumlahDihapus++;
                }
            }
        }

        // Menyusun feedback alert flash session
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


