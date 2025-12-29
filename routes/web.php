<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController,
    OtpController,
    ForgotPasswordController
};
use App\Http\Controllers\Feature\{
    DashboardController,
    CertificateController,
    UserController,
    ReportController
};

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'))->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'loginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'registerForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.attempt');

Route::get('/register-status', [OtpController::class, 'registerStatus'])->name('register.status');
Route::get('/otp-verify', [OtpController::class, 'verifyForm'])->name('otp.verify.form');
Route::post('/otp-verify', [OtpController::class, 'verify'])->name('otp.verify');
Route::post('/otp-resend', [OtpController::class, 'resend'])->name('otp.resend');

Route::get('/password/forgot', [ForgotPasswordController::class, 'requestForm'])->name('password.request');
Route::post('/password/forgot', [ForgotPasswordController::class, 'sendOtp'])->name('password.request.send');
Route::get('/password/forgot/verify', [ForgotPasswordController::class, 'verifyForm'])->name('password.reset.verify');
Route::post('/password/forgot/verify', [ForgotPasswordController::class, 'verifyOtp'])->name('password.reset.verify.attempt');
Route::get('/password/reset', [ForgotPasswordController::class, 'resetForm'])->name('password.reset.form');
Route::post('/password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset.attempt');
Route::post('/reset-password/resend-otp', [ForgotPasswordController::class, 'resendOtp'])->name('password.otp.resend');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

        Route::get('/certificates', [CertificateController::class, 'certificates'])->name('certificates');
        Route::get('/certificates/add', [CertificateController::class, 'addForm'])->name('certificates.add');
        Route::post('/certificates/store', [CertificateController::class, 'store'])->name('certificates.store');
        Route::post('/check-nik', [CertificateController::class, 'checkNik'])->name('checkNik');
        Route::get('/certificates/edit/{id}', [CertificateController::class, 'editForm'])->name('certificates.edit');
        Route::get('/certificates/detail/{id}', [CertificateController::class, 'detail'])->name('certificates.detail');
        Route::put('/certificates/update/{id}', [CertificateController::class, 'update'])->name('certificates.update');
        Route::patch('/certificates/update-status/{id}', [CertificateController::class, 'updateStatus'])->name('certificates.update.status');
        Route::delete('/certificates/delete/{id}', [CertificateController::class, 'delete'])->name('certificates.delete');
        Route::get('/certificates/archive/{id}', [CertificateController::class, 'archive'])->name('certificates.archive');

        Route::get('/users', [UserController::class, 'users'])->name('users');
        Route::get('/users/detail/{id}', [UserController::class, 'detail'])->name('users.detail');
        Route::post('/users/reset-password/{id}', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::patch('/users/change-activate/{id}', [UserController::class, 'changeActivate'])->name('users.change-activate');
        Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
        Route::get('/users/add', [UserController::class, 'addForm'])->name('users.add');
        Route::post('/users/store', [UserController::class, 'store'])->name('users.store');

        Route::get('/reports', [ReportController::class, 'reports'])->name('reports');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::post('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::post('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');

        Route::get('/settings/{id}', [UserController::class, 'detail'])->name('settings');
    });

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'role:user'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');

        Route::get('/certificates', [CertificateController::class, 'certificates'])->name('certificates');
        Route::get('/certificates/add', [CertificateController::class, 'addForm'])->name('certificates.add');
        Route::post('/certificates/store', [CertificateController::class, 'store'])->name('certificates.store');
        Route::post('/check-nik', [CertificateController::class, 'checkNik'])->name('checkNik');
        Route::get('/certificates/edit/{id}', [CertificateController::class, 'editForm'])->name('certificates.edit');
        Route::get('/certificates/detail/{id}', [CertificateController::class, 'detail'])->name('certificates.detail');
        Route::put('/certificates/update/{id}', [CertificateController::class, 'update'])->name('certificates.update');
        Route::patch('/certificates/update-status/{id}', [CertificateController::class, 'updateStatus'])->name('certificates.update.status');
        Route::delete('/certificates/delete/{id}', [CertificateController::class, 'delete'])->name('certificates.delete');
        Route::get('/certificates/archive/{id}', [CertificateController::class, 'archive'])->name('certificates.archive');

        Route::get('/reports', [ReportController::class, 'reports'])->name('reports');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::post('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::post('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');

        Route::get('/settings/{id}', [UserController::class, 'detail'])->name('settings');
        Route::get('/settings/edit/{id}', [UserController::class, 'edit'])->name('settings.edit');
        Route::put('/settings/update/{id}', [UserController::class, 'update'])->name('settings.update');
        Route::post('/settings/reset-password/{id}', [UserController::class, 'resetPassword'])->name('settings.reset-password');
    });
