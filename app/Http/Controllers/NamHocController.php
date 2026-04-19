<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NamHoc;

class NamHocController extends Controller
{
    public function index()
    {
        $data = NamHoc::all();
        return view('namhoc.index', compact('data'));
    }

    public function create()
    {
        return view('namhoc.create');
    }

    public function store(Request $request)
    {
        $request->validate([
    'ten_nam_hoc' => 'required|unique:nam_hoc,ten_nam_hoc',
    'ngay_bat_dau' => 'required|date',
    'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau'
]);

        NamHoc::create($request->all());

        return redirect('/nam-hoc')->with('success','Thêm thành công');
    }

    public function edit($id)
    {
        $item = NamHoc::findOrFail($id);
        return view('namhoc.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
    'ten_nam_hoc' => 'required|unique:nam_hoc,ten_nam_hoc',
    'ngay_bat_dau' => 'required|date',
    'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau'
]);

        NamHoc::findOrFail($id)->update($request->all());

        return redirect('/nam-hoc')->with('success','Cập nhật thành công');
    }

    public function destroy($id)
    {
        NamHoc::destroy($id);
        return back();
    }
}