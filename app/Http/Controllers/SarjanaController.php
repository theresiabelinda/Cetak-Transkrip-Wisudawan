<?php

namespace App\Http\Controllers;

use App\Models\Sarjana;
use App\Models\Transkrip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SarjanaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $sarjanas = Sarjana::when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%')
                ->orWhere('nim', 'like', '%' . $search . '%');
        })
            ->orderBy('nim', 'asc') //
            ->paginate(15)
            ->withQueryString();

        return view('backend.content.sarjana', compact('sarjanas'));
    }

    public function store(Request $request)
    {
        // Validasi inputan form
        $request->validate([
            'nim'  => 'required|unique:sarjanas,nim|max:50',
            'nama' => 'required|string|max:255',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.unique'    => 'NIM sudah terdaftar di sistem.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        // Menyimpan ke database
        Sarjana::create([
            'nim'  => $request->nim,
            'nama' => $request->nama,
        ]);

        return redirect()->route('sarjana.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        // Validasi input form edit
        $request->validate([
            'nim'  => 'required|max:50|unique:sarjanas,nim,' . $id,
            'nama' => 'required|string|max:255',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.unique'    => 'NIM sudah dipakai mahasiswa lain.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        $sarjana = Sarjana::findOrFail($id);
        $sarjana->update([
            'nim'  => $request->nim,
            'nama' => $request->nama,
        ]);

        return redirect()->route('sarjana.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $sarjana = Sarjana::findOrFail($id);
        $sarjana->delete();

        return redirect()->route('sarjana.index')->with('success', 'Data berhasil dihapus!');
    }

    public function updateDetail(Request $request, $id)
    {
        $sarjana = Sarjana::findOrFail($id);

        $request->validate([
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'nik'               => 'required|digits:16',
            'no_seri_transkrip' => 'required|string|max:100',
            'no_seri_ijazah'    => 'required|string|max:100',
            'tanggal_lulus'     => 'required|date',
            'judul_skripsi'     => 'required|string',
        ]);

        $sarjana->update($request->all());

        return redirect()->route('sarjana.index')
            ->with('success', 'Data detail kelulusan ' . $sarjana->nama . ' berhasil diperbarui!');
    }

    public function cetak($id)
    {
        $sarjana = Sarjana::findOrFail($id);

        $transkrip = Transkrip::where('sarjana_id', $id)
            ->orderBy('kode_matakuliah', 'asc')
            ->get();

        $total_sks = $transkrip->sum('sks');
        $total_sks_bobot = $transkrip->sum(function($item) {
            return $item->sks_bobot;
        });
        $total_bobot = $transkrip->sum(function($item) {
            return $item->bobot;
        });

        $ip_kumulatif = $total_sks > 0 ? ($total_sks_bobot / $total_sks) : 0.00;
        $tanggal_format = $sarjana->tanggal_lulus
            ? \Carbon\Carbon::parse($sarjana->tanggal_lulus)->translatedFormat('d F Y')
            : \Carbon\Carbon::now()->translatedFormat('d F Y');

        $pdf = Pdf::loadView('backend.content.cetak_transkrip1', compact(
            'sarjana',
            'transkrip',
            'total_sks',
            'total_bobot',
            'total_sks_bobot',
            'ip_kumulatif',
            'tanggal_format'
        ))->setPaper([0, 0, 612, 936], 'portrait');

        return $pdf->stream('Transkrip_' . $sarjana->nim . '.pdf');
    }

    public function cetakSurat($id)
    {
        $sarjana = Sarjana::findOrFail($id);
        $tanggal_sekarang = Carbon::now()->translatedFormat('d F Y');
        $pdf = Pdf::loadView('backend.content.pdf_surats1', compact('sarjana', 'tanggal_sekarang'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Surat_Pernyataan_' . $sarjana->nim . '.pdf');
    }

    public function cetakSementara($id)
    {
        $sarjana = Sarjana::findOrFail($id);

        $transkrip = Transkrip::where('sarjana_id', $id)
            ->orderBy('kode_matakuliah', 'asc')
            ->get();

        $total_sks = $transkrip->sum('sks');
        $total_sks_bobot = $transkrip->sum(function($item) {
            return $item->sks_bobot;
        });
        $total_bobot = $transkrip->sum(function($item) {
            return $item->bobot;
        });

        $ip_kumulatif = $total_sks > 0 ? ($total_sks_bobot / $total_sks) : 0.00;
        $tanggal_format = \Carbon\Carbon::now()->translatedFormat('j F Y');
        // ----------------------

        $pdf = Pdf::loadView('backend.content.pdf-sementara', compact(
            'sarjana',
            'transkrip',
            'total_sks',
            'total_bobot',
            'total_sks_bobot',
            'ip_kumulatif',
            'tanggal_format'
        ))->setPaper([0, 0, 612, 936], 'portrait');

        return $pdf->stream('Transkrip_Sementara_' . $sarjana->nim . '.pdf');
    }
}
