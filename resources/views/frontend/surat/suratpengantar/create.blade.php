@extends('backend.master')
@section('content')
    <style>
        .form-group label {
            white-space: normal;
            /* Membuat teks bisa terbungkus */
            word-wrap: break-word;
            /* Menghindari teks yang terlalu panjang keluar dari batas */
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-md-12">
            <!-- Kembali Button -->
            <div class="form-group mb-3">
                <a href="{{ route('backend.surat.cetak') }}" class="btn" style="background-color: #5a5a5a; color: #ffffff;">
                    <i class="fas fa-arrow-left"></i>&nbsp;Kembali
                </a>
            </div>
            <div class="card">
                <h5 class="card-header">Surat Keterangan Pengantar</h5>
                <div class="card-body">
                    @if (Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                            {{ Session::get('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="validasi" action="{{ route('backend.surat.suratpengantar.store') }}" method="POST"
                        target="_blank" class="form-surat form-horizontal">
                        @csrf

                        <!-- NIK / Nama -->
                        <div class="form-group row mb-3">
                            <label for="nik" class="col-sm-3 col-form-label">NIK / Nama</label>
                            <div class="col-sm-9">
                                <!-- Select2 untuk memilih warga -->
                                <select class="form-control form-control-sm" id="nik-nama" name="warga_id">
                                    <option value="">Pilih NIK / Nama</option>
                                    @foreach ($wargaDetails as $warga)
                                        <option value="{{ $warga->id }}" data-nik="{{ $warga->nik }}"
                                            data-nama="{{ $warga->nama }}" data-tempat-lahir="{{ $warga->tempat_lahir }}"
                                            data-tanggal-lahir="{{ $warga->tanggal_lahir }}"
                                            data-alamat="{{ $warga->alamat_sekarang }}"
                                            data-pendidikan="{{ $warga->pendidikan }}"
                                            data-kewarganegaraan="{{ $warga->kewarganegaraan }}"
                                            data-agama="{{ $warga->agama }}"
                                            data-umur="{{ \Carbon\Carbon::parse($warga->tanggal_lahir)->age }}"
                                            data-dusun-id="{{ $warga->dusun_id }}"
                                            data-identitas-rt-id="{{ $warga->identitas_rt_id }}"
                                            data-identitas-rw-id="{{ $warga->identitas_rw_id }}"
                                            data-no-dusun="{{ $warga->dusun->no_dusun }}"
                                            data-nomor-rt="{{ $warga->identitasRt->nomor_rt }}"
                                            data-nomor-rw="{{ $warga->identitasRw->nomor_rw }}">
                                            {{ $warga->nik }} - {{ $warga->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" id="nik" name="nik">
                                <input type="hidden" id="nama" name="nama">
                                <input type="hidden" name="warga_id" id="warga_id">

                                <!-- Hidden inputs for other data -->
                                <input type="hidden" id="tempat_lahir" name="tempat_lahir">
                                <input type="hidden" id="tanggal_lahir" name="tanggal_lahir">
                                <input type="hidden" id="alamat_sekarang" name="alamat_sekarang">
                                <input type="hidden" id="pendidikan" name="pendidikan">
                                <input type="hidden" id="kewarganegaraan" name="kewarganegaraan">
                                <input type="hidden" id="agama" name="agama">
                                <input type="hidden" id="dusun_id" name="dusun_id">
                                <input type="hidden" id="identitas_rt_id" name="identitas_rt_id">
                                <input type="hidden" id="identitas_rw_id" name="identitas_rw_id">
                            </div>
                        </div>

                        <!-- Tempat / Tanggal Lahir / Umur -->
                        <div class="form-group row mb-3">
                            <label for="keperluan" class="col-sm-3 col-form-label">Tempat / Tanggal Lahir / Umur</label>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" id="tempat_lahir_display" type="text"
                                    disabled>
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" id="tanggal_lahir_display" type="text"
                                    disabled>
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" id="umur_display" type="text" disabled>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group row mb-3">
                            <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input class="form-control form-control-sm" id="alamat_display" type="text" disabled>
                            </div>
                        </div>

                        <!-- Pendidikan / Kewarganegaraan / Agama -->
                        <div class="form-group row mb-3">
                            <label for="pendidikan" class="col-sm-3 col-form-label">Pendidikan / Warga Negara /
                                Agama</label>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" id="pendidikan_display" type="text"
                                    disabled>
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" id="kewarganegaraan_display" type="text"
                                    disabled>
                            </div>
                            <div class="col-sm-3 mb-1">
                                <input class="form-control form-control-sm" id="agama_display" type="text" disabled>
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

                        <!-- Tanggal Berlaku -->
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
    </div>

    <script>
        $(document).ready(function() {
            $('#nik-nama').select2({
                width: '100%',
            });

            $('#nik-nama').on('change', function() {
                var selectedOption = $(this).find('option:selected');

                // Menyimpan nilai ke dalam input hidden
                $('#nik').val(selectedOption.data('nik'));
                $('#nama').val(selectedOption.data('nama'));
                $('#warga_id').val($(this).val()); // Menyimpan ID warga yang dipilih

                // Mengisi data tempat lahir, tanggal lahir, alamat, pendidikan, kewarganegaraan, agama, dan umur
                $('#tempat_lahir').val(selectedOption.data('tempat-lahir'));
                $('#tanggal_lahir').val(selectedOption.data('tanggal-lahir'));
                $('#alamat_sekarang').val(selectedOption.data('alamat'));
                $('#pendidikan').val(selectedOption.data('pendidikan'));
                $('#kewarganegaraan').val(selectedOption.data('kewarganegaraan'));
                $('#agama').val(selectedOption.data('agama'));
                $('#dusun_id').val(selectedOption.data('dusun-id'));
                $('#identitas_rt_id').val(selectedOption.data('identitas-rt-id'));
                $('#identitas_rw_id').val(selectedOption.data('identitas-rw-id'));

                // Membuat alamat lengkap
                var alamatLengkap = selectedOption.data('alamat') + ', Dusun ' + selectedOption.data(
                        'no-dusun') +
                    ', RT ' + selectedOption.data('nomor-rt') + ', RW ' + selectedOption.data('nomor-rw');

                // Update tampilan data pada kolom
                $('#tempat_lahir_display').val(selectedOption.data('tempat-lahir'));
                $('#tanggal_lahir_display').val(selectedOption.data('tanggal-lahir'));
                $('#umur_display').val(selectedOption.data('umur'));
                $('#alamat_display').val(alamatLengkap); // Menggunakan alamat lengkap
                $('#pendidikan_display').val(selectedOption.data('pendidikan'));
                $('#kewarganegaraan_display').val(selectedOption.data('kewarganegaraan'));
                $('#agama_display').val(selectedOption.data('agama'));
            });
        });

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
                    jabatan.innerHTML +=
                        `<option value="${jabatanValue}" selected>${jabatanValue}</option>`;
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
