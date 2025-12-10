<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Department;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Report 1: Jumlah Pendaftar per Departemen
        $departmentReport = Department::withCount('applicant')
            ->get()
            ->map(function ($dept) {
                return [
                    'department' => $dept->name,
                    'total' => $dept->applicants_count
                ];
            });

        // Report 2: Status Pendaftar
        $statusReport = Applicant::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => $this->getStatusName($item->status),
                    'total' => $item->total
                ];
            });

        // Data untuk grafik
        $departmentLabels = $departmentReport->pluck('department');
        $departmentData = $departmentReport->pluck('total');

        $statusLabels = $statusReport->pluck('status');
        $statusData = $statusReport->pluck('total');

        return view('admin.reports.index', compact(
            'departmentReport',
            'statusReport',
            'departmentLabels',
            'departmentData',
            'statusLabels',
            'statusData'
        ));
    }

    private function getStatusName($status)
    {
        return match($status) {
            'P' => 'Pending',
            'A' => 'Approved',
            'R' => 'Rejected',
            default => 'Unknown'
        };
    }
}