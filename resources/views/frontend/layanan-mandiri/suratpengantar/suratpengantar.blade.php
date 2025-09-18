@extends('frontend.master')
@section('content')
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
    </main>
    <section id="laporanMandiri" class="section py-5">
        <div class="container">
            <div class="mb-4 text-center">
                <h4 class="fw-bold text-dark">Layanan Surat</h4>
                <p class="text-muted">Silakan isi formulir laporan Anda dengan lengkap.</p>
            </div>
            <!-- Tombol Kembali di atas kiri -->
            <div class="mb-3 text-start">
                <a href="{{ route('frontend.layanan.mandiri.surat') }}" class="btn"
                    style="background-color: #060606; color: #ffffff;">
                    ← Kembali
                </a>
            </div>


            <div class="row bg-light p-4 rounded shadow-lg">

                <div class="col-md-12">
                    <!-- Title: Surat Keterangan Pengantar -->
                    <div class="text-center mb-4" style="color: #060606;">
                        <h2 class="fw-bold text-uppercase" style="color: #060606;">Surat Keterangan Pengantar</h2>
                        <!-- Garis hr menyesuaikan lebar dengan row -->
                        <hr class="w-100 mx-auto" style="border-top: 2px solid #060606;" />
                    </div>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form id="validasi" action="{{ route('frontend.layanan.mandiri.storesurat') }}" method="POST"
                        target="_blank" class="form-surat form-horizontal">
                        @csrf

                        <!-- NIK / Nama -->
                        <div class="form-group row mb-3">
                            <label for="nik" class="col-sm-3 col-form-label">NIK / Nama</label>
                            <div class="col-sm-9">
                                <input disabled class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->nik }} - {{ $wargaDetails->nama }}">
                                <input type="hidden" name="nik" value="{{ $wargaDetails->nik }}">
                                <input type="hidden" name="nama" value="{{ $wargaDetails->nama }}">
                                <input type="hidden" name="warga_id" value="{{ $wargaDetails->id }}">
                            </div>
                        </div>

                        <!-- Tempat / Tanggal Lahir / Umur -->
                        <div class="form-group row mb-3">
                            <label for="keperluan" class="col-sm-3 col-form-label">Tempat / Tanggal Lahir / Umur</label>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->tempat_lahir }}" disabled>
                                <input type="hidden" name="tempat_lahir" value="{{ $wargaDetails->tempat_lahir }}">
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ \Carbon\Carbon::parse($wargaDetails->tanggal_lahir)->format('d M Y') }}"
                                    disabled>
                                <input type="hidden" name="tanggal_lahir" value="{{ $wargaDetails->tanggal_lahir }}">
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ \Carbon\Carbon::parse($wargaDetails->tanggal_lahir)->age }} TAHUN" disabled>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group row mb-3">
                            <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->alamat_sekarang }} RT {{ $wargaDetails->identitasRt ? $wargaDetails->identitasRt->nomor_rt : 'Tidak ada' }} / RW {{ $wargaDetails->dusun ? $wargaDetails->dusun->no_dusun : 'Tidak ada' }} DUSUN {{ $wargaDetails->identitasRw ? $wargaDetails->identitasRw->nomor_rw : 'Tidak ada' }}"
                                    disabled>
                                <input type="hidden" name="alamat_sekarang" value="{{ $wargaDetails->alamat_sekarang }}">
                                <!-- Input Hidden untuk dusun_id, identitas_rt_id, dan identitas_rw_id -->
                                <input type="hidden" name="dusun_id"
                                    value="{{ $wargaDetails->dusun ? $wargaDetails->dusun->id : '' }}">
                                <input type="hidden" name="identitas_rt_id"
                                    value="{{ $wargaDetails->identitasRt ? $wargaDetails->identitasRt->id : '' }}">
                                <input type="hidden" name="identitas_rw_id"
                                    value="{{ $wargaDetails->identitasRw ? $wargaDetails->identitasRw->id : '' }}">
                            </div>
                        </div>

                        <!-- Pendidikan / Kewarganegaraan / Agama in one row -->
                        <div class="form-group row mb-3">
                            <label for="pendidikan" class="col-sm-3 col-form-label">Pendidikan / Warga Negara /
                                Agama</label>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->pendidikan }}" disabled>
                                <input type="hidden" name="pendidikan" value="{{ $wargaDetails->pendidikan }}">
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->kewarganegaraan }}" disabled>
                                <input type="hidden" name="kewarganegaraan"
                                    value="{{ $wargaDetails->kewarganegaraan }}">
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->agama }}" disabled>
                                <input type="hidden" name="agama" value="{{ $wargaDetails->agama }}">
                            </div>
                        </div>
                        <!-- Nomor Surat (Generated Automatically) -->
                        <div class="form-group row mb-3">
                            <label for="nomor_surat" class="col-sm-3 col-form-label">Nomor Surat</label>
                            <div class="col-sm-9">
                                <!-- Display Nomor Surat -->
                                <input class="form-control form-control-sm" type="text" value="{{ $newNomor }}"
                                    disabled>
                                <!-- Hidden input untuk nomor surat yang akan disubmit dengan form -->
                                <input type="hidden" name="nomor_surat" value="{{ $newNomor }}">

                                <!-- Menambahkan teks informasi tentang nomor surat terakhir -->
                                @if ($lastSurat)
                                    <small class="form-text text-muted mt-2">
                                        Terakhir untuk jenis surat Keterangan Pengantar: Nomor surat
                                        {{ $lastSurat->nomor_surat }}
                                        (Dibuat pada {{ $lastSurat->created_at->format('d-m-Y H:i:s') }})
                                    </small>
                                @else
                                    <small class="form-text text-muted mt-2">
                                        Belum ada surat yang dibuat sebelumnya.
                                    </small>
                                @endif
                            </div>
                        </div>

                        <!-- Keperluan -->
                        <div class="form-group row mb-3">
                            <label for="keperluan" class="col-sm-3 col-form-label">Keperluan</label>
                            <div class="col-sm-9">
                                <textarea name="keperluan" class="form-control form-control-sm" placeholder="Keperluan"></textarea>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="form-group row mb-3">
                            <label for="keterangan" class="col-sm-3 col-form-label">Keterangan</label>
                            <div class="col-sm-9">
                                <textarea id="keterangan" class="form-control form-control-sm" placeholder="Keterangan" name="keterangan"></textarea>
                            </div>
                        </div>

                        <!-- Berlaku Dari - Sampai -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label">Berlaku Dari - Sampai</label>
                            <div class="col-sm-3">
                                <input title="Pilih Tanggal" id="tgl_mulai" class="form-control form-control-sm"
                                    name="tgl_mulai" type="date">

                            </div>
                            <div class="col-sm-3">
                                <input title="Pilih Tanggal" id="tgl_akhir" class="form-control form-control-sm"
                                    name="tgl_berakhir" type="date">
                            </div>
                        </div>

                        <!-- Nama Pemerintah -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label">Staf Pemerintah Desa</label>
                            <div class="col-sm-6">
                                <select class="form-control form-control-sm" name="nama_pemerintah" id="nama_pemerintah"
                                    style="text-transform: uppercase;">
                                    <option value="">Pilih Nama Pemerintah</option>
                                    @foreach ($pemerintah as $staff)
                                        <option value="{{ $staff->id }}" data-jabatan="{{ $staff->jabatan }}">
                                            {{ strtoupper($staff->nama) }} ({{ strtoupper($staff->jabatan) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Jabatan -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label">Menjabat Sebagai</label>
                            <div class="col-sm-6">
                                <select class="form-control form-control-sm" name="jabatan" id="jabatan"
                                    style="text-transform: uppercase;">
                                    <option value="">Pilih Jabatan</option>
                                    <!-- Jabatan akan otomatis diisi berdasarkan Nama Pemerintah -->
                                </select>
                            </div>
                        </div>

                        <!-- Tombol Kirim -->
                        <div class="form-group text-center">
                            <button type="submit" class="btn" id="btn-cetak"
                                style="background-color: #060606; color: #ffffff;">
                                Cetak Surat
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil elemen dropdown Nama Pemerintah dan Jabatan
            const namaPemerintah = document.getElementById('nama_pemerintah');
            const jabatan = document.getElementById('jabatan');

            // Fungsi untuk mengisi dropdown Jabatan berdasarkan Nama Pemerintah yang dipilih
            function updateJabatan() {
                const selectedOption = namaPemerintah.options[namaPemerintah.selectedIndex];
                const jabatanValue = selectedOption ? selectedOption.getAttribute('data-jabatan') : '';

                // Kosongkan dropdown Jabatan terlebih dahulu
                jabatan.innerHTML = '<option value="">-- Pilih Jabatan --</option>';

                // Jika ada jabatan yang dipilih, isi dropdown Jabatan dan pilih otomatis
                if (jabatanValue) {
                    jabatan.innerHTML += `<option value="${jabatanValue}" selected>${jabatanValue}</option>`;
                }
            }

            // Event listener untuk perubahan pilihan Nama Pemerintah
            namaPemerintah.addEventListener('change', function() {
                updateJabatan(); // Isi dropdown Jabatan dan pilih otomatis
            });

            // Cek jika ada pilihan yang sudah terpilih di dropdown Nama Pemerintah saat halaman dimuat
            if (namaPemerintah.value) {
                updateJabatan(); // Isi langsung dropdown Jabatan saat halaman dimuat
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('validasi');

            form.addEventListener('submit', function(event) {
                // Menggunakan setTimeout untuk memastikan halaman di-refresh setelah form disubmit
                setTimeout(function() {
                    location.reload(); // Me-refresh halaman setelah tab baru terbuka
                }, 500); // Tunggu 500ms agar tab baru berhasil dibuka
            });
        });
    </script>
@endsection
