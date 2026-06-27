<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Hasil Studi - {{ $sarjana->nama }}</title>
    <style>
        /* Mengatur ukuran kertas F4, margin samping, dan margin bawah 0.5cm */
        @page {
            size: 8.5in 13in;
            margin-top: 1cm;
            margin-right: 1.3cm;
            margin-left: 1.5cm;
            margin-bottom: 0.5cm;
        }

        body {
            font-family: "Consolas", Monaco, monospace;
            font-size: 8.5pt;
            line-height: 1.15;
            color: #000;
            margin: 0;
            padding: 0;
            width: 100%;
        }

        /* Jarak kosong atas untuk memuat Kop Surat fisik (Margin 1cm + Spacer 3.2cm = Total 4.2cm) */
        .spacer-kop {
            height: 3.2cm;
            width: 100%;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        .akreditasi-box {
            font-family: "Consolas", Monaco, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            text-align: left;
            line-height: 1.3;
            width: 100%;
            margin: 0;
            margin-top: -3px;
            margin-left: 4.2cm; /* Digeser ke kiri 2 tab (dari 5.2cm berkurang 1cm) */
            display: block;
            margin-bottom: 5px; /* Jarak ke tulisan akreditasi prodi */
        }

        /* Kelas untuk Akreditasi Program Studi */
        .prodi-box {
            font-family: "Consolas", Monaco, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            text-align: center; /* Membuat teks rata tengah */
            width: 100%;
            display: block;
            margin-top: 20px;      /* Menurunkan posisi tulisan prodi ke bawah */
            margin-bottom: 0.5cm;  /* Dipersempit agar jarak ke biodata di bawahnya tetap ideal */
        }

        /* PERBAIKAN: Khusus baris institusi ditambah 1 tab ke kanan (~0.5cm) */
        .tab-ekstra {
            display: inline-block;
            margin-left: 0.5cm;
        }

        /* Kotak Informasi Biodata Mahasiswa */
        .wrapper-biodata {
            width: 100%;
            border: 1px solid #000;
            padding: 3px 6px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        /* Teks di dalam kotak data diri tetap Bold */
        .table-biodata {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            font-weight: bold;
        }
        .table-biodata td {
            padding: 0.5px 0;
            vertical-align: middle;
            white-space: nowrap;
        }

        /* Judul dokumen */
        .judul-dokumen {
            font-size: 10pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        /* Karakteristik Tabel Nilai */
        .table-nilai {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
        }

        /* Warna kolom disesuaikan dengan gambar RGB (172, 185, 202) -> #acb9ca */
        .table-nilai th {
            background-color: #acb9ca;
            padding: 3px 2px;
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #000;
            white-space: nowrap;
        }

        /* PERUBAHAN: Ukuran disesuaikan jadi 8.0pt (tidak terlalu besar) dan seluruh kolom otomatis BOLD */
        .table-nilai td {
            border: none;
            padding: 0.5px 4px;
            font-size: 8.0pt;
            font-weight: bold;
        }

        /* Warna pembatas bawah disesuaikan dengan gambar -> #acb9ca */
        .row-pembatas-bawah td {
            background-color: #acb9ca;
            height: 5px;
            padding: 0;
            border-top: 1px solid #000;
        }

        .table-nilai tr.row-summary td {
            font-weight: bold;
            padding: 1px 5px;
            font-size: 8.5pt;
        }

        /* Kotak Judul Tesis */
        .skripsi-box {
            width: 100%;
            border: 1px solid #000;
            padding: 4px 6px;
            margin-top: 4px;
            font-size: 8pt;
            box-sizing: border-box;
            page-break-inside: avoid;
        }
        .skripsi-box .title {
            font-weight: bold;
            margin-bottom: 1px;
        }

        /* Tanda Tangan Kelulusan dengan jarak longgar aman 1 halaman */
        .ttd-container {
            margin-top: 10px;
            width: 100%;
            page-break-inside: avoid;
        }
        /* Jarak TTD diperlebar (75px), cukup jauh dan aman untuk F4 1 halaman */
        .ttd-waktu {
            margin-bottom: 75px;
            font-size: 8pt;
        }
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
            font-size: 8pt;
        }
        .ttd-jabatan {
            font-size: 8pt;
            margin-top: 1px;
        }
        /* Custom class untuk mem-bold blok tanda tangan */
        .font-bold-ttd {
            font-weight: bold !important;
        }
    </style>
</head>
<body>

<div class="spacer-kop"></div>

<div class="akreditasi-box">
    <span class="tab-ekstra">Institusi Terakreditasi BAN-PT No: 615/SK/BAN-PT/Akred/PT/VII/2021</span>
</div>

<div class="prodi-box">
    Program Studi Terakreditasi BAN PT No: 3818/SK/BAN-PT/Ak.Ppj/S/IX/2023
</div>

<div class="wrapper-biodata">
    <table class="table-biodata">
        <tr>
            <td width="22%">Nomor Induk Mahasiswa</td>
            <td width="2%">:</td>
            <td>{{ $sarjana->nim }}</td>

            <td width="4%"></td>

            <td width="18%">No. Seri Transkrip</td>
            <td width="2%">:</td>
            <td width="23%">{{ $sarjana->no_seri_transkrip ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td>{{ $sarjana->nama }}</td>

            <td></td>

            <td>No. Seri Ijazah</td>
            <td>:</td>
            <td>{{ $sarjana->no_seri_ijazah ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>
                @if($sarjana->tempat_lahir && $sarjana->tanggal_lahir)
                    {{ $sarjana->tempat_lahir }}, {{ \Carbon\Carbon::parse($sarjana->tanggal_lahir)->translatedFormat('d F Y') }}
                @else
                    -
                @endif
            </td>

            <td></td>

            <td>Tanggal Lulus</td>
            <td>:</td>
            <td>22 Juni 2026</td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $sarjana->nik ?? '-' }}</td>

            <td colspan="4"></td>
        </tr>
    </table>
</div>

<div class="judul-dokumen">
    TRANSKRIP HASIL STUDI MAHASISWA
</div>

<table class="table-nilai">
    <thead>
    <tr>
        <th width="5%">NO</th>
        <th width="20%">KODE MATA KULIAH</th>
        <th width="43%" style="text-align: left; padding-left: 5px;">NAMA MATA KULIAH</th>
        <th width="7%">SKS</th>
        <th width="7%">NILAI</th>
        <th width="8%">BOBOT</th>
        <th width="10%">SKS.BOBOT</th>
    </tr>
    </thead>
    <tbody>
    @forelse($transkrip as $index => $item)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">{{ $item->kode_matakuliah }}</td>
            <td style="padding-left: 5px;">{{ $item->nama_matakuliah }}</td>
            <td class="text-center">{{ $item->sks }}</td>
            <td class="text-center">{{ strtoupper($item->nilai) }}</td>
            <td class="text-center">{{ number_format($item->bobot, 2, ',', '') }}</td>
            <td class="text-center">{{ number_format($item->sks_bobot, 2, ',', '') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center" style="font-style: italic; padding: 10px; font-weight: normal;">
                Belum ada data nilai transkrip mata kuliah.
            </td>
        </tr>
    @endforelse

    <tr class="row-pembatas-bawah">
        <td colspan="3"></td>
        <td class="text-center font-bold" style="font-size: 8pt;">{{ $total_sks }}</td>
        <td colspan="2"></td>
        <td class="text-center font-bold" style="font-size: 8pt;">{{ number_format($total_sks_bobot, 2, ',', '') }}</td>
    </tr>

    <tr class="row-summary">
        <td colspan="3" style="text-align: left; padding-left: 5px; padding-top: 4px;">SKS TOTAL</td>
        <td class="text-center" style="padding-top: 4px;">{{ $total_sks }}</td>
        <td colspan="3" style="padding-top: 4px;"></td>
    </tr>
    <tr class="row-summary">
        <td colspan="3" style="text-align: left; padding-left: 5px;">IP KUMULATIF</td>
        <td colspan="4" class="text-left" style="padding-left: 5px;">{{ number_format($ip_kumulatif, 2, ',', '') }}</td>
    </tr>
    </tbody>
</table>

<div class="skripsi-box">
    <div class="title font-bold">Judul Skripsi</div>
    <div class="content font-bold">
        "{{ $sarjana->judul_skripsi ?? 'Belum mengisi data judul skripsi / tesis.' }}"
    </div>
</div>

<table width="100%" class="ttd-container">
    <tr>
        <td width="60%"></td>
        <td width="40%" class="text-center">
            <div class="ttd-waktu font-bold-ttd">
                Yogyakarta, 1 Agustus 2026
            </div>
            <div class="ttd-nama">
                Dr. Anon Dwi Saputro, M.Th.
            </div>
            <div class="ttd-jabatan font-bold-ttd">
                Kaprodi S1 Teologi (Akademik)
            </div>
        </td>
    </tr>
</table>

</body>
</html>
