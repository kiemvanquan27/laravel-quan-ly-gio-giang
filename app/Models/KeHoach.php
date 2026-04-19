<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class KeHoach extends Model
{
    protected $table = 'ke_hoach';

    protected $fillable = [
        'nam_hoc_id',
        'hoc_ky_id',
        'trang_thai',
        'ngay_duyet',
        'nguoi_duyet',
        'ghi_chu'
    ];

    protected $casts = [
        'ngay_duyet' => 'datetime'
    ];

    // 🔗 Quan hệ
    public function namHoc()
    {
        return $this->belongsTo(NamHoc::class);
    }

    public function hocKy()
    {
        return $this->belongsTo(HocKy::class);
    }

    public function khoaHocs()
    {
        return $this->belongsToMany(
            KhoaHoc::class,
            'ke_hoach_khoa_hoc',
            'ke_hoach_id',
            'khoa_hoc_id'
        );
    }

    // 🔥 Helper
    public function getTrangThaiTextAttribute()
    {
        return match($this->trang_thai) {
            'draft' => 'Chưa duyệt',
            'approved' => 'Đã duyệt',
            default => 'Không rõ'
        };
    }
}
