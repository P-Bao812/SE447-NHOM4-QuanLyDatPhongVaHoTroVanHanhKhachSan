<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nhan_Vien extends Model
{
    /**
     * Tên bảng trong CSDL (tuân thủ cdio4.sql).
     *
     * @var string
     */
    protected $table = 'nhan_vien';

    /**
     * Các trường được phép gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'maTaiKhoan',
        'hoTen',
        'ngaySinh',
        'cccd',
        'soDienThoai',
        'chucVu',
        'trangThai',
    ];

    /**
     * Ép kiểu dữ liệu các thuộc tính.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maTaiKhoan' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Liên kết tới tài khoản đăng nhập tương ứng.
     */
    public function taiKhoan(): BelongsTo
    {
        return $this->belongsTo(Tai_Khoan::class, 'maTaiKhoan', 'id');
    }

    /**
     * Danh sách phiếu buồng phòng được phân công cho nhân viên này.
     */
    public function phieuBuongPhong(): HasMany
    {
        return $this->hasMany(Phieu_Buong_Phong::class, 'maNhanVien', 'id');
    }

    /**
     * Danh sách các đơn đặt phòng do nhân viên lễ tân tiếp nhận/xử lý.
     */
    public function datPhong(): HasMany
    {
        return $this->hasMany(Dat_Phong::class, 'maNhanVien', 'id');
    }

    /**
     * Danh sách phản hồi đánh giá do nhân viên này thực hiện (UC25).
     */
    public function phanHoi(): HasMany
    {
        return $this->hasMany(Phan_Hoi::class, 'maNhanVien', 'id');
    }
}
