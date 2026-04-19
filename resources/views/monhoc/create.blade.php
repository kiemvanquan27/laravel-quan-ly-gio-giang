@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-3">➕ Thêm môn học</h3>

    @if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $e)
            <div>{{ $e }}</div>
        @endforeach
    </div>
    @endif

    <form method="POST" action="/mon-hoc">
    @csrf

    <div class="row">

        <div class="col-md-6">
            <label>Mã môn</label>
            <input name="ma_mon" class="form-control mb-2">
        </div>

        <div class="col-md-6">
            <label>Tên môn</label>
            <input name="ten_mon" class="form-control mb-2">
        </div>

        <div class="col-md-4">
            <label>Tín chỉ</label>
            <input name="tin_chi" type="number" class="form-control mb-2">
        </div>

        <div class="col-md-4">
            <label>Giờ LT</label>
            <input name="gio_lt" type="number" class="form-control mb-2">
        </div>

        <div class="col-md-4">
            <label>Giờ TH</label>
            <input name="gio_th" type="number" class="form-control mb-2">
        </div>

        <div class="col-md-6">
            <label>Loại môn</label>
            <select name="loai_mon" id="loai_mon" class="form-control mb-2">
                <option value="mon_chung">Môn chung</option>
                <option value="mon_chuyen_nganh">Chuyên ngành</option>
                <option value="mon_dieu_kien">Điều kiện</option>
            </select>
        </div>

        <div class="col-md-6">
            <label>Khoa</label>
            <select name="khoa_id" class="form-control mb-2">
                @foreach($khoas as $k)
                <option value="{{ $k->id }}">{{ $k->ten_khoa }}</option>
                @endforeach
            </select>
        </div>

    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tinChi = document.querySelector('input[name="tin_chi"]');
    const gioLT = document.querySelector('input[name="gio_lt"]');
    const gioTH = document.querySelector('input[name="gio_th"]');

    tinChi.addEventListener('input', function () {
        let tc = parseInt(this.value) || 0;

        gioLT.value = tc * 15;
        gioTH.value = tc * 30;
    });

});
</script>
    <button class="btn btn-success mt-2">💾 Lưu</button>

    </form>

</div>

@endsection