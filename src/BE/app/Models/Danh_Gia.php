<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Danh_Gia extends Model
{
    //
    protected $table = 'danh_gia';
    protected $fillable = ['maKhachHang', 'maLuuTru', 'diemDanhGia', 'noiDung', 'ngayDanhGia'];
}
