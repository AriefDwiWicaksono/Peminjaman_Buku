@extends('layouts.guest')

@section('title', 'Daftar Buku - Perpustakaan Digital')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-book text-success me-2"></i>Koleksi Buku
            </h2>
            <p class="text-muted small mb-0">Temukan berbagai buku menarik di perpustakaan kami</p>
        </div>
    </div>

    <!-- Filter Kategori -->
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="/buku" class="btn btn-sm {{ request()->is('buku') ? 'btn-success' : 'btn-outline-success' }} rounded-pill">
                Semua
            </a>
            @foreach($kategori as $kat)
                <a href="/buku/kategori/{{ $kat->id }}"
                   class="btn btn-sm {{ request()->is('buku/kategori/'.$kat->id) ? 'btn-success' : 'btn-outline-success' }} rounded-pill">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Daftar Buku -->
    @if($buku->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-book-open fa-4x text-muted mb-3 d-block"></i>
            <p class="text-muted">Belum ada buku tersedia</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($buku as $item)
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="position-relative">
                            @if($item->foto)
                                <img src="/cover/{{ $item->foto }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $item->judul }}">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-book text-muted" style="font-size: 60px;"></i>
                                </div>
                            @endif
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                    <i class="fas fa-heart me-1"></i> {{ $item->likes_count }} Like
                                </span>
                            </div>
                        </div>
                        <div class="card-body text-center p-3">
                            <h6 class="fw-bold mb-1 text-dark">{{ Str::limit($item->judul, 30) }}</h6>
                            <div class="mb-2">
                                @foreach($item->kategoris as $kat)
                                    <span class="badge bg-success bg-opacity-10 text-success me-1 mb-1">
                                        <i class="fas fa-tag text-success me-1"></i>{{ $kat->nama_kategori }}
                                    </span>
                                @endforeach
                            </div>
                            <p class="text-muted small mb-3"><i class="fas fa-database text-success me-1"></i>Stok: {{ $item->stok }}</p>

                            <!-- Tombol untuk Guest -->
                            <a href="/buku/detail/{{ $item->id }}" class="btn btn-success btn-sm w-100 rounded-pill">
                                <i class="fas fa-info-circle me-1"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Pesan untuk guest -->
    <div class="text-center mt-5 p-4 bg-light rounded-4">
        <i class="fas fa-lock fa-2x text-muted mb-2"></i>
        <p class="text-muted mb-0">Ingin meminjam buku? <a href="/login" class="text-success fw-bold">Login</a> atau <a href="/register" class="text-success fw-bold">Register</a> terlebih dahulu</p>
    </div>
</div>
@endsection