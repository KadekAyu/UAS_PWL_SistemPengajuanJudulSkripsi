<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pengesahan Judul Skripsi</title>

    <style>
        @page {
            size: A4;
            margin: 2.5cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }

        .header h3,
        .header h2 {
            margin: 2px 0;
        }

        .header h3 {
            font-size: 13pt;
        }

        .header h2 {
            font-size: 14pt;
        }

        .header p {
            font-size: 10pt;
            margin: 3px 0;
        }

        .judul-surat {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul-surat h3 {
            text-decoration: underline;
            margin-bottom: 5px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .details td {
            padding: 5px 0;
            vertical-align: top;
        }

        .details td:first-child {
            width: 190px;
        }

        .footer {
            width: 300px;
            margin-top: 45px;
            margin-left: auto;
            text-align: center;
        }

        .ttd {
            margin-top: 65px;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <h3>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h3>
        <h3>UNIVERSITAS LAMPUNG</h3>
        <h2>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</h2>
        <h2>PROGRAM STUDI ILMU KOMPUTER</h2>
        <p>Jl. Prof. Dr. Soemantri Brodjonegoro No. 1 Bandar Lampung</p>
    </div>

    <div class="judul-surat">
        <h3>SURAT KETERANGAN PENGESAHAN JUDUL SKRIPSI</h3>
        <p>
            Nomor:
            {{ $surat->nomor_sk ?? '-' }}
        </p>
    </div>

    <div>
        <p>
            Ketua Program Studi Ilmu Komputer Universitas Lampung dengan ini
            menerangkan bahwa mahasiswa berikut:
        </p>

        <table class="details">
            <tr>
                <td>Nama Mahasiswa</td>
                <td>: <strong>{{ $user->name }}</strong></td>
            </tr>

            <tr>
                <td>NPM</td>
                <td>: <strong>{{ $user->npm }}</strong></td>
            </tr>

            <tr>
                <td>Program Studi</td>
                <td>: Ilmu Komputer (S1)</td>
            </tr>

            <tr>
                <td>Judul Skripsi Disetujui</td>
                <td>: <strong>{{ $pengajuan->judul }}</strong></td>
            </tr>
        </table>

        <p>
            Judul skripsi tersebut telah disetujui dan disahkan untuk
            dilanjutkan ke tahap penyusunan proposal dan penelitian
            dengan dosen pembimbing sebagai berikut:
        </p>

        <ol>
            <li>
                <strong>{{ $pengajuan->dospem_1_nama ?? '-' }}</strong>
                (Pembimbing 1)
            </li>
            <li>
                <strong>{{ $pengajuan->dospem_2_nama ?? '-' }}</strong>
                (Pembimbing 2)
            </li>
        </ol>

        <p>
            Demikian surat keterangan pengesahan ini diterbitkan agar
            dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    <div class="footer">
        <p>
            Bandar Lampung,
            {{ \Carbon\Carbon::parse($surat->tanggal_disetujui)->translatedFormat('d F Y') }}
        </p>

        <p>Ketua Program Studi Ilmu Komputer,</p>

        <div class="ttd">
            <strong>Nama Ketua Program Studi</strong><br>
            NIP. Nomor Induk Pegawai
        </div>
    </div>

</body>
</html>
