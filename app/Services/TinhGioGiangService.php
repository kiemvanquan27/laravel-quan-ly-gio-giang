<?php

namespace App\Services;

use App\Models\GiangVien;
use App\Models\DinhMucGiangDay;

use App\Models\GVGiamTru;

class TinhGioGiangService
{
    public function tinh($giangVienId, $namHocId)
    {
        $gv = GiangVien::with([
            'phanCong',
            'giamTru.tieuChi',
            'loai'
        ])->findOrFail($giangVienId);

         // 👉 Tổng giờ từ phân công
    $tongGio = $gv->phanCong()
        ->whereHas('keHoach', function ($q) use ($namHocId) {
            $q->where('nam_hoc_id', $namHocId);
        })
        ->sum('so_gio');

    // 🔥 TÍNH GIẢM TRỪ
    $giamTru = $this->tinhGiamTru($giangVienId, $namHocId, $tongGio);

    // 👉 Giờ thực tế
    $gioThuc = $tongGio - $giamTru;

    // 👉 Lấy định mức
    $dinhMuc = DinhMucGiangDay::where('loai_giang_vien_id', $gv->loai_id)
        ->where('nam_hoc_id', $namHocId)
        ->first();

    $dinhMucChuan = $dinhMuc->dinh_muc_chuan ?? 0;

        $chenhLech = $gioThuc - $dinhMucChuan;

        return [
            'giang_vien' => $gv->ten,
            'tong_gio' => $tongGio,
            'giam_tru' => $giamTru,
            'gio_thuc_te' => $gioThuc,
            'dinh_muc' => $dinhMucChuan,
            'chenh_lech' => $chenhLech,
            'trang_thai' => $chenhLech >= 0 ? 'Đạt' : 'Thiếu'
        ];
    }

    function tinhGiamTru($giangVienId, $namHocId, $tongGio)
    {
        $ds = GVGiamTru::with('tieuChi')
            ->where('giang_vien_id', $giangVienId)
            ->where('nam_hoc_id', $namHocId)
            ->get();

        $tongGiam = 0;

        foreach ($ds as $item) {
            $tc = $item->tieuChi;

            if ($tc->kieu_giam == 'so_gio') {
                $tongGiam += $tc->gia_tri;
            }

            if ($tc->kieu_giam == 'phan_tram') {
                $tongGiam += ($tongGio * $tc->gia_tri / 100);
            }
        }

        return $tongGiam;
    }
}