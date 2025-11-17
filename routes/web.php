<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-bpjs', [AuthController::class, 'verifyBpjs'])->name('verify.bpjs');

// API routes for AJAX
Route::get('/api/doctors/{departmentId}', [DoctorController::class, 'getByDepartment']);
Route::get('/api/doctors-detail/{doctorId}', [DoctorController::class, 'getById']);

// Protected routes (require login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('queues', QueueController::class)->only(['create', 'store', 'show', 'edit', 'update']);
    Route::post('/queues/{queue}/cancel', [QueueController::class, 'cancel'])->name('queues.cancel');
    Route::get('/queues/{queue}/status', [QueueController::class, 'getStatus'])->name('queues.status');
});
