<?php

namespace Database\Seeders;

use App\Models\Vai_Tro;
use App\Models\Vai_Tro_Quyen;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class VaiTroQuyenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Đảm bảo các vai trò đã tồn tại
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

        // Ma trận quyền gán cho từng vai trò
        $rolePermissionMap = [
            1 => range(1, 16),                               // Quản lý: Toàn quyền
            2 => [2, 3, 4, 5, 6, 8, 10, 11, 12, 13],         // Lễ tân
            3 => [2, 7, 12],                                  // Buồng phòng
            4 => [2, 4, 5, 8, 11, 16],                        // Khách hàng
        ];

        foreach ($rolePermissionMap as $roleId => $permIds) {
            foreach ($permIds as $permId) {
                Vai_Tro_Quyen::firstOrCreate([
                    'maVaiTro' => $roleId,
                    'maQuyen'  => $permId,
                ]);
            }
        }
    }
}
