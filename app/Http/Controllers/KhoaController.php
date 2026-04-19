<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Khoa;


use Illuminate\Support\Facades\Auth;


class KhoaController extends Controller
{
    public function __construct()
        {
            if (Auth::check() && Auth::user()->role->name != 'admin') {
                abort(403);
            }
        }
    // 📋 Danh sách
    public function index()
    {
        $khoas = Khoa::all();
        return view('khoa.index', compact('khoas'));
    }

    // ➕ Form thêm
    public function create()
    {
        return view('khoa.create');
    }

    // 💾 Lưu
    public function store(Request $request)
    {
        $request->validate([
            'ten_khoa' => 'required'
        ]);

        Khoa::create($request->all());

        return redirect('/khoa')->with('success', 'Thêm thành công');
    }

    // ✏️ Form sửa
    public function edit($id)
    {
        $khoa = Khoa::findOrFail($id);
        return view('khoa.edit', compact('khoa'));
    }

    // 🔄 Update
    public function update(Request $request, $id)
    {
        $khoa = Khoa::findOrFail($id);

        $khoa->update($request->all());

        return redirect('/khoa')->with('success', 'Cập nhật thành công');
    }

    // ❌ Xóa
    public function destroy($id)
    {
        Khoa::destroy($id);

        return redirect('/khoa')->with('success', 'Xóa thành công');
    }
}