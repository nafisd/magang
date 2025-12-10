<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\JobPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantController extends Controller
{
    public function create()
    {
        $positions = JobPosition::with('department')->get();
        return view('guest.apply', compact('positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lowongan_id' => 'required|exists:job_positions,id',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_telp' => 'required|string|max:20',
            'asal_sekolah' => 'required|string|max:255',
            'alamat' => 'required|string',
        ]);

        Applicant::create($validated);

        return redirect()->route('guest.dashboard')
            ->with('success', 'Pendaftaran berhasil! Status akan diproses oleh admin.');
    }

    public function myApplications()
    {
        $user = Auth::user();
        $applications = Applicant::with(['jobPosition.department'])
            ->where('email', $user->email)
            ->latest()
            ->get();

        return view('guest.my-applications', compact('applications'));
    }
}