<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiangVien extends Model
{
    protected $table = 'giang_vien';


     protected $fillable = [
        'nam_hoc_id',
        'hoc_ky_id',
        'trang_thai'
    ];
    
    public function khoa()
    {
        return $this->belongsTo(Khoa::class);
    }

    public function loai()
    {
        return $this->belongsTo(LoaiGiangVien::class, 'loai_id');
    }

    public function phanCong()
    {
        return $this->hasMany(PhanCong::class);
    }

    public function giamTru()
    {
        return $this->hasMany(GvGiamTru::class);
    }
}
