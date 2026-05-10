<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\v1\Admin\RoleController;
use App\Http\Controllers\v1\Admin\AdminController;
use App\Http\Controllers\v1\User\Auth\UserAuthController;
use App\Http\Controllers\v1\Admin\Auth\AdminAuthController;
use App\Http\Controllers\v1\Admin\UserManagementController;
use App\Http\Controllers\v1\Admin\StaffPermissionController;

Route::prefix('v1')->group(function () {
    Route::prefix('user')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('reset-password', [UserAuthController::class, 'resetPassword'])->middleware('throttle:5,1');
            Route::post('finish-reset-password', [UserAuthController::class, 'finishPasswordReset'])->middleware('throttle:5,1');
            Route::post('resend-otp', [UserAuthController::class, 'resendOtp'])->middleware('throttle:5,1');
            Route::post('login', [UserAuthController::class, 'login'])->middleware('throttle:5,1');
            Route::middleware('auth:user')->group(function () {
                Route::prefix('auth')->group(function () {
                    Route::post('logout', [UserAuthController::class, 'logout']);
                    Route::post('change-password', [UserAuthController::class, 'changePassword']);
                    Route::get('fetch-profile ', [UserAuthController::class, 'fetchProfile']);
                });
                Route::apiResource('update', UserManagementController::class)->only('update');
            });
        });
    });

    Route::prefix('admin')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('reset-password', [AdminAuthController::class, 'sendPasswordResetLink'])->middleware('throttle:5,1');
            Route::post('finish-reset-password', [AdminAuthController::class, 'finishResetPassword'])->middleware('throttle:5,1');
            Route::post('resend-password-reset-link', [AdminAuthController::class, 'resendPasswordResetLink'])->middleware('throttle:5,1');
             Route::post('verifyOtp', [AdminAuthController::class, 'verifyOtp'])->middleware('throttle:5,1');
            Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');
        });
        Route::middleware(['auth:admin', 'trust.device'])->group(function () {
            Route::prefix('auth')->group(function () {
                Route::post('logout', [AdminAuthController::class, 'logout']);
                Route::post('change-admin-password', [AdminAuthController::class, 'changePassword']);
                Route::get('fetch-admin-profile ', [AdminAuthController::class, 'fetchStaffProfile']);
            });
            Route::apiResource('role', RoleController::class)->middleware('permission:manage roles');
            Route::apiResource('staff', AdminController::class)->middleware('permission:manage staffs');
            Route::apiResource('user', UserManagementController::class)->middleware('permission:manage users');
            Route::post('staff/direct-permissions/{staffId}', [StaffPermissionController::class, 'assignDirectPermissions'])
                ->middleware('permission:manage roles');
            Route::delete('staff/direct-permissions/{staffId}', [StaffPermissionController::class, 'revokeDirectPermissions'])
                ->middleware('permission:manage roles');
        });
    });
});
