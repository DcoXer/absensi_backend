<?php

use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EmployeeRequestController;
use App\Http\Controllers\Api\V1\FacePhotoRequestController;
use App\Http\Controllers\Api\V1\OfficeLocationController;
use App\Http\Controllers\Api\V1\PasswordResetController;
use App\Http\Controllers\Api\V1\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public auth routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/register/face', [AuthController::class, 'registerFace']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('throttle:5,1')->group(function () {
        Route::post('/forgot-password', [PasswordResetController::class, 'sendOtp']);
        Route::post('/reset-password', [PasswordResetController::class, 'resetPassword']);
    });

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', fn (Request $request) => $request->user());
        Route::post('/logout', [AuthController::class, 'logout']);

        // Profile
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);
        Route::get('/profile/photo/{user}', [ProfileController::class, 'photo'])->name('api.profile.photo');
        Route::post('/device-token', [ProfileController::class, 'updateDeviceToken']);

        // Notifications
        Route::get('/notifications', [ProfileController::class, 'notifications']);
        Route::patch('/notifications/read-all', [ProfileController::class, 'markAllNotificationsRead']);
        Route::patch('/notifications/{id}/read', [ProfileController::class, 'markNotificationRead']);

        // Attendance (employee)
        Route::prefix('attendance')->group(function () {
            Route::post('/check-in', [AttendanceController::class, 'checkIn']);
            Route::post('/check-out', [AttendanceController::class, 'checkOut']);
            Route::get('/today', [AttendanceController::class, 'today']);
            Route::get('/history', [AttendanceController::class, 'history']);
        });

        // Face photo change requests
        Route::get('/face-request', [FacePhotoRequestController::class, 'show']);
        Route::post('/face-request', [FacePhotoRequestController::class, 'store']);

        // Employee requests (cuti, izin, sakit, lembur)
        Route::get('/requests/quota', [EmployeeRequestController::class, 'quota']);
        Route::get('/requests', [EmployeeRequestController::class, 'index']);
        Route::post('/requests', [EmployeeRequestController::class, 'store']);
        Route::get('/requests/{employeeRequest}', [EmployeeRequestController::class, 'show']);
        Route::patch('/requests/{employeeRequest}/end', [EmployeeRequestController::class, 'endOvertime']);
        Route::delete('/requests/{employeeRequest}', [EmployeeRequestController::class, 'destroy']);

        // Office locations — index is public to all authenticated users (needed for check-in)
        Route::get('/office-locations', [OfficeLocationController::class, 'index']);

        // Admin-only routes
        Route::middleware('admin')->group(function () {
            // Office locations (write operations)
            Route::post('/office-locations', [OfficeLocationController::class, 'store']);
            Route::put('/office-locations/{officeLocation}', [OfficeLocationController::class, 'update']);
            Route::delete('/office-locations/{officeLocation}', [OfficeLocationController::class, 'destroy']);

            // Employee management
            Route::get('/admin/employees', [AdminController::class, 'employees']);
            Route::put('/admin/employees/{user}/activate', [AdminController::class, 'activateEmployee']);

            // Attendance recap
            Route::get('/admin/attendances', [AdminController::class, 'attendances']);
        });
    });
});
