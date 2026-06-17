<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeeRequestController;
use App\Http\Controllers\Admin\EmployeeTypeController;
use App\Http\Controllers\Admin\FacePhotoRequestController;
use App\Http\Controllers\Admin\OfficeLocationController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.login'));

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Authenticated admin routes
    Route::middleware('admin.web')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::prefix('employees')->name('employees.')->group(function () {
            Route::get('/', [EmployeeController::class, 'index'])->name('index');
            Route::get('/{user}', [EmployeeController::class, 'show'])->name('show');
            Route::patch('/{user}', [EmployeeController::class, 'update'])->name('update');
            Route::patch('/{user}/activate', [EmployeeController::class, 'activate'])->name('activate');
            Route::patch('/{user}/deactivate', [EmployeeController::class, 'deactivate'])->name('deactivate');
            Route::delete('/{user}', [EmployeeController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('office-locations')->name('office-locations.')->group(function () {
            Route::get('/', [OfficeLocationController::class, 'index'])->name('index');
            Route::post('/', [OfficeLocationController::class, 'store'])->name('store');
            Route::patch('/{officeLocation}', [OfficeLocationController::class, 'update'])->name('update');
            Route::delete('/{officeLocation}', [OfficeLocationController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [AttendanceController::class, 'index'])->name('index');
            Route::get('/export', [AttendanceController::class, 'export'])->name('export');
        });

        Route::get('/photos/face/{user}', [PhotoController::class, 'face'])->name('photos.face');
        Route::get('/photos/profile/{user}', [PhotoController::class, 'profile'])->name('photos.profile');
        Route::get('/photos/face-request/{faceRequest}', [PhotoController::class, 'faceRequest'])->name('photos.face-request');
        Route::get('/photos/attendance/{attendance}', [PhotoController::class, 'attendance'])->name('photos.attendance');

        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::post('/work-schedule', [SettingsController::class, 'saveWorkSchedule'])->name('work-schedule.save');
        });

        Route::prefix('employee-types')->name('employee-types.')->group(function () {
            Route::post('/', [EmployeeTypeController::class, 'store'])->name('store');
            Route::patch('/{employeeType}', [EmployeeTypeController::class, 'update'])->name('update');
            Route::delete('/{employeeType}', [EmployeeTypeController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('requests')->name('requests.')->group(function () {
            Route::get('/', [EmployeeRequestController::class, 'index'])->name('index');
            Route::get('/{employeeRequest}', [EmployeeRequestController::class, 'show'])->name('show');
            Route::patch('/{employeeRequest}/approve', [EmployeeRequestController::class, 'approve'])->name('approve');
            Route::patch('/{employeeRequest}/reject', [EmployeeRequestController::class, 'reject'])->name('reject');
        });

        Route::prefix('jabatan')->name('jabatan.')->group(function () {
            Route::get('/', [JabatanController::class, 'index'])->name('index');
            Route::post('/', [JabatanController::class, 'store'])->name('store');
            Route::get('/{jabatan}', [JabatanController::class, 'show'])->name('show');
            Route::patch('/{jabatan}', [JabatanController::class, 'update'])->name('update');
            Route::delete('/{jabatan}', [JabatanController::class, 'destroy'])->name('destroy');
            Route::post('/{jabatan}/assign', [JabatanController::class, 'assign'])->name('assign');
            Route::delete('/{jabatan}/employees/{user}', [JabatanController::class, 'unassign'])->name('unassign');
        });

        Route::get('/leave-quota', [EmployeeRequestController::class, 'leaveQuotaIndex'])->name('leave-quota.index');
        Route::patch('/employees/{user}/quota', [EmployeeRequestController::class, 'updateQuota'])->name('employees.quota.update');

        Route::prefix('face-requests')->name('face-requests.')->group(function () {
            Route::get('/', [FacePhotoRequestController::class, 'index'])->name('index');
            Route::patch('/{faceRequest}/approve', [FacePhotoRequestController::class, 'approve'])->name('approve');
            Route::patch('/{faceRequest}/reject', [FacePhotoRequestController::class, 'reject'])->name('reject');
        });

        Route::prefix('salary')->name('salary.')->group(function () {
            Route::get('/', [SalaryController::class, 'index'])->name('index');
            Route::get('/settings', [SalaryController::class, 'settings'])->name('settings');
            Route::post('/settings', [SalaryController::class, 'saveSettings'])->name('settings.save');
            Route::post('/calculate', [SalaryController::class, 'calculate'])->name('calculate');
            Route::get('/{salaryRecord}/slip', [SalaryController::class, 'slip'])->name('slip');
            Route::get('/{salaryRecord}', [SalaryController::class, 'show'])->name('show');
            Route::patch('/{salaryRecord}/pay', [SalaryController::class, 'markPaid'])->name('pay');
            Route::patch('/{salaryRecord}/draft', [SalaryController::class, 'markDraft'])->name('draft');
        });
    });
});
