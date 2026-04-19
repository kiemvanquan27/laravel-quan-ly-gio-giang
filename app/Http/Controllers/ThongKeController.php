<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GiangVien;
use App\Services\TinhGioGiangService;
use Illuminate\Support\Facades\Auth;

//if (Auth::user()->role->name == 'giang_vien') {
    //$query->where('id', Auth::user()->id);
//}
class ThongKeController extends Controller
{
    public function index(TinhGioGiangService $service)
    {
        $namHocId = 1; // tạm fix

        $data = GiangVien::all()->map(function ($gv) use ($service, $namHocId) {
            return $service->tinh($gv->id, $namHocId);
        });

        return view('thongke.index', compact('data'));
    }
    
}
