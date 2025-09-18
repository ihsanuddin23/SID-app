@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-lg border-0 rounded-lg">
                        <!-- Header -->
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h4 class="mb-0"><i class="fas fa-user me-2"></i> Detail RT</h4>
                        </div>

                        <!-- Body -->
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <!-- Nomor RT -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="text-muted mb-1">Nomor RT</h6>
                                        <p class="fw-bold text-dark m-0">{{ $identitasrt->nomor_rt }}</p>
                                    </div>
                                </div>

                                <!-- Nama Ketua RT -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="text-muted mb-1">Nama Ketua RT</h6>
                                        <p class="fw-bold text-dark m-0">{{ $identitasrt->nama_ketua_rt }}</p>
                                    </div>
                                </div>

                                <!-- Tanggal Lahir Ketua RT -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="text-muted mb-1">Tanggal Lahir Ketua RT</h6>
                                        <p class="fw-bold text-dark m-0">{{ $identitasrt->tanggal_lahir_ketua_rt }}</p>
                                    </div>
                                </div>

                                <!-- Pendidikan Ketua RT -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="text-muted mb-1">Pendidikan Ketua RT</h6>
                                        <p class="fw-bold text-dark m-0">{{ $identitasrt->pendidikan_ketua_rt }}</p>
                                    </div>
                                </div>

                                <!-- Pekerjaan Ketua RT -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="text-muted mb-1">Pekerjaan Ketua RT</h6>
                                        <p class="fw-bold text-dark m-0">{{ $identitasrt->pekerjaan_ketua_rt }}</p>
                                    </div>
                                </div>

                                <!-- Nomor Telepon Ketua RT -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light">
                                        <h6 class="text-muted mb-1">Nomor Telepon Ketua RT</h6>
                                        <p class="fw-bold text-dark m-0">
                                            @php
                                                $nomor = ltrim($identitasrt->nomor_telepon_ketua_rt, '0'); // Hilangkan 0 di awal
                                                $nomor = substr_replace($nomor, '-', 3, 0); // Tambah "-" setelah 3 angka pertama
                                                $nomor = substr_replace($nomor, '-', 8, 0); // Tambah "-" setelah 8 angka pertama
                                            @endphp
                                            {{ '+62 ' . $nomor }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('backend.identitasrt.index') }}" class="btn btn-outline-secondary me-2">
                                    Kembali
                                </a>
                                <a href="{{ route('backend.identitasrt.edit', $identitasrt->id) }}"
                                    class="btn btn-warning me-2">
                                    Edit
                                </a>
                            </div>
                        </div> <!-- End Card Body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
