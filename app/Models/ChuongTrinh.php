<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChuongTrinh extends Model
{
    protected $table = 'chuong_trinh';

 protected $fillable = [
        'ten_nganh',
        'trinh_do',
        'so_hoc_ky'
    ];

    public function monHocs()
    {
        return $this->belongsToMany(MonHoc::class, 'ct_mon')
            ->withPivot('hoc_ky');
    }

   
}