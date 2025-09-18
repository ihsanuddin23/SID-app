@extends('frontend.master')

@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Demografi Desa Cikedokan</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Demografi Desa Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->



        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">

            <div class="container" data-aos="fade-up">
                {{-- Sarana Prasarana --}}
                <h1 class="text-center mb-4">Sarana Prasarana</h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-dark">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Jenis Sarana Prasarana</th>
                                    <th scope="col">Kondisi</th>
                                    <th scope="col">Jumlah/Volume(m²)</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($saranaPrasarana as $key => $sarana)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $sarana->sarana_prasarana }}</td>
                                        <td>{{ $sarana->kondisi ?? '-' }}</td>
                                        <td>{{ $sarana->jumlah }}</td>
                                        <td>{{ $sarana->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Data tidak tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Sarana Tempat Tinggal --}}
                <h1 class="text-center mb-4">Sarana Tempat Tinggal</h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-dark">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">JenisSarana Tempat Tinggal</th>
                                    <th scope="col">Kondisi</th>
                                    <th scope="col">Jumlah/Volume(m²)</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tempatTinggal as $key => $tempat)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $tempat->sarana_tempat_tinggal }}</td>
                                        <td>{{ $tempat->kondisi }}</td>
                                        <td>{{ $tempat->jumlah }}</td>
                                        <td>{{ $tempat->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Data tidak tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Fasilitas Umum --}}
                <h1 class="text-center mb-4">Fasilitas Umum</h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-dark">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Jenis Fasilitas Umum</th>
                                    <th scope="col">Kondisi</th>
                                    <th scope="col">Jumlah/Volume(m²)</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fasilitasumum as $key => $fasilitas)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $fasilitas->fasilitas_umum }}</td>
                                        <td>{{ $fasilitas->kondisi ?? '-' }}</td>
                                        <td>{{ $fasilitas->jumlah }}</td>
                                        <td>{{ $fasilitas->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Data tidak tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Kemasyarakatan --}}
                <h1 class="text-center mb-4">Kemasyarakatan</h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-dark">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Jenis kemasyarakatan</th>
                                    <th scope="col">Jumlah/Volume(m²)</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kemasyarakatan as $key => $rakyat)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $rakyat->kemasyarakatan }}</td>
                                        <td>{{ $rakyat->jumlah }}</td>
                                        <td>{{ $rakyat->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Data tidak tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Usaha --}}
                <h1 class="text-center mb-4">Usaha</h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-dark">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Jenis Usaha</th>
                                    <th scope="col">Jumlah/Volume(m²)</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usaha as $key => $u)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $u->usaha }}</td>
                                        <td>{{ $u->jumlah }}</td>
                                        <td>{{ $u->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Data tidak tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Pendidikan --}}
                <h1 class="text-center mb-4">Pendidikan</h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-dark">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Jenis Pendidikan</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Jumlah/Volume(m²)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendidikan as $key => $u)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $u->jenis }}</td>
                                        <td>{{ $u->nama ?? '-' }}</td>
                                        <td>{{ $u->jumlah }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Data tidak tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Sarana Usaha --}}
                <h1 class="text-center mb-4">Sarana Usaha</h1>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-dark">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Jenis Sarana Usaha</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Jumlah/Volume(m²)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($saranausaha as $key => $su)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $su->jenis }}</td>
                                        <td>{{ $su->nama ?? '-' }}</td>
                                        <td>{{ $su->jumlah }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Data tidak tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </section><!-- /Starter Section Section -->
    </main>
@endsection
