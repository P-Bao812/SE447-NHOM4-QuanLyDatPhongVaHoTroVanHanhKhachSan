<?php

namespace Database\Seeders;

use App\Models\Thanh_Toan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ThanhToanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $payments = [
            // Thanh toán hoàn tất hóa đơn 2 (P301)
            [
                'id'          => 1,
                'maHoaDon'    => 2,
                'soTien'      => 6740000,
                'phuongThuc'  => 'Chuyển khoản QR',
                'maGiaoDich'  => 'TXN_20261126_P301_001',
                'thoiGian'    => $now->copy()->subDays(2)->setTime(11, 28, 0),
                'trangThai'   => 'Thành công',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($payments as $pay) {
            Thanh_Toan::updateOrCreate(['id' => $pay['id']], $pay);
        }
    }
}
