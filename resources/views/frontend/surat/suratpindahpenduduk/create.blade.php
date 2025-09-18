@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="col-md-12">
                <!-- Kembali Button -->
                <div class="form-group mb-3">
                    <a href="{{ route('backend.surat.cetak') }}" class="btn"
                        style="background-color: #5a5a5a; color: #ffffff;">
                        <i class="fas fa-arrow-left"></i>&nbsp;Kembali
                    </a>
                </div>
                <div class="card">
                    <h5 class="card-header">Surat Keterangan Pindah Penduduk</h5>
                    <div class="card-body">
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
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

                        <!-- Form untuk Surat Pengantar -->
                        <form id="validasi" action="{{ route('backend.surat.storesuratketeranganpindahpenduduk') }}"
                            method="POST" target="_blank" class="form-surat form-horizontal">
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
                                                data-nama="{{ $warga->nama }}"
                                                data-tempat-lahir="{{ $warga->tempat_lahir }}"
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
                                    <input class="form-control form-control-sm" id="alamat_display" type="text"
                                        disabled>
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
                                    <input class="form-control form-control-sm" id="kewarganegaraan_display"
                                        type="text" disabled>
                                </div>
                                <div class="col-sm-3 mb-1">
                                    <input class="form-control form-control-sm" id="agama_display" type="text"
                                        disabled>
                                </div>
                            </div>

                            <!-- Nomor Surat -->
                            <div class="form-group row mb-3">
                                <label for="nomor_surat" class="col-sm-3 col-form-label">Nomor Surat</label>
                                <div class="col-sm-9">
                                    <input class="form-control " type="text" value="{{ $newNomor }}" disabled>
                                    <input type="hidden" name="nomor_surat" value="{{ $newNomor }}">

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

                            <!-- No Telepon -->
                            <div class="form-group row mb-3">
                                <label for="telepon" class="col-sm-3 col-form-label">Telepon Pemohon</label>
                                <div class="col-sm-9">
                                    <input type="tel" class="form-control" id="telepon" name="telepon_pemohon"
                                        placeholder="Nomor Telepon" pattern="^(\+62|0)8[1-9][0-9]{6,10}$"
                                        title="Nomor telepon harus dimulai dengan +62 atau 0, diikuti 8 hingga 12 digit."
                                        inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="alasan_pindah" class="col-sm-3 control-label">Alasan Pindah</label>
                                <div class="col-sm-4">
                                    <select class="form-control" id="alasan_pindah" name="alasan_pindah">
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
                                <label for="klasifikasi_pindah_id" class="col-sm-3 control-label">Klasifikasi
                                    Pindah</label>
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
                                    <input id="desa_tujuan" name="desa_tujuan" class="form-control input-sm"
                                        type="text" placeholder="Desa/Kelurahan">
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
                                    <select class="form-control input-sm " id="jenis_kepindahan_id"
                                        name="jenis_kepindahan">
                                        <option value="">-- Pilih Jenis Kepindahan --</option>
                                        <option value="1">KEP. KELUARGA</option>
                                        <option value="2">KEP. KELUARGA DAN SELURUH ANGG. KELUARGA</option>
                                        <option value="3">KEP. KELUARGA DAN SBG. ANGG. KELUARGA</option>
                                        <option value="4">ANGG. KELUARGA</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label for="status_kk_tidak_pindah" class="col-sm-3 control-label">Status KK Bagi Yang
                                    Tidak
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
                            <!-- Tabel Pengikut -->
                            <div class="form-group row mb-3">
                                <label for="pengikut" class="col-sm-3 control-label">Pengikut</label>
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
                                                    @if (!in_array($anggota->status_dasar, ['MATI', 'HILANG', 'PINDAH']) && $anggota->kependudukan !== 'TIDAK AKTIF')
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" name="pengikut[]"
                                                                    value="{{ $anggota->nik }}"
                                                                    {{ in_array($anggota->nik, old('pengikut', [])) ? 'checked' : '' }}>
                                                            </td>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $anggota->nik }}</td>
                                                            <td><input disabled="disabled" type="text"
                                                                    value="{{ $anggota->ktp_berlaku }}" class="inputbox"
                                                                    size="20"></td>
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
                                    <input type="date" name="tanggal_pindah" class="form-control "
                                        placeholder="Tanggal Pindah">
                                </div>
                            </div>
                            <!-- Keterangan -->
                            <div class="form-group row mb-3">
                                <label for="keterangan" class="col-sm-3 col-form-label">Keterangan</label>
                                <div class="col-sm-9">
                                    <textarea id="keterangan" class="form-control " placeholder="Keterangan" name="keterangan"></textarea>
                                </div>
                            </div>

                            <!-- Nama Pemerintah -->
                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label">Staf Pemerintah Desa</label>
                                <div class="col-sm-6">
                                    <select class="form-control " name="nama_pemerintah" id="nama_pemerintah"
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
                                    <select class="form-control" name="jabatan" id="jabatan"
                                        style="text-transform: uppercase;">
                                        <option value="">Pilih Jabatan</option>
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
        $(document).ready(function() {
            $('#nik-nama').select2({
                placeholder: 'Pilih Warga',
                allowClear: true
            });

            $('#nik-nama').on('change', function() {
                var selectedOption = $(this).find(':selected');
                var wargaId = selectedOption.val();
                var selectedNama = selectedOption.data('nama'); // Ambil Nama yang dipilih

                // Mengosongkan tabel pengikut sebelum memperbarui
                var tbody = $("table tbody");
                tbody.empty(); // Kosongkan tabel pengikut

                // Mengirim AJAX request untuk mendapatkan pengikut yang sesuai
                if (wargaId) {
                    $.ajax({
                        url: '{{ route('backend.surat.suratketeranganpindahpenduduk') }}',
                        method: 'GET',
                        data: {
                            warga_id: wargaId
                        },
                        success: function(response) {
                            // Memeriksa apakah response yang diterima ada dan tidak kosong
                            if (response && response.pengikut) {
                                response.pengikut.forEach(function(anggota, index) {
                                    var row = '<tr>';
                                    row +=
                                        '<td><input type="checkbox" name="pengikut[]" value="' +
                                        anggota.nik + '" ';

                                    // Centang checkbox jika Nama yang dipilih cocok dengan Nama pengikut
                                    if (anggota.nama === selectedNama) {
                                        row +=
                                            'checked'; // Centang checkbox jika Nama cocok
                                    }

                                    row += '></td>';
                                    row += '<td>' + (index + 1) + '</td>';
                                    row += '<td>' + anggota.nik + '</td>';
                                    row +=
                                        '<td><input disabled="disabled" type="text" value="' +
                                        anggota.ktp_berlaku +
                                        '" class="inputbox" size="20"></td>';
                                    row += '<td>' + anggota.nama + '</td>';
                                    row += '<td>' + anggota.jenis_kelamin + '</td>';
                                    row += '<td>' + anggota.umur + '</td>';
                                    row += '<td>' + anggota.status + '</td>';
                                    row += '</tr>';

                                    tbody.append(row);
                                });
                            } else {
                                alert("Tidak ada pengikut yang ditemukan.");
                            }
                        },
                        error: function(xhr, status, error) {
                            // Menampilkan pesan error lengkap
                            console.error("AJAX Error:", error);
                            console.error("Response Text:", xhr.responseText);
                            alert("Terjadi kesalahan saat memuat data pengikut.");
                        }
                    });
                } else {
                    // Jika tidak ada warga yang dipilih, kosongkan tabel
                    $("table tbody").empty();
                }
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
