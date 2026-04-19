@extends('layouts.app')

@section('content')

<h3>📊 Định mức giờ giảng</h3>

<a href="/dinh-muc/create" class="btn btn-primary mb-2">+ Thêm</a>

<table class="table table-bordered">
<tr>
    <th>Loại GV</th>
    <th>Năm học</th>
    <th>Định mức</th>
    <th>Tối đa</th>
    <th></th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->loai->ten_loai }}</td>
    <td>{{ $d->namHoc->ten_nam_hoc }}</td>
    <td>{{ $d->dinh_muc_chuan }}</td>
    <td>{{ $d->gio_toi_da }}</td>
    <td>
        <a href="/dinh-muc/{{ $d->id }}/edit">Sửa</a>
    </td>
</tr>
@endforeach

</table>

@endsection