@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <h5 class="card-header">Edit Kemasyarakatan</h5>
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
                            <form action="{{ route('backend.pemerintah.update', $pemerintah->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <!-- Kolom Kiri -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="thumbnail" class="font-weight-bold">Thumbnail</label>
                                            <input type="file" class="form-control" id="thumbnail" name="thumbnail"
                                                accept="image/*" />
                                            @if ($pemerintah->thumbnail)
                                                <small class="text-muted">Thumbnail saat ini:</small>
                                                <div class="mt-1">
                                                    <img src="{{ asset('storage/' . $pemerintah->thumbnail) }}"
                                                        alt="Thumbnail" class="img-thumbnail" style="max-width: 200px;">
                                                </div>
                                            @endif
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="nama" class="font-weight-bold">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama"
                                                placeholder="Masukkan Nama" value="{{ old('nama', $pemerintah->nama) }}"
                                                required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="jabatan" class="font-weight-bold">Jabatan</label>
                                            <input type="text" class="form-control" id="jabatan" name="jabatan"
                                                placeholder="Masukkan Jabatan"
                                                value="{{ old('jabatan', $pemerintah->jabatan) }}" required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="niap" class="font-weight-bold">NIAP</label>
                                            <input type="text" class="form-control" id="niap" name="niap"
                                                placeholder="Masukkan NIAP" value="{{ old('niap', $pemerintah->niap) }}"
                                                required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="tempat_lahir" class="font-weight-bold">Tempat Lahir</label>
                                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                                placeholder="Masukkan Tempat Lahir"
                                                value="{{ old('tempat_lahir', $pemerintah->tempat_lahir) }}" required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="tanggal_lahir" class="font-weight-bold">Tanggal Lahir</label>
                                            <input type="date" class="form-control" id="tanggal_lahir"
                                                name="tanggal_lahir"
                                                value="{{ old('tanggal_lahir', \Carbon\Carbon::parse($pemerintah->tanggal_lahir)->format('Y-m-d')) }}"
                                                required />
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="agama" class="font-weight-bold">Agama</label>
                                            <input type="text" class="form-control" id="agama" name="agama"
                                                placeholder="Masukkan Agama" value="{{ old('agama', $pemerintah->agama) }}"
                                                required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="pendidikan_terakhir" class="font-weight-bold">Pendidikan
                                                Terakhir</label>
                                            <input type="text" class="form-control" id="pendidikan_terakhir"
                                                name="pendidikan_terakhir" placeholder="Masukkan Pendidikan Terakhir"
                                                value="{{ old('pendidikan_terakhir', $pemerintah->pendidikan_terakhir) }}"
                                                required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="nomor_sk" class="font-weight-bold">Nomor SK</label>
                                            <input type="text" class="form-control" id="nomor_sk" name="nomor_sk"
                                                placeholder="Masukkan Nomor SK"
                                                value="{{ old('nomor_sk', $pemerintah->nomor_sk) }}" />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="tanggal_sk" class="font-weight-bold">Tanggal SK</label>
                                            <input type="date" class="form-control" id="tanggal_sk" name="tanggal_sk"
                                                value="{{ old('tanggal_sk', $pemerintah->tanggal_sk ? \Carbon\Carbon::parse($pemerintah->tanggal_sk)->format('Y-m-d') : null) }}" />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="masa_jabatan" class="font-weight-bold">Masa Jabatan</label>
                                            <input type="text" class="form-control" id="masa_jabatan"
                                                name="masa_jabatan" placeholder="Masukkan Masa Jabatan"
                                                value="{{ old('masa_jabatan', $pemerintah->masa_jabatan) }}" required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="status" class="font-weight-bold">Status</label>
                                            <input type="text" class="form-control" id="status" name="status"
                                                placeholder="Masukkan Status"
                                                value="{{ old('status', $pemerintah->status) }}" required />
                                        </div>
                                    </div>

                                    <!-- Kolom Penuh -->
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="tupoksi_jabatan" class="font-weight-bold">Tupoksi Jabatan</label>
                                            <textarea class="form-control" id="tupoksi_jabatan" name="tupoksi_jabatan" placeholder="Masukkan Tupoksi Jabatan"
                                                rows="3" required>{{ old('tupoksi_jabatan', $pemerintah->tupoksi_jabatan) }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol Aksi -->
                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
