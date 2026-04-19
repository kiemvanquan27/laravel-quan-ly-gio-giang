@extends('layouts.app')

@section('content')

<h3>➕ Thêm giảng viên</h3>

<form method="POST" action="/giang-vien">
    @csrf

    <input type="text" name="ten" class="form-control mb-2" placeholder="Tên">

    <select name="khoa_id" class="form-control mb-2">
        @foreach($khoas as $k)
            <option value="{{ $k->id }}">{{ $k->ten_khoa }}</option>
        @endforeach
    </select>

    <select name="loai_id" class="form-control mb-2">
        @foreach($loais as $l)
            <option value="{{ $l->id }}">{{ $l->ten_loai }}</option>
        @endforeach
    </select>

    <button class="btn btn-success">Lưu</button>
</form>

@endsection