@extends('backend.master')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Tambah Data Hasil</h5>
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
                    <form action="{{ route('backend.posyanduhasil.store') }}" method="POST">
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



                            <!-- Ibu Hamil -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Ibu Hamil</h5>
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

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah" class="form-label">Jumlah</label>
                                    <input type="number" name="jumlah" id="jumlah" class="form-control" value="0"
                                        placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="periksa_diri" class="form-label">Jumlah Yang Memeriksakan Diri</label>
                                    <input type="number" name="periksa_diri" id="periksa_diri" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah Yang Periksa">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dapat_fe" class="form-label">Jumlah Yang Dapat Fe</label>
                                    <input type="number" name="dapat_fe" id="dapat_fe" class="form-control" value="0"
                                        placeholder="Masukkan Jumlah Yang Dapat Fe">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ibu_menyusui" class="form-label">Jumlah Ibu Menyusui</label>
                                    <input type="number" name="ibu_menyusui" id="ibu_menyusui" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah Yang Dapat Fe">
                                </div>
                            </div>

                            <!-- Data Jumlah Peserta KB Yg Dapat Pelayanan Ulang -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Jumlah Peserta KB Yg Dapat Pelayanan Ulang</h5>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kondom" class="form-label">Kondom</label>
                                    <input type="number" name="kondom" id="kondom" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pil" class="form-label">Pil</label>
                                    <input type="number" name="pil" id="pil" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="suntik" class="form-label">Suntik</label>
                                    <input type="number" name="suntik" id="suntik" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Data Jumlah Balita Yang Ditimbang -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Jumlah Balita Yang Ditimbang</h5>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="semua_balita" class="form-label">Semua Balita(S)</label>
                                    <input type="number" name="semua_balita" id="semua_balita" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="punya_kms" class="form-label">Yang Punya KMS(K)</label>
                                    <input type="number" name="punya_kms" id="punya_kms" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="yang_ditimbang" class="form-label">Yang Ditimbang(D)</label>
                                    <input type="number" name="yang_ditimbang" id="yang_ditimbang" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="yang_naik" class="form-label">Yang Naik(N)</label>
                                    <input type="number" name="yang_naik" id="yang_naik" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="yang_bgm" class="form-label">Yang BGM</label>
                                    <input type="number" name="yang_bgm" id="yang_bgm" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <!-- Data Kematian -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Jumlah Balita</h5>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="vit_a" class="form-label">Yang Dapat Vit.A</label>
                                    <input type="number" name="vit_a" id="vit_a" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kms_keluar" class="form-label">KMS Yang Keluar</label>
                                    <input type="number" name="kms_keluar" id="kms_keluar" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fe_1" class="form-label">Yang Dapat Fe(1)</label>
                                    <input type="number" name="fe_1" id="fe_1" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fe_2" class="form-label">Yang Dapat Fe(2)</label>
                                    <input type="number" name="fe_2" id="fe_2" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pmt" class="form-label">Yang Dapat PMT</label>
                                    <input type="number" name="pmt" id="pmt" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>

                            <!-- Data Jumlah Balita Yang Ditimbang -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Jumlah Balita Yang Diimunisasi</h5>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bcg" class="form-label">BCG</label>
                                    <input type="number" name="bcg" id="bcg" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dpt_i" class="form-label">DPT(1)</label>
                                    <input type="number" name="dpt_i" id="dpt_i" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dpt_ii" class="form-label">DPT(2)</label>
                                    <input type="number" name="dpt_ii" id="dpt_ii" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dpt_iii" class="form-label">DPT(3)</label>
                                    <input type="number" name="dpt_iii" id="dpt_iii" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="polio_i" class="form-label">Polio(1)</label>
                                    <input type="number" name="polio_i" id="polio_i" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="polio_ii" class="form-label">Polio(2)</label>
                                    <input type="number" name="polio_ii" id="polio_ii" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="polio_iii" class="form-label">Polio(3)</label>
                                    <input type="number" name="polio_iii" id="polio_iii" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="polio_iv" class="form-label">Polio(4)</label>
                                    <input type="number" name="polio_iv" id="polio_iv" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="campak" class="form-label">Campak</label>
                                    <input type="number" name="campak" id="campak" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hepatitis_i" class="form-label">Hepatitis(1)</label>
                                    <input type="number" name="hepatitis_i" id="hepatitis_i" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hepatitis_ii" class="form-label">Hepatitis(2)</label>
                                    <input type="number" name="hepatitis_ii" id="hepatitis_ii" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hepatitis_iii" class="form-label">Hepatitis(3)</label>
                                    <input type="number" name="hepatitis_iii" id="hepatitis_iii" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tt_i" class="form-label">T T(1)</label>
                                    <input type="number" name="tt_i" id="tt_i" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tt_ii" class="form-label">T T(2)</label>
                                    <input type="number" name="tt_ii" id="tt_ii" class="form-control"
                                        value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <!-- Data Balita Yang menderita Diare -->
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <h5>Data Balita Yang menderita Diare</h5>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_balita_1" class="form-label">Jumlah Balita</label>
                                    <input type="number" name="jumlah_balita_1" id="jumlah_balita_1"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="diare_dapat_oralit" class="form-label">Yang Dapat Oralit</label>
                                    <input type="number" name="diare_dapat_oralit" id="diare_dapat_oralit"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_balita_2" class="form-label">Jumlah Balita</label>
                                    <input type="number" name="jumlah_balita_2" id="jumlah_balita_2"
                                        class="form-control" value="0" placeholder="Masukkan Jumlah">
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
