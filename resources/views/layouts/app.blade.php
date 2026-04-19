<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý giờ giảng</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f0fdf4;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #198754, #145c32);
            color: white;
            position: fixed;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        }

        .sidebar h4 {
            text-align: center;
            padding: 20px 0;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar a {
            color: #d1e7dd;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            padding-left: 25px;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        /* Content */
        .content {
            margin-left: 240px;
            padding: 25px;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Topbar */
        .topbar {
            background: #198754;
            color: white;
            padding: 12px 20px;
            margin-left: 240px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="d-flex flex-column align-items-center">
<img src="{{ asset('images/image.png') }}" width="100" class="mb-2">
    <span class="fw-bold">Phòng Đào Tạo</span>
</h4>

    <a href="/dashboard"><i class="bi bi-house"></i> Trang chủ</a>
    <a href="/giang-vien"><i class="bi bi-person"></i> Giảng viên</a>
    <a href="/khoa"><i class="bi bi-building"></i> Khoa</a>
    <a href="/mon-hoc"><i class="bi bi-book"></i> Môn học</a>
    <a href="/dinh-muc"><i class="bi bi-clock"></i> Định mức giờ giảng</a>
    <a href="/phan-cong"><i class="bi bi-diagram-3"></i> Phân công</a>
    <a href="/chuong-trinh"><i class="bi bi-journal"></i> CT đào tạo</a>
    <a href="/nam-hoc"><i class="bi bi-calendar"></i> Học kì - Năm học</a>
    <a href="/khoa-hoc"><i class="bi bi-mortarboard"></i> Khoá học</a>
    <a href="/ke-hoach"><i class="bi bi-list-check"></i> Kế hoạch giảng dạy</a>
    <a href="/thong-ke"><i class="bi bi-bar-chart"></i> Thống kê</a>
</div>

<!-- TOPBAR -->
<div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Hệ thống quản lý giờ giảng</h5>
    <div>         {{ auth()->user()->username }}
</div>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="card p-4">
        @yield('content')
    </div>
</div>

</body>
</html>
