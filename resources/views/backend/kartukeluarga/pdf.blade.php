<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Salinan Kartu Keluarga</title>
    <style>
        @page {
            size: A4 landscape;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .box {

            margin-bottom: 20px;
            background: #fff;
            border-radius: 10px;
            padding: 10px;
        }

        .box-header {
            padding: 10px;
            text-align: center;
        }

        .box-body {
            padding: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .table th,
        .table td {
            border: 1px solid #333;
            padding: 5px;
            text-align: left;
        }

        .table th {
            background: #555;
            color: #fff;
            text-transform: capitalize;
        }

        .no-border {
            border: none !important;
        }

        .text-center {
            text-align: center;
        }

        /* Jika diperlukan, atur ukuran font khusus untuk tabel detail */
        #detailTable th,
        #detailTable td {

            font-size: 0.8em;
        }

        #detailTable {
            width: 100%;
            table-layout: fixed;
            font-size: 0.9em;
        }

        #detailTable th:first-child,
        #detailTable td:first-child {
            width: 25px !important;
            text-align: center;
        }

        /* Layout responsif untuk PDF tidak diperlukan, gunakan lebar penuh */
        .row {
            width: 100%;
            display: block;
            margin-bottom: 5px;
        }

        .col-sm-8 {
            float: left;
            width: 66.66%;
        }

        .col-sm-4 {
            float: right;
            width: 33.33%;
        }

        .col-sm-3 {
            float: left;
            width: 25%;
        }

        .col-sm-9 {
            float: left;
            width: 75%;
        }

        .col-sm-5 {
            float: left;
            width: 41.66%;
        }

        .col-sm-7 {
            float: left;
            width: 58.33%;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>
    <div class="box">
        <!-- Header Kartu Keluarga -->
        <div class="box-header">
            <h3><strong>SALINAN KARTU KELUARGA</strong></h3>
            <h5><strong>No. {{ $kk->nomor_kk }}</strong></h5>
        </div>
        <div class="box-body">
            <!-- Informasi Alamat & Lokasi -->
            <table style="width:100%; border:0; border-collapse:collapse;">
                <tr>
                    <!-- Kolom kiri -->
                    <td style="width:66.66%; vertical-align:top; padding:0; margin:0;">
                        <table style="width:100%; border:0; border-collapse:collapse;">
                            <tr>
                                <td style="width:30%;"><strong>Nama KK</strong></td>
                                <td style="width:70%;">:
                                    {{ $anggota->firstWhere('hubungan_keluarga', 1)->nama ?? 'Tidak Ada Data' }}
                            <tr>
                                <td style="width:30%;"><strong>ALAMAT</strong></td>
                                <td style="width:70%;">: {{ $kk->alamat_sekarang }} DUSUN
                                    {{ $kk->dusun->no_dusun ?? '-' }}
                            </tr>
                            <tr>
                                <td><strong>RT / RW</strong></td>
                                <td>: {{ $kk->identitasRt->nomor_rt ?? '-' }} /
                                    {{ $kk->identitasRw->nomor_rw ?? '-' }}
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Kelurahan/Desa</strong></td>
                                <td>: CIKEDOKAN</td>
                            </tr>
                        </table>
                    </td>
                    <!-- Kolom kanan -->
                    <td style="width:33.33%; vertical-align:top; padding:0; margin:0;">
                        <table style="width:100%; border:0; border-collapse:collapse;">
                            <tr>
                                <td style="width:40%;"><strong>Kecamatan</strong></td>
                                <td style="width:60%;">: CIKARANG BARAT</td>
                            </tr>
                            <tr>
                                <td><strong>Kabupaten/Kota</strong></td>
                                <td>: Bekasi</td>
                            </tr>
                            <tr>
                                <td><strong>Kode Pos</strong></td>
                                <td>: 17530</td>
                            </tr>
                            <tr>
                                <td><strong>Provinsi</strong></td>
                                <td>: JAWA BARAT</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <div class="clear"></div>

            <!-- Tabel Data Anggota Keluarga -->
            <div class="row" style="margin-top: 10px;">
                <div class="col-sm-12">
                    <table id="detailTable" class="table">

                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama Lengkap</th>
                                <th class="text-center">NIK</th>
                                <th class="text-center">Jenis Kelamin</th>
                                <th class="text-center">Tempat Lahir</th>
                                <th class="text-center">Tanggal Lahir</th>
                                <th class="text-center">Agama</th>
                                <th class="text-center">Pendidikan</th>
                                <th class="text-center">Jenis Pekerjaan</th>
                                <th class="text-center">Golongan Darah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($anggota as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->nik }}</td>
                                    <td class="text-center">{{ $item->jenis_kelamin }}</td>
                                    <td>{{ $item->tempat_lahir }}</td>
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                                    <td>{{ $item->agama }}</td>
                                    <td>{{ $item->pendidikan }}</td>
                                    <td>{{ $item->pekerjaan }}</td>
                                    <td class="text-center">{{ $item->gol_darah }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Status Perkawinan & Data Orang Tua untuk Semua Anggota -->
            <div class="row" style="margin-top: 10px;">
                <div class="col-sm-12">
                    <table id="detailTable" class="table">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Status Perkawinan</th>
                                <th class="text-center">Tanggal Perkawinan</th>
                                <th class="text-center">Status Hubungan</th>
                                <th class="text-center">Kewarganegaraan</th>
                                <th class="text-center">No. Paspor</th>
                                <th class="text-center">No. KITAS/KITAP</th>
                                <th class="text-center">Nama Ayah</th>
                                <th class="text-center">Nama Ibu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($anggota as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $item->status ?? 'Tidak Tercatat' }}</td>
                                    <td class="text-center">
                                        {{ $item->tanggal_perkawinan == '0000-00-00' || !$item->tanggal_perkawinan ? '-' : \Carbon\Carbon::parse($item->tanggal_perkawinan)->format('d-m-Y') }}
                                    </td>
                                    <td class="text-center">{{ $item->hubungan_dalam_keluarga ?? 'Tidak Tercatat' }}
                                    </td>
                                    <td class="text-center">{{ $item->kewarganegaraan ?? 'WNI' }}</td>
                                    <td class="text-center">
                                        @empty($item->no_paspor)
                                            -
                                        @else
                                            {{ $item->no_paspor }}
                                        @endempty
                                    </td>

                                    <td class="text-center">{{ $item->no_kitas_kitap ?? '-' }}</td>
                                    <td>{{ $item->nama_ayah_kandung ?? '-' }}</td>
                                    <td>{{ $item->nama_ibu_kandung ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Bagian Tanda Tangan -->
            <div class="row" style="margin-top: 10px;">
                <div class="col-sm-12">
                    <table class="no-border" style="width: 100%; border: none; border-collapse: collapse;">
                        <tbody>
                            <tr style="padding:0; margin:0;">
                                <td width="25%" style="padding:0; margin:0;">&nbsp;</td>
                                <td width="50%" style="padding:0; margin:0;">&nbsp;</td>
                                <td class="text-center" width="25%" style="padding:0; margin:0;">
                                    Cikedokan, {{ \Carbon\Carbon::now()->format('d F Y') }}
                                </td>
                            </tr>
                            <tr style="padding:0; margin:0;">
                                <td class="text-center" style="padding:0; margin:0;">KEPALA KELUARGA</td>
                                <td style="padding:0; margin:0;">&nbsp;</td>
                                <td class="text-center" style="padding:0; margin:0;">KEPALA DESA CIKEDOKAN</td>
                            </tr>
                            <!-- Baris kosong untuk ruang tanda tangan menggunakan div dengan tinggi eksplisit -->
                            <tr style="padding:0; margin:0;">
                                <td colspan="3" style="padding:0; margin:0;">
                                    <div style="height: 80px !important;"></div>
                                </td>
                            </tr>
                            <!-- Baris nama dengan jarak tambahan -->
                            <tr style="padding:0; margin:0;">
                                <td class="text-center" style="padding-top: 40px !important; margin:0;">
                                    {{ $anggota->where('hubungan_keluarga', 1)->first()->nama ?? '-' }}
                                </td>
                                <td style="padding:0; margin:0;">&nbsp;</td>
                                <td class="text-center" style="padding-top: 40px !important; margin:0;">H. GORIN SANTOSO
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</body>

</html>
