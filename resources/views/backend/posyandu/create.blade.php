@extends('backend.master')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Tambah Data Pengunjung</h5>
                <div class="card-body">

                    <!-- Success & Error Messages -->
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

                    <!-- Form Input Data Posyandu -->
                    <form action="{{ route('backend.posyandu.store') }}" method="POST">
                        @csrf
                        <div class="row">


                            <!-- Nomor Tulip -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomor" class="form-label">Tulip</label>
                                    <select name="nomor" id="nomor" class="form-control">
                                        <option value="">Pilih Nomor Tulip</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                    </select>
                                    @error('nomor')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Bulan -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bulan" class="form-label">Bulan</label>
                                    <select name="bulan" id="bulan" class="form-control">
                                        <option value="">Pilih Bulan</option>
                                        <option value="Januari">Januari</option>
                                        <option value="Februari">Februari</option>
                                        <option value="Maret">Maret</option>
                                        <option value="April">April</option>
                                        <option value="Mei">Mei</option>
                                        <option value="Juni">Juni</option>
                                        <option value="Juli">Juli</option>
                                        <option value="Agustus">Agustus</option>
                                        <option value="September">September</option>
                                        <option value="Oktober">Oktober</option>
                                        <option value="November">November</option>
                                        <option value="Desember">Desember</option>
                                    </select>
                                    @error('bulan')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jumlah Pengunjung -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Jumlah Pengunjung</h5>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_bayi_0_12_bulan" class="form-label">Bayi 0-12 Bulan</label>
                                    <input type="number" name="jumlah_bayi_0_12_bulan" id="jumlah_bayi_0_12_bulan"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_balita_1_5_tahun" class="form-label">Balita 1-5 Tahun</label>
                                    <input type="number" name="jumlah_balita_1_5_tahun" id="jumlah_balita_1_5_tahun"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_wus" class="form-label">WUS</label>
                                    <input type="number" name="jumlah_wus" id="jumlah_wus" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Data Ibu -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Ibu</h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_pus" class="form-label">PUS</label>
                                    <input type="number" name="jumlah_pus" id="jumlah_pus" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_hamil" class="form-label">Hamil</label>
                                    <input type="number" name="jumlah_hamil" id="jumlah_hamil" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_menyusui" class="form-label">Menyusui</label>
                                    <input type="number" name="jumlah_menyusui" id="jumlah_menyusui"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Data Bayi -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Bayi</h5>
                                </div>
                            </div>

                            <!-- Data Bayi -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_bayi_lahir" class="form-label">Bayi Lahir</label>
                                    <input type="number" name="jumlah_bayi_lahir" id="jumlah_bayi_lahir"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_bayi_meninggal" class="form-label">Bayi Meninggal</label>
                                    <input type="number" name="jumlah_bayi_meninggal" id="jumlah_bayi_meninggal"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>


                            <!-- Data Kematian -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Kematian</h5>
                                </div>
                            </div>

                            <!-- Data Kematian -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_kematian_ibu_hamil" class="form-label">Kematian Ibu Hamil</label>
                                    <input type="number" name="jumlah_kematian_ibu_hamil" id="jumlah_kematian_ibu_hamil"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <!-- Data Kematian -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_ibu_melahirkan" class="form-label">Ibu Melahirkan</label>
                                    <input type="number" name="jumlah_ibu_melahirkan" id="jumlah_ibu_melahirkan"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <!-- Data Kematian -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_nifas" class="form-label">Nifas</label>
                                    <input type="number" name="jumlah_nifas" id="jumlah_nifas" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <!-- Data Kematian -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Jumlah Petugas Yang hadir</h5>
                                </div>
                            </div>
                            <!-- Data Petugas -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_petugas_kader_pkk" class="form-label">Kader PKK</label>
                                    <input type="number" name="jumlah_petugas_kader_pkk" id="jumlah_petugas_kader_pkk"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_petugas_plkb" class="form-label">PLKB</label>
                                    <input type="number" name="jumlah_petugas_plkb" id="jumlah_petugas_plkb"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_petugas_medis_paramedis" class="form-label">Medis &
                                        Paramedis</label>
                                    <input type="number" name="jumlah_petugas_medis_paramedis"
                                        id="jumlah_petugas_medis_paramedis" class="form-control" value="0"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea name="keterangan" id="keterangan" class="form-control" placeholder="Masukkan Keterangan" rows="3">-</textarea>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="reset" class="btn btn-secondary">Reset</button>
                                <button type="submit" class="btn btn-primary">Tambah</button>
                            </div>
                        </div>
                    </form>


                </div>
            </div>
        </div>
    </div>
@endsection
