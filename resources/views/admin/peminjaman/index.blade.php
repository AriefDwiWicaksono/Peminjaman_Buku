@extends('layouts.admin')

@section('content')
<div class="container-fluid px-0">

    <!-- Header -->
   <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-hand-holding-heart text-success me-2"></i>Data Peminjaman
            </h2>
            <p class="text-muted small mb-0">Kelola peminjaman buku perpustakaan</p>
        </div>

        <div class="d-flex gap-2">
            <form method="GET" action="/admin/peminjaman/export" id="exportForm">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <input type="hidden" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
                <input type="hidden" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}">
                <button type="submit" class="btn btn-outline-success">
                    <i class="fas fa-download me-2"></i>Export Excel
                </button>
            </form>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/peminjaman" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-secondary">
                        <i class="fas fa-search me-1 text-success"></i>Cari Nama User atau Kode
                    </label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama user atau kode peminjaman..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-secondary">
                        <i class="fas fa-filter me-1 text-success"></i>Status
                    </label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="pengajuan" {{ request('status') == 'pengajuan' ? 'selected' : '' }}>Pengajuan</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-secondary">
                        <i class="fas fa-calendar-week me-1 text-success"></i>Dari Tgl
                    </label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="{{ request('tanggal_mulai') }}" placeholder="YYYY-MM-DD">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-secondary">
                        <i class="fas fa-calendar-week me-1 text-success"></i>Sampai Tgl
                    </label>
                    <input type="date" name="tanggal_selesai" class="form-control"
                           value="{{ request('tanggal_selesai') }}" placeholder="YYYY-MM-DD">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-search me-2"></i>Cari
                    </button>
                    <a href="/admin/peminjaman" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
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

    <!-- Tabel Peminjaman -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 py-3 text-center" width="50">No</th>
                            <th class="border-0 py-3">Kode Peminjaman</th>
                            <th class="border-0 py-3 text-center" width="60">Foto</th>
                            <th class="border-0 py-3">Nama User</th>
                            <th class="border-0 py-3">No Telepon</th>
                            <th class="border-0 py-3">Tanggal Pinjam</th>
                            <th class="border-0 py-3">Jatuh Tempo</th>
                            <th class="border-0 py-3 text-center">Status</th>
                            <th class="border-0 py-3 text-center" width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $p)
                        @php
                            $today = Carbon\Carbon::today();
                            $jatuhTempo = Carbon\Carbon::parse($p->tanggal_kembali);
                            $isLate = $today->gt($jatuhTempo) && $p->status != 'selesai';

                            $statusMap = [
                                'menunggu' => ['label' => 'Menunggu', 'color' => 'warning', 'icon' => 'fa-clock'],
                                'disetujui' => ['label' => 'Dipinjam', 'color' => 'primary', 'icon' => 'fa-book'],
                                'pengajuan' => ['label' => 'Menunggu Konfirmasi', 'color' => 'info', 'icon' => 'fa-hourglass-half'],
                                'terlambat' => ['label' => 'Terlambat', 'color' => 'danger', 'icon' => 'fa-exclamation-triangle'],
                                'selesai' => ['label' => 'Selesai', 'color' => 'success', 'icon' => 'fa-check-circle'],
                            ];

                            $status = $statusMap[$p->status] ?? ['label' => ucfirst($p->status), 'color' => 'secondary', 'icon' => 'fa-question-circle'];

                            if (($p->status == 'disetujui' || $p->status == 'pengajuan') && $isLate) {
                                $status = ['label' => 'Terlambat', 'color' => 'danger', 'icon' => 'fa-exclamation-triangle'];
                            }
                        @endphp
                        <tr>
                            <td class="text-center fw-semibold">
                                {{ ($data->currentPage() - 1) * $data->perPage() + $index + 1 }}
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                    <i class="fas fa-barcode me-1"></i>{{ $p->kode_peminjaman }}
                                </span>
                            </td>

                            <!-- Kolom Foto -->
                            <td class="text-center">
                                @php
                                    $username = $p->user->username ?? '-';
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

                                @if($p->user && $p->user->image)
                                    <img src="{{ asset('uploads/users/'.$p->user->image) }}"
                                         class="rounded-circle shadow-sm"
                                         width="36" height="36"
                                         style="object-fit: cover; border: 2px solid #f8f9fa;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto"
                                         style="width: 36px; height: 36px;
                                                background-color: {{ $bgHex }};
                                                font-size: 13px; border: 2px solid #f8f9fa;">
                                        {{ $inisial }}
                                    </div>
                                @endif
                            </td>

                            <td class="fw-semibold">{{ $p->user->username ?? '-' }}</td>
                            <td>{{ $p->user->no_tlpn ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td class="{{ $isLate && $p->status != 'selesai' ? 'text-danger fw-bold' : '' }}">
                                {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}
                                @if($isLate && $p->status != 'selesai')
                                    <br><small class="text-danger">(Telat {{ $today->diffInDays($jatuhTempo) }} hari)</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $status['color'] }} bg-opacity-10 text-{{ $status['color'] }} px-3 py-2">
                                    <i class="fas {{ $status['icon'] }} me-1"></i>{{ $status['label'] }}
                                </span>
                                @if($p->pengembalian)
                                    <br><small class="text-success">
                                        Dikembalikan: {{ \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali_real)->format('d/m/Y') }}
                                    </small>
                                @endif
                            </td>

                            <!-- Aksi - Tombol Rapi dengan SweetAlert -->
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center flex-wrap">
                                    <button onclick='openDetailModal(@json($p->detail))'
                                            class="btn btn-outline-info btn-sm rounded-pill px-3"
                                            title="Lihat Detail Buku">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </button>

                                    @if($p->status == 'menunggu')
                                        <button type="button"
                                                class="btn-approve btn btn-outline-success btn-sm rounded-pill px-3"
                                                data-url="/admin/peminjaman/approve/{{ $p->id }}"
                                                data-kode="{{ $p->kode_peminjaman }}"
                                                data-user="{{ $p->user->username ?? '-' }}"
                                                title="Setujui Peminjaman">
                                            <i class="fas fa-check me-1"></i> Approve
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-hand-holding-heart fa-3x mb-3 d-block"></i>
                                Tidak ada data peminjaman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination Minimalis Modern -->
    <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-success bg-opacity-10 rounded-3 p-2">
                <i class="fas fa-chart-simple text-success"></i>
            </div>
            <div class="text-secondary small">
                <span class="fw-semibold text-dark">{{ $data->firstItem() ?? 0 }}</span> -
                <span class="fw-semibold text-dark">{{ $data->lastItem() ?? 0 }}</span>
                dari <span class="fw-semibold text-success">{{ $data->total() }}</span> data
            </div>
        </div>

        @if($data->hasPages())
            <div class="d-flex gap-1">
                <a href="{{ $data->previousPageUrl() }}"
                   class="btn btn-sm rounded-pill px-3 {{ $data->onFirstPage() ? 'btn-light text-muted disabled' : 'btn-outline-success' }}"
                   {{ $data->onFirstPage() ? 'disabled' : '' }}>
                    <i class="fas fa-arrow-left me-1"></i>
                    <span class="d-none d-sm-inline">Prev</span>
                </a>

                <div class="d-none d-md-flex gap-1">
                    @foreach(range(1, $data->lastPage()) as $page)
                        @if($page >= $data->currentPage() - 2 && $page <= $data->currentPage() + 2)
                            @if($page == $data->currentPage())
                                <span class="btn btn-sm btn-success rounded-circle" style="width: 34px; height: 34px; padding: 0; line-height: 32px;">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $data->url($page) }}"
                                   class="btn btn-sm btn-light rounded-circle border"
                                   style="width: 34px; height: 34px; padding: 0; line-height: 32px;">
                                    {{ $page }}
                                </a>
                            @endif
                        @endif
                    @endforeach
                </div>

                <div class="d-md-none px-2">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                        {{ $data->currentPage() }} / {{ $data->lastPage() }}
                    </span>
                </div>

                <a href="{{ $data->nextPageUrl() }}"
                   class="btn btn-sm rounded-pill px-3 {{ $data->hasMorePages() ? 'btn-outline-success' : 'btn-light text-muted disabled' }}"
                   {{ !$data->hasMorePages() ? 'disabled' : '' }}>
                    <span class="d-none d-sm-inline">Next</span>
                    <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Modal Detail Buku -->
<div id="detailModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-info text-white border-0 rounded-top-4">
                <h5 class="modal-title">
                    <i class="fas fa-book me-2"></i>Detail Buku Dipinjam
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="listBuku"></div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));

    function openDetailModal(details) {
        let html = '';

        if (!details || details.length === 0) {
            html = `
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-book-open fa-3x mb-3 d-block"></i>
                    <p>Tidak ada buku yang dipinjam</p>
                </div>
            `;
        } else {
            html = '<div class="row g-3">';
            details.forEach((d, index) => {
                const cover = d.buku?.foto
                    ? `<img src="{{ asset('cover/') }}/${d.buku.foto}" class="img-fluid rounded-3 shadow-sm" style="max-height: 180px; object-fit: cover;">`
                    : `<div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 180px;">
                           <i class="fas fa-book fa-4x text-muted"></i>
                       </div>`;

                // 🔥 PERUBAHAN: Ambil multiple genre
                let genreHtml = '-';
                if (d.buku?.kategoris && d.buku.kategoris.length > 0) {
                    genreHtml = d.buku.kategoris.map(k => k.nama_kategori).join(', ');
                }

                html += `
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3 text-center">
                                        ${cover}
                                    </div>
                                    <div class="col-md-9">
                                        <h6 class="fw-bold text-success mb-2">
                                            Buku ${index + 1}
                                        </h6>
                                        <h5 class="fw-semibold mb-3">${d.buku?.judul ?? '-'}</h5>

                                        <div class="row g-2 text-muted small">
                                            <div class="col-6">
                                                <strong>Genre:</strong> ${genreHtml}
                                            </div>
                                            <div class="col-6">
                                                <strong>Etalase:</strong> ${d.buku?.etalase?.nama_rak ?? '-'} (Baris ${d.buku?.etalase?.baris ?? '-'})
                                            </div>
                                            <div class="col-6">
                                                <strong>ISBN:</strong> <code>${d.buku?.isbn ?? '-'}</code>
                                            </div>
                                            <div class="col-12 mt-2">
                                                <strong>Deskripsi:</strong>
                                                <p class="text-muted mt-1">${d.buku?.deskripsi ?? 'Tidak ada deskripsi'}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
        }

        document.getElementById('listBuku').innerHTML = html;
        detailModal.show();
    }

    // ==================== SWEETALERT CONFIRM APPROVE ====================
    document.querySelectorAll('.btn-approve').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let url = this.dataset.url;
            let kode = this.dataset.kode;
            let user = this.dataset.user;

            Swal.fire({
                title: 'Setujui Peminjaman?',
                html: `Apakah anda yakin ingin menyetujui peminjaman buku dengan kode <strong>${kode}</strong> dari <strong>${user}</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Setujui!',
                cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang menyetujui peminjaman',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirect ke URL approve
                    window.location.href = url;
                }
            });
        });
    });

    // SweetAlert Sukses dari session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            toast: true,
            position: 'top-end',
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{{ session('error') }}",
            timer: 3000,
            toast: true,
            position: 'top-end',
            showConfirmButton: false
        });
    @endif

// ================= OPEN PINJAM MODAL =================
function openPinjamModal() {
    let checked = document.querySelectorAll('.checkBuku:checked');

    // 🔥 Cek dulu apakah user punya pinjaman aktif via AJAX
    fetch('/cek-pinjaman-aktif', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        // 🔥 PRIORITAS: Cek apakah ada pinjaman TERLAMBAT
        if (data.terlambat) {
            Swal.fire({
                icon: 'error',
                title: '❌ TIDAK BISA MEMINJAM!',
                html: '<strong>Kamu memiliki buku yang sudah TERLAMBAT dikembalikan!</strong><br><br>Silakan selesaikan pengembalian dan bayar denda terlebih dahulu.',
                confirmButtonColor: '#198754',
                confirmButtonText: 'Mengerti'
            });
            return;
        }

        // Cek apakah ada pinjaman aktif
        if (data.aktif) {
            Swal.fire({
                icon: 'error',
                title: '❌ Tidak Bisa Meminjam!',
                html: `Kamu masih memiliki <strong>${data.jumlah}</strong> buku yang belum dikembalikan.<br><br>Selesaikan pengembalian terlebih dahulu.`,
                confirmButtonColor: '#198754',
                confirmButtonText: 'Mengerti'
            });
            return;
        }

        // Lanjutkan pengecekan jumlah buku yang dipilih
        if (checked.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Pilih minimal 1 buku!',
                confirmButtonColor: '#198754',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (checked.length > 3) {
            Swal.fire({
                icon: 'error',
                title: 'Maksimal 3 Buku',
                text: 'Anda hanya bisa meminjam maksimal 3 buku dalam satu waktu!',
                confirmButtonColor: '#198754',
                confirmButtonText: 'Mengerti'
            });
            return;
        }

        // Jika semua validasi lolos
        let ids = [];
        checked.forEach(el => ids.push(el.value));
        document.getElementById('buku_ids').value = ids.join(',');

        // Show modal
        var pinjamModal = new bootstrap.Modal(document.getElementById('pinjamModal'));
        pinjamModal.show();
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: 'Gagal mengecek status peminjaman. Silakan coba lagi.',
            confirmButtonColor: '#198754'
        });
    });
}
</script>
@endsection