<?php

namespace Database\Seeders;

use App\Models\Tien_Nghi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TienNghiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $amenities = [
            ['id' => 1, 'tenTienNghi' => 'Wifi tốc độ cao', 'moTa' => 'Kết nối Internet cáp quang không dây miễn phí 24/7', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'tenTienNghi' => 'Smart TV 55 inch', 'moTa' => 'Truyền hình vệ tinh quốc tế, Netflix, Youtube chuẩn 4K', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'tenTienNghi' => 'Điều hòa Inverter', 'moTa' => 'Điều hòa nhiệt độ hai chiều lọc không khí cao cấp', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'tenTienNghi' => 'Tủ lạnh mini', 'moTa' => 'Tủ bảo quản đồ uống và thức ăn tươi mát tại phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'tenTienNghi' => 'Bình nóng lạnh', 'moTa' => 'Hệ thống nước nóng tự động an toàn và tiện lợi', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'tenTienNghi' => 'Máy sấy tóc', 'moTa' => 'Máy sấy tóc ion âm bảo vệ tóc chuyên dụng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'tenTienNghi' => 'Két sắt an toàn', 'moTa' => 'Két sắt bảo mật mật mã điện tử chống trộm', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'tenTienNghi' => 'Bàn làm việc & Sofa', 'moTa' => 'Không gian làm việc và nghỉ ngơi sang trọng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'tenTienNghi' => 'Ban công ngắm cảnh', 'moTa' => 'Ban công thoáng đãng ngắm toàn cảnh resort và thành phố', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'tenTienNghi' => 'Bồn tắm nằm cao cấp', 'moTa' => 'Bồn tắm massage thư giãn với tinh dầu thơm', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($amenities as $item) {
            Tien_Nghi::updateOrCreate(['id' => $item['id']], $item);
        }
    }
}
