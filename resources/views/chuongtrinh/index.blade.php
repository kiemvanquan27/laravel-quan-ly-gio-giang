@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>🎓 Chương trình đào tạo</h3>
        <a href="/chuong-trinh/create" class="btn btn-primary">+ Thêm CTĐT</a>
    </div>

    <div class="row">

        @foreach($data as $ct)
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm h-100">
                
                <div class="card-body">

                    <h5 class="card-title">
                        {{ $ct->ten_nganh }}
                    </h5>

                    <p class="mb-1">
                        🎯 Trình độ: 
                        <strong>
                            {{ $ct->trinh_do == 'cao_dang' ? 'Cao đẳng' : 'Trung cấp' }}
                        </strong>
                    </p>

                    <p class="mb-2">
                        📅 Số học kỳ: 
                        <strong>{{ $ct->so_hoc_ky }}</strong>
                    </p>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="/chuong-trinh/{{ $ct->id }}" 
                           class="btn btn-sm btn-success">
                           👁 Xem
                        </a>

                        <a href="/chuong-trinh/{{ $ct->id }}/gan-mon" 
                           class="btn btn-sm btn-warning">
                           📚 Gán môn
                        </a>

                        <form method="POST" action="/chuong-trinh/{{ $ct->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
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