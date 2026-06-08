<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Hasil Studi - {{ $doktor->nama }}</title>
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
            font-size: 9.5pt; /* Menjaga ukuran font dasar tetap besar */
            line-height: 1.2;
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

        /* PERBAIKAN: Dikembalikan ke ukuran awal (8.5pt) */
        .akreditasi-box {
            font-family: "Consolas", Monaco, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            text-align: left;
            line-height: 1.3;
            width: 100%;
            margin: 0;
            margin-left: 5.2cm; /* Baseline posisi 8x tab */
            display: block;
            margin-bottom: 1cm; /* Jarak tepat 1cm ke kotak biodata mahasiswa */
        }

        /* Khusus baris institusi ditambah 1 tab ke kanan (~0.5cm) */
        .tab-ekstra {
            display: inline-block;
            margin-left: 0.5cm;
        }

        /* Kotak Informasi Biodata Mahasiswa */
        .wrapper-biodata {
            width: 100%;
            border: 1px solid #000;
            padding: 4px 6px;
            margin-bottom: 12px;
            box-sizing: border-box;
        }

        /* Teks di dalam kotak data diri tetap besar & Bold */
        .table-biodata {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            font-weight: bold;
        }
        .table-biodata td {
            padding: 1px 0;
            vertical-align: middle;
            white-space: nowrap;
        }

        /* Judul dokumen ukuran 12pt */
        .judul-dokumen {
            font-size: 12pt;
            font-weight: bold;
            text-align: center;
            margin-top: 14px;
            margin-bottom: 12px;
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

        /* Header tabel ukuran 9.5pt */
        .table-nilai th {
            background-color: #acb9ca;
            padding: 5px 2px;
            font-size: 9.5pt;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #000;
            white-space: nowrap;
        }

        /* Isi tabel nilai ukuran 9.5pt */
        .table-nilai td {
            border: none;
            padding: 3px 4px;
            font-size: 9.5pt;
        }

        /* Warna pembatas bawah disesuaikan dengan gambar -> #acb9ca */
        .row-pembatas-bawah td {
            background-color: #acb9ca;
            height: 5px;
            padding: 0;
            border-top: 1px solid #000;
        }

        /* Bagian summary total & IP diperbesar ke 10pt */
        .table-nilai tr.row-summary td {
            font-weight: bold;
            font-size: 10pt;
        }

        /* Jarak agak jauh antara tulisan SKS total dengan batas tabel atas */
        .jarak-summary-top {
            padding-top: 15px !important;
        }

        /* Kotak Judul disertasi ukuran 9.5pt */
        .disertasi-box {
            width: 100%;
            border: 1px solid #000;
            padding: 6px 8px;
            margin-top: 8px;
            font-size: 9.5pt;
            box-sizing: border-box;
            page-break-inside: avoid;
        }
        .disertasi-box .title {
            font-weight: bold;
            margin-bottom: 3px;
        }

        /* Jarak agak jauh dari tabel judul disertasi menuju tulisan Yogyakarta (45px) */
        .ttd-container {
            margin-top: 45px;
            width: 100%;
            page-break-inside: avoid;
        }

        /* Font blok TTD (Waktu, Nama, Jabatan) ukuran 10pt */
        .ttd-waktu {
            margin-bottom: 80px;
            font-size: 10pt;
        }
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
            font-size: 10pt;
        }
        .ttd-jabatan {
            font-size: 10pt;
            margin-top: 2px;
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
    <span class="tab-ekstra">Institusi Terakreditasi BAN-PT No: 615/SK/BAN-PT/Akred/PT/VII/2021</span><br>
    Program Studi Terakreditasi BAN PT No: 10576/SK/BAN-PT/Akred/M/VIII/2021
</div>

<div class="wrapper-biodata">
    <table class="table-biodata">
        <tr>
            <td width="22%">Nomor Induk Mahasiswa</td>
            <td width="2%">:</td>
            <td>{{ $doktor->nim }}</td>

            <td width="4%"></td>

            <td width="18%">No. Seri Transkrip</td>
            <td width="2%">:</td>
            <td width="23%">{{ $doktor->no_seri_transkrip ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td>{{ $doktor->nama }}</td>

            <td></td>

            <td>No. Seri Ijazah</td>
            <td>:</td>
            <td>{{ $doktor->no_seri_ijazah ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>
                @if($doktor->tempat_lahir && $doktor->tanggal_lahir)
                    {{ $doktor->tempat_lahir }}, {{ \Carbon\Carbon::parse($doktor->tanggal_lahir)->translatedFormat('d F Y') }}
                @else
                    -
                @endif
            </td>

            <td></td>

            <td>Tanggal Lulus</td>
            <td>:</td>
            <td>
                {{ $doktor->tanggal_lulus ? \Carbon\Carbon::parse($doktor->tanggal_lulus)->translatedFormat('d F Y') : '-' }}
            </td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $doktor->nik ?? '-' }}</td>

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
    @forelse($transkrip_doktor as $index => $item)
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
            <td colspan="7" class="text-center" style="font-style: italic; padding: 10px;">
                Belum ada data nilai transkrip mata kuliah.
            </td>
        </tr>
    @endforelse

    <tr class="row-pembatas-bawah">
        <td colspan="3"></td>
        <td class="text-center font-bold" style="font-size: 9.5pt;">{{ $total_sks }}</td>
        <td colspan="2"></td>
        <td class="text-center font-bold" style="font-size: 9.5pt;">{{ number_format($total_sks_bobot, 2, ',', '') }}</td>
    </tr>

    <tr class="row-summary">
        <td colspan="3" class="jarak-summary-top" style="text-align: left; padding-left: 5px;">SKS TOTAL</td>
        <td class="text-center jarak-summary-top">{{ $total_sks }}</td>
        <td colspan="3" class="jarak-summary-top"></td>
    </tr>
    <tr class="row-summary">
        <td colspan="3" style="text-align: left; padding-left: 5px;">IP KUMULATIF</td>
        <td colspan="4" class="text-left" style="padding-left: 5px;">{{ number_format($ip_kumulatif, 2, ',', '') }}</td>
    </tr>
    </tbody>
</table>

<div class="disertasi-box">
    <div class="title font-bold">Judul Disertasi</div>
    <div class="content font-bold">
        "{{ $doktor->judul_disertasi ?? 'Belum mengisi data judul disertasi.' }}"
    </div>
</div>

<table width="100%" class="ttd-container">
    <tr>
        <td width="60%"></td>
        <td width="40%" class="text-center">
            <div class="ttd-waktu font-bold-ttd">
                Yogyakarta, {{ $tanggal_format }}
            </div>
            <div class="ttd-nama">
                Dr. Theophylus Doxa Ziraluo, M.Th.
            </div>
            <div class="ttd-jabatan font-bold-ttd">
                Kaprodi S2 Teologi (Akademik)
            </div>
        </td>
    </tr>
</table>

</body>
</html>
