@extends('layouts.app')

@section('content')

<h3>✏️ Sửa giảng viên</h3>

<form method="POST" action="/giang-vien/{{ $gv->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="ten" value="{{ $gv->ten }}" class="form-control mb-2">

    <select name="khoa_id" class="form-control mb-2">
        @foreach($khoas as $k)
            <option value="{{ $k->id }}" {{ $gv->khoa_id == $k->id ? 'selected' : '' }}>
                {{ $k->ten_khoa }}
            </option>
        @endforeach
    </select>

    <select name="loai_id" class="form-control mb-2">
        @foreach($loais as $l)
            <option value="{{ $l->id }}" {{ $gv->loai_id == $l->id ? 'selected' : '' }}>
                {{ $l->ten_loai }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-primary">Cập nhật</button>
</form>

@endsection