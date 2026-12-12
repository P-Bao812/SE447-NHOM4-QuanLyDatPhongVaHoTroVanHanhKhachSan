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
            // --- PHÒNG 3, 5, 6, 8, 9 (Các phòng ban đầu còn thiếu) ---
            ['id' => 11, 'maPhong' => 3, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'maPhong' => 3, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'maPhong' => 3, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 14, 'maPhong' => 5, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'maPhong' => 5, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'maPhong' => 5, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 17, 'maPhong' => 6, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 18, 'maPhong' => 6, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 19, 'maPhong' => 6, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 20, 'maPhong' => 8, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 21, 'maPhong' => 8, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 22, 'maPhong' => 8, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 23, 'maPhong' => 8, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 24, 'maPhong' => 9, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 25, 'maPhong' => 9, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 26, 'maPhong' => 9, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 27, 'maPhong' => 9, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            // --- TẦNG 1 BỔ SUNG (maPhong 10 -> 17) ---
            ['id' => 28, 'maPhong' => 10, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 29, 'maPhong' => 10, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 30, 'maPhong' => 10, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 31, 'maPhong' => 11, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 32, 'maPhong' => 11, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 33, 'maPhong' => 11, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 34, 'maPhong' => 12, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 35, 'maPhong' => 12, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 36, 'maPhong' => 12, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 37, 'maPhong' => 13, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 38, 'maPhong' => 13, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 39, 'maPhong' => 13, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 40, 'maPhong' => 14, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 41, 'maPhong' => 14, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 42, 'maPhong' => 14, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 43, 'maPhong' => 15, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 44, 'maPhong' => 15, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 45, 'maPhong' => 15, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 46, 'maPhong' => 16, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 47, 'maPhong' => 16, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 48, 'maPhong' => 16, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 49, 'maPhong' => 16, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 50, 'maPhong' => 17, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 51, 'maPhong' => 17, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 52, 'maPhong' => 17, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 53, 'maPhong' => 17, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            // --- TẦNG 2 BỔ SUNG (maPhong 18 -> 24) ---
            ['id' => 54, 'maPhong' => 18, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 55, 'maPhong' => 18, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 56, 'maPhong' => 18, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 57, 'maPhong' => 19, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 58, 'maPhong' => 19, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 59, 'maPhong' => 19, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 60, 'maPhong' => 20, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 61, 'maPhong' => 20, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 62, 'maPhong' => 20, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 63, 'maPhong' => 21, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 64, 'maPhong' => 21, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 65, 'maPhong' => 21, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 66, 'maPhong' => 22, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 67, 'maPhong' => 22, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 68, 'maPhong' => 22, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 69, 'maPhong' => 23, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 70, 'maPhong' => 23, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 71, 'maPhong' => 23, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 72, 'maPhong' => 23, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 73, 'maPhong' => 24, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 74, 'maPhong' => 24, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 75, 'maPhong' => 24, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 76, 'maPhong' => 24, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            // --- TẦNG 3 BỔ SUNG (maPhong 25 -> 32) ---
            ['id' => 77, 'maPhong' => 25, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 78, 'maPhong' => 25, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 79, 'maPhong' => 25, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 80, 'maPhong' => 26, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 81, 'maPhong' => 26, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 82, 'maPhong' => 26, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 83, 'maPhong' => 27, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 84, 'maPhong' => 27, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 85, 'maPhong' => 27, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 86, 'maPhong' => 28, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 87, 'maPhong' => 28, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 88, 'maPhong' => 28, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 89, 'maPhong' => 29, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 90, 'maPhong' => 29, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 91, 'maPhong' => 29, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 92, 'maPhong' => 30, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 93, 'maPhong' => 30, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 94, 'maPhong' => 30, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 95, 'maPhong' => 30, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 96, 'maPhong' => 31, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 97, 'maPhong' => 31, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 98, 'maPhong' => 31, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 99, 'maPhong' => 31, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 100, 'maPhong' => 32, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 101, 'maPhong' => 32, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 102, 'maPhong' => 32, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 103, 'maPhong' => 32, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            // --- TẦNG 4 (maPhong 33 -> 42) ---
            ['id' => 104, 'maPhong' => 33, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 105, 'maPhong' => 33, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 106, 'maPhong' => 33, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 107, 'maPhong' => 34, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 108, 'maPhong' => 34, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 109, 'maPhong' => 34, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 110, 'maPhong' => 35, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 111, 'maPhong' => 35, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 112, 'maPhong' => 35, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 113, 'maPhong' => 36, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 114, 'maPhong' => 36, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 115, 'maPhong' => 36, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 116, 'maPhong' => 37, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 117, 'maPhong' => 37, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 118, 'maPhong' => 37, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 119, 'maPhong' => 38, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 120, 'maPhong' => 38, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 121, 'maPhong' => 38, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 122, 'maPhong' => 39, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 123, 'maPhong' => 39, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 124, 'maPhong' => 39, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 125, 'maPhong' => 40, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 126, 'maPhong' => 40, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 127, 'maPhong' => 40, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 128, 'maPhong' => 40, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 129, 'maPhong' => 41, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 130, 'maPhong' => 41, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 131, 'maPhong' => 41, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 132, 'maPhong' => 41, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 133, 'maPhong' => 42, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 134, 'maPhong' => 42, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 135, 'maPhong' => 42, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 136, 'maPhong' => 42, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            // --- TẦNG 5 (maPhong 43 -> 52) ---
            ['id' => 137, 'maPhong' => 43, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 138, 'maPhong' => 43, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 139, 'maPhong' => 43, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 140, 'maPhong' => 44, 'tenTaiSan' => 'Tivi Samsung 43 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 7000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 141, 'maPhong' => 44, 'tenTaiSan' => 'Điều hòa Daikin Inverter 1.5 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 9000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 142, 'maPhong' => 44, 'tenTaiSan' => 'Máy sấy tóc Panasonic', 'tinhTrang' => 'Tốt', 'giaTri' => 600000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 143, 'maPhong' => 45, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 144, 'maPhong' => 45, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 145, 'maPhong' => 45, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 146, 'maPhong' => 46, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 147, 'maPhong' => 46, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 148, 'maPhong' => 46, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 149, 'maPhong' => 47, 'tenTaiSan' => 'Smart TV Sony 55 inch 4K', 'tinhTrang' => 'Tốt', 'giaTri' => 12000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 150, 'maPhong' => 47, 'tenTaiSan' => 'Tủ lạnh mini Aqua 50L', 'tinhTrang' => 'Tốt', 'giaTri' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 151, 'maPhong' => 47, 'tenTaiSan' => 'Điều hòa Daikin 2.0 HP', 'tinhTrang' => 'Tốt', 'giaTri' => 11000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 152, 'maPhong' => 48, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 153, 'maPhong' => 48, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 154, 'maPhong' => 48, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 155, 'maPhong' => 48, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 156, 'maPhong' => 49, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 157, 'maPhong' => 49, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 158, 'maPhong' => 49, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 159, 'maPhong' => 49, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 160, 'maPhong' => 50, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 161, 'maPhong' => 50, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 162, 'maPhong' => 50, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 163, 'maPhong' => 50, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 164, 'maPhong' => 51, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 165, 'maPhong' => 51, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 166, 'maPhong' => 51, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 167, 'maPhong' => 51, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 168, 'maPhong' => 52, 'tenTaiSan' => 'Smart TV Samsung OLED 65 inch', 'tinhTrang' => 'Tốt', 'giaTri' => 28000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 169, 'maPhong' => 52, 'tenTaiSan' => 'Dàn âm thanh vòm Soundbar Bose', 'tinhTrang' => 'Tốt', 'giaTri' => 15000000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 170, 'maPhong' => 52, 'tenTaiSan' => 'Két sắt vân tay an toàn Yale', 'tinhTrang' => 'Tốt', 'giaTri' => 4500000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 171, 'maPhong' => 52, 'tenTaiSan' => 'Bộ bàn ghế Sofa da ý cao cấp', 'tinhTrang' => 'Tốt', 'giaTri' => 18000000, 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($assets as $asset) {
            Tai_San::updateOrCreate(['id' => $asset['id']], $asset);
        }
    }
}
