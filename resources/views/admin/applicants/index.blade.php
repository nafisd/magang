@extends('layouts.app')

@section('page-title', 'Kelola Pendaftar')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="P" {{ request('status') == 'P' ? 'selected' : '' }}>Pending</option>
                    <option value="A" {{ request('status') == 'A' ? 'selected' : '' }}>Approved</option>
                    <option value="R" {{ request('status') == 'R' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Posisi</th>
                        <th>Departemen</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applicants as $index => $applicant)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $applicant->nama }}</strong></td>
                        <td>{{ $applicant->email }}</td>
                        <td>{{ $applicant->no_telp }}</td>
                        <td>{{ $applicant->jobPosition->posisi }}</td>
                        <td><span class="badge bg-info">{{ $applicant->jobPosition->department->name }}</span></td>
                        <td>
                            @if($applicant->status == 'P')
                                <span class="badge badge-status bg-warning">Pending</span>
                            @elseif($applicant->status == 'A')
                                <span class="badge badge-status bg-success">Approved</span>
                            @else
                                <span class="badge badge-status bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if($applicant->status == 'P')
                                <form action="{{ route('admin.applicants.approve', $applicant) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui pendaftar ini?')">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.applicants.reject', $applicant) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak pendaftar ini?')">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada pendaftar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
