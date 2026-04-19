@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>📚 Môn học</h3>
        <a href="/mon-hoc/create" class="btn btn-primary">+ Thêm môn</a>
    </div>

    <div class="row">

        @foreach($data as $m)
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        {{ $m->ten_mon }}
                    </h5>

                    <p class="mb-1">📘 {{ $m->ma_mon }}</p>

                    <p class="mb-1">
                        🎯 {{ $m->tin_chi }} tín chỉ
                    </p>

                    <p class="mb-1">
                        🧠 LT: {{ $m->gio_lt }} | 🔧 TH: {{ $m->gio_th }}
                    </p>

                    <p class="mb-2">
                        🏫 {{ $m->khoa->ten_khoa }}
                    </p>

                    {{-- loại môn --}}
                    <span class="badge 
                        @if($m->loai_mon == 'mon_chung') bg-info
                        @elseif($m->loai_mon == 'mon_chuyen_nganh') bg-success
                        @else bg-warning
                        @endif
                    ">
                        {{ $m->loai_mon }}
                    </span>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="/mon-hoc/{{ $m->id }}/edit" class="btn btn-sm btn-warning">✏️</a>

                        <form method="POST" action="/mon-hoc/{{ $m->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Xóa môn này?')">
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