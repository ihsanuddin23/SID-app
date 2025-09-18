@extends('backend.master')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header ">
                        <h5 class="mb-0">Identitas RW</h5>
                    </div>
                    <div class="card-body">
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('backend.identitasrw.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <!-- Nomor RW -->
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_rw" class="form-label">Nomor RW</label>
                                    <input type="text" class="form-control @error('nomor_rw') is-invalid @enderror"
                                        id="nomor_rw" name="nomor_rw" value="{{ old('nomor_rw') }}">
                                    @error('nomor_rw')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Dusun -->
                                <div class="col-md-6 mb-3">
                                    <label for="dusun_id" class="form-label">Dusun</label>
                                    <select class="form-control @error('dusun_id') is-invalid @enderror" id="dusun_id"
                                        name="dusun_id">
                                        <option value="">-- Pilih Dusun --</option>
                                        @foreach ($dusun as $d)
                                            <option value="{{ $d->id }}"
                                                {{ old('dusun_id') == $d->id ? 'selected' : '' }}>
                                                {{ $d->no_dusun }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('dusun_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <!-- Nama Ketua RW -->
                                <div class="col-md-6 mb-3">
                                    <label for="nama_ketua_rw" class="form-label">Nama Ketua RW</label>
                                    <input type="text" class="form-control @error('nama_ketua_rw') is-invalid @enderror"
                                        id="nama_ketua_rw" name="nama_ketua_rw" value="{{ old('nama_ketua_rw', '-') }}">
                                    @error('nama_ketua_rw')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <!-- Nomor Telepon Ketua RW -->
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_telepon_ketua_rw" class="form-label">Nomor Telepon Ketua
                                        RW</label>
                                    <input type="text"
                                        class="form-control @error('nomor_telepon_ketua_rw') is-invalid @enderror"
                                        id="nomor_telepon_ketua_rw" name="nomor_telepon_ketua_rw"
                                        value="{{ old('nomor_telepon_ketua_rw', '-') }}">
                                    @error('nomor_telepon_ketua_rw')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol aksi -->
                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-secondary">Reset</button>
                                <button type="submit" class="btn btn-primary">Tambah</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
