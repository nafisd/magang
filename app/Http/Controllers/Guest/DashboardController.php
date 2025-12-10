<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\JobPosition;

class DashboardController extends Controller
{
    public function index()
    {
        $positions = JobPosition::with('department')->latest()->get();
        return view('guest.dashboard', compact('positions'));
    }
}