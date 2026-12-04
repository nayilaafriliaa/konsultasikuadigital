```blade
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Janji Temu - KUA Karang Baru</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 25px;
            background: #fff;
            color: #000;
            font-family: "Times New Roman", serif;
            font-size: 11pt;
        }

        /* =========================
           TOOLBAR
        ========================= */
        .toolbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .btn-icon {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            padding: 0;
            border: 1px solid #bdbdbd;
            border-radius: 5px;
            background: #fff;
            color: #333;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s ease;
        }

        .btn-icon:hover {
            background: #eee;
        }

        .btn-icon svg {
            width: 21px;
            height: 21px;
        }

        .btn-icon:focus-visible {
            outline: 2px solid #555;
            outline-offset: 2px;
        }

        /* =========================
           KOP SURAT
        ========================= */
        .kop {
            display: grid;
            grid-template-columns: 100px minmax(0, 1fr) 100px;
            align-items: center;
            width: 100%;
            padding: 4px 0 12px;
            border-bottom: 4px double #000;
        }

        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 95px;
        }

        .logo-kua {
            display: block;
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
        }

        .kop-text h3,
        .kop-text h2,
        .kop-text p {
            margin: 3px 0;
        }

        .kop-text h3 {
            font-size: 12pt;
            font-weight: normal;
        }

        .kop-text h2 {
            font-size: 15pt;
            line-height: 1.3;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-text p {
            font-size: 10pt;
        }

        /* =========================
           JUDUL LAPORAN
        ========================= */
        .judul {
            margin: 22px 0 18px;
            text-align: center;
        }

        .judul h3 {
            margin: 0 0 5px;
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .judul p {
            margin: 0;
            font-size: 11pt;
        }

        /* =========================
           INFORMASI LAPORAN
        ========================= */
        .informasi {
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .informasi table {
            border-collapse: collapse;
        }

        .informasi td {
            padding: 2px 6px 2px 0;
            border: none;
            vertical-align: top;
        }

        /* =========================
           TABEL DATA
        ========================= */
        .tabel-laporan {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
            font-size: 10pt;
        }

        .tabel-laporan th,
        .tabel-laporan td {
            border: 1px solid #000;
            padding: 6px;
            color: #000;
            background: #fff;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .tabel-laporan th {
            text-align: center;
            font-weight: bold;
        }

        .tabel-laporan td {
            line-height: 1.35;
        }

        .tengah {
            text-align: center;
        }

        .data-kosong {
            padding: 18px !important;
            text-align: center;
        }

        /* =========================
           TANDA TANGAN
        ========================= */
        .ttd {
            width: 260px;
            margin: 30px 0 0 auto;
            text-align: center;
            line-height: 1.5;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .ttd p {
            margin: 3px 0;
        }

        .ruang-ttd {
            height: 65px;
        }

        .ttd strong {
            text-decoration: underline;
        }

        /* =========================
           CETAK A4 LANDSCAPE
        ========================= */
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            body {
                margin: 0;
                font-size: 10pt;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .toolbar {
                display: none !important;
            }

            .kop,
            .judul {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .tabel-laporan {
                page-break-inside: auto;
            }

            .tabel-laporan thead {
                display: table-header-group;
            }

            .tabel-laporan tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .ttd {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .logo-kua {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            a {
                color: #000;
                text-decoration: none;
            }
        }

        /* =========================
           TAMPILAN LAYAR KECIL
        ========================= */
        @media screen and (max-width: 650px) {
            body {
                margin: 12px;
                font-size: 10pt;
            }

            .kop {
                grid-template-columns: 60px minmax(0, 1fr) 20px;
            }

            .logo-container {
                min-height: 65px;
            }

            .logo-kua {
                width: 55px;
                height: 55px;
            }

            .kop-text h3 {
                font-size: 9pt;
            }

            .kop-text h2 {
                font-size: 10pt;
            }

            .kop-text p {
                font-size: 8pt;
            }

            .judul {
                margin: 18px 0 14px;
            }

            .tabel-laporan {
                font-size: 8pt;
            }

            .tabel-laporan th,
            .tabel-laporan td {
                padding: 4px;
            }

            .ttd {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

    {{-- =========================
         TOOLBAR
    ========================= --}}
    <nav class="toolbar" aria-label="Menu laporan">

        {{-- Kembali --}}
        <a
            href="{{ route('user.laporan.janjiTemu', request()->query()) }}"
            class="btn-icon"
            title="Kembali ke laporan"
            aria-label="Kembali ke laporan"
        >
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
        </a>

        {{-- Cetak / Simpan PDF --}}
        <button
            type="button"
            class="btn-icon"
            onclick="window.print()"
            title="Cetak atau simpan PDF"
            aria-label="Cetak atau simpan PDF"
        >
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M6 9V3h12v6"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <path d="M6 14h12v7H6z"/>
            </svg>
        </button>

        {{-- Ekspor Excel --}}
        <a
            href="{{ route('user.laporan.janjiTemu.excel', request()->query()) }}"
            class="btn-icon"
            title="Ekspor Excel"
            aria-label="Ekspor Excel"
        >
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6"/>
                <path d="m8 12 4 6"/>
                <path d="m12 12-4 6"/>
            </svg>
        </a>

    </nav>

    {{-- =========================
         KOP SURAT
    ========================= --}}
    <header class="kop">

        <div class="logo-container">
            <img
                src="{{ asset('images/logo-kua.png') }}"
                alt="Logo KUA Kecamatan Karang Baru"
                class="logo-kua"
            >
        </div>

        <div class="kop-text">
            <h3>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h3>

            <h2>
                KANTOR URUSAN AGAMA<br>
                KECAMATAN KARANG BARU
            </h2>

            <p>Kabupaten Aceh Tamiang, Provinsi Aceh</p>
        </div>

        <div aria-hidden="true"></div>

    </header>

    {{-- =========================
         JUDUL LAPORAN
    ========================= --}}
    <section class="judul">
        <h3>LAPORAN JANJI TEMU</h3>
        <p>KUA KECAMATAN KARANG BARU</p>
    </section>

    {{-- =========================
         INFORMASI LAPORAN
    ========================= --}}
    <section class="informasi">

        <table>
            <tbody>
                <tr>
                    <td>Tanggal Cetak</td>
                    <td>:</td>
                    <td>
                        {{ now()->translatedFormat('d F Y, H:i') }} WIB
                    </td>
                </tr>

                @if(request('tanggalAwal'))
                    <tr>
                        <td>Periode Awal</td>
                        <td>:</td>
                        <td>{{ request('tanggalAwal') }}</td>
                    </tr>
                @endif

                @if(request('tanggalAkhir'))
                    <tr>
                        <td>Periode Akhir</td>
                        <td>:</td>
                        <td>{{ request('tanggalAkhir') }}</td>
                    </tr>
                @endif

                @if(request('status') && request('status') !== 'semua')
                    <tr>
                        <td>Status</td>
                        <td>:</td>
                        <td>{{ ucfirst(request('status')) }}</td>
                    </tr>
                @endif

                <tr>
                    <td>Jumlah Data</td>
                    <td>:</td>
                    <td>{{ $janjiTemu->count() }} data janji temu</td>
                </tr>
            </tbody>
        </table>

    </section>

    {{-- =========================
         TABEL JANJI TEMU
    ========================= --}}
    <table class="tabel-laporan">

        <thead>
            <tr>
                <th style="width: 35px;">NO.</th>
                <th>NAMA MASYARAKAT</th>
                <th>NAMA PETUGAS</th>
                <th>TANGGAL TEMU</th>
                <th>WAKTU</th>
                <th>KEPERLUAN</th>
                <th>STATUS</th>
                <th>TANGGAL PENGAJUAN</th>
            </tr>
        </thead>

        <tbody>
            @forelse($janjiTemu as $item)
                <tr>
                    <td class="tengah">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->masyarakat->nama
                            ?? $item->masyarakat->namaLengkap
                            ?? '-' }}
                    </td>

                    <td>
                        {{ $item->petugas->nama
                            ?? $item->user->nama
                            ?? '-' }}
                    </td>

                    <td class="tengah">
                        {{ $item->tanggalTemu
                            ? \Carbon\Carbon::parse($item->tanggalTemu)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td class="tengah">
                        {{ $item->waktuTemu ?? '-' }}
                    </td>

                    <td>
                        {{ $item->keperluan
                            ?? $item->tujuan
                            ?? '-' }}
                    </td>

                    <td class="tengah">
                        {{ ucfirst($item->status ?? '-') }}
                    </td>

                    <td class="tengah">
                        {{ $item->created_at
                            ? $item->created_at->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="data-kosong">
                        Tidak terdapat data janji temu pada periode
                        atau filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

    {{-- =========================
         TANDA TANGAN KEPALA KUA
    ========================= --}}
    <section class="ttd">

        <p>
            Karang Baru,
            {{ now()->translatedFormat('d F Y') }}
        </p>

        <p>Kepala KUA Kecamatan Karang Baru</p>

        <div class="ruang-ttd"></div>

        <p><strong>Syahfuddin, S.Ag.</strong></p>

    </section>

</body>
</html>