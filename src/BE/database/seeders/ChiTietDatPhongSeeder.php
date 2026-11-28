<?php

namespace Database\Seeders;

use App\Models\Chi_Tiet_Dat_Phong;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ChiTietDatPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $details = [
            // Đơn 1: Phòng P202 (id: 5, Double Room - 800.000đ/đêm)
            [
                'id'              => 1,
                'maDatPhong'      => 1,
                'maPhong'         => 5,
                'giaPhongApDung'  => 800000,
                'soLuongKhach'    => 2,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            // Đơn 2: Phòng P101 (id: 1, Single Room - 500.000đ/đêm)
            [
                'id'              => 2,
                'maDatPhong'      => 2,
                'maPhong'         => 1,
                'giaPhongApDung'  => 500000,
                'soLuongKhach'    => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            // Đơn 3: Phòng P301 (id: 7, VIP Suite - 2.000.000đ/đêm)
            [
                'id'              => 3,
                'maDatPhong'      => 3,
                'maPhong'         => 7,
                'giaPhongApDung'  => 2000000,
                'soLuongKhach'    => 3,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];

        foreach ($details as $detail) {
            Chi_Tiet_Dat_Phong::updateOrCreate(['id' => $detail['id']], $detail);
        }
    }
}
