@extends('layouts.app')

@section('page-title', 'Admin Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-white-50">Total Lowongan</h6>
                <h2>{{ $totalPositions }}</h2>
                <i class="fas fa-briefcase fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <h6 class="text-white-50">Total Pendaftar</h6>
                <h2>{{ $totalApplicants }}</h2>
                <i class="fas fa-users fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
            <div class="card-body">
                <h6 class="text-white-50">Pending</h6>
                <h2>{{ $pendingApplicants }}</h2>
                <i class="fas fa-clock fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
            <div class="card-body">
                <h6 class="text-white-50">Approved</h6>
                <h2>{{ $approvedApplicants }}</h2>
                <i class="fas fa-check-circle fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-chart-line fa-4x text-primary mb-3"></i>
                <h4>Selamat Datang, Admin!</h4>
                <p class="text-muted">Kelola lowongan, verifikasi pendaftar, dan lihat laporan sistem.</p>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- ============================================ -->
<!-- 3. ADMIN - DAFTAR LOWONGAN -->
<!-- File: resources/views/admin/job-positions/index.blade.php -->
<!-- ============================================ -->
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