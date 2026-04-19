<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhoaHoc;

class KhoaHocController extends Controller
{
    public function index()
    {
        $data = KhoaHoc::all();
        return view('khoahoc.index', compact('data'));
    }

    public function create()
    {
        return view('khoahoc.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_khoa_hoc' => 'required',
            'nam_bat_dau' => 'required',
            'trinh_do' => 'required'
        ]);

        KhoaHoc::create([
            'ten_khoa_hoc' => $request->ten_khoa_hoc,
            'nam_bat_dau' => $request->nam_bat_dau,
            'trinh_do' => $request->trinh_do
        ]);

        return redirect('/khoa-hoc')->with('success','OK');
    }

    public function edit($id)
    {
        $item = KhoaHoc::findOrFail($id);
        return view('khoahoc.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        KhoaHoc::findOrFail($id)->update($request->all());
        return redirect('/khoa-hoc');
    }

    public function destroy($id)
    {
        KhoaHoc::destroy($id);
        return back();
    }
}