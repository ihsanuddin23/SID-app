@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card shadow-lg">
                <h5 class="card-header text-center">Layanan Surat</h5>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Aksi</th>
                                    <th class="text-center">Layanan Administrasi Surat</th>
                                    <th class="text-center">Kode Surat</th>
                                    <th class="text-center">Lampiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td class="text-center">
                                        <a href="{{ route('backend.surat.suratpengantar') }}"
                                            class="btn btn-info btn-social btn-mandiri bg-purple btn-sm" title="Buat Surat">
                                            Buat Surat
                                        </a>
                                    </td>
                                    <td class="text-center">Keterangan Pengantar</td>
                                    <td class="text-center">S-01</td>
                                    <td class="text-center"></td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td class="text-center">
                                        <a href="{{ route('backend.surat.suratketeranganpindahpenduduk') }}"
                                            class="btn btn-info btn-social btn-mandiri bg-purple btn-sm" title="Buat Surat">
                                            Buat Surat
                                        </a>
                                    </td>
                                    <td class="text-center">Keterangan Pindah Penduduk</td>
                                    <td class="text-center">S-02</td>
                                    <td class="text-center"></td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td class="text-center">
                                        <a href="{{ route('backend.surat.suratketerangankurangmampu') }}"
                                            class="btn btn-info btn-social btn-mandiri bg-purple btn-sm" title="Buat Surat">
                                            Buat Surat
                                        </a>
                                    </td>
                                    <td class="text-center">Keterangan Kurang Mampu</td>
                                    <td class="text-center">S-03</td>
                                    <td class="text-center"></td>
                                </tr>
                                <!-- Add more rows as necessary -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
