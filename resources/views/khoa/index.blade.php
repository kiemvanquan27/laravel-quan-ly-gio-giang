@extends('layouts.app')

@section('content')

<h3>🏫 Quản lý Khoa</h3>

<a href="/khoa/create" class="btn btn-primary mb-2">+ Thêm khoa</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Tên khoa</th>
        <th>Hành động</th>
    </tr>

    @foreach($khoas as $k)
    <tr>
        <td>{{ $k->id }}</td>
        <td>{{ $k->ten_khoa }}</td>
        <td>
            <a href="/khoa/{{ $k->id }}/edit" class="btn btn-warning btn-sm">Sửa</a>

            <form action="/khoa/{{ $k->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection