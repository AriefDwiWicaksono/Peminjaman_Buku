@extends('layouts.user')

@section('content')

<div class="container py-4">

    <!-- Header Profil ala TikTok -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="bg-success bg-gradient" style="height: 100px;"></div>

        <div class="text-center" style="margin-top: -50px;">
            @php
                $username = auth()->user()->username;
                $inisial = '';
                $words = explode(' ', $username);
                if (count($words) >= 2) {
                    $inisial = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                } else {
                    $inisial = strtoupper(substr($username, 0, 2));
                }

                $colors = ['primary', 'success', 'danger', 'warning', 'info', 'dark'];
                $colorIndex = abs(crc32($username) % count($colors));
                $bgColor = $colors[$colorIndex];

                $bgHex = '#198754';
                if ($bgColor == 'primary') $bgHex = '#0d6efd';
                if ($bgColor == 'danger') $bgHex = '#dc3545';
                if ($bgColor == 'warning') $bgHex = '#ffc107';
                if ($bgColor == 'info') $bgHex = '#0dcaf0';
                if ($bgColor == 'dark') $bgHex = '#212529';
            @endphp

            @if(auth()->user()->image)
                <img src="{{ asset('uploads/users/'.auth()->user()->image) }}"
                     class="rounded-circle shadow-lg border border-3 border-white"
                     style="width: 100px; height: 100px; object-fit: cover;">
            @else
                <div class="rounded-circle shadow-lg d-flex align-items-center justify-content-center mx-auto border border-3 border-white text-white fw-bold"
                     style="width: 100px; height: 100px; background-color: {{ $bgHex }}; font-size: 40px;">
                    {{ $inisial }}
                </div>
            @endif
        </div>

        <div class="card-body text-center pt-3 pb-4">
            <h3 class="fw-bold mb-1">{{ auth()->user()->username }}</h3>
            <p class="text-muted mb-2">{{ auth()->user()->email }}</p>
            <p class="mb-3"><i class="fas fa-phone text-success me-2"></i>{{ auth()->user()->no_tlpn ?? 'Belum diisi' }}</p>

            <div class="row g-0 py-3 border-top border-bottom mx-3">
                <div class="col-4">
                    <div class="fw-bold fs-4 text-dark">{{ $bukuDisukai->count() }}</div>
                    <small class="text-muted">Disukai</small>
                </div>
                <div class="col-4">
                    <div class="fw-bold fs-4 text-dark">{{ $peminjaman->count() }}</div>
                    <small class="text-muted">Dipinjam</small>
                </div>
                <div class="col-4">
                    <div class="fw-bold fs-4 text-dark">{{ $pengembalian->count() }}</div>
                    <small class="text-muted">Dikembalikan</small>
                </div>
            </div>

            <button class="btn btn-outline-success rounded-pill px-4 mt-3" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="fas fa-edit me-2"></i>Edit Profil
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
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

    <!-- Tab Navigation -->
    <div class="d-flex justify-content-center gap-2 mb-4 flex-wrap">
        <button class="tab-btn btn btn-success rounded-pill px-4 active" data-tab="liked">
            <i class="fas fa-heart me-2"></i>Disukai
        </button>
        <button class="tab-btn btn btn-outline-success rounded-pill px-4" data-tab="borrowed">
            <i class="fas fa-hand-holding-heart me-2"></i>Peminjaman
        </button>
        <button class="tab-btn btn btn-outline-success rounded-pill px-4" data-tab="returned">
            <i class="fas fa-undo-alt me-2"></i>Pengembalian
        </button>
    </div>

    <!-- Tab Content -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <!-- Buku Disukai Tab -->
            <div id="tab-liked" class="tab-pane active">
                @if($bukuDisukai->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-heart-broken fa-4x mb-3 d-block"></i>
                        <h5 class="fw-semibold">Belum ada buku yang disukai</h5>
                        <p class="small">Mulai sukai buku favorit Anda</p>
                        <a href="/buku" class="btn btn-success rounded-pill px-4 mt-2">
                            <i class="fas fa-book me-2"></i>Jelajahi Buku
                        </a>
                    </div>
                @else
                    <div id="bukuDisukaiList" class="row g-3">
                        @foreach($bukuDisukai as $like)
                            <div id="card-buku-{{ $like->buku->id }}" class="col-md-3 col-sm-4 col-6">
                                <div class="card border-0 shadow-sm rounded-3 h-100">
                                    <a href="/buku/detail/{{ $like->buku->id }}">
                                        @if($like->buku->foto)
                                            <img src="/cover/{{ $like->buku->foto }}"
                                                 class="card-img-top rounded-top-3"
                                                 style="height: 160px; object-fit: cover;">
                                        @else
                                            <div class="card-img-top rounded-top-3 bg-light d-flex align-items-center justify-content-center"
                                                 style="height: 160px;">
                                                <i class="fas fa-book text-muted" style="font-size: 50px;"></i>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="card-body text-center p-2">
                                        <h6 class="fw-bold mb-1 text-dark small">{{ \Illuminate\Support\Str::limit($like->buku->judul, 30) }}</h6>

                                        <p class="text-muted small mb-2">
                                            @foreach($like->buku->kategoris as $kat)
                                                <span class="badge bg-success bg-opacity-10 text-success me-1">{{ $kat->nama_kategori }}</span>
                                            @endforeach
                                        </p>

                                        <p class="text-secondary small mb-2">
                                            {{ \Illuminate\Support\Str::limit($like->buku->deskripsi, 60) }}
                                        </p>

                                        <a href="/buku/detail/{{ $like->buku->id }}"
                                           class="btn btn-outline-info btn-sm rounded-pill px-3 w-100 mb-2">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </a>

                                        <button onclick="unlikeBuku({{ $like->buku->id }}, this)"
                                                class="btn btn-outline-danger btn-sm rounded-pill px-3 w-100">
                                            <i class="fas fa-heart-broken me-1"></i>Unlike
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Peminjaman Tab -->
            <div id="tab-borrowed" class="tab-pane" style="display: none;">
                @if($peminjaman->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-book-open fa-4x mb-3 d-block"></i>
                        <h5 class="fw-semibold">Belum ada peminjaman</h5>
                        <p class="small">Mulai pinjam buku dari perpustakaan</p>
                        <a href="/buku" class="btn btn-success rounded-pill px-4 mt-2">
                            <i class="fas fa-book me-2"></i>Pinjam Buku
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-3">Kode</th>
                                    <th class="border-0 py-3">Tanggal Pinjam</th>
                                    <th class="border-0 py-3">Tanggal Kembali</th>
                                    <th class="border-0 py-3">Status</th>
                                    <th class="border-0 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman as $p)
                                @php
                                    $today      = \Carbon\Carbon::today();
                                    $tglKembali = \Carbon\Carbon::parse($p->tanggal_kembali);

                                    $status = match($p->status) {
                                        'menunggu'  => 'menunggu',
                                        'dipinjam'  => 'dipinjam',
                                        'approve'   => 'dipinjam',
                                        'disetujui' => 'dipinjam',
                                        'selesai'   => 'selesai',
                                        default     => 'dipinjam'
                                    };

                                    $terlambat      = ($status === 'dipinjam' && $today->gt($tglKembali));
                                    $hariTerlambat  = $terlambat ? $today->diffInDays($tglKembali) : 0;

                                    $warna = match(true) {
                                        $terlambat             => 'danger',
                                        $status === 'menunggu' => 'warning',
                                        $status === 'dipinjam' => 'primary',
                                        $status === 'selesai'  => 'success',
                                        default                => 'secondary'
                                    };

                                    $label = match(true) {
                                        $terlambat             => 'Terlambat',
                                        $status === 'menunggu' => 'Menunggu',
                                        $status === 'dipinjam' => 'Dipinjam',
                                        $status === 'selesai'  => 'Selesai',
                                        default                => 'Dipinjam'
                                    };

                                    $icon = match(true) {
                                        $terlambat             => 'fa-exclamation-circle',
                                        $status === 'menunggu' => 'fa-clock',
                                        $status === 'dipinjam' => 'fa-book',
                                        $status === 'selesai'  => 'fa-check-circle',
                                        default                => 'fa-book'
                                    };
                                @endphp
                                <tr>
                                    <td class="fw-semibold small">{{ $p->kode_peminjaman }}</td>
                                    <td class="small">{{ $p->tanggal_pinjam }}</td>
                                    <td class="small">{{ $p->tanggal_kembali }}</td>
                                    <td>
                                        <span class="badge bg-{{ $warna }} bg-opacity-10 text-{{ $warna }} px-3 py-2">
                                            <i class="fas {{ $icon }} me-1"></i>{{ $label }}
                                        </span>
                                        <br>
                                        @if($terlambat)
                                            <small class="text-danger fw-semibold">
                                                <i class="fas fa-calendar-times me-1"></i>{{ $hariTerlambat }} hari terlambat
                                            </small>
                                        @elseif($status === 'menunggu')
                                            <small class="text-warning">Menunggu persetujuan</small>
                                        @elseif($status === 'dipinjam')
                                            <small class="text-primary">
                                                Jatuh tempo tanggal {{ $tglKembali->isoFormat('D MMMM Y') }}
                                            </small>
                                        @elseif($status === 'selesai')
                                            <small class="text-success">Sudah dikembalikan</small>
                                        @endif
                                    </td>
                                    <td>
                                        <button onclick='showDetail(@json($p->detail))'
                                                class="btn btn-outline-info btn-sm rounded-pill px-3">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Pengembalian Tab (Hanya Cash) -->
            <div id="tab-returned" class="tab-pane" style="display: none;">
                @if($pengembalian->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-receipt fa-4x mb-3 d-block"></i>
                        <h5 class="fw-semibold">Belum ada pengembalian</h5>
                        <p class="small">Riwayat pengembalian akan muncul di sini</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-3">Kode</th>
                                    <th class="border-0 py-3">Pinjam</th>
                                    <th class="border-0 py-3">Jatuh Tempo</th>
                                    <th class="border-0 py-3">Kembali</th>
                                    <th class="border-0 py-3">Denda</th>
                                    <th class="border-0 py-3">Rincian Denda</th>
                                    <th class="border-0 py-3">Status</th>
                                    <th class="border-0 py-3 text-center" width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pengembalian as $k)
                                @php
                                    $totalDenda  = $k->total_denda;
                                    $detailDenda = $k->detail;
                                    $dendaRusak  = 0;
                                    $dendaHilang = 0;

                                    foreach($detailDenda as $dd) {
                                        if ($dd->kondisi == 'rusak')  $dendaRusak  += $dd->denda;
                                        if ($dd->kondisi == 'hilang') $dendaHilang += $dd->denda;
                                    }

                                    $dendaKondisi = $dendaRusak + $dendaHilang;
                                    $dendaTelat   = $totalDenda - $dendaKondisi;
                                @endphp
                                <tr>
                                    <td class="fw-semibold small">{{ $k->peminjaman->kode_peminjaman }}</td>
                                    <td class="small">{{ $k->peminjaman->tanggal_pinjam }}</td>
                                    <td class="small">{{ $k->peminjaman->tanggal_kembali }}</td>
                                    <td class="small">{{ $k->tanggal_kembali_real ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $k->total_denda > 0 ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' }} px-3 py-2">
                                            <i class="fas {{ $k->total_denda > 0 ? 'fa-exclamation-triangle' : 'fa-check-circle' }} me-1"></i>
                                            Rp {{ number_format($k->total_denda, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            @if($dendaTelat > 0)
                                                <span class="d-block text-warning">
                                                    <i class="fas fa-clock me-1"></i> Telat: Rp {{ number_format($dendaTelat, 0, ',', '.') }}
                                                </span>
                                            @endif
                                            @if($dendaRusak > 0)
                                                <span class="d-block text-danger">
                                                    <i class="fas fa-book me-1"></i> Rusak: Rp {{ number_format($dendaRusak, 0, ',', '.') }}
                                                </span>
                                            @endif
                                            @if($dendaHilang > 0)
                                                <span class="d-block text-danger">
                                                    <i class="fas fa-times-circle me-1"></i> Hilang: Rp {{ number_format($dendaHilang, 0, ',', '.') }}
                                                </span>
                                            @endif
                                            @if($totalDenda == 0)
                                                <span class="d-block text-success">
                                                    <i class="fas fa-check-circle me-1"></i> Tidak ada denda
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($k->payment_status == 'paid')
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i> LUNAS
                                            </span>
                                        @elseif($k->payment_status == 'pending' && $k->total_denda > 0)
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                                <i class="fas fa-clock me-1"></i> BELUM BAYAR
                                            </span>
                                            <br>
                                            <small class="text-muted mt-1 d-block">
                                                <i class="fas fa-money-bill-wave me-1"></i>Bayar cash ke petugas
                                            </small>
                                        @elseif($k->payment_status == 'failed')
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                                                <i class="fas fa-times-circle me-1"></i> GAGAL
                                            </span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                                <i class="fas fa-minus-circle me-1"></i> -
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button onclick='showReturnDetail({{ $k->id }})'
                                                class="btn btn-outline-info btn-sm rounded-pill px-3"
                                                title="Lihat Detail Buku">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

<!-- Modal Edit Profile -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Profile</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/profile/update" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-3">
                        @if(auth()->user()->image)
                            <img src="{{ asset('uploads/users/'.auth()->user()->image) }}"
                                 class="rounded-circle shadow-sm mb-2"
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2 text-white fw-bold"
                                 style="width: 80px; height: 80px; background-color: {{ $bgHex }}; font-size: 32px;">
                                {{ $inisial }}
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control mt-2" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ auth()->user()->username }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No Telp</label>
                        <input type="text" name="no_tlpn" class="form-control" value="{{ auth()->user()->no_tlpn }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Peminjaman -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header bg-success text-white border-0 py-3">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-hand-holding-heart me-2"></i>Detail Peminjaman
                    </h5>
                    <small class="opacity-75" id="detailSubtitle">0 buku dipinjam</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                <div id="listBuku" class="d-flex flex-column gap-3"></div>
            </div>
            <div class="modal-footer border-0 py-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pengembalian -->
<div class="modal fade" id="returnDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header bg-info text-white border-0 py-3">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-undo-alt me-2"></i>Detail Pengembalian Buku
                    </h5>
                    <small class="opacity-75" id="returnSubtitle">0 buku dikembalikan</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                <div id="returnListBuku" class="d-flex flex-column gap-3"></div>
            </div>
            <div class="modal-footer border-0 py-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ─── TAB NAVIGATION ───────────────────────────────────────────────────────────
$(document).ready(function() {
    $('.tab-btn').click(function() {
        let tab = $(this).data('tab');
        $('.tab-btn').removeClass('btn-success active').addClass('btn-outline-success');
        $(this).removeClass('btn-outline-success').addClass('btn-success active');
        $('.tab-pane').hide();
        $('#tab-' + tab).fadeIn(200);
    });
});

// ─── MODAL DETAIL PEMINJAMAN ──────────────────────────────────────────────────
function showDetail(details) {
    if (!details || details.length === 0) {
        Swal.fire({ icon: 'info', title: 'Tidak ada data', text: 'Detail peminjaman tidak ditemukan', timer: 2000, showConfirmButton: false });
        return;
    }

    document.getElementById('detailSubtitle').textContent = `${details.length} buku dipinjam`;

    let html = '';
    details.forEach((d, index) => {
        const buku = d.buku || {};

        const coverHtml = buku.foto
            ? `<img src="/cover/${buku.foto}" class="img-fluid rounded-2 shadow-sm" style="width: 100%; max-height: 130px; object-fit: cover; border: 2px solid #e8f5e9;">`
            : `<div class="rounded-2 bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 100%; height: 130px; border: 2px solid #e8f5e9;"><i class="fas fa-book text-muted" style="font-size: 40px;"></i></div>`;

        let genreHtml = (buku.kategoris && buku.kategoris.length > 0)
            ? buku.kategoris.map(k => k.nama_kategori).join(', ')
            : '-';

        html += `
            <div class="card border-0 shadow-sm rounded-3 mb-3 overflow-hidden">
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-3 col-3 text-center">
                            ${coverHtml}
                        </div>
                        <div class="col-md-9 col-9">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill" style="font-size: 12px;">
                                    <i class="fas fa-book me-1"></i>Buku ${index + 1}
                                </span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill" style="font-size: 12px;">
                                    <i class="fas fa-barcode me-1"></i>${buku.isbn || '-'}
                                </span>
                            </div>
                            <h6 class="fw-bold text-dark mb-2" style="font-size: 15px;">
                                <i class="fas fa-book-open text-success me-1"></i>${buku.judul || '-'}
                            </h6>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-start">
                                        <small class="text-muted" style="width: 65px; font-size: 11px;">Genre</small>
                                        <span class="fw-semibold" style="font-size: 12px;">: ${genreHtml}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-center">
                                        <small class="text-muted" style="width: 65px; font-size: 11px;">Penulis</small>
                                        <span class="fw-semibold" style="font-size: 12px;">: ${buku.penulis || '-'}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-center">
                                        <small class="text-muted" style="width: 65px; font-size: 11px;">Penerbit</small>
                                        <span class="fw-semibold" style="font-size: 12px;">: ${buku.penerbit || '-'}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="d-flex align-items-center">
                                        <small class="text-muted" style="width: 65px; font-size: 11px;">Tahun</small>
                                        <span class="fw-semibold" style="font-size: 12px;">: ${buku.tahun_terbit || '-'}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="bg-light rounded-2 p-2 text-center">
                                        <small class="text-success fw-semibold d-block" style="font-size: 10px;">📍 LOKASI RAK</small>
                                        <span class="fw-bold" style="font-size: 12px;">${buku.etalase?.nama_rak || '-'} (Baris ${buku.etalase?.baris || '-'})</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    document.getElementById('listBuku').innerHTML = html;
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

// ─── MODAL DETAIL PENGEMBALIAN ────────────────────────────────────────────────
function showReturnDetail(pengembalianId) {
    if (!pengembalianId) {
        Swal.fire({ icon: 'error', title: 'Error!', text: 'ID pengembalian tidak valid', timer: 2000, showConfirmButton: false });
        return;
    }

    Swal.fire({ title: 'Memuat data...', text: 'Harap tunggu sebentar', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

    $.ajax({
        url: '/api/pengembalian/detail/' + pengembalianId,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            Swal.close();

            if (!response.success) {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: response.message || 'Gagal memuat detail pengembalian', timer: 2000, showConfirmButton: false });
                return;
            }

            if (!response.data || response.data.length === 0) {
                Swal.fire({ icon: 'info', title: 'Tidak ada data', text: 'Detail pengembalian tidak ditemukan', timer: 2000, showConfirmButton: false });
                return;
            }

            let details = response.data;
            let html = '';

            details.forEach((d, index) => {
                const buku = d.buku || {};

                const coverHtml = buku.foto
                    ? `<img src="/cover/${buku.foto}" class="img-fluid rounded-2 shadow-sm" style="width: 100%; max-height: 130px; object-fit: cover; border: 2px solid #e8f5e9;">`
                    : `<div class="rounded-2 bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 100%; height: 130px; border: 2px solid #e8f5e9;"><i class="fas fa-book text-muted" style="font-size: 40px;"></i></div>`;

                let genreHtml = (buku.kategoris && buku.kategoris.length > 0)
                    ? buku.kategoris.map(k => k.nama_kategori).join(', ')
                    : '-';

                let kondisiBadge = '';
                if (d.kondisi == 'baik') {
                    kondisiBadge = '<span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill" style="font-size: 12px;"><i class="fas fa-check-circle me-1"></i>Baik</span>';
                } else if (d.kondisi == 'rusak') {
                    kondisiBadge = '<span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill" style="font-size: 12px;"><i class="fas fa-tools me-1"></i>Rusak</span>';
                } else if (d.kondisi == 'hilang') {
                    kondisiBadge = '<span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill" style="font-size: 12px;"><i class="fas fa-times-circle me-1"></i>Hilang</span>';
                } else {
                    kondisiBadge = `<span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill" style="font-size: 12px;">${d.kondisi || '-'}</span>`;
                }

                html += `
                    <div class="card border-0 shadow-sm rounded-3 mb-3 overflow-hidden">
                        <div class="card-body p-3">
                            <div class="row g-3">
                                <div class="col-md-3 col-3 text-center">
                                    ${coverHtml}
                                </div>
                                <div class="col-md-9 col-9">
                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                                        <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill" style="font-size: 12px;">
                                            <i class="fas fa-book me-1"></i>Buku ${index + 1}
                                        </span>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill" style="font-size: 12px;">
                                            <i class="fas fa-barcode me-1"></i>${buku.isbn || '-'}
                                        </span>
                                        ${kondisiBadge}
                                    </div>
                                    <h6 class="fw-bold text-dark mb-2" style="font-size: 15px;">
                                        <i class="fas fa-book-open text-success me-1"></i>${buku.judul || '-'}
                                    </h6>
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-6 col-12">
                                            <div class="d-flex align-items-start">
                                                <small class="text-muted" style="width: 65px; font-size: 11px;">Genre</small>
                                                <span class="fw-semibold" style="font-size: 12px;">: ${genreHtml}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="d-flex align-items-center">
                                                <small class="text-muted" style="width: 65px; font-size: 11px;">Penulis</small>
                                                <span class="fw-semibold" style="font-size: 12px;">: ${buku.penulis || '-'}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-6 col-12">
                                            <div class="d-flex align-items-center">
                                                <small class="text-muted" style="width: 65px; font-size: 11px;">Penerbit</small>
                                                <span class="fw-semibold" style="font-size: 12px;">: ${buku.penerbit || '-'}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="d-flex align-items-center">
                                                <small class="text-muted" style="width: 65px; font-size: 11px;">Tahun</small>
                                                <span class="fw-semibold" style="font-size: 12px;">: ${buku.tahun_terbit || '-'}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-6 col-6">
                                            <div class="bg-light rounded-2 p-2 text-center">
                                                <small class="text-success fw-semibold d-block" style="font-size: 10px;">📍 LOKASI RAK</small>
                                                <span class="fw-bold" style="font-size: 12px;">${buku.etalase?.nama_rak || '-'} (Baris ${buku.etalase?.baris || '-'})</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="rounded-2 p-2 text-center ${d.denda > 0 ? 'bg-danger bg-opacity-10' : 'bg-success bg-opacity-10'}">
                                                <small class="${d.denda > 0 ? 'text-danger' : 'text-success'} fw-semibold d-block" style="font-size: 10px;">
                                                    <i class="fas fa-money-bill-wave me-1"></i>DENDA
                                                </small>
                                                <span class="fw-bold ${d.denda > 0 ? 'text-danger' : 'text-success'}" style="font-size: 13px;">
                                                    Rp ${new Intl.NumberFormat('id-ID').format(d.denda || 0)}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            document.getElementById('returnSubtitle').textContent = `${details.length} buku dikembalikan`;
            document.getElementById('returnListBuku').innerHTML = html;
            new bootstrap.Modal(document.getElementById('returnDetailModal')).show();
        },
        error: function(xhr) {
            Swal.close();
            let errorMessage = 'Gagal memuat detail pengembalian';
            if (xhr.responseJSON && xhr.responseJSON.message) errorMessage = xhr.responseJSON.message;
            else if (xhr.status === 404) errorMessage = 'Data pengembalian tidak ditemukan';
            else if (xhr.status === 500) errorMessage = 'Terjadi kesalahan pada server';
            Swal.fire({ icon: 'error', title: 'Gagal!', text: errorMessage, confirmButtonText: 'OK' });
        }
    });
}

// ─── ❤️ UNLIKE BUKU ──────────────────────────────────────────────────────────
function unlikeBuku(bukuId, btn) {
    Swal.fire({
        title: 'Hapus dari favorit?',
        text: 'Apakah anda yakin ingin menghapus buku ini dari daftar suka?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('/like/' + bukuId, { _token: '{{ csrf_token() }}' }, function(res) {
                $('#card-buku-' + bukuId).fadeOut(300, function() {
                    $(this).remove();
                    if ($('#bukuDisukaiList').children().length === 0) {
                        $('#bukuDisukaiList').html(`
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-heart-broken fa-4x mb-3 d-block"></i>
                                <h5 class="fw-semibold">Belum ada buku yang disukai</h5>
                                <p class="small">Mulai sukai buku favorit Anda</p>
                                <a href="/buku" class="btn btn-success rounded-pill px-4 mt-2">
                                    <i class="fas fa-book me-2"></i>Jelajahi Buku
                                </a>
                            </div>
                        `);
                    }
                });
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Buku dihapus dari daftar suka', timer: 1500, showConfirmButton: false });
            });
        }
    });
}
</script>

@endsection