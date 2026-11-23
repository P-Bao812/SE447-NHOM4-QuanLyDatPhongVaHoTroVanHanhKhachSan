<?php

namespace Database\Seeders;

use App\Models\Vai_Tro;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class VaiTroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $roles = [
            ['id' => 1, 'tenVaiTro' => 'Quản lý', 'moTa' => 'Quản lý toàn bộ hệ thống khách sạn', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'tenVaiTro' => 'Lễ tân', 'moTa' => 'Tiếp đón khách, làm thủ tục check-in/check-out', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'tenVaiTro' => 'Buồng phòng', 'moTa' => 'Kiểm tra, dọn dẹp và quản lý tài sản phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'tenVaiTro' => 'Khách hàng', 'moTa' => 'Khách hàng sử dụng dịch vụ đặt phòng', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($roles as $role) {
            Vai_Tro::updateOrCreate(['id' => $role['id']], $role);
        }
    }
}
