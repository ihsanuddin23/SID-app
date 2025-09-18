@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-lg border-0 rounded-lg">
                        <!-- Header Card -->
                        <div class="card-header bg-gradient-primary text-white text-center py-4">
                            <h4 class="mb-0">
                                <i class="fas fa-user-tie me-2"></i> Detail Data Pemerintah
                            </h4>
                        </div>
                        <!-- Body Card -->
                        <div class="card-body p-5">
                            <!-- Header: Thumbnail, Nama, dan Jabatan -->
                            <div class="row mb-4 align-items-center">
                                <!-- Thumbnail -->
                                <div class="col-md-4 text-center">
                                    @if ($pemerintah->thumbnail)
                                        <img src="{{ asset('storage/' . $pemerintah->thumbnail) }}"
                                            alt="{{ $pemerintah->nama }}" class="img-fluid rounded-circle mb-3"
                                            style="max-width: 180px; height: auto; border: 4px solid #fff;">
                                    @else
                                        <div class="rounded-circle bg-secondary d-inline-block mb-3"
                                            style="width: 180px; height: 180px; line-height: 180px;">
                                            <i class="fas fa-user text-white" style="font-size: 4rem;"></i>
                                        </div>
                                    @endif
                                </div>
                                <!-- Nama & Jabatan -->
                                <div class="col-md-8">
                                    <h5 class="fw-bold text-dark">{{ $pemerintah->nama }}</h5>
                                    <p class="text-muted">{{ $pemerintah->jabatan }}</p>
                                </div>
                            </div>
                            <!-- Detail Informasi -->
                            <div class="row g-3">
                                <!-- NIAP -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">NIAP</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->niap }}</p>
                                    </div>
                                </div>
                                <!-- Tempat Lahir -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Tempat Lahir</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->tempat_lahir }}</p>
                                    </div>
                                </div>
                                <!-- Tanggal Lahir -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Tanggal Lahir</h6>
                                        <p class="fw-bold text-white m-0">
                                            {{ \Carbon\Carbon::parse($pemerintah->tanggal_lahir)->format('d F Y') }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Agama -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Agama</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->agama }}</p>
                                    </div>
                                </div>
                                <!-- Pendidikan Terakhir -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Pendidikan Terakhir</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->pendidikan_terakhir }}</p>
                                    </div>
                                </div>
                                <!-- Nomor SK -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Nomor SK</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->nomor_sk ?? '-' }}</p>
                                    </div>
                                </div>
                                <!-- Tanggal SK -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Tanggal SK</h6>
                                        <p class="fw-bold text-white m-0">
                                            {{ $pemerintah->tanggal_sk ? \Carbon\Carbon::parse($pemerintah->tanggal_sk)->format('d F Y') : '-' }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Masa Jabatan -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Masa Jabatan</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->masa_jabatan }}</p>
                                    </div>
                                </div>
                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Status</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->status }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Tupoksi Jabatan -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="p-3 rounded" style="background-color: rgba(0,0,0,0.7);">
                                        <h6 class="mb-1 text-white">Tupoksi Jabatan</h6>
                                        <p class="fw-bold text-white m-0">{{ $pemerintah->tupoksi_jabatan }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('backend.pemerintah.index') }}" class="btn btn-outline-light me-2">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                                <a href="{{ route('backend.pemerintah.edit', $pemerintah->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
