@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>📊 Phân công giảng dạy</h3>
        <a href="/phan-cong/create" class="btn btn-primary">+ Thêm</a>
    </div>

    <div class="row">

        @foreach($data as $p)
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5>{{ $p->giangVien->ten }}</h5>

                    <p>📚 {{ $p->monHoc->ten_mon }}</p>

                    <p>
                        📅 {{ $p->keHoach->hocKy->ten_hoc_ky }}
                    </p>
                    <p>🎓 {{ $p->khoaHoc->ten_khoa_hoc }}</p>
                    <p>
                        ⏱ {{ $p->so_gio }} giờ
                    </p>

                    <hr>

                    <form method="POST" action="/phan-cong/{{ $p->id }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm w-100">
                            🗑 Xóa
                        </button>
                    </form>

                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection