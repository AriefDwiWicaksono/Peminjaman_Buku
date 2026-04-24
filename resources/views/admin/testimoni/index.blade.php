@extends('layouts.admin')

@section('content')

<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-comment-dots text-success me-2"></i>Data Testimoni User
            </h2>
            <p class="text-muted small mb-0">Kelola testimoni dari pengguna perpustakaan</p>
        </div>
        <div>
            <span class="badge bg-success rounded-pill px-3 py-2">
                <i class="fas fa-comment me-1"></i> Total: {{ $testimonials->count() }} Testimoni
            </span>
        </div>
    </div>

    <!-- Form Search -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/testimoni" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold text-secondary">
                        <i class="fas fa-search me-1 text-success"></i>Cari Testimoni
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-user text-success"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="Cari berdasarkan nama user atau isi pesan..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-search me-2"></i>Cari
                        </button>
                        <a href="/admin/testimoni" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-undo-alt me-2"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Testimoni -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 py-2 text-center" width="40">No</th>
                            <th class="border-0 py-2" width="200">User</th>
                            <th class="border-0 py-2" width="100">Rating</th>
                            <th class="border-0 py-2">Pesan</th>
                            <th class="border-0 py-2 text-center" width="120">Tanggal</th>
                            <th class="border-0 py-2 text-center" width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testimonials as $i => $t)
                        <tr>
                            <td class="small fw-semibold text-center py-2">{{ $i + 1 }}</td>

                            <!-- Kolom User -->
                            <td class="py-2">
                                <div class="d-flex align-items-center gap-2">
                                    @php
                                        // Ambil inisial dari username
                                        $username = $t->user->username;
                                        $inisial = '';
                                        $words = explode(' ', $username);
                                        if (count($words) >= 2) {
                                            // Jika ada 2 kata atau lebih, ambil huruf pertama dari 2 kata pertama
                                            $inisial = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                        } else {
                                            // Jika hanya 1 kata, ambil 2 huruf pertama
                                            $inisial = strtoupper(substr($username, 0, 2));
                                        }

                                        // Warna background random berdasarkan username (konsisten)
                                        $colors = ['primary', 'success', 'danger', 'warning', 'info', 'dark'];
                                        $colorIndex = abs(crc32($username) % count($colors));
                                        $bgColor = $colors[$colorIndex];
                                    @endphp

                                    @if($t->user->image)
                                        <img src="{{ asset('uploads/users/'.$t->user->image) }}"
                                             class="rounded-circle"
                                             width="28" height="28" style="object-fit: cover;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                             style="width: 28px; height: 28px; background-color: {{ $bgColor == 'warning' ? '#ffc107' : ($bgColor == 'info' ? '#0dcaf0' : ($bgColor == 'dark' ? '#212529' : '#198754')) }}; font-size: 12px;">
                                            {{ $inisial }}
                                        </div>
                                    @endif
                                    <div>
                                        <span class="fw-semibold small">{{ $t->user->username }}</span>
                                        <br>
                                        <small class="text-muted" style="font-size: 10px;">{{ $t->user->email }}</small>
                                    </div>
                                </div>
                              </td>

                            <!-- Kolom Rating -->
                            <td class="py-2">
                                <div class="d-flex gap-0">
                                    @for($j = 1; $j <= 5; $j++)
                                        @if($j <= $t->rating)
                                            <i class="fas fa-star text-warning fa-xs"></i>
                                        @else
                                            <i class="far fa-star text-muted fa-xs"></i>
                                        @endif
                                    @endfor
                                </div>
                                <small class="text-muted" style="font-size: 10px;">{{ $t->rating }}/5</small>
                              </td>

                            <!-- Kolom Pesan -->
                            <td class="py-2" style="max-width: 300px;">
                                <div class="text-muted small" style="font-size: 12px;">
                                    "{{ \Illuminate\Support\Str::limit($t->message, 50) }}"
                                </div>
                                @if(strlen($t->message) > 50)
                                    <button class="btn btn-link btn-sm text-success p-0 mt-1 view-detail"
                                            style="font-size: 11px;"
                                            data-id="{{ $t->id }}">
                                        <i class="fas fa-eye me-1"></i> Lihat Selengkapnya
                                    </button>
                                @endif
                              </td>

                            <!-- Kolom Tanggal -->
                            <td class="text-center py-2">
                                <div class="small" style="font-size: 11px;">
                                    <i class="fas fa-calendar-alt text-success me-1"></i>
                                    {{ $t->created_at->format('d-m-Y') }}
                                </div>
                              </td>

                            <!-- Kolom Aksi -->
                            <td class="text-center py-2">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button class="btn btn-outline-info btn-sm rounded-pill px-2 view-detail"
                                            style="font-size: 11px; padding: 4px 8px;"
                                            data-id="{{ $t->id }}">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm rounded-pill px-2 delete-testimoni"
                                            style="font-size: 11px; padding: 4px 8px;"
                                            data-id="{{ $t->id }}"
                                            data-name="{{ $t->user->username }}">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                </div>
                              </td>
                          </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-comment-slash fa-3x mb-3 d-block"></i>
                                    <p>Belum ada data testimoni</p>
                                    <small class="text-muted">Testimoni akan muncul di sini setelah ada pengguna yang memberikan testimoni</small>
                                  </td>
                              </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Testimoni -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header bg-success text-white border-0">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-comment-dots fs-5"></i>
                    <h5 class="modal-title fw-bold">Detail Testimoni</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <!-- Informasi User -->
                    <div class="col-md-5">
                        <div class="card border-0 bg-light rounded-3 h-100">
                            <div class="card-body p-4">
                                <div class="text-center mb-3">
                                    <div id="detailAvatarContainer" class="position-relative d-inline-block">
                                        <img id="detailImage"
                                             src="{{ asset('images/default-avatar.png') }}"
                                             class="rounded-circle mx-auto d-block"
                                             style="width: 80px; height: 80px; object-fit: cover; display: none;">
                                        <div id="detailInitial"
                                             class="rounded-circle mx-auto d-flex align-items-center justify-content-center text-white fw-bold"
                                             style="width: 80px; height: 80px; background-color: #198754; font-size: 32px; display: none;">
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <h5 class="fw-bold mb-1" id="detailName"></h5>
                                    <p class="text-muted small mb-3" id="detailEmail"></p>
                                    <hr>
                                    <div class="mt-2">
                                        <small class="text-muted d-block mb-1">
                                            <i class="fas fa-calendar-alt text-success me-1"></i> Diposting pada
                                        </small>
                                        <span class="fw-semibold" id="detailDate"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Isi Testimoni -->
                    <div class="col-md-7">
                        <div class="card border-0 bg-light rounded-3 h-100">
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-2">
                                        <i class="fas fa-star text-warning me-1"></i> Rating
                                    </small>
                                    <div id="detailRating" class="mb-2"></div>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-2">
                                        <i class="fas fa-comment text-success me-1"></i> Pesan
                                    </small>
                                    <div class="bg-white rounded-3 p-3" style="max-height: 200px; overflow-y: auto;">
                                        <p class="mb-0 text-dark" id="detailMessage"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 py-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Fungsi untuk mendapatkan inisial dari nama
    function getInitials(name) {
        if (!name) return '?';
        let words = name.trim().split(' ');
        if (words.length >= 2) {
            return (words[0].charAt(0) + words[1].charAt(0)).toUpperCase();
        } else {
            return name.substring(0, 2).toUpperCase();
        }
    }

    // Fungsi untuk mendapatkan warna background berdasarkan nama
    function getColorFromName(name) {
        let colors = [
            '#dc3545', // red
            '#198754', // green
            '#0dcaf0', // blue
            '#ffc107', // yellow
            '#6f42c1', // purple
            '#fd7e14', // orange
            '#20c997', // teal
            '#d63384'  // pink
        ];
        let hash = 0;
        for (let i = 0; i < name.length; i++) {
            hash = name.charCodeAt(i) + ((hash << 5) - hash);
        }
        let index = Math.abs(hash % colors.length);
        return colors[index];
    }

    // SweetAlert untuk Delete Testimoni
    document.querySelectorAll('.delete-testimoni').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let id = this.dataset.id;
            let name = this.dataset.name;

            Swal.fire({
                title: 'Hapus Testimoni?',
                html: `Apakah anda yakin ingin menghapus testimoni dari <strong>${name}</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
                cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/admin/testimoni/delete/' + id, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#198754',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message || 'Terjadi kesalahan saat menghapus testimoni',
                                confirmButtonColor: '#d33'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan pada server',
                            confirmButtonColor: '#d33'
                        });
                    });
                }
            });
        });
    });

    // Modal Detail Testimoni - Menggunakan AJAX
    document.querySelectorAll('.view-detail').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            let testimoniId = this.dataset.id;

            // Tampilkan loading
            Swal.fire({
                title: 'Loading...',
                text: 'Mengambil data testimoni',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Fetch data dari server
            fetch(`/admin/testimoni/${testimoniId}/detail`)
                .then(response => response.json())
                .then(data => {
                    Swal.close();

                    // Set nama user
                    document.getElementById('detailName').innerHTML = data.user.username;

                    // Set email
                    document.getElementById('detailEmail').innerHTML = data.user.email;

                    // Set tanggal
                    document.getElementById('detailDate').innerHTML = data.created_at;

                    // Set foto profile atau inisial
                    let imgElement = document.getElementById('detailImage');
                    let initialElement = document.getElementById('detailInitial');

                    if (data.user.image && data.user.image !== '') {
                        let imagePath = "{{ asset('uploads/users') }}/" + data.user.image;
                        imgElement.src = imagePath;
                        imgElement.style.display = 'block';
                        initialElement.style.display = 'none';
                        imgElement.onerror = function() {
                            // Jika gambar gagal dimuat, tampilkan inisial
                            imgElement.style.display = 'none';
                            let initials = getInitials(data.user.username);
                            initialElement.innerHTML = initials;
                            initialElement.style.backgroundColor = getColorFromName(data.user.username);
                            initialElement.style.display = 'flex';
                        };
                    } else {
                        // Tampilkan inisial
                        imgElement.style.display = 'none';
                        let initials = getInitials(data.user.username);
                        initialElement.innerHTML = initials;
                        initialElement.style.backgroundColor = getColorFromName(data.user.username);
                        initialElement.style.display = 'flex';
                    }

                    // Set rating bintang
                    let rating = parseInt(data.rating);
                    let ratingHtml = '';
                    for (let i = 1; i <= 5; i++) {
                        if (i <= rating) {
                            ratingHtml += '<i class="fas fa-star text-warning fs-5"></i> ';
                        } else {
                            ratingHtml += '<i class="far fa-star text-muted fs-5"></i> ';
                        }
                    }
                    ratingHtml += `<span class="badge bg-success bg-opacity-10 text-success ms-2">${rating}/5</span>`;
                    document.getElementById('detailRating').innerHTML = ratingHtml;

                    // Set pesan
                    document.getElementById('detailMessage').innerHTML = data.message;

                    // Tampilkan modal
                    let modal = new bootstrap.Modal(document.getElementById('detailModal'));
                    modal.show();
                })
                .catch(error => {
                    Swal.close();
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Gagal memuat detail testimoni',
                        confirmButtonColor: '#d33'
                    });
                });
        });
    });

    // SweetAlert untuk notifikasi success dari session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#198754',
            timer: 3000,
            showConfirmButton: true
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33',
            timer: 3000,
            showConfirmButton: true
        });
    @endif
</script>

@endsection