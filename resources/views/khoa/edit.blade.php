@extends('layouts.app')

@section('content')

<h3>✏️ Sửa khoa</h3>

<form method="POST" action="/khoa/{{ $khoa->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="ten_khoa" value="{{ $khoa->ten_khoa }}" class="form-control mb-2">

    <button class="btn btn-primary">Cập nhật</button>
</form>

@endsection