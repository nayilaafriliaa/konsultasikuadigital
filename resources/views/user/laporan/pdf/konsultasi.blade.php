
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Konsultasi KUA Kecamatan Karang Baru</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 35px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #000000;
            margin: 0;
            padding: 0;
        }

        /* KOP SURAT */

        .kop-surat {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #000000;
            margin-bottom: 16px;
        }

        .kop-surat td {
            border: none;
            padding: 0 0 10px;
            vertical-align: middle;
        }

        .logo-cell {
            width: 110px;
            text-align: center;
        }

        .logo-kua {
            width: 78px;
            height: 78px;
        }

        .teks-kop {
            text-align: center;
            padding-right: 110px !important;
        }

        .teks-kop h2 {
            color: #000000;
            font-size: 15px;
            margin: 0 0 5px;
            font-weight: bold;
        }

        .teks-kop h3 {
            color: #000000;
            font-size: 13px;
            margin: 0 0 5px;
            font-weight: bold;
        }

        .teks-kop p {
            color: #000000;
            font-size: 9px;
            margin: 3px 0;
        }

        /* JUDUL LAPORAN */

        .judul-laporan {
            text-align: center;
            margin: 15px 0 14px;
        }

        .judul-laporan h3 {
            font-size: 13px;
            margin: 0 0 5px;
            color: #000000;
            text-transform: uppercase;
        }

        .judul-laporan p {
            font-size: 9px;
            margin: 0;
            color: #000000;
        }

        /* PERIODE LAPORAN */

        .periode-laporan {
            text-align: left;
            font-size: 9px;
            color: #000000;
            margin-bottom: 12px;
        }

        /* TABEL LAPORAN */

        .tabel-laporan {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .tabel-laporan thead {
            display: table-header-group;
        }

        .tabel-laporan tr {
            page-break-inside: avoid;
        }

        .tabel-laporan th {
            background: #eeeeee;
            color: #000000;
            font-size: 8px;
            text-align: center;
            font-weight: bold;
            padding: 9px 4px;
            border: 1px solid #000000;
        }

        .tabel-laporan td {
            border: 1px solid #777777;
            padding: 8px 5px;
            font-size: 8px;
            color: #000000;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .tabel-laporan tbody tr:nth-child(even) {
            background: #f7f7f7;
        }

        .center {
            text-align: center;
        }

        .status {
            text-align: center;
            font-weight: bold;
            text-transform: capitalize;
            color: #000000;
        }

        /* JUMLAH DATA */

        .total-data {
            margin-top: 10px;
            font-size: 9px;
            font-weight: bold;
            color: #000000;
        }

        /* TANDA TANGAN */

        .area-ttd {
            width: 100%;
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .ttd {
            width: 230px;
            margin-left: auto;
            text-align: center;
            font-size: 9px;
            line-height: 1.6;
            color: #000000;
        }

        .nama-petugas {
            font-weight: bold;
            text-decoration: underline;
        }

        /* FOOTER */

        .footer {
            margin-top: 18px;
            padding-top: 7px;
            border-top: 1px solid #777777;
            text-align: center;
            font-size: 8px;
            color: #000000;
        }
    </style>
</head>

<body>

    {{-- KOP SURAT KUA --}}

    <table class="kop-surat">
        <tr>
            <td class="logo-cell">
                <img
                    src="{{ public_path('images/logo/logo-kua.png') }}"
                    class="logo-kua"
                    alt="Logo KUA"
                >
            </td>

            <td class="teks-kop">
                <h2>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h2>

                <h3>KANTOR URUSAN AGAMA KECAMATAN KARANG BARU</h3>

                <p>Layanan Konsultasi Digital KUA</p>
                <p>Kecamatan Karang Baru</p>
            </td>
        </tr>
    </table>


    {{-- JUDUL LAPORAN --}}

    <div class="judul-laporan">
        <h3>LAPORAN DATA KONSULTASI MASYARAKAT</h3>

        <p>
            Rekapitulasi Data Konsultasi KUA Kecamatan Karang Baru
        </p>
    </div>


    {{-- PERIODE LAPORAN --}}

    <div class="periode-laporan">
        <strong>Periode Laporan:</strong>

        {{ $tanggalMulai->translatedFormat('d F Y') }}

        s.d.

        {{ $tanggalAkhir->translatedFormat('d F Y') }}
    </div>


    {{-- TABEL DATA KONSULTASI --}}

    <table class="tabel-laporan">
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="11%">Kode Konsultasi</th>
                <th width="13%">Masyarakat</th>
                <th width="16%">Judul Konsultasi</th>
                <th width="10%">Kategori</th>
                <th width="12%">Petugas</th>
                <th width="12%">Tanggal Pengajuan</th>
                <th width="9%">Status</th>
                <th width="13%">Tanggal Selesai</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($konsultasis as $index => $item)
                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $item->kodeKonsultasi }}
                    </td>

                    <td>
                        {{ $item->masyarakat?->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $item->judul }}
                    </td>

                    <td class="center">
                        {{ ucfirst($item->kategori) }}
                    </td>

                    <td>
                        {{ $item->petugas?->nama ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $item->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </td>

                    <td class="status">
                        {{ ucfirst($item->status) }}
                    </td>

                    <td class="center">
                        {{ $item->tanggalSelesai?->format('d-m-Y H:i') ?? '-' }}
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="9" class="center">
                        Tidak ada data konsultasi pada periode laporan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>


    {{-- JUMLAH DATA --}}

    <div class="total-data">
        Jumlah Data Konsultasi:
        {{ $konsultasis->count() }} Data
    </div>


    {{-- TANDA TANGAN --}}

    <div class="area-ttd">
        <div class="ttd">

            Karang Baru,
            {{ now()->translatedFormat('d F Y') }}

            <br>

            Petugas KUA Kecamatan Karang Baru,

            <br><br><br><br>

            <span class="nama-petugas">
                Petugas KUA
            </span>

        </div>
    </div>


    {{-- FOOTER --}}

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis melalui
        Aplikasi Konsultasi Digital KUA Kecamatan Karang Baru.
    </div>

</body>
</html>
