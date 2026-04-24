<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>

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
        }

        /* Navbar Landing */
        .navbar-landing {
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

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.5)),
                        url('{{ asset('images/bg.png') }}') center/cover no-repeat;
            color: white;
        }

        .footer {
            background-color: #146c43;
            color: #ddd;
            padding: 2rem 0;
            margin-top: 4rem;
        }

        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<!-- Navbar Landing (Tanpa Icon Keranjang/Profile, Ada Login/Register) -->
<nav class="navbar navbar-expand-lg navbar-landing fixed-top">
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
                    <a class="nav-link" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#buku">Buku Favorit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#cara">Cara Pinjam</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/buku">Minjam Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#testimoni">Testimoni</a>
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

<!-- Hero Section -->
<section id="home" class="hero-section" style="margin-top: 76px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold mb-3">
                    Selamat Datang di <br>
                    <span class="text-success">Perpustakaan Digital</span>
                </h1>
                <p class="lead mb-4 fs-5">
                    Temukan ribuan buku fisik berkualitas dan nikmati pengalaman membaca
                    yang lebih mudah kapan saja dan di mana saja.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#tentang" class="btn btn-outline-light btn-lg px-5 py-3">
                        Tentang Kami
                    </a>
                    <a href="/buku" class="btn btn-success btn-lg px-5 py-3 shadow">
                        <i class="fas fa-book me-2"></i> Jelajahi Buku
                    </a>
                </div>
                <div class="mt-5 d-flex gap-4 text-white-50 small">
                    <div><i class="fas fa-check-circle text-success me-2"></i> Ribuan Koleksi</div>
                    <div><i class="fas fa-check-circle text-success me-2"></i> Akses 24/7</div>
                    <div><i class="fas fa-check-circle text-success me-2"></i> Mudah & Cepat</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang -->
<section id="tentang" class="py-5 bg-light">
    <div class="container py-md-5">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-3 rounded-pill">
                <i class="fas fa-info-circle me-1"></i> Profil
            </span>
            <h2 class="fw-bold mb-3">Tentang <span class="text-success">Perpustakaan Digital</span></h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Kami menghadirkan pengalaman membaca yang lebih modern, fleksibel, dan mudah diakses oleh siapa saja, kapan saja.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center card-hover">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-book-open fs-2 text-success"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Koleksi Lengkap</h5>
                        <p class="text-muted small mb-0">Ribuan buku dari berbagai kategori tersedia dan siap kamu jelajahi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center card-hover">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-mobile-alt fs-2 text-success"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Akses Fleksibel</h5>
                        <p class="text-muted small mb-0">Nikmati membaca di mana saja melalui HP, tablet, atau laptop.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center card-hover">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-bolt fs-2 text-success"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Cepat & Praktis</h5>
                        <p class="text-muted small mb-0">Proses peminjaman super cepat tanpa ribet, hanya dalam hitungan detik.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row text-center mt-5 pt-4 g-4">
            <div class="col-4">
                <div class="border-end border-2 border-success border-opacity-25">
                    <h3 class="fw-bold text-success mb-0">5K+</h3>
                    <small class="text-muted">Koleksi Buku</small>
                </div>
            </div>
            <div class="col-4">
                <div class="border-end border-2 border-success border-opacity-25">
                    <h3 class="fw-bold text-success mb-0">2K+</h3>
                    <small class="text-muted">Anggota Aktif</small>
                </div>
            </div>
            <div class="col-4">
                <div>
                    <h3 class="fw-bold text-success mb-0">500+</h3>
                    <small class="text-muted">Peminjaman/Hari</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Buku Favorit -->
<section id="buku" class="py-5 bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="fas fa-fire text-danger me-2"></i>Buku Favorit & Rekomendasi</h2>
                <p class="text-muted small">Buku paling populer dan paling banyak disukai pengguna</p>
            </div>
            <a href="/buku" class="btn btn-outline-success rounded-pill px-4">Lihat Semua Buku <i class="fas fa-arrow-right ms-2"></i></a>
        </div>

        @if($bukuRekomendasi->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-book-open fa-4x text-muted mb-3 d-block"></i>
                <p class="text-muted">Belum ada data buku</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($bukuRekomendasi as $index => $b)
                    @php
                        $ranking = $index + 1;
                        if ($ranking === 1) {
                            $rankingBadge = '<span class="badge bg-warning text-dark rounded-pill me-1"><i class="fas fa-trophy me-1"></i>#1 Terpopuler</span>';
                        } elseif ($ranking === 2) {
                            $rankingBadge = '<span class="badge bg-secondary text-white rounded-pill me-1"><i class="fas fa-medal me-1"></i>#2 Populer</span>';
                        } elseif ($ranking === 3) {
                            $rankingBadge = '<span class="badge bg-info text-white rounded-pill me-1"><i class="fas fa-medal me-1"></i>#3 Populer</span>';
                        } else {
                            $rankingBadge = '';
                        }
                    @endphp
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden card-hover">
                            <div class="position-relative">
                                @if($b->foto)
                                    <img src="/cover/{{ $b->foto }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $b->judul }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-book text-muted" style="font-size: 60px;"></i>
                                    </div>
                                @endif
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                        <i class="fas fa-heart me-1"></i> {{ $b->likes_count }} Like
                                    </span>
                                </div>
                                @if($rankingBadge)
                                    <div class="position-absolute bottom-0 start-0 m-2">
                                        {!! $rankingBadge !!}
                                    </div>
                                @endif
                            </div>
                            <div class="card-body text-center p-3">
                                <h6 class="fw-bold mb-1 text-dark">{{ Str::limit($b->judul, 30) }}</h6>
                                <div class="mb-2">
                                    @foreach($b->kategoris as $kat)
                                        <span class="badge bg-success bg-opacity-10 text-success me-1 mb-1">
                                            <i class="fas fa-tag text-success me-1"></i>{{ $kat->nama_kategori }}
                                        </span>
                                    @endforeach
                                </div>
                                <p class="text-muted small mb-3"><i class="fas fa-database text-success me-1"></i>Stok: {{ $b->stok }}</p>
                                <a href="/buku/detail/{{ $b->id }}" class="btn btn-success btn-sm w-100 rounded-pill">
                                    <i class="fas fa-info-circle me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Cara Pinjam -->
<section id="cara" class="py-5 bg-white">
    <div class="container py-md-4">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-3 rounded-pill">
                <i class="fas fa-question-circle me-1"></i> Panduan
            </span>
            <h2 class="fw-bold text-dark mb-3">Cara Meminjam Buku</h2>
            <p class="text-muted mx-auto" style="max-width: 500px;">Ikuti langkah mudah berikut untuk meminjam buku di perpustakaan digital kami</p>
        </div>
        <div class="row text-center g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">1</span>
                        </div>
                        <h5 class="fw-semibold mb-2"><i class="fas fa-search text-success me-1"></i> Cari Buku</h5>
                        <p class="text-muted small mb-0">Pilih buku yang kamu inginkan di halaman Minjam Buku</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">2</span>
                        </div>
                        <h5 class="fw-semibold mb-2"><i class="fas fa-cart-plus text-success me-1"></i> Login/Register</h5>
                        <p class="text-muted small mb-0">Login atau daftar akun terlebih dahulu untuk meminjam</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">3</span>
                        </div>
                        <h5 class="fw-semibold mb-2"><i class="fas fa-check-circle text-success me-1"></i> Ajukan Pinjaman</h5>
                        <p class="text-muted small mb-0">Masuk ke keranjang lalu ajukan pinjaman Anda</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">4</span>
                        </div>
                        <h5 class="fw-semibold mb-2"><i class="fas fa-book-reader text-success me-1"></i> Baca & Kembalikan</h5>
                        <p class="text-muted small mb-0">Nikmati buku dan kembalikan tepat waktu</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5 pt-3">
            <div class="alert alert-success bg-success bg-opacity-10 border-0 d-inline-flex align-items-center gap-3 rounded-pill px-4 py-2 flex-wrap justify-content-center">
                <i class="fas fa-headset fs-5 text-success"></i>
                <span class="small text-success">Butuh bantuan? Hubungi Admin</span>
                <a href="https://wa.me/6285892494792" target="_blank" class="btn btn-success btn-sm rounded-pill px-3">
                    <i class="fab fa-whatsapp me-1"></i> 0858-9249-4792
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni (Tanpa Form Isi) -->
<section id="testimoni" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-3 rounded-pill">
                <i class="fas fa-comment-dots me-1"></i> Testimoni
            </span>
            <h2 class="fw-bold mb-3">Apa Kata Mereka?</h2>
            <p class="text-muted mx-auto" style="max-width: 500px;">Pendapat dan kesan pengguna tentang layanan Perpustakaan Digital</p>
        </div>

        @if($testimonials->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-comment-slash fa-4x mb-3 d-block"></i>
                <h5 class="fw-semibold">Belum ada testimoni</h5>
                <p class="small">Jadilah yang pertama memberikan testimoni setelah login</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($testimonials as $testi)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="{{ $testi->user->image ? asset('uploads/users/'.$testi->user->image) : 'https://ui-avatars.com/api/?name='.urlencode($testi->user->username).'&background=2D6A4F&color=fff' }}" class="rounded-circle shadow-sm" width="50" height="50" style="object-fit: cover;">
                                    <div>
                                        <h6 class="fw-bold mb-0">{{ $testi->user->username }}</h6>
                                        <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i>{{ $testi->created_at->format('d M Y') }}</small>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testi->rating)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-muted"></i>
                                        @endif
                                    @endfor
                                </div>
                                <p class="text-muted small mb-0">"{{ \Illuminate\Support\Str::limit($testi->message, 150) }}"</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="/login" class="btn btn-outline-success rounded-pill px-4">Login untuk memberi testimoni <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        @endif
    </div>
</section>

<!-- Footer -->
<footer class="footer text-center">
    <div class="container">
        <small>&copy; {{ date('Y') }} Perpustakaan Digital. Semua hak dilindungi.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>