<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Dat_PhongController;
use App\Http\Controllers\Dich_VuController;
use App\Http\Controllers\Ghi_Nhan_Tai_SanController;
use App\Http\Controllers\Khach_HangController;
use App\Http\Controllers\Khuyen_MaiController;
use App\Http\Controllers\Loai_PhongController;
use App\Http\Controllers\Nhan_VienController;
use App\Http\Controllers\Phat_Sinh_MinibarController;
use App\Http\Controllers\Phieu_Buong_PhongController;
use App\Http\Controllers\PhongController;
use App\Http\Controllers\San_Pham_MinibarController;
use App\Http\Controllers\Tai_KhoanController;
use App\Http\Controllers\Tai_SanController;
use App\Http\Controllers\Vai_Tro_QuyenController;
use App\Http\Controllers\Yeu_Cau_Dich_VuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - CDIO4 Hotel Management System
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // 6.1. Phân hệ Xác thực & Tài khoản (Public Routes)
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Phân hệ Xác thực & Tài khoản (Protected Routes - Bearer Token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        // 6.1. Phân hệ Quản lý Tài khoản (UC11)
        Route::get('/accounts', [Tai_KhoanController::class, 'index']);
        Route::post('/accounts', [Tai_KhoanController::class, 'store']);
        Route::get('/accounts/{id}', [Tai_KhoanController::class, 'show']);
        Route::put('/accounts/{id}', [Tai_KhoanController::class, 'update']);
        Route::put('/accounts/{id}/status', [Tai_KhoanController::class, 'updateStatus']);

        // 6.1. Phân hệ Quản lý Nhân viên (UC21)
        Route::get('/employees', [Nhan_VienController::class, 'index']);
        Route::post('/employees', [Nhan_VienController::class, 'store']);
        Route::get('/employees/{id}', [Nhan_VienController::class, 'show']);
        Route::put('/employees/{id}', [Nhan_VienController::class, 'update']);
        Route::put('/employees/{id}/status', [Nhan_VienController::class, 'updateStatus']);
        Route::delete('/employees/{id}', [Nhan_VienController::class, 'destroy']);

        // 6.1. Phân hệ Phân quyền người dùng (RBAC - UC12)
        Route::get('/roles-permissions', [Vai_Tro_QuyenController::class, 'index']);
        Route::put('/roles-permissions', [Vai_Tro_QuyenController::class, 'update']);

        // 6.2. Phân hệ Loại phòng & Phòng (UC13)
        Route::get('/room-types', [Loai_PhongController::class, 'index']);
        Route::post('/room-types', [Loai_PhongController::class, 'store']);
        Route::get('/room-types/{id}', [Loai_PhongController::class, 'show']);
        Route::put('/room-types/{id}', [Loai_PhongController::class, 'update']);
        Route::get('/amenities', [Loai_PhongController::class, 'amenities']);

        Route::get('/rooms', [PhongController::class, 'index']);
        Route::get('/customers', [Khach_HangController::class, 'index']);

        // 6.3. Phân hệ Đặt phòng & Check-in/Check-out (Bookings & Front Desk)
        Route::get('/bookings', [Dat_PhongController::class, 'index']);
        Route::post('/bookings', [Dat_PhongController::class, 'store']);
        Route::get('/bookings/{id}', [Dat_PhongController::class, 'show']);
        Route::post('/bookings/{id}/cancellation-request', [Dat_PhongController::class, 'requestCancellation']);
        Route::put('/bookings/{id}/cancellation-status', [Dat_PhongController::class, 'updateCancellationStatus']);

        // 6.4. Phân hệ Dịch vụ & Minibar (Services & Minibar - UC14 / UC22 / UC17 / UC24)
        Route::get('/services', [Dich_VuController::class, 'index']);
        Route::get('/services/{id}', [Dich_VuController::class, 'show']);

        Route::get('/service-requests/active-stays', [Yeu_Cau_Dich_VuController::class, 'activeStays']);
        Route::get('/service-requests', [Yeu_Cau_Dich_VuController::class, 'index']);
        Route::post('/service-requests', [Yeu_Cau_Dich_VuController::class, 'store']);
        Route::get('/service-requests/{id}', [Yeu_Cau_Dich_VuController::class, 'show']);
        Route::put('/service-requests/{id}/status', [Yeu_Cau_Dich_VuController::class, 'updateStatus']);

        // Minibar (UC24)
        Route::get('/minibar-products', [San_Pham_MinibarController::class, 'index']);
        Route::post('/minibar-products', [San_Pham_MinibarController::class, 'store']);
        Route::get('/minibar-products/{id}', [San_Pham_MinibarController::class, 'show']);
        Route::put('/minibar-products/{id}', [San_Pham_MinibarController::class, 'update']);

        Route::get('/minibar-usages/active-stays', [Phat_Sinh_MinibarController::class, 'activeStays']);
        Route::get('/minibar-usages', [Phat_Sinh_MinibarController::class, 'index']);
        Route::post('/minibar-usages', [Phat_Sinh_MinibarController::class, 'store']);
        Route::get('/minibar-usages/{id}', [Phat_Sinh_MinibarController::class, 'show']);

        // 6.5. Phân hệ Buồng phòng & Tài sản (Housekeeping & Assets - UC10 / UC18 / UC24)
        Route::get('/housekeeping-tickets', [Phieu_Buong_PhongController::class, 'index']);
        Route::get('/housekeeping-tickets/{id}', [Phieu_Buong_PhongController::class, 'show']);
        Route::put('/housekeeping-tickets/{id}', [Phieu_Buong_PhongController::class, 'update']);

        // Assets & Asset Incidents (UC24)
        Route::get('/assets', [Tai_SanController::class, 'index']);
        Route::post('/assets', [Tai_SanController::class, 'store']);
        Route::get('/assets/{id}', [Tai_SanController::class, 'show']);
        Route::put('/assets/{id}', [Tai_SanController::class, 'update']);

        Route::get('/asset-incidents', [Ghi_Nhan_Tai_SanController::class, 'index']);
        Route::post('/asset-incidents', [Ghi_Nhan_Tai_SanController::class, 'store']);
        Route::get('/asset-incidents/{id}', [Ghi_Nhan_Tai_SanController::class, 'show']);

        // 6.6. Phân hệ Quản lý Khuyến mãi (UC23)
        Route::get('/promotions', [Khuyen_MaiController::class, 'index']);
        Route::post('/promotions', [Khuyen_MaiController::class, 'store']);
        Route::get('/promotions/{id}', [Khuyen_MaiController::class, 'show']);
        Route::put('/promotions/{id}', [Khuyen_MaiController::class, 'update']);
        Route::put('/promotions/{id}/status', [Khuyen_MaiController::class, 'updateStatus']);
        Route::delete('/promotions/{id}', [Khuyen_MaiController::class, 'destroy']);
    });
});

// Legacy / Framework fallback
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
