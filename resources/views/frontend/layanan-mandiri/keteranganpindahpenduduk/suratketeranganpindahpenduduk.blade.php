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
            <!-- Tombol Kembali di atas kiri -->
            <div class="mb-3 text-start">
                <a href="{{ route('frontend.layanan.mandiri.surat') }}" class="btn"
                    style="background-color: #060606; color: #ffffff;">
                    ← Kembali
                </a>
            </div>


            <div class="row bg-light p-4 rounded shadow-lg">

                <div class="col-md-12">
                    <!-- Title: Surat Keterangan Pindah Penduduk -->
                    <div class="text-center mb-4" style="color: #060606;">
                        <h2 class="fw-bold text-uppercase" style="color: #060606;">Surat Keterangan Pindah Penduduk</h2>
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
                    <form id="validasi" action="{{ route('frontend.layanan.mandiri.storesuratketeranganpindahpenduduk') }}"
                        method="POST" target="_blank" class="form-surat form-horizontal">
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
                            <div class="col-sm-3">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->tempat_lahir }}" disabled>
                                <input type="hidden" name="tempat_lahir" value="{{ $wargaDetails->tempat_lahir }}">
                            </div>
                            <div class="col-sm-3">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ \Carbon\Carbon::parse($wargaDetails->tanggal_lahir)->format('d M Y') }}"
                                    disabled>
                                <input type="hidden" name="tanggal_lahir" value="{{ $wargaDetails->tanggal_lahir }}">
                            </div>
                            <div class="col-sm-3">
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
                            <div class="col-sm-3">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->pendidikan }}" disabled>
                                <input type="hidden" name="pendidikan" value="{{ $wargaDetails->pendidikan }}">
                            </div>
                            <div class="col-sm-3">
                                <input class="form-control form-control-sm" type="text"
                                    value="{{ $wargaDetails->kewarganegaraan }}" disabled>
                                <input type="hidden" name="kewarganegaraan"
                                    value="{{ $wargaDetails->kewarganegaraan }}">
                            </div>
                            <div class="col-sm-3">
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
                                <input type="hidden" name="nomor_surat" value="{{ $newNomor }}">
                            </div>
                        </div>
                        <!-- No Telepon -->
                        <div class="form-group row mb-3">
                            <label for="telepon" class="col-sm-3 col-form-label">Telepon Pemohon</label>
                            <div class="col-sm-9">
                                <input type="tel" class="form-control form-control-sm" id="telepon"
                                    name="telepon_pemohon" placeholder="Nomor Telepon"
                                    pattern="^(\+62|0)8[1-9][0-9]{6,10}$"
                                    title="Nomor telepon harus dimulai dengan +62 atau 0, diikuti 8 hingga 12 digit."
                                    inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="alasan_pindah" class="col-sm-3 control-label">Alasan Pindah</label>
                            <div class="col-sm-4">
                                <select class="form-control input-sm select2 select2-hidden-accessible"
                                    style="width:100%;" id="alasan_pindah" name="alasan_pindah">
                                    <option value="">-- Pilih Alasan Pindah--</option>
                                    <option value="1">PEKERJAAN</option>
                                    <option value="2">PENDIDIKAN</option>
                                    <option value="3">KEAMANAN</option>
                                    <option value="4">KESEHATAN</option>
                                    <option value="5">PERUMAHAN</option>
                                    <option value="6">KELUARGA</option>
                                    <option value="7">LAINNYA</option>
                                </select>
                            </div>
                            <div class="col-sm-4" id="alasan_lain_container" style="display:none;">
                                <input class="form-control input-sm" type="text" id="alasan_pindah_lain"
                                    name="alasan_pindah" placeholder="Sebutkan Alasan Lainnya">
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="klasifikasi_pindah_id" class="col-sm-3 control-label">Klasifikasi Pindah</label>
                            <div class="col-sm-4">
                                <select class="form-control input-sm " id="klasifikasi_pindah_id"
                                    name="klasifikasi_pindah">
                                    <option value="">-- Pilih Klasifikasi Pindah --</option>
                                    <option value="1">DALAM SATU DESA/KELURAHAN</option>
                                    <option value="2">ANTAR DESA/KELURAHAN</option>
                                    <option value="3">ANTAR KECAMATAN</option>
                                    <option value="4">ANTAR KAB/KOTA</option>
                                    <option value="5">ANTAR PROVINSI</option>
                                </select>
                            </div>
                        </div>

                        {{-- Alamat Tujuan --}}
                        <div class="form-group row mb-3">
                            <label for="alamat_tujuan" class="col-sm-3 control-label">Alamat Tujuan</label>
                            <div class="col-sm-9">
                                <input id="alamat_tujuan" name="alamat_tujuan" class="form-control input-sm "
                                    type="text" placeholder="Alamat Tujuan">
                            </div>
                        </div>

                        {{-- RT/RW/Dusun Tujuan --}}
                        <div class="form-group row mb-3">
                            <label for="rt_tujuan" class="col-sm-3 control-label">RT/RW/Dusun Tujuan</label>
                            <div class="col-sm-3">
                                <input id="rt_tujuan" name="rt_tujuan" class="form-control input-sm " type="text"
                                    placeholder="RT">
                            </div>
                            <div class="col-sm-3">
                                <input id="rw_tujuan" name="rw_tujuan" class="form-control input-sm " type="text"
                                    placeholder="RW">
                            </div>
                            <div class="col-sm-3">
                                <input id="dusun_tujuan" name="dusun_tujuan" class="form-control input-sm "
                                    type="text" placeholder="Dusun">
                            </div>
                        </div>

                        {{-- Desa/Kelurahan Tujuan --}}
                        <div class="form-group row mb-3">
                            <label for="desa_tujuan" class="col-sm-3 control-label">Desa/Kelurahan Tujuan</label>
                            <div class="col-sm-9">
                                <input id="desa_tujuan" name="desa_tujuan" class="form-control input-sm" type="text"
                                    placeholder="Desa/Kelurahan">
                            </div>
                        </div>
                        {{-- Kec/Kab/Prov Tujuan --}}
                        <div class="form-group row mb-3">
                            <label for="kecamatan_tujuan" class="col-sm-3 control-label">Kec/Kab/Prov Tujuan</label>
                            <div class="col-sm-3">
                                <input id="kecamatan_tujuan" name="kecamatan_tujuan" class="form-control input-sm"
                                    type="text" placeholder="Kecamatan">
                            </div>
                            <div class="col-sm-3">
                                <input id="kabupaten_tujuan" name="kabupaten_tujuan" class="form-control input-sm"
                                    type="text" placeholder="Kabupaten">
                            </div>
                            <div class="col-sm-3">
                                <input id="provinsi_tujuan" name="provinsi_tujuan" class="form-control input-sm"
                                    type="text" placeholder="Provinsi">
                            </div>
                        </div>
                        {{-- Hidden Inputs --}}
                        <input type="hidden" id="desa_tujuan_hidden" name="desa_tujuan">
                        <input type="hidden" id="kecamatan_tujuan_hidden" name="kecamatan_tujuan">
                        <input type="hidden" id="kabupaten_tujuan_hidden" name="kabupaten_tujuan">
                        <input type="hidden" id="provinsi_tujuan_hidden" name="provinsi_tujuan">

                        <div class="form-group row mb-3">
                            <label for="kode_pos_tujuan" class="col-sm-3 control-label">Kode Pos/ Telpon</label>
                            <div class="col-sm-3">
                                <input id="kode_pos_tujuan" name="kode_pos_tujuan" class="form-control input-sm"
                                    type="text" placeholder="Kode Pos" fdprocessedid="rcxu1">
                            </div>
                            <div class="col-sm-3">
                                <input id="telepon_tujuan" name="telepon_tujuan" class="form-control input-sm "
                                    type="text" placeholder="Telpon" fdprocessedid="eclzkk">
                            </div>
                        </div>


                        <div class="form-group row mb-3">
                            <label for="jenis_kepindahan_id" class="col-sm-3 control-label">Jenis Kepindahan</label>
                            <div class="col-sm-4">
                                <select class="form-control input-sm " id="jenis_kepindahan_id" name="jenis_kepindahan">
                                    <option value="">-- Pilih Jenis Kepindahan --</option>
                                    <option value="1">KEP. KELUARGA</option>
                                    <option value="2">KEP. KELUARGA DAN SELURUH ANGG. KELUARGA</option>
                                    <option value="3">KEP. KELUARGA DAN SBG. ANGG. KELUARGA</option>
                                    <option value="4">ANGG. KELUARGA</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="status_kk_tidak_pindah" class="col-sm-3 control-label">Status KK Bagi Yang Tidak
                                Pindah</label>
                            <div class="col-sm-4">
                                <select id="status_kk_tidak_pindah_show" class="form-control input-sm"
                                    name="status_kk_tidak_pindah">
                                    <option value=" ">Pilih Status KK Tidak Pindah</option>
                                    <option value="1">NUMPANG KK</option>
                                    <option value="2">MEMBUAT KK BARU</option>
                                    <option value="3">NOMOR KK TETAP</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="status_kk_pindah_show" class="col-sm-3 control-label">Status KK Bagi Yang
                                Pindah</label>
                            <div class="col-sm-4">
                                <select class="form-control input-sm " id="status_kk_pindah_show"
                                    name="status_kk_pindah">
                                    <option value="">Pilih Status KK Pindah</option>
                                    <option value="1">NUMPANG KK</option>
                                    <option value="2">MEMBUAT KK BARU</option>
                                    <option value="3">NOMOR KK TETAP</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="pengkiut" class="col-sm-3 control-label">Pengikut</label>
                            <div class="col-sm-8">
                                <div class="table-responsive">
                                    <table class="table table-bordered dataTable table-hover nowrap">
                                        <thead class="bg-gray disabled color-palette">
                                            <tr>
                                                <th>&nbsp;</th>
                                                <th>No</th>
                                                <th>NIK</th>
                                                <th>KTP Berlaku S/D</th>
                                                <th>Nama</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Umur</th>
                                                <th>Status Kawin</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pengikut as $index => $anggota)
                                                <!-- Mengecek apakah kependudukan 'TIDAK AKTIF' dan status_dasar salah satu dari 'MATI', 'HILANG', atau 'PINDAH' -->
                                                @if (!in_array($anggota->status_dasar, ['MATI', 'HILANG', 'PINDAH']) && $anggota->kependudukan !== 'TIDAK AKTIF')
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="pengikut[]"
                                                                value="{{ $anggota->nik }}"
                                                                {{ in_array($anggota->nik, old('pengikut', [])) ? 'checked' : '' }}
                                                                {{ $wargaDetails->nik === $anggota->nik ? 'checked' : '' }}>
                                                            {{-- Menandakan warga yang login jika dia memilih dirinya --}}

                                                        </td>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $anggota->nik }}</td>
                                                        <td>
                                                            <input type="hidden" name="ktp_berlaku[]"
                                                                value="{{ $anggota->ktp_berlaku }}">
                                                            <input disabled="disabled" type="text"
                                                                value="{{ $anggota->ktp_berlaku }}" class="inputbox"
                                                                size="20">
                                                        </td>
                                                        <td>{{ $anggota->nama }}</td>
                                                        <td>{{ $anggota->jenis_kelamin }}</td>
                                                        <td>{{ $anggota->umur }}</td>
                                                        <td>{{ $anggota->status }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>


                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- Tanggal Pindah -->
                        <div class="form-group row mb-3">
                            <label for="tanggal_pindah" class="col-sm-3 col-form-label">Tanggal Pindah</label>
                            <div class="col-sm-4">
                                <input type="date" name="tanggal_pindah" class="form-control form-control-sm"
                                    placeholder="Tanggal Pindah">
                            </div>
                        </div>
                        <!-- Keterangan -->
                        <div class="form-group row mb-3">
                            <label for="keterangan" class="col-sm-3 col-form-label">Keterangan</label>
                            <div class="col-sm-9">
                                <textarea id="keterangan" class="form-control form-control-sm" placeholder="Keterangan" name="keterangan"></textarea>
                            </div>
                        </div>

                        <!-- Nama Pemerintah -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-3 col-form-label">Staf Pemerintah Desa</label>
                            <div class="col-sm-6">
                                <select class="form-control form-control-sm" name="nama_pemerintah" id="nama_pemerintah"
                                    style="text-transform: uppercase;">
                                    <option value="">-- Pilih Nama Pemerintah --</option>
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
                                    <option value="">-- Pilih Jabatan --</option>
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

        function showOtherReason(value) {
            // Show or hide the "Sebut Alasan Lainnya" input based on selection
            if (value == "7") {
                document.getElementById('sebut_alasan').style.display = 'block';
            } else {
                document.getElementById('sebut_alasan').style.display = 'none';
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            const klasifikasiPindah = document.getElementById("klasifikasi_pindah_id");
            const desaTujuan = document.getElementById("desa_tujuan");
            const kecamatanTujuan = document.getElementById("kecamatan_tujuan");
            const kabupatenTujuan = document.getElementById("kabupaten_tujuan");
            const provinsiTujuan = document.getElementById("provinsi_tujuan");
            const statusKkPindahShow = document.getElementById("status_kk_pindah_show");

            // Tersedia input tersembunyi
            const desaTujuanHidden = document.getElementById("desa_tujuan_hidden");
            const kecamatanTujuanHidden = document.getElementById("kecamatan_tujuan_hidden");
            const kabupatenTujuanHidden = document.getElementById("kabupaten_tujuan_hidden");
            const provinsiTujuanHidden = document.getElementById("provinsi_tujuan_hidden");

            const statusKkPindahHidden = document.getElementById(
                "status_kk_pindah_show"); // Menambahkan status KK pindah hidden

            // Fungsi untuk mengatur disabled dan nilai input
            function updateFields() {
                const selectedValue = klasifikasiPindah.value;

                // Reset hidden inputs before update
                desaTujuanHidden.value = desaTujuan.value;
                kecamatanTujuanHidden.value = kecamatanTujuan.value;
                kabupatenTujuanHidden.value = kabupatenTujuan.value;
                provinsiTujuanHidden.value = provinsiTujuan.value;

                // Set status KK pindah
                statusKkPindahHidden.value = statusKkPindahShow.value;

                // Pastikan semua field editable terlebih dahulu
                desaTujuan.disabled = false;
                kecamatanTujuan.disabled = false;
                kabupatenTujuan.disabled = false;
                provinsiTujuan.disabled = false;
                statusKkPindahShow.disabled = false;

                // Berdasarkan pilihan klasifikasi pindah
                if (selectedValue == "1") {
                    desaTujuan.disabled = true;
                    desaTujuan.value = "Cikedokan";
                    desaTujuanHidden.value = "Cikedokan"; // Set value for hidden input
                    kecamatanTujuan.disabled = true;
                    kecamatanTujuan.value = "Cikarang Barat";
                    kecamatanTujuanHidden.value = "Cikarang Barat";
                    kabupatenTujuan.disabled = true;
                    kabupatenTujuan.value = "Bekasi";
                    kabupatenTujuanHidden.value = "Bekasi";
                    provinsiTujuan.disabled = true;
                    provinsiTujuan.value = "Jawa Barat";
                    provinsiTujuanHidden.value = "Jawa Barat";
                    statusKkPindahShow.disabled = true; // Disabled status KK pindah pada klasifikasi pindah 1
                } else if (selectedValue == "2") {
                    kecamatanTujuan.disabled = true;
                    kecamatanTujuan.value = "Cikarang Barat";
                    kecamatanTujuanHidden.value = "Cikarang Barat";
                    kabupatenTujuan.disabled = true;
                    kabupatenTujuan.value = "Bekasi";
                    kabupatenTujuanHidden.value = "Bekasi";
                    provinsiTujuan.disabled = true;
                    provinsiTujuan.value = "Jawa Barat";
                    provinsiTujuanHidden.value = "Jawa Barat";
                    statusKkPindahShow.disabled = true; // Disabled status KK pindah pada klasifikasi pindah 2
                } else if (selectedValue == "3") {
                    kabupatenTujuan.disabled = true;
                    kabupatenTujuan.value = "Bekasi";
                    kabupatenTujuanHidden.value = "Bekasi";
                    provinsiTujuan.disabled = true;
                    provinsiTujuan.value = "Jawa Barat";
                    provinsiTujuanHidden.value = "Jawa Barat";
                    statusKkPindahShow.disabled = false; // Enabled status KK pindah pada klasifikasi pindah 3
                } else if (selectedValue == "4") {
                    provinsiTujuan.disabled = true;
                    provinsiTujuan.value = "Jawa Barat";
                    provinsiTujuanHidden.value = "Jawa Barat";
                    statusKkPindahShow.disabled = false; // Enabled status KK pindah pada klasifikasi pindah 4
                } else if (selectedValue == "5") {
                    statusKkPindahShow.disabled = false; // Enabled status KK pindah pada klasifikasi pindah 5
                }
            }

            // Menjalankan fungsi updateFields setiap kali pilihan klasifikasi pindah berubah
            klasifikasiPindah.addEventListener("change", updateFields);

            // Panggil fungsi updateFields ketika halaman pertama kali dimuat untuk set nilai default
            updateFields();
        });

        document.addEventListener("DOMContentLoaded", function() {
            const alasanPindah = document.getElementById("alasan_pindah");
            const alasanLainContainer = document.getElementById("alasan_lain_container");
            const alasanPindahLain = document.getElementById("alasan_pindah_lain");

            // Fungsi untuk menampilkan input lain jika alasan_pindah = 7
            function handleAlasanPindahChange() {
                if (alasanPindah.value == "7") {
                    alasanLainContainer.style.display = "block"; // Tampilkan input alasan lain
                } else {
                    alasanLainContainer.style.display = "none"; // Sembunyikan input alasan lain
                    alasanPindahLain.value = ""; // Reset nilai input alasan lain
                }
            }

            // Menjalankan fungsi saat halaman pertama kali dimuat dan saat pilihan berubah
            alasanPindah.addEventListener("change", handleAlasanPindahChange);

            // Panggil fungsi untuk set status input saat pertama kali dimuat
            handleAlasanPindahChange();
        });
    </script>
@endsection
