<?php

namespace App\Http\Controllers;

use App\Models\Magister;
use App\Models\TranskripMagister;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MagisterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $magisters = Magister::when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%')
                ->orWhere('nim', 'like', '%' . $search . '%');
        })
            ->orderBy('nim', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('backend.content.prodi-s2.magister', compact('magisters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'  => 'required|unique:magisters,nim|max:50',
            'nama' => 'required|string|max:255',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.unique'    => 'NIM sudah terdaftar di sistem.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        // Menyimpan ke database
        Magister::create([
            'nim'  => $request->nim,
            'nama' => $request->nama,
        ]);

        return redirect()->route('magister.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim'  => 'required|max:50|unique:magisters,nim,' . $id,
            'nama' => 'required|string|max:255',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.unique'    => 'NIM sudah dipakai mahasiswa lain.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        $magister = Magister::findOrFail($id);
        $magister->update([
            'nim'  => $request->nim,
            'nama' => $request->nama,
        ]);

        return redirect()->route('magister.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $magister = Magister::findOrFail($id);
        $magister->delete();

        return redirect()->route('magister.index')->with('success', 'Data berhasil dihapus!');
    }

    public function updateDetail(Request $request, $id)
    {
        $magister = Magister::findOrFail($id);

        $request->validate([
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'nik'               => 'required|digits:16',
            'no_seri_transkrip' => 'required|string|max:100',
            'no_seri_ijazah'    => 'required|string|max:100',
            'tanggal_lulus'     => 'required|date',
            'judul_tesis'     => 'required|string',
        ]);

        $magister->update($request->all());

        return redirect()->route('magister.index')
            ->with('success', 'Data detail kelulusan ' . $magister->nama . ' berhasil diperbarui!');
    }

    public function cetak($id)
    {
        $magister = Magister::findOrFail($id);

        $transkrip_magister = TranskripMagister::where('magister_id', $id)
            ->orderBy('kode_matakuliah', 'asc')
            ->get();

        $total_sks = $transkrip_magister->sum('sks');
        $total_sks_bobot = $transkrip_magister->sum(function($item) {
            return $item->sks_bobot;
        });
        $total_bobot = $transkrip_magister->sum(function($item) {
            return $item->bobot;
        });

        $ip_kumulatif = $total_sks > 0 ? ($total_sks_bobot / $total_sks) : 0.00;
        $tanggal_format = $magister->tanggal_lulus
            ? \Carbon\Carbon::parse($magister->tanggal_lulus)->translatedFormat('d F Y')
            : \Carbon\Carbon::now()->translatedFormat('d F Y');

        $pdf = Pdf::loadView('backend.content.prodi-s2.cetak_transkrip2', compact(
            'magister',
            'transkrip_magister',
            'total_sks',
            'total_bobot',
            'total_sks_bobot',
            'ip_kumulatif',
            'tanggal_format'
        ))->setPaper([0, 0, 612, 936], 'portrait');

        return $pdf->stream('Transkrip_' . $magister->nim . '.pdf');
    }

    public function cetakSurat($id)
    {
        $magister = Magister::findOrFail($id);
        $tanggal_sekarang = Carbon::now()->translatedFormat('d F Y');
        $pdf = Pdf::loadView('backend.content.prodi-s2.pdf_surats2', compact('magister', 'tanggal_sekarang'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Surat_Pernyataan_' . $magister->nim . '.pdf');
    }
}
