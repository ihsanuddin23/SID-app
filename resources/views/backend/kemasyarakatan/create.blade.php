@extends('backend.master')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Kemasyarakatan</h5>
                <div class="card-body">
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
                    <form action="{{ route('backend.kemasyarakatan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Input Kemasyarakatan -->
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="kemasyarakatan" class="form-label">Kemasyarakatan</label>
                                    <input type="text" name="kemasyarakatan" id="kemasyarakatan" class="form-control"
                                        placeholder="Masukkan Jenis Kemasyarakatan">
                                    @error('kemasyarakatan')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Input Jumlah -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah" class="form-label">Jumlah</label>
                                    <input type="number" class="form-control" id="jumlah" name="jumlah"
                                        placeholder="Masukkan jumlah volume">
                                    @error('jumlah')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Input Keterangan -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <input type="text" class="form-control" id="keterangan" name="keterangan"
                                        placeholder="Masukkan keterangan (optional)">
                                    @error('keterangan')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
