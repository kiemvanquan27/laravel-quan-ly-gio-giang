<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeHoachKhoaHoc extends Model
{
    protected $table = 'ke_hoach_khoa_hoc';

    public function keHoach()
    {
        return $this->belongsTo(KeHoach::class);
    }

    public function khoaHoc()
    {
        return $this->belongsTo(KhoaHoc::class);
    }
}