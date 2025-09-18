@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y d-flex justify-content-center align-items-center">
            <div class="col-md-7">
                <div class="card">
                    <h5 class="card-header">Edit Sarana Tempat Tinggal</h5>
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
                        <form action="{{ route('backend.saranatempattinggal.update', $saranatempattinggal->id) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="sarana_tempat_tinggal">Jenis Sarana Tempat Tinggal</label>
                                        <input type="text" name="sarana_tempat_tinggal" id="sarana_tempat_tinggal"
                                            class="form-control" placeholder="Masukkan jenis sarana prasarana"
                                            value="{{ $saranatempattinggal->sarana_tempat_tinggal }}">
                                        @error('sarana_tempat_tinggal')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kondisi" class="form-label">Kondisi</label>
                                        <input type="text" class="form-control" id="kondisi" name="kondisi"
                                            placeholder="Masukkan kondisi prasarana"
                                            value="{{ $saranatempattinggal->kondisi }}" />
                                        @error('kondisi')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jumlah" class="form-label">Jumlah</label>
                                        <input type="number" class="form-control" id="jumlah" name="jumlah"
                                            placeholder="Masukkan jumlah volume"
                                            value="{{ $saranatempattinggal->jumlah }}" />
                                        @error('jumlah')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="keterangan" class="form-label">Keterangan
                                        </label>
                                        <input type="text" class="form-control" id="keterangan" name="keterangan"
                                            placeholder="Masukkan keterangan (optional)"
                                            value="{{ $saranatempattinggal->keterangan }}" />
                                        @error('keterangan')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('backend.saranatempattinggal.index') }}"
                                    class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
