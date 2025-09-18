@extends('frontend.master')
@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Identitas RT Desa Cikedokan</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Identitas RT Desa Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="container-default bg-gray" id="index-identitas-rt">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">

                        <div class="container mt-5">
                            <h2 class="text-center mb-4">Data Identitas RT Desa Cikedokan</h2>

                            <!-- Identitas RT Table -->
                            <div class="identitas-rt">

                                @if ($identitasrt->isEmpty())
                                    <p class="text-center">Tidak ada data Identitas RT.</p>
                                @else
                                    <div class="table-responsive">
                                        <table id="identitasRtTable" class="table table-bordered table-striped table-hover">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="width: 10%;">No</th>
                                                    <th style="width: 10%;">Dusun</th>
                                                    <th style="width: 10%;">RW</th>
                                                    <th style="width: 10%;">RT</th>
                                                    <th style="width: 20%;">Nama Ketua RT</th>
                                                    <th style="width: 20%;">Jumlah Warga</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($identitasrt as $identitas)
                                                    <tr>
                                                        <td>
                                                            {{ ($identitasrt->currentPage() - 1) * $identitasrt->perPage() + $loop->iteration }}
                                                        </td>
                                                        <td>{{ $identitas->dusun->no_dusun }}</td>
                                                        <td>{{ $identitas->identitasRw->nomor_rw }}</td>
                                                        <td>{{ $identitas->nomor_rt }}</td>
                                                        <td>{{ Str::title($identitas->nama_ketua_rt) }}</td>

                                                        <td>{{ $identitas->jumlah_warga }}</td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>

                            <!-- Pagination -->
                            <div class="pagination-container text-right mt-3">
                                {{ $identitasrt->links() }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
