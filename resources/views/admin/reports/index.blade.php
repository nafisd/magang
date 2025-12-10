@extends('layouts.app')

@section('page-title', 'Laporan')

@section('content')
<div class="row g-4">
    <!-- Report 1: Jumlah Pendaftar per Departemen -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Jumlah Pendaftar Per Departemen</h5>
            </div>
            <div class="card-body">
                <canvas id="departmentChart"></canvas>
                <div class="table-responsive mt-4">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Departemen</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($departmentReport as $item)
                            <tr>
                                <td>{{ $item['department'] }}</td>
                                <td class="text-end"><strong>{{ $item['total'] }}</strong></td>
                            </tr>
                            @endforeach
                            <tr class="table-primary">
                                <td><strong>Total</strong></td>
                                <td class="text-end"><strong>{{ $departmentReport->sum('total') }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Report 2: Status Pendaftar -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Status Pendaftar</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart"></canvas>
                <div class="table-responsive mt-4">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statusReport as $item)
                            <tr>
                                <td>
                                    @if($item['status'] == 'Pending')
                                        <span class="badge bg-warning">{{ $item['status'] }}</span>
                                    @elseif($item['status'] == 'Approved')
                                        <span class="badge bg-success">{{ $item['status'] }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ $item['status'] }}</span>
                                    @endif
                                </td>
                                <td class="text-end"><strong>{{ $item['total'] }}</strong></td>
                            </tr>
                            @endforeach
                            <tr class="table-success">
                                <td><strong>Total</strong></td>
                                <td class="text-end"><strong>{{ $statusReport->sum('total') }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Chart Departemen
const deptCtx = document.getElementById('departmentChart').getContext('2d');
new Chart(deptCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($departmentLabels) !!},
        datasets: [{
            label: 'Jumlah Pendaftar',
            data: {!! json_encode($departmentData) !!},
            backgroundColor: 'rgba(102, 126, 234, 0.8)',
            borderColor: 'rgba(102, 126, 234, 1)',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Chart Status
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($statusLabels) !!},
        datasets: [{
            data: {!! json_encode($statusData) !!},
            backgroundColor: [
                'rgba(255, 193, 7, 0.8)',
                'rgba(40, 167, 69, 0.8)',
                'rgba(220, 53, 69, 0.8)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
@endpush