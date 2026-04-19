<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DinhMucGiangDay;
use App\Models\LoaiGiangVien;
use App\Models\NamHoc;
use Illuminate\Validation\Rule;

class DinhMucController extends Controller
{
    public function __construct()
    {
        // 🔒 chỉ admin
        if (auth()->check() && auth()->user()->role->name != 'admin') {
            abort(403);
        }
    }

    // 📋 Danh sách
    public function index()
    {
        $data = DinhMucGiangDay::with(['loai', 'namHoc'])->get();

        return view('dinhmuc.index', compact('data'));
    }

    // ➕ Form thêm
    public function create()
    {
        $loais = LoaiGiangVien::all();
        $namHocs = NamHoc::all();

        return view('dinhmuc.create', compact('loais', 'namHocs'));
    }

    // 💾 Lưu
    public function store(Request $request)
    {
        $request->validate([
            'loai_giang_vien_id' => [
                'required',
                Rule::unique('dinh_muc_giang_day')->where(function ($query) use ($request) {
                    return $query->where('nam_hoc_id', $request->nam_hoc_id);
                })
            ],
            'nam_hoc_id' => 'required',
            'dinh_muc_chuan' => 'required|numeric|min:0',
            'gio_toi_da' => 'nullable|numeric|min:0',
        ], [
            'loai_giang_vien_id.unique' => 'Định mức cho loại GV và năm học này đã tồn tại!'
        ]);

        DinhMucGiangDay::create($request->all());

        return redirect('/dinh-muc')->with('success', 'Thêm định mức thành công');
    }

    // ✏️ Form sửa
    public function edit($id)
    {
        $item = DinhMucGiangDay::findOrFail($id);
        $loais = LoaiGiangVien::all();
        $namHocs = NamHoc::all();

        return view('dinhmuc.edit', compact('item', 'loais', 'namHocs'));
    }

    // 🔄 Update
    public function update(Request $request, $id)
    {
        $item = DinhMucGiangDay::findOrFail($id);

        $request->validate([
            'loai_giang_vien_id' => [
                'required',
                Rule::unique('dinh_muc_giang_day')
                    ->where(function ($query) use ($request) {
                        return $query->where('nam_hoc_id', $request->nam_hoc_id);
                    })
                    ->ignore($id)
            ],
            'nam_hoc_id' => 'required',
            'dinh_muc_chuan' => 'required|numeric|min:0',
            'gio_toi_da' => 'nullable|numeric|min:0',
        ], [
            'loai_giang_vien_id.unique' => 'Định mức này đã tồn tại!'
        ]);

        $item->update($request->all());

        return redirect('/dinh-muc')->with('success', 'Cập nhật thành công');
    }

    // ❌ Xóa
    public function destroy($id)
    {
        $item = DinhMucGiangDay::findOrFail($id);
        $item->delete();

        return redirect('/dinh-muc')->with('success', 'Xóa thành công');
    }
}