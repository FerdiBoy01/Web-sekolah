@extends('layouts.admin')
@section('title', 'Data Dosen & Staf')

@section('content')
<div class="card card-custom">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title fw-bold">Daftar Dosen</h5>
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Baru
            </a>
        </div>

        <!-- Alert Sukses -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama & NIP</th>
                        <th>Jabatan</th>
                        <th>Tipe</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>
                            @if($teacher->photo)
                            <img src="{{ asset('storage/' . $teacher->photo) }}" class="rounded-circle object-fit-cover" width="50" height="50" alt="Foto">
                            @else
                            <div class="bg-secondary rounded-circle d-flex justify-content-center align-items-center text-white" style="width: 50px; height: 50px;">
                                <i class="fas fa-user"></i>
                            </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $teacher->name }}</div>
                            <small class="text-muted">{{ $teacher->nip ?? '-' }}</small>
                        </td>
                        <td>{{ $teacher->position }}</td>
                        <td>
                            <span class="badge bg-{{ $teacher->type == 'Dosen' ? 'info' : 'warning' }}">
                                {{ ucfirst($teacher->type) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $teachers->links() }}
        </div>
    </div>
</div>
@endsection