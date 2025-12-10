<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\JobPosition;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        $positions = JobPosition::all();
        $totalPositions = JobPosition::count();
        $totalApplicants = Applicant::count();
        $pendingApplicants = Applicant::where('status', 'P')->count();
        $approvedApplicants = Applicant::where('status', 'A')->count();

        return view('admin.dashboard', compact(
            'positions',
            'totalPositions',
            'totalApplicants',
            'pendingApplicants',
            'approvedApplicants'
        ));
    }
}