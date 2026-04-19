@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-3">
        🎓 {{ $ct->ten_nganh }} 
        <small class="text-muted">({{ $ct->trinh_do }})</small>
    </h3>

    <div class="row">

        @for ($i = 1; $i <= $ct->so_hoc_ky; $i++)
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    📅 Học kỳ {{ $i }}
                </div>

                <div class="card-body">

                    @php
                        $mons = $ct->monHocs->where('pivot.hoc_ky', $i);
                    @endphp

                    @if($mons->count() > 0)

                        <ul class="list-group">

                        @foreach($mons as $m)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $m->ten_mon }}</span>
                                <span class="badge bg-secondary">
                                    {{ $m->tin_chi }} TC
                                </span>
                            </li>
                        @endforeach

                        </ul>

                        <hr>

                        <strong>
                            Tổng TC: {{ $mons->sum('tin_chi') }}
                        </strong>

                    @else
                        <p class="text-muted">Chưa có môn</p>
                    @endif

                </div>
            </div>

        </div>
        @endfor

    </div>

</div>

@endsection