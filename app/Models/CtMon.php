<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CtMon extends Model
{
    protected $table = 'ct_mon';

    public function chuongTrinh()
    {
        return $this->belongsTo(ChuongTrinh::class);
    }

    public function monHoc()
    {
        return $this->belongsTo(MonHoc::class);
    }
}