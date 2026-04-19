<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonHoc;
use App\Models\Khoa;
use Illuminate\Validation\Rule;

class MonHocController extends Controller
{
    public function __construct()
    {
        // 🔒 chỉ admin được quản lý
        if (auth()->check() && auth()->user()->role->name != 'admin') {
            abort(403);
        }
    }

    // 📋 Danh sách môn học
    public function index()
    {
        $data = MonHoc::with('khoa')->get();
        return view('monhoc.index', compact('data'));
    }

    // ➕ Form thêm
    public function create()
    {
        $khoas = Khoa::all();
        return view('monhoc.create', compact('khoas'));
    }

    // 💾 Lưu môn học
    public function store(Request $request)
    {
        $request->validate([
            'ma_mon' => 'required|unique:mon_hoc,ma_mon',
            'ten_mon' => 'required',
            'tin_chi' => 'required|numeric|min:0',
            'tin_chi_lt' => 'nullable|numeric|min:0',
            'tin_chi_th' => 'nullable|numeric|min:0',
            'gio_lt' => 'required|numeric|min:0',
            'gio_th' => 'required|numeric|min:0',
            'loai_mon' => 'required',
            'khoa_id' => 'required|exists:khoa,id'
        ], [
            'ma_mon.unique' => 'Mã môn đã tồn tại!'
        ]);

        MonHoc::create($request->all());

        return redirect('/mon-hoc')->with('success', 'Thêm môn học thành công');
    }

    // ✏️ Form sửa
    public function edit($id)
    {
        $item = MonHoc::findOrFail($id);
        $khoas = Khoa::all();

        return view('monhoc.edit', compact('item','khoas'));
    }

    // 🔄 Update
    public function update(Request $request, $id)
    {
        $item = MonHoc::findOrFail($id);

        $request->validate([
            'ma_mon' => [
                'required',
                Rule::unique('mon_hoc', 'ma_mon')->ignore($id)
            ],
            'ten_mon' => 'required',
            'tin_chi' => 'required|numeric|min:0',
            'tin_chi_lt' => 'nullable|numeric|min:0',
            'tin_chi_th' => 'nullable|numeric|min:0',
            'gio_lt' => 'required|numeric|min:0',
            'gio_th' => 'required|numeric|min:0',
            'loai_mon' => 'required',
            'khoa_id' => 'required|exists:khoa,id'
        ]);

        $item->update($request->all());

        return redirect('/mon-hoc')->with('success', 'Cập nhật thành công');
    }

    // ❌ Xóa
    public function destroy($id)
    {
        $item = MonHoc::findOrFail($id);
        $item->delete();

        return redirect('/mon-hoc')->with('success', 'Xóa thành công');
    }
}