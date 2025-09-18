@extends('frontend.master')

@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Visi Misi Desa Cikedokan</h1> <!-- Kurangi margin bawah -->
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Demografi Desa Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        <!-- Starter Section -->
        <section id="starter-section" class="starter-section section">
            <div class="container pt-3 pb-5" data-aos="fade-up"> <!-- Kurangi padding atas -->
                <div class="text-center">
                    <h2 class="fw-bold">Desa Cikedokan</h2>
                    <p class="text-muted">Periode 2021 - 2027</p>
                </div>

                <hr class="my-3"> <!-- Kurangi margin horizontal -->

                <div class="row mt-3"> <!-- Kurangi margin atas -->
                    <!-- Visi -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary fw-bold">Visi</h5>
                                <p class="card-text text-muted">
                                    "Terbangunnya Tata Kelola Pemerintah Desa yang Baik dan Bersih Guna
                                    Mewujudkan Pembangunan Berkelanjutan Menuju Masyarakat yang Mandiri, Sehat, dan
                                    Sejahtera."
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Misi -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary fw-bold">Misi</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">1. Optimalisasi Potensi Desa, Melalui Program Wisata Desa.
                                    </li>
                                    <li class="list-group-item">2. Menciptakan Produk Hukum Setiap Tahunnya.</li>
                                    <li class="list-group-item">3. Mengurangi Angka Kemiskinan Melalui Program Optimalisasi
                                        Penyerapan Tenaga Kerja.</li>
                                    <li class="list-group-item">4. Meningkatkan Sumber Daya Manusia yang Berkelanjutan.</li>
                                    <li class="list-group-item">5. Memelihara Stabilitas Kehidupan Masyarakat yang Aman,
                                        Tertib, Tentram, dan Dinamis.</li>
                                    <li class="list-group-item">6. Menjaga Keseimbangan Alam dan Pelestarian Lingkungan
                                        Melalui Program Desa Bersih.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Starter Section -->
    </main>
@endsection
