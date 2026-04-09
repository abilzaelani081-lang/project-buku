<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BUKUGO</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
  <style>
  body {
    background: url('{{ asset("gambar.jpg") }}') no-repeat center center fixed;
    background-size: cover;
}

    /* Optional: biar lebih gelap & form lebih jelas */
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(3, 133, 255, 0.925);
        z-index: -1;
    }

    .navbar {
        box-shadow: 0 8px 6px rgba(255, 255, 255, 0.801);
    }

    .card {
        border: none;
        border-radius: 12px;
    }

    .btn {
        border-radius: 8px;
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            📚 BukuGO
        </a>

        <div class="ms-auto">

          @auth
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-light btn-sm">Logout</button>
        </form>
    @endauth


        </div>
    </div>
</nav>
<!-- Content -->
<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>