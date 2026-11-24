<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phan_Hoi extends Model
{
    //
    protected $table = 'phan_hoi';
    protected $fillable = ['maDanhGia', 'maNhanVien', 'noiDung', 'ngayPhanHoi'];
}
