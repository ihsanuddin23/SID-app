<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Pindah Penduduk</title>
    <style>
        @page {
            size: A4;
            margin: 2.01cm 1.78cm 2.01cm 1.78cm;
            /* top right bottom left */
        }

        body,
        p,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        div,
        span,
        table,
        tr,
        td,
        th,
        ul,
        ol,
        li {
            font-family: 'Bookman Old Style' !important;
        }

        body {
            font-size: 12pt;
            margin: 0;
            padding: 0;
        }

        @media print {
            body {
                width: 21cm;
                height: 29.7cm;
            }

            p,
            table,
            div {
                page-break-inside: avoid;
            }
        }

        h1,
        h2,
        h3,
        p {
            margin: 0pt;
        }

        .HeaderSurat {
            margin-right: 0pt;
            margin-left: 78pt;
            text-align: center;
            widows: 2;
            orphans: 2;
            font-size: 18pt;
            text-transform: uppercase;
        }

        h3 {
            margin-right: 0pt;
            margin-left: 0pt;
            text-align: center;
            page-break-after: avoid;
            widows: 2;
            orphans: 2;
            font-size: 16pt;
            font-weight: bold;
            text-decoration: underline;
        }

        .BodyText {
            margin-right: 0pt;
            margin-left: 0pt;
            text-align: justify;
            widows: 2;
            orphans: 2;
            font-size: 12pt;
        }

        /* Style for data formatting - Simple structured table */
        .data-table {
            margin-left: 36pt;
            border-collapse: collapse;
            width: calc(100% - 36pt);
            font-size: 11pt;
        }

        .data-table td {
            padding: 2pt 0;
            vertical-align: top;
            border: none;
        }

        .number-cell {
            width: 20pt;
            text-align: right;
            padding-right: 5pt !important;
        }

        .label-cell {
            width: 125pt;
        }

        .colon-cell {
            width: 10pt;
            text-align: center;
        }

        .value-cell {
            /* This will take the remaining width */
        }

        /* Indented sub-items */
        .sub-item .empty-cell {
            width: 20pt;
        }

        .sub-item .sub-label-cell {
            width: 125pt;
            padding-left: 4pt;
        }

        /* Signature table */
        .signature-table {
            width: 100%;
            margin-top: 20pt;
            border-collapse: collapse;
            border: none;
        }

        .signature-table td {
            width: 50%;
            padding: 0pt;
            vertical-align: top;
            border: none;
            text-align: center;
            font-size: 11pt;
        }

        @media (max-width: 900px) {
            img {
                max-width: 100%;
                height: auto;
            }

            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>
</head>

<body>
    <div>
        <!-- Logo ditempatkan sebagai gambar terisolasi dengan posisi absolute -->
        @if ($base64Logo)
            <div style="position: absolute; top: 5px; left: 15px; z-index: 999;">
                <img src="{{ $base64Logo }}" width="103" height="103" alt="Logo Desa" />
            </div>
        @endif

        <p class="HeaderSurat">
            PEMERINTAH KABUPATEN {{ strtoupper($kabupaten ?? 'Bekasi') }}
        </p>
        <p class="HeaderSurat">
            KECAMATAN {{ strtoupper($kecamatan ?? 'Cikarang barat') }}
        </p>
        <p class="HeaderSurat">
            <strong>desa {{ strtoupper($desa ?? 'Cikedokan') }}</strong>
        </p>
        <!-- Margin atas alamat dikurangi agar naik sedikit -->
        <p class="HeaderSurat" style="font-size:10pt; margin-top: -3pt;">
            <span
                style="text-transform:none">{{ $alamat_kantor ?? 'Jl.Saung Ranggon Kp.Cikedokan Kec.Cikarang Barat Kab.Bekasi Kode Pos: 17530' }}</span>
        </p>
        <p
            style="text-align:center; line-height:50%; widows:0; orphans:0; border-bottom:4.5pt solid #000000; padding-bottom:1pt; margin-top:5pt">
            &#xa0;
        </p>
        <p style="text-align:justify">
            <span style="width:36pt; display:inline-block">&#xa0;</span>
            <span style="width:36pt; display:inline-block">&#xa0;</span>
            <span style="width:36pt; display:inline-block">&#xa0;</span>
            <span style="width:36pt; display:inline-block">&#xa0;</span>
            <span style="width:36pt; display:inline-block">&#xa0;</span>
            <span>&#xa0;&#xa0;&#xa0;&#xa0;&#xa0; </span>
        </p>
        <h3 style="font-size:17pt">
            <u><span>SURAT KETERANGAN PINDAH PENDUDUK</span></u>
        </h3>

        @php
            // Fungsi untuk mengonversi bulan ke angka Romawi
            function monthToRoman($month)
            {
                $romans = [
                    1 => 'I',
                    2 => 'II',
                    3 => 'III',
                    4 => 'IV',
                    5 => 'V',
                    6 => 'VI',
                    7 => 'VII',
                    8 => 'VIII',
                    9 => 'IX',
                    10 => 'X',
                    11 => 'XI',
                    12 => 'XII',
                ];
                return $romans[$month] ?? '';
            }
        @endphp

        <p style="text-align:center; font-size:11pt">
            <span style="font-family:'Bookman Old Style'">Nomor :
                @if (isset($newNomor))
                    {{ $newNomor }}-S-02/PEM-2011/{{ monthToRoman(\Carbon\Carbon::now()->month) }}-{{ \Carbon\Carbon::now()->format('Y') }}
                @else
                    {{ $surat->nomor_surat }} <!-- Jika menggunakan nomor surat yang sudah ada di database -->
                @endif
            </span>
        </p>

        <p style="text-align:center; font-size:11pt">
            <span style="font-family:'Bookman Old Style'">&#xa0;</span>
        </p>
        <p class="BodyText" style="font-size:11pt">
            <span style="width:36pt; font-family:'Bookman Old Style'; display:inline-block">&#xa0;</span>
            <span style="font-family:'Bookman Old Style'">Yang bertanda tangan di bawah ini {{ $jabatan }}
                Cikedokan, Kecamatan Cikarang barat, Kabupaten Bekasi, Provinsi Jawa Barat menerangkan dengan sebenarnya
                bahwa :</span>
        </p>
        <p class="BodyText" style="font-size:11pt">
            <span>&#xa0;</span>
        </p>

        <!-- Data personal with clean table layout -->
        <table class="data-table">
            <tr>
                <td class="number-cell">1.</td>
                <td class="label-cell">Nama</td>
                <td class="colon-cell">:</td>
                <td class="value-cell"><strong>{{ $nama }}</strong></td>
            </tr>
            <tr>
                <td class="number-cell">2.</td>
                <td class="label-cell">Tempat/tanggal lahir</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">
                    {{ $tempat_lahir }}/{{ \Carbon\Carbon::parse($tanggal_lahir)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="number-cell">3.</td>
                <td class="label-cell">Umur</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ \Carbon\Carbon::parse($tanggal_lahir)->age }} Tahun</td>
            </tr>
            <tr>
                <td class="number-cell">4.</td>
                <td class="label-cell">Warga negara</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $kewarganegaraan }}</td>
            </tr>
            <tr>
                <td class="number-cell">5.</td>
                <td class="label-cell">Agama</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $agama }}</td>
            </tr>
            <tr>
                <td class="number-cell">6.</td>
                <td class="label-cell">Jenis Kelamin</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $jenis_kelamin ?? 'Perempuan' }}</td>
            </tr>
            <tr>
                <td class="number-cell">7.</td>
                <td class="label-cell">Pekerjaan</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $pekerjaan ?? 'Belum/Tidak Bekerja' }}</td>
            </tr>
            <tr>
                <td class="number-cell">8.</td>
                <td class="label-cell">No. KTP</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $nik }}</td>
            </tr>
            <tr>
                <td class="number-cell">9.</td>
                <td class="label-cell">Tempat Tinggal</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $alamat_sekarang }}</td>
            </tr>
            <tr>
                <td class="number-cell"></td>
                <td colspan="3" style="white-space: nowrap;">Akan pindah dengan keterangan sebagai berikut:</td>
                <td class="colon-cell"></td>
                <td class="value-cell"></td>
            </tr>
        </table>


        <!-- Continue with remaining data -->
        <table class="data-table">
            <tr>
                <td class="number-cell">10.</td>
                <td class="label-cell">Alamat Tujuan</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $alamat_tujuan }}</td>
            </tr>
            <tr>
                <td class="number-cell">11.</td>
                <td class="label-cell">Alasan</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $keterangan }}</td>
            </tr>
            <tr>
                <td class="number-cell">12.</td>
                <td class="label-cell">Tanggal Pindah</td>
                <td class="colon-cell">:</td>
                <td class="value-cell">{{ $tanggal_pindah ?? '-' }}</td>
            </tr>
            <tr>
                <td class="number-cell" style="padding-bottom: 5px;">13.</td>
                <td class="label-cell" style="padding-bottom: 5px;">Jumlah Pengikut</td>
                <td class="colon-cell" style="padding-bottom: 5px;">:</td>
                <td class="value-cell" style="padding-bottom: 5px;">
                    {{ is_array($pengikut) ? count($pengikut) : (empty($pengikut) ? 0 : 1) }}
                </td>
            </tr>
        </table>
        @if (!empty($pengikut))
            <p class="BodyText"
                style="font-size:11pt; font-family:'Bookman Old Style'; margin-top: 10pt; text-indent:36pt;">
                <span><strong>Nama:</strong></span>
            </p>
            <ol
                style="font-size:11pt; font-family:'Bookman Old Style'; padding-left: 20px; margin-top: 0; margin-left: 36pt; padding-top: 0; margin-bottom: 5px;">
                @foreach ($pengikut as $index => $pengikutItem)
                    <li style="margin-bottom: 3px;">
                        {{ $index + 1 }}. {{ $pengikutItem['nama'] }} (NIK: {{ $pengikutItem['nik'] }})
                    </li>
                @endforeach
            </ol>
        @endif

        <p class="BodyText"
            style="text-indent:36pt; font-size:11pt; margin-top: 10pt; font-family:'Bookman Old Style';">
            <span>Surat keterangan ini diterbitkan sebagai. Demikian surat ini dibuat, untuk dipergunakan sebagaimana
                mestinya.</span>
        </p>



        <p class="BodyText" style="font-size:11pt">
            <span style="font-family:'Bookman Old Style'">&#xa0;</span>
        </p>
        <p class="BodyText" style="font-size:11pt">
            <span style="font-family:'Bookman Old Style'">&#xa0;</span>
        </p>
        <p class="BodyText" style="font-size:11pt">
            <span style="font-family:'Bookman Old Style'">&#xa0;</span>
        </p>

        <table class="signature-table">
            <tr>
                <td>
                    <p style="margin:0;">
                        &nbsp;
                    </p>
                    <p style="margin:0;">
                        Pemegang Surat
                    </p>
                    <p style="margin-top:60pt;">
                        {{ $nama }}
                    </p>
                </td>
                <td>
                    <p style="margin:0;">
                        Cikedokan, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </p>
                    <p style="margin:0;">
                        {{ strtoupper($jabatan) }} Cikedokan
                    </p>
                    <p style="margin-top:60pt;">
                        {{ $nama_pemerintah }}
                    </p>
                    <p>
                        NIP:
                    </p>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
