<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhoaHoc extends Model
{
    protected $table = 'khoa_hoc';

    protected $fillable = [
        'ten_khoa_hoc',
        'nam_bat_dau',
        'trinh_do'
    ];

    // 🔗 Quan hệ với kế hoạch (N-N)
    public function keHoachs()
    {
        return $this->belongsToMany(
            KeHoach::class,
            'ke_hoach_khoa_hoc',
            'khoa_hoc_id',
            'ke_hoach_id'
        );
    }

    // 🔥 Helper hiển thị đẹp
    public function getTenDayDuAttribute()
    {
        return $this->ten_khoa . ' (' . $this->trinh_do . ')';
    }
}