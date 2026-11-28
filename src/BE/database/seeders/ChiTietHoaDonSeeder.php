<?php

namespace Database\Seeders;

use App\Models\Chi_Tiet_Hoa_Don;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ChiTietHoaDonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $items = [
            // Thuộc Hóa đơn 1 (P202)
            [
                'id'         => 1,
                'maHoaDon'   => 1,
                'noiDung'    => 'Tiền phòng P202 (3 đêm lưu trú)',
                'soLuong'    => 3,
                'donGia'     => 800000,
                'thanhTien'  => 2400000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 2,
                'maHoaDon'   => 1,
                'noiDung'    => 'Dịch vụ: Bữa sáng Buffet tại phòng',
                'soLuong'    => 2,
                'donGia'     => 150000,
                'thanhTien'  => 300000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 3,
                'maHoaDon'   => 1,
                'noiDung'    => 'Minibar: Nước ngọt Coca Cola lon',
                'soLuong'    => 2,
                'donGia'     => 25000,
                'thanhTien'  => 50000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 4,
                'maHoaDon'   => 1,
                'noiDung'    => 'Minibar: Snack khoai tây Lay\'s',
                'soLuong'    => 1,
                'donGia'     => 20000,
                'thanhTien'  => 20000,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Thuộc Hóa đơn 2 (P301)
            [
                'id'         => 5,
                'maHoaDon'   => 2,
                'noiDung'    => 'Tiền phòng VIP Suite P301 (3 đêm lưu trú)',
                'soLuong'    => 3,
                'donGia'     => 2000000,
                'thanhTien'  => 6000000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 6,
                'maHoaDon'   => 2,
                'noiDung'    => 'Dịch vụ: Spa & Massage thảo dược',
                'soLuong'    => 2,
                'donGia'     => 300000,
                'thanhTien'  => 600000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 7,
                'maHoaDon'   => 2,
                'noiDung'    => 'Minibar: Bia Heineken Silver lon',
                'soLuong'    => 4,
                'donGia'     => 35000,
                'thanhTien'  => 140000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($items as $item) {
            Chi_Tiet_Hoa_Don::updateOrCreate(['id' => $item['id']], $item);
        }
    }
}
