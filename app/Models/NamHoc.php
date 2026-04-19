<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamHoc extends Model
{
    protected $table = 'nam_hoc';

     protected $fillable = [
        'ten_nam_hoc',
        'ngay_bat_dau',
        'ngay_ket_thuc'
    ];

    // 🔗 Quan hệ với học kỳ
    public function hocKys()
    {
        return $this->hasMany(HocKy::class, 'nam_hoc_id');
    }

    // 🔗 Quan hệ với kế hoạch
    public function keHoachs()
    {
        return $this->hasMany(KeHoach::class, 'nam_hoc_id');
    }

    // 🔥 Helper: format đẹp
    public function getThoiGianAttribute()
    {
        return $this->ngay_bat_dau . ' → ' . $this->ngay_ket_thuc;
    }
}
