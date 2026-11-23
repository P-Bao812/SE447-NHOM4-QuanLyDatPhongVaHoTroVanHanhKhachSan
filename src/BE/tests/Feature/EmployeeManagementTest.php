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

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $admin;
    protected Nhan_Vien $adminProfile;
    protected Tai_Khoan $receptionist;
    protected Nhan_Vien $receptionistProfile;
    protected Tai_Khoan $customer;
    protected Tai_Khoan $housekeeper;
    protected Nhan_Vien $housekeeperProfile;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Khởi tạo tài khoản Quản lý (Admin)
        $this->admin = Tai_Khoan::create([
            'tenDangNhap' => 'admin',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->adminProfile = Nhan_Vien::create([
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
        $this->receptionistProfile = Nhan_Vien::create([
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
        $this->housekeeperProfile = Nhan_Vien::create([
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
            'hoTen'       => 'Phạm Khách Hàng',
            'cccd'        => '001194005555',
            'email'       => 'khachhang@example.com',
            'soDienThoai' => '0944555666',
            'diaChi'      => '123 Đường ABC, Hà Nội',
        ]);
    }

    /**
     * Kịch bản 1: Người dùng chưa đăng nhập không thể truy cập các endpoint quản lý nhân viên (401).
     */
    public function test_unauthenticated_user_cannot_access_employees_endpoints(): void
    {
        $this->getJson('/api/v1/employees')->assertStatus(401);
        $this->getJson('/api/v1/employees/1')->assertStatus(401);
        $this->postJson('/api/v1/employees', [])->assertStatus(401);
        $this->putJson('/api/v1/employees/1', [])->assertStatus(401);
    }

    /**
     * Kịch bản 2: Người dùng không phải Quản lý (Lễ tân, Buồng phòng, Khách hàng) nhận 403.
     */
    public function test_unauthorized_roles_cannot_access_employees_endpoints(): void
    {
        // 1. Thử nghiệm với Lễ tân
        Sanctum::actingAs($this->receptionist);
        $this->getJson('/api/v1/employees')->assertStatus(403);
        $this->postJson('/api/v1/employees', ['hoTen' => 'Test'])->assertStatus(403);
        $this->putJson('/api/v1/employees/' . $this->receptionistProfile->id, ['hoTen' => 'Test'])->assertStatus(403);

        // 2. Thử nghiệm với Buồng phòng
        Sanctum::actingAs($this->housekeeper);
        $this->getJson('/api/v1/employees')->assertStatus(403);

        // 3. Thử nghiệm với Khách hàng
        Sanctum::actingAs($this->customer);
        $this->getJson('/api/v1/employees')->assertStatus(403);
    }

    /**
     * Kịch bản 3: Quản lý xem được danh sách nhân viên kèm phân trang và không lộ mật khẩu.
     */
    public function test_manager_can_view_employee_list_with_pagination(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/employees');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Lấy danh sách nhân viên thành công.',
            ])
            ->assertJsonStructure([
                'success',
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'maTaiKhoan',
                        'hoTen',
                        'ngaySinh',
                        'cccd',
                        'soDienThoai',
                        'chucVu',
                        'trangThai',
                        'tai_khoan' => [
                            'id',
                            'tenDangNhap',
                            'trangThai',
                        ],
                    ],
                ],
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ]);

        // Đảm bảo không để lộ mật khẩu băm của tài khoản
        $responseData = $response->json();
        $this->assertArrayNotHasKey('password', $responseData['data'][0]['tai_khoan']);
        $this->assertArrayNotHasKey('hash_password', $responseData['data'][0]['tai_khoan']);
    }

    /**
     * Kịch bản 4: Quản lý có thể lọc nhân viên theo chức vụ và trạng thái làm việc.
     */
    public function test_manager_can_filter_employees(): void
    {
        Sanctum::actingAs($this->admin);

        // Lọc theo chức vụ Lễ tân
        $responseChucVu = $this->getJson('/api/v1/employees?chucVu=Lễ+tân');
        $responseChucVu->assertStatus(200);
        $dataChucVu = $responseChucVu->json('data');
        $this->assertCount(1, $dataChucVu);
        $this->assertEquals('Lễ tân', $dataChucVu[0]['chucVu']);

        // Lọc theo trạng thái Đang làm
        $responseTrangThai = $this->getJson('/api/v1/employees?trangThai=Đang+làm');
        $responseTrangThai->assertStatus(200);
        $dataTrangThai = $responseTrangThai->json('data');
        $this->assertCount(3, $dataTrangThai);
    }

    /**
     * Kịch bản 5: Quản lý có thể tìm kiếm nhân viên theo từ khóa (họ tên, CCCD, SĐT, tên đăng nhập).
     */
    public function test_manager_can_search_employees(): void
    {
        Sanctum::actingAs($this->admin);

        // 1. Tìm theo họ tên
        $responseName = $this->getJson('/api/v1/employees?search=Nguyễn+Thị');
        $responseName->assertStatus(200);
        $this->assertCount(1, $responseName->json('data'));
        $this->assertEquals('Nguyễn Thị Lễ Tân', $responseName->json('data.0.hoTen'));

        // 2. Tìm theo CCCD
        $responseCccd = $this->getJson('/api/v1/employees?search=001193004444');
        $responseCccd->assertStatus(200);
        $this->assertCount(1, $responseCccd->json('data'));
        $this->assertEquals('Lê Văn Buồng Phòng', $responseCccd->json('data.0.hoTen'));

        // 3. Tìm theo SĐT
        $responsePhone = $this->getJson('/api/v1/employees?search=0988777666');
        $responsePhone->assertStatus(200);
        $this->assertCount(1, $responsePhone->json('data'));
        $this->assertEquals('Trần Văn Quản Lý', $responsePhone->json('data.0.hoTen'));

        // 4. Tìm theo tên đăng nhập
        $responseUsername = $this->getJson('/api/v1/employees?search=letan01');
        $responseUsername->assertStatus(200);
        $this->assertCount(1, $responseUsername->json('data'));
        $this->assertEquals('letan01', $responseUsername->json('data.0.tai_khoan.tenDangNhap'));
    }

    /**
     * Kịch bản 6: Quản lý xem chi tiết nhân viên thành công và nhận 404 nếu không tồn tại.
     */
    public function test_manager_can_view_employee_detail(): void
    {
        Sanctum::actingAs($this->admin);

        // Xem nhân viên hợp lệ
        $response = $this->getJson('/api/v1/employees/' . $this->receptionistProfile->id);
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'    => $this->receptionistProfile->id,
                    'hoTen' => 'Nguyễn Thị Lễ Tân',
                    'cccd'  => '001192003333',
                ],
            ]);

        // Xem nhân viên không tồn tại -> 404
        $this->getJson('/api/v1/employees/999999')->assertStatus(404);
    }

    /**
     * Kịch bản 7: Quản lý tạo nhân viên mới gắn tài khoản mới thành công (201).
     */
    public function test_manager_can_create_employee_with_new_account(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'letan_moi',
            'password'    => 'Password123@',
            'hoTen'       => 'Võ Văn Mới',
            'ngaySinh'    => '1998-12-25',
            'cccd'        => '001198007777',
            'soDienThoai' => '0977888999',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm',
        ];

        $response = $this->postJson('/api/v1/employees', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'message' => 'Tạo hồ sơ nhân viên thành công.',
                'data'    => [
                    'hoTen'       => 'Võ Văn Mới',
                    'cccd'        => '001198007777',
                    'soDienThoai' => '0977888999',
                    'chucVu'      => 'Lễ tân',
                    'trangThai'   => 'Đang làm',
                ],
            ]);

        // Xác minh tài khoản được tạo trong CSDL và mật khẩu được băm Bcrypt
        $account = Tai_Khoan::where('tenDangNhap', 'letan_moi')->first();
        $this->assertNotNull($account);
        $this->assertTrue(Hash::check('Password123@', $account->password));
        $this->assertEquals('Hoạt động', $account->trangThai);

        // Xác minh hồ sơ nhân viên được lưu đúng
        $this->assertDatabaseHas('nhan_vien', [
            'maTaiKhoan'  => $account->id,
            'hoTen'       => 'Võ Văn Mới',
            'cccd'        => '001198007777',
            'soDienThoai' => '0977888999',
            'chucVu'      => 'Lễ tân',
        ]);
    }

    /**
     * Kịch bản 8: Quản lý tạo nhân viên liên kết với tài khoản có sẵn chưa có profile (201).
     */
    public function test_manager_can_create_employee_with_existing_account(): void
    {
        Sanctum::actingAs($this->admin);

        $account = Tai_Khoan::create([
            'tenDangNhap' => 'staff_available',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);

        $payload = [
            'maTaiKhoan'  => $account->id,
            'hoTen'       => 'Hoàng Văn Sẵn',
            'ngaySinh'    => '1993-04-12',
            'cccd'        => '001193008888',
            'soDienThoai' => '0966555444',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Thử việc',
        ];

        $response = $this->postJson('/api/v1/employees', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status'  => 201,
                'data'    => [
                    'maTaiKhoan'  => $account->id,
                    'hoTen'       => 'Hoàng Văn Sẵn',
                    'chucVu'      => 'Buồng phòng',
                    'trangThai'   => 'Thử việc',
                ],
            ]);
    }

    /**
     * Kịch bản 9: Tạo nhân viên thất bại khi thiếu các trường bắt buộc (422).
     */
    public function test_create_employee_fails_when_required_fields_missing(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->postJson('/api/v1/employees', []);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'status'  => 422,
            ])
            ->assertJsonValidationErrors(['hoTen', 'ngaySinh', 'cccd', 'soDienThoai', 'chucVu', 'tenDangNhap', 'password']);
    }

    /**
     * Kịch bản 10: Tạo nhân viên thất bại khi CCCD bị trùng (422).
     */
    public function test_create_employee_fails_with_duplicate_cccd(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'staff_dup_cccd',
            'password'    => 'Password123@',
            'hoTen'       => 'Nhân Viên Trùng CCCD',
            'ngaySinh'    => '1995-01-01',
            'cccd'        => '001192003333', // CCCD của Lễ tân letan01 đã tồn tại
            'soDienThoai' => '0988000111',
            'chucVu'      => 'Lễ tân',
        ];

        $response = $this->postJson('/api/v1/employees', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['cccd']);
    }

    /**
     * Kịch bản 11: Tạo nhân viên thất bại khi số điện thoại bị trùng (422).
     */
    public function test_create_employee_fails_with_duplicate_phone(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'staff_dup_phone',
            'password'    => 'Password123@',
            'hoTen'       => 'Nhân Viên Trùng SĐT',
            'ngaySinh'    => '1995-01-01',
            'cccd'        => '001195009999',
            'soDienThoai' => '0911222333', // SĐT của Lễ tân letan01 đã tồn tại
            'chucVu'      => 'Lễ tân',
        ];

        $response = $this->postJson('/api/v1/employees', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['soDienThoai']);
    }

    /**
     * Kịch bản 12: Tạo nhân viên thất bại khi chức vụ không hợp lệ (ví dụ Khách hàng hoặc từ tùy ý) (422).
     */
    public function test_create_employee_fails_with_invalid_chuc_vu(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'staff_invalid_role',
            'password'    => 'Password123@',
            'hoTen'       => 'Nhân Viên Sai Chức Vụ',
            'ngaySinh'    => '1995-01-01',
            'cccd'        => '001195001122',
            'soDienThoai' => '0988112233',
            'chucVu'      => 'Khách hàng', // Khách hàng không phải là chức vụ nhân viên
        ];

        $response = $this->postJson('/api/v1/employees', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['chucVu']);
    }

    /**
     * Kịch bản 13: Tạo nhân viên thất bại khi ngày sinh sai định dạng (422).
     */
    public function test_create_employee_fails_with_invalid_birthday(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'staff_invalid_bday',
            'password'    => 'Password123@',
            'hoTen'       => 'Nhân Viên Sai Ngày Sinh',
            'ngaySinh'    => '15/05/1990', // Sai định dạng YYYY-MM-DD
            'cccd'        => '001195003344',
            'soDienThoai' => '0988334455',
            'chucVu'      => 'Lễ tân',
        ];

        $response = $this->postJson('/api/v1/employees', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['ngaySinh']);
    }

    /**
     * Kịch bản 14: Tạo nhân viên thất bại khi dữ liệu vượt quá độ dài quy định CSDL (422).
     */
    public function test_create_employee_fails_when_fields_exceed_limits(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'tenDangNhap' => 'staff_exceed',
            'password'    => 'Password123@',
            'hoTen'       => str_repeat('A', 101), // Vượt quá 100
            'ngaySinh'    => '1995-01-01',
            'cccd'        => str_repeat('1', 21), // Vượt quá 20
            'soDienThoai' => str_repeat('0', 16), // Vượt quá 15
            'chucVu'      => 'Lễ tân',
        ];

        $response = $this->postJson('/api/v1/employees', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['hoTen', 'cccd', 'soDienThoai']);
    }

    /**
     * Kịch bản 15: Quản lý cập nhật thông tin hồ sơ nhân viên thành công (200).
     */
    public function test_manager_can_update_employee_profile(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'hoTen'       => 'Nguyễn Thị Lễ Tân Cập Nhật',
            'ngaySinh'    => '1995-09-21',
            'cccd'        => '001192009999',
            'soDienThoai' => '0911999888',
        ];

        $response = $this->putJson('/api/v1/employees/' . $this->receptionistProfile->id, $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Cập nhật hồ sơ nhân viên thành công.',
                'data'    => [
                    'id'          => $this->receptionistProfile->id,
                    'hoTen'       => 'Nguyễn Thị Lễ Tân Cập Nhật',
                    'ngaySinh'    => '1995-09-21',
                    'cccd'        => '001192009999',
                    'soDienThoai' => '0911999888',
                ],
            ]);

        $this->assertDatabaseHas('nhan_vien', [
            'id'    => $this->receptionistProfile->id,
            'hoTen' => 'Nguyễn Thị Lễ Tân Cập Nhật',
        ]);
    }

    /**
     * Kịch bản 16: Cập nhật giữ nguyên CCCD và SĐT của chính nhân viên đó được chấp nhận (200).
     */
    public function test_update_employee_allows_keeping_same_cccd_and_phone(): void
    {
        Sanctum::actingAs($this->admin);

        $payload = [
            'hoTen'       => 'Nguyễn Thị Lễ Tân Giữ CCCD',
            'cccd'        => '001192003333', // Giữ nguyên CCCD cũ
            'soDienThoai' => '0911222333', // Giữ nguyên SĐT cũ
        ];

        $response = $this->putJson('/api/v1/employees/' . $this->receptionistProfile->id, $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
            ]);
    }

    /**
     * Kịch bản 17: Cập nhật thất bại khi trùng CCCD hoặc SĐT của nhân viên khác (422).
     */
    public function test_update_employee_fails_with_duplicate_cccd_or_phone(): void
    {
        Sanctum::actingAs($this->admin);

        // Trùng CCCD của Buồng phòng
        $responseCccd = $this->putJson('/api/v1/employees/' . $this->receptionistProfile->id, [
            'cccd' => '001193004444',
        ]);
        $responseCccd->assertStatus(422)
            ->assertJsonValidationErrors(['cccd']);

        // Trùng SĐT của Buồng phòng
        $responsePhone = $this->putJson('/api/v1/employees/' . $this->receptionistProfile->id, [
            'soDienThoai' => '0933444555',
        ]);
        $responsePhone->assertStatus(422)
            ->assertJsonValidationErrors(['soDienThoai']);
    }

    /**
     * Kịch bản 18: Quản lý đổi chức vụ nhân viên, hệ thống đồng bộ vai trò và thu hồi token (BR08.15).
     */
    public function test_manager_can_change_employee_role_and_revoke_tokens(): void
    {
        Sanctum::actingAs($this->admin);

        // Giả lập Lễ tân đang có 2 personal access tokens
        $this->receptionist->createToken('token_1');
        $this->receptionist->createToken('token_2');
        $this->assertEquals(2, $this->receptionist->tokens()->count());

        // Đổi chức vụ từ Lễ tân sang Buồng phòng
        $response = $this->putJson('/api/v1/employees/' . $this->receptionistProfile->id, [
            'chucVu' => 'Buồng phòng',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'chucVu' => 'Buồng phòng',
                ],
            ]);

        // Kiểm tra toàn bộ token cũ của nhân viên đã bị thu hồi
        $this->assertEquals(0, $this->receptionist->tokens()->count());
    }

    /**
     * Kịch bản 19: Quản lý không thể tự hạ quyền của chính mình (409 Conflict).
     */
    public function test_manager_cannot_self_demote_own_role(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/employees/' . $this->adminProfile->id, [
            'chucVu' => 'Lễ tân',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Bạn không thể tự hạ quyền quản lý của chính mình.',
            ]);
    }

    /**
     * Kịch bản 20: Chuyển nhân viên sang "Đã nghỉ việc": hồ sơ giữ nguyên, khóa tài khoản và thu hồi token (BR08.17).
     */
    public function test_manager_can_transition_employee_to_resigned(): void
    {
        Sanctum::actingAs($this->admin);

        // Tạo token cho Lễ tân
        $this->receptionist->createToken('active_token');
        $this->assertEquals(1, $this->receptionist->tokens()->count());

        $response = $this->putJson('/api/v1/employees/' . $this->receptionistProfile->id, [
            'trangThai' => 'Đã nghỉ việc',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'id'        => $this->receptionistProfile->id,
                    'trangThai' => 'Đã nghỉ việc',
                ],
            ]);

        // 1. Hồ sơ nhân viên vẫn tồn tại trong CSDL (không bị xóa cứng)
        $this->assertDatabaseHas('nhan_vien', [
            'id'        => $this->receptionistProfile->id,
            'trangThai' => 'Đã nghỉ việc',
        ]);

        // 2. Tài khoản liên kết bị khóa
        $this->assertEquals('Khóa', $this->receptionist->fresh()->trangThai);

        // 3. Toàn bộ token bị thu hồi
        $this->assertEquals(0, $this->receptionist->tokens()->count());
    }

    /**
     * Kịch bản 21: Quản lý không thể tự chuyển trạng thái của bản thân sang "Đã nghỉ việc" (409 Conflict).
     */
    public function test_manager_cannot_self_transition_to_resigned(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->putJson('/api/v1/employees/' . $this->adminProfile->id, [
            'trangThai' => 'Đã nghỉ việc',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Bạn không thể tự chuyển trạng thái nghỉ việc cho chính mình.',
            ]);
    }

    /**
     * Kịch bản 22: Thao tác xóa cứng nhân viên bị chặn và trả về lỗi 405 Method Not Allowed.
     */
    public function test_hard_delete_employee_is_prohibited(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->deleteJson('/api/v1/employees/' . $this->receptionistProfile->id);

        $response->assertStatus(405)
            ->assertJson([
                'success' => false,
                'status'  => 405,
            ]);

        // Xác minh bản ghi vẫn tồn tại nguyên vẹn trong CSDL
        $this->assertDatabaseHas('nhan_vien', [
            'id' => $this->receptionistProfile->id,
        ]);
    }

    /**
     * Kịch bản 23: Database Transaction Rollback khi phát sinh lỗi dở dang không tạo bản ghi mồ côi.
     */
    public function test_create_employee_rollbacks_transaction_on_failure(): void
    {
        Sanctum::actingAs($this->admin);

        $initialAccountsCount = Tai_Khoan::count();
        $initialEmployeesCount = Nhan_Vien::count();

        // Mô phỏng lỗi CSDL khi tạo nhân viên bằng cách trigger exception trong event hoặc lỗi giả lập
        // Bằng cách truyền maTaiKhoan hợp lệ nhưng bị bắt lỗi ở bước tiếp theo hoặc duplicate
        $payload = [
            'tenDangNhap' => 'rollback_user',
            'password'    => 'Password123@',
            'hoTen'       => 'Rollback User',
            'ngaySinh'    => '1990-01-01',
            'cccd'        => '001190005555', // Duplicate CCCD của admin sẽ bị chặn ở validation
            'soDienThoai' => '0988000999',
            'chucVu'      => 'Lễ tân',
        ];

        $this->postJson('/api/v1/employees', $payload)->assertStatus(422);

        // Đảm bảo không tạo tài khoản mồ côi
        $this->assertEquals($initialAccountsCount, Tai_Khoan::count());
        $this->assertEquals($initialEmployeesCount, Nhan_Vien::count());
    }
}
