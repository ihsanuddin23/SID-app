@extends('backend.master')

@section('content')
    <style>
        th,
        td {
            white-space: nowrap;
        }
    </style>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Statistik Ringkas -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="alert alert-dark">
                        Total Keluarga: <strong>{{ $totalKK }}</strong>
                    </div>
                </div>
            </div>


            <div class="card">
                <!-- Header dengan judul dan form search & filter -->
                <div class="card-header">
                    <h5 class="mb-0">Daftar Kartu Keluarga</h5>
                    <!-- Tombol Export Sesuai Filter -->
                    <form action="{{ route('warga.export.filtered') }}" method="GET" class="d-inline">
                        <input type="hidden" name="dusun" value="{{ request('dusun') }}">
                        <input type="hidden" name="rt" value="{{ request('rt') }}">
                        <input type="hidden" name="rw" value="{{ request('rw') }}">
                        <input type="hidden" name="jenis_kelamin" value="{{ request('jenis_kelamin') }}">
                    </form>


                    <form action="{{ route('backend.kartukeluarga.index') }}" method="GET"
                        class="d-flex flex-wrap gap-2 mt-3">
                        <!-- Input Search dengan tombol x -->
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari Kartu Keluarga..."
                                value="{{ request('search') }}">
                            @if (request('search'))
                                <a href="{{ route('backend.kartukeluarga.index') }}" class="btn btn-outline-secondary">x</a>
                            @endif
                        </div>
                        <!-- Filter Dusun -->
                        <div>
                            <select name="dusun" class="form-select">
                                <option value="">Semua Dusun</option>
                                @foreach ($dusuns as $dusun)
                                    <option value="{{ $dusun->id }}"
                                        {{ request('dusun') == $dusun->id ? 'selected' : '' }}>
                                        {{ $dusun->no_dusun }} - {{ $dusun->nama_kawil }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Filter RW -->
                        <div>
                            <select name="rw" id="rw" class="form-select">
                                <option value="">Semua RW</option>
                                @foreach ($rws as $rw)
                                    <option value="{{ $rw->id }}" {{ request('rw') == $rw->id ? 'selected' : '' }}>
                                        {{ $rw->nomor_rw }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Filter RT -->
                        <div>
                            <!-- Filter RT -->
                            <select name="rt" id="rt" class="form-select">
                                <option value="">Semua RT</option>
                                @foreach ($rts as $rt)
                                    <option value="{{ $rt->id }}" {{ request('rt') == $rt->id ? 'selected' : '' }}>
                                        {{ $rt->nomor_rt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Jenis Kelamin -->
                        <div>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">Semua Jenis Kelamin</option>
                                <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <button class="btn btn-primary" type="submit">Cari</button>
                    </form>

                    <!-- Tombol Tambah Anggota -->
                    <a href="{{ route('backend.kartukeluarga.create') }}" class="btn btn-success mt-2" id="btnTambah">
                        Tambah KK Baru
                    </a>
                    <!-- Tombol Tambah Kepala Keluarga -->
                    <a href="javascript:void(0);" class="btn btn-primary mt-2" id="btnTambahKK">
                        Tambah KK (Kepala Keluarga)
                    </a>

                    <!-- Modal Tambah Kepala Keluarga -->
                    <div class="modal fade" id="modalTambahKK" tabindex="-1" aria-labelledby="modalTambahKKLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalTambahKKLabel">Tambah Data Kepala Keluarga</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('backend.kartukeluarga.storekkbaru') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="kepala_keluarga_id" class="form-label">Kepala Keluarga (dari
                                                penduduk yang tidak memiliki No. KK)</label>
                                            <select name="kepala_keluarga_id" id="kepala_keluarga_id" class="form-select"
                                                required>
                                                <option value="">Pilih Kepala Keluarga</option>
                                                @foreach ($wargaTanpaKK as $warga)
                                                    <option value="{{ $warga->id }}"
                                                        data-nik="{{ $warga->nik ?? 'Tidak Ada NIK' }}"
                                                        data-nama="{{ strtoupper($warga->nama) }}">
                                                        {{ $warga->nik ?? 'Tidak Ada NIK' }} -
                                                        {{ strtoupper($warga->nama) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Form Inputs -->
                                        <div class="mb-3">
                                            <label for="nomor_kk" class="form-label">Nomor Kartu Keluarga (KK)</label>
                                            <input type="text" class="form-control" id="nomor_kk" name="nomor_kk"
                                                required>
                                        </div>
                                        <!-- Additional Inputs here -->
                                        <button type="submit" class="btn btn-primary">Tambah KK</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                @if (Session::has('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: @json(Session::get('success')),
                            timer: 3000,
                            showConfirmButton: false
                        });
                    </script>
                @endif

                @if ($errors->any())
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            html: '{!! implode('<br>', $errors->all()) !!}',
                        });
                    </script>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Aksi</th>
                                <th>Nomor KK</th>
                                <th>Kepala Keluarga</th>
                                <th>Nik</th>
                                <th>Jumlah Anggota</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>Dusun</th>
                                <th>RW</th>
                                <th>RT</th>
                                <th>Tanggal Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($kk->isNotEmpty())
                                @foreach ($kk as $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($kk->currentPage() - 1) * $kk->perPage() + $loop->iteration }}
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Dropdown for "Pilih Aksi" button -->
                                                <div class="dropdown">
                                                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button"
                                                        id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        Pilih Aksi
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <!-- Detail button with icon -->
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('backend.kartukeluarga.show', $item->id) }}">
                                                                <i class="fas fa-eye"></i> Detail
                                                            </a></li>
                                                        <form
                                                            action="{{ route('backend.kartukeluarga.destroy', $item->id) }}"
                                                            method="POST" id="delete-form-{{ $item->id }}"
                                                            class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="dropdown-item text-danger"
                                                                onclick="confirmDelete({{ $item->id }})">
                                                                <i class="fas fa-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->nomor_kk }}</td>
                                        <td>{{ strtoupper($item->nama) }}</td>
                                        <td>{{ $item->nik }}</td>
                                        <td>{{ $item->anggotaKeluarga->count() }}</td>
                                        <td>{{ $item->jenis_kelamin }}</td>
                                        <td>{{ $item->alamat_sekarang }}</td>
                                        <td>{{ $item->dusun->no_dusun ?? 'Tidak Terdaftar' }}</td>
                                        <td>{{ $item->identitasRw->nomor_rw ?? 'Tidak Terdaftar' }}</td>
                                        <td>{{ $item->identitasRt->nomor_rt ?? 'Tidak Terdaftar' }}</td>
                                        <td>{{ $item->tanggal_terdaftar }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="11" class="text-center">Data Kartu Keluarga Kosong!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $kk->links() }}
                    </div>
                </div>



            </div>
        </div>
    </div>

    <!-- Script untuk konfirmasi hapus -->
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan data kartu keluarga ini setelah dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
        document.addEventListener("DOMContentLoaded", function() {
            let dusunSelect = document.querySelector("[name='dusun']");
            let rwSelect = document.getElementById("rw");
            let rtSelect = document.getElementById("rt");

            function updateRw(dusunId) {
                rwSelect.innerHTML = '<option value="">Semua RW</option>';
                rtSelect.innerHTML = '<option value="">Semua RT</option>'; // Reset RT

                if (dusunId) {
                    fetch(`/backend/get-rw/${dusunId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(rw => {
                                let isSelected = rw.id == "{{ request('rw') }}" ? "selected" : "";
                                rwSelect.innerHTML +=
                                    `<option value="${rw.id}" ${isSelected}>${rw.nomor_rw}</option>`;
                            });
                            if ("{{ request('rw') }}") {
                                updateRt("{{ request('rw') }}");
                            }
                        })
                        .catch(error => console.error("Gagal mengambil data RW", error));
                }
            }

            function updateRt(rwId) {
                rtSelect.innerHTML = '<option value="">Semua RT</option>';

                if (rwId) {
                    fetch(`/backend/get-rt/${rwId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(rt => {
                                let isSelected = rt.id == "{{ request('rt') }}" ? "selected" : "";
                                rtSelect.innerHTML +=
                                    `<option value="${rt.id}" ${isSelected}>${rt.nomor_rt}</option>`;
                            });
                        })
                        .catch(error => console.error("Gagal mengambil data RT", error));
                }
            }

            // Event listener saat dusun berubah
            dusunSelect.addEventListener("change", function() {
                updateRw(this.value);
            });

            // Event listener saat RW berubah
            rwSelect.addEventListener("change", function() {
                updateRt(this.value);
            });

            // Jika ada nilai sebelumnya
            if ("{{ request('dusun') }}") {
                updateRw("{{ request('dusun') }}");
            }
        });
        document.getElementById('btnTambahKK').addEventListener('click', function() {
            var modal = new bootstrap.Modal(document.getElementById('modalTambahKK'));
            modal.show();
        });
    </script>

    <!-- Script untuk menghapus parameter search dari URL jika ada -->
    @if (request('search'))
        <script>
            window.history.replaceState(null, '', window.location.pathname);
        </script>
    @endif

@endsection
