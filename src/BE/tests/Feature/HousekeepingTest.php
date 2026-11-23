<?php

namespace Tests\Feature;

use App\Models\Chi_Tiet_Buong_Phong;
use App\Models\Khach_Hang;
use App\Models\Loai_Phong;
use App\Models\Nhan_Vien;
use App\Models\Phieu_Buong_Phong;
use App\Models\Phong;
use App\Models\Tai_Khoan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class HousekeepingTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $customerUser;
    protected Khach_Hang $customerProfile;

    protected Tai_Khoan $receptionistUser;
    protected Nhan_Vien $receptionistProfile;

    protected Tai_Khoan $managerUser;
    protected Nhan_Vien $managerProfile;

    protected Tai_Khoan $housekeeperUser1;
    protected Nhan_Vien $housekeeperProfile1;

    protected Tai_Khoan $housekeeperUser2;
    protected Nhan_Vien $housekeeperProfile2;

    protected Loai_Phong $roomType;
    protected Phong $roomP101;
    protected Phong $roomP102;
    protected Phong $roomP201;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        // 1. Tạo loại phòng và các phòng vật lý mẫu
        $this->roomType = Loai_Phong::create([
            'tenLoai'      => 'Deluxe King',
            'moTa'         => 'Phòng sang trọng 1 giường lớn',
            'giaTieuChuan' => 600000,
            'sucChuaToiDa' => 2,
            'trangThai'    => 'Kinh doanh',
        ]);

        $this->roomP101 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P101',
            'tang'        => 1,
            'trangThai'   => 'Cần dọn dẹp',
        ]);

        $this->roomP102 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P102',
            'tang'        => 1,
            'trangThai'   => 'Cần dọn dẹp',
        ]);

        $this->roomP201 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'tenPhong'    => 'P201',
            'tang'        => 2,
            'trangThai'   => 'Sẵn sàng',
        ]);

        // 2. Tạo tài khoản Khách hàng
        $this->customerUser = Tai_Khoan::create([
            'tenDangNhap'   => 'khachhang01',
            'password'      => Hash::make('Password@123'),
            'hash_password' => Hash::make('Password@123'),
            'trangThai'     => 'Hoạt động',
        ]);
        $this->customerProfile = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser->id,
            'hoTen'       => 'Trần Khách Hàng',
            'cccd'        => '001099000101',
            'email'       => 'khach@example.com',
            'soDienThoai' => '0901000101',
            'diaChi'      => '123 Đường C, Đà Nẵng',
        ]);

        // 3. Tạo tài khoản Lễ tân
        $this->receptionistUser = Tai_Khoan::create([
            'tenDangNhap'   => 'letan01',
            'password'      => Hash::make('Password@123'),
            'hash_password' => Hash::make('Password@123'),
            'trangThai'     => 'Hoạt động',
        ]);
        $this->receptionistProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionistUser->id,
            'hoTen'       => 'Lễ Tân Mai Anh',
            'cccd'        => '001099000102',
            'ngaySinh'    => '1995-02-10',
            'email'       => 'letan@example.com',
            'soDienThoai' => '0901000102',
            'chucVu'      => 'Lễ tân',
            'trangThai'   => 'Đang làm',
        ]);

        // 4. Tạo tài khoản Quản lý
        $this->managerUser = Tai_Khoan::create([
            'tenDangNhap'   => 'quanly01',
            'password'      => Hash::make('Password@123'),
            'hash_password' => Hash::make('Password@123'),
            'trangThai'     => 'Hoạt động',
        ]);
        $this->managerProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->managerUser->id,
            'hoTen'       => 'Quản Lý Hoàng Long',
            'cccd'        => '001099000103',
            'ngaySinh'    => '1988-11-20',
            'email'       => 'quanly@example.com',
            'soDienThoai' => '0901000103',
            'chucVu'      => 'Quản lý',
            'trangThai'   => 'Đang làm',
        ]);

        // 5. Tạo 2 tài khoản Buồng phòng
        $this->housekeeperUser1 = Tai_Khoan::create([
            'tenDangNhap'   => 'buongphong01',
            'password'      => Hash::make('Password@123'),
            'hash_password' => Hash::make('Password@123'),
            'trangThai'     => 'Hoạt động',
        ]);
        $this->housekeeperProfile1 = Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeperUser1->id,
            'hoTen'       => 'Nguyễn Thị Dọn Dẹp 1',
            'cccd'        => '001099000104',
            'ngaySinh'    => '1992-04-15',
            'email'       => 'bp1@example.com',
            'soDienThoai' => '0901000104',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm',
        ]);

        $this->housekeeperUser2 = Tai_Khoan::create([
            'tenDangNhap'   => 'buongphong02',
            'password'      => Hash::make('Password@123'),
            'hash_password' => Hash::make('Password@123'),
            'trangThai'     => 'Hoạt động',
        ]);
        $this->housekeeperProfile2 = Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeperUser2->id,
            'hoTen'       => 'Lê Văn Buồng Phòng 2',
            'cccd'        => '001099000105',
            'ngaySinh'    => '1994-07-25',
            'email'       => 'bp2@example.com',
            'soDienThoai' => '0901000105',
            'chucVu'      => 'Buồng phòng',
            'trangThai'   => 'Đang làm',
        ]);
    }

    /**
     * Helper tạo phiếu buồng phòng mẫu.
     */
    protected function createTicket(
        Phong $room,
        Nhan_Vien $staff,
        string $status = 'Chờ xử lý',
        string $note = 'Vệ sinh phòng đón khách'
    ): Phieu_Buong_Phong {
        return Phieu_Buong_Phong::create([
            'maPhong'    => $room->id,
            'maNhanVien' => $staff->id,
            'ngayTao'    => now(),
            'trangThai'  => $status,
            'ghiChu'     => $note,
        ]);
    }

    /**
     * Helper tạo hạng mục công việc chi tiết buồng phòng.
     */
    protected function createTicketDetail(
        Phieu_Buong_Phong $ticket,
        string $task = 'Thay chăn ga gối đệm',
        string $status = 'Chưa làm',
        string $note = ''
    ): Chi_Tiet_Buong_Phong {
        return Chi_Tiet_Buong_Phong::create([
            'maPhieu'         => $ticket->id,
            'noiDungCongViec' => $task,
            'trangThai'       => $status,
            'ghiChu'          => $note,
        ]);
    }

    /**
     * 1. Chưa xác thực không thể truy cập các endpoint buồng phòng (401).
     */
    public function test_unauthenticated_user_cannot_access_housekeeping_endpoints(): void
    {
        $this->getJson('/api/v1/housekeeping-tickets')->assertStatus(401);
        $this->getJson('/api/v1/housekeeping-tickets/1')->assertStatus(401);
        $this->putJson('/api/v1/housekeeping-tickets/1', ['trangThai' => 'Đang làm'])->assertStatus(401);
    }

    /**
     * 2. Vai trò Khách hàng không có quyền truy cập endpoint buồng phòng (403).
     */
    public function test_customer_role_cannot_access_housekeeping_endpoints(): void
    {
        Sanctum::actingAs($this->customerUser);

        $this->getJson('/api/v1/housekeeping-tickets')->assertStatus(403);
        $this->getJson('/api/v1/housekeeping-tickets/1')->assertStatus(403);
        $this->putJson('/api/v1/housekeeping-tickets/1', ['trangThai' => 'Đang làm'])->assertStatus(403);
    }

    /**
     * 3. Nhân viên Buồng phòng chỉ xem danh sách các phiếu được phân công cho mình.
     */
    public function test_housekeeper_can_view_only_assigned_tickets_list(): void
    {
        $ticket1 = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Chờ xử lý', 'Phòng P101 của BP1');
        $ticket2 = $this->createTicket($this->roomP102, $this->housekeeperProfile2, 'Chờ xử lý', 'Phòng P102 của BP2');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->getJson('/api/v1/housekeeping-tickets');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Lấy danh sách phiếu buồng phòng thành công.',
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['id' => $ticket1->id, 'tenPhong' => 'P101'])
            ->assertJsonMissing(['id' => $ticket2->id, 'tenPhong' => 'P102']);
    }

    /**
     * 4. Khi danh sách phiếu rỗng, trả về thông báo thân thiện chuẩn Use Case.
     */
    public function test_empty_ticket_list_returns_friendly_message(): void
    {
        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->getJson('/api/v1/housekeeping-tickets');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Hiện tại không có phòng nào cần vệ sinh.',
                'data'    => [],
            ]);
    }

    /**
     * 5. Lễ tân và Quản lý có thể xem toàn bộ phiếu buồng phòng và sử dụng bộ lọc.
     */
    public function test_receptionist_and_manager_can_view_all_tickets_and_filter(): void
    {
        $ticket1 = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Đang làm');
        $ticket2 = $this->createTicket($this->roomP201, $this->housekeeperProfile2, 'Hoàn thành');

        // Lễ tân xem toàn bộ danh sách
        Sanctum::actingAs($this->receptionistUser);
        $resReceptionist = $this->getJson('/api/v1/housekeeping-tickets');
        $resReceptionist->assertStatus(200)
            ->assertJsonCount(2, 'data');

        // Lễ tân lọc theo trạng thái
        $resFilterStatus = $this->getJson('/api/v1/housekeeping-tickets?trangThai=Hoàn thành');
        $resFilterStatus->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['id' => $ticket2->id]);

        // Quản lý lọc theo tầng
        Sanctum::actingAs($this->managerUser);
        $resFilterTang = $this->getJson('/api/v1/housekeeping-tickets?tang=1');
        $resFilterTang->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['id' => $ticket1->id]);
    }

    /**
     * 6. Nhân viên Buồng phòng xem chi tiết phiếu được phân công kèm thông tin phòng và chi tiết công việc.
     */
    public function test_housekeeper_can_view_own_ticket_detail(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Đang làm', 'Cần kiểm tra kỹ minibar');
        $this->createTicketDetail($ticket, 'Hút bụi sàn nhà', 'Chưa làm');
        $this->createTicketDetail($ticket, 'Lau kính cửa sổ', 'Hoàn thành');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->getJson('/api/v1/housekeeping-tickets/' . $ticket->id);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'             => $ticket->id,
                    'tenPhong'       => 'P101',
                    'tang'           => 1,
                    'trangThaiPhong' => 'Cần dọn dẹp',
                    'maNhanVien'     => $this->housekeeperProfile1->id,
                    'tenNhanVien'    => $this->housekeeperProfile1->hoTen,
                    'trangThai'      => 'Đang làm',
                    'ghiChu'         => 'Cần kiểm tra kỹ minibar',
                ],
            ])
            ->assertJsonCount(2, 'data.chiTiet');
    }

    /**
     * 7. Nhân viên Buồng phòng không thể xem chi tiết phiếu của người khác (403).
     */
    public function test_housekeeper_cannot_view_ticket_of_another_housekeeper(): void
    {
        $ticketOfStaff2 = $this->createTicket($this->roomP102, $this->housekeeperProfile2);

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->getJson('/api/v1/housekeeping-tickets/' . $ticketOfStaff2->id);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
                'message' => 'Bạn không có quyền xem thông tin phiếu buồng phòng này.',
            ]);
    }

    /**
     * 8. Tra cứu phiếu buồng phòng không tồn tại trả về 404.
     */
    public function test_ticket_detail_returns_404_for_non_existent_ticket(): void
    {
        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->getJson('/api/v1/housekeeping-tickets/999999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status'  => 404,
                'message' => 'Không tìm thấy phiếu buồng phòng.',
            ]);
    }

    /**
     * 9. Nhân viên cập nhật trạng thái "Đang làm", phòng tự động đồng bộ sang "Đang dọn dẹp" (BR01.7).
     */
    public function test_housekeeper_can_update_status_to_in_progress_and_sync_room_status(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Chờ xử lý');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Đang làm',
            'ghiChu'    => 'Bắt đầu lau dọn phòng',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'message' => 'Cập nhật tiến độ buồng phòng thành công.',
                'data'    => [
                    'id'             => $ticket->id,
                    'trangThai'      => 'Đang làm',
                    'trangThaiPhong' => 'Đang dọn dẹp',
                ],
            ]);

        $this->assertDatabaseHas('phieu_buong_phong', [
            'id'        => $ticket->id,
            'trangThai' => 'Đang làm',
            'ghiChu'    => 'Bắt đầu lau dọn phòng',
        ]);

        $this->assertDatabaseHas('phong', [
            'id'        => $this->roomP101->id,
            'trangThai' => 'Đang dọn dẹp',
        ]);
    }

    /**
     * 10. Nhân viên hoàn tất công việc "Hoàn thành", phòng tự động chuyển sang "Sẵn sàng" (BR01.7).
     */
    public function test_housekeeper_can_complete_cleaning_and_sync_room_status_to_san_sang(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Đang làm');
        $this->roomP101->update(['trangThai' => 'Đang dọn dẹp']);

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Hoàn thành',
            'ghiChu'    => 'Đã hoàn tất dọn dẹp và thay mới đồ dùng',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'             => $ticket->id,
                    'trangThai'      => 'Hoàn thành',
                    'trangThaiPhong' => 'Sẵn sàng',
                ],
            ]);

        $this->assertDatabaseHas('phieu_buong_phong', [
            'id'        => $ticket->id,
            'trangThai' => 'Hoàn thành',
        ]);

        $this->assertDatabaseHas('phong', [
            'id'        => $this->roomP101->id,
            'trangThai' => 'Sẵn sàng',
        ]);
    }

    /**
     * 11. Nhân viên phát hiện sự cố chọn "Báo hỏng", phòng tự động chuyển sang "Bảo trì" (BR01.6).
     */
    public function test_housekeeper_can_report_incident_and_sync_room_status_to_bao_tri(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Đang làm');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Báo hỏng',
            'ghiChu'    => 'Vòi nước bồn tắm bị rò rỉ nước nghiêm trọng',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 200,
                'data'    => [
                    'id'             => $ticket->id,
                    'trangThai'      => 'Báo hỏng',
                    'trangThaiPhong' => 'Bảo trì',
                    'ghiChu'         => 'Vòi nước bồn tắm bị rò rỉ nước nghiêm trọng',
                ],
            ]);

        $this->assertDatabaseHas('phong', [
            'id'        => $this->roomP101->id,
            'trangThai' => 'Bảo trì',
        ]);
    }

    /**
     * 12. Chọn Báo hỏng nhưng bỏ trống ghi chú mô tả sự cố bị lỗi 422.
     */
    public function test_reporting_damage_without_description_fails_validation(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Đang làm');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Báo hỏng',
            'ghiChu'    => '',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'status'  => 422,
                'message' => 'Dữ liệu gửi lên không hợp lệ.',
            ])
            ->assertJsonValidationErrors(['ghiChu']);
    }

    /**
     * 13. Ghi chú vượt quá 100 ký tự bị lỗi 422 (chống tràn cột CSDL VARCHAR(100)).
     */
    public function test_note_exceeding_100_characters_fails_validation(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Đang làm');

        Sanctum::actingAs($this->housekeeperUser1);

        // 101 ký tự
        $longNote = str_repeat('A', 101);
        $responseFail = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Đang làm',
            'ghiChu'    => $longNote,
        ]);
        $responseFail->assertStatus(422)->assertJsonValidationErrors(['ghiChu']);

        // Đúng 100 ký tự hợp lệ
        $validNote = str_repeat('B', 100);
        $responseOk = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Đang làm',
            'ghiChu'    => $validNote,
        ]);
        $responseOk->assertStatus(200);
    }

    /**
     * 14. Trạng thái công việc không hợp lệ bị lỗi 422.
     */
    public function test_invalid_status_fails_validation(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1);

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Trạng thái không xác định',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['trangThai']);
    }

    /**
     * 15. Nhân viên Buồng phòng không thể cập nhật phiếu của người khác (403).
     */
    public function test_housekeeper_cannot_update_ticket_assigned_to_another_staff(): void
    {
        $ticketOfStaff2 = $this->createTicket($this->roomP102, $this->housekeeperProfile2);

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticketOfStaff2->id, [
            'trangThai' => 'Đang làm',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
                'message' => 'Bạn không được phân công xử lý phiếu buồng phòng này.',
            ]);
    }

    /**
     * 16. Lễ tân không có quyền cập nhật tiến độ công việc buồng phòng (403).
     */
    public function test_receptionist_cannot_update_housekeeping_ticket(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1);

        Sanctum::actingAs($this->receptionistUser);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Hoàn thành',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status'  => 403,
                'message' => 'Chỉ nhân viên buồng phòng được phân công mới có quyền cập nhật tiến độ công việc.',
            ]);
    }

    /**
     * 17. Xử lý xung đột (Optimistic Concurrency Check): Dữ liệu bị thay đổi bởi người khác trả về 409.
     */
    public function test_optimistic_locking_detects_conflict_when_status_changed_by_someone_else(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Hoàn thành');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai'        => 'Đang làm',
            'trangThaiHienTai' => 'Chờ xử lý', // Client nghĩ rằng trạng thái cũ là 'Chờ xử lý'
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Trạng thái công việc buồng phòng đã bị thay đổi bởi người khác.',
            ]);
    }

    /**
     * 18. Phiếu đã Hoàn thành không được chuyển ngược về Đang làm (409).
     */
    public function test_cannot_transition_completed_ticket_back_to_in_progress(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Hoàn thành');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Đang làm',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status'  => 409,
                'message' => 'Phiếu buồng phòng đã hoàn thành, không thể chuyển lại trạng thái đang dọn dẹp.',
            ]);
    }

    /**
     * 19. Cập nhật chi tiết các hạng mục công việc con kèm theo phiếu buồng phòng.
     */
    public function test_subtask_items_can_be_updated_alongside_ticket(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Đang làm');
        $detail1 = $this->createTicketDetail($ticket, 'Hút bụi phòng', 'Chưa làm');
        $detail2 = $this->createTicketDetail($ticket, 'Thay ga giường', 'Chưa làm');

        Sanctum::actingAs($this->housekeeperUser1);

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Đang làm',
            'chiTiet'   => [
                [
                    'id'        => $detail1->id,
                    'trangThai' => 'Hoàn thành',
                    'ghiChu'    => 'Đã hút bụi sạch sẽ',
                ],
                [
                    'id'        => $detail2->id,
                    'trangThai' => 'Đang làm',
                    'ghiChu'    => 'Đang chờ ga mới',
                ],
            ],
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('chi_tiet_buong_phong', [
            'id'        => $detail1->id,
            'trangThai' => 'Hoàn thành',
            'ghiChu'    => 'Đã hút bụi sạch sẽ',
        ]);

        $this->assertDatabaseHas('chi_tiet_buong_phong', [
            'id'        => $detail2->id,
            'trangThai' => 'Đang làm',
            'ghiChu'    => 'Đang chờ ga mới',
        ]);
    }

    /**
     * 20. Tính nguyên tử Database Transaction: Khi xảy ra sự cố, toàn bộ dữ liệu rollback (500).
     */
    public function test_database_transaction_rollbacks_on_failure(): void
    {
        $ticket = $this->createTicket($this->roomP101, $this->housekeeperProfile1, 'Chờ xử lý', 'Ghi chú gốc');
        $this->roomP101->update(['trangThai' => 'Cần dọn dẹp']);

        Sanctum::actingAs($this->housekeeperUser1);

        // Bắt sự kiện saving của Phong để ném exception giả lập lỗi CSDL
        Phong::saving(function () {
            throw new \Exception('Lỗi kết nối cơ sở dữ liệu giả lập');
        });

        $response = $this->putJson('/api/v1/housekeeping-tickets/' . $ticket->id, [
            'trangThai' => 'Đang làm',
            'ghiChu'    => 'Ghi chú mới không được lưu',
        ]);

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status'  => 500,
                'message' => 'Lỗi hệ thống khi cập nhật tiến độ buồng phòng.',
            ]);

        // Dữ liệu cả 2 bảng phải giữ nguyên trạng thái ban đầu
        $this->assertDatabaseHas('phieu_buong_phong', [
            'id'        => $ticket->id,
            'trangThai' => 'Chờ xử lý',
            'ghiChu'    => 'Ghi chú gốc',
        ]);

        $this->assertDatabaseHas('phong', [
            'id'        => $this->roomP101->id,
            'trangThai' => 'Cần dọn dẹp',
        ]);
    }
}
