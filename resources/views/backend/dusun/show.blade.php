@extends('backend.master')

@section('content')
    <style>
        h4 {
            color: white;
        }

        /* Custom Gradient Header */
        .card-header-gradient {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
        }

        /* Hover effect for relation cards */
        .card-relasi {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-relasi:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
    </style>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-lg border-0 rounded-lg">
                        <!-- Header -->
                        <div class="card-header card-header-gradient text-white text-center py-3">
                            <h4 class="mb-0">
                                <i class="fas fa-map-marked-alt me-2"></i>
                                Detail Dusun
                            </h4>
                        </div>
                        <!-- Card Body -->
                        <div class="card-body p-4">
                            <!-- Informasi Dasar Dusun -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card border-0">
                                        <div class="card-body text-center">
                                            <h6 class="card-subtitle text-muted mb-2">Nomor Dusun</h6>
                                            <h5 class="card-title fw-bold">{{ $dusun->no_dusun }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0">
                                        <div class="card-body text-center">
                                            <h6 class="card-subtitle text-muted mb-2">Nama Kawil</h6>
                                            <h5 class="card-title fw-bold">{{ $dusun->nama_kawil }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Detail Relasi -->
                            <div class="row">
                                <!-- Total RW & Daftar RW -->
                                <div class="col-md-4 mb-3">
                                    <div class="card card-relasi border-primary shadow-sm">
                                        <div class="card-header bg-primary text-white">
                                            <i class="fas fa-users me-1"></i> RW
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title text-center">{{ $dusun->identitasRw->count() }}</h5>
                                            @if ($dusun->identitasRw->isNotEmpty())
                                                <ul class="list-group list-group-flush">
                                                    @foreach ($dusun->identitasRw as $rw)
                                                        <li class="list-group-item">
                                                            <i class="fas fa-user-friends me-1"></i> RW {{ $rw->nomor_rw }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-center text-muted">Tidak ada RW</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- Total RT & Daftar RT -->
                                <div class="col-md-4 mb-3">
                                    <div class="card card-relasi border-success shadow-sm">
                                        <div class="card-header bg-success text-white">
                                            <i class="fas fa-home me-1"></i> RT
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title text-center">{{ $dusun->identitasRt->count() }}</h5>
                                            @if ($dusun->identitasRt->isNotEmpty())
                                                <ul class="list-group list-group-flush">
                                                    @foreach ($dusun->identitasRt as $rt)
                                                        <li class="list-group-item">
                                                            <i class="fas fa-building me-1"></i> RT {{ $rt->nomor_rt }}<br>
                                                            <small class="text-muted">(RW
                                                                {{ $rt->identitasRw->nomor_rw ?? '-' }})</small>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-center text-muted">Tidak ada RT</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- Total Penduduk -->
                                <div class="col-md-4 mb-3">
                                    <div class="card card-relasi border-warning shadow-sm">
                                        <div class="card-header bg-warning text-white">
                                            <i class="fas fa-user-check me-1"></i> Penduduk
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title text-center">{{ $dusun->warga->count() }}</h5>
                                            @if ($dusun->warga->isNotEmpty())
                                                <ul class="list-group list-group-flush">
                                                    @foreach ($dusun->warga->take(5) as $w)
                                                        <li class="list-group-item">
                                                            <i class="fas fa-user me-1"></i> {{ $w->nama }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                @if ($dusun->warga->count() > 5)
                                                    <p class="text-center text-muted mb-0">... dan
                                                        {{ $dusun->warga->count() - 5 }} lainnya</p>
                                                @endif
                                            @else
                                                <p class="text-center text-muted">Tidak ada penduduk</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer text-end">
                            <a href="{{ route('backend.dusun.index') }}" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <a href="{{ route('backend.dusun.edit', $dusun->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
