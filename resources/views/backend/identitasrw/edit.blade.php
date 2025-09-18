@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h5 class="mb-0">Edit Identitas RW</h5>
                        </div>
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
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('backend.identitasrw.update', $identitasRw->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label">Nomor RW</label>
                                    <input type="text" name="nomor_rw" class="form-control"
                                        value="{{ old('nomor_rw', $identitasRw->nomor_rw) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Dusun</label>
                                    <select name="dusun_id" class="form-control" required>
                                        <option value="">-- Pilih Dusun --</option>
                                        @foreach ($dusun as $d)
                                            <option value="{{ $d->id }}"
                                                {{ $identitasRw->dusun_id == $d->id ? 'selected' : '' }}>
                                                {{ $d->no_dusun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Ketua RW</label>
                                    <input type="text" name="nama_ketua_rw" class="form-control"
                                        value="{{ old('nama_ketua_rw', $identitasRw->nama_ketua_rw) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nomor Telepon Ketua RW</label>
                                    <input type="text" name="nomor_telepon_ketua_rw" class="form-control"
                                        value="{{ old('nomor_telepon_ketua_rw', $identitasRw->nomor_telepon_ketua_rw) }}"
                                        required>
                                </div>

                                <!-- Tombol aksi -->
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('backend.identitasrw.index') }}" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
