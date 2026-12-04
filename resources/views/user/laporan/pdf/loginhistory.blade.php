
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Login</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 22px 28px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            color: #222;
        }

        .kop {
            width: 100%;
            border-bottom: 2px solid #222;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .kop td {
            vertical-align: middle;
        }

        .logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
            line-height: 1.5;
        }

        .kop-text h3 {
            font-size: 13px;
            margin: 0;
        }

        .kop-text h4 {
            font-size: 12px;
            margin: 2px 0;
        }

        .kop-text p {
            font-size: 8px;
            margin: 0;
        }

        .judul {
            text-align: center;
            margin: 12px 0 8px;
        }

        .judul h3 {
            font-size: 13px;
            margin: 0 0 3px;
        }

        .judul p {
            font-size: 8px;
            margin: 0;
        }

        .info {
            width: 100%;
            margin: 10px 0;
        }

        .info td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .info .label {
            width: 105px;
        }

        .info .separator {
            width: 10px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .data th,
        .data td {
            border: 1px solid #555;
            padding: 6px 5px;
            text-align: center;
            vertical-align: middle;
        }

        .data th {
            background: #e9e9e9;
            font-weight: bold;
            font-size: 8px;
        }

        .data td {
            font-size: 8px;
        }

        .data td.nama {
            text-align: left;
        }

        .kosong {
            padding: 12px !important;
            font-style: italic;
        }

        .tanda-tangan {
            width: 230px;
            margin-left: auto;
            margin-top: 22px;
            text-align: center;
            line-height: 1.5;
        }

        .ttd-space {
            height: 38px;
        }

        .footer {
            margin-top: 12px;
            text-align: right;
            font-size: 7px;
            color: #666;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <table class="kop">
        <tr>
            <td width="75">
                @php
                    $logo = public_path('images/logo/logo-kua.png');
                @endphp

                @if(file_exists($logo))
                    <img src="{{ $logo }}" class="logo">
                @endif
            </td>

            <td class="kop-text">
                <h3>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h3>
                <h4>KANTOR URUSAN AGAMA KECAMATAN KARANG BARU</h4>
                <p>Jl. Medan - Banda Aceh, Kampung Medang Ara, Kec. Karang Baru, Kabupaten Aceh Tamiang</p>
            </td>

            <td width="75"></td>
        </tr>
    </table>

    {{-- JUDUL --}}
    <div class="judul">
        <h3>LAPORAN RIWAYAT LOGIN</h3>
        <p>Sistem Konsultasi Digital KUA Kecamatan Karang Baru</p>
    </div>

    {{-- INFORMASI LAPORAN --}}
    @php
        $totalInternal = $loginHistories->whereNotNull('userId')->count();
        $totalMasyarakat = $loginHistories->whereNotNull('masyarakatId')->count();
        $totalAktivitas = $loginHistories->count();

        $jenisAkun = match($filter['jenisAkun'] ?? '') {
            'internal' => 'Akun Internal',
            'masyarakat' => 'Akun Masyarakat',
            default => 'Semua Jenis Akun',
        };
    @endphp

    <table class="info">
        <tr>
            <td class="label">Periode Laporan</td>
            <td class="separator">:</td>
            <td>
                {{ $tanggalMulai->translatedFormat('d F Y') }}
                s.d.
                {{ $tanggalAkhir->translatedFormat('d F Y') }}
            </td>

            <td class="label">Total Aktivitas</td>
            <td class="separator">:</td>
            <td>{{ $totalAktivitas }} aktivitas</td>
        </tr>

        <tr>
            <td class="label">Jenis Akun</td>
            <td>:</td>
            <td>{{ $jenisAkun }}</td>

            <td class="label">Login Internal</td>
            <td>:</td>
            <td>{{ $totalInternal }}</td>
        </tr>

        <tr>
            <td class="label">Kata Pencarian</td>
            <td>:</td>
            <td>{{ $filter['cari'] ?? '-' }}</td>

            <td class="label">Login Masyarakat</td>
            <td>:</td>
            <td>{{ $totalMasyarakat }}</td>
        </tr>
    </table>

    {{-- TABEL RIWAYAT LOGIN --}}
    <table class="data">
        <thead>
            <tr>
                <th width="30">No.</th>
                <th>Nama Pengguna</th>
                <th>Username</th>
                <th width="75">Jenis Akun</th>
                <th width="90">IP Address</th>
                <th width="145">Perangkat / Browser</th>
                <th width="105">Waktu Login</th>
                <th width="105">Waktu Logout</th>
                <th width="65">Durasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($loginHistories as $index => $item)
                @php
                    $akun = $item->user ?? $item->masyarakat;

                    $login = $item->loginAt
                        ? \Carbon\Carbon::parse($item->loginAt)
                        : null;

                    $logout = $item->logoutAt
                        ? \Carbon\Carbon::parse($item->logoutAt)
                        : null;

                    $durasi = '-';

                    if ($login && $logout) {
                        $detik = abs($login->diffInSeconds($logout));
                        $durasi = sprintf(
                            '%02d:%02d:%02d',
                            floor($detik / 3600),
                            floor(($detik % 3600) / 60),
                            $detik % 60
                        );
                    } elseif ($login) {
                        $durasi = 'Aktif';
                    }

                    $agent = $item->userAgent ?? '-';
                    $browser = 'Tidak diketahui';
                    $perangkat = 'Tidak diketahui';

                    if (str_contains($agent, 'Edg/')) {
                        $browser = 'Microsoft Edge';
                    } elseif (str_contains($agent, 'Chrome/')) {
                        $browser = 'Google Chrome';
                    } elseif (str_contains($agent, 'Firefox/')) {
                        $browser = 'Mozilla Firefox';
                    } elseif (str_contains($agent, 'Safari/')) {
                        $browser = 'Safari';
                    }

                    if (str_contains($agent, 'Windows')) {
                        $perangkat = 'Windows';
                    } elseif (str_contains($agent, 'Android')) {
                        $perangkat = 'Android';
                    } elseif (str_contains($agent, 'iPhone')) {
                        $perangkat = 'iPhone';
                    } elseif (str_contains($agent, 'Macintosh')) {
                        $perangkat = 'Mac';
                    } elseif (str_contains($agent, 'Linux')) {
                        $perangkat = 'Linux';
                    }
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="nama">{{ $akun->nama ?? '-' }}</td>
                    <td>{{ $akun->username ?? '-' }}</td>
                    <td>
                        {{ $item->userId ? 'Internal' : 'Masyarakat' }}
                    </td>
                    <td>{{ $item->ipAddress ?? '-' }}</td>
                    <td>{{ $perangkat }} / {{ $browser }}</td>
                    <td>
                        {{ $login ? $login->format('d/m/Y H:i') : '-' }}
                    </td>
                    <td>
                        {{ $logout ? $logout->format('d/m/Y H:i') : 'Belum logout' }}
                    </td>
                    <td>{{ $durasi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="kosong">
                        Tidak terdapat data riwayat login pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="tanda-tangan">
        Karang Baru, {{ now()->translatedFormat('d F Y') }}<br>
        Kepala Kantor Urusan Agama<br>
        Kecamatan Karang Baru

        <div class="ttd-space"></div>

        <strong>SYAHFUDDIN, S.Ag</strong><br>
       NIP. 19701009 199905 1 001
    </div>

    <div class="footer">
        Dicetak melalui Sistem Konsultasi Digital KUA
        pada {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
