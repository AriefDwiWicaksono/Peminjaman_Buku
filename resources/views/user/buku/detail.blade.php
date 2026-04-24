@extends('layouts.user')

@section('content')

<title>Detail Buku - Perpustakaan Digital</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-4">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/home" class="text-success text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="/buku" class="text-success text-decoration-none">Daftar Buku</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $buku->judul }}</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-book text-success me-2"></i>Detail Buku
            </h2>
            <p class="text-muted small mb-0">Informasi lengkap tentang buku yang Anda pilih</p>
        </div>
    </div>

    <!-- Main Content: Foto + Detail -->
    <div class="row g-4">
        <!-- Kolom Foto -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="position-relative">
                    @if($buku->foto)
                        <img src="/cover/{{ $buku->foto }}"
                             class="img-fluid w-100"
                             style="height: 350px; object-fit: cover; {{ $buku->stok <= 0 ? 'opacity:0.5;' : '' }}">
                    @else
                        <div class="img-fluid w-100 bg-light d-flex align-items-center justify-content-center {{ $buku->stok <= 0 ? 'opacity-50' : '' }}"
                            style="height: 350px;">
                        <i class="fas fa-book text-muted" style="font-size: 80px;"></i>
                    </div>
                    @endif

                    @if($buku->stok <= 0)
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                <i class="fas fa-times-circle me-1"></i>STOK HABIS
                            </span>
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
                                <span id="likeCount" class="fw-bold text-danger">
                                    {{ $buku->likes->count() }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="fas fa-calendar text-success me-2"></i>Tahun:</strong>
                                {{ $buku->tahun_terbit }}
                            </p>
                            <p class="mb-2">
                                <strong><i class="fas fa-barcode text-success me-2"></i>ISBN:</strong>
                                {{ $buku->isbn ?? '-' }}
                            </p>
                            <p class="mb-2">
                                <strong><i class="fas fa-language text-success me-2"></i>Bahasa:</strong>
                                {{ $buku->bahasa ?? '-' }}
                            </p>
                            <p class="mb-2">
                                <strong><i class="fas fa-flag text-success me-2"></i>Negara:</strong>
                                {{ $buku->negara ?? '-' }}
                            </p>
                            <p class="mb-2">
                                <strong><i class="fas fa-database text-success me-2"></i>Stok:</strong>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                    {{ $buku->stok }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <strong><i class="fas fa-align-left text-success me-2"></i>Deskripsi:</strong>
                        <p class="text-muted mt-2">{{ $buku->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <!-- ============ LIKE BUTTON ============ -->
                    @auth
                        @php
                            $userLiked = $buku->likes && $buku->likes->where('user_id', auth()->id())->count() > 0;
                        @endphp
                        <div class="mb-4">
                            <button id="likeBtn"
                                    data-id="{{ $buku->id }}"
                                    data-liked="{{ $userLiked ? 'true' : 'false' }}"
                                    class="btn {{ $userLiked ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill px-4">
                                <i class="fas fa-heart me-1"></i>
                                <span id="likeBtnText">{{ $userLiked ? 'Unlike' : 'Like Buku' }}</span>
                            </button>
                        </div>
                    @else
                        <div class="mb-4">
                            <a href="/login" class="btn btn-outline-danger rounded-pill px-4">
                                <i class="fas fa-heart me-1"></i> Login to Like ({{ $buku->likes->count() }})
                            </a>
                        </div>
                    @endauth

                    <!-- ============ KERANJANG BUTTON ============ -->
                    @auth
                        <div class="row g-3">
                            <div class="col-12">
                                @if($buku->stok <= 0)
                                    <button class="btn btn-secondary w-100 rounded-pill" disabled>
                                        <i class="fas fa-times-circle me-2"></i>Stok Habis
                                    </button>
                                @elseif($sudahDiKeranjang)
                                    <button class="btn btn-secondary w-100 rounded-pill" disabled>
                                        <i class="fas fa-check-circle me-2"></i>Sudah di Keranjang
                                    </button>
                                @else
                                    <a href="#" id="tambahKeranjangBtn"
                                       data-url="/keranjang/tambah/{{ $buku->id }}"
                                       data-judul="{{ $buku->judul }}"
                                       class="btn btn-warning w-100 rounded-pill">
                                        <i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang
                                    </a>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="row g-3">
                            <div class="col-12">
                                <a href="/login" class="btn btn-warning w-100 rounded-pill">
                                    <i class="fas fa-cart-plus me-2"></i> Login to Borrow
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- ============ KOMENTAR SECTION ============ -->
    <div class="mt-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">
                    <i class="fas fa-comments text-success me-2"></i>Komentar
                </h4>
                <p class="text-muted small mt-1">Diskusikan tentang buku ini</p>
            </div>
            <div class="card-body px-4 pb-4">

                @auth
                    <!-- List Komentar (Untuk User Login) -->
                    <div id="commentList">
                        @foreach($buku->comments as $c)
                            <div class="comment-box mb-4" id="comment-{{ $c->id }}">
                                <div class="d-flex gap-3 mb-2">
                                    @php
                                        $avatarC = $c->user->image
                                            ? asset('uploads/users/' . $c->user->image)
                                            : 'https://ui-avatars.com/api/?name=' . urlencode($c->user->username) . '&background=random&color=fff';
                                    @endphp
                                    <img class="rounded-circle" src="{{ $avatarC }}" width="40" height="40" style="object-fit: cover;">
                                    <div>
                                        <span class="fw-bold text-dark">{{ $c->user->username }}</span>
                                        <small class="text-muted d-block">{{ $c->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <div class="ms-5 ps-2">
                                    <p class="text-dark mb-2">{{ $c->komentar }}</p>
                                    <div class="d-flex gap-3 mb-3">
                                        <button class="btn-like-comment btn btn-sm btn-outline-danger rounded-pill px-3 {{ $c->likes->where('user_id', auth()->id())->count() ? 'liked active' : '' }}"
                                                data-id="{{ $c->id }}">
                                            <i class="fas fa-heart me-1"></i>
                                            <span class="like-count-{{ $c->id }}">{{ $c->likes->count() }}</span>
                                        </button>
                                        <button class="btn-reply btn btn-sm btn-outline-secondary rounded-pill px-3" data-id="{{ $c->id }}">
                                            <i class="fas fa-reply me-1"></i> Balas
                                        </button>
                                        @if($c->user_id == auth()->id())
                                            <button class="btn-delete btn btn-sm btn-outline-danger rounded-pill px-3" data-id="{{ $c->id }}">
                                                <i class="fas fa-trash me-1"></i> Hapus
                                            </button>
                                        @endif
                                    </div>
                                    <div class="reply-form d-none mt-3 ms-4" id="reply-form-{{ $c->id }}">
                                        <textarea class="form-control" placeholder="Tulis balasan..." id="reply-text-{{ $c->id }}" rows="2"></textarea>
                                        <button class="send-reply btn btn-success btn-sm mt-2" data-id="{{ $c->id }}">Kirim Balasan</button>
                                    </div>
                                    <div class="reply-list mt-3 ms-4" id="reply-list-{{ $c->id }}">
                                        @foreach($c->replies as $r)
                                            <div class="reply-box border-start border-3 border-success ps-3 mb-3" id="comment-{{ $r->id }}">
                                                <div class="d-flex gap-3 mb-2">
                                                    @php
                                                        $avatarR = $r->user->image
                                                            ? asset('uploads/users/' . $r->user->image)
                                                            : 'https://ui-avatars.com/api/?name=' . urlencode($r->user->username) . '&background=random&color=fff';
                                                    @endphp
                                                    <img class="rounded-circle" src="{{ $avatarR }}" width="32" height="32" style="object-fit: cover;">
                                                    <div>
                                                        <span class="fw-bold text-dark">{{ $r->user->username }}</span>
                                                        <small class="text-muted d-block">{{ $r->created_at->diffForHumans() }}</small>
                                                    </div>
                                                </div>
                                                <div class="ms-5">
                                                    <p class="text-dark small mb-2">{{ $r->komentar }}</p>
                                                    <div class="d-flex gap-3">
                                                        <button class="btn-like-comment btn btn-sm btn-outline-danger rounded-pill px-2 {{ $r->likes->where('user_id', auth()->id())->count() ? 'liked active' : '' }}"
                                                                data-id="{{ $r->id }}">
                                                            <i class="fas fa-heart me-1"></i>
                                                            <span class="like-count-{{ $r->id }}">{{ $r->likes->count() }}</span>
                                                        </button>
                                                        @if($r->user_id == auth()->id())
                                                            <button class="btn-delete btn btn-sm btn-outline-danger rounded-pill px-2" data-id="{{ $r->id }}">
                                                                <i class="fas fa-trash me-1"></i> Hapus
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Input Komentar Baru (Untuk User Login) -->
                    @php
                        $avatarMe = auth()->user()->image
                            ? asset('uploads/users/' . auth()->user()->image)
                            : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->username) . '&background=random&color=fff';
                    @endphp

                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex gap-3">
                            <img class="rounded-circle" src="{{ $avatarMe }}" width="44" height="44" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <textarea id="commentText" class="form-control" placeholder="Tulis komentar..." rows="2"></textarea>
                                <button id="sendComment" data-id="{{ $buku->id }}"
                                        class="btn btn-success mt-2 rounded-pill px-4">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Komentar
                                </button>
                            </div>
                        </div>
                    </div>

                @else
                    <!-- TAMPILAN UNTUK USER BELUM LOGIN -->
                    <div class="text-center py-5">
                        <i class="fas fa-lock fa-3x text-muted mb-3 d-block"></i>
                        <h5 class="fw-semibold">Login untuk Berkomentar</h5>
                        <p class="text-muted small mb-4">Silakan login terlebih dahulu untuk melihat dan memberikan komentar</p>
                        <a href="/login" class="btn btn-success rounded-pill px-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

<script>
const CSRF    = '{{ csrf_token() }}';
@auth
const AUTH_ID = {{ auth()->id() }};
const AUTH_AVATAR = '{{ $avatarMe ?? "" }}';
const AUTH_USERNAME = '{{ auth()->user()->username ?? "" }}';
@else
const AUTH_ID = null;
const AUTH_AVATAR = null;
const AUTH_USERNAME = null;
@endauth

// Tambah ke Keranjang dengan SweetAlert (Hanya jika user login)
@auth
$('#tambahKeranjangBtn').click(function(e) {
    e.preventDefault();

    let url = $(this).data('url');
    let judul = $(this).data('judul');
    let btn = $(this);

    Swal.fire({
        title: 'Tambah ke Keranjang?',
        html: `Apakah Anda yakin ingin menambahkan buku <strong>${judul}</strong> ke keranjang?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-cart-plus me-1"></i> Ya, Tambahkan!',
        cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang menambahkan ke keranjang',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        html: `Buku <strong>${judul}</strong> berhasil ditambahkan ke keranjang`,
                        confirmButtonColor: '#ffc107',
                        confirmButtonText: '<i class="fas fa-check me-1"></i> OK'
                    }).then(() => {
                        btn.removeClass('btn-warning').addClass('btn-secondary');
                        btn.html('<i class="fas fa-check-circle me-2"></i>Sudah di Keranjang');
                        btn.attr('disabled', true);
                        btn.off('click');
                    });
                },
                error: function(xhr) {
                    let errorMsg = 'Gagal menambahkan ke keranjang';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: errorMsg,
                        confirmButtonColor: '#ffc107'
                    });
                }
            });
        }
    });
});
@endauth

// Like Buku (Hanya jika user login)
@auth
$('#likeBtn').click(function () {
    let id = $(this).data('id');
    let btn = $(this);
    let btnText = $('#likeBtnText');

    $.post('/like/' + id, { _token: CSRF }, function (res) {
        $('#likeCount').text(res.count);

        if (res.liked) {
            btn.removeClass('btn-outline-danger').addClass('btn-danger');
            btnText.text('Unlike');
            btn.data('liked', true);
        } else {
            btn.removeClass('btn-danger').addClass('btn-outline-danger');
            btnText.text('Like Buku');
            btn.data('liked', false);
        }

        btn.addClass('active');
        setTimeout(function() {
            btn.removeClass('active');
        }, 200);
    });
});
@endauth

// Kirim Komentar (Hanya jika user login)
@auth
$('#sendComment').click(function () {
    let id   = $(this).data('id');
    let text = $('#commentText').val().trim();
    if (!text) return;

    $.post('/comment/' + id, { _token: CSRF, komentar: text }, function (res) {
        $('#commentList').prepend(buildComment(res));
        $('#commentText').val('');

        Swal.fire({
            icon: 'success',
            title: 'Komentar Terkirim!',
            text: 'Komentar Anda berhasil ditambahkan',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    });
});
@endauth

// Toggle Form Reply (Hanya jika user login)
@auth
$(document).on('click', '.btn-reply', function () {
    let id = $(this).data('id');
    $('#reply-form-' + id).toggleClass('d-none');
});

// Kirim Reply (Hanya jika user login)
$(document).on('click', '.send-reply', function () {
    let id   = $(this).data('id');
    let text = $('#reply-text-' + id).val().trim();
    if (!text) return;

    $.post('/comment/' + id + '/reply', { _token: CSRF, komentar: text }, function (res) {
        $('#reply-list-' + id).append(buildReply(res));
        $('#reply-text-' + id).val('');
        $('#reply-form-' + id).addClass('d-none');

        Swal.fire({
            icon: 'success',
            title: 'Balasan Terkirim!',
            text: 'Balasan Anda berhasil ditambahkan',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    });
});

// Like Komentar (Hanya jika user login)
$(document).on('click', '.btn-like-comment', function () {
    let id  = $(this).data('id');
    let btn = $(this);

    $.post('/comment/' + id + '/like', { _token: CSRF }, function (res) {
        $('.like-count-' + id).text(res.count);
        btn.toggleClass('liked active');
        if (btn.hasClass('active')) {
            btn.addClass('btn-danger').removeClass('btn-outline-danger');
        } else {
            btn.addClass('btn-outline-danger').removeClass('btn-danger');
        }
    });
});

// Hapus Komentar dengan Konfirmasi SweetAlert (Hanya jika user login)
$(document).on('click', '.btn-delete', function () {
    let id = $(this).data('id');
    let commentDiv = $('#comment-' + id);

    Swal.fire({
        title: 'Hapus Komentar?',
        text: 'Komentar yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
        cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/comment/' + id,
                method: 'DELETE',
                data: { _token: CSRF },
                success: function () {
                    commentDiv.fadeOut(300, function () {
                        $(this).remove();
                    });
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: 'Komentar berhasil dihapus',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Gagal menghapus komentar',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});
@endauth

// Helper Functions
function getAvatar(user) {
    return user.image
        ? `/uploads/users/${user.image}`
        : `https://ui-avatars.com/api/?name=${encodeURIComponent(user.username)}&background=random&color=fff`;
}

@auth
function buildComment(res) {
    let deleteBtn = (res.user.id == AUTH_ID)
        ? `<button class="btn-delete btn btn-sm btn-outline-danger rounded-pill px-2" data-id="${res.id}">
               <i class="fas fa-trash me-1"></i> Hapus
           </button>`
        : '';

    return `
    <div class="comment-box mb-4" id="comment-${res.id}">
        <div class="d-flex gap-3 mb-2">
            <img class="rounded-circle" src="${getAvatar(res.user)}" width="40" height="40" style="object-fit: cover;">
            <div>
                <span class="fw-bold text-dark">${escapeHtml(res.user.username)}</span>
                <small class="text-muted d-block">Baru saja</small>
            </div>
        </div>
        <div class="ms-5 ps-2">
            <p class="text-dark mb-2">${escapeHtml(res.komentar)}</p>
            <div class="d-flex gap-3 mb-3">
                <button class="btn-like-comment btn btn-sm btn-outline-danger rounded-pill px-3" data-id="${res.id}">
                    <i class="fas fa-heart me-1"></i>
                    <span class="like-count-${res.id}">0</span>
                </button>
                <button class="btn-reply btn btn-sm btn-outline-secondary rounded-pill px-3" data-id="${res.id}">
                    <i class="fas fa-reply me-1"></i> Balas
                </button>
                ${deleteBtn}
            </div>
            <div class="reply-form d-none mt-3 ms-4" id="reply-form-${res.id}">
                <textarea class="form-control" placeholder="Tulis balasan..." id="reply-text-${res.id}" rows="2"></textarea>
                <button class="send-reply btn btn-success btn-sm mt-2" data-id="${res.id}">Kirim Balasan</button>
            </div>
            <div class="reply-list mt-3 ms-4" id="reply-list-${res.id}"></div>
        </div>
    </div>`;
}

function buildReply(res) {
    let deleteBtn = (res.user.id == AUTH_ID)
        ? `<button class="btn-delete btn btn-sm btn-outline-danger rounded-pill px-2" data-id="${res.id}">
               <i class="fas fa-trash me-1"></i> Hapus
           </button>`
        : '';

    return `
    <div class="reply-box border-start border-3 border-success ps-3 mb-3" id="comment-${res.id}">
        <div class="d-flex gap-3 mb-2">
            <img class="rounded-circle" src="${getAvatar(res.user)}" width="32" height="32" style="object-fit: cover;">
            <div>
                <span class="fw-bold text-dark">${escapeHtml(res.user.username)}</span>
                <small class="text-muted d-block">Baru saja</small>
            </div>
        </div>
        <div class="ms-5">
            <p class="text-dark small mb-2">${escapeHtml(res.komentar)}</p>
            <div class="d-flex gap-3">
                <button class="btn-like-comment btn btn-sm btn-outline-danger rounded-pill px-2" data-id="${res.id}">
                    <i class="fas fa-heart me-1"></i>
                    <span class="like-count-${res.id}">0</span>
                </button>
                ${deleteBtn}
            </div>
        </div>
    </div>`;
}
@endauth

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    }).replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(c) {
        return c;
    });
}
</script>

<style>
#likeBtn.active {
    transform: scale(1.05);
    transition: transform 0.2s;
}
</style>

@endsection