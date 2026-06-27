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

        /* --- STRUKTUR KOP SURAT BARU --- */
        .header-kop {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .logo-container {
            width: 14%;
            vertical-align: middle;
            text-align: left;
        }

        .logo-kop {
            /* Sesuaikan path logo dengan sistem penyimpanan Laravel Anda (gunakan public_path jika menggunakan dompdf) */
            width: 80px;
            height: auto;
        }

        .text-container-kop {
            width: 86%;
            text-align: center;
            vertical-align: middle;
            color: #000;
        }

        /* Menggunakan font serif agar mirip dengan gaya Times New Roman pada gambar */
        .title-institusi {
            font-family: "Times New Roman", Times, serif;
            font-size: 22pt;
            font-weight: normal;
            letter-spacing: 0.5px;
            margin: 0;
            padding: 0;
            line-height: 1;
        }

        .subtitle-inggris {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            font-style: italic;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .quotes-alkitab {
            font-family: "Times New Roman", Times, serif;
            font-size: 9.5pt;
            margin: 0;
            padding: 0;
            line-height: 1.2;
        }

        .akreditasi-kop {
            font-family: "Times New Roman", Times, serif;
            font-size: 9pt;
            margin-top: 3px;
            line-height: 1.2;
        }

        /* Garis kembar khas Kop Surat bawah */
        .garis-kop {
            border-top: 2px solid #000;
            border-bottom: 0.5px solid #000;
            height: 2px;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        /* ---------------------------------- */

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Kotak Informasi Biodata Mahasiswa */
        .wrapper-biodata {
            width: 100%;
            border: 1px solid #000;
            padding: 3px 6px;
            margin-bottom: 15px;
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
            padding: 1px 0;
            vertical-align: middle;
        }

        /* Agar nama panjang otomatis turun kebawah secara rapi */
        .nama-mahasiswa-col {
            max-width: 300px;
            white-space: normal;
            word-break: break-word;
        }

        /* Judul dokumen */
        .judul-dokumen {
            font-size: 10pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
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

        .table-nilai th {
            background-color: #acb9ca;
            padding: 3px 2px;
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #000;
            white-space: nowrap;
        }

        .table-nilai td {
            border: none;
            padding: 1px 4px;
            font-size: 8.0pt;
            font-weight: bold;
        }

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

        /* Tanda Tangan Kelulusan */
        .ttd-container {
            margin-top: 15px;
            width: 100%;
            page-break-inside: avoid;
        }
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
        .font-bold-ttd {
            font-weight: bold !important;
        }
    </style>
</head>
<body>

<table class="header-kop">
    <tr>
        <td class="logo-container">
            <img src="{{ public_path('assets/img/logo.png') }}" class="logo-kop-large" alt="Logo">
        </td>
        <style>
            .logo-kop-large {
                width: 120px; /* Lebar diperbesar dari sebelumnya */
                height: auto;
            }
        </style>
        <td class="text-container-kop">
            <div class="title-institusi">SEKOLAH TINGGI TEOLOGI INJILI</div>
            <div class="subtitle-inggris">The Evangelical Theological Seminary of Indonesia</div>
            <div class="quotes-alkitab">“BERITAKANLAH FIRMAN ALLAH ITU” II TIMOTIUS 4:2</div>
            <div class="quotes-alkitab">“Preach the Word of God” II Timothy 4:2</div>
            <div class="akreditasi-kop">
                SK Akreditasi Institusi : Terakreditasi BAN PT No.: 615/SK/BAN-PT/Akred/PT/VII/2021<br>
                Program S1 Teologi : Terakreditasi BAN PT No.: 3818/SK/BAN-PT/Ak.Ppj/S/IX/2023
            </div>
        </td>
    </tr>
</table>

<div class="garis-kop"></div>


<div class="wrapper-biodata">
    <table class="table-biodata">
        <tr>
            <td width="22%">Nomor Induk Mahasiswa</td>
            <td width="2%">:</td>
            <td>{{ $sarjana->nim }}</td>
            <td width="4%"></td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td class="nama-mahasiswa-col">{{ $sarjana->nama }}</td>
            <td></td>
        </tr>
    </table>
</div>

<div class="judul-dokumen">
    TRANSKRIP NILAI SEMENTARA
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

<table width="100%" class="ttd-container">
    <tr>
        <td width="60%"></td>
        <td width="40%" class="text-center">
            <div class="ttd-waktu font-bold-ttd">
                Yogyakarta, {{ $tanggal_format }}
            </div>
            <div class="ttd-nama">
                Anon Dwi Saputro, M.Th.
            </div>
            <div class="ttd-jabatan font-bold-ttd">
                Kaprodi S1 Teologi (Akademik)
            </div>
        </td>
    </tr>
</table>

</body>
</html>
