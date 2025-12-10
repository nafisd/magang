@extends('layouts.app')

@section('page-title', 'Lowongan Magang')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-center py-5">
                <h2>Selamat Datang di Portal Magang</h2>
                <p class="lead">Temukan posisi magang yang sesuai dengan minat Anda!</p>
                <a href="{{ route('guest.apply') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-file-alt"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<h4 class="mb-4">Lowongan Tersedia</h4>

<div class="row g-4">
    @forelse($positions as $position)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <span class="badge bg-info mb-2">{{ $position->department->name }}</span>
                <h5 class="card-title">{{ $position->posisi }}</h5>
                <p class="card-text text-muted">{{ $position->deskripsi }}</p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="badge bg-success">Kuota: {{ $position->quota }} orang</span>
                    <a href="{{ route('guest.apply') }}" class="btn btn-sm btn-primary">
                        Daftar <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> Belum ada lowongan tersedia saat ini.
        </div>
    </div>
    @endforelse
</div>
@endsection
