@extends('layouts.app')

@section('content')

<div class="container col-md-6">

    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="mb-3 text-center">➕ Thêm khóa học</h4>

            <form method="POST" action="{{ route('khoa-hoc.store') }}">
    @csrf

                <input name="ten_khoa_hoc" class="form-control mb-2"
                       placeholder="Khóa 2025">

                <input name="nam_bat_dau" type="number"
                       class="form-control mb-2"
                       placeholder="2025">

                <select name="trinh_do" class="form-control mb-3">
                    <option value="cao_dang">Cao đẳng</option>
                    <option value="trung_cap">Trung cấp</option>
                </select>

                <button class="btn btn-success w-100">
                    💾 Lưu
                </button>

            </form>

        </div>
    </div>

</div>

@endsection 