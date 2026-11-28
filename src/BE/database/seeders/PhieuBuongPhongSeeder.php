<?php

namespace Database\Seeders;

use App\Models\Phieu_Buong_Phong;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PhieuBuongPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $tickets = [
            // Phiếu giao việc dọn phòng P203 (id: 6, Cần dọn dẹp)
            [
                'id'         => 1,
                'maPhong'    => 6,
                'maNhanVien' => 3, // Buồng phòng Phạm Văn Dọn
                'ngayTao'    => $now->copy()->setTime(8, 0, 0),
                'trangThai'  => 'Đang thực hiện',
                'ghiChu'     => 'Khách trả phòng sáng nay, cần thay toàn bộ drap gối và khử khuẩn',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Phiếu dọn định kỳ phòng P301 (id: 7, Sẵn sàng)
            [
                'id'         => 2,
                'maPhong'    => 7,
                'maNhanVien' => 5, // Buồng phòng Hoàng Thị Mai
                'ngayTao'    => $now->copy()->subDays(2)->setTime(14, 0, 0),
                'trangThai'  => 'Đã hoàn thành',
                'ghiChu'     => 'Dọn dẹp tổng thể sau khi khách trả phòng VIP, đã setup hoa tươi mới',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($tickets as $ticket) {
            Phieu_Buong_Phong::updateOrCreate(['id' => $ticket['id']], $ticket);
        }
    }
}
