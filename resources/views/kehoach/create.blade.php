@extends('layouts.app')

@section('content')

<div class="container col-md-6">

<div class="card shadow-lg border-0">
<div class="card-body">

<h4 class="text-center mb-3">📅 Tạo kế hoạch giảng dạy</h4>

<form method="POST" action="{{ route('ke-hoach.store') }}">
@csrf

<label>Năm học</label>
<select id="nam_hoc" name="nam_hoc_id" class="form-control mb-2">
    <option value="">-- Chọn năm học --</option>
    @foreach($namHocs as $n)
    <option value="{{ $n->id }}">{{ $n->ten_nam_hoc }}</option>
    @endforeach
</select>

<label>Học kỳ</label>
<select id="hoc_ky" name="hoc_ky_id" class="form-control mb-2">
</select>
<script>
document.getElementById('nam_hoc').addEventListener('change', function(){

    let id = this.value;

    fetch('/api/hoc-ky/' + id)
    .then(res => res.json())
    .then(data => {

        let html = '<option value="">-- Chọn học kỳ --</option>';

        data.forEach(hk => {
            html += `<option value="${hk.id}">
                        ${hk.ten_hoc_ky}
                    </option>`;
        });

        document.getElementById('hoc_ky').innerHTML = html;
    });

});
</script>
<label>Khóa học áp dụng</label>
<div class="mb-2">
@foreach($khoaHocs as $k)
    <div class="form-check">
        <input type="checkbox" name="khoa_hoc_ids[]" value="{{ $k->id }}">
        <label>{{ $k->ten_khoa_hoc }}</label>
    </div>
@endforeach
</div>

<label>Ghi chú</label>
<textarea name="ghi_chu" class="form-control mb-3"></textarea>

<button class="btn btn-success w-100">
💾 Lưu kế hoạch
</button>

</form>

</div>
</div>

</div>

@endsection