<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhanCong extends Model
{
    protected $table = 'phan_cong';

 protected $fillable = [
    'giang_vien_id',
    'mon_hoc_id',
    'ke_hoach_id',
    'khoa_hoc_id', // 🔥 bắt buộc
    'so_gio'
];
    public function giangVien()
    {
        return $this->belongsTo(GiangVien::class);
    }

    public function monHoc()
    {
        return $this->belongsTo(MonHoc::class);
    }

    public function keHoach()
    {
        return $this->belongsTo(KeHoach::class);
    }
    public function khoaHoc()
{
    return $this->belongsTo(KhoaHoc::class);
}
}