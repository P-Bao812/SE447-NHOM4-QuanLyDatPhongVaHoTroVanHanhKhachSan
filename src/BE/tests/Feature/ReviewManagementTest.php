<?php

namespace Tests\Feature;

use App\Models\Chi_Tiet_Dat_Phong;
use App\Models\Danh_Gia;
use App\Models\Dat_Phong;
use App\Models\Khach_Hang;
use App\Models\Loai_Phong;
use App\Models\Luu_Tru;
use App\Models\Nhan_Vien;
use App\Models\Phan_Hoi;
use App\Models\Phong;
use App\Models\Tai_Khoan;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReviewManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $managerUser;
    protected Nhan_Vien $managerProfile;

    protected Tai_Khoan $managerWithoutProfile;

    protected Tai_Khoan $receptionistUser;
    protected Nhan_Vien $receptionistProfile;

    protected Tai_Khoan $housekeeperUser;
    protected Nhan_Vien $housekeeperProfile;

    protected Tai_Khoan $customerUser;
    protected Khach_Hang $customerProfile;

    protected Loai_Phong $roomType;
    protected Phong $room101;
    protected Phong $room102;

    protected Dat_Phong $booking1;
    protected Chi_Tiet_Dat_Phong $detail1;
    protected Luu_Tru $stay1;
    protected Danh_Gia $review1;

    protected Dat_Phong $booking2;
    protected Chi_Tiet_Dat_Phong $detail2;
    protected Luu_Tru $stay2;
    protected Danh_Gia $review2;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Quản lý có hồ sơ nhân viên
        $this->managerUser = Tai_Khoan::create([
            'tenDangNhap' => 'quanly_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->managerProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->managerUser->id,
            'hoTen'       => 'Hoàng Quản Lý',
            'ngaySinh'    => '1985-01-01',
            'cccd'        => '001200000001',
            'soDienThoai' => '0901000001',
            'chucVu'      => 'Quản lý',
            'trangThai'   => 'Đang làm việc',
        ]);

        // 2. Quản lý không có hồ sơ nhân viên
        $this->managerWithoutProfile = Tai_Khoan::create([
            'tenDangNhap' => 'quanly_no_profile',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);

        // 3. Lễ tân
        $this->receptionistUser = Tai_Khoan::create([
            'tenDangNhap' => 'letan_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->receptionistProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionistUser->id,
            'hoTen'       => 'Lê Lễ Tân',
            'ngaySinh'    => '1995-05-15',
            'cccd'        => '001200000002',
            'soDienThoai' => '0901000002',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm việc',
        ]);

        // 4. Buồng phòng
        $this->housekeeperUser = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->housekeeperProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeperUser->id,
            'hoTen'       => 'Phạm Buồng Phòng',
            'ngaySinh'    => '1992-02-20',
            'cccd'        => '001200000003',
            'soDienThoai' => '0901000003',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm việc',
        ]);

        // 5. Khách hàng
        $this->customerUser = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang_test',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->customerProfile = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser->id,
            'hoTen'       => 'Nguyễn Văn Khách',
            'cccd'        => '001200000004',
            'email'       => 'khach@example.com',
            'soDienThoai' => '0901000004',
            'diaChi'      => 'Hà Nội',
        ]);

        // 6. Loại phòng và phòng
        $this->roomType = Loai_Phong::create([
            'tenLoai'        => 'Deluxe Ocean View',
            'moTa'           => 'Phòng view biển cao cấp',
            'giaTieuChuan'   => 1200000,
            'sucChuaToiDa'   => 2,
            'trangThai'      => 'Kinh doanh',
        ]);

        $this->room101 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P101',
            'tang'        => 1,
            'trangThai'   => 'Sẵn sàng',
        ]);

        $this->room102 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P102',
            'tang'        => 1,
            'trangThai'   => 'Sẵn sàng',
        ]);

        // 7. Tạo Booking 1 & Đánh giá 1 (5 sao, có nội dung)
        $this->booking1 = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => Carbon::now()->subDays(10),
            'ngayNhanPhong' => Carbon::now()->subDays(5),
            'ngayTraPhong'  => Carbon::now()->subDays(2),
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Hoàn thành',
        ]);

        $this->detail1 = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->booking1->id,
            'maPhong'        => $this->room101->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);

        $this->stay1 = Luu_Tru::create([
            'maChiTiet'    => $this->detail1->id,
            'thoiGianNhan' => Carbon::now()->subDays(5)->setTime(14, 0),
            'thoiGianTra'  => Carbon::now()->subDays(2)->setTime(12, 0),
            'trangThai'    => 'Đã trả',
        ]);

        $this->review1 = Danh_Gia::create([
            'maKhachHang' => $this->customerProfile->id,
            'maLuuTru'    => $this->stay1->id,
            'diemDanhGia' => 5,
            'noiDung'     => 'Phòng view biển cực kỳ đẹp và sạch sẽ!',
            'ngayDanhGia' => Carbon::now()->subDays(2)->setTime(15, 0),
        ]);

        // 8. Tạo Booking 2 & Đánh giá 2 (3 sao, chưa có phản hồi)
        $this->booking2 = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => Carbon::now()->subDays(8),
            'ngayNhanPhong' => Carbon::now()->subDays(4),
            'ngayTraPhong'  => Carbon::now()->subDays(1),
            'soLuongKhach'  => 1,
            'tienCoc'       => 400000,
            'trangThai'     => 'Hoàn thành',
        ]);

        $this->detail2 = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $this->booking2->id,
            'maPhong'        => $this->room102->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 1,
        ]);

        $this->stay2 = Luu_Tru::create([
            'maChiTiet'    => $this->detail2->id,
            'thoiGianNhan' => Carbon::now()->subDays(4)->setTime(14, 0),
            'thoiGianTra'  => Carbon::now()->subDays(1)->setTime(12, 0),
            'trangThai'    => 'Đã trả',
        ]);

        $this->review2 = Danh_Gia::create([
            'maKhachHang' => $this->customerProfile->id,
            'maLuuTru'    => $this->stay2->id,
            'diemDanhGia' => 3,
            'noiDung'     => 'Dịch vụ tạm ổn, cần cải thiện minibar.',
            'ngayDanhGia' => Carbon::now()->subDays(1)->setTime(10, 0),
        ]);
    }

    /**
     * Test 1: Khách chưa đăng nhập không thể truy cập API UC25 (401).
     */
    public function test_unauthenticated_user_cannot_access_uc25_endpoints(): void
    {
        $this->getJson('/api/v1/reviews')->assertStatus(401);
        $this->getJson('/api/v1/reviews/' . $this->review1->id)->assertStatus(401);
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Phản hồi thử nghiệm',
        ])->assertStatus(401);
    }

    /**
     * Test 2: Vai trò không phải Quản lý bị từ chối truy cập UC25 (403 Forbidden).
     */
    public function test_non_manager_roles_receive_403_forbidden(): void
    {
        // 1. Khách hàng
        Sanctum::actingAs($this->customerUser);
        $this->getJson('/api/v1/reviews')->assertStatus(403);
        $this->getJson('/api/v1/reviews/' . $this->review1->id)->assertStatus(403);
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Cảm ơn bạn',
        ])->assertStatus(403);

        // 2. Lễ tân
        Sanctum::actingAs($this->receptionistUser);
        $this->getJson('/api/v1/reviews')->assertStatus(403);
        $this->getJson('/api/v1/reviews/' . $this->review1->id)->assertStatus(403);
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Cảm ơn bạn',
        ])->assertStatus(403);

        // 3. Buồng phòng
        Sanctum::actingAs($this->housekeeperUser);
        $this->getJson('/api/v1/reviews')->assertStatus(403);
        $this->getJson('/api/v1/reviews/' . $this->review1->id)->assertStatus(403);
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Cảm ơn bạn',
        ])->assertStatus(403);
    }

    /**
     * Test 3: Quản lý không có hồ sơ nhân viên bị từ chối gửi phản hồi (403).
     */
    public function test_manager_without_employee_profile_cannot_submit_response(): void
    {
        Sanctum::actingAs($this->managerWithoutProfile);

        $response = $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Phản hồi từ quản lý không có hồ sơ',
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'status'  => 403,
        ]);
    }

    /**
     * Test 4: Quản lý lấy danh sách đánh giá có phân trang (200 OK).
     */
    public function test_manager_can_get_reviews_list_with_pagination(): void
    {
        Sanctum::actingAs($this->managerUser);

        $response = $this->getJson('/api/v1/reviews?page=1&per_page=10');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'status',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'maKhachHang',
                    'maLuuTru',
                    'diemDanhGia',
                    'noiDung',
                    'ngayDanhGia',
                    'khachHang' => ['id', 'hoTen'],
                    'phong'     => ['id', 'tenPhong', 'tenLoaiPhong'],
                    'luuTru'    => ['id', 'thoiGianNhan', 'thoiGianTra', 'trangThai'],
                    'datPhong'  => ['id', 'ngayNhanPhong', 'ngayTraPhong'],
                    'daPhanHoi',
                    'soLuongPhanHoi',
                    'phanHoi',
                ],
            ],
            'meta' => [
                'current_page',
                'last_page',
                'per_page',
                'total',
            ],
        ]);

        $this->assertCount(2, $response->json('data'));
        $this->assertEquals(2, $response->json('meta.total'));
    }

    /**
     * Test 5: Lọc danh sách theo điểm đánh giá.
     */
    public function test_manager_can_filter_reviews_by_rating(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Lọc 5 sao
        $response5 = $this->getJson('/api/v1/reviews?diemDanhGia=5');
        $response5->assertStatus(200);
        $this->assertCount(1, $response5->json('data'));
        $this->assertEquals(5, $response5->json('data.0.diemDanhGia'));
        $this->assertEquals($this->review1->id, $response5->json('data.0.id'));

        // Lọc 3 sao
        $response3 = $this->getJson('/api/v1/reviews?diemDanhGia=3');
        $response3->assertStatus(200);
        $this->assertCount(1, $response3->json('data'));
        $this->assertEquals(3, $response3->json('data.0.diemDanhGia'));
        $this->assertEquals($this->review2->id, $response3->json('data.0.id'));

        // Lọc 1 sao (không có)
        $response1 = $this->getJson('/api/v1/reviews?diemDanhGia=1');
        $response1->assertStatus(200);
        $this->assertCount(0, $response1->json('data'));
    }

    /**
     * Test 6: Lọc danh sách theo từ khóa (nội dung, tên khách hàng, tên phòng).
     */
    public function test_manager_can_filter_reviews_by_keyword(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Từ khóa trong nội dung
        $resContent = $this->getJson('/api/v1/reviews?keyword=minibar');
        $resContent->assertStatus(200);
        $this->assertCount(1, $resContent->json('data'));
        $this->assertEquals($this->review2->id, $resContent->json('data.0.id'));

        // Từ khóa tên phòng
        $resRoom = $this->getJson('/api/v1/reviews?keyword=P101');
        $resRoom->assertStatus(200);
        $this->assertCount(1, $resRoom->json('data'));
        $this->assertEquals($this->review1->id, $resRoom->json('data.0.id'));

        // Từ khóa tên khách
        $resGuest = $this->getJson('/api/v1/reviews?keyword=Văn+Khách');
        $resGuest->assertStatus(200);
        $this->assertCount(2, $resGuest->json('data'));

        // Từ khóa không khớp
        $resNone = $this->getJson('/api/v1/reviews?keyword=KhongTonTai999');
        $resNone->assertStatus(200);
        $this->assertCount(0, $resNone->json('data'));
    }

    /**
     * Test 7: Lọc danh sách theo khoảng ngày đánh giá.
     */
    public function test_manager_can_filter_reviews_by_date_range(): void
    {
        Sanctum::actingAs($this->managerUser);

        $today = Carbon::today()->toDateString();
        $threeDaysAgo = Carbon::today()->subDays(3)->toDateString();
        $yesterday = Carbon::today()->subDays(1)->toDateString();

        // Khoảng ngày bao gồm cả 2 đánh giá
        $resRange = $this->getJson("/api/v1/reviews?tuNgay={$threeDaysAgo}&denNgay={$today}");
        $resRange->assertStatus(200);
        $this->assertCount(2, $resRange->json('data'));

        // Khoảng ngày chỉ bao gồm đánh giá hôm qua
        $resYesterday = $this->getJson("/api/v1/reviews?tuNgay={$yesterday}&denNgay={$today}");
        $resYesterday->assertStatus(200);
        $this->assertCount(1, $resYesterday->json('data'));
        $this->assertEquals($this->review2->id, $resYesterday->json('data.0.id'));
    }

    /**
     * Test 8: Lọc danh sách theo tình trạng đã phản hồi hay chưa.
     */
    public function test_manager_can_filter_reviews_by_response_status(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Tạo 1 phản hồi cho review1
        Phan_Hoi::create([
            'maDanhGia'   => $this->review1->id,
            'maNhanVien'  => $this->managerProfile->id,
            'noiDung'     => 'Cảm ơn Quý khách rất nhiều!',
            'ngayPhanHoi' => Carbon::now(),
        ]);

        // Lọc đã phản hồi
        $resReplied = $this->getJson('/api/v1/reviews?daPhanHoi=true');
        $resReplied->assertStatus(200);
        $this->assertCount(1, $resReplied->json('data'));
        $this->assertEquals($this->review1->id, $resReplied->json('data.0.id'));
        $this->assertTrue($resReplied->json('data.0.daPhanHoi'));

        // Lọc chưa phản hồi
        $resUnreplied = $this->getJson('/api/v1/reviews?daPhanHoi=false');
        $resUnreplied->assertStatus(200);
        $this->assertCount(1, $resUnreplied->json('data'));
        $this->assertEquals($this->review2->id, $resUnreplied->json('data.0.id'));
        $this->assertFalse($resUnreplied->json('data.0.daPhanHoi'));
    }

    /**
     * Test 9: Validation thất bại khi tham số bộ lọc không hợp lệ (422).
     */
    public function test_filter_validation_fails_for_invalid_parameters(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Điểm đánh giá ngoài 1-5
        $this->getJson('/api/v1/reviews?diemDanhGia=6')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['diemDanhGia']);

        $this->getJson('/api/v1/reviews?diemDanhGia=0')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['diemDanhGia']);

        // Đến ngày trước Từ ngày
        $this->getJson('/api/v1/reviews?tuNgay=2026-11-20&denNgay=2026-11-10')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['denNgay']);

        // per_page vượt quá 100
        $this->getJson('/api/v1/reviews?per_page=150')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['per_page']);

        // per_page nhỏ hơn 1
        $this->getJson('/api/v1/reviews?per_page=0')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['per_page']);
    }

    /**
     * Test 10: Quản lý xem chi tiết đánh giá kèm lịch sử phản hồi (200 OK).
     */
    public function test_manager_can_view_review_detail_with_response_history(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Thêm 2 phản hồi vào review1 để kiểm tra lịch sử
        $ph1 = Phan_Hoi::create([
            'maDanhGia'   => $this->review1->id,
            'maNhanVien'  => $this->managerProfile->id,
            'noiDung'     => 'Phản hồi 1: Cảm ơn bạn!',
            'ngayPhanHoi' => Carbon::now()->subHour(2),
        ]);

        $ph2 = Phan_Hoi::create([
            'maDanhGia'   => $this->review1->id,
            'maNhanVien'  => $this->managerProfile->id,
            'noiDung'     => 'Phản hồi 2: Khách sạn rất hân hạnh được phục vụ!',
            'ngayPhanHoi' => Carbon::now()->subHour(1),
        ]);

        $response = $this->getJson('/api/v1/reviews/' . $this->review1->id);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'status'  => 200,
            'data'    => [
                'id'          => $this->review1->id,
                'diemDanhGia' => 5,
                'noiDung'     => 'Phòng view biển cực kỳ đẹp và sạch sẽ!',
                'khachHang'   => [
                    'id'    => $this->customerProfile->id,
                    'hoTen' => 'Nguyễn Văn Khách',
                ],
                'phong'       => [
                    'id'           => $this->room101->id,
                    'tenPhong'     => 'P101',
                    'tenLoaiPhong' => 'Deluxe Ocean View',
                ],
                'daPhanHoi'   => true,
                'soLuongPhanHoi' => 2,
            ],
        ]);

        $replies = $response->json('data.phanHoi');
        $this->assertCount(2, $replies);
        $this->assertEquals($ph1->id, $replies[0]['id']);
        $this->assertEquals('Phản hồi 1: Cảm ơn bạn!', $replies[0]['noiDung']);
        $this->assertEquals('Hoàng Quản Lý', $replies[0]['nhanVien']['hoTen']);
        $this->assertEquals('Quản lý', $replies[0]['nhanVien']['chucVu']);

        $this->assertEquals($ph2->id, $replies[1]['id']);
        $this->assertEquals('Phản hồi 2: Khách sạn rất hân hạnh được phục vụ!', $replies[1]['noiDung']);
    }

    /**
     * Test 11: Xem đánh giá không tồn tại trả 404 Not Found.
     */
    public function test_view_non_existent_review_returns_404(): void
    {
        Sanctum::actingAs($this->managerUser);

        $response = $this->getJson('/api/v1/reviews/999999');

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'status'  => 404,
        ]);
    }

    /**
     * Test 12: Quản lý gửi phản hồi hợp lệ cho đánh giá (201 Created).
     */
    public function test_manager_can_submit_valid_response(): void
    {
        Sanctum::actingAs($this->managerUser);

        $payload = [
            'noiDung' => 'Cảm ơn Quý khách đã dành thời gian đánh giá chất lượng dịch vụ.',
            // Thử gửi spoofed maNhanVien và ngayPhanHoi từ client
            'maNhanVien'  => 9999,
            'ngayPhanHoi' => '2020-01-01 00:00:00',
        ];

        $response = $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'status'  => 201,
            'data'    => [
                'maDanhGia'  => $this->review1->id,
                'maNhanVien' => $this->managerProfile->id, // Phải lấy từ server
                'noiDung'    => 'Cảm ơn Quý khách đã dành thời gian đánh giá chất lượng dịch vụ.',
                'nhanVien'   => [
                    'id'     => $this->managerProfile->id,
                    'hoTen'  => 'Hoàng Quản Lý',
                    'chucVu' => 'Quản lý',
                ],
            ],
        ]);

        // Kiểm tra trong CSDL
        $this->assertDatabaseHas('phan_hoi', [
            'maDanhGia'  => $this->review1->id,
            'maNhanVien' => $this->managerProfile->id,
            'noiDung'    => 'Cảm ơn Quý khách đã dành thời gian đánh giá chất lượng dịch vụ.',
        ]);
    }

    /**
     * Test 13: Gửi nhiều phản hồi trên cùng một đánh giá (Append-only, không ghi đè).
     */
    public function test_manager_can_submit_multiple_responses_preserving_history(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Gửi phản hồi 1
        $res1 = $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Phản hồi lần 1',
        ]);
        $res1->assertStatus(201);
        $replyId1 = $res1->json('data.id');

        // Gửi phản hồi 2
        $res2 = $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Phản hồi lần 2 (bổ sung)',
        ]);
        $res2->assertStatus(201);
        $replyId2 = $res2->json('data.id');

        $this->assertNotEquals($replyId1, $replyId2);

        // Cả 2 phản hồi đều tồn tại trong DB
        $this->assertDatabaseHas('phan_hoi', [
            'id'      => $replyId1,
            'noiDung' => 'Phản hồi lần 1',
        ]);
        $this->assertDatabaseHas('phan_hoi', [
            'id'      => $replyId2,
            'noiDung' => 'Phản hồi lần 2 (bổ sung)',
        ]);

        // Đánh giá gốc không bị thay đổi
        $this->assertDatabaseHas('danh_gia', [
            'id'          => $this->review1->id,
            'diemDanhGia' => 5,
        ]);

        // Xem lại chi tiết đánh giá phải có đủ 2 phản hồi theo thứ tự thời gian
        $detailRes = $this->getJson('/api/v1/reviews/' . $this->review1->id);
        $detailRes->assertStatus(200);
        $this->assertEquals(2, $detailRes->json('data.soLuongPhanHoi'));
        $this->assertEquals($replyId1, $detailRes->json('data.phanHoi.0.id'));
        $this->assertEquals($replyId2, $detailRes->json('data.phanHoi.1.id'));
    }

    /**
     * Test 14: Validation thất bại khi nội dung rỗng, thiếu hoặc quá 255 ký tự (422).
     */
    public function test_response_validation_fails_for_empty_missing_or_oversized_content(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Thiếu trường noiDung
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['noiDung']);

        // Nội dung rỗng
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', ['noiDung' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['noiDung']);

        // Toàn khoảng trắng
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', ['noiDung' => '   '])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['noiDung']);

        // Không phải chuỗi (mảng)
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', ['noiDung' => ['array']])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['noiDung']);

        // Quá 255 ký tự (256 ký tự)
        $tooLong = str_repeat('a', 256);
        $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', ['noiDung' => $tooLong])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['noiDung']);
    }

    /**
     * Test 15: Kiểm tra các giá trị biên của độ dài phản hồi (1 và 255 ký tự).
     */
    public function test_response_boundary_lengths_accepted(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Biên 1 ký tự
        $res1 = $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'A',
        ]);
        $res1->assertStatus(201);
        $this->assertDatabaseHas('phan_hoi', ['noiDung' => 'A']);

        // Biên 255 ký tự
        $content255 = str_repeat('k', 255);
        $res255 = $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => $content255,
        ]);
        $res255->assertStatus(201);
        $this->assertDatabaseHas('phan_hoi', ['noiDung' => $content255]);
    }

    /**
     * Test 16: Gửi phản hồi cho đánh giá không tồn tại trả 404 Not Found.
     */
    public function test_submit_response_to_non_existent_review_returns_404(): void
    {
        Sanctum::actingAs($this->managerUser);

        $response = $this->postJson('/api/v1/reviews/999999/responses', [
            'noiDung' => 'Phản hồi cho đánh giá không tồn tại',
        ]);

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'status'  => 404,
        ]);
    }

    /**
     * Test 17: Bảo mật dữ liệu cá nhân khách hàng (BR08.9 - Data Privacy).
     * Tuyệt đối không trả CCCD, số điện thoại, mật khẩu hay địa chỉ của khách hàng trong response UC25.
     */
    public function test_data_privacy_does_not_expose_sensitive_customer_fields(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Kiểm tra danh sách
        $listRes = $this->getJson('/api/v1/reviews');
        $listRes->assertStatus(200);
        $firstItem = $listRes->json('data.0');

        $this->assertArrayHasKey('khachHang', $firstItem);
        $this->assertArrayHasKey('id', $firstItem['khachHang']);
        $this->assertArrayHasKey('hoTen', $firstItem['khachHang']);
        $this->assertArrayNotHasKey('cccd', $firstItem['khachHang']);
        $this->assertArrayNotHasKey('soDienThoai', $firstItem['khachHang']);
        $this->assertArrayNotHasKey('diaChi', $firstItem['khachHang']);
        $this->assertArrayNotHasKey('password', $firstItem['khachHang']);

        // Kiểm tra chi tiết
        $detailRes = $this->getJson('/api/v1/reviews/' . $this->review1->id);
        $detailRes->assertStatus(200);
        $customerDetail = $detailRes->json('data.khachHang');

        $this->assertArrayHasKey('id', $customerDetail);
        $this->assertArrayHasKey('hoTen', $customerDetail);
        $this->assertArrayNotHasKey('cccd', $customerDetail);
        $this->assertArrayNotHasKey('soDienThoai', $customerDetail);
        $this->assertArrayNotHasKey('diaChi', $customerDetail);
        $this->assertArrayNotHasKey('password', $customerDetail);
    }

    /**
     * Test 18: Không tồn tại endpoint sửa/xóa đánh giá hoặc phản hồi (Bất biến).
     */
    public function test_no_update_or_delete_routes_exist_for_reviews_and_responses(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Không thể sửa đánh giá
        $resPutReview = $this->putJson('/api/v1/reviews/' . $this->review1->id, ['diemDanhGia' => 1]);
        $this->assertContains($resPutReview->status(), [404, 405]);

        // Không thể xóa đánh giá
        $resDeleteReview = $this->deleteJson('/api/v1/reviews/' . $this->review1->id);
        $this->assertContains($resDeleteReview->status(), [404, 405]);

        // Không thể sửa phản hồi
        $resPutResponse = $this->putJson('/api/v1/responses/1', ['noiDung' => 'Sửa phản hồi']);
        $this->assertContains($resPutResponse->status(), [404, 405]);

        // Không thể xóa phản hồi
        $resDeleteResponse = $this->deleteJson('/api/v1/responses/1');
        $this->assertContains($resDeleteResponse->status(), [404, 405]);
    }

    /**
     * Test 19: Lỗi cơ sở dữ liệu khi lưu phản hồi tự động rollback và trả 500.
     */
    public function test_database_error_on_response_creation_triggers_rollback_and_500(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Mock lỗi CSDL khi tạo phản hồi
        DB::shouldReceive('transaction')
            ->once()
            ->andThrow(new \Exception('Lỗi kết nối cơ sở dữ liệu mô phỏng'));

        $response = $this->postJson('/api/v1/reviews/' . $this->review1->id . '/responses', [
            'noiDung' => 'Nội dung gây lỗi',
        ]);

        $response->assertStatus(500);
        $response->assertJson([
            'success' => false,
            'status'  => 500,
        ]);
    }

    /**
     * Test 20: Hồi quy các endpoint UC26 (Khách hàng) vẫn hoạt động hoàn hảo sau khi tích hợp UC25.
     */
    public function test_regression_uc26_endpoints_remain_functional(): void
    {
        Sanctum::actingAs($this->customerUser);

        // Tạo 1 đợt lưu trú mới chưa được đánh giá
        $newBooking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => Carbon::now()->subDays(6),
            'ngayNhanPhong' => Carbon::now()->subDays(3),
            'ngayTraPhong'  => Carbon::now()->subDay(),
            'soLuongKhach'  => 1,
            'tienCoc'       => 300000,
            'trangThai'     => 'Hoàn thành',
        ]);

        $newDetail = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $newBooking->id,
            'maPhong'        => $this->room101->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 1,
        ]);

        $newStay = Luu_Tru::create([
            'maChiTiet'    => $newDetail->id,
            'thoiGianNhan' => Carbon::now()->subDays(3)->setTime(14, 0),
            'thoiGianTra'  => Carbon::now()->subDay()->setTime(12, 0),
            'trangThai'    => 'Đã trả',
        ]);

        // 1. GET eligible stays vẫn trả về đợt lưu trú này
        $eligibleRes = $this->getJson('/api/v1/reviews/eligible-stays');
        $eligibleRes->assertStatus(200);
        $stayIds = collect($eligibleRes->json('data'))->pluck('maLuuTru')->toArray();
        $this->assertContains($newStay->id, $stayIds);

        // 2. Khách hàng POST đánh giá mới thành công
        $reviewRes = $this->postJson('/api/v1/reviews', [
            'maLuuTru'    => $newStay->id,
            'diemDanhGia' => 4,
            'noiDung'     => 'Dịch vụ rất tốt!',
        ]);

        $reviewRes->assertStatus(201);
        $this->assertDatabaseHas('danh_gia', [
            'maLuuTru'    => $newStay->id,
            'diemDanhGia' => 4,
        ]);
    }
}
