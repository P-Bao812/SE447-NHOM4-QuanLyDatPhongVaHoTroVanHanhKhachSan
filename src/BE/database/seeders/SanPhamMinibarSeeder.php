<?php

namespace Database\Seeders;

use App\Models\San_Pham_Minibar;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SanPhamMinibarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $products = [
            [
                'id'          => 1,
                'tenSanPham'  => 'Nước khoáng thiên nhiên Lavie 500ml',
                'donGia'      => 15000,
                'donViTinh'   => 'Chai',
                'trangThai'   => 'Còn hàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'tenSanPham'  => 'Nước ngọt Coca Cola lon 330ml',
                'donGia'      => 25000,
                'donViTinh'   => 'Lon',
                'trangThai'   => 'Còn hàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'tenSanPham'  => 'Bia Heineken Silver lon 330ml',
                'donGia'      => 35000,
                'donViTinh'   => 'Lon',
                'trangThai'   => 'Còn hàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 4,
                'tenSanPham'  => 'Snack khoai tây Lay\'s vị tảo biển',
                'donGia'      => 20000,
                'donViTinh'   => 'Gói',
                'trangThai'   => 'Còn hàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 5,
                'tenSanPham'  => 'Hạt điều rang muối cao cấp 100g',
                'donGia'      => 45000,
                'donViTinh'   => 'Hộp',
                'trangThai'   => 'Còn hàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 6,
                'tenSanPham'  => 'Socola thanh KitKat 4 finger',
                'donGia'      => 25000,
                'donViTinh'   => 'Thanh',
                'trangThai'   => 'Còn hàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 7,
                'tenSanPham'  => 'Mì ly Omachi xốt bò hầm',
                'donGia'      => 20000,
                'donViTinh'   => 'Ly',
                'trangThai'   => 'Còn hàng',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($products as $prod) {
            San_Pham_Minibar::updateOrCreate(['id' => $prod['id']], $prod);
        }
    }
}
