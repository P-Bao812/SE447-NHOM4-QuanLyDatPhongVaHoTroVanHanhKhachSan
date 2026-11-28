<?php

namespace Database\Seeders;

use App\Models\Loai_Phong_Tien_Nghi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LoaiPhongTienNghiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Ma trận tiện nghi theo loại phòng:
        // 1: Single Room (Wifi, Smart TV, Điều hòa, Nóng lạnh, Máy sấy)
        // 2: Double Room (Thêm Tủ lạnh mini, Két sắt, Bàn làm việc)
        // 3: VIP Suite (Đầy đủ tất cả 1-10)
        $mapping = [
            1 => [1, 2, 3, 5, 6],
            2 => [1, 2, 3, 4, 5, 6, 7, 8],
            3 => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
        ];

        foreach ($mapping as $maLoaiPhong => $tienNghiIds) {
            foreach ($tienNghiIds as $maTienNghi) {
                Loai_Phong_Tien_Nghi::firstOrCreate(
                    [
                        'maLoaiPhong' => $maLoaiPhong,
                        'maTienNghi'  => $maTienNghi,
                    ],
                    [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
