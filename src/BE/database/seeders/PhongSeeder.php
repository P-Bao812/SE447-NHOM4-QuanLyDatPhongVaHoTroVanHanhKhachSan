<?php

namespace Database\Seeders;

use App\Models\Phong;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $rooms = [
            // Tầng 1: Phòng đơn tiêu chuẩn (Single Room - maLoaiPhong: 1)
            [
                'id'          => 1,
                'maLoaiPhong' => 1,
                'tenPhong'    => 'P101',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRV9czDd-6D0V3C4Ky0g-ZcqyctWzc3CriuvDGHOJmFJg&s=10',
                'tang'        => 1,
                'trangThai'   => 'Sẵn sàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'maLoaiPhong' => 1,
                'tenPhong'    => 'P102',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSwMk6Ut9qzXbLGgAYjKnjMJ7ZTGHNhIXn_izM_-rxHRQ&s=10',
                'tang'        => 1,
                'trangThai'   => 'Sẵn sàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'maLoaiPhong' => 1,
                'tenPhong'    => 'P103',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRbelQOET01ts0_i577CsjMO2uVa6mJrI9ELqvxunA2fQ&s=10',
                'tang'        => 1,
                'trangThai'   => 'Sẵn sàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],

            // Tầng 2: Phòng đôi sang trọng (Double Room - maLoaiPhong: 2)
            [
                'id'          => 4,
                'maLoaiPhong' => 2,
                'tenPhong'    => 'P201',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTUZY6jo7LP4xlqjJfiR9M36TaE8_WZWkiPF5z_yNctMw&s=10',
                'tang'        => 2,
                'trangThai'   => 'Sẵn sàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 5,
                'maLoaiPhong' => 2,
                'tenPhong'    => 'P202',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRpfphPP_YX-fb3sDNHLRFcsG_BIo_Ep3RRBYNiwALhEA&s=10',
                'tang'        => 2,
                'trangThai'   => 'Đang ở',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 6,
                'maLoaiPhong' => 2,
                'tenPhong'    => 'P203',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSS7pzOQCRZDpdgwQH0iOjx16cyQvPon-TbWVZNxFtNtQ&s=10',
                'tang'        => 2,
                'trangThai'   => 'Cần dọn dẹp',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],

            // Tầng 3: Phòng VIP Suite thượng hạng (VIP Suite - maLoaiPhong: 3)
            [
                'id'          => 7,
                'maLoaiPhong' => 3,
                'tenPhong'    => 'P301',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCzxDGbMp1zH6FZbK3XIZvHDz_jMQ1TwAcXIPRiihn5A&s',
                'tang'        => 3,
                'trangThai'   => 'Sẵn sàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 8,
                'maLoaiPhong' => 3,
                'tenPhong'    => 'P302',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT94ohAKNMJFAKaiFmz06tPn7c512vHsd7WRGQOQ-qw9Q&s=10',
                'tang'        => 3,
                'trangThai'   => 'Đang bảo trì',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 9,
                'maLoaiPhong' => 3,
                'tenPhong'    => 'P303',
                'hinhAnh'     => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTX9XjnsONxiej4Mxg_MHnapB8l1hUtb5kRp629kwn5QQ&s=10',
                'tang'        => 3,
                'trangThai'   => 'Sẵn sàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($rooms as $room) {
            Phong::updateOrCreate(['id' => $room['id']], $room);
        }
    }
}
