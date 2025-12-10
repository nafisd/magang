@extends('layouts.app')

@section('page-title', 'Lamaran Saya')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="mb-4">Riwayat Lamaran</h4>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Posisi</th>
                        <th>Departemen</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $index => $app)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $app->jobPosition->posisi }}</strong></td>
                        <td><span class="badge bg-info">{{ $app->jobPosition->department->name }}</span></td>
                        <td>{{ $app->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if($app->status == 'P')
                                <span class="badge badge-status bg-warning">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            @elseif($app->status == 'A')
                                <span class="badge badge-status bg-success">
                                    <i class="fas fa-check-circle"></i> Diterima
                                </span>
                            @else
                                <span class="badge badge-status bg-danger">
                                    <i class="fas fa-times-circle"></i> Ditolak
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Anda belum memiliki lamaran.<br>
                            <a href="{{ route('guest.apply') }}" class="btn btn-primary btn-sm mt-2">
                                <i class="fas fa-plus"></i> Buat Lamaran
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection