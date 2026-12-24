<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Patient\AppointmentController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;



Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
require __DIR__.'/auth.php';

// General authenticated routes
//das muss ich ändern mit einem separaten controller

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        // Assuming the role is set in your User model and user is logged in
        $role = auth()->user()->role;
        switch ($role) {
            case 'patient':
                return view('patient.dashboard');
            case 'doctor':
                return view('doctor.dashboard');
            case 'admin':
                return view('admin.dashboard');
            default:
                return view('dashboard'); // Fallback for users without specific roles
        }
    })->name('dashboard');

    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
    });
    
    Route::middleware(['auth', CheckRole::class . ':admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    });

    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    });

    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });    

    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('logs', [LogController::class, 'index'])->name('logs.index');
    });
    

    Route::middleware(['auth', CheckRole::class . ':patient'])->group(function () {
        Route::get('/patient/dashboard', [PatientDashboardController::class, 'index'])->name('patient.dashboard');
        Route::get('/patient/book-appointment', [AppointmentController::class, 'create'])->name('patient.book-appointment');
        Route::post('/patient/book-appointment', [AppointmentController::class, 'store'])->name('patient.store-appointment');
    });

    // Route für das Test-Dashboard (funktioniert)
    Route::get('/doctor/test', [DoctorDashboardController::class, 'index'])->name('doctor.dashboard');;

    //new
    Route::get('/doctor/test', [DoctorDashboardController::class, 'index']);

    Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'index'])->name('doctor.dashboard');
    Route::middleware(['auth', CheckRole::class . ':doctor'])->group(function () {
        Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'index'])->name('doctor.test');
    });
    

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
