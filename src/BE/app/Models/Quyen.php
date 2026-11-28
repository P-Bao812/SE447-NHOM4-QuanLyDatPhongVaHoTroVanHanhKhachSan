<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quyen extends Model
{
    use HasFactory;

    /**
     * Tên bảng tương ứng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'quyen';

    /**
     * Các trường được phép gán hàng loạt (Mass Assignment).
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenQuyen',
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
     * Quan hệ nhiều-nhiều với bảng Vai_Tro qua bảng trung gian vai_tro_quyen.
     */
    public function vaiTro(): BelongsToMany
    {
        return $this->belongsToMany(Vai_Tro::class, 'vai_tro_quyen', 'maQuyen', 'maVaiTro');
    }

    /**
     * Quan hệ một-nhiều với bảng liên kết vai_tro_quyen.
     */
    public function vaiTroQuyen(): HasMany
    {
        return $this->hasMany(Vai_Tro_Quyen::class, 'maQuyen', 'id');
    }
}
