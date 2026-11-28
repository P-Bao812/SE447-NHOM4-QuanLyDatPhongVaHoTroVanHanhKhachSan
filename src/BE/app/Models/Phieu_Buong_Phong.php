<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Phieu_Buong_Phong extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'phieu_buong_phong';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maPhong',
        'maNhanVien',
        'ngayTao',
        'trangThai',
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
            'maPhong'    => 'integer',
            'maNhanVien' => 'integer',
            'ngayTao'    => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Phòng vật lý cần vệ sinh/kiểm tra.
     */
    public function phong(): BelongsTo
    {
        return $this->belongsTo(Phong::class, 'maPhong', 'id');
    }

    /**
     * Nhân viên buồng phòng được phân công.
     */
    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(Nhan_Vien::class, 'maNhanVien', 'id');
    }

    /**
     * Danh sách các hạng mục công việc chi tiết buồng phòng.
     */
    public function chiTietBuongPhong(): HasMany
    {
        return $this->hasMany(Chi_Tiet_Buong_Phong::class, 'maPhieu', 'id');
    }
}
