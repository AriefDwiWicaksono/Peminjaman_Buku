@extends('layouts.user')

@section('content')

<title>Minjam Buku - Perpustakaan Digital</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-book text-success me-2"></i>Daftar Buku
            </h2>
            <p class="text-muted small mb-0">Pilih buku favorit Anda untuk dipinjam</p>
        </div>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Kategori -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <label class="form-label fw-semibold text-secondary mb-2">
                <i class="fas fa-tags me-1 text-success"></i>Filter Genre
            </label>
            <div class="d-flex flex-wrap gap-2">
                <a href="/buku" class="btn btn-success btn-sm rounded-pill px-3">
                    <i class="fas fa-book me-1"></i>Semua
                </a>
                @foreach($kategori as $k)
                    <a href="/buku/kategori/{{ $k->id }}"
                       class="btn btn-outline-success btn-sm rounded-pill px-3">
                        {{ $k->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Grid Buku -->
    <div class="row g-4">
        @foreach($buku as $b)
        @php
            $userLiked = $b->likes ? $b->likes->where('user_id', auth()->id())->count() > 0 : false;
        @endphp
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <!-- Foto dengan posisi relative untuk overlay -->
                <div class="position-relative">
                    @if($b->foto)
                        <img src="/cover/{{ $b->foto }}"
                            class="card-img-top rounded-top-4"
                            style="height: 200px; object-fit: cover; {{ $b->stok <= 0 ? 'opacity:0.5;' : '' }}">
                    @else
                        <div class="card-img-top rounded-top-4 bg-light d-flex align-items-center justify-content-center {{ $b->stok <= 0 ? 'opacity-50' : '' }}"
                            style="height: 200px;">
                            <i class="fas fa-book text-muted" style="font-size: 60px;"></i>
                        </div>
                    @endif

                    @if($b->stok <= 0)
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                <i class="fas fa-times-circle me-1"></i>STOK HABIS
                            </span>
                        </div>
                    @endif
                </div>

                <div class="card-body text-center">
                    <h5 class="fw-bold text-dark mb-1">
                        {{ $b->judul }}
                        @if($b->stok <= 0)
                            <span class="badge bg-danger bg-opacity-10 text-danger ms-1 small">Habis</span>
                        @endif
                    </h5>

                    <!-- 🔥 PERUBAHAN: Tampilkan multiple genre -->
                    <p class="text-muted small mb-1">
                        <i class="fas fa-tag text-success me-1"></i>
                        @foreach($b->kategoris as $kat)
                            <span class="badge bg-success bg-opacity-10 text-success me-1">{{ $kat->nama_kategori }}</span>
                        @endforeach
                    </p>

                    <p class="text-muted small mb-1 d-block" style="line-height: 1.3;">
                        {{ \Illuminate\Support\Str::limit($b->deskripsi ?? 'Tidak ada deskripsi', 50) }}
                    </p>

                    <p class="mb-3">
                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                            <i class="fas fa-database me-1"></i>Stok: {{ $b->stok }}
                        </span>
                    </p>

                    <!-- Like Feature - Dalam satu baris -->
                    <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                        <button class="likeBtn btn btn-sm rounded-pill px-3 {{ $userLiked ? 'btn-danger' : 'btn-outline-danger' }}"
                                data-id="{{ $b->id }}"
                                data-liked="{{ $userLiked ? 'true' : 'false' }}">
                            <i class="fas fa-heart me-1"></i>
                            <span class="like-text">{{ $userLiked ? 'Unlike' : 'Like' }}</span>
                        </button>
                        <span class="like-count fw-semibold text-danger" id="like-count-{{ $b->id }}">
                            {{ $b->likes ? $b->likes->count() : 0 }}
                        </span>
                        <span class="text-muted small">like</span>
                    </div>

                    <!-- Detail Button -->
                    <a href="/buku/detail/{{ $b->id }}" class="btn btn-success w-100 rounded-pill">
                        <i class="fas fa-info-circle me-1"></i> Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Jika tidak ada buku -->
    @if($buku->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-book-open fa-3x text-muted mb-3 d-block"></i>
            <p class="text-muted">Belum ada buku tersedia</p>
        </div>
    @endif

</div>

<!-- AJAX Like -->
<script>
$(document).ready(function() {
    $('.likeBtn').click(function () {
        let id = $(this).data('id');
        let btn = $(this);
        let isLiked = btn.data('liked') === true;
        let likeTextSpan = btn.find('.like-text');
        let likeCountSpan = $('#like-count-' + id);

        $.post('/like/' + id, {
            _token: '{{ csrf_token() }}'
        }, function (res) {
            // Update jumlah like
            likeCountSpan.text(res.count);

            // Toggle status like/unlike
            if (res.liked) {
                // Sudah like -> berubah jadi Unlike
                btn.removeClass('btn-outline-danger').addClass('btn-danger');
                likeTextSpan.text('Unlike');
                btn.data('liked', true);
            } else {
                // Belum like -> berubah jadi Like
                btn.removeClass('btn-danger').addClass('btn-outline-danger');
                likeTextSpan.text('Like');
                btn.data('liked', false);
            }

            // Animasi like
            btn.addClass('active');
            setTimeout(function() {
                btn.removeClass('active');
            }, 200);
        }).fail(function() {
            alert('Silakan login terlebih dahulu untuk like buku');
        });
    });
});
</script>

<style>
/* Hanya untuk animasi like - minimal */
.likeBtn.active {
    transform: scale(1.05);
    transition: transform 0.2s;
}

/* Memastikan angka dan tulisan like dalam satu baris */
.like-count, .text-muted.small {
    display: inline-block;
    vertical-align: middle;
}
</style>

@endsection