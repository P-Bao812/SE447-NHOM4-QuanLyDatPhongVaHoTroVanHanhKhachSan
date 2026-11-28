<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vai_Tro extends Model
{
    use HasFactory;

    /**
     * Tên bảng tương ứng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'vai_tro';

    /**
     * Các trường được phép gán hàng loạt (Mass Assignment).
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenVaiTro',
        'moTa',
    ];

    /**
     * Khai báo kiểu dữ liệu cho các trường.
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
     * Quan hệ nhiều-nhiều với bảng Quyen qua bảng trung gian vai_tro_quyen.
     */
    public function quyen(): BelongsToMany
    {
        return $this->belongsToMany(Quyen::class, 'vai_tro_quyen', 'maVaiTro', 'maQuyen');
    }

    /**
     * Quan hệ một-nhiều với bảng liên kết vai_tro_quyen.
     */
    public function vaiTroQuyen(): HasMany
    {
        return $this->hasMany(Vai_Tro_Quyen::class, 'maVaiTro', 'id');
    }
}
