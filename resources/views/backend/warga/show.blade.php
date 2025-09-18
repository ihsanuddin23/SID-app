@extends('backend.master')

@section('css')
    <style>
        .subtitle_head {
            background-color: #f8f9fa;
            font-weight: bold;
            text-align: center;
        }

        .table-custom td {
            vertical-align: middle;
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="mb-3">
                <a href="{{ route('backend.warga.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <a href="{{ route('backend.warga.edit', $warga->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <a href="{{ route('backend.warga.cetak', $warga->id) }}" class="btn btn-success" target="_blank">
                    <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                </a>
            </div>
            <div class="card shadow-lg border-0 rounded-lg">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Biodata Penduduk</h4>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover table-custom">
                            <tbody>
                                <tr>
                                    <td width="300">Status Dasar</td>
                                    <td width="1">:</td>
                                    <td><strong>{{ $warga->status_dasar }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Nama</td>
                                    <td>:</td>
                                    <td>{{ $warga->nama }}</td>
                                </tr>
                                <tr>
                                    <td>Status Kepemilikan KTP</td>
                                    <td>:</td>
                                    <td>
                                        <table id="ektp" class="table table-bordered mb-0" style="width:60%">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Wajib KTP</th>
                                                    <th>KTP-EL</th>
                                                    <th>Status Rekam</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ $warga->status_ktp_elektronik == '2' ? 'WAJIB' : 'BELUM' }}</td>
                                                    <td>{{ $warga->status_ktp_elektronik == '1' ? 'BELUM' : ($warga->status_ktp_elektronik == '2' ? 'KTP-EL' : '') }}
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statusRekamOptions = [
                                                                '1' => 'BELUM WAJIB',
                                                                '2' => 'BELUM REKAM',
                                                                '3' => 'SUDAH REKAM',
                                                                '4' => 'CARD PRINTED',
                                                                '5' => 'PRINT READY RECORD',
                                                                '6' => 'CARD SHIPPED',
                                                                '7' => 'SENT FOR CARD PRINTING',
                                                                '8' => 'CARD ISSUED',
                                                            ];
                                                        @endphp
                                                        {{ $statusRekamOptions[$warga->status_rekam] ?? '' }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nomor Kartu Keluarga</td>
                                    <td>:</td>
                                    <td>{{ $warga->nomor_kk }}</td>
                                </tr>
                                <tr>
                                    <td>Hubungan Dalam Keluarga</td>
                                    <td>:</td>
                                    <td>
                                        @switch($warga->hubungan_keluarga)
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
                                </tr>

                                <tr>
                                    <td>Jenis Kelamin</td>
                                    <td>:</td>
                                    <td>{{ $warga->jenis_kelamin }}</td>
                                </tr>
                                <tr>
                                    <td>Agama</td>
                                    <td>:</td>
                                    <td>{{ $warga->agama }}</td>
                                </tr>
                                <tr>
                                    <td>Status Penduduk</td>
                                    <td>:</td>
                                    <td>{{ $warga->kependudukan }}</td>
                                </tr>
                                <tr class="subtitle_head">
                                    <td colspan="3"><strong>DATA KELAHIRAN</strong></td>
                                </tr>
                                <tr>
                                    <td>Akta Kelahiran</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->no_akta) ? '-' : $warga->no_akta }}</td>
                                </tr>

                                <tr>
                                    <td>Tempat / Tanggal Lahir</td>
                                    <td>:</td>
                                    <td>
                                        {{ $warga->tempat_lahir }},
                                        {{ \Carbon\Carbon::parse($warga->tanggal_lahir)->translatedFormat('d F Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Waktu Lahir</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->waktu_lahir) || $warga->waktu_lahir == '00:00:00' ? '-' : $warga->waktu_lahir }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>Tempat Dilahirkan</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->tempat_dilahirkan) ? '-' : $warga->tempat_dilahirkan }}</td>
                                </tr>
                                <tr>
                                    <td>Jenis Kelahiran</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->jenis_kelahiran) ? '-' : $warga->jenis_kelahiran }}</td>
                                </tr>
                                <tr>
                                    <td>Anak Ke</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->anak_ke) ? '-' : $warga->anak_ke }}</td>
                                </tr>
                                <tr>
                                    <td>Penolong Kelahiran</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->penolong_kelahiran) ? '-' : $warga->penolong_kelahiran }}</td>
                                </tr>
                                <tr>
                                    <td>Berat Lahir</td>
                                    <td>:</td>
                                    <td>{{ $warga->berat_lahir }}</td>
                                </tr>
                                <tr>
                                    <td>Panjang Lahir</td>
                                    <td>:</td>
                                    <td>{{ $warga->panjang_lahir }}</td>
                                </tr>
                                <tr class="subtitle_head">
                                    <td colspan="3"><strong>PENDIDIKAN DAN PEKERJAAN</strong></td>
                                </tr>
                                <tr>
                                    <td>Pendidikan dalam KK</td>
                                    <td>:</td>
                                    <td>{{ $warga->pendidikan }}</td>
                                </tr>
                                <tr>
                                    <td>Pendidikan sedang ditempuh</td>
                                    <td>:</td>
                                    <td>{{ $warga->pendidikan_ditempuh }}</td>
                                </tr>
                                <tr>
                                    <td>Pekerjaan</td>
                                    <td>:</td>
                                    <td>{{ $warga->pekerjaan }}</td>
                                </tr>
                                <tr class="subtitle_head">
                                    <td colspan="3"><strong>DATA KEWARGANEGARAAN</strong></td>
                                </tr>
                                <tr>
                                    <td>Kewarganegaraan</td>
                                    <td>:</td>
                                    <td>{{ $warga->kewarganegaraan }}</td>
                                </tr>
                                <tr>
                                    <td>Nomor Paspor</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->no_paspor) ? '-' : $warga->no_paspor }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Paspor</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->tanggal_paspor) || $warga->tanggal_paspor == '0000-00-00' ? '-' : $warga->tanggal_paspor }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nomor KITAP/KITAS</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->no_kitas_kitap) ? '-' : $warga->no_kitas_kitap }}</td>
                                </tr>
                                <tr class="subtitle_head">
                                    <td colspan="3"><strong>ORANG TUA</strong></td>
                                </tr>
                                <tr>
                                    <td>NIK Ayah</td>
                                    <td>:</td>
                                    <td>{{ $warga->nik_ayah }}</td>
                                </tr>
                                <tr>
                                    <td>Nama Ayah</td>
                                    <td>:</td>
                                    <td>{{ $warga->nama_ayah_kandung }}</td>
                                </tr>
                                <tr>
                                    <td>NIK Ibu</td>
                                    <td>:</td>
                                    <td>{{ $warga->nik_ibu }}</td>
                                </tr>
                                <tr>
                                    <td>Nama Ibu</td>
                                    <td>:</td>
                                    <td>{{ $warga->nama_ibu_kandung }}</td>
                                </tr>
                                <tr class="subtitle_head">
                                    <td colspan="3"><strong>ALAMAT</strong></td>
                                </tr>
                                <tr>
                                    <td>Nomor Telepon</td>
                                    <td>:</td>
                                    <td>
                                        {{ empty($warga->no_telepon) ? '-' : '+62' . ltrim($warga->no_telepon, '0') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>Alamat Sebelumnya</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->alamat_sebelumnya) ? '-' : $warga->alamat_sebelumnya }}</td>
                                </tr>
                                <tr>
                                    <td>Alamat Sekarang</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->alamat_sekarang) ? '-' : $warga->alamat_sekarang }}</td>
                                </tr>
                                <tr>
                                    <td>Dusun</td>
                                    <td>:</td>
                                    <td>{{ $warga->dusun->no_dusun ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <td>Identitas RW</td>
                                    <td>:</td>
                                    <td>{{ $warga->identitasRw->nomor_rw }}</td>
                                </tr>
                                <tr>
                                    <td>Identitas RT</td>
                                    <td>:</td>
                                    <td>{{ $warga->identitasRt->nomor_rt }}</td>
                                </tr>
                                <tr class="subtitle_head">
                                    <td colspan="3"><strong>STATUS PERKAWINAN</strong></td>
                                </tr>
                                <tr>
                                    <td>Status Kawin</td>
                                    <td>:</td>
                                    <td>{{ $warga->no_akta_perkawinan ? 'KAWIN TERCATAT' : 'KAWIN TIDAK TERCATAT' }}</td>
                                </tr>
                                <tr>
                                    <td>Akta Perkawinan</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->no_akta_perkawinan) ? '-' : $warga->no_akta_perkawinan }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Perkawinan</td>
                                    <td>:</td>
                                    <td>
                                        @if (empty($warga->tanggal_perkawinan) || $warga->tanggal_perkawinan == '0000-00-00')
                                            -
                                        @else
                                            {{ $warga->tanggal_perkawinan }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Akta Perceraian</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->akta_perceraian) ? '-' : $warga->akta_perceraian }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Perceraian</td>
                                    <td>:</td>
                                    <td>
                                        @if (empty($warga->tanggal_perceraian) || $warga->tanggal_perceraian == '0000-00-00')
                                            -
                                        @else
                                            {{ $warga->tanggal_perceraian }}
                                        @endif
                                    </td>
                                </tr>
                                <tr class="subtitle_head">
                                    <td colspan="3"><strong>DATA KESEHATAN</strong></td>
                                </tr>
                                <tr>
                                    <td>Golongan Darah</td>
                                    <td>:</td>
                                    <td>{{ $warga->gol_darah }}</td>
                                </tr>
                                <tr>
                                    <td>Riwayat Cacat</td>
                                    <td>:</td>
                                    <td>{{ $warga->riwayat_cacat }}</td>
                                </tr>
                                <tr>
                                    <td>Riwayat Penyakit</td>
                                    <td>:</td>
                                    <td>{{ $warga->riwayat_penyakit }}</td>
                                </tr>
                                <tr>
                                    <td>Akseptor KB</td>
                                    <td>:</td>
                                    <td>
                                        @switch($warga->akseptor_kb)
                                            @case(1)
                                                PIL
                                            @break

                                            @case(2)
                                                IUD
                                            @break

                                            @case(3)
                                                SUNTIK
                                            @break

                                            @case(4)
                                                KONDOM
                                            @break

                                            @case(5)
                                                SUSUK KB
                                            @break

                                            @case(6)
                                                STERILISASI WANITA
                                            @break

                                            @case(7)
                                                STERILISASI PRIA
                                            @break

                                            @case(8)
                                                LAINNYA
                                            @break

                                            @case(9)
                                                BELUM MENGISI
                                            @break

                                            @default
                                                Tidak Diketahui
                                        @endswitch
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jenis Bansos</td>
                                    <td>:</td>
                                    <td>{{ empty($warga->jenis_bansos) ? '-' : $warga->jenis_bansos }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
