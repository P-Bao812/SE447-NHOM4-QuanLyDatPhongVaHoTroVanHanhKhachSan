<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Danh_Gia extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'danh_gia';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maKhachHang',
        'maLuuTru',
        'diemDanhGia',
        'noiDung',
        'ngayDanhGia',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maKhachHang' => 'integer',
            'maLuuTru'    => 'integer',
            'diemDanhGia' => 'integer',
            'ngayDanhGia' => 'datetime',
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
        ];
    }

    /**
     * Khách hàng gửi đánh giá.
     */
    public function khachHang(): BelongsTo
    {
        return $this->belongsTo(Khach_Hang::class, 'maKhachHang', 'id');
    }

    /**
     * Đợt lưu trú được đánh giá.
     */
    public function luuTru(): BelongsTo
    {
        return $this->belongsTo(Luu_Tru::class, 'maLuuTru', 'id');
    }

    /**
     * Danh sách phản hồi của quản lý cho đánh giá này (UC25).
     * Sắp xếp theo thứ tự thời gian gửi phản hồi.
     */
    public function phanHoi(): HasMany
    {
        return $this->hasMany(Phan_Hoi::class, 'maDanhGia', 'id')->orderBy('ngayPhanHoi', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Bí danh danh sách phản hồi (UC25).
     */
    public function phanHois(): HasMany
    {
        return $this->phanHoi();
    }
}
