<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #edf4ff;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/home">
            TODO Site
        </a>

        <div>
            <a class="btn btn-outline-light me-2" href="/">
                Home
            </a>

            <a class="btn btn-outline-light me-2" href="/about">
                Tentang
            </a>
@if(Auth::check())

        <a class="btn btn-outline-light me-2" href="/tasks">
            Daftar Tugas
        </a>

        <span class="text-white me-2">
            Halo, {{ Auth::user()->name }}
        </span>

        <a class="btn btn-danger" href="/logout">
            Logout
        </a>

    @else

        <a class="btn btn-outline-light me-2" href="/login">
            Login
        </a>

        <a class="btn btn-success" href="/register">
            Register
        </a>

    @endif
        

    </div>
</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>