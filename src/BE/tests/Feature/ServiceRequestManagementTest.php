<?php

namespace Tests\Feature;

use App\Events\ServiceStatusUpdatedEvent;
use App\Models\Chi_Tiet_Dat_Phong;
use App\Models\Chi_Tiet_Hoa_Don;
use App\Models\Dat_Phong;
use App\Models\Dich_Vu;
use App\Models\Hoa_Don;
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

class ServiceRequestManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $customerUser;
    protected Khach_Hang $customerProfile;

    protected Tai_Khoan $receptionistUser;
    protected Nhan_Vien $receptionistProfile;

    protected Tai_Khoan $managerUser;
    protected Nhan_Vien $managerProfile;

    protected Tai_Khoan $housekeeperUser;
    protected Nhan_Vien $housekeeperProfile;

    protected Loai_Phong $roomType;
    protected Phong $room101;
    protected Phong $room102;

    protected Dat_Phong $booking;
    protected Chi_Tiet_Dat_Phong $bookingDetail;
    protected Luu_Tru $stay;
    protected Hoa_Don $invoice;

    protected Dich_Vu $serviceLaundry;
    protected Dich_Vu $serviceBreakfast;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Tạo tài khoản và hồ sơ Khách hàng
        $this->customerUser = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->customerProfile = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser->id,
            'hoTen'       => 'Nguyễn Văn Khách',
            'cccd'        => '001200000001',
            'email'       => 'khach@example.com',
            'soDienThoai' => '0901000001',
            'diaChi'      => 'Hà Nội',
        ]);

        // 2. Tạo tài khoản và hồ sơ Lễ tân
        $this->receptionistUser = Tai_Khoan::create([
            'tenDangNhap' => 'letan_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->receptionistProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionistUser->id,
            'hoTen'       => 'Trần Lễ Tân',
            'ngaySinh'    => '1995-05-15',
            'cccd'        => '001200000002',
            'email'       => 'letan@example.com',
            'soDienThoai' => '0902000002',
            'diaChi'      => 'Đà Nẵng',
            'chucVu'      => 'Lễ tân',
            'luong'       => 8000000,
            'ngayVaoLam'  => Carbon::now()->subMonths(6),
            'trangThai'   => 'Đang làm việc',
        ]);

        // 3. Tạo tài khoản và hồ sơ Quản lý
        $this->managerUser = Tai_Khoan::create([
            'tenDangNhap' => 'quanly_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->managerProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->managerUser->id,
            'hoTen'       => 'Lê Quản Lý',
            'ngaySinh'    => '1988-08-18',
            'cccd'        => '001200000003',
            'email'       => 'quanly@example.com',
            'soDienThoai' => '0903000003',
            'diaChi'      => 'Hồ Chí Minh',
            'chucVu'      => 'Quản lý',
            'luong'       => 20000000,
            'ngayVaoLam'  => Carbon::now()->subYears(2),
            'trangThai'   => 'Đang làm việc',
        ]);

        // 4. Tạo tài khoản và hồ sơ Buồng phòng
        $this->housekeeperUser = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->housekeeperProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeperUser->id,
            'hoTen'       => 'Phạm Buồng Phòng',
            'ngaySinh'    => '1992-02-20',
            'cccd'        => '001200000004',
            'email'       => 'buongphong@example.com',
            'soDienThoai' => '0904000004',
            'diaChi'      => 'Hải Phòng',
            'chucVu'      => 'Buồng phòng',
            'luong'       => 7000000,
            'ngayVaoLam'  => Carbon::now()->subMonths(3),
            'trangThai'   => 'Đang làm việc',
        ]);

        // 5. Tạo loại phòng và phòng mẫu
        $this->roomType = Loai_Phong::create([
            'tenLoai'        => 'Deluxe Ocean View',
            'moTa'           => 'Phòng Deluxe hướng biển cao cấp',
            'giaTieuChuan'   => 1200000,
            'sucChuaToiDa'   => 2,
            'soGiuong'       => 1,
            'trangThai'      => 'Đang hoạt động',
        ]);

        $this->room101 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'soPhong'     => '101',
            'tenPhong'    => 'Phòng Deluxe 101',
            'tang'        => 1,
            'trangThai'   => 'Có khách',
        ]);

        $this->room102 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'soPhong'     => '102',
            'tenPhong'    => 'Phòng Deluxe 102',
            'tang'        => 1,
            'trangThai'   => 'Có khách',
        ]);

        // 6. Tạo đặt phòng và lưu trú đang hoạt động
        $this->booking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'maNhanVien'    => $this->receptionistProfile->id,
            'ngayDat'       => Carbon::now()->subDays(2),
            'ngayNhanPhong' => Carbon::now()->subDays(1),
            'ngayTraPhong'  => Carbon::now()->addDays(2),
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đang lưu trú',
        ]);

        $this->bookingDetail = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->booking->id,
            'maPhong'        => $this->room101->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);

        $this->stay = Luu_Tru::create([
            'maChiTiet'    => $this->bookingDetail->id,
            'thoiGianNhan' => Carbon::now()->subDays(1),
            'thoiGianTra'  => Carbon::now()->addDays(2),
            'trangThai'    => 'Đang ở',
        ]);

        // 7. Tạo hóa đơn cho đợt lưu trú (Tổng tiền ban đầu = 2.400.000đ tiền phòng)
        $this->invoice = Hoa_Don::create([
            'maLuuTru'  => $this->stay->id,
            'ngayLap'   => Carbon::now()->subDays(1),
            'tongTien'  => 2400000,
            'trangThai' => 'Chờ thanh toán',
        ]);

        // 8. Tạo dịch vụ mẫu
        $this->serviceLaundry = Dich_Vu::create([
            'tenDichVu' => 'Giặt ủi cao cấp',
            'moTa'      => 'Giặt ủi quần áo lấy ngay trong 4 tiếng',
            'donGia'    => 50000,
            'trangThai' => 'Đang hoạt động',
        ]);

        $this->serviceBreakfast = Dich_Vu::create([
            'tenDichVu' => 'Bữa sáng tại phòng',
            'moTa'      => 'Phục vụ bữa sáng tận phòng',
            'donGia'    => 150000,
            'trangThai' => 'Đang hoạt động',
        ]);
    }

    /**
     * Kịch bản 1: Chưa đăng nhập nhận 401 khi cập nhật trạng thái yêu cầu dịch vụ.
     */
    public function test_unauthenticated_user_cannot_update_service_request_status(): void
    {
        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => '',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã xác nhận',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Kịch bản 2: Vai trò không đủ quyền (Khách hàng, Buồng phòng) nhận 403 Forbidden.
     */
    public function test_unauthorized_roles_cannot_update_service_request_status(): void
    {
        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => '',
        ]);

        // Thử với Khách hàng
        Sanctum::actingAs($this->customerUser);
        $responseCustomer = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã xác nhận',
        ]);
        $responseCustomer->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);

        // Thử với Buồng phòng
        Sanctum::actingAs($this->housekeeperUser);
        $responseHousekeeper = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã xác nhận',
        ]);
        $responseHousekeeper->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);
    }

    /**
     * Kịch bản 3: Lỗi Validation (422) khi thiếu trạng thái hoặc truyền trạng thái ngoài danh sách canonical.
     */
    public function test_validation_fails_when_status_is_missing_or_invalid(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => '',
        ]);

        // Thiếu trạng thái
        $resMissing = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", []);
        $resMissing->assertStatus(422)
            ->assertJsonValidationErrors(['trangThai']);

        // Trạng thái ngoài danh sách canonical
        $resInvalid = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Hoàn thành legacy',
        ]);
        $resInvalid->assertStatus(422)
            ->assertJsonValidationErrors(['trangThai']);
    }

    /**
     * Kịch bản 4: Cập nhật yêu cầu không tồn tại trả về 404 Not Found.
     */
    public function test_update_status_returns_404_when_request_not_found(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $response = $this->putJson('/api/v1/service-requests/999999/status', [
            'trangThai' => 'Đã xác nhận',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
            ]);
    }

    /**
     * Kịch bản 5: Lễ tân xác nhận yêu cầu từ 'Chờ xử lý' sang 'Đã xác nhận' (200 OK, phát event).
     */
    public function test_receptionist_can_confirm_pending_request_and_fires_event(): void
    {
        Event::fake([ServiceStatusUpdatedEvent::class]);
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => 'Giao gấp',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã xác nhận',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'           => $yeuCau->id,
                    'trangThai'    => 'Đã xác nhận',
                    'daCongHoaDon' => false,
                    'thanhTien'    => 100000,
                ],
            ]);

        $this->assertDatabaseHas('yeu_cau_dich_vu', [
            'id'        => $yeuCau->id,
            'trangThai' => 'Đã xác nhận',
        ]);

        // Đảm bảo không tạo dòng chi tiết hóa đơn
        $this->assertDatabaseMissing('chi_tiet_hoa_don', [
            'maHoaDon' => $this->invoice->id,
        ]);

        Event::assertDispatched(ServiceStatusUpdatedEvent::class, function ($event) use ($yeuCau) {
            return $event->yeuCauDichVu->id === $yeuCau->id
                && $event->trangThaiCu === 'Chờ xử lý'
                && $event->yeuCauDichVu->trangThai === 'Đã xác nhận';
        });
    }

    /**
     * Kịch bản 6: Quản lý chuyển yêu cầu từ 'Đã xác nhận' sang 'Đang xử lý' (200 OK).
     */
    public function test_manager_can_start_processing_confirmed_request(): void
    {
        Event::fake([ServiceStatusUpdatedEvent::class]);
        Sanctum::actingAs($this->managerUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceBreakfast->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 150000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đã xác nhận',
            'ghiChu'        => '',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đang xử lý',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'           => $yeuCau->id,
                    'trangThai'    => 'Đang xử lý',
                    'daCongHoaDon' => false,
                    'thanhTien'    => 150000,
                ],
            ]);

        $this->assertDatabaseHas('yeu_cau_dich_vu', [
            'id'        => $yeuCau->id,
            'trangThai' => 'Đang xử lý',
        ]);
    }

    /**
     * Kịch bản 7: Từ chối hoặc Hủy yêu cầu dịch vụ không cộng chi tiết hóa đơn và không tăng tổng tiền.
     */
    public function test_reject_or_cancel_request_does_not_charge_invoice(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => '',
        ]);

        $initialTotal = $this->invoice->tongTien;

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Từ chối',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'           => $yeuCau->id,
                    'trangThai'    => 'Từ chối',
                    'daCongHoaDon' => false,
                ],
            ]);

        $this->invoice->refresh();
        $this->assertEquals($initialTotal, $this->invoice->tongTien);

        $this->assertDatabaseMissing('chi_tiet_hoa_don', [
            'maHoaDon' => $this->invoice->id,
        ]);
    }

    /**
     * Kịch bản 8: Chuyển trực tiếp từ 'Chờ xử lý' sang 'Đã hoàn thành' bị từ chối 409 Conflict.
     */
    public function test_invalid_direct_transition_from_pending_to_completed_returns_409(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => '',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);

        $this->assertDatabaseHas('yeu_cau_dich_vu', [
            'id'        => $yeuCau->id,
            'trangThai' => 'Chờ xử lý',
        ]);
    }

    /**
     * Kịch bản 9: Trạng thái cuối ('Đã hoàn thành', 'Từ chối', 'Đã hủy') không thể chuyển đổi tiếp (409 Conflict).
     */
    public function test_invalid_transition_from_final_states_returns_409(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $yeuCauCompleted = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đã hoàn thành',
            'ghiChu'        => '',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCauCompleted->id}/status", [
            'trangThai' => 'Đang xử lý',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);
    }

    /**
     * Kịch bản 10: Hoàn thành yêu cầu ('Đang xử lý' -> 'Đã hoàn thành') tạo đúng một dòng chi tiết hóa đơn và tăng tổng tiền.
     */
    public function test_completing_request_creates_invoice_detail_and_updates_total(): void
    {
        Event::fake([ServiceStatusUpdatedEvent::class]);
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 3,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        $initialTotal = $this->invoice->tongTien; // 2.400.000
        $expectedCharge = 3 * 50000;              // 150.000

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Cập nhật trạng thái yêu cầu dịch vụ thành công.',
                'data'    => [
                    'id'           => $yeuCau->id,
                    'trangThai'    => 'Đã hoàn thành',
                    'daCongHoaDon' => true,
                    'thanhTien'    => $expectedCharge,
                ],
            ]);

        // Kiểm tra cơ sở dữ liệu
        $this->assertDatabaseHas('yeu_cau_dich_Vu', [
            'id'        => $yeuCau->id,
            'trangThai' => 'Đã hoàn thành',
        ]);

        $this->assertDatabaseHas('chi_tiet_hoa_don', [
            'maHoaDon'  => $this->invoice->id,
            'soLuong'   => 3,
            'donGia'    => 50000,
            'thanhTien' => $expectedCharge,
        ]);

        $this->invoice->refresh();
        $this->assertEquals($initialTotal + $expectedCharge, $this->invoice->tongTien);
    }

    /**
     * Kịch bản 11: Bảo toàn đơn giá lịch sử snapshot khi giá danh mục dịch vụ đã thay đổi (BR04.5 / BR01.8).
     */
    public function test_historical_price_snapshot_is_preserved_when_service_catalog_price_changed(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        // Tạo yêu cầu với giá snapshot cũ: 50.000đ
        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now()->subDays(1),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        // Sau đó danh mục dịch vụ tăng giá lên 120.000đ
        $this->serviceLaundry->update(['donGia' => 120000]);

        $initialTotal = $this->invoice->tongTien;

        // Lễ tân hoàn thành yêu cầu
        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(200);

        // Hóa đơn phải cộng theo snapshot 50.000đ * 2 = 100.000đ, KHÔNG phải 120.000đ * 2
        $this->assertDatabaseHas('chi_tiet_hoa_don', [
            'maHoaDon'  => $this->invoice->id,
            'soLuong'   => 2,
            'donGia'    => 50000,
            'thanhTien' => 100000,
        ]);

        $this->invoice->refresh();
        $this->assertEquals($initialTotal + 100000, $this->invoice->tongTien);
    }

    /**
     * Kịch bản 12: Đợt lưu trú đã trả phòng / không còn hoạt động thì không thể hoàn thành yêu cầu (409 Conflict).
     */
    public function test_completing_request_fails_with_409_if_stay_is_not_active(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $this->stay->update(['trangThai' => 'Đã trả phòng']);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);
    }

    /**
     * Kịch bản 13: Hóa đơn đã thanh toán thì không thể hoàn thành và cộng phí dịch vụ (409 Conflict).
     */
    public function test_completing_request_fails_with_409_if_invoice_is_already_paid(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $this->invoice->update(['trangThai' => 'Đã thanh toán']);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);
    }

    /**
     * Kịch bản 14: Đợt lưu trú chưa có hóa đơn thì không thể hoàn thành yêu cầu (409 Conflict).
     */
    public function test_completing_request_fails_with_409_if_invoice_does_not_exist(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        // Xóa hóa đơn mẫu
        $this->invoice->delete();

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);
    }

    /**
     * Kịch bản 15: Kiểm tra tính Idempotent chống cộng trùng charge khi dòng chi tiết đã tồn tại.
     */
    public function test_completing_request_is_idempotent_and_prevents_duplicate_charge(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        // Tạo trước dòng chi tiết hóa đơn cho yêu cầu này
        Chi_Tiet_Hoa_Don::create([
            'maHoaDon'  => $this->invoice->id,
            'noiDung'   => "Dịch vụ: Giặt ủi cao cấp (YC#{$yeuCau->id})",
            'soLuong'   => 1,
            'donGia'    => 50000,
            'thanhTien' => 50000,
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);

        // Đảm bảo không tạo thêm dòng thứ 2
        $count = Chi_Tiet_Hoa_Don::where('maHoaDon', $this->invoice->id)
            ->where('noiDung', 'like', "%(YC#{$yeuCau->id})%")
            ->count();
        $this->assertEquals(1, $count);
    }

    /**
     * Kịch bản 16: Lễ tân có thể tra cứu và lọc yêu cầu dịch vụ (theo trạng thái, dịch vụ, ngày, từ khóa).
     */
    public function test_receptionist_can_filter_and_search_service_requests(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        // Tạo 3 yêu cầu với các trạng thái và dịch vụ khác nhau
        $yc1 = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now()->subDays(2),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => '',
        ]);

        $yc2 = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceBreakfast->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 150000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        // Lọc theo trạng thái 'Chờ xử lý'
        $resFilterStatus = $this->getJson('/api/v1/service-requests?trangThai=Chờ xử lý');
        $resFilterStatus->assertStatus(200);
        $this->assertCount(1, $resFilterStatus->json('data'));
        $this->assertEquals($yc1->id, $resFilterStatus->json('data.0.id'));

        // Lọc theo mã dịch vụ Breakfast
        $resFilterService = $this->getJson("/api/v1/service-requests?maDichVu={$this->serviceBreakfast->id}");
        $resFilterService->assertStatus(200);
        $this->assertCount(1, $resFilterService->json('data'));
        $this->assertEquals($yc2->id, $resFilterService->json('data.0.id'));

        // Tìm kiếm theo từ khóa 'Giặt ủi'
        $resSearch = $this->getJson('/api/v1/service-requests?tuKhoa=Giặt ủi');
        $resSearch->assertStatus(200);
        $this->assertCount(1, $resSearch->json('data'));
        $this->assertEquals($yc1->id, $resSearch->json('data.0.id'));
    }

    /**
     * Kịch bản 17: Phân trang danh sách yêu cầu dịch vụ khi có query param page hoặc per_page.
     */
    public function test_pagination_works_for_service_requests(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        // Tạo 5 yêu cầu
        for ($i = 0; $i < 5; $i++) {
            Yeu_Cau_Dich_Vu::create([
                'maLuuTru'      => $this->stay->id,
                'maDichVu'      => $this->serviceLaundry->id,
                'soLuong'       => 1,
                'donGiaApDung'  => 50000,
                'ngayYeuCau'    => Carbon::now(),
                'trangThai'     => 'Chờ xử lý',
                'ghiChu'        => '',
            ]);
        }

        $response = $this->getJson('/api/v1/service-requests?page=1&per_page=2');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'status',
                'message',
                'data' => [
                    'current_page',
                    'data',
                    'total',
                    'per_page',
                ],
            ]);

        $this->assertEquals(2, count($response->json('data.data')));
        $this->assertEquals(5, $response->json('data.total'));
    }

    /**
     * Kịch bản 18: Lễ tân và Quản lý xem được chi tiết yêu cầu dịch vụ kèm phòng, khách và tạm tính thành tiền.
     */
    public function test_receptionist_and_manager_can_view_service_request_detail(): void
    {
        Sanctum::actingAs($this->managerUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceBreakfast->id,
            'soLuong'       => 2,
            'donGiaApDung'  => 150000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => 'Giao lúc 7h',
        ]);

        $response = $this->getJson("/api/v1/service-requests/{$yeuCau->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'           => $yeuCau->id,
                    'soLuong'      => 2,
                    'donGiaApDung' => 150000,
                    'thanhTien'    => 300000,
                    'ghiChu'       => 'Giao lúc 7h',
                ],
            ]);

        $this->assertNotNull($response->json('data.dich_vu') ?? $response->json('data.dichVu'));
        $this->assertNotNull($response->json('data.luu_tru') ?? $response->json('data.luuTru'));
    }

    /**
     * Kịch bản 19: Payload gửi lên không thể sửa đè các trường bất biến (soLuong, donGiaApDung, maLuuTru).
     */
    public function test_client_cannot_modify_protected_fields_during_status_update(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Chờ xử lý',
            'ghiChu'        => 'Gốc',
        ]);

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai'     => 'Đã xác nhận',
            'soLuong'       => 99,
            'donGiaApDung'  => 10,
            'maLuuTru'      => 9999,
        ]);

        $response->assertStatus(200);

        $yeuCau->refresh();
        $this->assertEquals(1, $yeuCau->soLuong);
        $this->assertEquals(50000, $yeuCau->donGiaApDung);
        $this->assertEquals($this->stay->id, $yeuCau->maLuuTru);
    }

    /**
     * Kịch bản 20: Rollback Database Transaction khi có sự cố hệ thống trong quá trình cập nhật trạng thái.
     */
    public function test_database_transaction_rollbacks_on_failure(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $yeuCau = Yeu_Cau_Dich_Vu::create([
            'maLuuTru'      => $this->stay->id,
            'maDichVu'      => $this->serviceLaundry->id,
            'soLuong'       => 1,
            'donGiaApDung'  => 50000,
            'ngayYeuCau'    => Carbon::now(),
            'trangThai'     => 'Đang xử lý',
            'ghiChu'        => '',
        ]);

        // Giả lập lỗi khi lưu chi tiết hóa đơn bằng cách can thiệp event saving
        Chi_Tiet_Hoa_Don::saving(function () {
            throw new \Exception('Cố tình giả lập lỗi Database trong Transaction!');
        });

        $response = $this->putJson("/api/v1/service-requests/{$yeuCau->id}/status", [
            'trangThai' => 'Đã hoàn thành',
        ]);

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status'  => 500,
                'message' => 'Không thể cập nhật trạng thái yêu cầu dịch vụ do lỗi hệ thống.',
            ]);

        // Kiểm tra yêu cầu vẫn giữ nguyên trạng thái cũ 'Đang xử lý'
        $yeuCau->refresh();
        $this->assertEquals('Đang xử lý', $yeuCau->trangThai);

        // Không có dòng chi tiết mồ côi
        $this->assertDatabaseMissing('chi_tiet_hoa_don', [
            'maHoaDon' => $this->invoice->id,
        ]);
    }
}
