<?php

namespace Database\Seeders;

use App\Models\Khach_Hang;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KhachHangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $customers = [
            [
                'id'          => 1,
                'maTaiKhoan'  => 3,
                'hoTen'       => 'Nguyễn Văn Minh',
                'cccd'        => '001203001234',
                'email'       => 'minhnguyen@gmail.com',
                'soDienThoai' => '0912345678',
                'diaChi'      => '123 Lê Lợi, Quận 1, TP. Hồ Chí Minh',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'maTaiKhoan'  => 5,
                'hoTen'       => 'Trần Hoàng Nam',
                'cccd'        => '001201009876',
                'email'       => 'hoangnam@gmail.com',
                'soDienThoai' => '0903456789',
                'diaChi'      => '456 Hai Bà Trưng, Phường Bến Nghé, TP. Hồ Chí Minh',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($customers as $cust) {
            Khach_Hang::updateOrCreate(['id' => $cust['id']], $cust);
        }
    }
}
