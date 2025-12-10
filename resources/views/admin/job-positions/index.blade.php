@extends('layouts.app')

@section('page-title', 'Kelola Lowongan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Daftar Lowongan</h4>
    <a href="{{ route('admin.job-positions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Lowongan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Departemen</th>
                        <th>Posisi</th>
                        <th>Kuota</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($positions as $index => $position)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-info">{{ $position->department->name }}</span></td>
                        <td><strong>{{ $position->posisi }}</strong></td>
                        <td><span class="badge bg-success">{{ $position->quota }} orang</span></td>
                        <td>{{ Str::limit($position->deskripsi, 50) }}</td>
                        <td>
                            <a href="{{ route('admin.job-positions.edit', $position) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.job-positions.destroy', $position) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada lowongan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection