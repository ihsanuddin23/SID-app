@extends('frontend.master')
@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title bg-primary text-white py-4">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1 fw-bold">Jenis Bantuan Cikedokan</h1>
                <nav class="breadcrumbs">
                    <ol class="breadcrumb bg-transparent m-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white">Jenis Bantuan Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>

        @include('frontend.layanan-mandiri.index')

        <div class="container my-5">
            @if (Session::has('success'))
                <div class="alert alert-success mt-3">
                    <i class="fas fa-check-circle"></i> {{ Session::get('success') }}
                </div>
            @endif

            <div class="mt-4">
                <h4 class="text-center text-primary fw-bold">Jenis Bantuan Anda</h4>
                <div class="d-flex justify-content-center">
                    <div class="card shadow-lg border-0" style="max-width: 500px;">
                        <div class="card-body text-center">
                            <i class="fas fa-hands-helping fa-3x text-primary mb-3"></i>
                            @if (!empty($warga->jenis_bansos))
                                <p class="fw-bold text-dark">
                                    Untuk <span class="text-primary">{{ $warga->nama ?? 'Nama Tidak Ditemukan' }}</span>
                                    dengan NIK <span class="text-primary">{{ $warga->nik ?? 'NIK Tidak Ditemukan' }}</span>
                                    dan Nomor KK <span
                                        class="text-primary">{{ $warga->no_kk ?? 'KK Tidak Ditemukan' }}</span>,
                                    mendapatkan bantuan <span
                                        class="text-success fw-bold">{{ $warga->jenis_bansos }}</span>.
                                </p>
                            @else
                                <p class="fw-bold text-danger">
                                    Maaf, <span class="text-primary">{{ $warga->nama ?? 'Nama Tidak Ditemukan' }}</span>
                                    dengan NIK <span class="text-primary">{{ $warga->nik ?? 'NIK Tidak Ditemukan' }}</span>
                                    dan Nomor KK <span
                                        class="text-primary">{{ $warga->nomor_kk ?? 'KK Tidak Ditemukan' }}</span>,
                                    saat ini <span class="text-danger fw-bold">belum menerima bantuan sosial</span>.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
