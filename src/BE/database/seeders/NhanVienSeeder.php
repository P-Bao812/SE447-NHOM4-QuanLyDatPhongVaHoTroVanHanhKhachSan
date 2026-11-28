<?php

namespace Database\Seeders;

use App\Models\Nhan_Vien;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class NhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $employees = [
            [
                'id'          => 1,
                'maTaiKhoan'  => 1,
                'hoTen'       => 'Trần Văn Quản Lý',
                'ngaySinh'    => '1990-05-15',
                'cccd'        => '001190005555',
                'soDienThoai' => '0988777666',
                'chucVu'      => 'Quản lý',
                'trangThai'   => 'Đang làm',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'maTaiKhoan'  => 2,
                'hoTen'       => 'Lê Thị Thu Thảo',
                'ngaySinh'    => '1996-08-20',
                'cccd'        => '001195001122',
                'soDienThoai' => '0977112233',
                'chucVu'      => 'Lễ tân',
                'trangThai'   => 'Đang làm',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'maTaiKhoan'  => 4,
                'hoTen'       => 'Phạm Văn Dọn',
                'ngaySinh'    => '1992-03-10',
                'cccd'        => '001192003344',
                'soDienThoai' => '0966334455',
                'chucVu'      => 'Buồng phòng',
                'trangThai'   => 'Đang làm',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 4,
                'maTaiKhoan'  => 6,
                'hoTen'       => 'Nguyễn Văn Hùng',
                'ngaySinh'    => '1994-11-25',
                'cccd'        => '001194005566',
                'soDienThoai' => '0933445566',
                'chucVu'      => 'Lễ tân',
                'trangThai'   => 'Đang làm',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 5,
                'maTaiKhoan'  => 7,
                'hoTen'       => 'Hoàng Thị Mai',
                'ngaySinh'    => '1995-07-18',
                'cccd'        => '001196007788',
                'soDienThoai' => '0944556677',
                'chucVu'      => 'Buồng phòng',
                'trangThai'   => 'Đang làm',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($employees as $emp) {
            Nhan_Vien::updateOrCreate(['id' => $emp['id']], $emp);
        }
    }
}
