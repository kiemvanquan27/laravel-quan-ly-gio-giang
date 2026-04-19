<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KeHoach;
use App\Models\NamHoc;
use App\Models\HocKy;
use App\Models\KhoaHoc;

class KeHoachController extends Controller
{
    // 📌 Danh sách
    public function index()
    {
        $data = KeHoach::with(['namHoc','hocKy','khoaHocs'])
            ->latest()
            ->get();

        return view('kehoach.index', compact('data'));
    }

    // 📌 Form tạo
    public function create()
    {
        $namHocs = NamHoc::all();
        $khoaHocs = KhoaHoc::all();

        return view('kehoach.create', compact('namHocs','khoaHocs'));
    }

    // 📌 Lưu
    public function store(Request $request)
    {
        $request->validate([
            'nam_hoc_id' => 'required|exists:nam_hoc,id',
            'hoc_ky_id' => 'required|exists:hoc_ky,id',
            'khoa_hoc_ids' => 'required|array',
        ]);

        $keHoach = KeHoach::create([
            'nam_hoc_id' => $request->nam_hoc_id,
            'hoc_ky_id' => $request->hoc_ky_id,
            'trang_thai' => 'draft',
            'ghi_chu' => $request->ghi_chu
        ]);

        // 🔗 Gán khóa học
        $keHoach->khoaHocs()->attach($request->khoa_hoc_ids);

        return redirect()->route('ke-hoach.index')
            ->with('success', 'Tạo kế hoạch thành công');
    }

    // 📌 Form sửa
    public function edit($id)
    {
        $item = KeHoach::with('khoaHocs')->findOrFail($id);
        $namHocs = NamHoc::all();
        $khoaHocs = KhoaHoc::all();
        $hocKys = HocKy::where('nam_hoc_id', $item->nam_hoc_id)->get();

        return view('kehoach.edit', compact(
            'item',
            'namHocs',
            'khoaHocs',
            'hocKys'
        ));
    }

    // 📌 Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'nam_hoc_id' => 'required|exists:nam_hoc,id',
            'hoc_ky_id' => 'required|exists:hoc_ky,id',
            'khoa_hoc_ids' => 'required|array',
        ]);

        $keHoach = KeHoach::findOrFail($id);

        // ❗ Nếu đã duyệt thì không cho sửa
        if ($keHoach->trang_thai == 'approved') {
            return back()->with('error','Kế hoạch đã duyệt không thể sửa');
        }

        $keHoach->update([
            'nam_hoc_id' => $request->nam_hoc_id,
            'hoc_ky_id' => $request->hoc_ky_id,
            'ghi_chu' => $request->ghi_chu
        ]);

        // 🔁 Sync khóa học
        $keHoach->khoaHocs()->sync($request->khoa_hoc_ids);

        return redirect()->route('ke-hoach.index')
            ->with('success','Cập nhật thành công');
    }

    // 📌 Xóa
    public function destroy($id)
    {
        $k = KeHoach::findOrFail($id);

        // ❗ Không cho xóa nếu đã duyệt
        if ($k->trang_thai == 'approved') {
            return back()->with('error','Không thể xóa kế hoạch đã duyệt');
        }

        $k->khoaHocs()->detach();
        $k->delete();

        return back()->with('success','Đã xóa');
    }

    // 📌 Duyệt kế hoạch
    public function approve($id)
    {
        $k = KeHoach::findOrFail($id);

        if ($k->trang_thai == 'approved') {
            return back()->with('error','Đã duyệt rồi');
        }

        $k->update([
            'trang_thai' => 'approved',
            'ngay_duyet' => now(),
            'nguoi_duyet' => auth()->id() ?? 1
        ]);

        return back()->with('success','Đã duyệt kế hoạch');
    }

    // 📌 API lấy học kỳ theo năm học (dùng AJAX)
    public function getHocKy($namHocId)
    {
        $hocKys = HocKy::where('nam_hoc_id', $namHocId)->get();

        return response()->json($hocKys);
    }
}