@extends('layouts.app')

@section('content')

<h3>➕ Thêm khoa</h3>

<form method="POST" action="/khoa">
    @csrf

    <input type="text" name="ten_khoa" class="form-control mb-2" placeholder="Tên khoa">

    <button class="btn btn-success">Lưu</button>
</form>

@endsection