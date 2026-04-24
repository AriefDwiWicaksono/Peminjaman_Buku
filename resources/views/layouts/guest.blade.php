<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan Digital</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-color: #198754;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar Guest */
        .navbar-guest {
            background: linear-gradient(135deg, #146c43, #198754);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(25, 135, 84, 0.3);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.95) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
            opacity: 0.8;
        }

        .btn-login {
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
        }

        .content {
            padding-top: 76px;
            min-height: 100vh;
        }

        .footer {
            background-color: #146c43;
            color: #ddd;
            padding: 2rem 0;
            margin-top: 4rem;
        }
    </style>
</head>
<body>

<!-- Navbar Guest (Tanpa Icon Keranjang/Profile, Ada Login/Register) -->
<nav class="navbar navbar-expand-lg navbar-guest fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="fas fa-book-open me-2"></i>
            Perpustakaan Digital
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/#buku">Buku Favorit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/#cara">Cara Pinjam</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/buku">Minjam Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/#testimoni">Testimoni</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="/login" class="btn btn-outline-light btn-login">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
                <a href="/register" class="btn btn-light btn-login text-success">
                    <i class="fas fa-user-plus me-1"></i> Register
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

<!-- FOOTER -->
<footer class="footer text-center">
    <div class="container">
        <small>
            &copy; {{ date('Y') }} Perpustakaan Digital. Semua hak dilindungi.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>