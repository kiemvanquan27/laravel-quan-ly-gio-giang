@extends('layouts.app')

@section('content')

<div class="container col-md-6">

<div class="card shadow">
<div class="card-body">

<h4 class="text-center mb-3">✏️ Sửa kế hoạch</h4>

<form method="POST" action="{{ route('ke-hoach.update', $item->id) }}">
@csrf @method('PUT')

<select name="nam_hoc_id" class="form-control mb-2">
@foreach($namHocs as $n)
<option value="{{ $n->id }}"
{{ $item->nam_hoc_id == $n->id ? 'selected' : '' }}>
{{ $n->ten_nam_hoc }}
</option>
@endforeach
</select>

<select name="hoc_ky_id" class="form-control mb-2">
@foreach($hocKys as $hk)
<option value="{{ $hk->id }}"
{{ $item->hoc_ky_id == $hk->id ? 'selected' : '' }}>
{{ $hk->ten_hoc_ky }}
</option>
@endforeach
</select>

<label>Khóa học</label>
@foreach($khoaHocs as $k)
<div>
<input type="checkbox" name="khoa_hoc_ids[]" value="{{ $k->id }}"
{{ $item->khoaHocs->contains($k->id) ? 'checked' : '' }}>
{{ $k->ten_khoa_hoc }}
</div>
@endforeach

<textarea name="ghi_chu" class="form-control mt-2">
{{ $item->ghi_chu }}
</textarea>

<button class="btn btn-success w-100 mt-3">
💾 Cập nhật
</button>

</form>

</div>
</div>

</div>

@endsection