@extends('layouts.app')

@section('content')

<h3>👨‍🏫 Quản lý giảng viên</h3>

<a href="/giang-vien/create" class="btn btn-primary mb-2">+ Thêm</a>

<form class="mb-2">
    <select name="khoa_id" onchange="this.form.submit()">
        <option value="">-- Lọc theo khoa --</option>
        @foreach($khoas as $k)
            <option value="{{ $k->id }}">{{ $k->ten_khoa }}</option>
        @endforeach
    </select>
</form>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>Tên</th>
        <th>Khoa</th>
        <th>Loại</th>
        <th>Action</th>
    </tr>

    @foreach($giangViens as $gv)
    <tr>
        <td>{{ $gv->ten }}</td>
        <td>{{ $gv->khoa->ten_khoa }}</td>
        <td>{{ $gv->loai->ten_loai }}</td>
        <td>
            <a href="/giang-vien/{{ $gv->id }}/edit" class="btn btn-warning btn-sm">Sửa</a>

            <form action="/giang-vien/{{ $gv->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection