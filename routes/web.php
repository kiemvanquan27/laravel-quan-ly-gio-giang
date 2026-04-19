<?php
namespace App\Http\Controllers;

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KhoaController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::middleware('auth')->group(function () {
  Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/thong-ke', [ThongKeController::class, 'index']);
});

Route::resource('dinh-muc', DinhMucController::class)->middleware('auth');
Route::middleware('auth')->group(function () {
    Route::resource('khoa', KhoaController::class);
});
Route::middleware('auth')->group(function () {
    Route::resource('giang-vien', GiangVienController::class);
});
Route::resource('phan-cong', PhanCongController::class)->middleware('auth');
Route::resource('mon-hoc', MonHocController::class);
Route::resource('ke-hoach', KeHoachController::class);

// duyệt
Route::get('ke-hoach/{id}/approve', [KeHoachController::class, 'approve']);

// ajax học kỳ
Route::get('/api/hoc-ky/{id}', [KeHoachController::class, 'getHocKy']);

Route::get('/ke-hoach/{id}/approve', [KeHoachController::class, 'approve']);Route::resource('chuong-trinh', ChuongTrinhController::class);

Route::get('/chuong-trinh/{id}/gan-mon', [ChuongTrinhController::class, 'ganMon']);
Route::post('/chuong-trinh/{id}/gan-mon', [ChuongTrinhController::class, 'saveMon']);
Route::resource('nam-hoc', NamHocController::class);
Route::resource('khoa-hoc', KhoaHocController::class);
Route::get('/api/mon-hoc/{id}', function($id){
    return \App\Models\MonHoc::find($id);
});