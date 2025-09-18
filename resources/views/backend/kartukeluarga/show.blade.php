@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Header Detail Kartu Keluarga -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <h5 class="mb-0">Detail Kartu Keluarga: {{ $kk->nomor_kk }}</h5>
                </div>
            </div>

            <!-- Modal Ubah Hubungan Keluarga -->
            <div class="modal fade" id="ubahHubunganModal" tabindex="-1" aria-labelledby="ubahHubunganModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="ubahHubunganForm">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold" id="ubahHubunganModalLabel">Ubah Hubungan Keluarga</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 m-2"
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="warga_id" id="warga_id">
                                <div class="mb-3">
                                    <p class="mb-1"><strong>NIK:</strong> <span id="nikText"></span></p>
                                    <p class="mb-1"><strong>Nama Penduduk:</strong> <span id="namaText"></span></p>
                                </div>
                                <div class="mb-3">
                                    <label for="hubungan_keluarga" class="form-label fw-bold">Hubungan</label>
                                    <select name="hubungan_keluarga" id="hubungan_keluarga" class="form-select">
                                        <option value="1">Kepala Keluarga</option>
                                        <option value="2">Suami</option>
                                        <option value="3">Istri</option>
                                        <option value="4">Anak</option>
                                        <option value="5">Menantu</option>
                                        <option value="6">Cucu</option>
                                        <option value="7">Orang Tua</option>
                                        <option value="8">Mertua</option>
                                        <option value="9">Famili</option>
                                        <option value="10">Pembantu</option>
                                        <option value="11">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary me-2">Simpan Perubahan</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Tambah Anggota Keluarga -->
            <div class="modal fade" id="tambahAnggotaModal" tabindex="-1" aria-labelledby="tambahAnggotaModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="tambahAnggotaForm">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold" id="tambahAnggotaModalLabel">Tambah Anggota Keluarga</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 m-2"
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Dropdown Data Penduduk (yang belum memiliki nomor KK) -->
                                <div class="mb-3">
                                    <label for="penduduk_id" class="form-label fw-bold">NIK / Nama Penduduk</label>
                                    <select name="penduduk_id" id="penduduk_id" class="form-select">
                                        <option value="">-- Pilih Penduduk --</option>
                                        @foreach ($penduduk as $pd)
                                            <option value="{{ $pd->id }}">{{ $pd->nik }} - {{ $pd->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Pilih Hubungan Keluarga -->
                                <div class="mb-3">
                                    <label for="hubungan_keluarga_tambah" class="form-label fw-bold">Hubungan
                                        Keluarga</label>
                                    <select name="hubungan_keluarga_tambah" id="hubungan_keluarga_tambah"
                                        class="form-select">
                                        <option value="1">Kepala Keluarga</option>
                                        <option value="2">Suami</option>
                                        <option value="3">Istri</option>
                                        <option value="4">Anak</option>
                                        <option value="5">Menantu</option>
                                        <option value="6">Cucu</option>
                                        <option value="7">Orang Tua</option>
                                        <option value="8">Mertua</option>
                                        <option value="9">Famili</option>
                                        <option value="10">Pembantu</option>
                                        <option value="11">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary me-2">Simpan Perubahan</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <!-- Tombol Kembali dan Tambah Anggota -->
            <div class="d-flex justify-content-between mb-3">
                <a href="{{ route('backend.kartukeluarga.index') }}" class="btn btn-secondary">Kembali ke Daftar Kartu
                    Keluarga</a>
            </div>
            <!-- Informasi Kartu Keluarga dan Tombol Hapus Terpilih -->
            <div class="card mb-3">
                <div class="p-3">
                    <button id="btnBulkDelete" class="btn btn-danger">
                        Hapus Terpilih
                    </button>
                    <!-- Tombol Tambah Anggota -->
                    <button id="btnTambahAnggota" class="btn btn-success">
                        Tambah Anggota Keluarga
                    </button>
                    <a href="{{ route('backend.kartukeluarga.detail', $kk->id) }}" class="btn btn-primary">
                        Kartu Keluarga
                    </a>

                </div>
                <div class="card-header">
                    <table>
                        <tr>
                            <td><strong>Nomor Kartu Keluarga (KK)</strong></td>
                            <td>: {{ $kk->nomor_kk }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kepala Keluarga</strong></td>
                            <td>: {{ $anggota->where('hubungan_keluarga', 1)->first()->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td>
                                : {{ $kk->alamat_sekarang }},
                                Dusun: {{ $kk->dusun->no_dusun ?? '-' }},
                                RW: {{ $kk->identitasRw->nomor_rw ?? '-' }},
                                RT: {{ $kk->identitasRt->nomor_rt ?? '-' }}
                            </td>
                        </tr>

                    </table>
                </div>
            </div>

            <!-- Tabel Anggota Keluarga -->
            <div class="table-responsive">
                <table id="anggotaTable" class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <!-- Kolom checkbox untuk pilih data -->
                            <th class="text-center">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th class="text-center">No</th>
                            <th class="text-center">Aksi</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Tanggal Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Hubungan Keluarga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($anggota->isNotEmpty())
                            @foreach ($anggota as $index => $item)
                                <tr id="row-{{ $item->id }}">
                                    <!-- Checkbox tiap baris -->
                                    <td class="text-center">
                                        <input type="checkbox" class="delete-checkbox" value="{{ $item->id }}">
                                    </td>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <!-- Tombol Ubah Biodata Penduduk -->
                                            <a href="{{ route('backend.warga.edit', $item->id) }}"
                                                class="btn btn-info btn-sm">
                                                Ubah Biodata Penduduk
                                            </a>
                                            <!-- Tombol Ubah Hubungan Keluarga -->
                                            <a href="#" class="btn btn-warning btn-sm btn-ubah-hubungan"
                                                data-id="{{ $item->id }}" data-nik="{{ $item->nik }}"
                                                data-nama="{{ $item->nama }}"
                                                data-hubungan="{{ $item->hubungan_keluarga }}">
                                                Ubah Hubungan Keluarga
                                            </a>
                                        </div>
                                    </td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                                    <td>{{ $item->jenis_kelamin }}</td>
                                    <td class="hubungan-text">
                                        @switch($item->hubungan_keluarga)
                                            @case(1)
                                                Kepala Keluarga
                                            @break

                                            @case(2)
                                                Suami
                                            @break

                                            @case(3)
                                                Istri
                                            @break

                                            @case(4)
                                                Anak
                                            @break

                                            @case(5)
                                                Menantu
                                            @break

                                            @case(6)
                                                Cucu
                                            @break

                                            @case(7)
                                                Orang Tua
                                            @break

                                            @case(8)
                                                Mertua
                                            @break

                                            @case(9)
                                                Famili
                                            @break

                                            @case(10)
                                                Pembantu
                                            @break

                                            @case(11)
                                                Lainnya
                                            @break

                                            @default
                                                Tidak Diketahui
                                        @endswitch
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data anggota keluarga.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Script untuk SweetAlert, Modal, dan AJAX -->
    <script>
        $(document).ready(function() {
            // Mapping hubungan untuk update teks di tabel
            var hubunganMapping = {
                1: "Kepala Keluarga",
                2: "Suami",
                3: "Istri",
                4: "Anak",
                5: "Menantu",
                6: "Cucu",
                7: "Orang Tua",
                8: "Mertua",
                9: "Famili",
                10: "Pembantu",
                11: "Lainnya"
            };

            // Tampilkan modal Ubah Hubungan dan isi data dari tombol
            $('.btn-ubah-hubungan').click(function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var nik = $(this).data('nik');
                var nama = $(this).data('nama');
                var hubungan = $(this).data('hubungan');

                $('#warga_id').val(id);
                $('#nikText').text(nik);
                $('#namaText').text(nama);
                $('#hubungan_keluarga').val(hubungan);

                var modal = new bootstrap.Modal(document.getElementById('ubahHubunganModal'));
                modal.show();
            });

            // Kirim form Ubah Hubungan via AJAX
            $('#ubahHubunganForm').submit(function(e) {
                e.preventDefault();
                var id = $('#warga_id').val();
                var newHubungan = $('#hubungan_keluarga').val();
                var data = {
                    'hubungan_keluarga': newHubungan,
                    '_token': '{{ csrf_token() }}',
                    '_method': 'PUT'
                };

                $.ajax({
                    url: '/backend/kartukeluarga/update-hubungan/' + id,
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        // Sembunyikan modal
                        $('#ubahHubunganModal').modal('hide');

                        // Update teks pada baris tabel
                        $("#row-" + id).find("td.hubungan-text").text(hubunganMapping[
                            newHubungan]);

                        // Tampilkan pesan sukses menggunakan SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: 'Data berhasil di ubah.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat mengubah data.'
                        });
                    }
                });
            });

            // Fitur select all untuk checkbox
            $('#selectAll').click(function() {
                $('.delete-checkbox').prop('checked', this.checked);
            });
            $('#btnBulkDelete').click(function(e) {
                e.preventDefault();
                var ids = [];
                $('.delete-checkbox:checked').each(function() {
                    ids.push($(this).val());
                });

                if (ids.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Tidak ada data yang dipilih!'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Hapus Data',
                    text: 'Apakah Anda yakin ingin menghapus data yang dipilih?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('backend.kartukeluarga.bulkDestroy') }}',
                            method: 'POST',
                            data: {
                                'ids': ids,
                                '_token': '{{ csrf_token() }}',
                                '_method': 'DELETE'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: response.message
                                }).then(function() {
                                    if (response.redirect) {
                                        window.location.href = response
                                        .redirect;
                                    } else {
                                        window.location.reload();
                                    }
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Terjadi kesalahan saat menghapus data.'
                                });
                            }
                        });
                    }
                });
            });


            // Tampilkan modal "Tambah Anggota Keluarga" ketika tombol diklik
            $('#btnTambahAnggota').on('click', function(e) {
                e.preventDefault();
                $('#tambahAnggotaModal').modal('show');
            });

            // Proses form Tambah Anggota via AJAX
            $('#tambahAnggotaForm').on('submit', function(e) {
                e.preventDefault();
                var penduduk_id = $('#penduduk_id').val();
                var hubungan = $('#hubungan_keluarga_tambah').val();

                if (penduduk_id === '') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih penduduk terlebih dahulu.'
                    });
                    return false;
                }

                var data = {
                    'penduduk_id': penduduk_id,
                    'hubungan_keluarga': hubungan,
                    '_token': '{{ csrf_token() }}'
                };

                $.ajax({
                    url: '{{ route('backend.kartukeluarga.tambahAnggota', $kk->id) }}',
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        // Tutup modal
                        $('#tambahAnggotaModal').modal('hide');

                        // Bersihkan form (opsional)
                        $('#tambahAnggotaForm')[0].reset();

                        // Buat baris baru dengan data yang diterima
                        var newRow = '<tr id="row-' + response.id + '">' +
                            '<td class="text-center"><input type="checkbox" class="delete-checkbox" value="' +
                            response.id + '"></td>' +
                            '<td class="text-center">' + response.urut + '</td>' +
                            '<td class="text-center">' +
                            '<div class="d-flex justify-content-center gap-2">' +
                            '<a href="/backend/warga/edit/' + response.id +
                            '" class="btn btn-info btn-sm">Ubah Biodata Penduduk</a>' +
                            '<a href="#" class="btn btn-warning btn-sm btn-ubah-hubungan" data-id="' +
                            response.id + '" data-nik="' + response.nik + '" data-nama="' +
                            response.nama + '" data-hubungan="' + response.hubungan_keluarga +
                            '">Ubah Hubungan Keluarga</a>' +
                            '</div>' +
                            '</td>' +
                            '<td>' + response.nik + '</td>' +
                            '<td>' + response.nama + '</td>' +
                            '<td>' + response.tanggal_lahir + '</td>' +
                            '<td>' + response.jenis_kelamin + '</td>' +
                            '<td class="hubungan-text">' + hubunganMapping[response
                                .hubungan_keluarga] + '</td>' +
                            '</tr>';


                        // Tambahkan row baru ke akhir tbody
                        $('#anggotaTable tbody').append(newRow);

                        // Tampilkan notifikasi SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: 'Anggota keluarga berhasil ditambahkan.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(function() {
                            window.location.reload();
                        });;
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText); // Periksa pesan error di console
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat menambahkan anggota keluarga.'
                        });
                    }
                });
            });
        });
    </script>
@endsection
