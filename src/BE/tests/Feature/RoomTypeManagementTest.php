<?php

namespace Tests\Feature;

use App\Models\Chi_Tiet_Dat_Phong;
use App\Models\Dat_Phong;
use App\Models\Khach_Hang;
use App\Models\Loai_Phong;
use App\Models\Luu_Tru;
use App\Models\Nhan_Vien;
use App\Models\Phong;
use App\Models\Tai_Khoan;
use App\Models\Tien_Nghi;
use Carbon\Carbon;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\VaiTroQuyenSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoomTypeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $admin;
    protected Tai_Khoan $receptionist;
    protected Tai_Khoan $housekeeper;
    protected Tai_Khoan $customer;

    protected Tien_Nghi $amenityWifi;
    protected Tien_Nghi $amenityAC;
    protected Tien_Nghi $amenityTV;

    protected Loai_Phong $singleRoomType;
    protected Loai_Phong $doubleRoomType;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Chạy Seeder nạp dữ liệu vai trò & quyền
        $this->seed(VaiTroSeeder::class);
        $this->seed(QuyenSeeder::class);
        $this->seed(VaiTroQuyenSeeder::class);

        // 2. Tài khoản Quản lý
        $this->admin = Tai_Khoan::create([
            'tenDangNhap' => 'admin_roomtype',
            'password'    => Hash::make('AdminPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->admin->id,
            'hoTen'       => 'Trần Quản Lý',
            'cccd'        => '001190001111',
            'ngaySinh'    => '1990-01-01',
            'soDienThoai' => '0988000111',
            'chucVu'      => 'Quản lý',
            'trangThai'   => 'Đang làm',
        ]);

        // 3. Tài khoản Lễ tân
        $this->receptionist = Tai_Khoan::create([
            'tenDangNhap' => 'letan_roomtype',
            'password'    => Hash::make('ReceptionPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionist->id,
            'hoTen'       => 'Lê Lễ Tân',
            'cccd'        => '001190002222',
            'ngaySinh'    => '1995-05-05',
            'soDienThoai' => '0988000222',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm',
        ]);

        // 4. Tài khoản Buồng phòng
        $this->housekeeper = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong_roomtype',
            'password'    => Hash::make('HousekeeperPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeper->id,
            'hoTen'       => 'Phạm Buồng Phòng',
            'cccd'        => '001190003333',
            'ngaySinh'    => '1992-03-03',
            'soDienThoai' => '0988000333',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm',
        ]);

        // 5. Tài khoản Khách hàng
        $this->customer = Tai_Khoan::create([
            'tenDangNhap' => 'khach_roomtype',
            'password'    => Hash::make('CustomerPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Khach_Hang::create([
            'maTaiKhoan'  => $this->customer->id,
            'hoTen'       => 'Nguyễn Khách Hàng',
            'cccd'        => '001200004444',
            'soDienThoai' => '0988000444',
            'email'       => 'khach@example.com',
            'diaChi'      => 'Hà Nội',
        ]);

        // 6. Khởi tạo danh mục tiện nghi mẫu
        $this->amenityWifi = Tien_Nghi::create([
            'tenTienNghi' => 'Wifi tốc độ cao',
            'moTa'        => 'Kết nối internet băng thông rộng miễn phí',
        ]);
        $this->amenityAC = Tien_Nghi::create([
            'tenTienNghi' => 'Điều hòa hai chiều',
            'moTa'        => 'Máy lạnh inverter tiết kiệm điện',
        ]);
        $this->amenityTV = Tien_Nghi::create([
            'tenTienNghi' => 'Smart TV 55 inch',
            'moTa'        => 'Truyền hình vệ tinh và ứng dụng xem phim',
        ]);

        // 7. Khởi tạo loại phòng mẫu
        $this->singleRoomType = Loai_Phong::create([
            'tenLoai'      => 'Single Standard',
            'moTa'         => 'Phòng đơn tiêu chuẩn cho 1 người',
            'giaTieuChuan' => 500000,
            'sucChuaToiDa' => 1,
            'trangThai'    => 'Kinh doanh',
        ]);
        $this->singleRoomType->tienNghi()->sync([$this->amenityWifi->id]);

        $this->doubleRoomType = Loai_Phong::create([
            'tenLoai'      => 'Double Deluxe',
            'moTa'         => 'Phòng đôi sang trọng hướng biển',
            'giaTieuChuan' => 900000,
            'sucChuaToiDa' => 2,
            'trangThai'    => 'Kinh doanh',
        ]);
        $this->doubleRoomType->tienNghi()->sync([$this->amenityWifi->id, $this->amenityAC->id]);
    }

    // ==========================================
    // 1. PHÂN QUYỀN & XÁC THỰC (401 / 403)
    // ==========================================

    public function test_unauthenticated_user_cannot_access_room_types_endpoints(): void
    {
        $this->getJson('/api/v1/room-types')->assertStatus(401);
        $this->postJson('/api/v1/room-types', [])->assertStatus(401);
        $this->getJson('/api/v1/room-types/' . $this->singleRoomType->id)->assertStatus(401);
        $this->putJson('/api/v1/room-types/' . $this->singleRoomType->id, [])->assertStatus(401);
        $this->getJson('/api/v1/amenities')->assertStatus(401);
    }

    public function test_unauthorized_roles_cannot_create_or_update_room_types(): void
    {
        $unauthorizedUsers = [$this->customer, $this->receptionist, $this->housekeeper];

        foreach ($unauthorizedUsers as $user) {
            Sanctum::actingAs($user);

            // POST /api/v1/room-types
            $resStore = $this->postJson('/api/v1/room-types', [
                'tenLoai'      => 'VIP Suite Test',
                'moTa'         => 'Phòng VIP',
                'giaTieuChuan' => 2000000,
                'sucChuaToiDa' => 4,
            ]);
            $resStore->assertStatus(403)
                ->assertJson([
                    'success' => false,
                    'status'  => 403,
                ]);

            // PUT /api/v1/room-types/{id}
            $resUpdate = $this->putJson('/api/v1/room-types/' . $this->singleRoomType->id, [
                'giaTieuChuan' => 600000,
            ]);
            $resUpdate->assertStatus(403)
                ->assertJson([
                    'success' => false,
                    'status'  => 403,
                ]);
        }
    }

    // ==========================================
    // 2. TRA CỨU & XEM CHI TIẾT DANH MỤC (200 OK / 404)
    // ==========================================

    public function test_manager_can_view_room_types_list_and_amenities(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/room-types');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Lấy danh sách loại phòng thành công.',
            ])
            ->assertJsonStructure([
                'success',
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'tenLoai',
                        'moTa',
                        'giaTieuChuan',
                        'sucChuaToiDa',
                        'trangThai',
                        'soLuongPhong',
                        'tienNghi' => [
                            '*' => ['id', 'tenTienNghi', 'moTa'],
                        ],
                    ],
                ],
            ]);

        $this->assertCount(2, $response->json('data'));
    }

    public function test_manager_can_filter_and_search_room_types(): void
    {
        Sanctum::actingAs($this->admin);

        // Tạo thêm loại phòng 'Ngừng kinh doanh'
        Loai_Phong::create([
            'tenLoai'      => 'Family Suite Retired',
            'moTa'         => 'Phòng gia đình đã dừng bán',
            'giaTieuChuan' => 1500000,
            'sucChuaToiDa' => 5,
            'trangThai'    => 'Ngừng kinh doanh',
        ]);

        // 1. Lọc theo trạng thái
        $resFilter = $this->getJson('/api/v1/room-types?trangThai=Ngừng kinh doanh');
        $resFilter->assertStatus(200);
        $this->assertCount(1, $resFilter->json('data'));
        $this->assertEquals('Family Suite Retired', $resFilter->json('data.0.tenLoai'));

        // 2. Tìm kiếm theo từ khóa
        $resSearch = $this->getJson('/api/v1/room-types?keyword=Deluxe');
        $resSearch->assertStatus(200);
        $this->assertCount(1, $resSearch->json('data'));
        $this->assertEquals('Double Deluxe', $resSearch->json('data.0.tenLoai'));

        // 3. Lọc theo sức chứa
        $resCapacity = $this->getJson('/api/v1/room-types?sucChua=3');
        $resCapacity->assertStatus(200);
        $this->assertCount(1, $resCapacity->json('data'));

        // 4. Lọc theo khoảng giá
        $resPrice = $this->getJson('/api/v1/room-types?giaMin=800000&giaMax=1000000');
        $resPrice->assertStatus(200);
        $this->assertCount(1, $resPrice->json('data'));
        $this->assertEquals('Double Deluxe', $resPrice->json('data.0.tenLoai'));

        // 5. Phân trang
        $resPaginated = $this->getJson('/api/v1/room-types?per_page=2');
        $resPaginated->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'meta' => [
                    'pagination' => ['total', 'per_page', 'current_page', 'last_page'],
                ],
            ]);
        $this->assertCount(2, $resPaginated->json('data'));
        $this->assertEquals(3, $resPaginated->json('meta.pagination.total'));
    }

    public function test_manager_can_view_room_type_detail(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/room-types/' . $this->doubleRoomType->id);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'           => $this->doubleRoomType->id,
                    'tenLoai'      => 'Double Deluxe',
                    'giaTieuChuan' => 900000,
                    'sucChuaToiDa' => 2,
                    'trangThai'    => 'Kinh doanh',
                ],
            ]);

        $this->assertCount(2, $response->json('data.tienNghi'));
    }

    public function test_view_room_type_returns_404_when_not_found(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/room-types/99999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
                'message' => 'Không tìm thấy loại phòng.',
            ]);
    }

    // ==========================================
    // 3. TẠO LOẠI PHÒNG (201 CREATED / 422 VALIDATION)
    // ==========================================

    public function test_manager_can_create_room_type_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenLoai'      => 'President Suite',
            'moTa'         => 'Phòng tổng thống đỉnh cao với ban công panorama',
            'giaTieuChuan' => 5000000,
            'sucChuaToiDa' => 4,
            'trangThai'    => 'Kinh doanh',
            'maTienNghi'   => [$this->amenityWifi->id, $this->amenityAC->id, $this->amenityTV->id],
        ];

        $response = $this->postJson('/api/v1/room-types', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'message' => 'Tạo loại phòng mới thành công.',
                'data'    => [
                    'tenLoai'      => 'President Suite',
                    'moTa'         => 'Phòng tổng thống đỉnh cao với ban công panorama',
                    'giaTieuChuan' => 5000000,
                    'sucChuaToiDa' => 4,
                    'trangThai'    => 'Kinh doanh',
                ],
            ]);

        $this->assertDatabaseHas('loai_phong', [
            'tenLoai'      => 'President Suite',
            'giaTieuChuan' => 5000000,
            'sucChuaToiDa' => 4,
        ]);

        $createdId = $response->json('data.id');
        $this->assertDatabaseHas('Loai_Phong_Tien_Nghi', [
            'maLoaiPhong' => $createdId,
            'maTienNghi'  => $this->amenityTV->id,
        ]);
        $this->assertCount(3, $response->json('data.tienNghi'));
    }

    public function test_create_room_type_fails_when_required_fields_missing(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->postJson('/api/v1/room-types', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['tenLoai', 'moTa', 'giaTieuChuan', 'sucChuaToiDa']);
    }

    public function test_create_room_type_fails_with_duplicate_name(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenLoai'      => 'Single Standard', // Đã tồn tại
            'moTa'         => 'Mô tả bất kỳ',
            'giaTieuChuan' => 600000,
            'sucChuaToiDa' => 1,
        ];

        $response = $this->postJson('/api/v1/room-types', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['tenLoai']);
    }

    public function test_create_room_type_fails_with_invalid_data_ranges_or_types(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Giá âm, sức chứa 0, vượt độ dài chuỗi
        $payload = [
            'tenLoai'      => str_repeat('A', 51), // Vượt 50 ký tự
            'moTa'         => str_repeat('B', 101), // Vượt 100 ký tự
            'giaTieuChuan' => -50000, // Âm
            'sucChuaToiDa' => 0, // Không hợp lệ
            'trangThai'    => 'Trạng thái linh tinh',
        ];

        $response = $this->postJson('/api/v1/room-types', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['tenLoai', 'moTa', 'giaTieuChuan', 'sucChuaToiDa', 'trangThai']);
    }

    public function test_create_room_type_accepts_edge_valid_values(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenLoai'      => str_repeat('X', 50), // Đúng 50 ký tự
            'moTa'         => str_repeat('Y', 100), // Đúng 100 ký tự
            'giaTieuChuan' => 0, // Giá 0 hợp lệ
            'sucChuaToiDa' => 1, // Sức chứa 1 hợp lệ
            'trangThai'    => 'Kinh doanh',
        ];

        $response = $this->postJson('/api/v1/room-types', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('loai_phong', [
            'tenLoai'      => str_repeat('X', 50),
            'giaTieuChuan' => 0,
            'sucChuaToiDa' => 1,
        ]);
    }

    public function test_create_room_type_fails_with_non_existent_or_duplicate_amenities(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Tiện nghi không tồn tại
        $responseNonExistent = $this->postJson('/api/v1/room-types', [
            'tenLoai'      => 'Test Amenity NonExistent',
            'moTa'         => 'Test',
            'giaTieuChuan' => 500000,
            'sucChuaToiDa' => 2,
            'maTienNghi'   => [99999],
        ]);
        $responseNonExistent->assertStatus(422)
            ->assertJsonValidationErrors(['maTienNghi.0']);

        // 2. Trùng lặp ID tiện nghi trong request
        $responseDuplicate = $this->postJson('/api/v1/room-types', [
            'tenLoai'      => 'Test Amenity Duplicate',
            'moTa'         => 'Test',
            'giaTieuChuan' => 500000,
            'sucChuaToiDa' => 2,
            'maTienNghi'   => [$this->amenityWifi->id, $this->amenityWifi->id],
        ]);
        $responseDuplicate->assertStatus(422)
            ->assertJsonValidationErrors(['maTienNghi.0']);
    }

    // ==========================================
    // 4. CẬP NHẬT LOẠI PHÒNG (200 OK / 422 / 409)
    // ==========================================

    public function test_manager_can_update_room_type_and_amenities_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'moTa'         => 'Mô tả phòng đơn đã được nâng cấp tiện nghi',
            'giaTieuChuan' => 650000,
            'sucChuaToiDa' => 1,
            'maTienNghi'   => [$this->amenityWifi->id, $this->amenityTV->id], // Thêm TV
        ];

        $response = $this->putJson('/api/v1/room-types/' . $this->singleRoomType->id, $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Cập nhật loại phòng thành công.',
                'data'    => [
                    'id'           => $this->singleRoomType->id,
                    'giaTieuChuan' => 650000,
                ],
            ]);

        $this->assertDatabaseHas('loai_phong', [
            'id'           => $this->singleRoomType->id,
            'giaTieuChuan' => 650000,
        ]);

        $this->assertDatabaseHas('Loai_Phong_Tien_Nghi', [
            'maLoaiPhong' => $this->singleRoomType->id,
            'maTienNghi'  => $this->amenityTV->id,
        ]);
    }

    public function test_update_room_type_allows_keeping_same_name(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenLoai'      => 'Single Standard', // Giữ nguyên tên cũ
            'moTa'         => 'Cập nhật mô tả mới',
            'giaTieuChuan' => 550000,
            'sucChuaToiDa' => 1,
        ];

        $response = $this->putJson('/api/v1/room-types/' . $this->singleRoomType->id, $payload);

        $response->assertStatus(200);
    }

    public function test_update_room_type_fails_when_duplicating_another_room_type_name(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenLoai' => 'Double Deluxe', // Tên của loại phòng khác
        ];

        $response = $this->putJson('/api/v1/room-types/' . $this->singleRoomType->id, $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['tenLoai']);
    }

    public function test_update_room_type_returns_404_when_not_found(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/room-types/99999', [
            'moTa' => 'Test',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
                'message' => 'Không tìm thấy loại phòng.',
            ]);
    }

    // ==========================================
    // 5. BẢO TOÀN GIÁ LỊCH SỬ (BR01.8)
    // ==========================================

    public function test_updating_room_type_price_preserves_historical_booking_price(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Tạo phòng vật lý thuộc singleRoomType
        $room = Phong::create([
            'maLoaiPhong' => $this->singleRoomType->id,
            'tenPhong'    => 'P101',
            'tang'        => 1,
            'trangThai'   => 'Sẵn sàng',
        ]);

        // 2. Tạo đơn đặt phòng cũ với giá hiện hành (500000)
        $booking = Dat_Phong::create([
            'maKhachHang'   => $this->customer->khachHang->id,
            'ngayDat'       => Carbon::now()->subDays(5),
            'ngayNhanPhong' => Carbon::tomorrow(),
            'ngayTraPhong'  => Carbon::tomorrow()->addDays(2),
            'soLuongKhach'  => 1,
            'tienCoc'       => 300000,
            'trangThai'     => 'Đã xác nhận',
        ]);

        $bookingDetail = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $booking->id,
            'maPhong'        => $room->id,
            'giaPhongApDung' => 500000,
            'soLuongKhach'   => 1,
        ]);

        // 3. Quản lý cập nhật giá loại phòng lên 700000
        $response = $this->putJson('/api/v1/room-types/' . $this->singleRoomType->id, [
            'giaTieuChuan' => 700000,
        ]);
        $response->assertStatus(200);

        // 4. Kiểm tra snapshot đơn giá cũ trong chi_tiet_dat_phong vẫn là 500000 (BR01.8)
        $this->assertEquals(500000, $bookingDetail->fresh()->giaPhongApDung);
        $this->assertEquals(700000, $this->singleRoomType->fresh()->giaTieuChuan);
    }

    // ==========================================
    // 6. RÀNG BUỘC NGỪNG KINH DOANH (BR01.9 / 409 CONFLICT)
    // ==========================================

    public function test_cannot_retire_room_type_when_active_bookings_or_stays_exist(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Tạo phòng vật lý
        $room = Phong::create([
            'maLoaiPhong' => $this->singleRoomType->id,
            'tenPhong'    => 'P102',
            'tang'        => 1,
            'trangThai'   => 'Đang ở',
        ]);

        // 2. Tạo đơn đặt phòng chưa hoàn tất ('Đang ở')
        $booking = Dat_Phong::create([
            'maKhachHang'   => $this->customer->khachHang->id,
            'ngayDat'       => Carbon::now()->subDays(1),
            'ngayNhanPhong' => Carbon::yesterday(),
            'ngayTraPhong'  => Carbon::tomorrow(),
            'soLuongKhach'  => 1,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đang ở',
        ]);

        $detail = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $booking->id,
            'maPhong'        => $room->id,
            'giaPhongApDung' => 500000,
            'soLuongKhach'   => 1,
        ]);

        Luu_Tru::create([
            'maChiTiet'    => $detail->id,
            'thoiGianNhan' => Carbon::yesterday(),
            'thoiGianTra'  => Carbon::tomorrow(),
            'trangThai'    => 'Đang ở',
        ]);

        // 3. Cố gắng chuyển sang 'Ngừng kinh doanh'
        $response = $this->putJson('/api/v1/room-types/' . $this->singleRoomType->id, [
            'trangThai' => 'Ngừng kinh doanh',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Không thể ngừng kinh doanh loại phòng do vẫn còn phòng đang có khách lưu trú hoặc đơn đặt phòng chưa hoàn tất.',
            ]);

        // Trạng thái trong DB vẫn là 'Kinh doanh'
        $this->assertEquals('Kinh doanh', $this->singleRoomType->fresh()->trangThai);
    }

    public function test_can_retire_room_type_when_no_active_bookings(): void
    {
        Sanctum::actingAs($this->admin);

        // Tạo loại phòng không có phòng hoạt động hoặc đơn đặt phòng
        $newRoomType = Loai_Phong::create([
            'tenLoai'      => 'Temporary Type',
            'moTa'         => 'Loại phòng thử nghiệm',
            'giaTieuChuan' => 400000,
            'sucChuaToiDa' => 1,
            'trangThai'    => 'Kinh doanh',
        ]);

        $response = $this->putJson('/api/v1/room-types/' . $newRoomType->id, [
            'trangThai' => 'Ngừng kinh doanh',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'        => $newRoomType->id,
                    'trangThai' => 'Ngừng kinh doanh',
                ],
            ]);

        $this->assertEquals('Ngừng kinh doanh', $newRoomType->fresh()->trangThai);
    }

    // ==========================================
    // 7. DANH MỤC TIỆN NGHI (GET /amenities)
    // ==========================================

    public function test_authenticated_user_can_get_amenities_list(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/amenities');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Lấy danh mục tiện nghi thành công.',
            ])
            ->assertJsonStructure([
                'success',
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'tenTienNghi', 'moTa'],
                ],
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    // ==========================================
    // 8. DATABASE TRANSACTION ROLLBACK
    // ==========================================

    public function test_database_transaction_rollbacks_on_failure(): void
    {
        Sanctum::actingAs($this->admin);

        // Giả lập lỗi CSDL khi lưu bằng Model event saving
        Loai_Phong::saving(function ($model) {
            if ($model->tenLoai === 'Crash Room Type') {
                throw new \Exception('Simulated database write error');
            }
        });

        $payload = [
            'tenLoai'      => 'Crash Room Type',
            'moTa'         => 'Mô tả crash test',
            'giaTieuChuan' => 1000000,
            'sucChuaToiDa' => 2,
            'maTienNghi'   => [$this->amenityWifi->id],
        ];

        $response = $this->postJson('/api/v1/room-types', $payload);

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status'  => 500,
                'message' => 'Không thể tạo loại phòng do lỗi hệ thống.',
            ]);

        // Đảm bảo không có bản ghi nào được ghi vào CSDL (Rollback triệt để)
        $this->assertDatabaseMissing('loai_phong', [
            'tenLoai' => 'Crash Room Type',
        ]);
    }
}
