
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Verifikasi Identitas</title>

    <style>
        @page {
            size: landscape;
            margin: 25px 30px;
        }

        body {
            font-family: Arial, sans-serif;
            color: #000;
            font-size: 10px;
        }

        .kop-surat {
            width: 100%;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .kop-surat td {
            vertical-align: middle;
        }

        .logo {
            width: 75px;
            height: 75px;
        }

        .kop-text {
            text-align: center;
        }

        .kop-text h2 {
            font-size: 15px;
            margin: 0 0 4px;
            font-weight: bold;
        }

        .kop-text h3 {
            font-size: 13px;
            margin: 0 0 4px;
        }

        .kop-text p {
            font-size: 10px;
            margin: 0;
        }

        .judul {
            text-align: center;
            margin: 18px 0 15px;
        }

        .judul h3 {
            font-size: 14px;
            margin: 0 0 5px;
            text-transform: uppercase;
        }

        .judul p {
            margin: 0;
            font-size: 10px;
        }

        .informasi {
            margin-bottom: 12px;
            font-size: 10px;
            line-height: 1.7;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 6px 5px;
            vertical-align: top;
            word-wrap: break-word;
        }

        table.data th {
            text-align: center;
            font-weight: bold;
            background: #eeeeee;
        }

        table.data td.center {
            text-align: center;
        }

        .kosong {
            text-align: center;
            padding: 15px;
        }

        .footer {
            margin-top: 25px;
            width: 100%;
        }

        .ttd {
            width: 220px;
            margin-left: auto;
            text-align: center;
            line-height: 1.5;
        }

        .ttd .nama {
            margin-top: 55px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    @php
        $daftarIdentitas = $identitas ?? collect();

        $awal = isset($tanggalMulai)
            ? \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y')
            : '-';

        $akhir = isset($tanggalAkhir)
            ? \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y')
            : '-';

        $statusLabel = [
            'belum' => 'Belum',
            'menunggu' => 'Menunggu',
            'terverifikasi' => 'Terverifikasi',
            'ditolak' => 'Ditolak',
        ];
    @endphp

    {{-- KOP SURAT --}}
    <table class="kop-surat">
        <tr>
            <td width="90" align="center">
                <img
                    src="{{ public_path('images/logo/logo-kua.png') }}"
                    class="logo"
                >
            </td>

            <td class="kop-text">
                <h2>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h2>
                <h3>KANTOR URUSAN AGAMA KECAMATAN KARANG BARU</h3>
                <p>KABUPATEN ACEH TAMIANG</p>
            </td>

            <td width="90"></td>
        </tr>
    </table>

    {{-- JUDUL --}}
    <div class="judul">
        <h3>Laporan Verifikasi Identitas</h3>
        <p>Kantor Urusan Agama Kecamatan Karang Baru</p>
    </div>

    {{-- INFORMASI PERIODE --}}
    <div class="informasi">
        <strong>Periode:</strong>
        {{ $awal }} s.d. {{ $akhir }}
        <br>

        <strong>Jumlah Data:</strong>
        {{ $daftarIdentitas->count() }} pengajuan verifikasi identitas
    </div>

    {{-- TABEL --}}
    <table class="data">
        <thead>
            <tr>
                <th width="3%">No.</th>
                <th width="12%">Nama Masyarakat</th>
                <th width="13%">NIK</th>
                <th width="13%">Nama Sesuai KTP</th>
                <th width="10%">Tempat, Tanggal Lahir</th>
                <th width="11%">Kecamatan</th>
                <th width="10%">Tanggal Pengajuan</th>
                <th width="10%">Tanggal Verifikasi</th>
                <th width="8%">Status</th>
                <th width="10%">Catatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarIdentitas as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>
                        {{ $item->masyarakat?->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nik ?? '-' }}
                    </td>

                    <td>
                        {{ $item->namaKtp ?? '-' }}
                    </td>

                    <td>
                        {{ $item->tempatLahir ?? '-' }},
                        {{ $item->tanggalLahir
                            ? \Carbon\Carbon::parse($item->tanggalLahir)->translatedFormat('d/m/Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ $item->kecamatan ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $item->created_at
                            ? $item->created_at->translatedFormat('d/m/Y')
                            : '-' }}
                    </td>

                    <td class="center">
                        {{ $item->diverifikasiAt
                            ? $item->diverifikasiAt->translatedFormat('d/m/Y')
                            : '-' }}
                    </td>

                    <td class="center">
                        {{ $statusLabel[$item->status] ?? ucfirst($item->status ?? '-') }}
                    </td>

                    <td>
                        {{ $item->catatan ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="kosong">
                        Tidak ada data verifikasi identitas pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="footer">
        <tr>
            <td></td>
            <td>
                <div class="ttd">
                    Karang Baru, {{ now()->translatedFormat('d F Y') }}
                    <br>
                    Mengetahui,
                    <br>
                    Kepala KUA Kecamatan Karang Baru

                    <div class="nama">
                        SYAHFUDDIN, S.Ag
                    </div>

                    NIP. 19701009 199905 1 001
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
