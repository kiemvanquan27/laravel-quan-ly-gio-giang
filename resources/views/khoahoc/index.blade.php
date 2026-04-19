@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>🎓 Khóa học</h3>
        <a href="/khoa-hoc/create" class="btn btn-primary">+ Thêm</a>
    </div>

    <div class="row">

        @foreach($data as $k)
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>{{ $k->ten_khoa }}</h5>

                    <p class="mb-1">
                        📅 Bắt đầu: <strong>{{ $k->nam_bat_dau }}</strong>
                    </p>

                    <span class="badge 
                        {{ $k->trinh_do == 'cao_dang' ? 'bg-success' : 'bg-info' }}">
                        {{ $k->trinh_do }}
                    </span>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <a href="/khoa-hoc/{{ $k->id }}/edit"
                           class="btn btn-warning btn-sm">✏️</a>

                        <form method="POST" action="/khoa-hoc/{{ $k->id }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">🗑</button>
                        </form>

                    </div>

                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection