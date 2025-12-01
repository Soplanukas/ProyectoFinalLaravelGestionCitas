<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\PublicDoctorController;
use App\Http\Controllers\PublicAppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;

// Public routes
Route::get('/', [PublicDoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{doctor}', [PublicDoctorController::class, 'show'])->name('doctors.show');
Route::get('/doctors/{doctor}/slots', [PublicDoctorController::class, 'getAvailableSlots'])->name('doctors.slots');
Route::get('/appointments/new', [PublicAppointmentController::class, 'create'])->name('public.appointments.create');
Route::post('/appointments', [PublicAppointmentController::class, 'store'])->name('public.appointments.store');
Route::get('/appointments/{appointment}', [PublicAppointmentController::class, 'show'])->name('public.appointments.show');

// Jetstream dashboard routes (required for Fortify)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');

    Route::get('/home', function () {
        return redirect()->route('admin.dashboard');
    })->name('home');
});

// Protected admin routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // Doctors management
    Route::resource('doctors', DoctorController::class);

    // Appointments management
    Route::resource('appointments', AppointmentController::class)->only(['index', 'show']);
    Route::post('/appointments/{appointment}/accept', [AppointmentController::class, 'accept'])->name('appointments.accept');
    Route::post('/appointments/{appointment}/reject', [AppointmentController::class, 'reject'])->name('appointments.reject');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');

    // Calendar view
    Route::get('/calendar', function () {
        return Inertia::render('Admin/Calendar');
    })->name('calendar');
});
