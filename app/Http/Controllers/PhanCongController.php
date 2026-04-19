<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PhanCong;
use App\Models\GiangVien;
use App\Models\MonHoc;
use App\Models\KeHoach;
use App\Models\KhoaHoc;

class PhanCongController extends Controller
{
    public function index()
    {
        $data = PhanCong::with(['giangVien','monHoc','keHoach'])->get();
        return view('phancong.index', compact('data'));
    }

    public function create(Request $request)
{
    $keHoach = null;

    if ($request->ke_hoach_id) {
        $keHoach = KeHoach::with('khoaHocs')->find($request->ke_hoach_id);
    }

    $giangViens = GiangVien::all();
    $monHocs = MonHoc::all();
    $khoaHocs = KhoaHoc::all();
    $keHoachs = KeHoach::all();

    return view('phancong.create', compact(
        'giangViens',
        'monHocs',
        'khoaHocs',
        'keHoachs',
        'keHoach'
    ));
}

    public function store(Request $request)
{
    $request->validate([
        'giang_vien_id' => 'required',
        'mon_hoc_id' => 'required',
        'ke_hoach_id' => 'required',
        'khoa_hoc_id' => 'required',
        'so_gio' => 'required|numeric'
    ]);

    PhanCong::create([
        'giang_vien_id' => $request->giang_vien_id,
        'mon_hoc_id' => $request->mon_hoc_id,
        'ke_hoach_id' => $request->ke_hoach_id,
        'khoa_hoc_id' => $request->khoa_hoc_id, // 🔥 THÊM DÒNG NÀY
        'so_gio' => $request->so_gio,
    ]);

    return redirect('/phan-cong')->with('success','OK');
}

    public function destroy($id)
    {
        PhanCong::destroy($id);
        return back();
    }
}