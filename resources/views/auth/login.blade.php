<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>🔐 Đăng nhập</h3>

<form method="POST" action="/login">
    @csrf

    <input type="text" name="username" class="form-control mb-2" placeholder="Username">

    <input type="password" name="password" class="form-control mb-2" placeholder="Password">

    <button class="btn btn-primary">Login</button>

    @if(session('error'))
        <p class="text-danger mt-2">{{ session('error') }}</p>
    @endif
</form>

</body>
</html>