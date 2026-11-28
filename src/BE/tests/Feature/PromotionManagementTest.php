<?php

namespace Tests\Feature;

use App\Models\Khach_Hang;
use App\Models\Khuyen_Mai;
use App\Models\Nhan_Vien;
use App\Models\Tai_Khoan;
use Carbon\Carbon;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\VaiTroQuyenSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PromotionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $admin;
    protected Tai_Khoan $receptionist;
    protected Tai_Khoan $housekeeper;
    protected Tai_Khoan $customer;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Chạy Seeder nạp dữ liệu vai trò & quyền
        $this->seed(VaiTroSeeder::class);
        $this->seed(QuyenSeeder::class);
        $this->seed(VaiTroQuyenSeeder::class);

        // 2. Tạo tài khoản Quản lý
        $this->admin = Tai_Khoan::create([
            'tenDangNhap' => 'manager_promo',
            'password'    => Hash::make('AdminPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->admin->id,
            'hoTen'       => 'Trần Quản Lý Promo',
            'cccd'        => '001190003333',
            'ngaySinh'    => '1988-08-08',
            'soDienThoai' => '0988000333',
            'chucVu'      => 'Quản lý',
            'trangThai'   => 'Đang làm',
        ]);

        // 3. Tạo tài khoản Lễ tân
        $this->receptionist = Tai_Khoan::create([
            'tenDangNhap' => 'letan_promo',
            'password'    => Hash::make('ReceptionPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionist->id,
            'hoTen'       => 'Lê Lễ Tân Promo',
            'cccd'        => '001190004444',
            'ngaySinh'    => '1995-05-05',
            'soDienThoai' => '0988000444',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm',
        ]);

        // 4. Tạo tài khoản Buồng phòng
        $this->housekeeper = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong_promo',
            'password'    => Hash::make('HousekeepPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeper->id,
            'hoTen'       => 'Phạm Buồng Phòng Promo',
            'cccd'        => '001190005555',
            'ngaySinh'    => '1992-02-02',
            'soDienThoai' => '0988000555',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm',
        ]);

        // 5. Tạo tài khoản Khách hàng
        $this->customer = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang_promo',
            'password'    => Hash::make('CustomerPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Khach_Hang::create([
            'maTaiKhoan'  => $this->customer->id,
            'hoTen'       => 'Nguyễn Khách Hàng Promo',
            'cccd'        => '001190006666',
            'email'       => 'customer_promo@example.com',
            'soDienThoai' => '0988000666',
            'diaChi'      => '789 Đường Hoa Lan, Quận 1',
        ]);
    }

    /**
     * Test 1: Người dùng chưa đăng nhập không thể truy cập các endpoint quản lý khuyến mãi (401).
     */
    public function test_unauthenticated_user_cannot_access_promotions_endpoints(): void
    {
        $this->getJson('/api/v1/promotions')->assertStatus(401);
        $this->postJson('/api/v1/promotions', [])->assertStatus(401);
        $this->getJson('/api/v1/promotions/1')->assertStatus(401);
        $this->putJson('/api/v1/promotions/1', [])->assertStatus(401);
        $this->putJson('/api/v1/promotions/1/status', [])->assertStatus(401);
        $this->deleteJson('/api/v1/promotions/1')->assertStatus(401);
    }

    /**
     * Test 2: Các vai trò khác (Lễ tân, Buồng phòng, Khách hàng) nhận 403 Forbidden.
     */
    public function test_unauthorized_roles_cannot_access_promotions_endpoints(): void
    {
        $unauthorizedUsers = [$this->receptionist, $this->housekeeper, $this->customer];

        foreach ($unauthorizedUsers as $user) {
            Sanctum::actingAs($user);

            $this->getJson('/api/v1/promotions')
                ->assertStatus(403)
                ->assertJson(['success' => false, 'status' => 403]);

            $this->postJson('/api/v1/promotions', [
                'tenKhuyenMai'   => 'KM Test Quyền',
                'loaiKhuyenMai'  => 'Phần trăm',
                'giaTriGiam'     => 10,
                'ngayBatDau'     => '2026-12-01 00:00:00',
                'ngayKetThuc'    => '2026-12-31 23:59:59',
                'dieuKienApDung' => 'Đặt từ 1 đêm',
            ])->assertStatus(403)->assertJson(['success' => false, 'status' => 403]);

            $this->getJson('/api/v1/promotions/1')
                ->assertStatus(403)
                ->assertJson(['success' => false, 'status' => 403]);

            $this->putJson('/api/v1/promotions/1', [
                'tenKhuyenMai' => 'Đổi tên',
            ])->assertStatus(403)->assertJson(['success' => false, 'status' => 403]);

            $this->putJson('/api/v1/promotions/1/status', [
                'trangThai' => 'Ngừng áp dụng',
            ])->assertStatus(403)->assertJson(['success' => false, 'status' => 403]);

            $this->deleteJson('/api/v1/promotions/1')
                ->assertStatus(403)
                ->assertJson(['success' => false, 'status' => 403]);
        }
    }

    /**
     * Test 3: Quản lý lấy danh sách khuyến mãi kèm tìm kiếm, lọc và phân trang.
     */
    public function test_manager_can_view_promotions_list_with_pagination_and_filters(): void
    {
        Sanctum::actingAs($this->admin);

        Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi Giáng Sinh 2026',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 20,
            'ngayBatDau'     => Carbon::now()->subDays(5),
            'ngayKetThuc'    => Carbon::now()->addDays(20),
            'dieuKienApDung' => 'Đặt phòng từ 2 đêm',
            'trangThai'      => 'Đang áp dụng',
        ]);

        Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Chào hè rực rỡ',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => 100000,
            'ngayBatDau'     => Carbon::now()->addMonths(6),
            'ngayKetThuc'    => Carbon::now()->addMonths(7),
            'dieuKienApDung' => 'Áp dụng cho mọi loại phòng',
            'trangThai'      => 'Chưa áp dụng',
        ]);

        Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Khai trương cơ sở mới',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 30,
            'ngayBatDau'     => Carbon::now()->subMonths(3),
            'ngayKetThuc'    => Carbon::now()->subMonths(2),
            'dieuKienApDung' => 'Phòng Deluxe trở lên',
            'trangThai'      => 'Ngừng áp dụng',
        ]);

        // 1. Lấy danh sách mặc định có phân trang
        $res = $this->getJson('/api/v1/promotions?per_page=2');
        $res->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
            ])
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'tenKhuyenMai', 'loaiKhuyenMai', 'giaTriGiam', 'ngayBatDau', 'ngayKetThuc', 'dieuKienApDung', 'trangThai'],
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
        $this->assertCount(2, $res->json('data'));
        $this->assertEquals(3, $res->json('meta.total'));

        // 2. Lọc theo trạng thái
        $resFilter = $this->getJson('/api/v1/promotions?trangThai=Đang áp dụng');
        $resFilter->assertStatus(200);
        $this->assertCount(1, $resFilter->json('data'));
        $this->assertEquals('Ưu đãi Giáng Sinh 2026', $resFilter->json('data.0.tenKhuyenMai'));

        // 3. Tìm kiếm theo từ khóa
        $resSearch = $this->getJson('/api/v1/promotions?keyword=Chào hè');
        $resSearch->assertStatus(200);
        $this->assertCount(1, $resSearch->json('data'));
        $this->assertEquals('Chào hè rực rỡ', $resSearch->json('data.0.tenKhuyenMai'));

        // 4. Lọc theo loại khuyến mãi
        $resType = $this->getJson('/api/v1/promotions?loaiKhuyenMai=Tiền mặt');
        $resType->assertStatus(200);
        $this->assertCount(1, $resType->json('data'));

        // 5. Lọc theo hiệu lực còn hạn
        $resActive = $this->getJson('/api/v1/promotions?hieuLuc=con_han');
        $resActive->assertStatus(200);
        $this->assertCount(1, $resActive->json('data'));
        $this->assertEquals('Ưu đãi Giáng Sinh 2026', $resActive->json('data.0.tenKhuyenMai'));
    }

    /**
     * Test 4: Quản lý xem chi tiết khuyến mãi và xử lý 404 khi không tìm thấy.
     */
    public function test_manager_can_view_promotion_detail_and_404_when_not_found(): void
    {
        Sanctum::actingAs($this->admin);

        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi Đêm Trăng',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 15,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Áp dụng cho ngày trong tuần',
            'trangThai'      => 'Đang áp dụng',
        ]);

        $res = $this->getJson("/api/v1/promotions/{$promo->id}");
        $res->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'             => $promo->id,
                    'tenKhuyenMai'   => 'Ưu đãi Đêm Trăng',
                    'loaiKhuyenMai'  => 'Phần trăm',
                    'giaTriGiam'     => 15,
                    'dieuKienApDung' => 'Áp dụng cho ngày trong tuần',
                    'trangThai'      => 'Đang áp dụng',
                ],
            ]);

        // 404 khi ID không tồn tại
        $this->getJson('/api/v1/promotions/999999')
            ->assertStatus(404)
            ->assertJson(['success' => false, 'status' => 404]);
    }

    /**
     * Test 5: Tạo khuyến mãi phần trăm thành công (201).
     */
    public function test_manager_can_create_percentage_discount_promotion_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenKhuyenMai'   => 'Ưu đãi Black Friday',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 25,
            'ngayBatDau'     => '2026-11-25 00:00:00',
            'ngayKetThuc'    => '2026-11-30 23:59:59',
            'dieuKienApDung' => 'Đặt tối thiểu 2 đêm liên tiếp',
            'trangThai'      => 'Đang áp dụng',
        ];

        $res = $this->postJson('/api/v1/promotions', $payload);
        $res->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'data'    => [
                    'tenKhuyenMai'  => 'Ưu đãi Black Friday',
                    'loaiKhuyenMai' => 'Phần trăm',
                    'giaTriGiam'    => 25,
                    'trangThai'     => 'Đang áp dụng',
                ],
            ]);

        $this->assertDatabaseHas('khuyen_mai', [
            'tenKhuyenMai'  => 'Ưu đãi Black Friday',
            'loaiKhuyenMai' => 'Phần trăm',
            'giaTriGiam'    => 25,
        ]);
    }

    /**
     * Test 6: Tạo khuyến mãi tiền mặt thành công (201).
     */
    public function test_manager_can_create_cash_discount_promotion_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenKhuyenMai'   => 'Voucher Chào Bạn Mới',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => 150000,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đơn đặt phòng từ 1.000.000 VNĐ',
            'trangThai'      => 'Chưa áp dụng',
        ];

        $res = $this->postJson('/api/v1/promotions', $payload);
        $res->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'data'    => [
                    'tenKhuyenMai'  => 'Voucher Chào Bạn Mới',
                    'loaiKhuyenMai' => 'Tiền mặt',
                    'giaTriGiam'    => 150000,
                    'trangThai'     => 'Chưa áp dụng',
                ],
            ]);

        $this->assertDatabaseHas('khuyen_mai', [
            'tenKhuyenMai'  => 'Voucher Chào Bạn Mới',
            'loaiKhuyenMai' => 'Tiền mặt',
            'giaTriGiam'    => 150000,
        ]);
    }

    /**
     * Test 7: Validation 422 khi thiếu các trường bắt buộc.
     */
    public function test_create_promotion_fails_when_required_fields_missing(): void
    {
        Sanctum::actingAs($this->admin);

        $res = $this->postJson('/api/v1/promotions', []);
        $res->assertStatus(422)
            ->assertJson([
                'success' => false,
                'status'  => 422,
            ])
            ->assertJsonValidationErrors([
                'tenKhuyenMai',
                'loaiKhuyenMai',
                'giaTriGiam',
                'ngayBatDau',
                'ngayKetThuc',
                'dieuKienApDung',
            ]);
    }

    /**
     * Test 8: Validation 422 khi tên quá 100 ký tự hoặc chỉ chứa khoảng trắng.
     */
    public function test_create_promotion_fails_when_name_exceeds_100_chars_or_only_spaces(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Quá 100 ký tự
        $resLong = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => str_repeat('A', 101),
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt phòng từ 1 đêm',
        ]);
        $resLong->assertStatus(422)->assertJsonValidationErrors(['tenKhuyenMai']);

        // 2. Chỉ chứa khoảng trắng
        $resSpaces = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => '     ',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt phòng từ 1 đêm',
        ]);
        $resSpaces->assertStatus(422)->assertJsonValidationErrors(['tenKhuyenMai']);
    }

    /**
     * Test 9: Trùng tên chương trình khuyến mãi trả về 409 Conflict.
     */
    public function test_create_promotion_fails_with_duplicate_name_409(): void
    {
        Sanctum::actingAs($this->admin);

        Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Ưu đãi mùa thu',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-09-01 00:00:00',
            'ngayKetThuc'    => '2026-09-30 23:59:59',
            'dieuKienApDung' => 'Tất cả loại phòng',
            'trangThai'      => 'Đang áp dụng',
        ]);

        // Thử tạo với cùng tên (kể cả khác chữ hoa/thường hoặc thừa dấu cách)
        $res = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => '  Ưu Đãi Mùa Thu  ',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => 50000,
            'ngayBatDau'     => '2026-10-01 00:00:00',
            'ngayKetThuc'    => '2026-10-31 23:59:59',
            'dieuKienApDung' => 'Đặt phòng từ 2 đêm',
        ]);

        $res->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Tên chương trình khuyến mãi đã tồn tại trong hệ thống.',
            ]);
    }

    /**
     * Test 10: Validation 422 khi loại khuyến mãi không hợp lệ.
     */
    public function test_create_promotion_fails_when_discount_type_invalid(): void
    {
        Sanctum::actingAs($this->admin);

        $res = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Không Hợp Lệ',
            'loaiKhuyenMai'  => 'Tặng quà',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
        ]);
        $res->assertStatus(422)->assertJsonValidationErrors(['loaiKhuyenMai']);
    }

    /**
     * Test 11: Validation 422 khi mức giảm phần trăm vượt quá 100 hoặc <= 0.
     */
    public function test_create_promotion_fails_when_percentage_out_of_range(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Phần trăm > 100
        $resOver = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Giảm 101%',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 101,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
        ]);
        $resOver->assertStatus(422)->assertJsonValidationErrors(['giaTriGiam']);

        // 2. Phần trăm <= 0
        $resZero = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Giảm 0%',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 0,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
        ]);
        $resZero->assertStatus(422)->assertJsonValidationErrors(['giaTriGiam']);
    }

    /**
     * Test 12: Validation 422 khi mức giảm tiền mặt <= 0.
     */
    public function test_create_promotion_fails_when_cash_discount_zero_or_negative(): void
    {
        Sanctum::actingAs($this->admin);

        $res = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Tiền Mặt Âm',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => -10000,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
        ]);
        $res->assertStatus(422)->assertJsonValidationErrors(['giaTriGiam']);
    }

    /**
     * Test 13: Validation 422 khi ngày kết thúc trước ngày bắt đầu; chấp nhận after_or_equal.
     */
    public function test_date_range_validation_for_promotions(): void
    {
        Sanctum::actingAs($this->admin);

        // Ngày kết thúc trước ngày bắt đầu -> 422
        $resBefore = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Ngày Sai',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-10 00:00:00',
            'ngayKetThuc'    => '2026-12-05 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
        ]);
        $resBefore->assertStatus(422)->assertJsonValidationErrors(['ngayKetThuc']);

        // Ngày kết thúc bằng ngày bắt đầu -> 201
        $resEqual = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Trong 1 Ngày Flash Sale',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-10 12:00:00',
            'ngayKetThuc'    => '2026-12-10 12:00:00',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
        ]);
        $resEqual->assertStatus(201);
    }

    /**
     * Test 14: Validation 422 khi điều kiện áp dụng vượt quá 100 ký tự.
     */
    public function test_create_promotion_fails_when_condition_exceeds_100_chars(): void
    {
        Sanctum::actingAs($this->admin);

        $res = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Điều Kiện Dài',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => str_repeat('D', 101),
        ]);
        $res->assertStatus(422)->assertJsonValidationErrors(['dieuKienApDung']);
    }

    /**
     * Test 15: Validation 422 khi trạng thái không thuộc danh sách hợp lệ.
     */
    public function test_create_promotion_fails_when_status_invalid(): void
    {
        Sanctum::actingAs($this->admin);

        $res = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Trạng Thái Sai',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
            'trangThai'      => 'Đã hoàn tất',
        ]);
        $res->assertStatus(422)->assertJsonValidationErrors(['trangThai']);
    }

    /**
     * Test 16: Quản lý cập nhật thông tin chương trình khuyến mãi thành công (200).
     */
    public function test_manager_can_update_promotion_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'KM Gốc Ban Đầu',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-15 23:59:59',
            'dieuKienApDung' => 'Tất cả đơn đặt phòng',
            'trangThai'      => 'Chưa áp dụng',
        ]);

        $res = $this->putJson("/api/v1/promotions/{$promo->id}", [
            'tenKhuyenMai'   => 'KM Sau Khi Cập Nhật',
            'giaTriGiam'     => 18,
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'trangThai'      => 'Đang áp dụng',
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'           => $promo->id,
                    'tenKhuyenMai' => 'KM Sau Khi Cập Nhật',
                    'giaTriGiam'   => 18,
                    'trangThai'    => 'Đang áp dụng',
                ],
            ]);

        $this->assertDatabaseHas('khuyen_mai', [
            'id'           => $promo->id,
            'tenKhuyenMai' => 'KM Sau Khi Cập Nhật',
            'giaTriGiam'   => 18,
            'trangThai'    => 'Đang áp dụng',
        ]);
    }

    /**
     * Test 17: Cập nhật khuyến mãi trả về 409 khi đổi tên trùng với khuyến mãi khác.
     */
    public function test_update_promotion_fails_with_duplicate_name_of_another(): void
    {
        Sanctum::actingAs($this->admin);

        Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Khuyến Mãi A',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
            'trangThai'      => 'Đang áp dụng',
        ]);

        $promoB = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'Khuyến Mãi B',
            'loaiKhuyenMai'  => 'Tiền mặt',
            'giaTriGiam'     => 50000,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
            'trangThai'      => 'Đang áp dụng',
        ]);

        // Đổi tên B thành tên A -> 409
        $res = $this->putJson("/api/v1/promotions/{$promoB->id}", [
            'tenKhuyenMai' => 'Khuyến Mãi A',
        ]);

        $res->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);

        // Cập nhật lại chính tên B trên B -> 200 (không bị 409)
        $resSelf = $this->putJson("/api/v1/promotions/{$promoB->id}", [
            'tenKhuyenMai' => 'Khuyến Mãi B',
            'giaTriGiam'   => 60000,
        ]);
        $resSelf->assertStatus(200);
    }

    /**
     * Test 18: Quản lý cập nhật nhanh trạng thái khuyến mãi (PUT /status).
     */
    public function test_manager_can_update_promotion_status(): void
    {
        Sanctum::actingAs($this->admin);

        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'KM Cần Đổi Trạng Thái',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 10,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
            'trangThai'      => 'Chưa áp dụng',
        ]);

        $res = $this->putJson("/api/v1/promotions/{$promo->id}/status", [
            'trangThai' => 'Ngừng áp dụng',
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'        => $promo->id,
                    'trangThai' => 'Ngừng áp dụng',
                ],
            ]);

        $this->assertEquals('Ngừng áp dụng', $promo->fresh()->trangThai);

        // Thử trạng thái không hợp lệ -> 422
        $resInvalid = $this->putJson("/api/v1/promotions/{$promo->id}/status", [
            'trangThai' => 'Đã kết thúc vĩnh viễn',
        ]);
        $resInvalid->assertStatus(422)->assertJsonValidationErrors(['trangThai']);
    }

    /**
     * Test 19: Chặn xóa cứng chương trình khuyến mãi (DELETE /promotions/{id} trả về 405).
     */
    public function test_promotions_cannot_be_hard_deleted_405(): void
    {
        Sanctum::actingAs($this->admin);

        $promo = Khuyen_Mai::create([
            'tenKhuyenMai'   => 'KM Không Được Xóa Cứng',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 15,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
            'trangThai'      => 'Đang áp dụng',
        ]);

        $res = $this->deleteJson("/api/v1/promotions/{$promo->id}");
        $res->assertStatus(405)
            ->assertJson([
                'success' => false,
                'status'  => 405,
            ]);

        $this->assertDatabaseHas('khuyen_mai', [
            'id' => $promo->id,
        ]);
    }

    /**
     * Test 20: Rollback Transaction và ghi log 500 khi CSDL gặp sự cố.
     */
    public function test_database_transaction_rollbacks_on_failure(): void
    {
        Sanctum::actingAs($this->admin);

        // Giả lập lỗi DB transaction bằng cách can thiệp DB::commit hoặc ném Exception trong event
        Khuyen_Mai::creating(function () {
            throw new \Exception('Cố tình kích hoạt ngoại lệ CSDL để kiểm tra transaction rollback.');
        });

        $res = $this->postJson('/api/v1/promotions', [
            'tenKhuyenMai'   => 'KM Gây Lỗi Rollback',
            'loaiKhuyenMai'  => 'Phần trăm',
            'giaTriGiam'     => 15,
            'ngayBatDau'     => '2026-12-01 00:00:00',
            'ngayKetThuc'    => '2026-12-31 23:59:59',
            'dieuKienApDung' => 'Đặt từ 1 đêm',
        ]);

        $res->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status'  => 500,
            ]);

        $this->assertDatabaseMissing('khuyen_mai', [
            'tenKhuyenMai' => 'KM Gây Lỗi Rollback',
        ]);
    }
}
