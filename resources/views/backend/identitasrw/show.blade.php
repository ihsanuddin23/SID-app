@extends('backend.master')

@section('content')
    <style>
        h4 {
            color: white;
        }

        /* Custom styling untuk card */
        .card-header-custom {
            background-color: #060606;
        }

        .info-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
    </style>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-lg border-0 rounded-lg">
                        <!-- Header -->
                        <div class="card-header card-header-custom text-white text-center py-3">
                            <h4 class="mb-0">
                                <i class="fas fa-user-shield me-2"></i>
                                Detail Identitas RW
                            </h4>
                        </div>
                        <!-- Body -->
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <!-- Nomor RW -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light info-card">
                                        <h6 class="text-muted mb-1">Nomor RW</h6>
                                        <p class="fw-bold text-dark m-0">{{ $identitasrw->nomor_rw }}</p>
                                    </div>
                                </div>
                                <!-- Dusun -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light info-card">
                                        <h6 class="text-muted mb-1">Dusun</h6>
                                        <p class="fw-bold text-dark m-0">
                                            Dusun {{ $identitasrw->dusun->no_dusun ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Nama Ketua RW -->
                                <div class="col-md-12">
                                    <div class="p-3 border rounded bg-light info-card">
                                        <h6 class="text-muted mb-1">Nama Ketua RW</h6>
                                        <p class="fw-bold text-dark m-0">{{ $identitasrw->nama_ketua_rw }}</p>
                                    </div>
                                </div>
                                <!-- Nomor Telepon -->
                                <div class="col-md-12">
                                    <div class="p-3 border rounded bg-light info-card">
                                        <h6 class="text-muted mb-1">Nomor Telepon</h6>
                                        <p class="fw-bold text-dark m-0">
                                            <i class="fas fa-phone-alt me-1"></i>
                                            {{ $identitasrw->nomor_telepon_ketua_rw }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Total RT -->
                                <div class="col-md-4">
                                    <div class="p-3 border rounded bg-light info-card">
                                        <h6 class="text-muted mb-1">Total RT</h6>
                                        <p class="fw-bold text-dark m-0">
                                            {{ $identitasrw->identitasRt->count() }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Daftar RT -->
                                <div class="col-md-8">
                                    <div class="p-3 border rounded bg-light info-card">
                                        <h6 class="text-muted mb-1">Daftar RT</h6>
                                        @if ($identitasrw->identitasRt->isNotEmpty())
                                            <ul class="list-unstyled mb-0">
                                                @foreach ($identitasrw->identitasRt as $rt)
                                                    <li>RT {{ $rt->nomor_rt }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="fw-bold text-dark m-0">-</p>
                                        @endif
                                    </div>
                                </div>
                                <!-- Total Penduduk -->
                                <div class="col-md-12">
                                    <div class="p-3 border rounded bg-light info-card">
                                        <h6 class="text-muted mb-1">Total Penduduk</h6>
                                        <p class="fw-bold text-dark m-0">
                                            {{ $identitasrw->warga->count() }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Footer -->
                        <div class="card-footer text-end">
                            <a href="{{ route('backend.identitasrw.index') }}" class="btn btn-outline-secondary me-2">
                                Kembali
                            </a>
                            <a href="{{ route('backend.identitasrw.edit', $identitasrw->id) }}" class="btn btn-warning">
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
