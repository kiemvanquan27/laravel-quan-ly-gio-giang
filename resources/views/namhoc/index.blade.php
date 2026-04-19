@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>📅 Năm học</h3>
        <a href="/nam-hoc/create" class="btn btn-primary">+ Thêm</a>
    </div>

    <div class="row">

        @foreach($data as $n)
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <h5>🎓 {{ $n->ten_nam_hoc }}</h5>

                        <p>
                        📅 {{ $n->ngay_bat_dau }} → {{ $n->ngay_ket_thuc }}
                        </p>

                    <span class="badge bg-success">
                        Active
                    </span>

                    <hr>

                    <div class="d-flex justify-content-around">

                        <a href="/nam-hoc/{{ $n->id }}/edit"
                           class="btn btn-warning btn-sm">✏️</a>

                        <form method="POST" action="/nam-hoc/{{ $n->id }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Xóa?')">
                                🗑
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection