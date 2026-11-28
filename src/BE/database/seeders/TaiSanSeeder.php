<?php

namespace Database\Seeders;

use App\Models\Tai_San;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TaiSanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $assets = [
            ['id' => 1, 'maPhong' => 1, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'maPhong' => 1, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'maPhong' => 1, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 4, 'maPhong' => 4, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'maPhong' => 4, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'maPhong' => 4, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 7, 'maPhong' => 7, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'maPhong' => 7, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'maPhong' => 7, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'maPhong' => 7, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($assets as $asset) {
            Tai_San::updateOrCreate(['id' => $asset['id']], $asset);
        }
    }
}
