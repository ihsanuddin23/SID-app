<!-- resources/views/backend/chatbot-letters/show.blade.php -->
@extends('backend.master')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Detail Surat #{{ $letter->queue_number }}</h4>
                        <a href="{{ route('backend.chatbot-letters.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title">Informasi Dasar</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="40%">Nomor Antrian</th>
                                                <td>{{ $letter->queue_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>Jenis Surat</th>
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
                                            </tr>
                                            <tr>
                                                <th>Status</th>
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
                                            </tr>
                                            <tr>
                                                <th>Tanggal Pengajuan</th>
                                                <td>{{ $letter->created_at->format('d-m-Y H:i') }}</td>
                                            </tr>
                                            @if ($letter->processed_at)
                                                <tr>
                                                    <th>Tanggal Diproses</th>
                                                    <td>{{ $letter->processed_at->format('d-m-Y H:i') }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Informasi Pemohon</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="40%">NIK</th>
                                                <td>{{ $letter->nik }}</td>
                                            </tr>
                                            <tr>
                                                <th>Nama</th>
                                                <td>{{ $letter->name }}</td>
                                            </tr>
                                            @if ($letter->phone)
                                                <tr>
                                                    <th>Telepon</th>
                                                    <td>{{ $letter->phone }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title">Data Formulir</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <tbody>
                                                    @foreach ($letter->form_data as $key => $value)
                                                        @if ($key != 'admin_notes' && $key != 'nik' && $key != 'nama' && $key != 'telepon')
                                                            <tr>
                                                                <th>{{ ucwords(str_replace('_', ' ', $key)) }}</th>
                                                                <td>{{ $value }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Update Status</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('backend.chatbot-letters.update-status', $letter->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select @error('status') is-invalid @enderror"
                                                    id="status" name="status" required>
                                                    <option value="pending"
                                                        {{ $letter->status == 'pending' ? 'selected' : '' }}>Pending
                                                    </option>
                                                    <option value="processing"
                                                        {{ $letter->status == 'processing' ? 'selected' : '' }}>Processing
                                                    </option>
                                                    <option value="completed"
                                                        {{ $letter->status == 'completed' ? 'selected' : '' }}>Completed
                                                    </option>
                                                    <option value="rejected"
                                                        {{ $letter->status == 'rejected' ? 'selected' : '' }}>Rejected
                                                    </option>
                                                </select>
                                                @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="notes" class="form-label">Catatan Admin</label>
                                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ $letter->form_data['admin_notes'] ?? '' }}</textarea>
                                                @error('notes')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary">Update Status</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
