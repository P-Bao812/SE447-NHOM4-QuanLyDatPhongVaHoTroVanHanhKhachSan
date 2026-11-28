<?php

namespace Database\Seeders;

use App\Models\Phat_Sinh_Minibar;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PhatSinhMinibarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $items = [
            [
                'id'           => 1,
                'maLuuTru'     => 1, // P202
                'maSanPham'    => 2, // Coca cola (25.000đ)
                'soLuong'      => 2,
                'donGiaApDung' => 25000,
                'thoiGian'     => $now->copy()->subHours(5),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 2,
                'maLuuTru'     => 1, // P202
                'maSanPham'    => 4, // Snack Lay's (20.000đ)
                'soLuong'      => 1,
                'donGiaApDung' => 20000,
                'thoiGian'     => $now->copy()->subHours(4),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 3,
                'maLuuTru'     => 2, // P301
                'maSanPham'    => 3, // Bia Heineken (35.000đ)
                'soLuong'      => 4,
                'donGiaApDung' => 35000,
                'thoiGian'     => $now->copy()->subDays(4)->setTime(21, 0, 0),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($items as $item) {
            Phat_Sinh_Minibar::updateOrCreate(['id' => $item['id']], $item);
        }
    }
}
