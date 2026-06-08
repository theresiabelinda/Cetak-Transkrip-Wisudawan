<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pernyataan Keabsahan Data Diri - {{ $magister->nama }}</title>
    <style>
        /* Mengimpor font khusus dari Google Fonts yang didukung oleh HTML-to-PDF */
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Cormorant+Garamond:ital,wght@1,500&display=swap');

        /* Mengatur ukuran kertas A4 dengan margin standar dokumen resmi */
        @page {
            size: a4;
            margin-top: 1.2cm;
            margin-right: 2cm;
            margin-left: 2cm;
            margin-bottom: 1.5cm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
            margin: 0;
            padding: 0;
            width: 100%;
            position: relative;
        }

        /* Watermark Logo: Diperbesar dan dibuat lebih kontras/terlihat */
        .watermark {
            position: absolute;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 14cm;  /* Diperbesar dari 11cm ke 14cm agar terlihat gagah di tengah kertas */
            height: 14cm;
            opacity: 0.12; /* Dinaikkan dari 0.05 ke 0.12 agar terlihat jelas namun teks tetap terbaca */
            z-index: -1000;
        }

        /* Struktur Header / Kop Surat Presisi */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .header-logo {
            width: 2.3cm;
            vertical-align: middle;
            text-align: left;
        }
        .header-logo img {
            width: 2.2cm;
            height: auto;
        }
        .header-text {
            text-align: center;
            vertical-align: middle;
            padding-right: 1.3cm;
        }

        /* 1. FONT NAMA KAMPUS: Menggunakan Cinzel (Sama persis tipis lebar berkaki seperti Engravers MT) */
        .header-text .nama-kampus {
            font-family: 'Cinzel', serif;
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 0;
            line-height: 1.2;
            color: #000;
        }

        /* 2. FONT BARIS KEDUA: Menggunakan Cormorant Garamond Italics (Anggun, T besar lebar & tinggi) */
        .header-text .sub-nama {
            font-family: 'Cormorant Garamond', serif;
            font-size: 14.5pt;
            font-style: italic;
            font-weight: 500;
            margin: 0;
            line-height: 1.1;
            color: #000;
        }

        .header-text .ayat-alkitab-id {
            font-family: "Times New Roman", Times, serif;
            font-size: 9.5pt;
            font-weight: bold;
            margin-top: 4px;
            margin-bottom: 0;
            letter-spacing: 0.2px;
        }
        .header-text .ayat-alkitab-en {
            font-family: "Times New Roman", Times, serif;
            font-size: 9.5pt;
            font-style: italic;
            font-weight: normal;
            margin: 0;
            letter-spacing: 0.2px;
        }
        .header-text .detail-prodi {
            font-family: "Times New Roman", Times, serif;
            font-size: 8.5pt;
            margin-top: 5px;
            margin-bottom: 0;
            line-height: 1.3;
        }

        /* Judul Dokumen */
        .judul-dokumen {
            font-size: 13pt;
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            margin-top: 20px;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }

        /* Paragraf dan Teks Umum */
        .paragraf-pengantar {
            text-align: justify;
            margin-bottom: 10px;
            text-indent: 0px;
        }

        /* Struktur Tabel Data Diri */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-left: 0.5cm;
            margin-bottom: 15px;
        }
        .table-data td {
            padding: 2.5px 0;
            vertical-align: top;
        }

        /* Blok Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }
        .ttd-waktu {
            margin-bottom: 20px;
        }
        .ttd-materai {
            font-size: 7.5pt;
            color: #444;
            border: 1px dashed #888;
            width: 2.2cm;
            height: 1.2cm;
            text-align: center;
            vertical-align: middle;
            margin-bottom: 25px;
            line-height: 1.1;
        }
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Watermark Latar Belakang (Lebih besar & lebih kontras) -->
<img class="watermark"
     src="data:image/png;base64,{{ base64_encode(@file_get_contents(public_path('assets/img/logo-hitam.jpeg'))) }}"
     alt="Watermark STTII">

<table class="header-table">
    <tr>
        <td class="header-logo">
            <img src="data:image/png;base64,{{ base64_encode(@file_get_contents(public_path('assets/img/logo.png'))) }}" alt="Logo STTII">
        </td>
        <td class="header-text">
            <div class="nama-kampus">SEKOLAH TINGGI TEOLOGI INJILI INDONESIA</div>
            <div class="sub-nama">The Evangelical Theological Seminary of Indonesia</div>
            <div class="ayat-alkitab-id">"BERITAKANLAH FIRMAN ALLAH ITU" II TIMOTIUS 4:2</div>
            <div class="ayat-alkitab-en">"Preach the Word of God" II Timothy 4:2</div>
            <div class="detail-prodi">
                Program S1 Teologi Terakreditasi BAN-PT No: 3818/SK/BAN-PT/Ak.Ppj/S/IX/2023<br>
                Program S2 Magister Teologi Terakreditasi BAN-PT No: 10576/SK/BAN-PT/Akred/M/VIII/2021<br>
                Program S3 Doktor Teologi Terakreditasi BAN-PT No: 563/SK/BAN-PT/Akred/D/I/2022
            </div>
        </td>
    </tr>
</table>

<div class="judul-dokumen">
    SURAT PERNYATAAN KEABSAHAN DATA DIRI
</div>

<p class="paragraf-pengantar">Saya yang bertandatangan di bawah ini:</p>

<table class="table-data">
    <tr>
        <td width="28%">Nama</td>
        <td width="2%">:</td>
        <td style="font-weight: bold;">{{ $magister->nama }}</td>
    </tr>
    <tr>
        <td>Tempat Tanggal Lahir</td>
        <td>:</td>
        <td>{{ $magister->tempat_lahir }}, {{ \Carbon\Carbon::parse($magister->tanggal_lahir)->translatedFormat('d F Y') }}</td>
    </tr>
    <tr>
        <td>NIM</td>
        <td>:</td>
        <td>{{ $magister->nim }}</td>
    </tr>
    <tr>
        <td>Program Studi</td>
        <td>:</td>
        <td>S2 Teologi (Akademik)</td>
    </tr>
    <tr>
        <td>Institusi</td>
        <td>:</td>
        <td>Sekolah Tinggi Teologi Injili Indonesia Yogyakarta</td>
    </tr>
</table>

<p class="paragraf-pengantar">
    Menyatakan bahwa data di bawah ini merupakan data yang benar untuk digunakan sebagai data ijazah dan transkrip nilai dengan rincian sebagai berikut:
</p>

<table class="table-data">
    <tr>
        <td width="28%">Nama</td>
        <td width="2%">:</td>
        <td style="font-weight: bold;">{{ $magister->nama }}</td>
    </tr>
    <tr>
        <td>Tempat Tanggal Lahir</td>
        <td>:</td>
        <td>{{ $magister->tempat_lahir }}, {{ \Carbon\Carbon::parse($magister->tanggal_lahir)->translatedFormat('d F Y') }}</td>
    </tr>
    <tr>
        <td>NIM</td>
        <td>:</td>
        <td>{{ $magister->nim }}</td>
    </tr>
    <tr>
        <td>Program Studi</td>
        <td>:</td>
        <td>S1 Teologi (Akademik)</td>
    </tr>
    <tr>
        <td>Institusi</td>
        <td>:</td>
        <td>Sekolah Tinggi Teologi Injili Indonesia Yogyakarta</td>
    </tr>
    <tr>
        <td>Nomor Ijazah</td>
        <td>:</td>
        <td>{{ $magister->no_seri_ijazah ?? '-' }}</td>
    </tr>
    <tr>
        <td>NIK</td>
        <td>:</td>
        <td>{{ $magister->nik ?? '-' }}</td>
    </tr>
    <tr>
        <td>Judul Tesis</td>
        <td>:</td>
        <td style="text-align: justify; padding-right: 0.5cm;">"{{ $magister->judul_tesis ?? '-' }}"</td>
    </tr>
    <tr>
        <td>SK Akreditasi Prodi</td>
        <td>:</td>
        <td>563/SK/BAN-PT/Akred/D/I/2022</td>
    </tr>
</table>

<p class="paragraf-pengantar" style="margin-top: 15px;">
    Demikian surat pernyataan ini saya buat, jika pada kemudian hari terdapat masalah terkait dengan data ijazah dan transkrip nilai saya, maka saya akan bertanggung jawab penuh.
</p>

<table class="ttd-container">
    <tr>
        <td width="65%"></td>
        <td width="35%">
            <div class="ttd-waktu">
                Yogyakarta, {{ \Carbon\Carbon::parse($tanggal_sekarang ?? now())->translatedFormat('d F Y') }}
            </div>

            <table class="ttd-materai">
                <tr>
                    <td>Materai<br>Rp. 10.000</td>
                </tr>
            </table>

            <div class="ttd-nama">
                {{ $magister->nama }}
            </div>
        </td>
    </tr>
</table>

</body>
</html>
