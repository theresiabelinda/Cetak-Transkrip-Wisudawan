<?php

namespace App\Http\Controllers;

use App\Models\Doktor;
use App\Models\TranskripDoktor;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class DoktorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $doktors = Doktor::when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%')
                ->orWhere('nim', 'like', '%' . $search . '%');
        })
            ->orderBy('nim', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('backend.content.prodi-s3.doktor', compact('doktors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'  => 'required|unique:doktors,nim|max:50',
            'nama' => 'required|string|max:255',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.unique'    => 'NIM sudah terdaftar di sistem.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        Doktor::create([
            'nim'  => $request->nim,
            'nama' => $request->nama,
        ]);

        return redirect()->route('doktor.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim'  => 'required|max:50|unique:doktors,nim,' . $id,
            'nama' => 'required|string|max:255',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.unique'    => 'NIM sudah dipakai mahasiswa lain.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        $doktor = Doktor::findOrFail($id);
        $doktor->update([
            'nim'  => $request->nim,
            'nama' => $request->nama,
        ]);

        return redirect()->route('doktor.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $doktor = Doktor::findOrFail($id);
        $doktor->delete();

        return redirect()->route('doktor.index')->with('success', 'Data berhasil dihapus!');
    }

    public function updateDetail(Request $request, $id)
    {
        $doktor = Doktor::findOrFail($id);

        $request->validate([
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'nik'               => 'required|digits:16',
            'no_seri_transkrip' => 'required|string|max:100',
            'no_seri_ijazah'    => 'required|string|max:100',
            'tanggal_lulus'     => 'required|date',
            'judul_disertasi'     => 'required|string',
        ]);

        $doktor->update($request->all());

        return redirect()->route('doktor.index')
            ->with('success', 'Data detail kelulusan ' . $doktor->nama . ' berhasil diperbarui!');
    }

    public function cetak($id)
    {
        $doktor = Doktor::findOrFail($id);

        $transkrip_doktor = TranskripDoktor::where('doktor_id', $id)
            ->orderBy('kode_matakuliah', 'asc')
            ->get();

        $total_sks = $transkrip_doktor->sum('sks');
        $total_sks_bobot = $transkrip_doktor->sum(function($item) {
            return $item->sks_bobot;
        });
        $total_bobot = $transkrip_doktor->sum(function($item) {
            return $item->bobot;
        });

        $ip_kumulatif = $total_sks > 0 ? ($total_sks_bobot / $total_sks) : 0.00;
        $tanggal_format = $doktor->tanggal_lulus
            ? \Carbon\Carbon::parse($doktor->tanggal_lulus)->translatedFormat('d F Y')
            : \Carbon\Carbon::now()->translatedFormat('d F Y');

        $pdf = Pdf::loadView('backend.content.prodi-s3.cetak_transkrip3', compact(
            'doktor',
            'transkrip_doktor',
            'total_sks',
            'total_bobot',
            'total_sks_bobot',
            'ip_kumulatif',
            'tanggal_format'
        ))->setPaper([0, 0, 612, 936], 'portrait');

        return $pdf->stream('Transkrip_' . $doktor->nim . '.pdf');
    }

    public function cetakSurat($id)
    {
        $doktor = Doktor::findOrFail($id);
        $tanggal_sekarang = Carbon::now()->translatedFormat('d F Y');
        $pdf = Pdf::loadView('backend.content.prodi-s3.pdf_surats3', compact('doktor', 'tanggal_sekarang'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Surat_Pernyataan_' . $doktor->nim . '.pdf');
    }
}
