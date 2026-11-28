<?php

namespace Database\Seeders;

use App\Models\Chi_Tiet_Buong_Phong;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ChiTietBuongPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $tasks = [
            // Thuộc phiếu 1 (Phòng P203)
            [
                'id'              => 1,
                'maPhieu'         => 1,
                'noiDungCongViec' => 'Thay mới ga trải giường, vỏ gối và chăn bông',
                'trangThai'       => 'Đã xong',
                'ghiChu'          => 'Đã thay mới bộ màu trắng tiêu chuẩn khách sạn',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => 2,
                'maPhieu'         => 1,
                'noiDungCongViec' => 'Cọ rửa khử khuẩn nhà vệ sinh và bổ sung khăn tắm, dầu gội',
                'trangThai'       => 'Đang xử lý',
                'ghiChu'          => 'Đang bổ sung thêm amenities bàn chải',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => 3,
                'maPhieu'         => 1,
                'noiDungCongViec' => 'Hút bụi sàn gỗ, lau kính và kiểm tra minibar',
                'trangThai'       => 'Chờ xử lý',
                'ghiChu'          => 'Chờ hoàn thành nhà tắm để hút bụi',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],

            // Thuộc phiếu 2 (Phòng P301)
            [
                'id'              => 4,
                'maPhieu'         => 2,
                'noiDungCongViec' => 'Tổng vệ sinh phòng Suite và ban công ngắm cảnh',
                'trangThai'       => 'Đã xong',
                'ghiChu'          => 'Sạch sẽ tinh tươm, xịt thơm phòng tinh dầu sả chanh',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];

        foreach ($tasks as $task) {
            Chi_Tiet_Buong_Phong::updateOrCreate(['id' => $task['id']], $task);
        }
    }
}
