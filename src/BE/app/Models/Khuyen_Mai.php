<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Khuyen_Mai extends Model
{
    use HasFactory;

    /**
     * Tên bảng tương ứng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'khuyen_mai';

    /**
     * Các trường được phép gán hàng loạt (Mass Assignment).
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenKhuyenMai',
        'loaiKhuyenMai',
        'giaTriGiam',
        'ngayBatDau',
        'ngayKetThuc',
        'dieuKienApDung',
        'trangThai',
    ];

    /**
     * Khai báo kiểu dữ liệu cho các trường.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'giaTriGiam'  => 'integer',
            'ngayBatDau'  => 'datetime',
            'ngayKetThuc' => 'datetime',
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
        ];
    }
}
