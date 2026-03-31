<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <title>Dashboard</title>
    <style>
        .bg-pink{
            background-color: pink;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-pink navbar-dark " >
        <div class="container">
            <!--Brand-->
            <a class="navbar-brand" href="#">TOKONAYY
                {{-- <img src="images/logo.png" alt="Avatar Logo" style="width:40px;" class="rounded-pill"> --}}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!--Link-->
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/admin">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/category">Category</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/Products">Products</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    <div class="container pt-2">
        @yield('content')
    </div>
</body>
</html>
<script src=" {{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
