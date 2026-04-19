@extends('layouts.app')

@section('content')

<h3>➕ Thêm định mức giờ giảng</h3>

<form method="POST" action="/dinh-muc">
    @csrf

    {{-- Loại giảng viên --}}
    <label>Loại giảng viên</label>
    <select name="loai_giang_vien_id" class="form-control mb-2">
        @foreach($loais as $l)
            <option value="{{ $l->id }}">{{ $l->ten_loai }}</option>
        @endforeach
    </select>

    {{-- Năm học --}}
    <label>Năm học</label>
    <select name="nam_hoc_id" class="form-control mb-2">
        @foreach($namHocs as $n)
            <option value="{{ $n->id }}">{{ $n->ten_nam_hoc }}</option>
        @endforeach
    </select>

    {{-- Định mức --}}
    <label>Định mức chuẩn (giờ)</label>
    <input type="number" name="dinh_muc_chuan" class="form-control mb-2" required>

    {{-- Giờ tối đa --}}
    <label>Giờ tối đa (optional)</label>
    <input type="number" name="gio_toi_da" class="form-control mb-2">

    {{-- Ghi chú --}}
    <label>Ghi chú</label>
    <textarea name="ghi_chu" class="form-control mb-2"></textarea>

    <button class="btn btn-success">Lưu</button>
</form>

@endsection