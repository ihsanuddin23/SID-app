@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y d-flex ">
            <div class="col-md-12">
                <div class="card">
                    <h5 class="card-header text-center">Edit Kategori</h5>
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

                        <form action="{{ route('backend.kategori.update', $kategori->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT') <!-- Add this line for PUT method -->
                            <!-- Row Utama -->
                            <div class="row">
                                <!-- Kolom Kiri -->
                                <div class="col-md-6">
                                    <!-- Judul -->
                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-bold">Judul</label>
                                        <input type="text" name="title" id="title" class="form-control"
                                            placeholder="Masukkan judul" value="{{ old('title', $kategori->title) }}">
                                        @error('title')
                                            <div class="error-message text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Kolom Kanan -->
                                <div class="col-md-6">
                                    <!-- Slug -->
                                    <div class="mb-3">
                                        <label for="slug" class="form-label fw-bold">Slug</label>
                                        <input type="text" class="form-control" id="slug" name="slug"
                                            placeholder="Slug" value="{{ old('slug', $kategori->slug) }}" readonly>
                                        @error('slug')
                                            <div class="error-message text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Status Field -->
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-bold">Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="1"
                                            {{ old('status', $kategori->status) == 1 ? 'selected' : '' }}>Aktif</option>
                                        <option value="0"
                                            {{ old('status', $kategori->status) == 0 ? 'selected' : '' }}>Tidak Aktif
                                        </option>
                                    </select>

                                    @error('status')
                                        <div class="error-message text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol Submit -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary ">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Menghasilkan slug otomatis berdasarkan judul
        document.getElementById('title').addEventListener('input', function() {
            let title = this.value;
            let slug = title.toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^[-]+|[-]+$/g, '');
            document.getElementById('slug').value = slug;
        });
    </script>
@endsection
