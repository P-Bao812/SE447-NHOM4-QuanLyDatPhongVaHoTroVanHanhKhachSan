<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Yeu_Cau_Dich_Vu extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'yeu_cau_dich_vu';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maLuuTru',
        'maDichVu',
        'soLuong',
        'donGiaApDung',
        'ngayYeuCau',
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
            'maLuuTru'     => 'integer',
            'maDichVu'     => 'integer',
            'soLuong'      => 'integer',
            'donGiaApDung' => 'integer',
            'ngayYeuCau'   => 'datetime',
            'created_at'   => 'datetime',
            'updated_at'   => 'datetime',
        ];
    }

    /**
     * Các thuộc tính tự động nạp.
     *
     * @var list<string>
     */
    protected $appends = [
        'thanhTien',
    ];

    /**
     * Tính tổng thành tiền tạm tính của yêu cầu dịch vụ (soLuong * donGiaApDung).
     */
    public function getThanhTienAttribute(): int
    {
        return (int) (($this->soLuong ?? 0) * ($this->donGiaApDung ?? 0));
    }

    /**
     * Đợt lưu trú yêu cầu dịch vụ.
     */
    public function luuTru(): BelongsTo
    {
        return $this->belongsTo(Luu_Tru::class, 'maLuuTru', 'id');
    }

    /**
     * Dịch vụ được yêu cầu.
     */
    public function dichVu(): BelongsTo
    {
        return $this->belongsTo(Dich_Vu::class, 'maDichVu', 'id');
    }
}
