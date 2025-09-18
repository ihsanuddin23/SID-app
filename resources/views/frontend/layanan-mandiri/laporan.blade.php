@extends('frontend.master')
@section('content')
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    <main class="main">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Profil Penduduk Cikedokan</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Profil Penduduk Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>
        @include('frontend.layanan-mandiri.index')

        <section id="laporanMandiri" class="section py-5">
            <div class="container">
                <div class="mb-4 text-center">
                    <h4 class="fw-bold text-dark">Buat Laporan</h4>
                    <p class="text-muted">Silakan isi formulir laporan Anda dengan lengkap.</p>
                </div>
                <div class="row bg-light p-4 rounded shadow-lg">
                    <div class="col-md-12">
                        <form action="{{ route('frontend.layanan.mandiri.storeLaporan') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" value="{{ $warga->nama }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">NIK</label>
                                <input type="text" class="form-control" value="{{ $warga->nik }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Jenis Laporan</label>
                                <select name="jenis_laporan"
                                    class="form-select @error('jenis_laporan') is-invalid @enderror">
                                    <option value="" disabled selected>Pilih jenis laporan</option>
                                    <option value="administrasi"
                                        {{ old('jenis_laporan') == 'administrasi' ? 'selected' : '' }}>Administrasi</option>
                                    <option value="keamanan" {{ old('jenis_laporan') == 'keamanan' ? 'selected' : '' }}>
                                        Keamanan</option>
                                    <option value="gangguan" {{ old('jenis_laporan') == 'gangguan' ? 'selected' : '' }}>
                                        Gangguan</option>
                                    <option value="infrastruktur"
                                        {{ old('jenis_laporan') == 'infrastruktur' ? 'selected' : '' }}>Infrastruktur
                                    </option>
                                    <option value="bencana" {{ old('jenis_laporan') == 'bencana' ? 'selected' : '' }}>
                                        Bencana</option>
                                    <option value="lainnya" {{ old('jenis_laporan') == 'lainnya' ? 'selected' : '' }}>
                                        Lainnya</option>
                                </select>
                                @error('jenis_laporan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Laporan</label>
                                <input type="text" name="judul_laporan"
                                    class="form-control @error('judul_laporan') is-invalid @enderror"
                                    placeholder="Masukkan judul laporan" value="{{ old('judul_laporan') }}">
                                @error('judul_laporan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Isi Laporan</label>
                                <textarea name="isi_laporan" class="form-control @error('isi_laporan') is-invalid @enderror" rows="4"
                                    placeholder="Masukkan isi laporan">{{ old('isi_laporan') }}</textarea>
                                @error('isi_laporan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Lampiran Foto (Opsional)</label>

                                <input type="file" name="foto1"
                                    class="form-control @error('foto1') is-invalid @enderror mb-2">
                                @error('foto1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <input type="file" name="foto2"
                                    class="form-control @error('foto2') is-invalid @enderror mb-2">
                                @error('foto2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <input type="file" name="foto3"
                                    class="form-control @error('foto3') is-invalid @enderror">
                                @error('foto3')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-dark w-100 mt-3">
                                <i class="fa fa-paper-plane"></i> Kirim Laporan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
