<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Phat_Sinh_Minibar extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'phat_sinh_minibar';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maLuuTru',
        'maSanPham',
        'soLuong',
        'donGiaApDung',
        'thoiGian',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maLuuTru'     => 'integer',
            'maSanPham'    => 'integer',
            'soLuong'      => 'integer',
            'donGiaApDung' => 'integer',
            'thoiGian'     => 'datetime',
            'created_at'   => 'datetime',
            'updated_at'   => 'datetime',
        ];
    }

    /**
     * Đợt lưu trú liên kết.
     */
    public function luuTru(): BelongsTo
    {
        return $this->belongsTo(Luu_Tru::class, 'maLuuTru', 'id');
    }

    /**
     * Sản phẩm minibar tương ứng.
     */
    public function sanPham(): BelongsTo
    {
        return $this->belongsTo(San_Pham_Minibar::class, 'maSanPham', 'id');
    }
}
