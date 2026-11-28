<?php

namespace Database\Seeders;

use App\Models\Danh_Gia;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DanhGiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $reviews = [
            // Đánh giá 5 sao của khách hàng Minh cho phòng VIP P301
            [
                'id'          => 1,
                'maKhachHang' => 1,
                'maLuuTru'    => 2, // Đợt lưu trú phòng P301 đã trả
                'diemDanhGia' => 5,
                'noiDung'     => 'Phòng đẹp, sạch sẽ, nhân viên phục vụ tận tình.',
                'ngayDanhGia' => $now->copy()->subDays(2)->setTime(16, 0, 0),
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            // Đánh giá 5 sao cho chất lượng dịch vụ
            [
                'id'          => 2,
                'maKhachHang' => 1,
                'maLuuTru'    => 2,
                'diemDanhGia' => 5,
                'noiDung'     => 'Dịch vụ Spa và ăn sáng rất ngon, trải nghiệm tốt.',
                'ngayDanhGia' => $now->copy()->subDay()->setTime(9, 30, 0),
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($reviews as $rev) {
            Danh_Gia::updateOrCreate(['id' => $rev['id']], $rev);
        }
    }
}
