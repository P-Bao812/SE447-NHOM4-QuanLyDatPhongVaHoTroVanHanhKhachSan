<?php

namespace Tests\Feature;

use App\Models\Dat_Phong;
use App\Models\Khach_Hang;
use App\Models\Khuyen_Mai;
use App\Models\Loai_Phong;
use App\Models\Phong;
use App\Models\Tai_Khoan;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PromotionPublicAndBookingTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $customerUser;
    protected Khach_Hang $customerProfile;
    protected Loai_Phong $roomType;
    protected Phong $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customerUser = Tai_Khoan::create([
            'tenDangNhap' => 'khachpromo',
            'password'    => Hash::make('Password123@'),
            'vaiTro'      => 'Khách hàng',
            'trangThai'   => 'Hoạt động',
        ]);

        $this->customerProfile = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser->id,
            'hoTen'       => 'Nguyễn Khuyến Mãi',
            'cccd'        => '001203009999',
            'email'       => 'promo.guest@example.com',
            'soDienThoai' => '0911222333',
            'diaChi'      => 'Đà Nẵng',
        ]);

        $this->roomType = Loai_Phong::create([
            'tenLoai'      => 'Deluxe Promo',
            'moTa'         => 'Phòng thử nghiệm khuyến mãi',
            'giaTieuChuan' => 1000000,
            'sucChuaToiDa' => 2,
            'trangThai'    => 'Kinh doanh',
        ]);

        $this->room = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P109',
            'tang'        => 1,
            'trangThai'   => 'Sẵn sàng',
        ]);
    }

    public function test_guest_can_fetch_only_active_and_valid_public_promotions(): void
    {
        $now = Carbon::now();

        $active = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi Hè 2026',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 15,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(10),
            'dieuKienApDung' => 'Áp dụng từ 2 đêm',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi đã hết hạn',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 20,
            'ngayBatDau'     => $now->copy()->subDays(10),
            'ngayKetThuc'    => $now->copy()->subDay(),
            'dieuKienApDung' => 'Đã hết hạn',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi ngừng áp dụng',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => 100000,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(10),
            'dieuKienApDung' => 'Tạm dừng',
            'trangThai'      => 'Ngừng áp dụng',
        ]);

        $response = $this->getJson('/api/v1/promotions/public');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $active->id)
            ->assertJsonPath('data.0.tenKhuyenMai', 'Ưu đãi Hè 2026');
    }

    public function test_customer_can_apply_percentage_promotion_when_booking(): void
    {
        $now = Carbon::now();
        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Giảm 20% cuối tuần',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 20,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(15),
            'dieuKienApDung' => 'Áp dụng mọi hạng phòng',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Sanctum::actingAs($this->customerUser);

        $checkIn = $now->copy()->addDays(2)->setTime(14, 0, 0)->format('Y-m-d H:i:s');
        $checkOut = $now->copy()->addDays(4)->setTime(12, 0, 0)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $checkIn,
            'ngayTraPhong'  => $checkOut,
            'soLuongKhach'  => 2,
            'maKhuyenMai'   => $promo->id,
            'danhSachPhong' => [
                [
                    'maPhong'      => $this->room->id,
                    'soLuongKhach' => 2,
                ],
            ],
        ]);

        // 2 đêm * 1,000,000 = 2,000,000; giảm 20% = 400,000; sau giảm = 1,600,000; cọc 30% = 480,000
        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tongTienPhongGoc', 2000000)
            ->assertJsonPath('data.soTienGiam', 400000)
            ->assertJsonPath('data.tongTienSauGiam', 1600000)
            ->assertJsonPath('data.tienCoc', 480000)
            ->assertJsonPath('data.khuyenMai.id', $promo->id);
    }

    public function test_customer_can_apply_cash_promotion_when_booking(): void
    {
        $now = Carbon::now();
        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Giảm trực tiếp 200k',
            'loaiKhuyenMai'  => 'Số tiền',
            'giaTriGiam'     => 200000,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(15),
            'dieuKienApDung' => 'Áp dụng đặt phòng trực tuyến',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Sanctum::actingAs($this->customerUser);

        $checkIn = $now->copy()->addDays(2)->setTime(14, 0, 0)->format('Y-m-d H:i:s');
        $checkOut = $now->copy()->addDays(3)->setTime(12, 0, 0)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $checkIn,
            'ngayTraPhong'  => $checkOut,
            'soLuongKhach'  => 2,
            'maKhuyenMai'   => $promo->id,
            'danhSachPhong' => [
                [
                    'maPhong'      => $this->room->id,
                    'soLuongKhach' => 2,
                ],
            ],
        ]);

        // 1 đêm * 1,000,000 = 1,000,000; giảm 200,000; sau giảm = 800,000; cọc 30% = 240,000
        $response->assertStatus(201)
            ->assertJsonPath('data.tongTienPhongGoc', 1000000)
            ->assertJsonPath('data.soTienGiam', 200000)
            ->assertJsonPath('data.tongTienSauGiam', 800000)
            ->assertJsonPath('data.tienCoc', 240000);
    }

    public function test_booking_rejects_expired_or_inactive_promotion_with_422(): void
    {
        $now = Carbon::now();
        $expiredPromo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Khuyến mãi đã hết hạn',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 15,
            'ngayBatDau'     => $now->copy()->subDays(10),
            'ngayKetThuc'    => $now->copy()->subDay(),
            'dieuKienApDung' => 'Hết hạn',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Sanctum::actingAs($this->customerUser);

        $checkIn = $now->copy()->addDays(2)->setTime(14, 0, 0)->format('Y-m-d H:i:s');
        $checkOut = $now->copy()->addDays(3)->setTime(12, 0, 0)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $checkIn,
            'ngayTraPhong'  => $checkOut,
            'soLuongKhach'  => 1,
            'maKhuyenMai'   => $expiredPromo->id,
            'danhSachPhong' => [
                [
                    'maPhong'      => $this->room->id,
                    'soLuongKhach' => 1,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['maKhuyenMai']);
    }

    public function test_booking_rejects_promotion_when_min_nights_not_met(): void
    {
        $now = Carbon::now();
        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ở từ 2 đêm giảm 15%',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 15,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(15),
            'dieuKienApDung' => 'Áp dụng khi đặt phòng từ 2 đêm trở lên',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Sanctum::actingAs($this->customerUser);

        $checkIn = $now->copy()->addDays(2)->setTime(14, 0, 0)->format('Y-m-d H:i:s');
        $checkOut = $now->copy()->addDays(3)->setTime(12, 0, 0)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $checkIn,
            'ngayTraPhong'  => $checkOut,
            'soLuongKhach'  => 1,
            'maKhuyenMai'   => $promo->id,
            'danhSachPhong' => [
                ['maPhong' => $this->room->id, 'soLuongKhach' => 1],
            ],
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['maKhuyenMai']);
    }

    public function test_booking_rejects_first_time_promotion_for_returning_customer(): void
    {
        $now = Carbon::now();
        Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => $now->copy()->subDays(5),
            'ngayNhanPhong' => $now->copy()->subDays(4),
            'ngayTraPhong'  => $now->copy()->subDays(3),
            'soLuongKhach'  => 1,
            'tienCoc'       => 300000,
            'trangThai'     => 'Đã hoàn thành',
        ]);

        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Chào thành viên mới',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(15),
            'dieuKienApDung' => 'Áp dụng cho tất cả đơn đặt phòng lần đầu',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Sanctum::actingAs($this->customerUser);

        $checkIn = $now->copy()->addDays(2)->setTime(14, 0, 0)->format('Y-m-d H:i:s');
        $checkOut = $now->copy()->addDays(3)->setTime(12, 0, 0)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $checkIn,
            'ngayTraPhong'  => $checkOut,
            'soLuongKhach'  => 1,
            'maKhuyenMai'   => $promo->id,
            'danhSachPhong' => [
                ['maPhong' => $this->room->id, 'soLuongKhach' => 1],
            ],
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['maKhuyenMai']);
    }

    public function test_booking_validates_room_type_condition_correctly(): void
    {
        $now = Carbon::now();
        $vipPromo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi VIP Suite',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => 200000,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(15),
            'dieuKienApDung' => 'Áp dụng cho hạng phòng VIP Suite',
            'trangThai'      => 'Đang áp dụng',
        ]);

        $deluxePromo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi Deluxe Promo',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => 200000,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(15),
            'dieuKienApDung' => 'Áp dụng cho hạng phòng Deluxe Promo',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Sanctum::actingAs($this->customerUser);

        $checkIn = $now->copy()->addDays(2)->setTime(14, 0, 0)->format('Y-m-d H:i:s');
        $checkOut = $now->copy()->addDays(3)->setTime(12, 0, 0)->format('Y-m-d H:i:s');

        // Sai hạng phòng -> 422
        $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $checkIn,
            'ngayTraPhong'  => $checkOut,
            'soLuongKhach'  => 1,
            'maKhuyenMai'   => $vipPromo->id,
            'danhSachPhong' => [
                ['maPhong' => $this->room->id, 'soLuongKhach' => 1],
            ],
        ])->assertStatus(422)->assertJsonValidationErrors(['maKhuyenMai']);

        // Đúng hạng phòng -> 201
        $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $checkIn,
            'ngayTraPhong'  => $checkOut,
            'soLuongKhach'  => 1,
            'maKhuyenMai'   => $deluxePromo->id,
            'danhSachPhong' => [
                ['maPhong' => $this->room->id, 'soLuongKhach' => 1],
            ],
        ])->assertStatus(201)->assertJsonPath('data.soTienGiam', 200000);
    }

    public function test_booking_rejects_weekend_promotion_on_weekdays(): void
    {
        $now = Carbon::now();
        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi Cuối Tuần',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 20,
            'ngayBatDau'     => $now->copy()->subDay(),
            'ngayKetThuc'    => $now->copy()->addDays(30),
            'dieuKienApDung' => 'Áp dụng cho kỳ nghỉ cuối tuần (Thứ 6 - Chủ nhật)',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Sanctum::actingAs($this->customerUser);

        // Chọn thứ 2 -> thứ 3 tuần tới (không có đêm cuối tuần nào)
        $nextMonday = $now->copy()->next(Carbon::MONDAY)->setTime(14, 0, 0);
        $nextTuesday = $nextMonday->copy()->addDay()->setTime(12, 0, 0);

        $this->postJson('/api/v1/bookings', [
            'ngayNhanPhong' => $nextMonday->format('Y-m-d H:i:s'),
            'ngayTraPhong'  => $nextTuesday->format('Y-m-d H:i:s'),
            'soLuongKhach'  => 1,
            'maKhuyenMai'   => $promo->id,
            'danhSachPhong' => [
                ['maPhong' => $this->room->id, 'soLuongKhach' => 1],
            ],
        ])->assertStatus(422)->assertJsonValidationErrors(['maKhuyenMai']);
    }
}
