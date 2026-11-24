<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loai_Phong_Tien_Nghi extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL.
     *
     * @var string
     */
    protected $table = 'loai_phong_tien_nghi';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maLoaiPhong',
        'maTienNghi',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maLoaiPhong' => 'integer',
            'maTienNghi'  => 'integer',
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
        ];
    }

    /**
     * Loại phòng liên kết.
     */
    public function loaiPhong(): BelongsTo
    {
        return $this->belongsTo(Loai_Phong::class, 'maLoaiPhong', 'id');
    }

    /**
     * Tiện nghi liên kết.
     */
    public function tienNghi(): BelongsTo
    {
        return $this->belongsTo(Tien_Nghi::class, 'maTienNghi', 'id');
    }
}
