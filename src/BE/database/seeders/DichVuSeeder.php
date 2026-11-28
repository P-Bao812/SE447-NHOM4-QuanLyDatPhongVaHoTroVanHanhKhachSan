<?php

namespace Database\Seeders;

use App\Models\Dich_Vu;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DichVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $services = [
            [
                'id'         => 1,
                'tenDichVu'  => 'Giặt ủi cao cấp',
                'donGia'     => 50000,
                'moTa'       => 'Dịch vụ giặt sấy và ủi phẳng quần áo chuyên nghiệp, giao tận phòng trong ngày.',
                'trangThai'  => 'Hoạt động',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 2,
                'tenDichVu'  => 'Bữa sáng Buffet tại phòng',
                'donGia'     => 150000,
                'moTa'       => 'Thực đơn Á - Âu đa dạng, trà cà phê và nước ép tươi phục vụ tận phòng.',
                'trangThai'  => 'Hoạt động',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 3,
                'tenDichVu'  => 'Đưa đón sân bay 4-7 chỗ',
                'donGia'     => 350000,
                'moTa'       => 'Xe hơi đời mới đưa đón sân bay nhanh chóng, an toàn và đúng hẹn.',
                'trangThai'  => 'Hoạt động',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 4,
                'tenDichVu'  => 'Spa & Massage thảo dược',
                'donGia'     => 300000,
                'moTa'       => 'Gói trị liệu bấm huyệt toàn thân 60 phút với tinh dầu thảo dược thiên nhiên.',
                'trangThai'  => 'Hoạt động',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 5,
                'tenDichVu'  => 'Thuê xe máy tay ga',
                'donGia'     => 120000,
                'moTa'       => 'Xe máy tay ga Honda/Yamaha đời mới kèm 2 mũ bảo hiểm và áo mưa tiện lợi.',
                'trangThai'  => 'Hoạt động',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 6,
                'tenDichVu'  => 'Trang trí phòng trăng mật (Honeymoon)',
                'donGia'     => 500000,
                'moTa'       => 'Set hoa hồng tươi, nến thơm, thiên nga khăn tắm và rượu vang thượng hạng.',
                'trangThai'  => 'Hoạt động',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($services as $service) {
            Dich_Vu::updateOrCreate(['id' => $service['id']], $service);
        }
    }
}
