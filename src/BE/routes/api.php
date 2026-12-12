<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Danh_GiaController;
use App\Http\Controllers\Dat_PhongController;
use App\Http\Controllers\Dich_VuController;
use App\Http\Controllers\Ghi_Nhan_Tai_SanController;

use App\Http\Controllers\Hoa_DonController;
use App\Http\Controllers\Khach_HangController;
use App\Http\Controllers\Khuyen_MaiController;
use App\Http\Controllers\Loai_PhongController;

use App\Http\Controllers\Nhan_VienController;
use App\Http\Controllers\Phan_HoiController;
use App\Http\Controllers\Phat_Sinh_MinibarController;
use App\Http\Controllers\Phieu_Buong_PhongController;
use App\Http\Controllers\PhongController;
use App\Http\Controllers\San_Pham_MinibarController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Tai_KhoanController;
use App\Http\Controllers\Tai_SanController;
use App\Http\Controllers\Vai_Tro_QuyenController;
use App\Http\Controllers\Yeu_Cau_Dich_VuController;
use App\Http\Controllers\Thanh_ToanController;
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

    // 6.2. Tra cứu & Xem chi tiết phòng (UC03 - Public Routes)
    Route::get('/rooms/search', [PhongController::class, 'search']);
    Route::get('/rooms/{id}/public', [PhongController::class, 'showPublic'])->whereNumber('id');
    Route::get('/rooms/{id}', [PhongController::class, 'show'])->whereNumber('id');
    Route::get('/room-types/public', [Loai_PhongController::class, 'publicIndex']);
    Route::get('/promotions/public', [Khuyen_MaiController::class, 'publicIndex']);

    // Phân hệ Xác thực & Tài khoản (Protected Routes - Bearer Token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::match(['put', 'patch'], '/auth/profile', [AuthController::class, 'updateProfile']);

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
        Route::get('/rooms/map', [PhongController::class, 'map']);
        Route::post('/rooms', [PhongController::class, 'store']);
        Route::put('/rooms/{id}', [PhongController::class, 'update'])->whereNumber('id');
        Route::put('/rooms/{id}/status', [PhongController::class, 'updateStatus'])->whereNumber('id');
        Route::delete('/rooms/{id}', [PhongController::class, 'destroy'])->whereNumber('id');

        // 6.1. Phân hệ Khách hàng & Hồ sơ (Customers - UC08)
        Route::get('/customers', [Khach_HangController::class, 'index']);
        Route::post('/customers', [Khach_HangController::class, 'store']);
        Route::get('/customers/{id}', [Khach_HangController::class, 'show'])->whereNumber('id');
        Route::put('/customers/{id}', [Khach_HangController::class, 'update'])->whereNumber('id');
        Route::delete('/customers/{id}', [Khach_HangController::class, 'destroy'])->whereNumber('id');
        Route::get('/customers/{id}/stay-history', [Khach_HangController::class, 'stayHistory'])->whereNumber('id');

        // 6.3. Phân hệ Đặt phòng & Check-in/Check-out (Bookings & Front Desk)
        Route::get('/bookings', [Dat_PhongController::class, 'index']);
        Route::post('/bookings', [Dat_PhongController::class, 'store']);
        Route::get('/bookings/{id}', [Dat_PhongController::class, 'show']);
        Route::put('/bookings/{id}', [Dat_PhongController::class, 'update']);
        Route::put('/bookings/{id}/status', [Dat_PhongController::class, 'updateStatus']);
        Route::post('/bookings/{id}/cancellation-request', [Dat_PhongController::class, 'requestCancellation']);
        Route::put('/bookings/{id}/cancellation-status', [Dat_PhongController::class, 'updateCancellationStatus']);

        // 6.4. Phân hệ Dịch vụ & Minibar (Services & Minibar - UC14 / UC22 / UC17 / UC24)
        Route::get('/service-requests/active-stays', [Yeu_Cau_Dich_VuController::class, 'activeStays']);
        Route::get('/service-requests', [Yeu_Cau_Dich_VuController::class, 'index']);
        Route::post('/service-requests', [Yeu_Cau_Dich_VuController::class, 'store']);
        Route::get('/service-requests/{id}', [Yeu_Cau_Dich_VuController::class, 'show']);
        Route::put('/service-requests/{id}/status', [Yeu_Cau_Dich_VuController::class, 'updateStatus']);

        // Minibar (UC24)
        Route::get('/minibar-products', [San_Pham_MinibarController::class, 'index']);
        Route::post('/minibar-products', [San_Pham_MinibarController::class, 'store']);
        Route::get('/minibar-products/{id}', [San_Pham_MinibarController::class, 'show'])->whereNumber('id');
        Route::put('/minibar-products/{id}', [San_Pham_MinibarController::class, 'update'])->whereNumber('id');
        Route::put('/minibar-products/{id}/status', [San_Pham_MinibarController::class, 'updateStatus'])->whereNumber('id');
        Route::delete('/minibar-products/{id}', [San_Pham_MinibarController::class, 'destroy'])->whereNumber('id');

        Route::get('/minibar-usages/active-stays', [Phat_Sinh_MinibarController::class, 'activeStays']);
        Route::get('/minibar-usages', [Phat_Sinh_MinibarController::class, 'index']);
        Route::post('/minibar-usages', [Phat_Sinh_MinibarController::class, 'store']);
        Route::get('/minibar-usages/{id}', [Phat_Sinh_MinibarController::class, 'show'])->whereNumber('id');

        // 6.5. Phân hệ Buồng phòng & Tài sản (Housekeeping & Assets - UC10 / UC18 / UC24)
        Route::get('/housekeeping-tickets', [Phieu_Buong_PhongController::class, 'index']);
        Route::get('/housekeeping-tickets/{id}', [Phieu_Buong_PhongController::class, 'show']);
        Route::put('/housekeeping-tickets/{id}', [Phieu_Buong_PhongController::class, 'update']);

        // Assets & Asset Incidents (UC24)
        Route::get('/assets', [Tai_SanController::class, 'index']);
        Route::post('/assets', [Tai_SanController::class, 'store']);
        Route::get('/assets/{id}', [Tai_SanController::class, 'show'])->whereNumber('id');
        Route::put('/assets/{id}', [Tai_SanController::class, 'update'])->whereNumber('id');
        Route::put('/assets/{id}/status', [Tai_SanController::class, 'updateStatus'])->whereNumber('id');
        Route::delete('/assets/{id}', [Tai_SanController::class, 'destroy'])->whereNumber('id');

        Route::get('/asset-incidents', [Ghi_Nhan_Tai_SanController::class, 'index']);
        Route::post('/asset-incidents', [Ghi_Nhan_Tai_SanController::class, 'store']);
        Route::get('/asset-incidents/{id}', [Ghi_Nhan_Tai_SanController::class, 'show'])->whereNumber('id');

        // 6.6. Phân hệ Quản lý Khuyến mãi (UC23)
        Route::get('/promotions', [Khuyen_MaiController::class, 'index']);
        Route::post('/promotions', [Khuyen_MaiController::class, 'store']);
        Route::get('/promotions/{id}', [Khuyen_MaiController::class, 'show']);
        Route::put('/promotions/{id}', [Khuyen_MaiController::class, 'update']);
        Route::put('/promotions/{id}/status', [Khuyen_MaiController::class, 'updateStatus']);
        Route::delete('/promotions/{id}', [Khuyen_MaiController::class, 'destroy']);
        Route::get('/bookings/{id}/stay-info', [Dat_PhongController::class, 'stayInfo'])->whereNumber('id');
        Route::post('/bookings/{id}/check-in', [Dat_PhongController::class, 'checkIn'])->whereNumber('id');
        Route::post('/bookings/{id}/check-out', [Dat_PhongController::class, 'checkOut'])->whereNumber('id');

        // 6.6. Phân hệ Hóa đơn & Thanh toán (Invoices & Payments - UC07)
        Route::get('/invoices', [Hoa_DonController::class, 'index']);
        Route::get('/invoices/{id}', [Hoa_DonController::class, 'show'])->whereNumber('id');
        Route::post('/invoices/{id}/adjustments', [Hoa_DonController::class, 'addAdjustment'])->whereNumber('id');
        Route::post('/payments', [Thanh_ToanController::class, 'store']);

        // 6.4. Phân hệ Dịch vụ & Minibar (Services - UC17)
        Route::get('/services', [Dich_VuController::class, 'index']);
        Route::post('/services', [Dich_VuController::class, 'store']);
        Route::get('/services/{id}', [Dich_VuController::class, 'show'])->whereNumber('id');
        Route::put('/services/{id}', [Dich_VuController::class, 'update'])->whereNumber('id');
        Route::put('/services/{id}/status', [Dich_VuController::class, 'updateStatus'])->whereNumber('id');
        Route::delete('/services/{id}', [Dich_VuController::class, 'destroy'])->whereNumber('id');

        // 6.7. Phân hệ Báo cáo & Thống kê (Reports & Dashboard - UC19 / UC26 / FR26)
        Route::get('/reports/dashboard', [ReportController::class, 'dashboard']);
        Route::get('/reports/revenue', [ReportController::class, 'revenue']);
        Route::get('/reports/bookings', [ReportController::class, 'bookings']);
        Route::get('/reports/occupancy', [ReportController::class, 'occupancy']);

        // 6.8. Phân hệ Đánh giá lưu trú (Reviews - UC26)
        Route::get('/reviews/eligible-stays', [Danh_GiaController::class, 'eligibleStays']);
        Route::post('/reviews', [Danh_GiaController::class, 'store']);

        // 6.9. Phân hệ Quản lý Đánh giá & Phản hồi (Reviews Management & Responses - UC25)
        Route::get('/reviews', [Danh_GiaController::class, 'index']);
        Route::get('/reviews/{id}', [Danh_GiaController::class, 'show'])->whereNumber('id');
        Route::post('/reviews/{id}/responses', [Phan_HoiController::class, 'store'])->whereNumber('id');
        Route::post('/responses', [Phan_HoiController::class, 'store']);
    });
});

// Legacy / Framework fallback
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
