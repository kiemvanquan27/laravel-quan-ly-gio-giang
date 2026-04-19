<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonHoc extends Model
{
    protected $table = 'mon_hoc';

     protected $fillable = [
        'ma_mon',
        'ten_mon',
        'tin_chi',
        'tin_chi_lt',
        'tin_chi_th',
        'gio_lt',
        'gio_th',
        'loai_mon',
        'khoa_id'
    ];

    public function khoa()
    {
        return $this->belongsTo(Khoa::class);
    }

    public function phanCong()
    {
        return $this->hasMany(PhanCong::class);
    }

   public function chuongTrinhs()
{
    return $this->belongsToMany(ChuongTrinh::class, 'ct_mon')
        ->withPivot('hoc_ky');
}
}
