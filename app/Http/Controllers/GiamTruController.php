<?php

class GiamTruController extends Controller
{
    public function index()
    {
        $data = GVGiamTru::with(['giangVien','tieuChi'])->get();
        return view('giamtru.index', compact('data'));
    }

    public function create()
    {
        $gvs = GiangVien::all();
        $tieuchis = TieuChiGiamTru::where('trang_thai',1)->get();
        $namHocs = NamHoc::all();

        return view('giamtru.create', compact('gvs','tieuchis','namHocs'));
    }

    public function store(Request $request)
    {
        GVGiamTru::create($request->all());

        return redirect('/giam-tru')->with('success','OK');
    }

    public function destroy($id)
    {
        GVGiamTru::destroy($id);
        return back();
    }
}