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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary-color: #198754;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* 🔥 NAVBAR DEFAULT (BESAR) */
        .navbar {
            background: linear-gradient(135deg, #146c43, #198754);
            box-shadow: 0 4px 20px rgba(25, 135, 84, 0.4);
            padding: 1.5rem 0; /* 🔥 lebih tinggi */
            transition: all 0.3s ease;
            z-index: 1030;
        }

        /* 🔥 NAVBAR SAAT SCROLL (MENGECIL) */
        .navbar.shrink {
            padding: 0.6rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: white !important;
            transition: 0.3s;
        }

        .navbar.shrink .navbar-brand {
            font-size: 1.3rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.95) !important;
            font-weight: 500;
            padding: 0.8rem 1.2rem;
            transition: all 0.3s ease;
            border-radius: 6px;
        }

        .navbar.shrink .nav-link {
            padding: 0.5rem 1rem;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .nav-link i {
            margin-right: 6px;
        }

        .navbar .nav-link.text-danger:hover {
            background-color: rgba(220, 53, 69, 0.2);
        }

        /* 🔥 FIX SPACE BIAR GA KETUTUP NAVBAR */
        .content {
            padding-top: 130px;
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

<!-- NAVBAR -->
<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="/home">
            <i class="fas fa-book-open me-2"></i>
            Perpustakaan Digital
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Spacer kiri (biar brand di kiri dan menu tengah di tengah) -->
            <div class="flex-grow-1"></div>

            <!-- MENU TENGAH (mx-auto) - TANPA ICON -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/home#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/home#favorit">Favorit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/home#cara">Cara Pinjam</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/buku">Minjam Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/home#testimoni">Testimoni</a>
                </li>
            </ul>

            <!-- Spacer antar menu tengah dan kanan -->
            <div class="flex-grow-1"></div>

            <!-- MENU KANAN - DENGAN ICON (tanpa ms-auto) -->
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/keranjang">
                        <i class="fas fa-bookmark me-1"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/profile">
                        <i class="fas fa-user-circle me-1"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <form id="logout-form" action="/logout" method="GET" style="display: none;">
                        @csrf
                    </form>
                    <a class="nav-link text-danger fw-semibold" href="#" onclick="confirmLogout(event)">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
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

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 🔥 AUTO SHRINK NAVBAR
    window.addEventListener("scroll", function () {
        let navbar = document.getElementById("mainNavbar");

        if (window.scrollY > 50) {
            navbar.classList.add("shrink");
        } else {
            navbar.classList.remove("shrink");
        }
    });

    // 🔥 AUTO SHRINK NAVBAR
    window.addEventListener("scroll", function () {
        let navbar = document.getElementById("mainNavbar");

        if (window.scrollY > 50) {
            navbar.classList.add("shrink");
        } else {
            navbar.classList.remove("shrink");
        }
    });

    // 🔥 SWEET ALERT LOGOUT
    function confirmLogout(event) {
        event.preventDefault();

        Swal.fire({
            title: '<span class="text-danger">Yakin ingin logout?</span>',
            text: 'Anda akan keluar dari sistem perpustakaan',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-sign-out-alt me-1"></i> Ya, Logout!',
            cancelButtonText: '<i class="fas fa-times me-1"></i> Batal',
            reverseButtons: true,
            backdrop: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading
                Swal.fire({
                    title: 'Sedang logout...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Redirect ke logout
                window.location.href = '/logout';
            }
        });
    }
</script>

</body>
</html>