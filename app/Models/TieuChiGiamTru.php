<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TieuChiGiamTru extends Model
{
    protected $table = 'tieu_chi_giam_tru';

    protected $fillable = [
        'ten_tieu_chi',
        'loai_ap_dung',
        'kieu_giam',
        'gia_tri',
        'mo_ta',
        'trang_thai'
    ];
}