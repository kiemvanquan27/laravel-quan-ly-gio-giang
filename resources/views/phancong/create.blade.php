@extends('layouts.app')

@section('content')

<div class="container col-md-6">

    <div class="card shadow">
        <div class="card-body">

            <h4 class="mb-3 text-center">📌 Phân công giảng dạy</h4>

            <form method="POST" action="{{ route('phan-cong.store') }}">
            @csrf

            {{-- kế hoạch --}}
            <label>Kế hoạch</label>
            <select name="ke_hoach_id" class="form-control mb-2">
                @foreach($keHoachs as $k)
                <option value="{{ $k->id }}">
                    {{ $k->namHoc->ten_nam_hoc ?? '' }} - {{ $k->hocKy->ten_hoc_ky }}
                </option>
                @endforeach
            </select>

            {{-- giảng viên --}}
            <label>Giảng viên</label>
            <select name="giang_vien_id" class="form-control mb-2">
                @foreach($giangViens as $gv)
                <option value="{{ $gv->id }}">{{ $gv->ten }}</option>
                @endforeach
            </select>
            <label>Khóa học</label>
            <select name="khoa_hoc_id" class="form-control mb-2">
                @foreach($khoaHocs as $k)
                <option value="{{ $k->id }}">
                    {{ $k->ten_khoa_hoc }}
                </option>
                @endforeach
            </select>
          <label>Môn học</label>
            <select id="mon_hoc" name="mon_hoc_id" class="form-control mb-2">
                @foreach($monHocs as $m)
                <option value="{{ $m->id }}">
                    {{ $m->ten_mon }}
                </option>
                @endforeach
            </select>
            <script>
            document.getElementById('mon_hoc').addEventListener('change', function(){

                let monId = this.value;

                fetch('/api/mon-hoc/' + monId)
                .then(res => res.json())
                .then(data => {

                    let tongGio = (data.gio_lt || 0) + (data.gio_th || 0);

                    document.getElementById('so_gio').value = tongGio;
                });

            });
            </script>
            <label>Số giờ</label>
            <input type="number" id="so_gio" name="so_gio" class="form-control mb-2">

            <button class="btn btn-success w-100">
                💾 Lưu phân công
            </button>

            </form>

        </div>
    </div>

</div>

@endsection