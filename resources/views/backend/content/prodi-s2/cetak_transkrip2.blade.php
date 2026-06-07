<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Hasil Studi - {{ $sarjana->nama }}</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt; /* Sedikit dikecilkan untuk efisiensi ruang */
            line-height: 1.2;
            color: #000;
            /* PERBAIKAN: Mengurangi jarak kosong atas agar muat 1 halaman */
            padding-top: 1.0in;
            padding-left: 0.75in;
            padding-right: 0.75in;
            padding-bottom: 0.4in;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Teks Akreditasi Institusi & Prodi */
        .akreditasi-box {
            font-size: 9pt;
            text-align: center;
            margin-bottom: 10px;
            font-style: normal;
            line-height: 1.2;
        }

        /* Kotak Informasi Biodata Mahasiswa */
        .wrapper-biodata {
            width: 100%;
            border: 1px solid #000;
            padding: 4px 6px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        .table-biodata {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }
        .table-biodata td {
            padding: 1px 0;
            vertical-align: middle;
            white-space: nowrap;
        }

        /* Judul dokumen */
        .judul-dokumen {
            font-size: 10pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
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
            background-color: #e2e9eb;
            padding: 4px 2px;
            font-size: 8.5pt;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #000;
            white-space: nowrap;
        }

        /* PERBAIKAN: Padding td diperkecil agar baris lebih rapat & muat 1 lembar */
        .table-nilai td {
            border: none;
            padding: 1.5px 4px;
            font-size: 8.5pt;
        }

        /* Pembatas kecil di bawah list data utama sebelum summary */
        .row-pembatas-bawah td {
            background-color: #e2e9eb;
            height: 8px;
            padding: 0;
            border-top: 1px solid #000;
        }

        .table-nilai tr.row-summary td {
            font-weight: bold;
            padding: 3px 5px;
            font-size: 9pt;
        }

        /* Kotak Judul Tesis */
        .skripsi-box {
            width: 100%;
            border: 1px solid #000;
            padding: 4px 6px;
            margin-top: 8px;
            font-size: 9pt;
            box-sizing: border-box;
        }
        .skripsi-box .title {
            font-weight: bold;
            margin-bottom: 1px;
        }

        /* Tanda Tangan Kelulusan */
        .ttd-container {
            margin-top: 15px;
            width: 100%;
        }
        .ttd-waktu {
            margin-bottom: 45px; /* Sedikit dikurangi agar space naik */
            font-size: 9pt;
        }
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
            font-size: 9pt;
        }
        .ttd-jabatan {
            font-size: 9pt;
            margin-top: 1px;
        }
    </style>
</head>
<body>

<div class="akreditasi-box">
    Institusi Terakreditasi BAN-PT No: 615/SK/BAN-PT/Akred/PT/VII/2021<br>
    Program Studi Terakreditasi BAN PT No: 10576/SK/BAN-PT/Akred/M/VIII/2021
</div>

<div class="wrapper-biodata">
    <table class="table-biodata">
        <tr>
            <td width="20%">Nomor Induk Mahasiswa</td>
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
            <td>
                {{ $sarjana->tanggal_lulus ? \Carbon\Carbon::parse($sarjana->tanggal_lulus)->translatedFormat('d F Y') : '-' }}
            </td>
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
            <td class="text-center font-bold">{{ $item->kode_matakuliah }}</td>
            <td style="padding-left: 5px;">{{ $item->nama_matakuliah }}</td>
            <td class="text-center">{{ $item->sks }}</td>
            <td class="text-center font-bold">{{ strtoupper($item->nilai) }}</td>
            <td class="text-center">{{ number_format($item->bobot, 2, ',', '') }}</td>
            <td class="text-center font-bold">{{ number_format($item->sks_bobot, 2, ',', '') }}</td>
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
    <div class="title">Judul Tesis</div>
    <div class="content">
        "{{ $sarjana->judul_skripsi ?? 'Belum mengisi data judul skripsi / tesis.' }}"
    </div>
</div>

<table width="100%" class="ttd-container">
    <tr>
        <td width="60%"></td>
        <td width="40%" class="text-center">
            <!-- Nilai margin-bottom bisa Anda ubah (misal: 80px, 90px, atau 100px) untuk mengatur tinggi space tanda tangan -->
            <div class="ttd-waktu" style="margin-bottom: 90px;">
                Yogyakarta, {{ $tanggal_format }}
            </div>
            <div class="ttd-nama">
                Dr. Theophylus Doxa Ziraluo, M.Th.
            </div>
            <div class="ttd-jabatan">
                Kaprodi S2 Teologi (Akademik)
            </div>
        </td>
    </tr>
</table>

</body>
</html>
