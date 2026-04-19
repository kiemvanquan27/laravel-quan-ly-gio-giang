<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamHocKhoaHoc extends Model
{
    protected $table = 'nam_hoc_khoa_hoc';

    public function namHoc()
    {
        return $this->belongsTo(NamHoc::class);
    }

    public function khoaHoc()
    {
        return $this->belongsTo(KhoaHoc::class);
    }
}
