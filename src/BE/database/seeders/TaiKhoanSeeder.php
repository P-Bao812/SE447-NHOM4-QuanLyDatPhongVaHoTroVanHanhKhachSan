<?php

namespace Database\Seeders;

use App\Models\Tai_Khoan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaiKhoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $password = Hash::make('123456');

        $accounts = [
            // 1. Quản lý hệ thống
            ['id' => 1, 'tenDangNhap' => 'admin', 'password' => $password, 'hash_password' => null, 'trangThai' => 'Hoạt động', 'created_at' => $now, 'updated_at' => $now],
            // 2. Lễ tân 01
            ['id' => 2, 'tenDangNhap' => 'letan01', 'password' => $password, 'hash_password' => null, 'trangThai' => 'Hoạt động', 'created_at' => $now, 'updated_at' => $now],
            // 3. Khách hàng Minh
            ['id' => 3, 'tenDangNhap' => 'nguyenvanminh', 'password' => $password, 'hash_password' => null, 'trangThai' => 'Hoạt động', 'created_at' => $now, 'updated_at' => $now],
            // 4. Nhân viên Buồng phòng 01
            ['id' => 4, 'tenDangNhap' => 'buongphong01', 'password' => $password, 'hash_password' => null, 'trangThai' => 'Hoạt động', 'created_at' => $now, 'updated_at' => $now],
            // 5. Khách hàng 1 (Trần Hoàng Nam)
            ['id' => 5, 'tenDangNhap' => 'khachhang1', 'password' => $password, 'hash_password' => null, 'trangThai' => 'Hoạt động', 'created_at' => $now, 'updated_at' => $now],
            // 6. Lễ tân 02
            ['id' => 6, 'tenDangNhap' => 'letan02', 'password' => $password, 'hash_password' => null, 'trangThai' => 'Hoạt động', 'created_at' => $now, 'updated_at' => $now],
            // 7. Nhân viên Buồng phòng 02
            ['id' => 7, 'tenDangNhap' => 'buongphong02', 'password' => $password, 'hash_password' => null, 'trangThai' => 'Hoạt động', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($accounts as $acc) {
            Tai_Khoan::updateOrCreate(['id' => $acc['id']], $acc);
        }
    }
}
