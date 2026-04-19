@extends('layouts.app')

@section('content')

<h2>📊 Thống kê giờ giảng</h2>
 <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #f5f5f5; }
        .dat { color: green; font-weight: bold; }
        .thieu { color: red; font-weight: bold; }
    </style>
<table>
    <thead>
        <tr>
            <th>Giảng viên</th>
            <th>Tổng giờ</th>
            <th>Giảm trừ</th>
            <th>Thực tế</th>
            <th>Định mức</th>
            <th>Chênh lệch</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['giang_vien'] }}</td>
            <td>{{ $row['tong_gio'] }}</td>
            <td>{{ $row['giam_tru'] }}</td>
            <td>{{ $row['gio_thuc_te'] }}</td>
            <td>{{ $row['dinh_muc'] }}</td>
            <td>{{ $row['chenh_lech'] }}</td>
            <td class="{{ $row['trang_thai'] == 'Đạt' ? 'dat' : 'thieu' }}">
                {{ $row['trang_thai'] }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


@endsection
