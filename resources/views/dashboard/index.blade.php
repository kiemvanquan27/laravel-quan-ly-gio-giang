@extends('layouts.app')

@section('content')

<div class="container">

<h3 class="mb-4">📊 Dashboard hệ thống</h3>

<form method="GET" class="mb-3">
<select name="nam_hoc_id" class="form-control w-25 d-inline">
@foreach($namHocs as $n)
<option value="{{ $n->id }}"
{{ $namHocId == $n->id ? 'selected' : '' }}>
{{ $n->ten_nam_hoc }}
</option>
@endforeach
</select>

<button class="btn btn-primary">Xem</button>
</form>

<div class="row text-center">

<div class="col-md-3">
<div class="card bg-success text-white">
<div class="card-body">
<h5>Đạt</h5>
<h2>{{ $dat }}</h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-danger text-white">
<div class="card-body">
<h5>Thiếu</h5>
<h2>{{ $thieu }}</h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-white">
<div class="card-body">
<h5>Vượt</h5>
<h2>{{ $vuot }}</h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-info text-white">
<div class="card-body">
<h5>Tổng giờ</h5>
<h2>{{ $tongGioAll }}</h2>
</div>
</div>
</div>

</div>

<hr>

<canvas id="chart"></canvas>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Đạt', 'Thiếu', 'Vượt'],
        datasets: [{
            label: 'Thống kê',
            data: [{{ $dat }}, {{ $thieu }}, {{ $vuot }}],
            borderWidth: 1
        }]
    }
});
</script>
@endsection