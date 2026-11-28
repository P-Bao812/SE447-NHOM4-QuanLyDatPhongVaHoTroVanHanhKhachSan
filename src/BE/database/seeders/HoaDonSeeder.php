<?php

namespace Database\Seeders;

use App\Models\Hoa_Don;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HoaDonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $invoices = [
            // Hóa đơn 1: Phòng P202 đang ở (Chờ thanh toán)
            [
                'id'         => 1,
                'maLuuTru'   => 1,
                'ngayLap'    => $now->copy()->subDay(),
                'tongTien'   => 2770000,
                'trangThai'  => 'Chờ thanh toán',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Hóa đơn 2: Phòng VIP P301 đã trả (Đã thanh toán)
            [
                'id'         => 2,
                'maLuuTru'   => 2,
                'ngayLap'    => $now->copy()->subDays(2)->setTime(11, 25, 0),
                'tongTien'   => 6740000,
                'trangThai'  => 'Đã thanh toán',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($invoices as $inv) {
            Hoa_Don::updateOrCreate(['id' => $inv['id']], $inv);
        }
    }
}
