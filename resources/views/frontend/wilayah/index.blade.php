@extends('frontend.master')
@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Data Demografi Berdasar Populasi per Wilayah</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Data Demografi Berdasar Populasi per Wilayah</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="container-default bg-gray" id="index-identitas-rt">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="container mt-5">
                            <h2 class="text-center mb-4">Data Demografi Berdasar Populasi per Wilayah</h2>
                            <!-- Tabel Data -->
                            <div class="identitas-rt">
                                @if ($wilayah->isEmpty())
                                    <p class="text-center">Tidak Ada Data Demografi Berdasar Populasi per Wilayah.</p>
                                @else
                                    <div class="table-responsive">
                                        <table id="identitasRtTable" class="table table-bordered table-striped table-hover">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th class="text-center">No Dusun</th>
                                                    <th class="text-center">Nama Kawil</th>
                                                    <th class="text-center">Jumlah RT</th>
                                                    <th class="text-center">Jumlah KK</th>
                                                    <th class="text-center">Jiwa</th>
                                                    <th class="text-center">Laki-laki</th>
                                                    <th class="text-center">Perempuan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($wilayah as $dusun)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td>{{ $dusun->no_dusun ?? '-' }}</td>
                                                        <td>{{ $dusun->nama_kawil ?? '-' }}</td>
                                                        <td class="text-center">{{ $dusun->identitasRt->count() }}</td>
                                                        <td class="text-center">{{ $dusun->jumlah_kk ?? '0' }}</td>
                                                        <td class="text-center">{{ $dusun->jumlah_jiwa ?? '0' }}</td>
                                                        <td class="text-center">{{ $dusun->jumlah_laki ?? '0' }}</td>
                                                        <td class="text-center">{{ $dusun->jumlah_perempuan ?? '0' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                            <!-- End Tabel -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
