<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        $query = Applicant::with(['jobPosition.department']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $applicants = $query->latest()->get();
        
        return view('admin.applicants.index', compact('applicants'));
    }

    public function show(Applicant $applicant)
    {
        $applicant->load(['jobPosition.department']);
        return view('admin.applicants.show', compact('applicant'));
    }

    public function approve(Applicant $applicant)
    {
        $applicant->update(['status' => 'A']);

        return redirect()->route('admin.applicants.index')
            ->with('success', 'Pendaftar berhasil disetujui!');
    }

    public function reject(Applicant $applicant)
    {
        $applicant->update(['status' => 'R']);

        return redirect()->route('admin.applicants.index')
            ->with('success', 'Pendaftar berhasil ditolak!');
    }
}