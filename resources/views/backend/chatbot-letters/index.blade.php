@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Manajemen Surat dari Chatbot</h5>

                <div class="table-responsive text-nowrap">
                    <!-- Success and Error Message Handling -->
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
                                html: '<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                            });
                        </script>
                    @endif

                    <!-- Filter and Search Form -->
                    <!-- Filter and Search Form -->
                    <div class="card-body">
                        <form action="{{ route('backend.chatbot-letters.index') }}" method="GET">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-3 col-sm-6 mb-2">
                                    <label for="letter_type" class="form-label">Jenis Surat</label>
                                    <select id="letter_type" name="letter_type" class="form-select">
                                        <option value="">Semua Jenis Surat</option>
                                        <option value="surat_pindah"
                                            {{ request('letter_type') == 'surat_pindah' ? 'selected' : '' }}>Surat
                                            Keterangan Pindah</option>
                                        <option value="surat_miskin"
                                            {{ request('letter_type') == 'surat_miskin' ? 'selected' : '' }}>Surat
                                            Keterangan Miskin</option>
                                        <option value="surat_pengantar"
                                            {{ request('letter_type') == 'surat_pengantar' ? 'selected' : '' }}>Surat
                                            Keterangan Pengantar</option>
                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-6 mb-2">
                                    <label for="status" class="form-label">Status</label>
                                    <select id="status" name="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="processing"
                                            {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                            Completed</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                            Rejected</option>
                                    </select>
                                </div>

                                <div class="col-md-4 col-sm-8 mb-2">
                                    <label for="search" class="form-label">Pencarian</label>
                                    <div class="input-group">
                                        <input type="text" id="search" name="search" class="form-control"
                                            placeholder="Cari nomor, NIK, atau nama..." value="{{ request('search') }}">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search me-1"></i> Cari
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4 mb-2">
                                    <label class="form-label d-block">&nbsp;</label>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-filter me-1"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Table for Displaying Letters -->
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>No. Antrian</th>
                                <th>Jenis Surat</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($letters as $letter)
                                <tr>
                                    <td>{{ $letter->queue_number }}</td>
                                    <td>
                                        @if ($letter->letter_type == 'surat_pindah')
                                            <span class="badge bg-primary">Surat Keterangan Pindah</span>
                                        @elseif($letter->letter_type == 'surat_miskin')
                                            <span class="badge bg-success">Surat Keterangan Miskin</span>
                                        @elseif($letter->letter_type == 'surat_pengantar')
                                            <span class="badge bg-info">Surat Keterangan Pengantar</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $letter->letter_type }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $letter->nik }}</td>
                                    <td>{{ $letter->name }}</td>
                                    <td>
                                        @if ($letter->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($letter->status == 'processing')
                                            <span class="badge bg-info">Processing</span>
                                        @elseif($letter->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($letter->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>{{ $letter->created_at->format('d-m-Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('backend.chatbot-letters.show', $letter->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data surat</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $letters->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda tidak dapat mengembalikan surat ini setelah dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
