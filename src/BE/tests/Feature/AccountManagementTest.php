<?php

namespace Tests\Feature;

use App\Models\Khach_Hang;
use App\Models\Nhan_Vien;
use App\Models\Tai_Khoan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $admin;
    protected Tai_Khoan $receptionist;
    protected Tai_Khoan $customer;
    protected Tai_Khoan $housekeeper;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Khởi tạo tài khoản Quản lý (Admin)
        $this->admin = Tai_Khoan::create([
            'tenDangNhap' => 'admin',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->admin->id,
            'hoTen'       => 'Trần Văn Quản Lý',
            'cccd'        => '001190005555',
            'ngaySinh'    => '1990-05-15',
            'soDienThoai' => '0988777666',
            'chucVu'      => 'Quản lý',
            'trangThai'   => 'Đang làm',
        ]);

        // 2. Khởi tạo tài khoản Lễ tân
        $this->receptionist = Tai_Khoan::create([
            'tenDangNhap' => 'letan01',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionist->id,
            'hoTen'       => 'Nguyễn Thị Lễ Tân',
            'cccd'        => '001192003333',
            'ngaySinh'    => '1995-08-20',
            'soDienThoai' => '0911222333',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm',
        ]);

        // 3. Khởi tạo tài khoản Buồng phòng
        $this->housekeeper = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong01',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeper->id,
            'hoTen'       => 'Lê Văn Buồng Phòng',
            'cccd'        => '001193004444',
            'ngaySinh'    => '1992-03-10',
            'soDienThoai' => '0933444555',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm',
        ]);

        // 4. Khởi tạo tài khoản Khách hàng
        $this->customer = Tai_Khoan::create([
            'tenDangNhap' => 'khachhang01',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        Khach_Hang::create([
            'maTaiKhoan'  => $this->customer->id,
            'hoTen'       => 'Hoàng Minh Khách',
            'cccd'        => '001200000001',
            'email'       => 'hoangminh@example.com',
            'soDienThoai' => '0901112222',
            'diaChi'      => '123 Nguyễn Huệ, Quận 1, TP.HCM',
        ]);
    }

    /**
     * Test Case 1: Người dùng chưa đăng nhập không thể truy cập bất kỳ endpoint accounts nào (401 Unauthorized).
     */
    public function test_unauthenticated_user_cannot_access_accounts_endpoints(): void
    {
        $this->getJson('/api/v1/accounts')->assertStatus(401);
        $this->postJson('/api/v1/accounts', [])->assertStatus(401);
        $this->getJson('/api/v1/accounts/' . $this->customer->id)->assertStatus(401);
        $this->putJson('/api/v1/accounts/' . $this->customer->id, [])->assertStatus(401);
        $this->putJson('/api/v1/accounts/' . $this->customer->id . '/status', [])->assertStatus(401);
    }

    /**
     * Test Case 2: Người dùng có vai trò không phải Quản lý bị từ chối truy cập (403 Forbidden).
     */
    public function test_unauthorized_roles_cannot_access_accounts(): void
    {
        // 1. Khách hàng
        Sanctum::actingAs($this->customer);
        $this->getJson('/api/v1/accounts')->assertStatus(403);
        $this->postJson('/api/v1/accounts', ['tenDangNhap' => 'test'])->assertStatus(403);

        // 2. Lễ tân
        Sanctum::actingAs($this->receptionist);
        $this->getJson('/api/v1/accounts')->assertStatus(403);

        // 3. Buồng phòng
        Sanctum::actingAs($this->housekeeper);
        $this->getJson('/api/v1/accounts')->assertStatus(403);
    }

    /**
     * Test Case 3: Quản lý lấy danh sách tài khoản thành công kèm phân trang và không lộ mật khẩu.
     */
    public function test_manager_can_view_accounts_list_without_password_leak(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/accounts');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Lấy danh sách tài khoản thành công.',
            ])
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'tenDangNhap',
                        'trangThai',
                        'vaiTro',
                        'hoTen',
                    ],
                ],
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ]);

        // Kiểm tra tuyệt đối không trả về mật khẩu thô hoặc băm
        $data = $response->json('data');
        $this->assertNotEmpty($data);
        foreach ($data as $item) {
            $this->assertArrayNotHasKey('password', $item);
            $this->assertArrayNotHasKey('hash_password', $item);
            $this->assertArrayNotHasKey('remember_token', $item);
        }
    }

    /**
     * Test Case 4: Quản lý lọc tài khoản theo vai trò và trạng thái.
     */
    public function test_manager_can_filter_accounts_by_role_and_status(): void
    {
        Sanctum::actingAs($this->admin);

        // Lọc vai trò Khách hàng
        $resCustomer = $this->getJson('/api/v1/accounts?vaiTro=Khách hàng');
        $resCustomer->assertStatus(200);
        foreach ($resCustomer->json('data') as $account) {
            $this->assertEquals('Khách hàng', $account['vaiTro']);
        }

        // Lọc vai trò Lễ tân
        $resReceptionist = $this->getJson('/api/v1/accounts?vaiTro=Lễ tân');
        $resReceptionist->assertStatus(200);
        foreach ($resReceptionist->json('data') as $account) {
            $this->assertEquals('Lễ tân', $account['vaiTro']);
        }

        // Lọc trạng thái Hoạt động
        $resActive = $this->getJson('/api/v1/accounts?trangThai=Hoạt động');
        $resActive->assertStatus(200);
        foreach ($resActive->json('data') as $account) {
            $this->assertEquals('Hoạt động', $account['trangThai']);
        }
    }

    /**
     * Test Case 5: Quản lý tìm kiếm tài khoản theo từ khóa (tên đăng nhập, họ tên, email, SĐT).
     */
    public function test_manager_can_search_accounts_by_keyword(): void
    {
        Sanctum::actingAs($this->admin);

        // Tìm theo tên đăng nhập
        $res1 = $this->getJson('/api/v1/accounts?keyword=letan01');
        $res1->assertStatus(200);
        $this->assertCount(1, $res1->json('data'));
        $this->assertEquals('letan01', $res1->json('data.0.tenDangNhap'));

        // Tìm theo họ tên
        $res2 = $this->getJson('/api/v1/accounts?keyword=Hoàng Minh Khách');
        $res2->assertStatus(200);
        $this->assertCount(1, $res2->json('data'));
        $this->assertEquals('khachhang01', $res2->json('data.0.tenDangNhap'));

        // Tìm kiếm không có kết quả
        $res3 = $this->getJson('/api/v1/accounts?keyword=khong_ton_tai_xyz');
        $res3->assertStatus(200);
        $this->assertCount(0, $res3->json('data'));
    }

    /**
     * Test Case 6: Quản lý xem chi tiết tài khoản hợp lệ (200) và không tồn tại (404).
     */
    public function test_manager_can_view_account_detail(): void
    {
        Sanctum::actingAs($this->admin);

        // Tài khoản tồn tại
        $response = $this->getJson('/api/v1/accounts/' . $this->customer->id);
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'          => $this->customer->id,
                    'tenDangNhap' => 'khachhang01',
                    'vaiTro'      => 'Khách hàng',
                ],
            ]);
        $this->assertArrayNotHasKey('password', $response->json('data'));

        // Tài khoản không tồn tại
        $res404 = $this->getJson('/api/v1/accounts/999999');
        $res404->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
            ]);
    }

    /**
     * Test Case 7: Quản lý tạo tài khoản Khách hàng mới thành công (201 Created).
     */
    public function test_manager_can_create_customer_account_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'newcustomer2026',
            'password'    => 'SecurePass123@',
            'vaiTro'      => 'Khách hàng',
            'hoTen'       => 'Võ Thị Khách Mới',
            'email'       => 'vothimoi@example.com',
            'soDienThoai' => '0988111222',
            'cccd'        => '001202600001',
            'diaChi'      => '456 Hai Bà Trưng, Đà Nẵng',
        ];

        $response = $this->postJson('/api/v1/accounts', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'message' => 'Tạo tài khoản thành công.',
                'data'    => [
                    'tenDangNhap' => 'newcustomer2026',
                    'vaiTro'      => 'Khách hàng',
                    'trangThai'   => 'Hoạt động',
                ],
            ]);

        $this->assertArrayNotHasKey('password', $response->json('data'));

        // Xác minh CSDL đã có tài khoản và hồ sơ khách hàng
        $account = Tai_Khoan::where('tenDangNhap', 'newcustomer2026')->first();
        $this->assertNotNull($account);
        $this->assertTrue(Hash::check('SecurePass123@', $account->password));

        $khachHang = Khach_Hang::where('maTaiKhoan', $account->id)->first();
        $this->assertNotNull($khachHang);
        $this->assertEquals('Võ Thị Khách Mới', $khachHang->hoTen);
        $this->assertEquals('vothimoi@example.com', $khachHang->email);

        // Xác minh tài khoản mới có thể đăng nhập bằng AuthController
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'tenDangNhap' => 'newcustomer2026',
            'password'    => 'SecurePass123@',
        ]);
        $loginResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'user' => [
                        'tenDangNhap' => 'newcustomer2026',
                        'vaiTro'      => 'Khách hàng',
                    ],
                ],
            ]);
    }

    /**
     * Test Case 8: Quản lý tạo tài khoản Nhân viên mới (Lễ tân/Buồng phòng) thành công (201 Created).
     */
    public function test_manager_can_create_staff_account_successfully(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'letan_moi',
            'password'    => 'SecurePass123@',
            'vaiTro'      => 'Lễ tân',
            'hoTen'       => 'Ngô Văn Tân',
            'soDienThoai' => '0977888999',
            'cccd'        => '001198007777',
            'ngaySinh'    => '1998-11-12',
        ];

        $response = $this->postJson('/api/v1/accounts', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'data'    => [
                    'tenDangNhap' => 'letan_moi',
                    'vaiTro'      => 'Lễ tân',
                ],
            ]);

        $account = Tai_Khoan::where('tenDangNhap', 'letan_moi')->first();
        $this->assertNotNull($account);
        $nhanVien = Nhan_Vien::where('maTaiKhoan', $account->id)->first();
        $this->assertNotNull($nhanVien);
        $this->assertEquals('Ngô Văn Tân', $nhanVien->hoTen);
        $this->assertEquals('Lễ tân', $nhanVien->chucVu);
    }

    /**
     * Test Case 9: Tạo tài khoản thất bại khi thiếu thông tin bắt buộc (422 Unprocessable Entity).
     */
    public function test_create_account_fails_when_required_fields_missing(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->postJson('/api/v1/accounts', []);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'status'  => 422,
                'message' => 'Dữ liệu gửi lên không hợp lệ.',
            ])
            ->assertJsonValidationErrors(['tenDangNhap', 'password', 'vaiTro', 'hoTen', 'soDienThoai']);

        // Thiếu email đối với khách hàng
        $resCustomer = $this->postJson('/api/v1/accounts', [
            'tenDangNhap' => 'khach_no_email',
            'password'    => 'Password123@',
            'vaiTro'      => 'Khách hàng',
            'hoTen'       => 'Tên Khách',
            'soDienThoai' => '0909999888',
        ]);
        $resCustomer->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test Case 10: Tạo tài khoản thất bại khi trùng tên đăng nhập (422 Unprocessable Entity).
     */
    public function test_create_account_fails_with_duplicate_username(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'admin', // Đã tồn tại
            'password'    => 'NewPass123@',
            'vaiTro'      => 'Quản lý',
            'hoTen'       => 'Quản lý thứ hai',
            'soDienThoai' => '0988000111',
            'cccd'        => '001199009999',
        ];

        $response = $this->postJson('/api/v1/accounts', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['tenDangNhap']);
    }

    /**
     * Test Case 11: Tạo tài khoản thất bại khi trùng email hoặc CCCD (422 Unprocessable Entity).
     */
    public function test_create_account_fails_with_duplicate_email_or_cccd(): void
    {
        Sanctum::actingAs($this->admin);

        // Trùng email khách hàng
        $resEmail = $this->postJson('/api/v1/accounts', [
            'tenDangNhap' => 'duplicate_email_user',
            'password'    => 'Password123@',
            'vaiTro'      => 'Khách hàng',
            'hoTen'       => 'Khách trùng email',
            'email'       => 'hoangminh@example.com', // Của $this->customer
            'soDienThoai' => '0944555666',
        ]);
        $resEmail->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        // Trùng CCCD nhân viên
        $resCccd = $this->postJson('/api/v1/accounts', [
            'tenDangNhap' => 'duplicate_cccd_user',
            'password'    => 'Password123@',
            'vaiTro'      => 'Lễ tân',
            'hoTen'       => 'Lễ tân trùng cccd',
            'cccd'        => '001190005555', // Của $this->admin
            'soDienThoai' => '0944555777',
        ]);
        $resCccd->assertStatus(422)
            ->assertJsonValidationErrors(['cccd']);
    }

    /**
     * Test Case 12: Quản lý cập nhật thông tin tài khoản hợp lệ (200 OK).
     */
    public function test_manager_can_update_account_info_and_role(): void
    {
        Sanctum::actingAs($this->admin);

        $oldHash = $this->receptionist->password;

        $payload = [
            'hoTen'       => 'Nguyễn Thị Lễ Tân Cập Nhật',
            'soDienThoai' => '0911888999',
            'vaiTro'      => 'Quản lý', // Thăng chức lên Quản lý
        ];

        $response = $this->putJson('/api/v1/accounts/' . $this->receptionist->id, $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Cập nhật tài khoản thành công.',
                'data'    => [
                    'id'     => $this->receptionist->id,
                    'vaiTro' => 'Quản lý',
                    'hoTen'  => 'Nguyễn Thị Lễ Tân Cập Nhật',
                ],
            ]);

        // Mật khẩu không gửi thì không bị đổi
        $this->receptionist->refresh();
        $this->assertEquals($oldHash, $this->receptionist->password);
    }

    /**
     * Test Case 13: Quản lý cập nhật mật khẩu cho tài khoản, mật khẩu mới được băm và đăng nhập thành công.
     */
    public function test_manager_can_update_password_and_hash_is_updated(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/accounts/' . $this->customer->id, [
            'password' => 'NewPassword999@',
        ]);

        $response->assertStatus(200);

        // Mật khẩu mới băm đúng và đăng nhập được
        $this->customer->refresh();
        $this->assertTrue(Hash::check('NewPassword999@', $this->customer->password));

        $loginRes = $this->postJson('/api/v1/auth/login', [
            'tenDangNhap' => 'khachhang01',
            'password'    => 'NewPassword999@',
        ]);
        $loginRes->assertStatus(200);
    }

    /**
     * Test Case 14: Quản lý khóa tài khoản khác, hệ thống lập tức thu hồi phiên (BR08.12).
     */
    public function test_manager_can_lock_account_and_revoke_sanctum_tokens_immediately(): void
    {
        // 1. Cấp token thật cho tài khoản khách hàng
        $token = $this->customer->createToken('test_token')->plainTextToken;

        // Xác minh token đang hoạt động bình thường
        $meResponse = $this->withToken($token)->getJson('/api/v1/auth/me');
        $meResponse->assertStatus(200);

        // 2. Quản lý thực hiện khóa tài khoản qua API status
        Sanctum::actingAs($this->admin);

        $lockResponse = $this->putJson('/api/v1/accounts/' . $this->customer->id . '/status', [
            'trangThai' => 'Khóa',
        ]);

        $lockResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'        => $this->customer->id,
                    'trangThai' => 'Khóa',
                ],
            ]);

        // 3. Xác minh trong CSDL trạng thái đã chuyển sang 'Khóa' và token bị xóa hoàn toàn
        $this->customer->refresh();
        $this->assertEquals('Khóa', $this->customer->trangThai);
        $this->assertCount(0, $this->customer->tokens);

        // 4. Reset guard để loại bỏ actingAs($admin), kiểm tra token cũ đã bị thu hồi
        app('auth')->forgetGuards();

        // Gửi request bằng token đã bị xóa -> nhận 401 Unauthorized (BR08.12)
        $unauthResponse = $this->withToken($token)->getJson('/api/v1/auth/me');
        $unauthResponse->assertStatus(401);

        // 5. Thử đăng nhập lại bằng tài khoản đã khóa lập tức nhận 403 Forbidden
        $reLogin = $this->postJson('/api/v1/auth/login', [
            'tenDangNhap' => 'khachhang01',
            'password'    => 'Password123@',
        ]);
        $reLogin->assertStatus(403);
    }

    /**
     * Test Case 15: Quản lý không thể tự khóa chính tài khoản của mình (409 Conflict, BR08.12, Flow 7c).
     */
    public function test_manager_cannot_self_lock_own_account(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Thử tự khóa qua PUT /api/v1/accounts/{id}/status
        $resStatus = $this->putJson('/api/v1/accounts/' . $this->admin->id . '/status', [
            'trangThai' => 'Khóa',
        ]);
        $resStatus->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Bạn không thể tự khóa chính tài khoản của mình.',
            ]);

        // 2. Thử tự khóa qua PUT /api/v1/accounts/{id}
        $resUpdate = $this->putJson('/api/v1/accounts/' . $this->admin->id, [
            'trangThai' => 'Khóa',
        ]);
        $resUpdate->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Bạn không thể tự khóa chính tài khoản của mình.',
            ]);

        // Xác minh trạng thái của Quản lý vẫn là 'Hoạt động'
        $this->admin->refresh();
        $this->assertEquals('Hoạt động', $this->admin->trangThai);
    }

    /**
     * Test Case 16: Quản lý có thể mở khóa tài khoản đã bị khóa (200 OK).
     */
    public function test_manager_can_unlock_account(): void
    {
        // Khóa tài khoản trước
        $this->customer->trangThai = 'Khóa';
        $this->customer->save();

        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/accounts/' . $this->customer->id . '/status', [
            'trangThai' => 'Hoạt động',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'        => $this->customer->id,
                    'trangThai' => 'Hoạt động',
                ],
            ]);

        $this->customer->refresh();
        $this->assertEquals('Hoạt động', $this->customer->trangThai);
    }

    /**
     * Test Case 17: Hệ thống không cho phép xóa cứng tài khoản (BR08.13 - Không hỗ trợ DELETE endpoint).
     */
    public function test_accounts_cannot_be_hard_deleted(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->deleteJson('/api/v1/accounts/' . $this->customer->id);
        // DELETE không được định nghĩa trong routes/api.php -> trả về 405 Method Not Allowed
        $response->assertStatus(405);

        // Xác minh bản ghi tài khoản và hồ sơ vẫn còn nguyên trong CSDL
        $this->assertDatabaseHas('tai_khoan', ['id' => $this->customer->id]);
        $this->assertDatabaseHas('khach_hang', ['maTaiKhoan' => $this->customer->id]);
    }

    /**
     * Test Case 18: Giao dịch Database Transaction tự động rollback khi xảy ra lỗi tạo hồ sơ liên kết.
     */
    public function test_create_account_rollbacks_transaction_on_failure(): void
    {
        Sanctum::actingAs($this->admin);

        // Giả lập sự cố ném ngoại lệ khi tạo hồ sơ khách hàng
        \Illuminate\Support\Facades\Event::listen('eloquent.creating: App\Models\Khach_Hang', function () {
            throw new \Exception('Lỗi CSDL mô phỏng khi lưu hồ sơ khách hàng.');
        });

        $payload = [
            'tenDangNhap' => 'rollback_user',
            'password'    => 'SecurePass123@',
            'vaiTro'      => 'Khách hàng',
            'hoTen'       => 'Khách Thất Bại',
            'email'       => 'rollback@example.com',
            'soDienThoai' => '0999888777',
        ];

        $response = $this->postJson('/api/v1/accounts', $payload);

        // Phản hồi lỗi hệ thống 500
        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status'  => 500,
            ]);

        // Đảm bảo không tạo tài khoản mồ côi trong bảng tai_khoan
        $this->assertDatabaseMissing('tai_khoan', ['tenDangNhap' => 'rollback_user']);
        $this->assertDatabaseMissing('khach_hang', ['email' => 'rollback@example.com']);
    }
}
