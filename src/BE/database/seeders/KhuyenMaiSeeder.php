<?php

namespace Database\Seeders;

use App\Models\Khuyen_Mai;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KhuyenMaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $promotions = [
            [
                'id'             => 1,
                'tenKhuyenMai'   => 'Chào mừng thành viên mới (HELLO2026)',
                'loaiKhuyenMai'  => 'Phần trăm',
                'giaTriGiam'     => 10,
                'ngayBatDau'     => $now->copy()->subMonths(1),
                'ngayKetThuc'    => $now->copy()->addMonths(6),
                'dieuKienApDung' => 'Áp dụng cho tất cả đơn đặt phòng lần đầu',
                'trangThai'      => 'Đang áp dụng',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 2,
                'tenKhuyenMai'   => 'Kỳ nghỉ Hè rực rỡ (SUMMER2026)',
                'loaiKhuyenMai'  => 'Phần trăm',
                'giaTriGiam'     => 15,
                'ngayBatDau'     => $now->copy()->subDays(10),
                'ngayKetThuc'    => $now->copy()->addMonths(3),
                'dieuKienApDung' => 'Áp dụng khi đặt phòng từ 2 đêm trở lên',
                'trangThai'      => 'Đang áp dụng',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 3,
                'tenKhuyenMai'   => 'Ưu đãi Khách hàng thân thiết (VIPHOTEL)',
                'loaiKhuyenMai'  => 'Số tiền',
                'giaTriGiam'     => 200000,
                'ngayBatDau'     => $now->copy()->subDays(20),
                'ngayKetThuc'    => $now->copy()->addMonths(5),
                'dieuKienApDung' => 'Áp dụng cho hạng phòng VIP Suite',
                'trangThai'      => 'Đang áp dụng',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 4,
                'tenKhuyenMai'   => 'Tri ân khách hàng cuối tuần',
                'loaiKhuyenMai'  => 'Phần trăm',
                'giaTriGiam'     => 20,
                'ngayBatDau'     => $now->copy()->subMonths(3),
                'ngayKetThuc'    => $now->copy()->subDays(5),
                'dieuKienApDung' => 'Áp dụng cho kỳ nghỉ thứ 6 và thứ 7',
                'trangThai'      => 'Hết hạn',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        foreach ($promotions as $promo) {
            Khuyen_Mai::updateOrCreate(['id' => $promo['id']], $promo);
        }
    }
}
