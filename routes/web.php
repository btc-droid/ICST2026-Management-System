<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return view('index');
});

Route::get('/register', [RegistrationController::class, 'index'])->name('register.index');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
Route::get('/register/success/{participant}', [RegistrationController::class, 'success'])->name('register.success');
Route::get('/register/download-qr/{participant}', [RegistrationController::class, 'downloadQr'])->name('register.download_qr');

// Certificate Routes
Route::get('/certificate', [CertificateController::class, 'index'])->name('certificate.index');
Route::get('/certificate/search', [CertificateController::class, 'search'])->name('certificate.search');
Route::get('/certificate/download/{participant}', [CertificateController::class, 'download'])->name('certificate.download');

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/scan', [AdminController::class, 'scan'])->name('admin.scan');
    Route::post('/attend', [AttendanceController::class, 'markAttendance'])->name('admin.attend');
});
