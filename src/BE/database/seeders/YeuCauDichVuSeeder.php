<?php

namespace Database\Seeders;

use App\Models\Yeu_Cau_Dich_Vu;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class YeuCauDichVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $requests = [
            [
                'id'           => 1,
                'maLuuTru'     => 1, // Đang ở P202
                'maDichVu'     => 2, // Bữa sáng Buffet tại phòng (150.000đ)
                'soLuong'      => 2,
                'donGiaApDung' => 150000,
                'ngayYeuCau'   => $now->copy()->setTime(7, 30, 0),
                'trangThai'    => 'Đã hoàn thành',
                'ghiChu'       => 'Mang lên lúc 8h sáng',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 2,
                'maLuuTru'     => 1,
                'maDichVu'     => 1, // Giặt ủi cao cấp (50.000đ)
                'soLuong'      => 2,
                'donGiaApDung' => 50000,
                'ngayYeuCau'   => $now->copy()->setTime(10, 15, 0),
                'trangThai'    => 'Đang thực hiện',
                'ghiChu'       => 'Áo sơ mi gấp',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 3,
                'maLuuTru'     => 2, // Đã ở P301
                'maDichVu'     => 4, // Spa massage thảo dược (300.000đ)
                'soLuong'      => 2,
                'donGiaApDung' => 300000,
                'ngayYeuCau'   => $now->copy()->subDays(4)->setTime(16, 0, 0),
                'trangThai'    => 'Đã hoàn thành',
                'ghiChu'       => 'Dịch vụ Spa đôi',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($requests as $req) {
            Yeu_Cau_Dich_Vu::updateOrCreate(['id' => $req['id']], $req);
        }
    }
}
