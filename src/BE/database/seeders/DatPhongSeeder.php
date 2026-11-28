<?php

namespace Database\Seeders;

use App\Models\Dat_Phong;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $bookings = [
            // Đơn 1: Đang lưu trú tại khách sạn
            [
                'id'            => 1,
                'maKhachHang'   => 1,
                'maNhanVien'    => 2,
                'ngayDat'       => $now->copy()->subDays(2),
                'ngayNhanPhong' => $now->copy()->subDay()->setTime(14, 0, 0),
                'ngayTraPhong'  => $now->copy()->addDays(2)->setTime(12, 0, 0),
                'soLuongKhach'  => 2,
                'tienCoc'       => 800000,
                'trangThai'     => 'Đang ở',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            // Đơn 2: Đã đặt trước sắp nhận phòng
            [
                'id'            => 2,
                'maKhachHang'   => 2,
                'maNhanVien'    => 2,
                'ngayDat'       => $now->copy()->subDay(),
                'ngayNhanPhong' => $now->copy()->addDay()->setTime(14, 0, 0),
                'ngayTraPhong'  => $now->copy()->addDays(3)->setTime(12, 0, 0),
                'soLuongKhach'  => 1,
                'tienCoc'       => 500000,
                'trangThai'     => 'Đã xác nhận',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            // Đơn 3: Đã hoàn tất lưu trú trong quá khứ
            [
                'id'            => 3,
                'maKhachHang'   => 1,
                'maNhanVien'    => 1,
                'ngayDat'       => $now->copy()->subDays(7),
                'ngayNhanPhong' => $now->copy()->subDays(5)->setTime(14, 0, 0),
                'ngayTraPhong'  => $now->copy()->subDays(2)->setTime(12, 0, 0),
                'soLuongKhach'  => 3,
                'tienCoc'       => 2000000,
                'trangThai'     => 'Đã trả',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        foreach ($bookings as $b) {
            Dat_Phong::updateOrCreate(['id' => $b['id']], $b);
        }
    }
}
