<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Kiểm tra DatabaseSeeder chạy mượt mà và nạp đầy đủ dữ liệu ảo mặc định.
     */
    public function test_database_seeder_runs_successfully_and_seeds_all_tables(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Kiểm tra vai trò & quyền
        $this->assertDatabaseHas('vai_tro', ['tenVaiTro' => 'Quản lý']);
        $this->assertDatabaseHas('vai_tro', ['tenVaiTro' => 'Lễ tân']);
        $this->assertDatabaseHas('vai_tro', ['tenVaiTro' => 'Buồng phòng']);
        $this->assertDatabaseHas('vai_tro', ['tenVaiTro' => 'Khách hàng']);
        $this->assertGreaterThanOrEqual(16, DB::table('quyen')->count());
        $this->assertGreaterThan(0, DB::table('vai_tro_quyen')->count());

        // 2. Kiểm tra loại phòng & tiện nghi
        $this->assertDatabaseHas('loai_phong', ['tenLoai' => 'Single Room']);
        $this->assertDatabaseHas('loai_phong', ['tenLoai' => 'Double Room']);
        $this->assertDatabaseHas('loai_phong', ['tenLoai' => 'VIP Suite']);
        $this->assertGreaterThanOrEqual(10, DB::table('tien_nghi')->count());
        $this->assertGreaterThan(0, DB::table('loai_phong_tien_nghi')->count());

        // 3. Kiểm tra dịch vụ & minibar & khuyến mãi
        $this->assertGreaterThanOrEqual(5, DB::table('dich_vu')->count());
        $this->assertGreaterThanOrEqual(5, DB::table('san_pham_minibar')->count());
        $this->assertGreaterThanOrEqual(3, DB::table('khuyen_mai')->count());

        // 4. Kiểm tra tài khoản người dùng
        $this->assertDatabaseHas('tai_khoan', ['tenDangNhap' => 'admin']);
        $this->assertDatabaseHas('tai_khoan', ['tenDangNhap' => 'letan01']);
        $this->assertDatabaseHas('tai_khoan', ['tenDangNhap' => 'buongphong01']);
        $this->assertDatabaseHas('tai_khoan', ['tenDangNhap' => 'nguyenvanminh']);

        // 5. Kiểm tra nhân viên & khách hàng
        $this->assertDatabaseHas('nhan_vien', ['chucVu' => 'Quản lý']);
        $this->assertDatabaseHas('nhan_vien', ['chucVu' => 'Lễ tân']);
        $this->assertDatabaseHas('nhan_vien', ['chucVu' => 'Buồng phòng']);
        $this->assertDatabaseHas('khach_hang', ['hoTen' => 'Nguyễn Văn Minh']);

        // 6. Kiểm tra danh sách phòng & tài sản
        $this->assertDatabaseHas('phong', ['tenPhong' => 'P101']);
        $this->assertDatabaseHas('phong', ['tenPhong' => 'P201']);
        $this->assertDatabaseHas('phong', ['tenPhong' => 'P301']);
        $this->assertGreaterThan(0, DB::table('tai_san')->count());

        // 7. Kiểm tra giao dịch đặt phòng, lưu trú, hóa đơn
        $this->assertGreaterThan(0, DB::table('dat_phong')->count());
        $this->assertGreaterThan(0, DB::table('chi_tiet_dat_phong')->count());
        $this->assertGreaterThan(0, DB::table('luu_tru')->count());
        $this->assertGreaterThan(0, DB::table('phieu_nhan_tra_phong')->count());
        $this->assertGreaterThan(0, DB::table('hoa_don')->count());
        $this->assertGreaterThan(0, DB::table('chi_tiet_hoa_don')->count());
        $this->assertGreaterThan(0, DB::table('thanh_toan')->count());

        // 8. Kiểm tra buồng phòng & đánh giá
        $this->assertGreaterThan(0, DB::table('phieu_buong_phong')->count());
        $this->assertGreaterThan(0, DB::table('chi_tiet_buong_phong')->count());
        $this->assertGreaterThan(0, DB::table('danh_gia')->count());
        $this->assertGreaterThan(0, DB::table('phan_hoi')->count());
    }
}
