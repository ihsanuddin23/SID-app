@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Detail Data Posyandu</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-25">Nomor</th>
                                    <td>{{ $posyanduData->nomor }}</td>
                                </tr>
                                <tr>
                                    <th>Bulan</th>
                                    <td>{{ $posyanduData->bulan }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Bayi 0-12 Bulan</th>
                                    <td>{{ $posyanduData->jumlah_bayi_0_12_bulan }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Balita 1-5 Tahun</th>
                                    <td>{{ $posyanduData->jumlah_balita_1_5_tahun }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah WUS</th>
                                    <td>{{ $posyanduData->jumlah_wus }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah PUS</th>
                                    <td>{{ $posyanduData->jumlah_pus }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Ibu Hamil</th>
                                    <td>{{ $posyanduData->jumlah_hamil }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Ibu Menyusui</th>
                                    <td>{{ $posyanduData->jumlah_menyusui }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Bayi Lahir</th>
                                    <td>{{ $posyanduData->jumlah_bayi_lahir }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Bayi Meninggal</th>
                                    <td>{{ $posyanduData->jumlah_bayi_meninggal }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Kematian Ibu Hamil</th>
                                    <td>{{ $posyanduData->jumlah_kematian_ibu_hamil }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Ibu Melahirkan Meninggal</th>
                                    <td>{{ $posyanduData->jumlah_ibu_melahirkan }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Ibu Nifas Meninggal</th>
                                    <td>{{ $posyanduData->jumlah_nifas }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Petugas Kader PKK</th>
                                    <td>{{ $posyanduData->jumlah_petugas_kader_pkk }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Petugas PLKB</th>
                                    <td>{{ $posyanduData->jumlah_petugas_plkb }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Petugas Medis</th>
                                    <td>{{ $posyanduData->jumlah_petugas_medis_paramedis }}</td>
                                </tr>
                                <tr>
                                    <th>Keterangan</th>
                                    <td>{{ $posyanduData->keterangan }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('backend.posyanduhasil.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
