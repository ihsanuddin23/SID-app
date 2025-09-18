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
                        Total Warga Tetap: <strong>{{ $totalWarga }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-dark">
                        Total Warga dengan Data Tidak Lengkap: <strong>{{ $totalWargaNull }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-dark">
                        Total Warga Tidak Tetap: <strong>{{ $tidakTetap }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-dark">
                        Laki-laki: <strong>{{ $totalLaki }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-dark">
                        Perempuan: <strong>{{ $totalPerempuan }}</strong>
                    </div>
                </div>
            </div>


            <div class="card">
                <!-- Header dengan judul dan form search & filter -->
                <div class="card-header">
                    <h5 class="mb-0">Daftar Warga</h5>
                    <!-- Tombol Export Sesuai Filter -->
                    <form action="{{ route('warga.export.filtered') }}" method="GET" class="d-inline">
                        <input type="hidden" name="dusun" value="{{ request('dusun') }}">
                        <input type="hidden" name="rt" value="{{ request('rt') }}">
                        <input type="hidden" name="rw" value="{{ request('rw') }}">
                        <input type="hidden" name="jenis_kelamin" value="{{ request('jenis_kelamin') }}">
                        <button type="submit" class="btn btn-warning">Export Excel</button>
                    </form>


                    <form action="{{ route('backend.warga.index') }}" method="GET" class="d-flex flex-wrap gap-2 mt-3">
                        <!-- Input Search dengan tombol x -->
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari Warga..."
                                value="{{ request('search') }}">
                            @if (request('search'))
                                <a href="{{ route('backend.warga.index') }}" class="btn btn-outline-secondary">x</a>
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
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Nomor KK</th>
                                <th>Nama Ayah</th>
                                <th>Nama Ibu</th>
                                <th>Alamat</th>
                                <th>Dusun</th>
                                <th>RW</th>
                                <th>RT</th>
                                <th>Pendidikan Dalam KK</th>
                                <th>Usia</th>
                                <th>Pekerjaan</th>
                                <th>Kawin</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if ($wargas->isNotEmpty())
                                @foreach ($wargas as $warga)
                                    @php
                                        $tanggalLahir = \Carbon\Carbon::parse($warga->tanggal_lahir);
                                        $usiaTahun = $tanggalLahir->age;
                                        $usiaBulan = $tanggalLahir->diffInMonths(now());
                                        $usiaHari = $tanggalLahir->diffInDays(now());
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            {{ ($wargas->currentPage() - 1) * $wargas->perPage() + $loop->iteration }}
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    Pilih Aksi
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('backend.warga.show', $warga->id) }}">
                                                            <i class="fas fa-eye"></i> Detail
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('backend.warga.edit', $warga->id) }}">
                                                            <i class="fas fa-pen"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('backend.warga.destroy', $warga->id) }}"
                                                            method="POST" id="delete-form-{{ $warga->id }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="dropdown-item text-danger"
                                                                onclick="confirmDelete({{ $warga->id }})">
                                                                <i class="fas fa-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('backend.warga.cetak', $warga->id) }}"
                                                            class="dropdown-item" target="_blank"><i
                                                                class="fas fa-file-pdf"></i> Cetak PDF</a>
                                                    </li>

                                                </ul>
                                            </div>
                                        </td>

                                        <td>{{ $warga->nik }}</td>
                                        <td>{{ strtoupper($warga->nama) }}</td>
                                        <td>{{ $warga->jenis_kelamin }}</td>
                                        <td>{{ $warga->nomor_kk }}</td>
                                        <td>{{ $warga->nama_ayah_kandung }}</td>
                                        <td>{{ $warga->nama_ibu_kandung }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($warga->alamat_sekarang, 150) }}</td>
                                        <td>{{ $warga->dusun->no_dusun ?? 'N/A' }}</td>
                                        <td>{{ $warga->identitasRw->nomor_rw }}</td>
                                        <td>{{ $warga->identitasRt->nomor_rt ?? 'N/A' }}</td>
                                        <td>{{ $warga->pendidikan }}</td>
                                        <td>
                                            @if ($usiaTahun > 0)
                                                {{ $usiaTahun }} tahun
                                            @elseif ($usiaBulan > 0)
                                                {{ $usiaBulan }} bulan
                                            @else
                                                {{ $usiaHari }} hari
                                            @endif
                                        </td>
                                        <td>{{ $warga->pekerjaan }}</td>
                                        <td>{{ $warga->status }}</td>


                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="16" class="text-center">Data Warga Kosong!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $wargas->links() }}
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
                text: "Anda tidak dapat mengembalikan data warga ini setelah dihapus!",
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
    </script>

    <!-- Script untuk menghapus parameter search dari URL jika ada -->
    @if (request('search'))
        <script>
            window.history.replaceState(null, '', window.location.pathname);
        </script>
    @endif

@endsection
