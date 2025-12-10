<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosition;
use App\Models\Department;
use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    public function index()
    {
        $positions = JobPosition::with('department')->latest()->get();
        return view('admin.job-positions.index', compact('positions'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('admin.job-positions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dept_id' => 'required|exists:departments,id',
            'posisi' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'deskripsi' => 'required|string',
        ]);

        JobPosition::create($validated);

        return redirect()->route('admin.job-positions.index')
            ->with('success', 'Lowongan berhasil ditambahkan!');
    }

    public function edit(JobPosition $jobPosition)
    {
        $departments = Department::all();
        return view('admin.job-positions.edit', compact('jobPosition', 'departments'));
    }

    public function update(Request $request, JobPosition $jobPosition)
    {
        $validated = $request->validate([
            'dept_id' => 'required|exists:departments,id',
            'posisi' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'deskripsi' => 'required|string',
        ]);

        $jobPosition->update($validated);

        return redirect()->route('admin.job-positions.index')
            ->with('success', 'Lowongan berhasil diupdate!');
    }

    public function destroy(JobPosition $jobPosition)
    {
        $jobPosition->delete();

        return redirect()->route('admin.job-positions.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }
}