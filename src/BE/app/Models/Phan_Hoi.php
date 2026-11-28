<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Phan_Hoi extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'phan_hoi';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maDanhGia',
        'maNhanVien',
        'noiDung',
        'ngayPhanHoi',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maDanhGia'   => 'integer',
            'maNhanVien'  => 'integer',
            'ngayPhanHoi' => 'datetime',
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
        ];
    }

    /**
     * Đánh giá được phản hồi (UC25).
     */
    public function danhGia(): BelongsTo
    {
        return $this->belongsTo(Danh_Gia::class, 'maDanhGia', 'id');
    }

    /**
     * Nhân viên (Quản lý) gửi phản hồi (UC25).
     */
    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(Nhan_Vien::class, 'maNhanVien', 'id');
    }
}
