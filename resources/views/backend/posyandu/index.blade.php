@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Judul Data Pengunjung Posyandu -->
            <h3 class="mb-3">Data Pengunjung Posyandu</h3>

            <div class="card">

                <!-- Filter Form -->
                <div class="card-body">
                    <form action="{{ route('backend.posyandu.index') }}" method="GET" class="d-flex gap-2 mb-3">
                        <!-- Filter Bulan -->
                        <select name="bulan" class="form-control">
                            <option value="">Pilih Bulan</option>
                            @php
                                $bulanList = [
                                    'Januari',
                                    'Februari',
                                    'Maret',
                                    'April',
                                    'Mei',
                                    'Juni',
                                    'Juli',
                                    'Agustus',
                                    'September',
                                    'Oktober',
                                    'November',
                                    'Desember',
                                ];
                            @endphp
                            @foreach ($bulanList as $bln)
                                <option value="{{ $bln }}" {{ request('bulan') == $bln ? 'selected' : '' }}>
                                    {{ $bln }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Filter Nomor -->
                        <select name="nomor" class="form-control">
                            <option value="">Pilih Nomor Posyandu</option>
                            @php
                                $nomorList = range(1, 8); // Nomor dari 1 sampai 8
                            @endphp
                            @foreach ($nomorList as $nmr)
                                <option value="{{ $nmr }}" {{ request('nomor') == $nmr ? 'selected' : '' }}>
                                    {{ $nmr }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('backend.posyandu.index') }}" class="btn btn-secondary">Reset</a>
                    </form>
                </div>

                <!-- Success & Error Messages -->
                @if (Session::has('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: '{{ Session::get('success') }}',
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
                            html: '<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>'
                        });
                    </script>
                @endif

                <!-- Table -->
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th rowspan="3" class="text-center align-middle">NO</th>
                                <th rowspan="3" class="text-center align-middle">Tulip</th>
                                <th rowspan="3" class="text-center align-middle">BULAN</th>
                                <th colspan="6" class="text-center align-middle">JUMLAH PENGUNJUNG</th>
                                <th colspan="2" class="text-center align-middle">JUMLAH BAYI</th>
                                <th rowspan="3" class="text-center align-middle">JUMLAH KEMATIAN</th>
                                <th colspan="3" class="text-center align-middle">JUMLAH PETUGAS HADIR</th>
                                <th rowspan="3" class="text-center align-middle">KET</th>
                                <th rowspan="3" class="text-center align-middle">Aksi</th>
                            </tr>
                            <tr>
                                <th rowspan="2" class="text-center align-middle">BAYI 0-12 BULAN</th>
                                <th rowspan="2" class="text-center align-middle">BALITA 1-5 TAHUN</th>
                                <th rowspan="2" class="text-center align-middle">WUS</th>
                                <th colspan="3" class="text-center align-middle">IBU</th>
                                <th rowspan="2" class="text-center align-middle">LAHIR</th>
                                <th rowspan="2" class="text-center align-middle">MENINGGAL</th>
                                <th rowspan="2" class="text-center align-middle">KADER PKK</th>
                                <th rowspan="2" class="text-center align-middle">PLKB</th>
                                <th rowspan="2" class="text-center align-middle">MEDIS & PARA MEDIS</th>
                            </tr>
                            <tr>
                                <th class="text-center align-middle">PUS</th>
                                <th class="text-center align-middle">HAMIL</th>
                                <th class="text-center align-middle">MENYUSUI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($posyanduData as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $item->nomor }}</td>
                                    <td class="text-center">{{ $item->bulan }}</td>
                                    <td class="text-center">{{ $item->jumlah_bayi_0_12_bulan }}</td>
                                    <td class="text-center">{{ $item->jumlah_balita_1_5_tahun }}</td>
                                    <td class="text-center">{{ $item->jumlah_wus }}</td>
                                    <td class="text-center">{{ $item->jumlah_pus }}</td>
                                    <td class="text-center">{{ $item->jumlah_hamil }}</td>
                                    <td class="text-center">{{ $item->jumlah_menyusui }}</td>
                                    <td class="text-center">{{ $item->jumlah_bayi_lahir }}</td>
                                    <td class="text-center">{{ $item->jumlah_bayi_meninggal }}</td>
                                    <td class="text-center">
                                        {{ $item->jumlah_kematian_ibu_hamil + $item->jumlah_ibu_melahirkan + $item->jumlah_nifas }}
                                    </td>
                                    <td class="text-center">{{ $item->jumlah_petugas_kader_pkk }}</td>
                                    <td class="text-center">{{ $item->jumlah_petugas_plkb }}</td>
                                    <td class="text-center">{{ $item->jumlah_petugas_medis_paramedis }}</td>
                                    <td class="text-center">{{ $item->keterangan }}</td>
                                    <td class="d-flex gap-2 justify-content-start">
                                        <!-- Tombol Detail -->
                                        <a href="{{ route('backend.posyandu.show', $item->id) }}"
                                            class="btn btn-info btn-sm">Detail</a>

                                        <!-- Tombol Ubah -->
                                        <a href="{{ route('backend.posyandu.edit', $item->id) }}"
                                            class="btn btn-warning btn-sm">Ubah</a>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('backend.posyandu.destroy', $item->id) }}" method="POST"
                                            id="delete-form-{{ $item->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete({{ $item->id }})">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="18" class="text-center">Data Posyandu Kosong!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan data pengunjung ini setelah dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika konfirmasi di klik, submit form
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
