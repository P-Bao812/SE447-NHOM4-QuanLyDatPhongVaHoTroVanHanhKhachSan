<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ghi_Nhan_Tai_San extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'ghi_nhan_tai_san';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maLuuTru',
        'maTaiSan',
        'loaiPhatSinh',
        'thoiGian',
        'soTienBoiThuong',
        'ghiChu',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maLuuTru'        => 'integer',
            'maTaiSan'        => 'integer',
            'soTienBoiThuong' => 'integer',
            'thoiGian'        => 'datetime',
            'created_at'      => 'datetime',
            'updated_at'      => 'datetime',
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
     * Tài sản liên kết.
     */
    public function taiSan(): BelongsTo
    {
        return $this->belongsTo(Tai_San::class, 'maTaiSan', 'id');
    }
}
