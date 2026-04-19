@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-3">
        📚 Gán môn cho: <strong>{{ $ct->ten_nganh }}</strong>
    </h3>

    <form method="POST">
        @csrf

        <div class="row">

            @foreach($mons as $m)
            @php
                $checked = $ct->monHocs->contains($m->id);
                $hocKy = $ct->monHocs->firstWhere('id', $m->id)->pivot->hoc_ky ?? '';
            @endphp

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        {{-- checkbox --}}
                        <div class="form-check mb-2">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="mon_hoc_ids[]"
                                   value="{{ $m->id }}"
                                   {{ $checked ? 'checked' : '' }}>

                            <label class="form-check-label fw-bold">
                                {{ $m->ten_mon }}
                            </label>
                        </div>

                        {{-- thông tin --}}
                        <p class="mb-1">📘 {{ $m->ma_mon }}</p>

                        <p class="mb-1">
                            🎯 {{ $m->tin_chi }} tín chỉ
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

                        {{-- nhập học kỳ --}}
                        <input type="number"
                               name="hoc_ky[{{ $m->id }}]"
                               value="{{ $hocKy }}"
                               class="form-control"
                               placeholder="Học kỳ (1 → {{ $ct->so_hoc_ky }})">

                    </div>
                </div>
            </div>

            @endforeach

        </div>
            <script>
                    document.querySelectorAll('.form-check-input').forEach(cb => {
                        cb.addEventListener('change', function () {
                            let input = this.closest('.card-body')
                                            .querySelector('input[type="number"]');

                            input.disabled = !this.checked;
                        });
                    });
                </script>
        <button class="btn btn-success mt-3">
            💾 Lưu gán môn
        </button>

    </form>

</div>

@endsection