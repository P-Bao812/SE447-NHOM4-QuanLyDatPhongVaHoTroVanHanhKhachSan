<?php

namespace Database\Seeders;

use App\Models\Luu_Tru;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LuuTruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $stays = [
            // Đợt lưu trú 1: Phòng P202 đang ở
            [
                'id'           => 1,
                'maChiTiet'    => 1,
                'thoiGianNhan' => $now->copy()->subDay()->setTime(14, 0, 0),
                'thoiGianTra'  => $now->copy()->addDays(2)->setTime(12, 0, 0),
                'trangThai'    => 'Đang ở',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            // Đợt lưu trú 2: Phòng P301 đã trả
            [
                'id'           => 2,
                'maChiTiet'    => 3,
                'thoiGianNhan' => $now->copy()->subDays(5)->setTime(14, 0, 0),
                'thoiGianTra'  => $now->copy()->subDays(2)->setTime(11, 30, 0),
                'trangThai'    => 'Đã trả',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($stays as $stay) {
            Luu_Tru::updateOrCreate(['id' => $stay['id']], $stay);
        }
    }
}
