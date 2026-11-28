<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vai_Tro_Quyen extends Model
{
    use HasFactory;

    /**
     * Tên bảng tương ứng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'vai_tro_quyen';

    /**
     * Bảng trung gian không có các cột timestamps (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Các trường được phép gán hàng loạt (Mass Assignment).
     *
     * @var list<string>
     */
    protected $fillable = [
        'maVaiTro',
        'maQuyen',
    ];

    /**
     * Khai báo kiểu dữ liệu cho các trường.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maVaiTro' => 'integer',
            'maQuyen'  => 'integer',
        ];
    }

    /**
     * Quan hệ thuộc về một Vai_Tro.
     */
    public function vaiTro(): BelongsTo
    {
        return $this->belongsTo(Vai_Tro::class, 'maVaiTro', 'id');
    }

    /**
     * Quan hệ thuộc về một Quyen.
     */
    public function quyen(): BelongsTo
    {
        return $this->belongsTo(Quyen::class, 'maQuyen', 'id');
    }
}
