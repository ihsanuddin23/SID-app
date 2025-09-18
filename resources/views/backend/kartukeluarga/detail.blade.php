@extends('backend.master')

@section('content')
    <style>
        th,
        td {
            white-space: nowrap;
        }

        .box {
            border: 1px solid #d2d6de;
            margin-bottom: 20px;
            background: #fff;
            border-radius: 10px;
        }

        .box-header {
            padding: 10px;
        }

        .box-body {
            padding: 10px;
        }

        .btn-social {
            margin-right: 5px;
        }

        .table.no-border td,
        .table.no-border th,
        .table.no-border tr {
            border: none !important;
        }

        #detailTable th,
        #detailTable td {
            font-size: 0.8em;
            /* sesuaikan nilainya jika perlu */
        }

        #detailTable {
            width: 100%;
            table-layout: fixed;
            font-size: 0.9em;
            /* ukuran font lebih kecil */
        }

        /* Untuk layar besar (desktop) */
        @media (min-width: 769px) {
            #detailTable {
                width: 100%;
                table-layout: fixed;
                font-size: 0.9em;
                /* ukuran font desktop */
            }

            #detailTable th,
            #detailTable td {
                white-space: normal;
                word-wrap: break-word;
                padding: 5px;
            }
        }

        /* Untuk layar kecil (mobile) */
        @media (max-width: 768px) {
            #detailTable {
                width: 100%;
                table-layout: auto;
                font-size: 0.8em;
                /* ukuran font mobile */
            }

            #detailTable th,
            #detailTable td {
                white-space: normal;
                word-wrap: break-word;
                padding: 5px;
            }
        }

        #detailTable th:first-child,
        #detailTable td:first-child {
            width: 40px;
            /* Sesuaikan nilainya */
            text-align: center;
        }

        #detailTable th {
            text-transform: capitalize;
        }
    </style>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col-md-12">
                <div class="box box-info">
                    <!-- Header dengan tombol aksi -->
                    <div class="box-header with-border">
                        <!-- Existing Buttons -->
                        <a href="{{ route('backend.kartukeluarga.index') }}"
                            class="btn btn-social btn-flat btn-primary btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block"
                            title="Kembali Ke Daftar Keluarga">
                            <i class="fa fa-arrow-circle-left" style="margin-right: 5px;"></i> Kembali Ke Daftar Keluarga
                        </a>
                        <a href="{{ route('backend.kartukeluarga.cetak', $kk->id) }}"
                            class="btn btn-social btn-flat bg-purple btn-sm visible-xs-block visible-sm-inline-block visible-md-inline-block visible-lg-inline-block"
                            target="_blank">
                            <i class="fa fa-print" style="margin-right: 5px;"></i> Cetak
                        </a>

                    </div>


                    <!-- Header Kartu Keluarga -->
                    <div class="box-header">
                        <h3 class="text-center"><strong>SALINAN KARTU KELUARGA</strong></h3>
                        <h5 class="text-center"><strong>No. {{ $kk->nomor_kk }}</strong></h5>
                    </div>

                    <div class="box-body">
                        <!-- Informasi Alamat & Lokasi -->
                        <div class="row">
                            <!-- Kolom kiri -->
                            <div class="col-sm-8">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <strong>Nama KK</strong>
                                    </div>
                                    <div class="col-sm-9">
                                        : {{ $anggota->firstWhere('hubungan_keluarga', 1)->nama ?? 'Tidak Ada Data' }}
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-3">
                                        <strong>Alamat</strong>
                                    </div>
                                    <div class="col-sm-9">
                                        : {{ $kk->alamat_sekarang }} DUSUN {{ $kk->dusun->no_dusun ?? '-' }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <strong>RT / RW</strong>
                                    </div>
                                    <div class="col-sm-9">
                                        : {{ $kk->identitasRt->nomor_rt ?? '-' }} / {{ $kk->identitasRw->nomor_rw ?? '-' }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <strong>Kelurahan/Desa</strong>
                                    </div>
                                    <div class="col-sm-9">
                                        : CIKEDOKAN
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom kanan -->
                            <div class="col-sm-4">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <strong>Kecamatan</strong>
                                    </div>
                                    <div class="col-sm-7">
                                        : CIKARANG BARAT
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-5">
                                        <strong>Kabupaten/Kota</strong>
                                    </div>
                                    <div class="col-sm-7">
                                        : Bekasi
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-5">
                                        <strong>Kode Pos</strong>
                                    </div>
                                    <div class="col-sm-7">
                                        : 17530
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-5">
                                        <strong>Provinsi</strong>
                                    </div>
                                    <div class="col-sm-7">
                                        : JAWA BARAT
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabel Data Anggota Keluarga -->
                        <div class="row mt-2">
                            <div class="col-sm-12">
                                <div class="table-responsive">
                                    <table id="detailTable" class="table table-bordered table-hover">
                                        <thead class="bg-gray disabled color-palette">
                                            <tr>
                                                <th class="text-center text-white">No</th>
                                                <th class="text-center text-white">Nama Lengkap</th>
                                                <th class="text-center text-white">NIK</th>
                                                <th class="text-center text-white">Jenis Kelamin</th>
                                                <th class="text-center text-white">Tempat Lahir</th>
                                                <th class="text-center text-white">Tanggal Lahir</th>
                                                <th class="text-center text-white">Agama</th>
                                                <th class="text-center text-white">Pendidikan</th>
                                                <th class="text-center text-white">Jenis Pekerjaan</th>
                                                <th class="text-center text-white">Golongan Darah</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($anggota as $index => $item)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td>{{ $item->nama }}</td>
                                                    <td>{{ $item->nik }}</td>
                                                    <td>{{ $item->jenis_kelamin }}</td>
                                                    <td>{{ $item->tempat_lahir }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}
                                                    </td>
                                                    <td>{{ $item->agama }}</td>
                                                    <td>{{ $item->pendidikan }}</td>
                                                    <td>{{ $item->pekerjaan }}</td>
                                                    <td>{{ $item->gol_darah }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Tabel Status Perkawinan & Data Orang Tua untuk Semua Anggota -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="table-responsive">
                                    <table id="detailTable" class="table table-bordered table-hover">
                                        <thead class="bg-gray disabled color-palette">
                                            <tr>
                                                <th class="text-center text-white">No</th>
                                                <th class="text-center text-white">Status Perkawinan</th>
                                                <th class="text-center text-white">Tanggal Perkawinan</th>
                                                <th class="text-center text-white">Status Hubungan</th>
                                                <th class="text-center text-white">Kewarganegaraan</th>
                                                <th class="text-center text-white">No. Paspor</th>
                                                <th class="text-center text-white">No. KITAS/KITAP</th>
                                                <th class="text-center text-white">Nama Ayah</th>
                                                <th class="text-center text-white">Nama Ibu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($anggota as $index => $item)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td>{{ $item->status }}</td>
                                                    <td class="text-center">
                                                        {{ $item->tanggal_perkawinan == '0000-00-00' || $item->tanggal_perkawinan == null ? '-' : \Carbon\Carbon::parse($item->tanggal_perkawinan)->format('d-m-Y') }}
                                                    </td>

                                                    <td>
                                                        @switch($item->hubungan_keluarga)
                                                            @case(1)
                                                                Kepala Keluarga
                                                            @break

                                                            @case(2)
                                                                Suami
                                                            @break

                                                            @case(3)
                                                                Istri
                                                            @break

                                                            @case(4)
                                                                Anak
                                                            @break

                                                            @case(5)
                                                                Menantu
                                                            @break

                                                            @case(6)
                                                                Cucu
                                                            @break

                                                            @case(7)
                                                                Orang Tua
                                                            @break

                                                            @case(8)
                                                                Mertua
                                                            @break

                                                            @case(9)
                                                                Famili
                                                            @break

                                                            @case(10)
                                                                Pembantu
                                                            @break

                                                            @case(11)
                                                                Lainnya
                                                            @break

                                                            @default
                                                                Tidak Diketahui
                                                        @endswitch
                                                    </td>
                                                    <td>{{ $item->kewarganegaraan ?? 'WNI' }}</td>
                                                    <td>{{ $item->no_paspor ?? '' }}</td>
                                                    <td>{{ $item->no_kitas_kitap ?? 0 }}</td>
                                                    <td>{{ $item->nama_ayah_kandung ?? '-' }}</td>
                                                    <td>{{ $item->nama_ibu_kandung ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-responsive">
                                    <table class="table no-border">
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
                                                <td class="text-center" style="padding:0; margin:0;">KEPALA DESA CIKEDOKAN
                                                </td>
                                            </tr>
                                            <!-- Baris kosong untuk ruang tanda tangan -->
                                            <tr style="height: 100px;">
                                                <td colspan="3" style="padding:0; margin:0;">&nbsp;</td>
                                            </tr>
                                            <tr style="padding:0; margin:0;">
                                                <td class="text-center" style="padding:0; margin:0;">
                                                    {{ $anggota->where('hubungan_keluarga', 1)->first()->nama ?? '-' }}
                                                </td>
                                                <td style="padding:0; margin:0;">&nbsp;</td>
                                                <td class="text-center" style="padding:0; margin:0;">H. GORIN SANTOSO</td>
                                            </tr>
                                        </tbody>
                                    </table>


                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Box Body -->
                </div><!-- End Box -->
            </div>
        </div>
    </div>
@endsection
