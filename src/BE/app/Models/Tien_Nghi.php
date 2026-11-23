<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tien_Nghi extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL.
     *
     * @var string
     */
    protected $table = 'Tien_Nghi';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenTienNghi',
        'moTa',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Các loại phòng có gắn tiện nghi này.
     */
    public function loaiPhong(): BelongsToMany
    {
        return $this->belongsToMany(Loai_Phong::class, 'Loai_Phong_Tien_Nghi', 'maTienNghi', 'maLoaiPhong')
            ->withTimestamps();
    }
}
