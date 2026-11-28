<?php

namespace Database\Seeders;

use App\Models\Phan_Hoi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PhanHoiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $responses = [
            [
                'id'          => 1,
                'maDanhGia'   => 1,
                'maNhanVien'  => 1, // Quản lý Trần Văn Quản Lý
                'noiDung'     => 'CDIO4 Hotel & Resort xin trân trọng cảm ơn quý khách Nguyễn Văn Minh đã dành thời gian đánh giá và chia sẻ trải nghiệm tuyệt vời. Rất hân hạnh được phục vụ quý khách trong những kỳ nghỉ tiếp theo!',
                'ngayPhanHoi' => $now->copy()->subDay()->setTime(14, 0, 0),
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($responses as $resp) {
            Phan_Hoi::updateOrCreate(['id' => $resp['id']], $resp);
        }
    }
}
