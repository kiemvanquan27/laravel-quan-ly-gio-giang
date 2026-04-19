@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>📅 Quản lý kế hoạch giảng dạy</h3>
        <a href="{{ route('ke-hoach.create') }}" class="btn btn-primary">
            + Tạo kế hoạch
        </a>
    </div>

    <div class="row">

        @foreach($data as $k)
        <div class="col-md-4 mb-4">

            <div class="card shadow-lg border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">
                        🎓 {{ $k->namHoc->ten_nam_hoc }}
                    </h5>

                    <p class="mb-1">
                        📚 <strong>{{ $k->hocKy->ten_hoc_ky }}</strong>
                    </p>

                    <div class="mb-2">
                        @foreach($k->khoaHocs as $kh)
                            <span class="badge bg-info text-dark">
                                {{ $kh->ten_khoa_hoc }}
                            </span>
                        @endforeach
                    </div>

                    <p class="text-muted small">
                        📝 {{ $k->ghi_chu ?? 'Không có ghi chú' }}
                    </p>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="badge 
                            {{ $k->trang_thai == 'approved' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $k->trang_thai_text }}
                        </span>

                        <div>
                            @if($k->trang_thai != 'approved')
                            <a href="/ke-hoach/{{ $k->id }}/approve"
                               class="btn btn-success btn-sm">✔</a>
                            @endif

                            <a href="/ke-hoach/{{ $k->id }}/edit"
                               class="btn btn-warning btn-sm">✏️</a>

                            <form action="/ke-hoach/{{ $k->id }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        </div>

                    </div>

                    @if($k->trang_thai == 'approved')
                    <div class="mt-2 small text-success">
                        ✔ Duyệt: {{ optional($k->ngay_duyet)->format('d/m/Y H:i') }}
                    </div>
                    @endif

                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection