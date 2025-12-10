<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JobPositionController;
use App\Http\Controllers\Admin\ApplicantController as AdminApplicantController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Guest\DashboardController as GuestDashboardController;
use App\Http\Controllers\Guest\ApplicantController as GuestApplicantController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');
    
    // CRUD Lowongan (Job Positions)
    Route::resource('job-positions', JobPositionController::class);
    
    // Kelola Pendaftar & Approval
    Route::controller(AdminApplicantController::class)->prefix('applicants')->name('applicants.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{applicant}', 'show')->name('show');
        Route::patch('/{applicant}/approve', 'approve')->name('approve');
        Route::patch('/{applicant}/reject', 'reject')->name('reject');
    });
    
    // Laporan / Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');
});

Route::middleware(['auth'])->prefix('guest')->name('guest.')->group(function () {
    
    // Dashboard Guest (Lihat Lowongan)
    Route::get('/dashboard', [GuestDashboardController::class, 'index'])
        ->name('dashboard');
    
    // Form Pendaftaran
    Route::get('/apply', [GuestApplicantController::class, 'create'])
        ->name('apply');
    
    Route::post('/apply', [GuestApplicantController::class, 'store'])
        ->name('apply.store');
    
    // Lihat Lamaran Saya
    Route::get('/my-applications', [GuestApplicantController::class, 'myApplications'])
        ->name('my-applications');
});
