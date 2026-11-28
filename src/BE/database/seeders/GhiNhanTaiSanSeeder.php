<?php

namespace Database\Seeders;

use App\Models\Ghi_Nhan_Tai_San;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class GhiNhanTaiSanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $records = [
            [
                'id'              => 1,
                'maLuuTru'        => 2, // Đợt lưu trú phòng P301 đã trả
                'maTaiSan'        => 7, // TV OLED 65 inch
                'loaiPhatSinh'    => 'Kiểm tra bình thường',
                'thoiGian'        => $now->copy()->subDays(2)->setTime(11, 20, 0),
                'soTienBoiThuong' => 0,
                'ghiChu'          => 'Kiểm kê bàn giao phòng: Tivi và các thiết bị hoạt động hoàn hảo, không hư hại.',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];

        foreach ($records as $rec) {
            Ghi_Nhan_Tai_San::updateOrCreate(['id' => $rec['id']], $rec);
        }
    }
}
