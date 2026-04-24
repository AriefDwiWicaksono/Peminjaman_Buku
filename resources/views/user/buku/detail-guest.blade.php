@extends('layouts.guest')

@section('title', 'Detail Buku - Perpustakaan Digital')

@section('content')

<div class="container py-4">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" class="text-success text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="/buku" class="text-success text-decoration-none">Daftar Buku</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $buku->judul }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Kolom Foto -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="position-relative">
                    @if($buku->foto)
                        <img src="/cover/{{ $buku->foto }}" class="img-fluid w-100" style="height: 350px; object-fit: cover;" alt="{{ $buku->judul }}">
                    @else
                        <div class="img-fluid w-100 bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                            <i class="fas fa-book text-muted" style="font-size: 80px;"></i>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kolom Detail Buku -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-dark mb-3">{{ $buku->judul }}</h3>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="fas fa-tag text-success me-2"></i>Genre:</strong>
                                @foreach($buku->kategoris as $kat)
                                    <span class="badge bg-success bg-opacity-10 text-success me-1">{{ $kat->nama_kategori }}</span>
                                @endforeach
                            </p>
                            <p class="mb-2"><strong><i class="fas fa-store text-success me-2"></i>Etalase:</strong> {{ $buku->etalase->nama_rak ?? '-' }}</p>
                            <p class="mb-2"><strong><i class="fas fa-layer-group text-success me-2"></i>Baris:</strong> {{ $buku->etalase->baris ?? '-' }}</p>
                            <p class="mb-2"><strong><i class="fas fa-user-edit text-success me-2"></i>Penulis:</strong> {{ $buku->penulis }}</p>
                            <p class="mb-2"><strong><i class="fas fa-building text-success me-2"></i>Penerbit:</strong> {{ $buku->penerbit }}</p>
                            <p class="mb-2">
                                <strong><i class="fas fa-heart text-success me-2"></i>Like:</strong>
                                <span class="fw-bold text-danger">{{ $buku->likes->count() }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong><i class="fas fa-calendar text-success me-2"></i>Tahun:</strong> {{ $buku->tahun_terbit }}</p>
                            <p class="mb-2"><strong><i class="fas fa-barcode text-success me-2"></i>ISBN:</strong> {{ $buku->isbn ?? '-' }}</p>
                            <p class="mb-2"><strong><i class="fas fa-language text-success me-2"></i>Bahasa:</strong> {{ $buku->bahasa ?? '-' }}</p>
                            <p class="mb-2"><strong><i class="fas fa-flag text-success me-2"></i>Negara:</strong> {{ $buku->negara ?? '-' }}</p>
                            <p class="mb-2">
                                <strong><i class="fas fa-database text-success me-2"></i>Stok:</strong>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">{{ $buku->stok }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <strong><i class="fas fa-align-left text-success me-2"></i>Deskripsi:</strong>
                        <p class="text-muted mt-2">{{ $buku->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <!-- Pesan untuk guest -->
                    <div class="alert alert-info bg-info bg-opacity-10 border-0 rounded-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-lock fa-2x text-info"></i>
                            <div>
                                <strong class="text-info">Login untuk Like & Pinjam Buku</strong>
                                <p class="small mb-0 text-muted">Silakan login terlebih dahulu untuk menyukai atau meminjam buku ini</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="/login" class="btn btn-outline-danger rounded-pill px-4">
                            <i class="fas fa-heart me-1"></i> Login to Like
                        </a>
                        <a href="/login" class="btn btn-warning rounded-pill px-4">
                            <i class="fas fa-cart-plus me-1"></i> Login to Borrow
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Komentar Section (Guest) -->
    <div class="mt-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">
                    <i class="fas fa-comments text-success me-2"></i>Komentar
                </h4>
                <p class="text-muted small mt-1">Diskusikan tentang buku ini</p>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="text-center py-5">
                    <i class="fas fa-lock fa-3x text-muted mb-3 d-block"></i>
                    <h5 class="fw-semibold">Login untuk Melihat & Memberikan Komentar</h5>
                    <p class="text-muted small mb-4">Silakan login terlebih dahulu untuk melihat dan memberikan komentar</p>
                    <a href="/login" class="btn btn-success rounded-pill px-4">
                        <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection