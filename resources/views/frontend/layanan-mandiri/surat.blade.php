@extends('frontend.master')
@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Profil Penduduk Cikedokan</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Profil Penduduk Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>
        @include('frontend.layanan-mandiri.index')
    </main>
    <section id="laporanMandiri" class="section py-5">
        <div class="container">
            <div class="mb-4 text-center">
                <h4 class="fw-bold text-dark">Layanan Surat</h4>
                <p class="text-muted">Silakan isi formulir laporan Anda dengan lengkap.</p>
            </div>
            <div class="row bg-light p-4 rounded shadow-lg">
                <div class="col-md-12">
                    <table class="table table-bordered dataTable table-striped table-hover">
                        <thead class="bg-gray disabled color-palette">
                            <tr>
                                <th class="text-center uppercase" width="1%">No</th>
                                <th class="text-center uppercase">Aksi</th>
                                <th width="70%">Layanan Administrasi Surat</th>
                                <th class="text-center uppercase" width="10%">Kode Surat</th>
                                <th class="text-center uppercase" width="10%">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">1</td>
                                <td class="text-center">
                                    <a href="{{ route('frontend.layanan.mandiri.suratpengantar') }}"
                                        class="btn btn-info btn-social btn-mandiri bg-purple btn-sm" title="Buat Surat">
                                        Buat Surat</a>
                                </td>
                                <td>Keterangan Pengantar</td>
                                <td class="text-center">S-01</td>
                                <td class="text-center"></td>
                            </tr>
                            <tr>
                                <td class="text-center">2</td>
                                <td class="text-center">
                                    <a href="{{ route('frontend.layanan.mandiri.suratketeranganpindahpenduduk') }}"
                                        class="btn btn-info btn-social btn-mandiri bg-purple btn-sm" title="Buat Surat">
                                        Buat Surat</a>
                                </td>
                                <td>Keterangan Pindah Penduduk</td>
                                <td class="text-center">S-02</td>
                                <td class="text-center"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
