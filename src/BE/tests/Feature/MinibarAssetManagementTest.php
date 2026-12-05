<?php

namespace Tests\Feature;

use App\Models\Chi_Tiet_Dat_Phong;
use App\Models\Chi_Tiet_Hoa_Don;
use App\Models\Dat_Phong;
use App\Models\Ghi_Nhan_Tai_San;
use App\Models\Hoa_Don;
use App\Models\Khach_Hang;
use App\Models\Loai_Phong;
use App\Models\Luu_Tru;
use App\Models\Nhan_Vien;
use App\Models\Phat_Sinh_Minibar;
use App\Models\Phong;
use App\Models\San_Pham_Minibar;
use App\Models\Tai_Khoan;
use App\Models\Tai_San;
use Carbon\Carbon;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\VaiTroQuyenSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MinibarAssetManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Tai_Khoan $customerUser;
    protected Khach_Hang $customerProfile;

    protected Tai_Khoan $receptionistUser;
    protected Nhan_Vien $receptionistProfile;

    protected Tai_Khoan $housekeeperUser;
    protected Nhan_Vien $housekeeperProfile;

    protected Tai_Khoan $managerUser;
    protected Nhan_Vien $managerProfile;

    protected Loai_Phong $roomType;
    protected Phong $room101;
    protected Phong $room102;

    protected Dat_Phong $booking;
    protected Chi_Tiet_Dat_Phong $bookingDetail;
    protected Luu_Tru $stay;
    protected Hoa_Don $invoice;

    protected San_Pham_Minibar $minibarWater;
    protected San_Pham_Minibar $minibarSnack;
    protected San_Pham_Minibar $minibarInactive;

    protected Tai_San $assetTv;
    protected Tai_San $assetAc;
    protected Tai_San $assetOtherRoom;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Chạy Seeders vai trò & quyền
        $this->seed(VaiTroSeeder::class);
        $this->seed(QuyenSeeder::class);
        $this->seed(VaiTroQuyenSeeder::class);

        // 2. Tạo tài khoản Khách hàng
        $this->customerUser = Tai_Khoan::create([
            'tenDangNhap' => 'customer_uc24',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->customerProfile = Khach_Hang::create([
            'maTaiKhoan'  => $this->customerUser->id,
            'hoTen'       => 'Nguyễn Văn Khách UC24',
            'cccd'        => '001200000024',
            'email'       => 'customer24@example.com',
            'soDienThoai' => '0901000024',
            'diaChi'      => 'Hà Nội',
        ]);

        // 3. Tạo tài khoản Lễ tân
        $this->receptionistUser = Tai_Khoan::create([
            'tenDangNhap' => 'letan_uc24',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->receptionistProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->receptionistUser->id,
            'hoTen'       => 'Trần Lễ Tân UC24',
            'ngaySinh'    => '1995-05-15',
            'cccd'        => '001200000025',
            'email'       => 'letan24@example.com',
            'soDienThoai' => '0902000025',
            'diaChi'      => 'Đà Nẵng',
            'chucVu'      => 'Lễ tân',
            'luong'       => 8000000,
            'ngayVaoLam'  => Carbon::now()->subMonths(6),
            'trangThai'   => 'Đang làm việc',
        ]);

        // 4. Tạo tài khoản Buồng phòng
        $this->housekeeperUser = Tai_Khoan::create([
            'tenDangNhap' => 'buongphong_uc24',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->housekeeperProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->housekeeperUser->id,
            'hoTen'       => 'Phạm Buồng Phòng UC24',
            'ngaySinh'    => '1992-02-20',
            'cccd'        => '001200000026',
            'email'       => 'buongphong24@example.com',
            'soDienThoai' => '0904000026',
            'diaChi'      => 'Hải Phòng',
            'chucVu'      => 'Buồng phòng',
            'luong'       => 7000000,
            'ngayVaoLam'  => Carbon::now()->subMonths(3),
            'trangThai'   => 'Đang làm việc',
        ]);

        // 5. Tạo tài khoản Quản lý
        $this->managerUser = Tai_Khoan::create([
            'tenDangNhap' => 'quanly_uc24',
            'password'    => Hash::make('Password123!'),
            'trangThai'   => 'Hoạt động',
        ]);
        $this->managerProfile = Nhan_Vien::create([
            'maTaiKhoan'  => $this->managerUser->id,
            'hoTen'       => 'Lê Quản Lý UC24',
            'ngaySinh'    => '1988-08-18',
            'cccd'        => '001200000027',
            'email'       => 'quanly24@example.com',
            'soDienThoai' => '0903000027',
            'diaChi'      => 'Hồ Chí Minh',
            'chucVu'      => 'Quản lý',
            'luong'       => 20000000,
            'ngayVaoLam'  => Carbon::now()->subYears(2),
            'trangThai'   => 'Đang làm việc',
        ]);

        // 6. Tạo loại phòng và phòng mẫu
        $this->roomType = Loai_Phong::create([
            'tenLoai'        => 'Suite Room UC24',
            'moTa'           => 'Phòng Suite cao cấp',
            'giaTieuChuan'   => 1500000,
            'sucChuaToiDa'   => 2,
            'soGiuong'       => 1,
            'trangThai'      => 'Đang hoạt động',
        ]);

        $this->room101 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'soPhong'     => '101',
            'tenPhong'    => 'Phòng 101',
            'tang'        => 1,
            'trangThai'   => 'Có khách',
        ]);

        $this->room102 = Phong::create([
            'maLoaiPhong' => $this->roomType->id,
            'soPhong'     => '102',
            'tenPhong'    => 'Phòng 102',
            'tang'        => 1,
            'trangThai'   => 'Trống',
        ]);

        // 7. Tạo đặt phòng, chi tiết và đợt lưu trú đang hoạt động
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
            'giaPhongApDung' => 1500000,
            'soLuongKhach'   => 2,
        ]);

        $this->stay = Luu_Tru::create([
            'maChiTiet'    => $this->bookingDetail->id,
            'thoiGianNhan' => Carbon::now()->subDays(1),
            'thoiGianTra'  => Carbon::now()->addDays(2),
            'trangThai'    => 'Đang ở',
        ]);

        $this->invoice = Hoa_Don::create([
            'maLuuTru'  => $this->stay->id,
            'ngayLap'   => Carbon::now()->subDays(1),
            'tongTien'  => 1500000,
            'trangThai' => 'Chờ thanh toán',
        ]);

        // 8. Tạo danh mục sản phẩm minibar mẫu
        $this->minibarWater = San_Pham_Minibar::create([
            'tenSanPham' => 'Nước suối Aquafina 500ml',
            'donGia'     => 20000,
            'donViTinh'  => 'Chai',
            'trangThai'  => 'Kinh doanh',
        ]);

        $this->minibarSnack = San_Pham_Minibar::create([
            'tenSanPham' => 'Snack khoai tây Lays',
            'donGia'     => 25000,
            'donViTinh'  => 'Gói',
            'trangThai'  => 'Kinh doanh',
        ]);

        $this->minibarInactive = San_Pham_Minibar::create([
            'tenSanPham' => 'Nước ngọt Pepsi đã ngưng',
            'donGia'     => 18000,
            'donViTinh'  => 'Lon',
            'trangThai'  => 'Ngừng kinh doanh',
        ]);

        // 9. Tạo tài sản mẫu cho phòng 101 và 102
        $this->assetTv = Tai_San::create([
            'maPhong'   => $this->room101->id,
            'tenTaiSan' => 'Tivi Sony 55 inch',
            'tinhTrang' => 'Tốt',
            'giaTri'    => 12000000,
        ]);

        $this->assetAc = Tai_San::create([
            'maPhong'   => $this->room101->id,
            'tenTaiSan' => 'Điều hòa Daikin Inverter',
            'tinhTrang' => 'Tốt',
            'giaTri'    => 10000000,
        ]);

        $this->assetOtherRoom = Tai_San::create([
            'maPhong'   => $this->room102->id,
            'tenTaiSan' => 'Bình siêu tốc phòng 102',
            'tinhTrang' => 'Tốt',
            'giaTri'    => 500000,
        ]);
    }

    /**
     * Kịch bản 1: Người dùng chưa đăng nhập không thể truy cập các endpoint minibar/tài sản (401).
     */
    public function test_unauthenticated_user_cannot_access_minibar_or_asset_endpoints(): void
    {
        $this->getJson('/api/v1/minibar-usages')->assertStatus(401);
        $this->postJson('/api/v1/minibar-usages', [])->assertStatus(401);
        $this->getJson('/api/v1/asset-incidents')->assertStatus(401);
        $this->postJson('/api/v1/asset-incidents', [])->assertStatus(401);
    }

    /**
     * Kịch bản 2: Vai trò Khách hàng không được phép ghi nhận hoặc truy cập (403).
     */
    public function test_customer_cannot_record_minibar_or_asset_incidents(): void
    {
        Sanctum::actingAs($this->customerUser);

        $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 1],
            ],
        ])->assertStatus(403);

        $this->postJson('/api/v1/asset-incidents', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng',
            'soTienBoiThuong' => 100000,
        ])->assertStatus(403);

        $this->getJson('/api/v1/minibar-usages')->assertStatus(403);
        $this->getJson('/api/v1/asset-incidents')->assertStatus(403);
    }

    /**
     * Kịch bản 3: Nhân viên buồng phòng có thể xem danh mục minibar và tài sản phòng (200).
     */
    public function test_housekeeper_can_view_minibar_products_and_room_assets(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $responseMinibar = $this->getJson('/api/v1/minibar-products?all=true');
        $responseMinibar->assertStatus(200)
            ->assertJsonPath('success', true);

        $responseAssets = $this->getJson('/api/v1/assets?maPhong=' . $this->room101->id);
        $responseAssets->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    /**
     * Kịch bản 4: Nhân viên buồng phòng ghi nhận minibar thành công, snapshot đơn giá và cộng hóa đơn (200).
     */
    public function test_housekeeper_can_record_minibar_usage_successfully(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $initialTotal = $this->invoice->tongTien; // 1.500.000

        $response = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 2], // 2 * 20.000 = 40.000
                ['maSanPham' => $this->minibarSnack->id, 'soLuong' => 3], // 3 * 25.000 = 75.000
            ],
        ]);

        $expectedAdded = 40000 + 75000; // 115.000
        $expectedTotal = $initialTotal + $expectedAdded; // 1.615.000

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.maLuuTru', $this->stay->id)
            ->assertJsonPath('data.tongPhatSinh', $expectedAdded)
            ->assertJsonPath('data.tongTienHoaDon', $expectedTotal);

        // Kiểm tra database có 2 bản ghi phát sinh minibar với đúng snapshot đơn giá
        $this->assertDatabaseHas('phat_sinh_minibar', [
            'maLuuTru'     => $this->stay->id,
            'maSanPham'    => $this->minibarWater->id,
            'soLuong'      => 2,
            'donGiaApDung' => 20000,
        ]);

        $this->assertDatabaseHas('phat_sinh_minibar', [
            'maLuuTru'     => $this->stay->id,
            'maSanPham'    => $this->minibarSnack->id,
            'soLuong'      => 3,
            'donGiaApDung' => 25000,
        ]);

        // Kiểm tra database có 2 dòng chi tiết hóa đơn
        $this->assertDatabaseHas('chi_tiet_hoa_don', [
            'maHoaDon'  => $this->invoice->id,
            'noiDung'   => "Minibar: {$this->minibarWater->tenSanPham} (x2)",
            'soLuong'   => 2,
            'donGia'    => 20000,
            'thanhTien' => 40000,
        ]);

        $this->assertDatabaseHas('chi_tiet_hoa_don', [
            'maHoaDon'  => $this->invoice->id,
            'noiDung'   => "Minibar: {$this->minibarSnack->tenSanPham} (x3)",
            'soLuong'   => 3,
            'donGia'    => 25000,
            'thanhTien' => 75000,
        ]);

        // Hóa đơn được cộng đúng tổng tiền
        $this->assertEquals($expectedTotal, $this->invoice->fresh()->tongTien);
    }

    /**
     * Kịch bản 5: Lễ tân cũng có thể ghi nhận minibar thành công (200).
     */
    public function test_receptionist_can_record_minibar_usage_successfully(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $response = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 1],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('phat_sinh_minibar', [
            'maLuuTru'     => $this->stay->id,
            'maSanPham'    => $this->minibarWater->id,
            'soLuong'      => 1,
            'donGiaApDung' => 20000,
        ]);
    }

    /**
     * Kịch bản 6: Validation lỗi khi thiếu thông tin ghi nhận minibar (422).
     */
    public function test_record_minibar_fails_when_required_fields_missing(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $response = $this->postJson('/api/v1/minibar-usages', []);
        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['maLuuTru', 'danhSachSanPham']]);
    }

    /**
     * Kịch bản 7: Validation lỗi khi số lượng minibar <= 0 hoặc không phải số nguyên (422).
     */
    public function test_record_minibar_fails_when_quantity_is_invalid(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $response = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 0],
            ],
        ]);
        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    /**
     * Kịch bản 8: Trả về 404 khi đợt lưu trú hoặc sản phẩm không tồn tại.
     */
    public function test_record_minibar_fails_when_stay_or_product_not_found(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        // Lưu trú không tồn tại
        $responseStay = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => 999999,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 1],
            ],
        ]);
        $responseStay->assertStatus(404);

        // Sản phẩm không tồn tại
        $responseProduct = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => 888888, 'soLuong' => 1],
            ],
        ]);
        $responseProduct->assertStatus(404);
    }

    /**
     * Kịch bản 9: Không thể ghi nhận sản phẩm minibar đã ngừng kinh doanh (409).
     */
    public function test_record_minibar_fails_when_product_is_retired(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $response = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarInactive->id, 'soLuong' => 1],
            ],
        ]);

        $response->assertStatus(409)
            ->assertJsonPath('success', false);
    }

    /**
     * Kịch bản 10: Không thể ghi nhận minibar cho đợt lưu trú đã kết thúc (409).
     */
    public function test_record_minibar_fails_when_stay_is_not_active(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $this->stay->update(['trangThai' => 'Đã trả phòng']);

        $response = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 1],
            ],
        ]);

        $response->assertStatus(409)
            ->assertJsonPath('success', false);
    }

    /**
     * Kịch bản 11: Không thể ghi nhận minibar khi hóa đơn đã thanh toán (409).
     */
    public function test_record_minibar_fails_when_invoice_is_already_paid(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $this->invoice->update(['trangThai' => 'Đã thanh toán']);

        $response = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 1],
            ],
        ]);

        $response->assertStatus(409)
            ->assertJsonPath('success', false);
    }

    /**
     * Kịch bản 12: Đơn giá snapshot được bảo toàn lịch sử khi bảng danh mục đổi giá sau đó (BR01.8, BR04.5).
     */
    public function test_historical_minibar_price_snapshot_preserved(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        // Ghi nhận lần đầu với giá 20.000
        $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 1],
            ],
        ])->assertStatus(200);

        // Quản lý tăng giá nước suối lên 30.000
        $this->minibarWater->update(['donGia' => 30000]);

        // Bản ghi lịch sử tiêu thụ và chi tiết hóa đơn vẫn phải giữ giá 20.000
        $phatSinh = Phat_Sinh_Minibar::where('maLuuTru', $this->stay->id)
            ->where('maSanPham', $this->minibarWater->id)
            ->first();

        $this->assertEquals(20000, $phatSinh->donGiaApDung);

        $chiTiet = Chi_Tiet_Hoa_Don::where('maHoaDon', $this->invoice->id)
            ->where('noiDung', 'like', '%Nước suối%')
            ->first();

        $this->assertEquals(20000, $chiTiet->donGia);
        $this->assertEquals(20000, $chiTiet->thanhTien);
    }

    /**
     * Kịch bản 13: Ghi nhận sự cố tài sản hư hỏng thành công, tạo ghi nhận tài sản và cộng hóa đơn (201).
     */
    public function test_housekeeper_can_record_asset_incident_successfully(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $initialTotal = $this->invoice->tongTien; // 1.500.000
        $compensation = 250000;

        $response = $this->postJson('/api/v1/asset-incidents', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng',
            'soTienBoiThuong' => $compensation,
            'ghiChu'          => 'Khách làm nứt màn hình tivi trong phòng',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.maLuuTru', $this->stay->id)
            ->assertJsonPath('data.maTaiSan', $this->assetTv->id)
            ->assertJsonPath('data.soTienBoiThuong', $compensation)
            ->assertJsonPath('data.tongTienHoaDon', $initialTotal + $compensation);

        // Kiểm tra database có bản ghi ghi_nhan_tai_san
        $this->assertDatabaseHas('ghi_nhan_tai_san', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng',
            'soTienBoiThuong' => $compensation,
        ]);

        // Kiểm tra database có dòng chi tiết hóa đơn
        $this->assertDatabaseHas('chi_tiet_hoa_don', [
            'maHoaDon'  => $this->invoice->id,
            'noiDung'   => "Bồi thường tài sản: {$this->assetTv->tenTaiSan} (Hư hỏng)",
            'soLuong'   => 1,
            'donGia'    => $compensation,
            'thanhTien' => $compensation,
        ]);

        // Tình trạng tài sản được cập nhật
        $this->assertEquals('Hư hỏng', $this->assetTv->fresh()->tinhTrang);

        // Hóa đơn được cộng đúng số tiền
        $this->assertEquals($initialTotal + $compensation, $this->invoice->fresh()->tongTien);
    }

    /**
     * Kịch bản 14: Lễ tân cũng có thể ghi nhận sự cố tài sản (201).
     */
    public function test_receptionist_can_record_asset_incident_successfully(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        $response = $this->postJson('/api/v1/asset-incidents', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetAc->id,
            'loaiPhatSinh'    => 'Mất mát',
            'soTienBoiThuong' => 150000,
            'ghiChu'          => 'Mất điều khiển điều hòa',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('ghi_nhan_tai_san', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetAc->id,
            'loaiPhatSinh'    => 'Mất mát',
            'soTienBoiThuong' => 150000,
        ]);
    }

    /**
     * Kịch bản 15: Ghi nhận sự cố với số tiền bồi thường = 0 không tạo khoản phí vào hóa đơn (201).
     */
    public function test_record_asset_incident_with_zero_compensation_does_not_charge_invoice(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $initialTotal = $this->invoice->tongTien;

        $response = $this->postJson('/api/v1/asset-incidents', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng nhẹ',
            'soTienBoiThuong' => 0,
            'ghiChu'          => 'Lỗi kỹ thuật tự phát sinh, khách sạn hỗ trợ không phạt',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('ghi_nhan_tai_san', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'soTienBoiThuong' => 0,
        ]);

        // Hóa đơn không bị thay đổi tổng tiền
        $this->assertEquals($initialTotal, $this->invoice->fresh()->tongTien);
    }

    /**
     * Kịch bản 16: Validation lỗi khi thiếu trường ghi nhận sự cố tài sản (422).
     */
    public function test_record_asset_incident_fails_when_required_fields_missing(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $response = $this->postJson('/api/v1/asset-incidents', []);
        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['maLuuTru', 'maTaiSan', 'loaiPhatSinh', 'soTienBoiThuong']]);
    }

    /**
     * Kịch bản 17: Validation lỗi khi ghi chú quá 255 ký tự (422).
     */
    public function test_record_asset_incident_fails_when_note_exceeds_255_chars(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $longNote = str_repeat('A', 256);

        $response = $this->postJson('/api/v1/asset-incidents', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng',
            'soTienBoiThuong' => 100000,
            'ghiChu'          => $longNote,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['ghiChu']]);
    }

    /**
     * Kịch bản 18: Trả về 409 khi tài sản không thuộc phòng của đợt lưu trú.
     */
    public function test_record_asset_incident_fails_when_asset_does_not_belong_to_stay_room(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        // $this->assetOtherRoom thuộc phòng 102, trong khi $this->stay ở phòng 101
        $response = $this->postJson('/api/v1/asset-incidents', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetOtherRoom->id,
            'loaiPhatSinh'    => 'Mất mát',
            'soTienBoiThuong' => 500000,
            'ghiChu'          => 'Ghi nhầm phòng',
        ]);

        $response->assertStatus(409)
            ->assertJsonPath('success', false);
    }

    /**
     * Kịch bản 19: Không thể ghi nhận tài sản khi đợt lưu trú đã kết thúc hoặc hóa đơn đã thanh toán (409).
     */
    public function test_record_asset_incident_fails_when_stay_is_inactive_or_invoice_paid(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $this->invoice->update(['trangThai' => 'Đã thanh toán']);

        $response = $this->postJson('/api/v1/asset-incidents', [
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng',
            'soTienBoiThuong' => 100000,
        ]);

        $response->assertStatus(409)
            ->assertJsonPath('success', false);
    }

    /**
     * Kịch bản 20: Nhân viên có thể tra cứu lịch sử phát sinh minibar và danh sách lưu trú đang hoạt động (200).
     */
    public function test_staff_can_query_minibar_usages_and_active_stays(): void
    {
        Sanctum::actingAs($this->receptionistUser);

        // Tạo phát sinh minibar
        Phat_Sinh_Minibar::create([
            'maLuuTru'     => $this->stay->id,
            'maSanPham'    => $this->minibarWater->id,
            'soLuong'      => 2,
            'donGiaApDung' => 20000,
            'thoiGian'     => Carbon::now(),
        ]);

        // Tra cứu lịch sử phát sinh minibar
        $responseUsages = $this->getJson('/api/v1/minibar-usages?maLuuTru=' . $this->stay->id);
        $responseUsages->assertStatus(200)
            ->assertJsonPath('success', true);

        // Tra cứu danh sách phòng/đợt lưu trú đang hoạt động
        $responseStays = $this->getJson('/api/v1/minibar-usages/active-stays');
        $responseStays->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    /**
     * Kịch bản 21: Nhân viên có thể tra cứu lịch sử sự cố tài sản (200).
     */
    public function test_staff_can_query_asset_incidents(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        Ghi_Nhan_Tai_San::create([
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng',
            'thoiGian'        => Carbon::now(),
            'soTienBoiThuong' => 200000,
            'ghiChu'          => 'Ghi nhận kiểm thử',
        ]);

        $response = $this->getJson('/api/v1/asset-incidents?maLuuTru=' . $this->stay->id);
        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    /**
     * Kịch bản 22: Quản lý có thể thêm và cập nhật sản phẩm minibar và tài sản (201/200).
     */
    public function test_manager_can_create_and_update_minibar_product_and_asset(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Tạo sản phẩm minibar mới
        $responseProduct = $this->postJson('/api/v1/minibar-products', [
            'tenSanPham' => 'Bia Tiger Lon 330ml',
            'donGia'     => 35000,
            'donViTinh'  => 'Lon',
            'trangThai'  => 'Kinh doanh',
        ]);
        $responseProduct->assertStatus(201);

        // Tạo tài sản mới
        $responseAsset = $this->postJson('/api/v1/assets', [
            'maPhong'   => $this->room101->id,
            'tenTaiSan' => 'Máy sấy tóc Philips',
            'tinhTrang' => 'Tốt',
            'giaTri'    => 400000,
        ]);
        $responseAsset->assertStatus(201);
    }

    /**
     * Kịch bản 23: Database transaction rollback toàn bộ khi có lỗi hệ thống xảy ra (500).
     */
    public function test_database_transaction_rollbacks_on_failure(): void
    {
        Sanctum::actingAs($this->housekeeperUser);

        $initialTotal = $this->invoice->tongTien;

        // Giả lập lỗi bằng cách gửi payload minibar hợp lệ nhưng xóa bảng chi_tiet_hoa_don để trigger QueryException trong transaction
        DB::statement('DROP TABLE chi_tiet_hoa_don');

        $response = $this->postJson('/api/v1/minibar-usages', [
            'maLuuTru'        => $this->stay->id,
            'danhSachSanPham' => [
                ['maSanPham' => $this->minibarWater->id, 'soLuong' => 1],
            ],
        ]);

        $response->assertStatus(500)
            ->assertJsonPath('success', false);

        // Kiểm tra không có bản ghi phat_sinh_minibar nào bị lưu dở dang
        $this->assertDatabaseMissing('phat_sinh_minibar', [
            'maLuuTru'  => $this->stay->id,
            'maSanPham' => $this->minibarWater->id,
        ]);
    }

    /**
     * Kịch bản 24: Phân quyền CRUD danh mục Minibar & Tài sản (Khách hàng 403 khi xem, Lễ tân/Buồng phòng 403 khi thêm/sửa/xóa).
     */
    public function test_minibar_and_asset_catalog_authorization_enforced(): void
    {
        // Khách hàng không được xem danh mục minibar & tài sản
        Sanctum::actingAs($this->customerUser);
        $this->getJson('/api/v1/minibar-products')->assertStatus(403)->assertJsonPath('success', false);
        $this->getJson('/api/v1/minibar-products/' . $this->minibarWater->id)->assertStatus(403);
        $this->getJson('/api/v1/assets')->assertStatus(403)->assertJsonPath('success', false);
        $this->getJson('/api/v1/assets/' . $this->assetTv->id)->assertStatus(403);

        // Lễ tân không được thêm/sửa/đổi trạng thái/xóa danh mục
        Sanctum::actingAs($this->receptionistUser);
        $this->postJson('/api/v1/minibar-products', [
            'tenSanPham' => 'Trà xanh Không Độ',
            'donGia'     => 20000,
            'donViTinh'  => 'Chai',
        ])->assertStatus(403);
        $this->putJson('/api/v1/minibar-products/' . $this->minibarWater->id . '/status', [
            'trangThai' => 'Ngừng kinh doanh',
        ])->assertStatus(403);
        $this->deleteJson('/api/v1/minibar-products/' . $this->minibarWater->id)->assertStatus(403);

        // Buồng phòng không được thêm/sửa/đổi tình trạng/xóa tài sản
        Sanctum::actingAs($this->housekeeperUser);
        $this->postJson('/api/v1/assets', [
            'maPhong'   => $this->room101->id,
            'tenTaiSan' => 'Bàn ủi hơi nước',
            'tinhTrang' => 'Tốt',
            'giaTri'    => 700000,
        ])->assertStatus(403);
        $this->putJson('/api/v1/assets/' . $this->assetTv->id . '/status', [
            'tinhTrang' => 'Đang bảo trì',
        ])->assertStatus(403);
        $this->deleteJson('/api/v1/assets/' . $this->assetTv->id)->assertStatus(403);
    }

    /**
     * Kịch bản 25: Quản lý thực hiện đầy đủ CRUD + updateStatus cho sản phẩm Minibar (201/200).
     */
    public function test_manager_can_perform_full_crud_on_minibar_products(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Create
        $createRes = $this->postJson('/api/v1/minibar-products', [
            'tenSanPham' => '  Nước tăng lực RedBull 250ml  ',
            'donGia'     => 25000,
            'donViTinh'  => 'Lon',
            'trangThai'  => 'Kinh doanh',
        ]);
        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tenSanPham', 'Nước tăng lực RedBull 250ml')
            ->assertJsonPath('data.donGia', 25000);

        $productId = $createRes->json('data.id');

        // Show
        $this->getJson('/api/v1/minibar-products/' . $productId)
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $productId)
            ->assertJsonPath('data.phat_sinh_minibars_count', 0);

        // Update
        $this->putJson('/api/v1/minibar-products/' . $productId, [
            'tenSanPham' => 'Nước tăng lực RedBull Thái',
            'donGia'     => 30000,
            'donViTinh'  => 'Lon',
            'trangThai'  => 'Còn hàng',
        ])->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tenSanPham', 'Nước tăng lực RedBull Thái')
            ->assertJsonPath('data.donGia', 30000);

        // Update status
        $this->putJson('/api/v1/minibar-products/' . $productId . '/status', [
            'trangThai' => 'Ngừng kinh doanh',
        ])->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.trangThai', 'Ngừng kinh doanh');

        // Delete (chưa có phát sinh -> xóa cứng thành công)
        $this->deleteJson('/api/v1/minibar-products/' . $productId)
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('san_pham_minibar', ['id' => $productId]);
    }

    /**
     * Kịch bản 26: Validation 422 cho sản phẩm Minibar (trùng tên, đơn giá âm, trạng thái không hợp lệ).
     */
    public function test_minibar_product_validation_rules(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Trùng tên sản phẩm đã có
        $this->postJson('/api/v1/minibar-products', [
            'tenSanPham' => $this->minibarWater->tenSanPham,
            'donGia'     => 20000,
            'donViTinh'  => 'Chai',
            'trangThai'  => 'Kinh doanh',
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['tenSanPham']]);

        // Đơn giá âm & trạng thái không hợp lệ
        $this->postJson('/api/v1/minibar-products', [
            'tenSanPham' => 'Sản phẩm lỗi',
            'donGia'     => -5000,
            'donViTinh'  => 'Chai',
            'trangThai'  => 'Trạng thái lạ',
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['donGia', 'trangThai']]);

        // 404 khi cập nhật / xóa ID không tồn tại
        $this->putJson('/api/v1/minibar-products/999999/status', ['trangThai' => 'Hết hàng'])->assertStatus(404);
        $this->deleteJson('/api/v1/minibar-products/999999')->assertStatus(404);
    }

    /**
     * Kịch bản 27: Chặn xóa cứng sản phẩm Minibar đã có phát sinh sử dụng (409 Conflict).
     */
    public function test_cannot_hard_delete_minibar_product_with_usage_history(): void
    {
        Sanctum::actingAs($this->managerUser);

        Phat_Sinh_Minibar::create([
            'maLuuTru'     => $this->stay->id,
            'maSanPham'    => $this->minibarWater->id,
            'soLuong'      => 1,
            'donGiaApDung' => 20000,
            'thoiGian'     => Carbon::now(),
        ]);

        $this->deleteJson('/api/v1/minibar-products/' . $this->minibarWater->id)
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('san_pham_minibar', ['id' => $this->minibarWater->id]);
    }

    /**
     * Kịch bản 28: Quản lý thực hiện đầy đủ CRUD + updateStatus cho Tài sản phòng (201/200).
     */
    public function test_manager_can_perform_full_crud_on_room_assets(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Create
        $createRes = $this->postJson('/api/v1/assets', [
            'maPhong'   => $this->room101->id,
            'tenTaiSan' => '  Két sắt điện tử Yale  ',
            'tinhTrang' => 'Mới',
            'giaTri'    => 3500000,
        ]);
        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tenTaiSan', 'Két sắt điện tử Yale')
            ->assertJsonPath('data.phong.id', $this->room101->id);

        $assetId = $createRes->json('data.id');

        // Show
        $this->getJson('/api/v1/assets/' . $assetId)
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $assetId);

        // Update (đổi phòng & cập nhật giá trị)
        $this->putJson('/api/v1/assets/' . $assetId, [
            'maPhong'   => $this->room102->id,
            'tenTaiSan' => 'Két sắt điện tử Yale Pro',
            'tinhTrang' => 'Tốt',
            'giaTri'    => 4000000,
        ])->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.maPhong', $this->room102->id)
            ->assertJsonPath('data.phong.id', $this->room102->id)
            ->assertJsonPath('data.giaTri', 4000000);

        // Update status
        $this->putJson('/api/v1/assets/' . $assetId . '/status', [
            'tinhTrang' => 'Đang bảo trì',
        ])->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tinhTrang', 'Đang bảo trì');

        // Delete (chưa có lịch sử sự cố -> xóa thành công)
        $this->deleteJson('/api/v1/assets/' . $assetId)
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('tai_san', ['id' => $assetId]);
    }

    /**
     * Kịch bản 29: Validation 422 cho Tài sản phòng (phòng không tồn tại, trùng tên trong cùng phòng, giá trị âm, tình trạng sai).
     */
    public function test_room_asset_validation_rules(): void
    {
        Sanctum::actingAs($this->managerUser);

        // Mã phòng không tồn tại
        $this->postJson('/api/v1/assets', [
            'maPhong'   => 999999,
            'tenTaiSan' => 'Đèn bàn ngủ',
            'tinhTrang' => 'Tốt',
            'giaTri'    => 300000,
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['maPhong']]);

        // Trùng tên tài sản trong cùng phòng 101
        $this->postJson('/api/v1/assets', [
            'maPhong'   => $this->room101->id,
            'tenTaiSan' => $this->assetTv->tenTaiSan,
            'tinhTrang' => 'Tốt',
            'giaTri'    => 12000000,
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['tenTaiSan']]);

        // Cùng tên tài sản nhưng ở phòng KHÁC (102) -> được phép (201)
        $this->postJson('/api/v1/assets', [
            'maPhong'   => $this->room102->id,
            'tenTaiSan' => $this->assetTv->tenTaiSan,
            'tinhTrang' => 'Tốt',
            'giaTri'    => 12000000,
        ])->assertStatus(201)
            ->assertJsonPath('success', true);

        // Giá trị âm & tình trạng không hợp lệ
        $this->postJson('/api/v1/assets', [
            'maPhong'   => $this->room101->id,
            'tenTaiSan' => 'Bàn trang điểm',
            'tinhTrang' => 'Tình trạng sai',
            'giaTri'    => -1000,
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['tinhTrang', 'giaTri']]);

        // 404 khi thao tác ID không tồn tại
        $this->putJson('/api/v1/assets/999999/status', ['tinhTrang' => 'Tốt'])->assertStatus(404);
        $this->deleteJson('/api/v1/assets/999999')->assertStatus(404);
    }

    /**
     * Kịch bản 30: Chặn xóa cứng Tài sản đã có lịch sử ghi nhận sự cố/bồi thường (409 Conflict).
     */
    public function test_cannot_hard_delete_asset_with_incident_history(): void
    {
        Sanctum::actingAs($this->managerUser);

        Ghi_Nhan_Tai_San::create([
            'maLuuTru'        => $this->stay->id,
            'maTaiSan'        => $this->assetTv->id,
            'loaiPhatSinh'    => 'Hư hỏng',
            'thoiGian'        => Carbon::now(),
            'soTienBoiThuong' => 300000,
            'ghiChu'          => 'Trầy màn hình',
        ]);

        $this->deleteJson('/api/v1/assets/' . $this->assetTv->id)
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('tai_san', ['id' => $this->assetTv->id]);
    }
}
