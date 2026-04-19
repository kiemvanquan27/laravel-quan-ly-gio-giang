@extends('layouts.app')

@section('content')

<h3>✏️ Sửa định mức</h3>

<form method="POST" action="/dinh-muc/{{ $item->id }}">
    @csrf
    @method('PUT')

    {{-- Loại giảng viên --}}
    <label>Loại giảng viên</label>
    <select name="loai_giang_vien_id" class="form-control mb-2">
        @foreach($loais as $l)
            <option value="{{ $l->id }}"
                {{ $item->loai_giang_vien_id == $l->id ? 'selected' : '' }}>
                {{ $l->ten_loai }}
            </option>
        @endforeach
    </select>

    {{-- Năm học --}}
    <label>Năm học</label>
    <select name="nam_hoc_id" class="form-control mb-2">
        @foreach($namHocs as $n)
            <option value="{{ $n->id }}"
                {{ $item->nam_hoc_id == $n->id ? 'selected' : '' }}>
                {{ $n->ten_nam_hoc }}
            </option>
        @endforeach
    </select>

    {{-- Định mức --}}
    <label>Định mức chuẩn</label>
    <input type="number" name="dinh_muc_chuan"
           value="{{ $item->dinh_muc_chuan }}"
           class="form-control mb-2">

    {{-- Giờ tối đa --}}
    <label>Giờ tối đa</label>
    <input type="number" name="gio_toi_da"
           value="{{ $item->gio_toi_da }}"
           class="form-control mb-2">

    {{-- Ghi chú --}}
    <label>Ghi chú</label>
    <textarea name="ghi_chu" class="form-control mb-2">
        {{ $item->ghi_chu }}
    </textarea>

    <button class="btn btn-primary">Cập nhật</button>
</form>

@endsection