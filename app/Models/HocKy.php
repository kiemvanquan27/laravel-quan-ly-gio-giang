<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HocKy extends Model
{
    protected $table = 'hoc_ky';

    public function namHoc()
    {
        return $this->belongsTo(NamHoc::class);
    }

    public function keHoach()
    {
        return $this->hasMany(KeHoach::class);
    }
}