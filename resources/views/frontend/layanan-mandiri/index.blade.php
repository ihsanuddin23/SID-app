@if (Session::has('warga'))
    <div class="container mt-10 mb-10">
        <div class="row justify-content-center">
            <div class="d-flex flex-wrap justify-content-center gap-3 mt-5">
                <!-- Card Profil -->
                <a href="{{ route('frontend.layanan.mandiri.profile') }}" class="text-decoration-none">
                    <div class="card text-center"
                        style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center;">
                        <div class="card-body">
                            <i class="fa fa-user fa-3x mb-2"></i>
                            <h5 class="card-title">Profil</h5>
                        </div>
                    </div>
                </a>

                <!-- Card Bantuan -->
                <a href="{{ route('frontend.layanan.mandiri.bantuan') }}" class="text-decoration-none">
                    <div class="card text-center"
                        style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center;">
                        <div class="card-body">
                            <i class="fa fa-hand-holding-heart fa-3x mb-2"></i>
                            <h5 class="card-title">Bantuan</h5>
                        </div>
                    </div>
                </a>

                <!-- Card Laporan -->
                <a href="{{ route('frontend.layanan.mandiri.laporan') }}" class="text-decoration-none">
                    <div class="card text-center"
                        style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center;">
                        <div class="card-body">
                            <i class="fa fa-file-alt fa-3x mb-2"></i>
                            <h5 class="card-title">Laporan</h5>
                        </div>
                    </div>
                </a>

                {{-- <!-- Card Surat -->
                <a href="{{ route('frontend.layanan.mandiri.surat') }}" class="text-decoration-none">
                    <div class="card text-center"
                        style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center;">
                        <div class="card-body">
                            <i class="fa fa-envelope fa-3x mb-2"></i>
                            <h5 class="card-title">Surat</h5>
                        </div>
                    </div>
                </a> --}}


            </div>
        </div>
    </div>
@else
    <section id="layananMandiri" class="section mb-10">
        <div class="container">
            <div class="row align-items-center bg-light p-4 rounded shadow">
                <div class="col-md-6 text-md-start text-center">
                    <h4 class="font-weight-bold text-primary">LAYANAN MANDIRI</h4>
                    <p class="text-muted">Silakan masukkan NIK dan PIN Anda.</p>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('message'))
                        <div class="alert alert-warning">
                            {{ session('message') }}
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <form action="{{ route('frontend.layanan.mandiri.login') }}" method="POST" class="text-center">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="nik" class="form-control border-primary me-2"
                                placeholder="Masukkan NIK Anda" required>
                        </div>
                        <div class="input-group mt-2">
                            <input type="password" name="pin" class="form-control border-primary"
                                placeholder="Masukkan PIN Anda" required>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary" type="submit">Masuk Layanan Mandiri</button>
                            <button class="btn btn-secondary" type="button">Reset PIN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endif
@if (session('status_tidak_aktif'))
    <!-- Modal untuk kependudukan TIDAK AKTIF -->
    <div class="modal fade" id="modalStatusTidakAktif" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="modalTitle">Akses Ditolak</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>{{ session('status_tidak_aktif') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk menampilkan modal jika session 'status_tidak_aktif' ada -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById('modalStatusTidakAktif'));
            myModal.show();
        });
    </script>
@endif
