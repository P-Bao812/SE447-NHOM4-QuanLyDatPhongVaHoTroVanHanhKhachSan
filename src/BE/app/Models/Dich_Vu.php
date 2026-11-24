<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dich_Vu extends Model
{
    use HasFactory;


    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'dich_vu';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'tenDichVu',
        'moTa',
        'donGia',
        'trangThai',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính (Laravel 12).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id'         => 'integer',
            'donGia'     => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Các yêu cầu dịch vụ liên kết.
     */
    public function yeuCauDichVu(): HasMany
    {
        return $this->hasMany(Yeu_Cau_Dich_Vu::class, 'maDichVu', 'id');
    }

    /**
     * Quan hệ tới các yêu cầu sử dụng dịch vụ này (alias số nhiều).
     */
    public function yeuCauDichVus(): HasMany
    {
        return $this->yeuCauDichVu();
    }
}
