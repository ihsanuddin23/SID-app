@extends('backend.master')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Edit Data Pengunjung</h5>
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
                    <form action="{{ route('backend.posyandu.update', $posyanduData->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">

                            <!-- Nomor Tulip -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomor" class="form-label">Tulip</label>
                                    <select name="nomor" id="nomor" class="form-control" disabled>
                                        <option value="">Pilih Nomor Tulip</option>
                                        @foreach (range(1, 8) as $nomor)
                                            <option value="{{ $nomor }}"
                                                {{ $posyanduData->nomor == $nomor ? 'selected' : '' }}>{{ $nomor }}
                                            </option>
                                        @endforeach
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
                                    <select name="bulan" id="bulan" class="form-control" disabled>
                                        <option value="">Pilih Bulan</option>
                                        @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                                            <option value="{{ $bulan }}"
                                                {{ $posyanduData->bulan == $bulan ? 'selected' : '' }}>{{ $bulan }}
                                            </option>
                                        @endforeach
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
                                        class="form-control"
                                        value="{{ old('jumlah_bayi_0_12_bulan', $posyanduData->jumlah_bayi_0_12_bulan) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_balita_1_5_tahun" class="form-label">Balita 1-5 Tahun</label>
                                    <input type="number" name="jumlah_balita_1_5_tahun" id="jumlah_balita_1_5_tahun"
                                        class="form-control"
                                        value="{{ old('jumlah_balita_1_5_tahun', $posyanduData->jumlah_balita_1_5_tahun) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_wus" class="form-label">WUS</label>
                                    <input type="number" name="jumlah_wus" id="jumlah_wus" class="form-control"
                                        value="{{ old('jumlah_wus', $posyanduData->jumlah_wus) }}"
                                        placeholder="Masukkan Jumlah">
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
                                        value="{{ old('jumlah_pus', $posyanduData->jumlah_pus) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_hamil" class="form-label">Hamil</label>
                                    <input type="number" name="jumlah_hamil" id="jumlah_hamil" class="form-control"
                                        value="{{ old('jumlah_hamil', $posyanduData->jumlah_hamil) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_menyusui" class="form-label">Menyusui</label>
                                    <input type="number" name="jumlah_menyusui" id="jumlah_menyusui" class="form-control"
                                        value="{{ old('jumlah_menyusui', $posyanduData->jumlah_menyusui) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Data Bayi -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Bayi</h5>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_bayi_lahir" class="form-label">Bayi Lahir</label>
                                    <input type="number" name="jumlah_bayi_lahir" id="jumlah_bayi_lahir"
                                        class="form-control"
                                        value="{{ old('jumlah_bayi_lahir', $posyanduData->jumlah_bayi_lahir) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_bayi_meninggal" class="form-label">Bayi Meninggal</label>
                                    <input type="number" name="jumlah_bayi_meninggal" id="jumlah_bayi_meninggal"
                                        class="form-control"
                                        value="{{ old('jumlah_bayi_meninggal', $posyanduData->jumlah_bayi_meninggal) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Data Kematian -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Kematian</h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_kematian_ibu_hamil" class="form-label">Kematian Ibu Hamil</label>
                                    <input type="number" name="jumlah_kematian_ibu_hamil" id="jumlah_kematian_ibu_hamil"
                                        class="form-control"
                                        value="{{ old('jumlah_kematian_ibu_hamil', $posyanduData->jumlah_kematian_ibu_hamil) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_ibu_melahirkan" class="form-label">Ibu Melahirkan</label>
                                    <input type="number" name="jumlah_ibu_melahirkan" id="jumlah_ibu_melahirkan"
                                        class="form-control"
                                        value="{{ old('jumlah_ibu_melahirkan', $posyanduData->jumlah_ibu_melahirkan) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_nifas" class="form-label">Nifas</label>
                                    <input type="number" name="jumlah_nifas" id="jumlah_nifas" class="form-control"
                                        value="{{ old('jumlah_nifas', $posyanduData->jumlah_nifas) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Data Petugas -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Jumlah Petugas Yang hadir</h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_petugas_kader_pkk" class="form-label">Kader PKK</label>
                                    <input type="number" name="jumlah_petugas_kader_pkk" id="jumlah_petugas_kader_pkk"
                                        class="form-control"
                                        value="{{ old('jumlah_petugas_kader_pkk', $posyanduData->jumlah_petugas_kader_pkk) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_petugas_plkb" class="form-label">PLKB</label>
                                    <input type="number" name="jumlah_petugas_plkb" id="jumlah_petugas_plkb"
                                        class="form-control"
                                        value="{{ old('jumlah_petugas_plkb', $posyanduData->jumlah_petugas_plkb) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_petugas_medis_paramedis" class="form-label">Medis &
                                        Paramedis</label>
                                    <input type="number" name="jumlah_petugas_medis_paramedis"
                                        id="jumlah_petugas_medis_paramedis" class="form-control"
                                        value="{{ old('jumlah_petugas_medis_paramedis', $posyanduData->jumlah_petugas_medis_paramedis) }}"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea name="keterangan" id="keterangan" class="form-control" placeholder="Masukkan Keterangan" rows="3">{{ old('keterangan', $posyanduData->keterangan) }}</textarea>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="reset" class="btn btn-secondary">Reset</button>
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
