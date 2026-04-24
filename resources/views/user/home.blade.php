@extends('layouts.user')

@section('title', 'Beranda - Perpustakaan Digital')

@section('content')

<!-- Hero Section - Versi Lebih Naik & Bersih -->
<section id="home" class="min-vh-100 d-flex align-items-start text-white position-relative" style="margin-top: -130px; padding-top: 130px;">

    <!-- Background Image -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background: linear-gradient(rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.48)),
                url('{{ asset('images/bg.png') }}') center/cover no-repeat; z-index: -1;">
    </div>

    <div class="container position-relative">
        <div class="row">
            <div class="col-lg-7 col-xl-6">
                <!-- Konten dinaikkan dengan margin-top -->
                <div class="mt-5 pt-5">
                    <h1 class="display-3 fw-bold mb-3">
                        Selamat Datang,
                        <span class="text-success">{{ auth()->user()->username ?? 'Sahabat' }}</span>!
                    </h1>

                    <p class="lead mb-5 fs-5" style="max-width: 520px; line-height: 1.45;">
                        Temukan ribuan buku fisik berkualitas dan nikmati pengalaman membaca
                        yang lebih mudah kapan saja dan di mana saja.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="#tentang"
                           class="btn btn-outline-light btn-lg px-5 py-3 fw-medium">
                            Tentang Kami
                        </a>
                        <a href="/buku"
                           class="btn btn-success btn-lg px-5 py-3 fw-medium shadow">
                            <i class="fas fa-book me-2"></i> Jelajahi Buku
                        </a>
                    </div>

                    <!-- Trust signals -->
                    <div class="mt-5 d-flex gap-4 text-white-50 small">
                        <div><i class="fas fa-check-circle text-success me-2"></i> Ribuan Koleksi</div>
                        <div><i class="fas fa-check-circle text-success me-2"></i> Akses 24/7</div>
                        <div><i class="fas fa-check-circle text-success me-2"></i> Mudah & Cepat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Perpustakaan Digital -->
<section id="tentang" class="py-5 bg-light">
    <div class="container py-md-5 py-4">

        <!-- Heading -->
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-3 rounded-pill">
                <i class="fas fa-info-circle me-1"></i> Profil
            </span>
            <h2 class="fw-bold mb-3">
                Tentang <span class="text-success">Perpustakaan Digital</span>
            </h2>
            <p class="text-muted mx-auto px-3" style="max-width: 600px;">
                Kami menghadirkan pengalaman membaca yang lebih modern, fleksibel,
                dan mudah diakses oleh siapa saja, kapan saja.
            </p>
        </div>

        <!-- Cards -->
        <div class="row g-4">

            <!-- Item 1 - Koleksi Lengkap -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-book-open fs-2 text-success"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Koleksi Lengkap</h5>
                        <p class="text-muted small mb-0">
                            Ribuan buku dari berbagai kategori tersedia dan siap kamu jelajahi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Item 2 - Akses Fleksibel -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-mobile-alt fs-2 text-success"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Akses Fleksibel</h5>
                        <p class="text-muted small mb-0">
                            Nikmati membaca di mana saja melalui HP, tablet, atau laptop.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Item 3 - Cepat & Praktis -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-bolt fs-2 text-success"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Cepat & Praktis</h5>
                        <p class="text-muted small mb-0">
                            Proses peminjaman super cepat tanpa ribet, hanya dalam hitungan detik.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Statistik Singkat -->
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

<!-- Buku Favorit / Rekomendasi -->
<section id="favorit" class="py-5 bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fas fa-fire text-danger me-2"></i>Buku Favorit & Rekomendasi
                </h2>
                <p class="text-muted small">Buku paling populer dan paling banyak disukai pengguna</p>
            </div>
            <a href="/buku" class="btn btn-outline-success rounded-pill px-4">
                Lihat Semua Buku <i class="fas fa-arrow-right ms-2"></i>
            </a>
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
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <div class="position-relative">
                            <!-- SESUDAH -->
                            @if($b->foto)
                                <img src="/cover/{{ $b->foto }}"
                                    class="card-img-top"
                                    style="height: 200px; object-fit: cover;"
                                    alt="{{ $b->judul }}">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                    style="height: 200px;">
                                    <i class="fas fa-book text-muted" style="font-size: 60px;"></i>
                                </div>
                            @endif

                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                        <i class="fas fa-heart me-1"></i> {{ $b->likes_count }} Like
                                    </span>
                                </div>

                                @if($b->stok <= 0)
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">
                                        <i class="fas fa-times-circle me-1"></i>Stok Habis
                                    </span>
                                </div>
                                @endif

                                @if($rankingBadge)
                                <div class="position-absolute bottom-0 start-0 m-2">
                                    {!! $rankingBadge !!}
                                </div>
                                @endif
                            </div>

                            <div class="card-body text-center p-3">
                                <h6 class="fw-bold mb-1 text-dark">{{ Str::limit($b->judul, 30) }}</h6>

                                <!-- 🔥 PERUBAHAN: Tampilkan multiple genre -->
                                <div class="mb-2">
                                    @foreach($b->kategoris as $kat)
                                        <span class="badge bg-success bg-opacity-10 text-success me-1 mb-1">
                                            <i class="fas fa-tag text-success me-1"></i>{{ $kat->nama_kategori }}
                                        </span>
                                    @endforeach
                                    @if($b->kategoris->isEmpty())
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                            <i class="fas fa-tag me-1"></i>-
                                        </span>
                                    @endif
                                </div>

                                <p class="text-muted small mb-3">
                                    <i class="fas fa-database text-success me-1"></i>Stok: {{ $b->stok }}
                                </p>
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

<script>
// Ambil data buku rekomendasi via AJAX
$(document).ready(function() {
    $.ajax({
        url: '/buku/rekomendasi',
        method: 'GET',
        success: function(bukuRekomendasi) {
            $('#rekomendasiLoading').hide();

            if (bukuRekomendasi.length === 0) {
                $('#rekomendasiContainer').html(`
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-book-open fa-4x text-muted mb-3 d-block"></i>
                        <p class="text-muted">Belum ada data buku</p>
                    </div>
                `).show();
                return;
            }

            let html = '';
            bukuRekomendasi.forEach((b, index) => {
                let ranking = index + 1;
                let rankingBadge = '';

                if (ranking === 1) {
                    rankingBadge = '<span class="badge bg-warning text-dark rounded-pill me-1"><i class="fas fa-trophy me-1"></i>#1 Terpopuler</span>';
                } else if (ranking === 2) {
                    rankingBadge = '<span class="badge bg-secondary text-white rounded-pill me-1"><i class="fas fa-medal me-1"></i>#2 Populer</span>';
                } else if (ranking === 3) {
                    rankingBadge = '<span class="badge bg-info text-white rounded-pill me-1"><i class="fas fa-medal me-1"></i>#3 Populer</span>';
                }

                html += `
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <div class="position-relative">
                                <img src="${b.foto ? '/cover/' + b.foto : 'https://via.placeholder.com/300x220?text=No+Cover'}"
                                     class="card-img-top"
                                     style="height: 200px; object-fit: cover;"
                                     alt="${b.judul}">

                                <!-- Badge Jumlah Like -->
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                        <i class="fas fa-heart me-1"></i> ${b.likes_count} Like
                                    </span>
                                </div>

                                <!-- Badge Stok Habis -->
                                ${b.stok <= 0 ? `
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">
                                        <i class="fas fa-times-circle me-1"></i>Stok Habis
                                    </span>
                                </div>
                                ` : ''}

                                <!-- Badge Ranking -->
                                <div class="position-absolute bottom-0 start-0 m-2">
                                    ${rankingBadge}
                                </div>
                            </div>

                            <div class="card-body text-center p-3">
                                <h6 class="fw-bold mb-1 text-dark">${b.judul.length > 30 ? b.judul.substring(0, 27) + '...' : b.judul}</h6>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-tag text-success me-1"></i>${b.kategori?.nama_kategori ?? '-'}
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-database text-success me-1"></i>Stok: ${b.stok}
                                </p>
                                <a href="/buku/detail/${b.id}" class="btn btn-success btn-sm w-100 rounded-pill">
                                    <i class="fas fa-info-circle me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });

            $('#rekomendasiContainer').html(html).show();
        },
        error: function() {
            $('#rekomendasiLoading').html(`
                <div class="text-center py-5 text-danger">
                    <i class="fas fa-exclamation-triangle fa-3x mb-3 d-block"></i>
                    <p>Gagal memuat data rekomendasi</p>
                </div>
            `);
        }
    });
});
</script>

<!-- Cara Pinjam -->
<section id="cara" class="py-5 bg-white">
    <div class="container py-md-4 py-3">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-3 rounded-pill">
                <i class="fas fa-question-circle me-1"></i> Panduan
            </span>
            <h2 class="fw-bold text-dark mb-3">Cara Meminjam Buku</h2>
            <p class="text-muted mx-auto" style="max-width: 500px;">Ikuti langkah mudah berikut untuk meminjam buku di perpustakaan digital kami</p>
        </div>

        <div class="row text-center g-4">
            <!-- Langkah 1 -->
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">1</span>
                        </div>
                        <h5 class="fw-semibold mb-2">
                            <i class="fas fa-search text-success me-1"></i> Cari Buku
                        </h5>
                        <p class="text-muted small mb-0">Pilih buku yang kamu inginkan di halaman Minjam Buku</p>
                    </div>
                </div>
            </div>

            <!-- Langkah 2 -->
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">2</span>
                        </div>
                        <h5 class="fw-semibold mb-2">
                            <i class="fas fa-cart-plus text-success me-1"></i> Tambah ke Keranjang
                        </h5>
                        <p class="text-muted small mb-0">Klik tombol "Pinjam" pada buku pilihan Anda</p>
                    </div>
                </div>
            </div>

            <!-- Langkah 3 -->
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">3</span>
                        </div>
                        <h5 class="fw-semibold mb-2">
                            <i class="fas fa-check-circle text-success me-1"></i> Konfirmasi Peminjaman
                        </h5>
                        <p class="text-muted small mb-0">Masuk ke keranjang lalu ajukan pinjaman Anda</p>
                    </div>
                </div>
            </div>

            <!-- Langkah 4 -->
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 70px; height: 70px;">
                            <span class="fw-bold text-success fs-1">4</span>
                        </div>
                        <h5 class="fw-semibold mb-2">
                            <i class="fas fa-book-reader text-success me-1"></i> Baca & Kembalikan
                        </h5>
                        <p class="text-muted small mb-0">Nikmati buku dan kembalikan tepat waktu</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Tambahan - Hubungi Admin -->
        <div class="text-center mt-5 pt-3">
            <div class="alert alert-success bg-success bg-opacity-10 border-0 d-inline-flex align-items-center gap-3 rounded-pill px-4 py-2 flex-wrap justify-content-center">
                <i class="fas fa-headset fs-5 text-success"></i>
                <span class="small text-success">Butuh bantuan? Hubungi Admin</span>
                <a href="https://wa.me/6285892494792?text=Halo%20Admin%20Perpustakaan%2C%20saya%20ingin%20bertanya%20tentang%20peminjaman%20buku"
                   target="_blank"
                   class="btn btn-success btn-sm rounded-pill px-3">
                    <i class="fab fa-whatsapp me-1"></i> 0858-9249-4792
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni -->
<section id="testimoni" class="py-5 bg-light">
    <div class="container py-5">

        <!-- Header -->
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-3 rounded-pill">
                <i class="fas fa-comment-dots me-1"></i> Testimoni
            </span>
            <h2 class="fw-bold mb-3">Apa Kata Mereka?</h2>
            <p class="text-muted mx-auto" style="max-width: 500px;">
                Pendapat dan kesan pengguna tentang layanan Perpustakaan Digital
            </p>
        </div>

        <!-- Alert dengan SweetAlert -->
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#198754',
                        timer: 3000,
                        showConfirmButton: true
                    });
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: '{{ session('error') }}',
                        confirmButtonColor: '#d33',
                        timer: 3000,
                        showConfirmButton: true
                    });
                });
            </script>
        @endif

        <!-- FORM TESTIMONI -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-success text-white text-center py-3 border-0">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-pen-alt me-2"></i>Tulis Testimoni
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="/testimoni" id="testimoniForm">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-star text-warning me-1"></i>Rating
                                </label>
                                <select name="rating" class="form-select rounded-pill" required>
                                    <option value="5">⭐⭐⭐⭐⭐ - Sangat Puas</option>
                                    <option value="4">⭐⭐⭐⭐ - Puas</option>
                                    <option value="3">⭐⭐⭐ - Baik</option>
                                    <option value="2">⭐⭐ - Kurang</option>
                                    <option value="1">⭐ - Sangat Kurang</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-comment me-1 text-success"></i>Pesan
                                </label>
                                <textarea name="message" class="form-control rounded-3" rows="4"
                                    placeholder="Tulis pengalaman kamu menggunakan layanan perpustakaan digital..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-semibold">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Testimoni
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Testimoni dengan Auto Sliding Marquee (Tanpa Duplikat) -->
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">
                    <i class="fas fa-users text-success me-2"></i>Semua Testimoni
                </h4>
                <span class="badge bg-success rounded-pill px-3 py-2">
                    <i class="fas fa-comment me-1"></i> {{ $testimonials->count() }} Testimoni
                </span>
            </div>

            @if($testimonials->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-comment-slash fa-4x mb-3 d-block"></i>
                    <h5 class="fw-semibold">Belum ada testimoni</h5>
                    <p class="small">Jadilah yang pertama memberikan testimoni</p>
                </div>
            @else
                <!-- Auto Sliding Marquee Testimonials (Tanpa Duplikat) -->
                <div class="marquee-container">
                    <div class="marquee-content">
                        @foreach($testimonials as $testi)
                            <div class="testimonial-card">
                                <div class="card border-0 shadow-sm rounded-4 h-100" style="width: 320px; min-width: 320px;">
                                    <div class="card-body p-4">
                                        <!-- USER INFO -->
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <img src="{{ $testi->user->image
                                                ? asset('uploads/users/'.$testi->user->image)
                                                : 'https://ui-avatars.com/api/?name='.urlencode($testi->user->username).'&background=2D6A4F&color=fff' }}"
                                                class="rounded-circle shadow-sm"
                                                width="50" height="50" style="object-fit: cover;">
                                            <div>
                                                <h6 class="fw-bold mb-0">{{ $testi->user->username }}</h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-alt me-1"></i>{{ $testi->created_at->format('d M Y') }}
                                                </small>
                                            </div>
                                        </div>

                                        <!-- RATING -->
                                        <div class="mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $testi->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </div>

                                        <!-- MESSAGE -->
                                        <p class="text-muted small mb-3" style="line-height: 1.5;">
                                            "{{ \Illuminate\Support\Str::limit($testi->message, 100) }}"
                                        </p>

                                        <!-- ACTION (HANYA USER SENDIRI) -->
                                        @if($testi->user_id == auth()->id())
                                            <div class="d-flex gap-2 mt-3 pt-2 border-top">
                                                <button class="btn btn-warning btn-sm rounded-pill px-3"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#edit{{ $testi->id }}">
                                                    <i class="fas fa-edit me-1"></i> Edit
                                                </button>
                                                <button class="btn btn-outline-danger btn-sm rounded-pill px-3 delete-testimoni"
                                                        data-id="{{ $testi->id }}">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </div>

                                            <!-- FORM EDIT -->
                                            <div class="collapse mt-3" id="edit{{ $testi->id }}">
                                                <div class="card border-0 bg-light rounded-3">
                                                    <div class="card-body p-3">
                                                        <form method="POST" action="/testimoni/{{ $testi->id }}" class="edit-form">
                                                            @csrf
                                                            @method('PUT')

                                                            <select name="rating" class="form-select form-select-sm mb-2 rounded-pill">
                                                                @for($i=5; $i>=1; $i--)
                                                                    <option value="{{ $i }}" {{ $testi->rating == $i ? 'selected' : '' }}>
                                                                        {{ str_repeat('⭐', $i) }}
                                                                    </option>
                                                                @endfor
                                                            </select>

                                                            <textarea name="message" class="form-control form-control-sm mb-2 rounded-3"
                                                                rows="2">{{ $testi->message }}</textarea>

                                                            <button class="btn btn-success btn-sm w-100 rounded-pill">
                                                                <i class="fas fa-save me-1"></i> Update
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Indikator bahwa ini adalah marquee -->
                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="fas fa-arrow-left me-1"></i> Scroll otomatis dari kanan ke kiri
                        <i class="fas fa-arrow-right ms-1"></i>
                    </small>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- CSS untuk Auto Sliding Marquee (Tanpa Duplikat) -->
<style>
    .marquee-container {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        position: relative;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
    }

    /* Custom scrollbar */
    .marquee-container::-webkit-scrollbar {
        height: 6px;
    }

    .marquee-container::-webkit-scrollbar-track {
        background: #e8f5e9;
        border-radius: 10px;
    }

    .marquee-container::-webkit-scrollbar-thumb {
        background: #2D6A4F;
        border-radius: 10px;
    }

    .marquee-content {
        display: flex;
        gap: 20px;
        width: fit-content;
        animation: scrollMarquee 30s linear infinite;
    }

    /* Hover pause */
    .marquee-container:hover .marquee-content {
        animation-play-state: paused;
    }

    .testimonial-card {
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
    }

    /* Animasi berjalan dari kanan ke kiri (seamless dengan duplikasi visual) */
    @keyframes scrollMarquee {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(calc(-100% - 20px));
        }
    }

    /* Animasi fade in untuk card */
    .testimonial-card {
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Hover effect card */
    .testimonial-card .card {
        transition: all 0.3s ease;
    }

    .testimonial-card .card:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    }

    /* Untuk memastikan kontainer bisa di-scroll manual juga */
    .marquee-container {
        cursor: grab;
    }

    .marquee-container:active {
        cursor: grabbing;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // SweetAlert untuk Delete Testimoni
    document.querySelectorAll('.delete-testimoni').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let id = this.dataset.id;

            Swal.fire({
                title: 'Hapus Testimoni?',
                text: 'Apakah anda yakin ingin menghapus testimoni ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
                cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/testimoni/' + id;
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });

    // SweetAlert untuk Form Submit
    document.getElementById('testimoniForm')?.addEventListener('submit', function(e) {
        let message = document.querySelector('textarea[name="message"]').value.trim();

        if (!message) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Pesan Kosong',
                text: 'Silakan tulis pesan testimoni Anda',
                confirmButtonColor: '#198754'
            });
        }
    });

    // Optional: Drag to scroll manual
    const container = document.querySelector('.marquee-container');
    if (container) {
        let isDown = false;
        let startX;
        let scrollLeft;

        container.addEventListener('mousedown', (e) => {
            isDown = true;
            container.style.cursor = 'grabbing';
            startX = e.pageX - container.offsetLeft;
            scrollLeft = container.scrollLeft;
        });

        container.addEventListener('mouseleave', () => {
            isDown = false;
            container.style.cursor = 'grab';
        });

        container.addEventListener('mouseup', () => {
            isDown = false;
            container.style.cursor = 'grab';
        });

        container.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - container.offsetLeft;
            const walk = (x - startX) * 2;
            container.scrollLeft = scrollLeft - walk;
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // SweetAlert untuk Delete Testimoni
    document.querySelectorAll('.delete-testimoni').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let id = this.dataset.id;

            Swal.fire({
                title: 'Hapus Testimoni?',
                text: 'Apakah anda yakin ingin menghapus testimoni ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
                cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buat form delete
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/testimoni/' + id;
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });

    // SweetAlert untuk Form Submit
    document.getElementById('testimoniForm')?.addEventListener('submit', function(e) {
        let rating = document.querySelector('select[name="rating"]').value;
        let message = document.querySelector('textarea[name="message"]').value.trim();

        if (!message) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Pesan Kosong',
                text: 'Silakan tulis pesan testimoni Anda',
                confirmButtonColor: '#198754'
            });
        }
    });

    // Horizontal Scroll dengan Tombol
    const scrollContainer = document.querySelector('.testimonial-scroll-wrapper');

    document.querySelectorAll('.scroll-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            let scrollAmount = this.classList.contains('scroll-left') ? -350 : 350;
            scrollContainer.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });
    });

    // Auto scroll horizontal dengan mouse wheel
    if (scrollContainer) {
        scrollContainer.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                scrollContainer.scrollLeft += e.deltaY;
            }
        });
    }
</script>

@endsection