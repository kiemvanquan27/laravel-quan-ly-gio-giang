<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoaiGiangVien extends Model
{
    protected $table = 'loai_giang_vien';

    public function giangVien()
    {
        return $this->hasMany(GiangVien::class, 'loai_id');
    }

    public function dinhMuc()
    {
        return $this->hasMany(DinhMucGiangDay::class);
    }
}
