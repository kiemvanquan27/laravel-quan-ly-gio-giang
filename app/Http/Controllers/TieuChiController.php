<?php

class TieuChiController extends Controller
{
    public function index()
    {
        $data = TieuChiGiamTru::all();
        return view('tieuchi.index', compact('data'));
    }

    public function create()
    {
        return view('tieuchi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_tieu_chi' => 'required',
            'kieu_giam' => 'required',
            'gia_tri' => 'required|numeric'
        ]);

        TieuChiGiamTru::create($request->all());

        return redirect('/tieu-chi')->with('success','OK');
    }

    public function edit($id)
    {
        $item = TieuChiGiamTru::findOrFail($id);
        return view('tieuchi.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = TieuChiGiamTru::findOrFail($id);
        $item->update($request->all());

        return redirect('/tieu-chi')->with('success','Updated');
    }

    public function destroy($id)
    {
        TieuChiGiamTru::destroy($id);
        return back();
    }
}