@extends('layouts.app')

@section('content')

<div class="container col-md-6">

    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="mb-3 text-center">➕ Thêm năm học</h4>

            <form method="POST" action="{{ route('nam-hoc.store') }}">
                @csrf

                <input name="ten_nam_hoc" class="form-control mb-2"
                    placeholder="2025-2026">

                <input name="ngay_bat_dau" type="date"
                    class="form-control mb-2">

                <input name="ngay_ket_thuc" type="date"
                    class="form-control mb-2">

                <button class="btn btn-success">💾 Lưu</button>

            </form>
<script>
let input = document.querySelector('input[name="ten_nam_hoc"]');
let start = document.querySelector('input[name="ngay_bat_dau"]');
let end = document.querySelector('input[name="ngay_ket_thuc"]');

input.addEventListener('blur', function () {
    let year = this.value.split('-')[0];

    if (year) {
        start.value = year + '-09-01';
        end.value = (parseInt(year) + 1) + '-06-30';
    }
});
</script>
        </div>
    </div>

</div>

@endsection