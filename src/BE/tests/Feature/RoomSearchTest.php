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
use App\Models\Tien_Nghi;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoomSearchTest extends TestCase
{
    use RefreshDatabase;

    protected Loai_Phong $standardType;
    protected Loai_Phong $vipType;
    protected Loai_Phong $retiredType;

    protected Tien_Nghi $wifiAmenity;
    protected Tien_Nghi $tvAmenity;

    protected Phong $roomP101;
    protected Phong $roomP102;
    protected Phong $roomP201;
    protected Phong $roomP202Maintenance;
    protected Phong $roomP203Retired;

    protected Tai_Khoan $customerUser;
    protected Khach_Hang $customerProfile;

    protected Tai_Khoan $managerUser;
    protected Nhan_Vien $managerProfile;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Tiện nghi
        $this->wifiAmenity = Tien_Nghi::create([
            'tenTienNghi' => 'Wifi tốc độ cao',
            'moTa'        => 'Đường truyền cáp quang',
        ]);
        $this->tvAmenity = Tien_Nghi::create([
            'tenTienNghi' => 'Smart TV 55 inch',
            'moTa'        => 'Hỗ trợ Netflix & truyền hình số',
        ]);

        // 2. Loại phòng
        $this->standardType = Loai_Phong::create([
            'tenLoai'      => 'Tiêu Chuẩn',
            'moTa'         => 'Phòng đơn tiêu chuẩn 1 giường lớn',
            'giaTieuChuan' => 500000,
            'sucChuaToiDa' => 2,
            'trangThai'    => 'Kinh doanh',
        ]);
        $this->standardType->tienNghi()->attach([$this->wifiAmenity->id]);

        $this->vipType = Loai_Phong::create([
            'tenLoai'      => 'VIP Suite',
            'moTa'         => 'Phòng VIP ban công nhìn ra biển',
            'giaTieuChuan' => 1200000,
            'sucChuaToiDa' => 4,
            'trangThai'    => 'Kinh doanh',
        ]);
        $this->vipType->tienNghi()->attach([$this->wifiAmenity->id, $this->tvAmenity->id]);

        $this->retiredType = Loai_Phong::create([
            'tenLoai'      => 'Loại Phòng Cũ',
            'moTa'         => 'Đã ngừng kinh doanh từ đầu năm',
            'giaTieuChuan' => 300000,
            'sucChuaToiDa' => 2,
            'trangThai'    => 'Ngừng kinh doanh',
        ]);

        // 3. Phòng vật lý
        $this->roomP101 = Phong::create([
            'maLoaiPhong' => $this->standardType->id,
            'tenPhong'    => 'P101',
            'tang'        => 1,
            'trangThai'   => 'Sẵn sàng',
        ]);

        $this->roomP102 = Phong::create([
            'maLoaiPhong' => $this->standardType->id,
            'tenPhong'    => 'P102',
            'tang'        => 1,
            'trangThai'   => 'Sẵn sàng',
        ]);

        $this->roomP201 = Phong::create([
            'maLoaiPhong' => $this->vipType->id,
            'tenPhong'    => 'P201',
            'tang'        => 2,
            'trangThai'   => 'Sẵn sàng',
        ]);

        $this->roomP202Maintenance = Phong::create([
            'maLoaiPhong' => $this->vipType->id,
            'tenPhong'    => 'P202',
            'tang'        => 2,
            'trangThai'   => 'Đang bảo trì',
        ]);

        $this->roomP203Retired = Phong::create([
            'maLoaiPhong' => $this->standardType->id,
            'tenPhong'    => 'P203',
            'tang'        => 2,
            'trangThai'   => 'Ngưng khai thác',
        ]);

        // 4. Khách hàng
        $this->customerUser = Tai_Khoan::create([
            'tenDangNhap' => 'khach_hang_uc03',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->customerProfile = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser->id,
            'hoTen'       => 'Nguyễn Văn Khách',
            'cccd'        => '079201000001',
            'email'       => 'khach@example.com',
            'soDienThoai' => '0901234567',
            'diaChi'      => '123 Đường ABC, Quận 1',
        ]);

        // 5. Quản lý
        $this->managerUser = Tai_Khoan::create([
            'tenDangNhap' => 'quan_ly_uc03',
            'password'    => Hash::make('Password123@'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->managerProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->managerUser->id,
            'hoTen'       => 'Lê Quản Lý',
            'ngaySinh'    => '1985-01-01',
            'cccd'        => '079201000002',
            'soDienThoai' => '0909876543',
            'chucVu'      => 'Quản lý',
            'trangThai'   => 'Đang làm việc',
        ]);
    }

    /**
     * 1. Khách vãng lai gọi API tìm kiếm không cần Bearer Token.
     */
    public function test_guest_can_search_rooms_without_token(): void
    {
        $response = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=2');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 200)
            ->assertJsonPath('message', 'Tìm phòng thành công.')
            ->assertJsonStructure([
                'success',
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'tenPhong',
                        'tang',
                        'trangThai',
                        'hinhAnh',
                        'giaTieuChuan',
                        'sucChuaToiDa',
                        'loaiPhong' => [
                            'id',
                            'tenLoai',
                            'moTa',
                            'giaTieuChuan',
                            'sucChuaToiDa',
                        ],
                        'danhGia' => [
                            'diemTrungBinh',
                            'soLuotDanhGia',
                        ],
                    ],
                ],
                'meta' => [
                    'pagination' => [
                        'total',
                        'per_page',
                        'current_page',
                        'last_page',
                    ],
                ],
            ]);
    }

    /**
     * 2. Response public không chứa dữ liệu nhạy cảm của khách lưu trú hay mã booking.
     */
    public function test_search_and_detail_responses_do_not_leak_customer_private_info(): void
    {
        // Tạo đơn đặt và đợt lưu trú đang ở cho phòng P101
        $booking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => now(),
            'ngayNhanPhong' => '2026-12-01 14:00:00',
            'ngayTraPhong'  => '2026-12-05 12:00:00',
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đang ở',
        ]);
        $chiTiet = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $booking->id,
            'maPhong'        => $this->roomP101->id,
            'giaPhongApDung' => 500000,
            'soLuongKhach'   => 2,
        ]);
        Luu_Tru::create([
            'maChiTiet'    => $chiTiet->id,
            'thoiGianNhan' => '2026-12-01 14:00:00',
            'thoiGianTra'  => '2026-12-05 12:00:00',
            'trangThai'    => 'Đang ở',
        ]);

        // 1. Kiểm tra search response
        $searchRes = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=2');
        $searchRes->assertStatus(200);

        $jsonStr = $searchRes->getContent();
        $this->assertStringNotContainsString('079201000001', $jsonStr);
        $this->assertStringNotContainsString('0901234567', $jsonStr);
        $this->assertStringNotContainsString('thongTinLuuTru', $jsonStr);

        // 2. Kiểm tra detail response cho khách vãng lai
        $detailRes = $this->getJson("/api/v1/rooms/{$this->roomP101->id}");
        $detailRes->assertStatus(200);
        $detailJson = $detailRes->getContent();
        $this->assertStringNotContainsString('079201000001', $detailJson);
        $this->assertStringNotContainsString('0901234567', $detailJson);
        $this->assertStringNotContainsString('thongTinLuuTru', $detailJson);

        // 3. Khách hàng đã đăng nhập cũng nhận cùng cấu trúc dữ liệu an toàn
        Sanctum::actingAs($this->customerUser);
        $custDetailRes = $this->getJson("/api/v1/rooms/{$this->roomP101->id}");
        $custDetailRes->assertStatus(200);
        $custJson = $custDetailRes->getContent();
        $this->assertStringNotContainsString('079201000001', $custJson);
        $this->assertStringNotContainsString('thongTinLuuTru', $custJson);
    }

    /**
     * 3. Phòng có đơn đặt phòng giao nhau với khoảng thời gian tìm kiếm bị loại khỏi kết quả.
     */
    public function test_overlapping_booking_excludes_room_from_search(): void
    {
        // P101 bị đặt từ 10/12 đến 15/12
        $booking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => now(),
            'ngayNhanPhong' => '2026-12-10 14:00:00',
            'ngayTraPhong'  => '2026-12-15 12:00:00',
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đã xác nhận',
        ]);
        Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $booking->id,
            'maPhong'        => $this->roomP101->id,
            'giaPhongApDung' => 500000,
            'soLuongKhach'   => 2,
        ]);

        // Tìm từ 12/12 đến 14/12 (nằm trọn bên trong lịch đặt)
        $response = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-12&ngayTraPhong=2026-12-14&soLuongKhach=2');
        $response->assertStatus(200);

        $roomIds = collect($response->json('data'))->pluck('id')->all();
        $this->assertNotContains($this->roomP101->id, $roomIds);
        $this->assertContains($this->roomP102->id, $roomIds);
        $this->assertContains($this->roomP201->id, $roomIds);
    }

    /**
     * 4. Đơn đặt phòng đã hủy không chiếm phòng (phòng vẫn xuất hiện trong kết quả).
     */
    public function test_cancelled_booking_does_not_block_room(): void
    {
        $cancelledBooking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => now(),
            'ngayNhanPhong' => '2026-12-10 14:00:00',
            'ngayTraPhong'  => '2026-12-15 12:00:00',
            'soLuongKhach'  => 2,
            'tienCoc'       => 0,
            'trangThai'     => 'Đã hủy',
        ]);
        Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $cancelledBooking->id,
            'maPhong'        => $this->roomP101->id,
            'giaPhongApDung' => 500000,
            'soLuongKhach'   => 2,
        ]);

        $response = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-12&ngayTraPhong=2026-12-14&soLuongKhach=2');
        $response->assertStatus(200);

        $roomIds = collect($response->json('data'))->pluck('id')->all();
        $this->assertContains($this->roomP101->id, $roomIds);
    }

    /**
     * 5. Hai booking kề nhau tại mốc giờ check-out / check-in (nửa mở) không bị xem là xung đột.
     */
    public function test_boundary_contiguous_dates_do_not_conflict(): void
    {
        // Đơn 1: trả phòng lúc 12:00 ngày 2026-12-10
        $bookingPrev = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => now(),
            'ngayNhanPhong' => '2026-12-08 14:00:00',
            'ngayTraPhong'  => '2026-12-10 12:00:00',
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đã xác nhận',
        ]);
        Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $bookingPrev->id,
            'maPhong'        => $this->roomP101->id,
            'giaPhongApDung' => 500000,
            'soLuongKhach'   => 2,
        ]);

        // Đơn 2: nhận phòng lúc 14:00 ngày 2026-12-12
        $bookingNext = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => now(),
            'ngayNhanPhong' => '2026-12-12 14:00:00',
            'ngayTraPhong'  => '2026-12-15 12:00:00',
            'soLuongKhach'  => 2,
            'tienCoc'       => 500000,
            'trangThai'     => 'Đã xác nhận',
        ]);
        Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $bookingNext->id,
            'maPhong'        => $this->roomP101->id,
            'giaPhongApDung' => 500000,
            'soLuongKhach'   => 2,
        ]);

        // Tìm kiếm chính xác khoảng giữa: nhận phòng 10/12 và trả phòng 12/12
        $response = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=2');
        $response->assertStatus(200);

        $roomIds = collect($response->json('data'))->pluck('id')->all();
        $this->assertContains($this->roomP101->id, $roomIds);
    }

    /**
     * 6. Phòng có sức chứa nhỏ hơn số khách yêu cầu bị loại bỏ khỏi kết quả.
     */
    public function test_room_with_insufficient_capacity_is_excluded(): void
    {
        // Standard có sức chứa 2; VIP có sức chứa 4. Tìm kiếm 3 khách -> chỉ thấy VIP P201
        $response = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=3');
        $response->assertStatus(200);

        $roomIds = collect($response->json('data'))->pluck('id')->all();
        $this->assertNotContains($this->roomP101->id, $roomIds);
        $this->assertNotContains($this->roomP102->id, $roomIds);
        $this->assertContains($this->roomP201->id, $roomIds);
    }

    /**
     * 7. Phòng đang bảo trì, ngưng khai thác hoặc thuộc loại phòng ngừng kinh doanh không xuất hiện.
     */
    public function test_maintenance_retired_rooms_and_inactive_room_types_are_excluded(): void
    {
        // Gán phòng P999 vào loại phòng đã ngừng kinh doanh
        $roomRetiredType = Phong::create([
            'maLoaiPhong' => $this->retiredType->id,
            'tenPhong'    => 'P999',
            'tang'        => 3,
            'trangThai'   => 'Sẵn sàng',
        ]);

        $response = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=1');
        $response->assertStatus(200);

        $roomIds = collect($response->json('data'))->pluck('id')->all();
        $this->assertNotContains($this->roomP202Maintenance->id, $roomIds);
        $this->assertNotContains($this->roomP203Retired->id, $roomIds);
        $this->assertNotContains($roomRetiredType->id, $roomIds);
    }

    /**
     * 8. Kiểm tra các trường hợp validation dữ liệu tìm kiếm thất bại trả 422.
     */
    public function test_search_validation_failures_return_422(): void
    {
        // 1. Thiếu ngày nhận phòng
        $this->getJson('/api/v1/rooms/search?ngayTraPhong=2026-12-12&soLuongKhach=2')
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['ngayNhanPhong']);

        // 2. Thiếu ngày trả phòng
        $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&soLuongKhach=2')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ngayTraPhong']);

        // 3. Ngày trả trùng ngày nhận (after:ngayNhanPhong)
        $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-10&soLuongKhach=2')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ngayTraPhong']);

        // 4. Ngày trả trước ngày nhận
        $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-15&ngayTraPhong=2026-12-10&soLuongKhach=2')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ngayTraPhong']);

        // 5. Số khách = 0 hoặc âm
        $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=0')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['soLuongKhach']);

        // 6. Giá đến nhỏ hơn giá từ
        $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=2&giaTu=1000000&giaDen=500000')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['giaDen']);

        // 7. Mã loại phòng không tồn tại
        $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=2&maLoaiPhong=999999')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['maLoaiPhong']);
    }

    /**
     * 9. Lọc theo mã loại phòng, tầng và khoảng giá.
     */
    public function test_filter_by_room_type_floor_and_price_range(): void
    {
        // 1. Lọc theo maLoaiPhong
        $resType = $this->getJson("/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=1&maLoaiPhong={$this->vipType->id}");
        $resType->assertStatus(200);
        $idsType = collect($resType->json('data'))->pluck('id')->all();
        $this->assertEquals([$this->roomP201->id], $idsType);

        // 2. Lọc theo tầng
        $resFloor = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=1&tang=1');
        $resFloor->assertStatus(200);
        $idsFloor = collect($resFloor->json('data'))->pluck('id')->all();
        $this->assertContains($this->roomP101->id, $idsFloor);
        $this->assertContains($this->roomP102->id, $idsFloor);
        $this->assertNotContains($this->roomP201->id, $idsFloor);

        // 3. Lọc theo khoảng giá
        $resPrice = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=1&giaTu=1000000&giaDen=2000000');
        $resPrice->assertStatus(200);
        $idsPrice = collect($resPrice->json('data'))->pluck('id')->all();
        $this->assertEquals([$this->roomP201->id], $idsPrice);
    }

    /**
     * 10. Phân trang trả đúng metadata và số lượng per_page.
     */
    public function test_search_pagination_works_correctly(): void
    {
        $response = $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=1&per_page=2&page=1');

        $response->assertStatus(200)
            ->assertJsonPath('meta.pagination.per_page', 2)
            ->assertJsonPath('meta.pagination.current_page', 1)
            ->assertJsonPath('meta.pagination.total', 3);

        $this->assertCount(2, $response->json('data'));
    }

    /**
     * 11. Xem chi tiết phòng công khai hiển thị đúng giá, tiện nghi và điểm đánh giá tổng hợp.
     */
    public function test_view_public_room_detail_with_amenities_and_ratings(): void
    {
        // Tạo đánh giá mẫu cho phòng P201
        $booking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => now()->subDays(10),
            'ngayNhanPhong' => now()->subDays(9),
            'ngayTraPhong'  => now()->subDays(7),
            'soLuongKhach'  => 2,
            'tienCoc'       => 1000000,
            'trangThai'     => 'Đã hoàn thành',
        ]);
        $chiTiet = Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $booking->id,
            'maPhong'        => $this->roomP201->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);
        $luuTru = Luu_Tru::create([
            'maChiTiet'    => $chiTiet->id,
            'thoiGianNhan' => now()->subDays(9),
            'thoiGianTra'  => now()->subDays(7),
            'trangThai'    => 'Đã trả',
        ]);

        Danh_Gia::create([
            'maKhachHang' => $this->customerProfile->id,
            'maLuuTru'    => $luuTru->id,
            'diemDanhGia' => 5,
            'noiDung'     => 'Phòng view đẹp tuyệt vời!',
            'ngayDanhGia' => now()->subDays(6),
        ]);

        // Gọi endpoint public detail
        $response = $this->getJson("/api/v1/rooms/{$this->roomP201->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $this->roomP201->id)
            ->assertJsonPath('data.tenPhong', 'P201')
            ->assertJsonPath('data.giaTieuChuan', 1200000)
            ->assertJsonPath('data.sucChuaToiDa', 4)
            ->assertJsonPath('data.loaiPhong.tenLoai', 'VIP Suite')
            ->assertJsonPath('data.danhGia.diemTrungBinh', 5)
            ->assertJsonPath('data.danhGia.soLuotDanhGia', 1);

        $amenityNames = collect($response->json('data.tienNghi'))->pluck('tenTienNghi')->all();
        $this->assertContains('Wifi tốc độ cao', $amenityNames);
        $this->assertContains('Smart TV 55 inch', $amenityNames);

        // Đảm bảo không chứa trường nhạy cảm
        $this->assertArrayNotHasKey('thongTinLuuTru', $response->json('data'));
    }

    /**
     * 12. Xem chi tiết phòng với khoảng ngày kiểm tra khả dụng (khaDung: true/false).
     */
    public function test_view_room_detail_with_date_range_calculates_availability(): void
    {
        // Đặt P201 từ 10/12 đến 12/12
        $booking = Dat_Phong::create([
            'maKhachHang'   => $this->customerProfile->id,
            'ngayDat'       => now(),
            'ngayNhanPhong' => '2026-12-10 14:00:00',
            'ngayTraPhong'  => '2026-12-12 12:00:00',
            'soLuongKhach'  => 2,
            'tienCoc'       => 1000000,
            'trangThai'     => 'Đã xác nhận',
        ]);
        Chi_Tiet_Dat_Phong::create([
            'maDatPhong'     => $booking->id,
            'maPhong'        => $this->roomP201->id,
            'giaPhongApDung' => 1200000,
            'soLuongKhach'   => 2,
        ]);

        // 1. Kiểm tra ngày trùng -> khaDung = false
        $resConflict = $this->getJson("/api/v1/rooms/{$this->roomP201->id}?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12");
        $resConflict->assertStatus(200)
            ->assertJsonPath('data.khaDung', false)
            ->assertJsonPath('data.tinhTrangKhaDung', 'Đã có khách đặt trong khoảng thời gian này');

        // 2. Kiểm tra ngày không trùng -> khaDung = true
        $resFree = $this->getJson("/api/v1/rooms/{$this->roomP201->id}?ngayNhanPhong=2026-12-15&ngayTraPhong=2026-12-18");
        $resFree->assertStatus(200)
            ->assertJsonPath('data.khaDung', true)
            ->assertJsonPath('data.tinhTrangKhaDung', 'Khả dụng');

        // 3. Phòng đang bảo trì -> khaDung = false
        $resMaint = $this->getJson("/api/v1/rooms/{$this->roomP202Maintenance->id}");
        $resMaint->assertStatus(200)
            ->assertJsonPath('data.khaDung', false)
            ->assertJsonPath('data.tinhTrangKhaDung', 'Đang bảo trì');
    }

    /**
     * 13. Xem chi tiết phòng không tồn tại trả 404.
     */
    public function test_view_non_existent_room_returns_404(): void
    {
        $response = $this->getJson('/api/v1/rooms/999999');
        $response->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Không tìm thấy phòng.');

        $resPublic = $this->getJson('/api/v1/rooms/999999/public');
        $resPublic->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Không tìm thấy phòng.');
    }

    /**
     * 14. Khách vãng lai gọi API danh mục loại phòng công khai để nạp bộ lọc.
     */
    public function test_guest_can_fetch_public_room_types_for_filters(): void
    {
        $response = $this->getJson('/api/v1/room-types/public');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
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
                        'tienNghi',
                    ],
                ],
            ]);

        // Loại phòng ngừng kinh doanh không xuất hiện trong danh mục công khai
        $names = collect($response->json('data'))->pluck('tenLoai')->all();
        $this->assertContains('Tiêu Chuẩn', $names);
        $this->assertContains('VIP Suite', $names);
        $this->assertNotContains('Loại Phòng Cũ', $names);
    }

    /**
     * 15. Hoạt động tìm kiếm là chỉ đọc, không làm thay đổi bản ghi nào trong CSDL.
     */
    public function test_search_operation_is_strictly_read_only(): void
    {
        $roomCountBefore = Phong::count();
        $bookingCountBefore = Dat_Phong::count();

        $this->getJson('/api/v1/rooms/search?ngayNhanPhong=2026-12-10&ngayTraPhong=2026-12-12&soLuongKhach=2');
        $this->getJson("/api/v1/rooms/{$this->roomP101->id}");

        $this->assertSame($roomCountBefore, Phong::count());
        $this->assertSame($bookingCountBefore, Dat_Phong::count());
    }
}
