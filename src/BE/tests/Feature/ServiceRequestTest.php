<?php

namespace Tests\Feature;

use App\Events\ServiceRequestedEvent;
use App\Models\Chi_Tiet_Dat_Phong;
use App\Models\Dat_Phong;
use App\Models\Dich_Vu;
use App\Models\Khach_Hang;
use App\Models\Loai_Phong;
use App\Models\Luu_Tru;
use App\Models\Nhan_Vien;
use App\Models\Phong;
use App\Models\Tai_Khoan;
use App\Models\Yeu_Cau_Dich_Vu;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ServiceRequestTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $customerUser1;
    protected Khach_Hang $customerProfile1;

    protected Tai_Khoan $customerUser2;
    protected Khach_Hang $customerProfile2;

    protected Tai_Khoan $receptionistUser;
    protected Nhan_Vien $receptionistProfile;

    protected Tai_Khoan $managerUser;
    protected Nhan_Vien $managerProfile;

    protected Tai_Khoan $housekeeperUser;
    protected Nhan_Vien $housekeeperProfile;

    protected Loai_Phong $roomType;
    protected Phong $room101;
    protected Phong $room102;

    protected Dat_Phong $booking1;
    protected Chi_Tiet_Dat_Phong $bookingDetail1;
    protected Luu_Tru $stay1;

    protected Dat_Phong $booking2;
    protected Chi_Tiet_Dat_Phong $bookingDetail2;
    protected Luu_Tru $stay2;

    protected Dich_Vu $activeService1;
    protected Dich_Vu $activeService2;
    protected Dich_Vu $inactiveService;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Tạo tài khoản và hồ sơ Khách hàng 1
        $this->customerUser1 = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang1',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->customerProfile1 = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser1->id,
            'hoTen'       => 'Nguyễn Văn Khách',
            'cccd'        => '001200000001',
            'email'       => 'khach1@example.com',
            'soDienThoai' => '0901000001',
            'diaChi'      => 'Hà Nội',
        ]);

        // 2. Tạo tài khoản và hồ sơ Khách hàng 2
        $this->customerUser2 = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang2',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->customerProfile2 = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser2->id,
            'hoTen'       => 'Trần Thị Khách',
            'cccd'        => '001200000002',
            'email'       => 'khach2@example.com',
            'soDienThoai' => '0901000002',
            'diaChi'      => 'Đà Nẵng',
        ]);

        // 3. Tạo tài khoản và hồ sơ Lễ tân
        $this->receptionistUser = Tai_Khoan::create([
            'tenDangNhap' => 'letan1',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->receptionistProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionistUser->id,
            'hoTen'       => 'Lê Lễ Tân',
            'ngaySinh'    => '1995-05-15',
            'cccd'        => '001200000003',
            'soDienThoai' => '0901000003',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm việc',
        ]);

        // 4. Tạo tài khoản và hồ sơ Quản lý
        $this->managerUser = Tai_Khoan::create([
            'tenDangNhap' => 'quanly1',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->managerProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->managerUser->id,
            'hoTen'       => 'Hoàng Quản Lý',
            'ngaySinh'    => '1988-08-18',
            'cccd'        => '001200000004',
            'soDienThoai' => '0901000004',
            'chucVu'      => 'Quản lý',
            'trangThai'   => 'Đang làm việc',
        ]);

        // 5. Tạo tài khoản Buồng phòng (vai trò không có quyền tạo dịch vụ)
        $this->housekeeperUser = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong1',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->housekeeperProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeperUser->id,
            'hoTen'       => 'Phạm Buồng Phòng',
            'ngaySinh'    => '1992-02-20',
            'cccd'        => '001200000005',
            'soDienThoai' => '0901000005',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm việc',
        ]);

        // 6. Tạo loại phòng & phòng vật lý
        $this->roomType = Loai_Phong::create([
            'tenLoai'      => 'Deluxe Ocean View',
            'moTa'         => 'Phòng view biển',
            'giaTieuChuan' => 1500000,
            'sucChuaToiDa' => 2,
            'trangThai'    => 'Kinh doanh',
        ]);

        $this->room101 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P101',
            'tang'        => 1,
            'trangThai'   => 'Có khách',
        ]);

        $this->room102 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P102',
            'tang'        => 1,
            'trangThai'   => 'Có khách',
        ]);

        // 7. Tạo đặt phòng và lưu trú cho Khách hàng 1 (Đang ở)
        $this->booking1 = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile1->id,
            'maNhanVien'    => $this->receptionistProfile->id,
            'ngayDat'       => Carbon::now()->subDays(2),
            'ngayNhanPhong' => Carbon::now()->subDays(1),
            'ngayTraPhong'  => Carbon::now()->addDays(2),
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đang lưu trú',
        ]);

        $this->bookingDetail1 = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->booking1->id,
            'maPhong'        => $this->room101->id,
            'giaPhongApDung' => 1500000,
            'soLuongKhach'   => 2,
        ]);

        $this->stay1 = Luu_Tru::create([
            'maChiTiet'    => $this->bookingDetail1->id,
            'thoiGianNhan' => Carbon::now()->subDays(1),
            'thoiGianTra'  => Carbon::now()->addDays(2),
            'trangThai'    => 'Đang ở',
        ]);

        // 8. Tạo đặt phòng và lưu trú cho Khách hàng 2 (Đang ở)
        $this->booking2 = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile2->id,
            'maNhanVien'    => $this->receptionistProfile->id,
            'ngayDat'       => Carbon::now()->subDays(2),
            'ngayNhanPhong' => Carbon::now()->subDays(1),
            'ngayTraPhong'  => Carbon::now()->addDays(2),
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đang lưu trú',
        ]);

        $this->bookingDetail2 = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->booking2->id,
            'maPhong'        => $this->room102->id,
            'giaPhongApDung' => 1500000,
            'soLuongKhach'   => 2,
        ]);

        $this->stay2 = Luu_Tru::create([
            'maChiTiet'    => $this->bookingDetail2->id,
            'thoiGianNhan' => Carbon::now()->subDays(1),
            'thoiGianTra'  => Carbon::now()->addDays(2),
            'trangThai'    => 'Đang ở',
        ]);

        // 9. Tạo danh mục dịch vụ mẫu
        $this->activeService1 = Dich_Vu::create([
            'tenDichVu' => 'Giặt ủi quần áo',
            'moTa'      => 'Dịch vụ giặt ủi lấy liền trong ngày',
            'donGia'    => 50000,
            'trangThai' => 'Hoạt động',
        ]);

        $this->activeService2 = Dich_Vu::create([
            'tenDichVu' => 'Bữa sáng tại phòng',
            'moTa'      => 'Set điểm tâm kiểu Á phục vụ tận phòng',
            'donGia'    => 120000,
            'trangThai' => 'Đang hoạt động',
        ]);

        $this->inactiveService = Dich_Vu::create([
            'tenDichVu' => 'Dịch vụ Massage Sauna',
            'moTa'      => 'Dịch vụ chăm sóc sức khỏe',
            'donGia'    => 350000,
            'trangThai' => 'Ngừng cung cấp',
        ]);
    }

    /**
     * Kịch bản 1: Chưa đăng nhập không thể truy cập endpoint dịch vụ (401).
     */
    public function test_unauthenticated_user_cannot_access_service_endpoints(): void
    {
        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 2,
        ]);

        $response->assertStatus(401);

        $getServices = $this->getJson('/api/v1/services');
        $getServices->assertStatus(401);
    }

    /**
     * Kịch bản 2: Vai trò không được phép (Buồng phòng) nhận 403 khi gửi yêu cầu dịch vụ.
     */
    public function test_unauthorized_role_cannot_create_service_request(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);
    }

    /**
     * Kịch bản 3: Khách hàng gửi yêu cầu dịch vụ hợp lệ thành công (201 Created).
     */
    public function test_customer_can_create_service_request_successfully(): void
    {
        Event::fake([ServiceRequestedEvent::class]);
        Sanctum::actingAs($this->customerUser1);

        $payload = [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 2,
            'ghiChu'   => 'Giặt ủi gấp',
        ];

        $response = $this->postJson('/api/v1/service-requests', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'message' => 'Gửi yêu cầu dịch vụ thành công.',
                'data'    => [
                    'maLuuTru'      => $this->stay1->id,
                    'maDichVu'      => $this->activeService1->id,
                    'soLuong'       => 2,
                    'donGiaApDung'  => 50000,
                    'trangThai'     => 'Chờ xử lý',
                    'ghiChu'        => 'Giặt ủi gấp',
                ],
            ]);

        $this->assertDatabaseHas('yeu_cau_dich_vu', [
            'maLuuTru'     => $this->stay1->id,
            'maDichVu'     => $this->activeService1->id,
            'soLuong'      => 2,
            'donGiaApDung' => 50000,
            'trangThai'    => 'Chờ xử lý',
            'ghiChu'       => 'Giặt ủi gấp',
        ]);

        Event::assertDispatched(ServiceRequestedEvent::class, function ($event) {
            return $event->yeuCauDichVu->maLuuTru === $this->stay1->id
                && $event->yeuCauDichVu->soLuong === 2
                && $event->yeuCauDichVu->donGiaApDung === 50000;
        });
    }

    /**
     * Kịch bản 4: Lễ tân hoặc Quản lý có thể tạo yêu cầu dịch vụ thay mặt khách (201).
     */
    public function test_receptionist_and_manager_can_create_service_request(): void
    {
        Event::fake([ServiceRequestedEvent::class]);

        // 1. Lễ tân tạo
        Sanctum::actingAs($this->receptionistUser);
        $resRec = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService2->id,
            'soLuong'  => 1,
            'ghiChu'   => 'Mang lên phòng 101',
        ]);
        $resRec->assertStatus(201);

        // 2. Quản lý tạo
        Sanctum::actingAs($this->managerUser);
        $resMgr = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay2->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 3,
        ]);
        $resMgr->assertStatus(201);
    }

    /**
     * Kịch bản 5: Khách hàng không thể tạo yêu cầu cho đợt lưu trú của khách khác (403).
     */
    public function test_customer_cannot_create_service_request_for_another_customer_stay(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Khách 1 gửi maLuuTru của Khách 2
        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay2->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
                'message' => 'Bạn không có quyền gửi yêu cầu dịch vụ cho đợt lưu trú này.',
            ]);

        $this->assertDatabaseMissing('yeu_cau_dich_Vu', [
            'maLuuTru' => $this->stay2->id,
        ]);
    }

    /**
     * Kịch bản 6: Validation lỗi 422 khi thiếu trường bắt buộc.
     */
    public function test_validation_fails_when_required_fields_are_missing(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->postJson('/api/v1/service-requests', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['maLuuTru', 'maDichVu', 'soLuong']);
    }

    /**
     * Kịch bản 7: Validation lỗi 422 khi số lượng <= 0 hoặc sai kiểu dữ liệu.
     */
    public function test_validation_fails_when_quantity_is_invalid(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Số lượng = 0
        $resZero = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 0,
        ]);
        $resZero->assertStatus(422)
            ->assertJsonValidationErrors(['soLuong']);

        // Số lượng âm
        $resNegative = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => -5,
        ]);
        $resNegative->assertStatus(422)
            ->assertJsonValidationErrors(['soLuong']);

        // Số lượng là số thực hoặc chuỗi
        $resString = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 'hai',
        ]);
        $resString->assertStatus(422)
            ->assertJsonValidationErrors(['soLuong']);
    }

    /**
     * Kịch bản 8: Validation lỗi 422 khi ghi chú vượt quá 20 ký tự (theo quy định CSDL).
     */
    public function test_validation_fails_when_note_exceeds_20_characters(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // 21 ký tự
        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
            'ghiChu'   => '123456789012345678901',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['ghiChu']);
    }

    /**
     * Kịch bản 9: Ghi chú bỏ trống hoặc null được lưu an toàn thành chuỗi rỗng không gây lỗi NOT NULL CSDL.
     */
    public function test_empty_note_is_normalized_to_empty_string(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
            // không truyền ghiChu
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('yeu_cau_dich_vu', [
            'maLuuTru' => $this->stay1->id,
            'ghiChu'   => '',
        ]);
    }

    /**
     * Kịch bản 10: Trả về lỗi 404 khi lưu trú hoặc dịch vụ không tồn tại.
     */
    public function test_returns_404_when_stay_or_service_not_found(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Lưu trú không tồn tại
        $resStayNotFound = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => 999999,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
        ]);
        $resStayNotFound->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
                'message' => 'Không tìm thấy thông tin đợt lưu trú.',
            ]);

        // Dịch vụ không tồn tại
        $resServiceNotFound = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => 888888,
            'soLuong'  => 1,
        ]);
        $resServiceNotFound->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
                'message' => 'Không tìm thấy dịch vụ được chọn.',
            ]);
    }

    /**
     * Kịch bản 11: Trả về 409 Conflict khi khách đã trả phòng hoặc đợt lưu trú không còn hoạt động.
     */
    public function test_returns_409_when_stay_is_not_active(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Cập nhật lưu trú sang trạng thái 'Đã trả phòng'
        $this->stay1->update(['trangThai' => 'Đã trả phòng']);

        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Đợt lưu trú không còn hoạt động hoặc đã trả phòng.',
            ]);
    }

    /**
     * Kịch bản 12: Trả về 409 Conflict khi dịch vụ đã ngừng cung cấp.
     */
    public function test_returns_409_when_service_is_inactive(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->inactiveService->id,
            'soLuong'  => 1,
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Dịch vụ hiện đang tạm ngừng cung cấp, vui lòng chọn dịch vụ khác.',
            ]);
    }

    /**
     * Kịch bản 13: Client gửi đơn giá hoặc trạng thái giả mạo sẽ bị bỏ qua, đơn giá snapshot chuẩn từ server (BR04.5).
     */
    public function test_client_cannot_spoof_price_or_status(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru'     => $this->stay1->id,
            'maDichVu'     => $this->activeService1->id, // giá thật: 50.000
            'soLuong'      => 2,
            'donGiaApDung' => 1000,                      // Giả mạo 1.000
            'trangThai'    => 'Hoàn thành',              // Giả mạo trạng thái
            'ngayYeuCau'   => '2020-01-01 00:00:00',     // Giả mạo ngày
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'data'    => [
                    'donGiaApDung' => 50000,
                    'trangThai'    => 'Chờ xử lý',
                ],
            ]);

        $record = Yeu_Cau_Dich_Vu::where('maLuuTru', $this->stay1->id)->latest('id')->first();
        $this->assertEquals(50000, $record->donGiaApDung);
        $this->assertEquals('Chờ xử lý', $record->trangThai);
        $this->assertNotEquals('2020-01-01 00:00:00', $record->ngayYeuCau->format('Y-m-d H:i:s'));
    }

    /**
     * Kịch bản 14: Thay đổi giá danh mục dịch vụ sau đó không làm thay đổi đơn giá snapshot lịch sử (BR04.5).
     */
    public function test_updating_service_catalog_price_preserves_historical_request_price(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Tạo yêu cầu với giá 50.000
        $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
        ])->assertStatus(201);

        $requestRecord = Yeu_Cau_Dich_Vu::where('maLuuTru', $this->stay1->id)->first();
        $this->assertEquals(50000, $requestRecord->donGiaApDung);

        // Quản lý tăng giá dịch vụ trong danh mục lên 80.000
        $this->activeService1->update(['donGia' => 80000]);

        // Yêu cầu cũ vẫn giữ nguyên giá 50.000
        $requestRecord->refresh();
        $this->assertEquals(50000, $requestRecord->donGiaApDung);

        // Yêu cầu mới phát sinh sau đó sẽ áp dụng giá mới 80.000
        $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
        ])->assertStatus(201);

        $newRecord = Yeu_Cau_Dich_Vu::where('maLuuTru', $this->stay1->id)->latest('id')->first();
        $this->assertEquals(80000, $newRecord->donGiaApDung);
    }

    /**
     * Kịch bản 15: Khách hàng có thể tra cứu danh sách các phòng/đợt lưu trú đang hoạt động của mình.
     */
    public function test_customer_can_get_their_active_stays(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->getJson('/api/v1/service-requests/active-stays');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $this->stay1->id);
    }

    /**
     * Kịch bản 16: Lễ tân hoặc Quản lý có thể tra cứu toàn bộ các đợt lưu trú đang hoạt động của khách sạn.
     */
    public function test_receptionist_can_get_all_active_stays(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $response = $this->getJson('/api/v1/service-requests/active-stays');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    /**
     * Kịch bản 17: Khách hàng xem danh sách và chi tiết yêu cầu dịch vụ của mình, không xem được của khách khác (403).
     */
    public function test_customer_views_own_service_requests_and_detail(): void
    {
        // Tạo 1 yêu cầu cho khách 1 và 1 yêu cầu cho khách 2
        $req1 = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'     => $this->stay1->id,
            'maDichVu'     => $this->activeService1->id,
            'soLuong'      => 1,
            'donGiaApDung' => 50000,
            'ngayYeuCau'   => Carbon::now(),
            'trangThai'    => 'Chờ xử lý',
            'ghiChu'       => 'Khách 1',
        ]);

        $req2 = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'     => $this->stay2->id,
            'maDichVu'     => $this->activeService2->id,
            'soLuong'      => 2,
            'donGiaApDung' => 120000,
            'ngayYeuCau'   => Carbon::now(),
            'trangThai'    => 'Chờ xử lý',
            'ghiChu'       => 'Khách 2',
        ]);

        Sanctum::actingAs($this->customerUser1);

        // Xem danh sách: chỉ thấy yêu cầu của mình
        $resList = $this->getJson('/api/v1/service-requests');
        $resList->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $req1->id);

        // Xem chi tiết yêu cầu của mình: thành công (200)
        $resShowOwn = $this->getJson("/api/v1/service-requests/{$req1->id}");
        $resShowOwn->assertStatus(200)
            ->assertJsonPath('data.id', $req1->id);

        // Xem chi tiết yêu cầu của khách 2: bị từ chối (403)
        $resShowOther = $this->getJson("/api/v1/service-requests/{$req2->id}");
        $resShowOther->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);
    }

    /**
     * Kịch bản 18: Lễ tân có thể xem danh sách tất cả yêu cầu dịch vụ và lọc theo trạng thái.
     */
    public function test_receptionist_can_filter_service_requests(): void
    {
        Yeu_Cau_Dich_Vu::create([
            'maLuuTru'     => $this->stay1->id,
            'maDichVu'     => $this->activeService1->id,
            'soLuong'      => 1,
            'donGiaApDung' => 50000,
            'ngayYeuCau'   => Carbon::now(),
            'trangThai'    => 'Chờ xử lý',
            'ghiChu'       => '',
        ]);

        Yeu_Cau_Dich_Vu::create([
            'maLuuTru'     => $this->stay2->id,
            'maDichVu'     => $this->activeService2->id,
            'soLuong'      => 1,
            'donGiaApDung' => 120000,
            'ngayYeuCau'   => Carbon::now(),
            'trangThai'    => 'Đã hoàn thành',
            'ghiChu'       => '',
        ]);

        Sanctum::actingAs($this->receptionistUser);

        $resAll = $this->getJson('/api/v1/service-requests');
        $resAll->assertStatus(200)->assertJsonCount(2, 'data');

        $resPending = $this->getJson('/api/v1/service-requests?trangThai=Chờ xử lý');
        $resPending->assertStatus(200)->assertJsonCount(1, 'data');
    }

    /**
     * Kịch bản 19: Lấy danh mục dịch vụ qua endpoint GET /api/v1/services (UC14 / UC17).
     */
    public function test_authenticated_user_can_get_service_catalog(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->getJson('/api/v1/services');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
            ])
            ->assertJsonCount(2, 'data');

        // Lọc theo trạng thái Hoạt động
        $resFiltered = $this->getJson('/api/v1/services?trangThai=Hoạt động');
        $resFiltered->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    /**
     * Kịch bản 20: Database transaction rollback khi có lỗi hệ thống, không tạo bản ghi mồ côi (500).
     */
    public function test_database_transaction_rollbacks_on_failure(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Mô phỏng lỗi CSDL bằng việc bắt sự kiện creating của Model Yeu_Cau_Dich_Vu
        Yeu_Cau_Dich_Vu::saving(function () {
            throw new \Exception('Cố tình kích hoạt lỗi CSDL để kiểm tra transaction rollback.');
        });

        $response = $this->postJson('/api/v1/service-requests', [
            'maLuuTru' => $this->stay1->id,
            'maDichVu' => $this->activeService1->id,
            'soLuong'  => 1,
        ]);

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status'  => 500,
                'message' => 'Không thể tạo yêu cầu dịch vụ do lỗi hệ thống.',
            ]);

        $this->assertDatabaseMissing('yeu_cau_dich_vu', [
            'maLuuTru' => $this->stay1->id,
        ]);
    }
}
