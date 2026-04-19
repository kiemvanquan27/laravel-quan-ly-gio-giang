<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GiangVien;
use App\Models\Khoa;
use App\Models\LoaiGiangVien;

class GiangVienController extends Controller
{
    public function __construct()
{
    if (auth()->check() && auth()->user()->role->name != 'admin') {
        abort(403);
    }
}
    // 📋 Danh sách + filter
    public function index(Request $request)
    {
        $query = GiangVien::with(['khoa', 'loai']);

        if ($request->khoa_id) {
            $query->where('khoa_id', $request->khoa_id);
        }

        $giangViens = $query->get();
        $khoas = Khoa::all();

        return view('giangvien.index', compact('giangViens', 'khoas'));
    }

    // ➕ Form thêm
    public function create()
    {
        $khoas = Khoa::all();
        $loais = LoaiGiangVien::all();

        return view('giangvien.create', compact('khoas', 'loais'));
    }

    // 💾 Lưu
    public function store(Request $request)
    {
        $request->validate([
            'ten' => 'required',
            'khoa_id' => 'required',
            'loai_id' => 'required',
        ]);

        GiangVien::create($request->all());

        return redirect('/giang-vien')->with('success', 'Thêm thành công');
    }

    // ✏️ Form sửa
    public function edit($id)
    {
        $gv = GiangVien::findOrFail($id);
        $khoas = Khoa::all();
        $loais = LoaiGiangVien::all();

        return view('giangvien.edit', compact('gv', 'khoas', 'loais'));
    }

    // 🔄 Update
    public function update(Request $request, $id)
    {
        $gv = GiangVien::findOrFail($id);

        $gv->update($request->all());

        return redirect('/giang-vien')->with('success', 'Cập nhật thành công');
    }

    // ❌ Xóa
    public function destroy($id)
    {
        GiangVien::destroy($id);

        return redirect('/giang-vien')->with('success', 'Xóa thành công');
    }
}