<?php

namespace Tests\Feature;

use App\Models\Khach_Hang;
use App\Models\Nhan_Vien;
use App\Models\Quyen;
use App\Models\Tai_Khoan;
use App\Models\Vai_Tro;
use App\Models\Vai_Tro_Quyen;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\VaiTroQuyenSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $admin;
    protected Tai_Khoan $receptionist;
    protected Tai_Khoan $housekeeper;
    protected Tai_Khoan $customer;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Chạy Seeder nạp dữ liệu vai trò, quyền và phân quyền mẫu
        $this->seed(VaiTroSeeder::class);
        $this->seed(QuyenSeeder::class);
        $this->seed(VaiTroQuyenSeeder::class);

        // 2. Tạo tài khoản Quản lý (Admin)
        $this->admin = Tai_Khoan::create([
            'tenDangNhap' => 'admin_test',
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

        // 3. Tạo tài khoản Lễ tân
        $this->receptionist = Tai_Khoan::create([
            'tenDangNhap' => 'letan_test',
            'password'    => Hash::make('LeTanPass123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionist->id,
            'hoTen'       => 'Lê Thị Lễ Tân',
            'cccd'        => '001190002222',
            'ngaySinh'    => '1995-02-02',
            'soDienThoai' => '0988000222',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm',
        ]);

        // 4. Tạo tài khoản Buồng phòng
        $this->housekeeper = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong_test',
            'password'    => Hash::make('BuongPhong123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeper->id,
            'hoTen'       => 'Hoàng Buồng Phòng',
            'cccd'        => '001190003333',
            'ngaySinh'    => '1992-03-03',
            'soDienThoai' => '0988000333',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm',
        ]);

        // 5. Tạo tài khoản Khách hàng
        $this->customer = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang_test',
            'password'    => Hash::make('KhachHang123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Khach_Hang::create([
            'maTaiKhoan'  => $this->customer->id,
            'hoTen'       => 'Phạm Khách Hàng',
            'cccd'        => '001190004444',
            'email'       => 'khachhang@example.com',
            'soDienThoai' => '0988000444',
            'diaChi'      => '123 Đường ABC',
        ]);
    }

    /**
     * Kịch bản 1: Chưa đăng nhập không thể truy cập các endpoint roles-permissions (401).
     */
    public function test_unauthenticated_user_cannot_access_roles_permissions(): void
    {
        $responseGet = $this->getJson('/api/v1/roles-permissions');
        $responseGet->assertStatus(401);

        $responsePut = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
            'maQuyen'  => [1, 2],
        ]);
        $responsePut->assertStatus(401);
    }

    /**
     * Kịch bản 2: Các vai trò không phải Quản lý bị từ chối truy cập (403 Forbidden).
     */
    public function test_unauthorized_roles_cannot_access_roles_permissions(): void
    {
        // 1. Khách hàng
        Sanctum::actingAs($this->customer);
        $resCustomer = $this->getJson('/api/v1/roles-permissions');
        $resCustomer->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
            ]);

        // 2. Lễ tân
        Sanctum::actingAs($this->receptionist);
        $resReceptionist = $this->getJson('/api/v1/roles-permissions');
        $resReceptionist->assertStatus(403);

        $resPutReceptionist = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
            'maQuyen'  => [1, 2],
        ]);
        $resPutReceptionist->assertStatus(403);

        // 3. Buồng phòng
        Sanctum::actingAs($this->housekeeper);
        $resHousekeeper = $this->getJson('/api/v1/roles-permissions');
        $resHousekeeper->assertStatus(403);
    }

    /**
     * Kịch bản 3: Quản lý xem danh sách vai trò và ma trận quyền thành công (200 OK).
     */
    public function test_manager_can_view_roles_and_permissions_matrix(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/roles-permissions');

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
                    'roles' => [
                        '*' => [
                            'id',
                            'tenVaiTro',
                            'moTa',
                            'maQuyen',
                            'quyen',
                        ],
                    ],
                    'permissions' => [
                        '*' => [
                            'id',
                            'tenQuyen',
                            'moTa',
                        ],
                    ],
                ],
            ]);

        // Kiểm tra có đủ 4 vai trò và 16 quyền
        $this->assertCount(4, $response->json('data.roles'));
        $this->assertCount(16, $response->json('data.permissions'));
    }

    /**
     * Kịch bản 4: Quản lý lọc xem phân quyền theo mã vai trò cụ thể.
     */
    public function test_manager_can_filter_roles_permissions_by_role_id(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/roles-permissions?maVaiTro=2');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
            ]);

        $roles = $response->json('data.roles');
        $this->assertCount(1, $roles);
        $this->assertEquals(2, $roles[0]['id']);
        $this->assertEquals('Lễ tân', $roles[0]['tenVaiTro']);
    }

    /**
     * Kịch bản 5: Quản lý cập nhật tập quyền cho vai trò Lễ tân thành công (200 OK).
     */
    public function test_manager_can_update_role_permissions_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $newPermissions = [2, 3, 5, 6];

        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
            'maQuyen'  => $newPermissions,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Cập nhật phân quyền cho vai trò thành công.',
                'data'    => [
                    'maQuyen'   => $newPermissions,
                    'tongQuyen' => 4,
                ],
            ]);

        // Xác minh trong CSDL: bảng pivot vai_tro_quyen khớp chính xác
        $savedPermissions = Vai_Tro_Quyen::where('maVaiTro', 2)->pluck('maQuyen')->toArray();
        sort($savedPermissions);
        sort($newPermissions);
        $this->assertEquals($newPermissions, $savedPermissions);

        // Đảm bảo không có bản ghi trùng lặp
        $this->assertCount(4, $savedPermissions);
    }

    /**
     * Kịch bản 6: Cập nhật thất bại khi thiếu thông tin bắt buộc (422 Unprocessable Entity).
     */
    public function test_update_permissions_fails_when_required_fields_missing(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Thiếu toàn bộ payload
        $resEmpty = $this->putJson('/api/v1/roles-permissions', []);
        $resEmpty->assertStatus(422)
            ->assertJson([
                'success' => false,
                'status'  => 422,
            ])
            ->assertJsonValidationErrors(['maVaiTro', 'maQuyen']);

        // 2. Thiếu maVaiTro
        $resMissingRole = $this->putJson('/api/v1/roles-permissions', [
            'maQuyen' => [1, 2],
        ]);
        $resMissingRole->assertStatus(422)
            ->assertJsonValidationErrors(['maVaiTro']);

        // 3. Thiếu maQuyen
        $resMissingPerms = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
        ]);
        $resMissingPerms->assertStatus(422)
            ->assertJsonValidationErrors(['maQuyen']);
    }

    /**
     * Kịch bản 7: Cập nhật thất bại khi kiểu dữ liệu không hợp lệ (422 Unprocessable Entity).
     */
    public function test_update_permissions_fails_with_invalid_data_types(): void
    {
        Sanctum::actingAs($this->admin);

        // maVaiTro không phải số, maQuyen không phải mảng
        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 'khong_hop_le',
            'maQuyen'  => 'chuoi_khong_phai_mang',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['maVaiTro', 'maQuyen']);
    }

    /**
     * Kịch bản 8: Cập nhật trả về 404 khi mã vai trò không tồn tại trong hệ thống.
     */
    public function test_update_permissions_returns_404_when_role_not_found(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 99999, // Không tồn tại
            'maQuyen'  => [1, 2],
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
                'message' => 'Không tìm thấy vai trò trong hệ thống.',
            ]);
    }

    /**
     * Kịch bản 9: Cập nhật thất bại khi danh sách mã quyền chứa giá trị trùng lặp (422).
     */
    public function test_update_permissions_fails_when_permissions_contain_duplicates(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
            'maQuyen'  => [2, 3, 2], // Trùng lặp mã quyền 2
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['maQuyen']);

        $this->assertStringContainsString('trùng lặp', $response->json('errors.maQuyen.0'));
    }

    /**
     * Kịch bản 10: Cập nhật thất bại khi mã quyền không tồn tại trong hệ thống (422).
     */
    public function test_update_permissions_fails_when_permission_id_not_exist(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
            'maQuyen'  => [1, 9999], // 9999 không tồn tại
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['maQuyen']);

        $this->assertStringContainsString('không tồn tại', $response->json('errors.maQuyen.0'));
    }

    /**
     * Kịch bản 11: Chặn Admin gỡ bỏ toàn bộ quyền của vai trò Quản lý (409 Conflict).
     */
    public function test_cannot_remove_all_permissions_from_manager_role(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 1, // Vai trò Quản lý
            'maQuyen'  => [], // Rỗng
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);

        $this->assertStringContainsString('Không thể gỡ bỏ toàn bộ quyền', $response->json('message'));
    }

    /**
     * Kịch bản 12: Chặn Admin gỡ bỏ quyền quản trị hệ thống AUTH_MANAGE khỏi vai trò Quản lý (409 Conflict).
     */
    public function test_cannot_remove_auth_manage_permission_from_manager_role(): void
    {
        Sanctum::actingAs($this->admin);

        // Tập quyền không có AUTH_MANAGE (id = 1)
        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 1,
            'maQuyen'  => [2, 3, 4],
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
            ]);

        $this->assertStringContainsString('AUTH_MANAGE', $response->json('message'));

        // Đảm bảo trong CSDL quyền của Quản lý vẫn còn nguyên vẹn
        $adminPerms = Vai_Tro_Quyen::where('maVaiTro', 1)->pluck('maQuyen')->toArray();
        $this->assertContains(1, $adminPerms);
    }

    /**
     * Kịch bản 13: Cập nhật lại tập quyền giống hiện tại thành công không gây lỗi hay trùng lặp.
     */
    public function test_updating_with_same_permission_set_is_idempotent(): void
    {
        Sanctum::actingAs($this->admin);

        $currentPerms = Vai_Tro_Quyen::where('maVaiTro', 3)->pluck('maQuyen')->toArray();

        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 3,
            'maQuyen'  => $currentPerms,
        ]);

        $response->assertStatus(200);

        $afterPerms = Vai_Tro_Quyen::where('maVaiTro', 3)->pluck('maQuyen')->toArray();
        $this->assertEquals($currentPerms, $afterPerms);
    }

    /**
     * Kịch bản 14: Hiệu lực tức thời - Gán vai trò cho người dùng qua UC11 thu hồi token ngay lập tức (BR08.15).
     */
    public function test_user_role_change_via_uc11_revokes_tokens_immediately(): void
    {
        Sanctum::actingAs($this->admin);

        // Tạo token truy cập cho lễ tân
        $token = $this->receptionist->createToken('test_token')->plainTextToken;
        $this->assertCount(1, $this->receptionist->tokens);

        // Cập nhật đổi vai trò của lễ tân sang Buồng phòng qua API UC11
        $response = $this->putJson("/api/v1/accounts/{$this->receptionist->id}", [
            'vaiTro' => 'Buồng phòng',
        ]);

        $response->assertStatus(200);

        // BR08.15: Token của tài khoản bị thu hồi lập tức
        $this->receptionist->refresh();
        $this->assertCount(0, $this->receptionist->tokens);
        $this->assertEquals('Buồng phòng', $this->receptionist->vaiTro);
    }

    /**
     * Kịch bản 15: Quyền mới có hiệu lực tức thời qua helper hasPermission (BR08.15).
     */
    public function test_permission_change_applies_immediately(): void
    {
        Sanctum::actingAs($this->admin);

        // Ban đầu Lễ tân có quyền BOOKING_CREATE
        $this->assertTrue($this->receptionist->hasPermission('BOOKING_CREATE'));

        // Thu hồi quyền BOOKING_CREATE (id = 4) khỏi Lễ tân
        $newPerms = [2, 3]; // Chỉ còn ROOM_VIEW, ROOM_MANAGE
        $response = $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
            'maQuyen'  => $newPerms,
        ]);
        $response->assertStatus(200);

        // Kiểm tra tức thời: Lễ tân không còn quyền BOOKING_CREATE nữa
        $this->assertFalse($this->receptionist->hasPermission('BOOKING_CREATE'));
        $this->assertTrue($this->receptionist->hasPermission('ROOM_VIEW'));

        // Cấp lại quyền BOOKING_CREATE
        $this->putJson('/api/v1/roles-permissions', [
            'maVaiTro' => 2,
            'maQuyen'  => [2, 3, 4],
        ])->assertStatus(200);

        // Lễ tân ngay lập tức có lại quyền BOOKING_CREATE
        $this->assertTrue($this->receptionist->hasPermission('BOOKING_CREATE'));
    }

    /**
     * Kịch bản 16: Rollback giao dịch khi gặp sự cố, giữ nguyên cấu hình cũ.
     */
    public function test_database_transaction_rollbacks_on_failure(): void
    {
        Sanctum::actingAs($this->admin);

        $initialPerms = Vai_Tro_Quyen::where('maVaiTro', 2)->pluck('maQuyen')->toArray();

        // Giả lập lỗi CSDL bằng cách trigger query lỗi trong transaction
        DB::shouldReceive('beginTransaction')->once();
        DB::shouldReceive('rollBack')->once();

        // Gọi method update trực tiếp với request hợp lệ
        $request = \Mockery::mock(\App\Http\Requests\Vai_Tro_QuyenRequest::class);
        $request->shouldReceive('input')->with('maVaiTro')->andReturn(2);
        $request->shouldReceive('input')->with('maQuyen', [])->andReturn([2, 3]);
        $request->shouldReceive('user')->andReturn($this->admin);
        $request->shouldReceive('ip')->andReturn('127.0.0.1');

        $controller = new \App\Http\Controllers\Vai_Tro_QuyenController();
        $response = $controller->update($request);

        $this->assertEquals(500, $response->getStatusCode());
    }
}
