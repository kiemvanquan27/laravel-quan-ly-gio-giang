<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChuongTrinh;
use App\Models\MonHoc;

class ChuongTrinhController extends Controller
{
    // 📋 danh sách
    public function index()
    {
        $data = ChuongTrinh::all();
        return view('chuongtrinh.index', compact('data'));
    }

    // ➕ form tạo
    public function create()
    {
        return view('chuongtrinh.create');
    }

    // 💾 lưu
    public function store(Request $request)
    {
        $request->validate([
            'ten_nganh' => 'required',
            'trinh_do' => 'required',
            'so_hoc_ky' => 'required|numeric|min:1'
        ]);

        ChuongTrinh::create($request->all());

        return redirect('/chuong-trinh')->with('success','OK');
    }

    // 📚 gán môn
    public function ganMon($id)
    {
        $ct = ChuongTrinh::findOrFail($id);
        $mons = MonHoc::all();

        return view('chuongtrinh.ganmon', compact('ct','mons'));
    }

    // 💾 lưu môn vào CT
    public function saveMon(Request $request, $id)
    {
        $ct = ChuongTrinh::findOrFail($id);

        $data = [];

        foreach ($request->mon_hoc_ids as $monId) {
            $data[$monId] = [
                'hoc_ky' => $request->hoc_ky[$monId]
            ];
        }

        $ct->monHocs()->sync($data);

        return back()->with('success','Gán môn thành công');
    }
    public function show($id)
    {
        $ct = ChuongTrinh::with('monHocs')->findOrFail($id);
        return view('chuongtrinh.show', compact('ct'));
    }
    // ❌ xóa
    public function destroy($id)
    {
        ChuongTrinh::destroy($id);
        return back();
    }
}