<?php

namespace Database\Seeders;

use App\Models\Phieu_Nhan_Tra_Phong;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PhieuNhanTraPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $tickets = [
            // Phiếu nhận phòng P202
            [
                'id'         => 1,
                'maLuuTru'   => 1,
                'maNhanVien' => 2, // Lễ tân Thu Thảo
                'loaiPhieu'  => 'Nhận phòng',
                'thoiGian'   => $now->copy()->subDay()->setTime(14, 0, 0),
                'ghiChu'     => 'Khách xuất trình CCCD đầy đủ, đã giao 2 thẻ từ phòng P202',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Phiếu nhận phòng P301
            [
                'id'         => 2,
                'maLuuTru'   => 2,
                'maNhanVien' => 2,
                'loaiPhieu'  => 'Nhận phòng',
                'thoiGian'   => $now->copy()->subDays(5)->setTime(14, 0, 0),
                'ghiChu'     => 'Đón khách VIP tại sảnh, làm thủ tục check-in nhanh',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Phiếu trả phòng P301
            [
                'id'         => 3,
                'maLuuTru'   => 2,
                'maNhanVien' => 2,
                'loaiPhieu'  => 'Trả phòng',
                'thoiGian'   => $now->copy()->subDays(2)->setTime(11, 30, 0),
                'ghiChu'     => 'Khách thanh toán đầy đủ hóa đơn, nhận lại tiền cọc và hài lòng với kỳ nghỉ',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($tickets as $ticket) {
            Phieu_Nhan_Tra_Phong::updateOrCreate(['id' => $ticket['id']], $ticket);
        }
    }
}
