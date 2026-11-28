<?php

namespace Database\Seeders;

use App\Models\Loai_Phong;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LoaiPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $roomTypes = [
            [
                'id'           => 1,
                'tenLoai'      => 'Single Room',
                'moTa'         => 'Phòng đơn tiêu chuẩn cho 1 người với đầy đủ tiện nghi thiết yếu, yên tĩnh và tiện lợi.',
                'giaTieuChuan' => 500000,
                'sucChuaToiDa' => 1,
                'trangThai'    => 'Kinh doanh',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 2,
                'tenLoai'      => 'Double Room',
                'moTa'         => 'Phòng đôi sang trọng cho 2 người, không gian thoáng mát, ấm cúng và đầy đủ tiện nghi.',
                'giaTieuChuan' => 800000,
                'sucChuaToiDa' => 2,
                'trangThai'    => 'Kinh doanh',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 3,
                'tenLoai'      => 'VIP Suite',
                'moTa'         => 'Phòng Suite cao cấp đầy đủ tiện nghi hạng sang, nội thất hiện đại và ban công view toàn cảnh.',
                'giaTieuChuan' => 2000000,
                'sucChuaToiDa' => 4,
                'trangThai'    => 'Kinh doanh',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($roomTypes as $type) {
            Loai_Phong::updateOrCreate(['id' => $type['id']], $type);
        }
    }
}
