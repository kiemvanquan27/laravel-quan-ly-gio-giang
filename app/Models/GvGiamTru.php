<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GvGiamTru extends Model
{
    protected $table = 'gv_giam_tru';

    protected $fillable = [
        'giang_vien_id',
        'tieu_chi_id',
        'nam_hoc_id',
        'ghi_chu'
    ];

    public function tieuChi()
    {
        return $this->belongsTo(TieuChiGiamTru::class, 'tieu_chi_id');
    }

    public function giangVien()
    {
        return $this->belongsTo(GiangVien::class);
    }

    public function namHoc()
    {
        return $this->belongsTo(NamHoc::class);
    }
}