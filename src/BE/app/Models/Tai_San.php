<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tai_San extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'tai_san';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maPhong',
        'tenTaiSan',
        'tinhTrang',
        'giaTri',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maPhong'    => 'integer',
            'giaTri'     => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Phòng trang bị tài sản này.
     */
    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'maPhong', 'id');
    }

    /**
     * Các lần ghi nhận hư hỏng, mất mát của tài sản này.
     */
    public function ghiNhanTaiSans(): HasMany
    {
        return $this->hasMany(Ghi_Nhan_Tai_San::class, 'maTaiSan', 'id');
    }
}
