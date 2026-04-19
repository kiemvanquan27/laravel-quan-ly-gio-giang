<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DinhMucGiangDay extends Model
{
    protected $table = 'dinh_muc_giang_day';

    protected $fillable = [
        'loai_giang_vien_id',
        'nam_hoc_id',
        'dinh_muc_chuan',
        'gio_toi_da',
        'ghi_chu'
    ];

    public function loai()
    {
        return $this->belongsTo(LoaiGiangVien::class, 'loai_giang_vien_id');
    }

    public function namHoc()
    {
        return $this->belongsTo(NamHoc::class);
    }
}