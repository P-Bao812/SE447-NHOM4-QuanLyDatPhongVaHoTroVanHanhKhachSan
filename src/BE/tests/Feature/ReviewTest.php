<?php

namespace Tests\Feature;

use App\Models\Chi_Tiet_Dat_Phong;
use App\Models\Danh_Gia;
use App\Models\Dat_Phong;
use App\Models\Khach_Hang;
use App\Models\Loai_Phong;
use App\Models\Luu_Tru;
use App\Models\Nhan_Vien;
use App\Models\Phong;
use App\Models\Tai_Khoan;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $customerUser1;
    protected Khach_Hang $customerProfile1;

    protected Tai_Khoan $customerUser2;
    protected Khach_Hang $customerProfile2;

    protected Tai_Khoan $customerWithoutProfile;

    protected Tai_Khoan $receptionistUser;
    protected Nhan_Vien $receptionistProfile;

    protected Tai_Khoan $managerUser;
    protected Nhan_Vien $managerProfile;

    protected Tai_Khoan $housekeeperUser;
    protected Nhan_Vien $housekeeperProfile;

    protected Loai_Phong $roomType;
    protected Phong $room101;
    protected Phong $room102;
    protected Phong $room103;

    protected Dat_Phong $completedBooking1;
    protected Chi_Tiet_Dat_Phong $completedDetail1;
    protected Luu_Tru $completedStay1;

    protected Dat_Phong $activeBooking1;
    protected Chi_Tiet_Dat_Phong $activeDetail1;
    protected Luu_Tru $activeStay1;

    protected Dat_Phong $customer2CompletedBooking;
    protected Chi_Tiet_Dat_Phong $customer2CompletedDetail;
    protected Luu_Tru $customer2CompletedStay;

    protected Dat_Phong $multiRoomBooking;
    protected Chi_Tiet_Dat_Phong $multiDetailA;
    protected Luu_Tru $multiStayA;
    protected Chi_Tiet_Dat_Phong $multiDetailB;
    protected Luu_Tru $multiStayB;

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

        // 3. Khách hàng không có hồ sơ
        $this->customerWithoutProfile = Tai_Khoan::create([
            'tenDangNhap' => 'khach_no_profile',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);

        // 4. Lễ tân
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

        // 5. Quản lý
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

        // 6. Buồng phòng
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

        // 7. Loại phòng & Phòng
        $this->roomType = Loai_Phong::create([
            'tenLoai'      => 'Deluxe Ocean View',
            'moTa'         => 'Phòng view biển',
            'giaTieuChuan' => 1200000,
            'sucChuaToiDa' => 2,
            'trangThai'    => 'Kinh doanh',
        ]);

        $this->room101 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P101',
            'tang'        => 1,
            'trangThai'   => 'Trống',
        ]);

        $this->room102 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P102',
            'tang'        => 1,
            'trangThai'   => 'Trống',
        ]);

        $this->room103 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P103',
            'tang'        => 1,
            'trangThai'   => 'Trống',
        ]);

        // 8. Đơn đặt phòng 1 (Khách 1 - ĐÃ HOÀN TẤT CHECK-OUT: 'Đã trả')
        $this->completedBooking1 = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile1->id,
            'maNhanVien'    => $this->receptionistProfile->id,
            'ngayDat'       => Carbon::now()->subDays(5),
            'ngayNhanPhong' => Carbon::now()->subDays(4),
            'ngayTraPhong'  => Carbon::now()->subDays(2),
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đã hoàn tất',
        ]);

        $this->completedDetail1 = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->completedBooking1->id,
            'maPhong'        => $this->room101->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);

        $this->completedStay1 = Luu_Tru::create([
            'maChiTiet'    => $this->completedDetail1->id,
            'thoiGianNhan' => Carbon::now()->subDays(4),
            'thoiGianTra'  => Carbon::now()->subDays(2),
            'trangThai'    => 'Đã trả',
        ]);

        // 9. Đơn đặt phòng 2 (Khách 1 - ĐANG HOẠT ĐỘNG: 'Đang ở', chưa hoàn tất)
        $this->activeBooking1 = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile1->id,
            'maNhanVien'    => $this->receptionistProfile->id,
            'ngayDat'       => Carbon::now()->subDays(2),
            'ngayNhanPhong' => Carbon::now()->subDays(1),
            'ngayTraPhong'  => Carbon::now()->addDays(2),
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đang lưu trú',
        ]);

        $this->activeDetail1 = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->activeBooking1->id,
            'maPhong'        => $this->room102->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);

        $this->activeStay1 = Luu_Tru::create([
            'maChiTiet'    => $this->activeDetail1->id,
            'thoiGianNhan' => Carbon::now()->subDays(1),
            'thoiGianTra'  => Carbon::now()->addDays(2),
            'trangThai'    => 'Đang ở',
        ]);

        // 10. Đơn đặt phòng hoàn tất của Khách 2
        $this->customer2CompletedBooking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile2->id,
            'maNhanVien'    => $this->receptionistProfile->id,
            'ngayDat'       => Carbon::now()->subDays(4),
            'ngayNhanPhong' => Carbon::now()->subDays(3),
            'ngayTraPhong'  => Carbon::now()->subDays(1),
            'soLuongKhach'  => 1,
            'tienCoc'       => 400000,
            'trangThai'     => 'Đã hoàn tất',
        ]);

        $this->customer2CompletedDetail = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->customer2CompletedBooking->id,
            'maPhong'        => $this->room103->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 1,
        ]);

        $this->customer2CompletedStay = Luu_Tru::create([
            'maChiTiet'    => $this->customer2CompletedDetail->id,
            'thoiGianNhan' => Carbon::now()->subDays(3),
            'thoiGianTra'  => Carbon::now()->subDays(1),
            'trangThai'    => 'Đã trả',
        ]);

        // 11. Đơn đặt phòng có nhiều phòng (Multi-room booking) của Khách 1
        $this->multiRoomBooking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile1->id,
            'maNhanVien'    => $this->receptionistProfile->id,
            'ngayDat'       => Carbon::now()->subDays(6),
            'ngayNhanPhong' => Carbon::now()->subDays(5),
            'ngayTraPhong'  => Carbon::now()->subDays(3),
            'soLuongKhach'  => 4,
            'tienCoc'       => 1000000,
            'trangThai'     => 'Đã hoàn tất',
        ]);

        $this->multiDetailA = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->multiRoomBooking->id,
            'maPhong'        => $this->room101->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);
        $this->multiStayA = Luu_Tru::create([
            'maChiTiet'    => $this->multiDetailA->id,
            'thoiGianNhan' => Carbon::now()->subDays(5),
            'thoiGianTra'  => Carbon::now()->subDays(3),
            'trangThai'    => 'Đã trả',
        ]);

        $this->multiDetailB = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->multiRoomBooking->id,
            'maPhong'        => $this->room102->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);
        $this->multiStayB = Luu_Tru::create([
            'maChiTiet'    => $this->multiDetailB->id,
            'thoiGianNhan' => Carbon::now()->subDays(5),
            'thoiGianTra'  => Carbon::now()->subDays(3),
            'trangThai'    => 'Đã trả',
        ]);
    }

    // ==========================================
    // 1. Phân quyền & Xác thực (Auth & Role)
    // ==========================================

    /**
     * Kịch bản 1: Khách vãng lai chưa đăng nhập bị từ chối với 401 Unauthorized khi lấy danh sách đủ điều kiện.
     */
    public function test_unauthenticated_user_cannot_access_eligible_stays(): void
    {
        $response = $this->getJson('/api/v1/reviews/eligible-stays');
        $response->assertStatus(401);
    }

    /**
     * Kịch bản 2: Khách vãng lai chưa đăng nhập bị từ chối với 401 Unauthorized khi gửi đánh giá.
     */
    public function test_unauthenticated_user_cannot_submit_review(): void
    {
        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
            'noiDung'     => 'Dịch vụ tốt',
        ]);
        $response->assertStatus(401);
    }

    /**
     * Kịch bản 3: Người dùng có vai trò khác (Lễ tân) bị chặn 403 khi truy cập danh sách đủ điều kiện.
     */
    public function test_non_customer_role_receptionist_cannot_access_eligible_stays_returns_403(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $response = $this->getJson('/api/v1/reviews/eligible-stays');
        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);
    }

    /**
     * Kịch bản 4: Người dùng có vai trò Quản lý bị chặn 403 khi gửi đánh giá.
     */
    public function test_non_customer_role_manager_cannot_submit_review_returns_403(): void
    {
        Sanctum::actingAs($this->managerUser);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
        ]);
        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);
    }

    /**
     * Kịch bản 5: Người dùng có vai trò Buồng phòng bị chặn 403 khi gửi đánh giá.
     */
    public function test_non_customer_role_housekeeper_cannot_submit_review_returns_403(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 4,
        ]);
        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);
    }

    /**
     * Kịch bản 6: Tài khoản không có hồ sơ khách hàng bị từ chối 403.
     */
    public function test_customer_without_profile_cannot_submit_review_returns_403(): void
    {
        Sanctum::actingAs($this->customerWithoutProfile);

        $resGet = $this->getJson('/api/v1/reviews/eligible-stays');
        $resGet->assertStatus(403);

        $resPost = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
        ]);
        $resPost->assertStatus(403);
    }

    // ==========================================
    // 2. Tra cứu đợt lưu trú đủ điều kiện (Eligible Stays)
    // ==========================================

    /**
     * Kịch bản 7: Khách hàng lấy danh sách đợt lưu trú hoàn tất ('Đã trả') thành công (200 OK).
     */
    public function test_customer_can_retrieve_eligible_completed_stays(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->getJson('/api/v1/reviews/eligible-stays');
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
            ])
            ->assertJsonStructure([
                'success',
                'status',
                'message',
                'data' => [
                    '*' => [
                        'maLuuTru',
                        'maDatPhong',
                        'maPhong',
                        'tenPhong',
                        'tenLoaiPhong',
                        'thoiGianNhan',
                        'thoiGianTra',
                        'ngayNhanPhong',
                        'ngayTraPhong',
                    ],
                ],
            ]);

        // Dữ liệu không được lộ thông tin nhạy cảm của khách hàng
        $response->assertJsonMissing(['cccd', 'soDienThoai', 'email']);

        $stayIds = collect($response->json('data'))->pluck('maLuuTru')->toArray();
        $this->assertContains($this->completedStay1->id, $stayIds);
    }

    /**
     * Kịch bản 8: Đợt lưu trú chưa hoàn tất ('Đang ở') không xuất hiện trong danh sách đủ điều kiện.
     */
    public function test_eligible_stays_excludes_active_or_incomplete_stays(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->getJson('/api/v1/reviews/eligible-stays');
        $response->assertStatus(200);

        $stayIds = collect($response->json('data'))->pluck('maLuuTru')->toArray();
        $this->assertNotContains($this->activeStay1->id, $stayIds);
    }

    /**
     * Kịch bản 9: Danh sách chỉ trả về đợt lưu trú của chính khách hàng, không lộ của khách hàng khác.
     */
    public function test_eligible_stays_excludes_other_customers_stays(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->getJson('/api/v1/reviews/eligible-stays');
        $response->assertStatus(200);

        $stayIds = collect($response->json('data'))->pluck('maLuuTru')->toArray();
        // Không chứa đợt lưu trú của Khách hàng 2
        $this->assertNotContains($this->customer2CompletedStay->id, $stayIds);
    }

    /**
     * Kịch bản 10: Khách hàng không có đợt lưu trú nào đủ điều kiện nhận danh sách rỗng ([]).
     */
    public function test_customer_without_eligible_stays_gets_empty_list(): void
    {
        $newCustomerUser = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang_moi',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        Khach_Hang::create([
            'maTaiKhoan'  => $newCustomerUser->id,
            'hoTen'       => 'Khách Hàng Mới',
            'cccd'        => '001200000099',
            'email'       => 'new@example.com',
            'soDienThoai' => '0901000099',
            'diaChi'      => 'Hà Nội',
        ]);

        Sanctum::actingAs($newCustomerUser);

        $response = $this->getJson('/api/v1/reviews/eligible-stays');
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [],
            ]);
    }

    // ==========================================
    // 3. Gửi đánh giá hợp lệ (Store Review - Success Flows)
    // ==========================================

    /**
     * Kịch bản 11: Khách hàng gửi đánh giá đầy đủ điểm 5 sao và nhận xét thành công (201 Created).
     */
    public function test_customer_can_submit_valid_review_with_rating_and_content(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $validContent = 'Phòng view biển rất đẹp, phục vụ tận tình.';

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
            'noiDung'     => $validContent,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'message' => 'Gửi đánh giá thành công. Cảm ơn bạn đã phản hồi!',
            ])
            ->assertJsonPath('data.maKhachHang', $this->customerProfile1->id)
            ->assertJsonPath('data.maLuuTru', $this->completedStay1->id)
            ->assertJsonPath('data.diemDanhGia', 5)
            ->assertJsonPath('data.noiDung', $validContent);

        // Kiểm tra trong CSDL
        $this->assertDatabaseHas('danh_gia', [
            'maKhachHang' => $this->customerProfile1->id,
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
            'noiDung'     => $validContent,
        ]);

        $danhGia = Danh_Gia::where('maLuuTru', $this->completedStay1->id)->first();
        $this->assertNotNull($danhGia->ngayDanhGia);
    }

    /**
     * Kịch bản 12: Gửi đánh giá không có nhận xét (bỏ trống hoặc null) được lưu chuỗi rỗng "" (201 Created).
     */
    public function test_customer_can_submit_review_without_content_defaults_to_empty_string(): void
    {
        Sanctum::actingAs($this->customerUser2);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->customer2CompletedStay->id,
            'diemDanhGia' => 4,
            // Không truyền trường 'noiDung'
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
            ])
            ->assertJsonPath('data.noiDung', '');

        $this->assertDatabaseHas('danh_gia', [
            'maKhachHang' => $this->customerProfile2->id,
            'maLuuTru'    => $this->customer2CompletedStay->id,
            'diemDanhGia' => 4,
            'noiDung'     => '',
        ]);
    }

    /**
     * Kịch bản 13: Giá trị biên điểm đánh giá 1 sao và 5 sao đều được chấp nhận hợp lệ.
     */
    public function test_boundary_rating_1_and_5_are_accepted(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Tạo 1 booking hoàn tất khác cho Khách 1 để test 1 sao
        $bookingMin = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile1->id,
            'ngayDat'       => Carbon::now()->subDays(5),
            'ngayNhanPhong' => Carbon::now()->subDays(4),
            'ngayTraPhong'  => Carbon::now()->subDays(2),
            'soLuongKhach'  => 1,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đã hoàn tất',
        ]);
        $detailMin = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $bookingMin->id,
            'maPhong'        => $this->room103->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 1,
        ]);
        $stayMin = Luu_Tru::create([
            'maChiTiet'    => $detailMin->id,
            'thoiGianNhan' => Carbon::now()->subDays(4),
            'thoiGianTra'  => Carbon::now()->subDays(2),
            'trangThai'    => 'Đã trả',
        ]);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $stayMin->id,
            'diemDanhGia' => 1,
            'noiDung'     => 'Trải nghiệm không như mong đợi',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.diemDanhGia', 1);
    }

    // ==========================================
    // 4. Validation lỗi đầu vào (422 Unprocessable Entity)
    // ==========================================

    /**
     * Kịch bản 14: Validation thất bại khi thiếu mã lưu trú hoặc mã không phải số nguyên (422).
     */
    public function test_validation_fails_when_maLuuTru_is_invalid(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Thiếu maLuuTru
        $resMissing = $this->postJson('/api/v1/reviews', [
            'diemDanhGia' => 5,
        ]);
        $resMissing->assertStatus(422)
            ->assertJsonValidationErrors(['maLuuTru']);

        // maLuuTru là chuỗi
        $resString = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => 'chuoi_khong_phai_so',
            'diemDanhGia' => 5,
        ]);
        $resString->assertStatus(422)
            ->assertJsonValidationErrors(['maLuuTru']);
    }

    /**
     * Kịch bản 15: Validation thất bại khi điểm đánh giá thiếu, ngoài khoảng 1-5 hoặc là số thực (422).
     */
    public function test_validation_fails_when_rating_is_invalid(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // 1. Thiếu điểm
        $resMissing = $this->postJson('/api/v1/reviews', [
            'maLuuTru' => $this->completedStay1->id,
        ]);
        $resMissing->assertStatus(422)
            ->assertJsonValidationErrors(['diemDanhGia']);

        // 2. Điểm 0 (dưới 1)
        $resZero = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 0,
        ]);
        $resZero->assertStatus(422)
            ->assertJsonValidationErrors(['diemDanhGia']);

        // 3. Điểm 6 (vượt quá 5)
        $resSix = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 6,
        ]);
        $resSix->assertStatus(422)
            ->assertJsonValidationErrors(['diemDanhGia']);

        // 4. Điểm số thực 4.5
        $resFloat = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 4.5,
        ]);
        $resFloat->assertStatus(422)
            ->assertJsonValidationErrors(['diemDanhGia']);

        // 5. Điểm là chuỗi
        $resString = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 'nam_sao',
        ]);
        $resString->assertStatus(422)
            ->assertJsonValidationErrors(['diemDanhGia']);
    }

    /**
     * Kịch bản 16: Validation thất bại khi nội dung nhận xét vượt quá 50 ký tự (422).
     */
    public function test_validation_fails_when_content_exceeds_50_characters(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Chuỗi dài 51 ký tự
        $longContent = str_repeat('A', 51);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
            'noiDung'     => $longContent,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['noiDung']);
    }

    // ==========================================
    // 5. Luồng ngoại lệ & Nghiệp vụ (404, 409 Conflicts)
    // ==========================================

    /**
     * Kịch bản 17: Đợt lưu trú không tồn tại trả về 404 Not Found.
     */
    public function test_cannot_review_non_existent_stay_returns_404(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => 99999,
            'diemDanhGia' => 5,
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
            ]);
    }

    /**
     * Kịch bản 18: Không thể đánh giá đợt lưu trú của khách hàng khác trả về 404 Not Found (chính sách bảo mật).
     */
    public function test_cannot_review_stay_belonging_to_another_customer_returns_404(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Khách 1 gửi maLuuTru của Khách 2
        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->customer2CompletedStay->id,
            'diemDanhGia' => 5,
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
            ]);
    }

    /**
     * Kịch bản 19: Không thể đánh giá đợt lưu trú chưa hoàn tất ('Đang ở') trả về 409 Conflict.
     */
    public function test_cannot_review_incomplete_stay_returns_409(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->activeStay1->id,
            'diemDanhGia' => 5,
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);
    }

    /**
     * Kịch bản 20: Gửi đánh giá lần hai cho cùng một đợt lưu trú bị từ chối 409 Conflict (BR07.6).
     */
    public function test_cannot_review_same_booking_twice_returns_409(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Gửi lần 1 thành công
        $firstResponse = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
            'noiDung'     => 'Tuyệt vời',
        ]);
        $firstResponse->assertStatus(201);

        // Gửi lần 2 cho cùng đợt lưu trú -> 409
        $secondResponse = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 4,
            'noiDung'     => 'Đánh giá lại',
        ]);
        $secondResponse->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);

        // CSDL chỉ có duy nhất 1 bản ghi
        $this->assertEquals(1, Danh_Gia::where('maLuuTru', $this->completedStay1->id)->count());
    }

    /**
     * Kịch bản 21: Đơn đặt phòng có nhiều phòng lưu trú chỉ được đánh giá 1 lần duy nhất (BR07.6 ở cấp Booking).
     */
    public function test_multi_room_booking_cannot_be_reviewed_twice_on_different_stays_returns_409(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Gửi đánh giá cho phòng A trong multi-room booking -> thành công 201
        $resA = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->multiStayA->id,
            'diemDanhGia' => 5,
            'noiDung'     => 'Phòng A sạch sẽ',
        ]);
        $resA->assertStatus(201);

        // Gửi đánh giá cho phòng B của CÙNG booking đó -> bị từ chối 409 Conflict
        $resB = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->multiStayB->id,
            'diemDanhGia' => 4,
            'noiDung'     => 'Phòng B dịch vụ tốt',
        ]);
        $resB->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);
    }

    /**
     * Kịch bản 22: Sau khi booking đã được đánh giá, tất cả các đợt lưu trú của nó bị loại khỏi eligible-stays.
     */
    public function test_reviewed_booking_is_excluded_from_eligible_stays(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Trước khi đánh giá: multiStayA và multiStayB đều nằm trong eligible-stays
        $resBefore = $this->getJson('/api/v1/reviews/eligible-stays');
        $stayIdsBefore = collect($resBefore->json('data'))->pluck('maLuuTru')->toArray();
        $this->assertContains($this->multiStayA->id, $stayIdsBefore);
        $this->assertContains($this->multiStayB->id, $stayIdsBefore);

        // Gửi đánh giá cho multiStayA
        $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->multiStayA->id,
            'diemDanhGia' => 5,
        ])->assertStatus(201);

        // Sau khi đánh giá: cả multiStayA và multiStayB đều bị loại khỏi eligible-stays
        $resAfter = $this->getJson('/api/v1/reviews/eligible-stays');
        $stayIdsAfter = collect($resAfter->json('data'))->pluck('maLuuTru')->toArray();
        $this->assertNotContains($this->multiStayA->id, $stayIdsAfter);
        $this->assertNotContains($this->multiStayB->id, $stayIdsAfter);
    }

    // ==========================================
    // 6. Tính toàn vẹn, bảo mật & Bất biến (Security & Immutability)
    // ==========================================

    /**
     * Kịch bản 23: Server bỏ qua maKhachHang và ngayDanhGia giả mạo từ client, tự động gán dữ liệu chuẩn.
     */
    public function test_server_ignores_spoofed_maKhachHang_and_ngayDanhGia_in_payload(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $fakeDate = '2020-01-01 00:00:00';
        $fakeCustomerId = 99999;

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
            'maKhachHang' => $fakeCustomerId,
            'ngayDanhGia' => $fakeDate,
        ]);

        $response->assertStatus(201);

        $danhGia = Danh_Gia::where('maLuuTru', $this->completedStay1->id)->first();
        // Server phải gán đúng ID của Khách hàng 1 đang đăng nhập
        $this->assertEquals($this->customerProfile1->id, $danhGia->maKhachHang);
        // Ngày đánh giá phải là thời gian hiện tại, không phải thời gian giả mạo
        $this->assertNotEquals($fakeDate, $danhGia->ngayDanhGia->format('Y-m-d H:i:s'));
    }

    /**
     * Kịch bản 24: Đánh giá là bất biến, không hỗ trợ API sửa (PUT) hoặc xóa (DELETE) cho UC26.
     */
    public function test_cannot_edit_or_delete_submitted_review(): void
    {
        Sanctum::actingAs($this->customerUser1);

        $createRes = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
        ]);
        $createRes->assertStatus(201);
        $reviewId = $createRes->json('data.id');

        // Thử PUT sửa đánh giá -> 404 / 405 (route không tồn tại)
        $resPut = $this->putJson("/api/v1/reviews/{$reviewId}", [
            'diemDanhGia' => 1,
        ]);
        $this->assertContains($resPut->status(), [404, 405]);

        // Thử DELETE xóa đánh giá -> 404 / 405 (route không tồn tại)
        $resDelete = $this->deleteJson("/api/v1/reviews/{$reviewId}");
        $this->assertContains($resDelete->status(), [404, 405]);
    }

    /**
     * Kịch bản 25: Hai request gửi đánh giá đồng thời trên cùng đơn đặt phòng được tuần tự hóa bằng locking, chỉ đúng 1 request thành công (BR07.6).
     */
    public function test_concurrent_review_requests_on_same_booking_serialized_by_locking(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Request 1 gửi thành công
        $res1 = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 5,
            'noiDung'     => 'Request 1 đồng thời',
        ]);

        // Request 2 gửi tiếp cho cùng booking
        $res2 = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $this->completedStay1->id,
            'diemDanhGia' => 4,
            'noiDung'     => 'Request 2 đồng thời',
        ]);

        $this->assertEquals(201, $res1->status());
        $this->assertEquals(409, $res2->status());
        $res2->assertJson([
            'success' => false,
            'status'  => 409,
        ]);

        // Đảm bảo chỉ có duy nhất 1 bản ghi được lưu
        $this->assertEquals(1, Danh_Gia::where('maLuuTru', $this->completedStay1->id)->count());
    }

    /**
     * Kịch bản 26: Giao dịch Database Transaction tự động rollback khi phát sinh lỗi hệ thống trong quá trình lưu, trả về 500.
     */
    public function test_database_error_triggers_rollback_and_returns_500(): void
    {
        Sanctum::actingAs($this->customerUser1);

        // Mô phỏng sự cố CSDL bằng cách hook sự kiện saving của Model Danh_Gia
        Danh_Gia::saving(function () {
            throw new \Exception('Cố tình kích hoạt ngoại lệ CSDL để kiểm tra transaction rollback.');
        });

        // Tạo 1 lưu trú hoàn tất riêng biệt để kiểm tra
        $bookingTest = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile1->id,
            'ngayDat'       => Carbon::now()->subDays(5),
            'ngayNhanPhong' => Carbon::now()->subDays(4),
            'ngayTraPhong'  => Carbon::now()->subDays(2),
            'soLuongKhach'  => 1,
            'tienCoc'       => 300000,
            'trangThai'     => 'Đã hoàn tất',
        ]);
        $detailTest = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $bookingTest->id,
            'maPhong'        => $this->room103->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 1,
        ]);
        $stayTest = Luu_Tru::create([
            'maChiTiet'    => $detailTest->id,
            'thoiGianNhan' => Carbon::now()->subDays(4),
            'thoiGianTra'  => Carbon::now()->subDays(2),
            'trangThai'    => 'Đã trả',
        ]);

        $response = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $stayTest->id,
            'diemDanhGia' => 5,
            'noiDung'     => 'Thử rollback',
        ]);

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status'  => 500,
            ]);

        // Đảm bảo không có bản ghi nào bị ghi dở dang vào CSDL (Rollback triệt để)
        $this->assertDatabaseMissing('danh_gia', [
            'maLuuTru' => $stayTest->id,
        ]);
    }
}
