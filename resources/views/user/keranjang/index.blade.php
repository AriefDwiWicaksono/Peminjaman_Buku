@extends('layouts.user')

@section('content')

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-shopping-cart text-success me-2"></i>Wishlist Pinjaman
            </h2>
            <p class="text-muted small mb-0">Daftar buku yang akan dipinjam</p>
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

    <!-- Tombol Pinjam -->
    @if($keranjang->count() > 0)
        <div class="mb-4">
            <button onclick="openPinjamModal()" class="btn btn-success rounded-pill px-4 py-2">
                <i class="fas fa-hand-holding-heart me-2"></i>Pinjam Sekarang
            </button>
        </div>
    @endif

    <!-- Tabel Keranjang -->
    <form id="formKeranjang">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 py-3 text-center" width="60">Pilih</th>
                                <th class="border-0 py-3 text-center" width="80">Cover</th>
                                <th class="border-0 py-3">Judul</th>
                                <th class="border-0 py-3">Genre</th>
                                <th class="border-0 py-3">Etalase</th>
                                <th class="border-0 py-3 text-center" width="80">Baris</th>
                                <th class="border-0 py-3">Deskripsi</th>
                                <th class="border-0 py-3 text-center" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($keranjang as $k)
                            @php
                                $buku = $k->buku;
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox"
                                           class="checkBuku form-check-input"
                                           value="{{ $buku->id }}"
                                           {{ $buku->stok <= 0 ? 'disabled' : '' }}
                                           style="width: 18px; height: 18px; cursor: pointer;">
                                </td>
                                <td class="text-center">
                                    @if($buku->foto)
                                        <img src="{{ asset('cover/'.$buku->foto) }}"
                                             width="50" height="60"
                                             class="rounded-2 shadow-sm"
                                             style="object-fit: cover; {{ $buku->stok <= 0 ? 'opacity:0.4;' : '' }}">
                                    @else
                                        <div class="rounded-2 shadow-sm bg-light d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 60px; {{ $buku->stok <= 0 ? 'opacity:0.4;' : '' }}">
                                            <i class="fas fa-book text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold">
                                    {{ $buku->judul }}
                                    @if($buku->stok <= 0)
                                        <span class="badge bg-danger bg-opacity-10 text-danger ms-2">
                                            <i class="fas fa-times-circle me-1"></i>Stok Habis
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <!-- 🔥 PERUBAHAN: Tampilkan multiple genre -->
                                    @foreach($buku->kategoris as $kat)
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 me-1">
                                            <i class="fas fa-tag me-1"></i>{{ $kat->nama_kategori }}
                                        </span>
                                    @endforeach
                                    @if($buku->kategoris->isEmpty())
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                            <i class="fas fa-tag me-1"></i>-
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $buku->etalase->nama_rak ?? '-' }}</td>
                                <td class="text-center">{{ $buku->etalase->baris ?? '-' }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($buku->deskripsi ?? '-', 40) }}</td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn-hapus btn btn-sm btn-outline-danger rounded-pill px-3"
                                            data-url="/keranjang/hapus/{{ $k->id }}"
                                            data-judul="{{ $buku->judul }}">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-shopping-cart fa-3x mb-3 d-block"></i>
                                        <p>Wishlist masih kosong</p>
                                        <a href="/buku" class="btn btn-success rounded-pill px-4 mt-2">
                                            <i class="fas fa-book me-2"></i>Mulai Pinjam Buku
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>

</div>

<!-- Modal Pinjam -->
<div class="modal fade" id="pinjamModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-alt me-2"></i>Form Peminjaman
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/keranjang/pinjam" id="formPinjam">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="buku_ids" id="buku_ids">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam"
                               class="form-control"
                               value="{{ date('Y-m-d') }}"
                               min="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali"
                               class="form-control"
                               min="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Pinjam Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Definisi CSRF token
const CSRF = '{{ csrf_token() }}';

// ================= OPEN PINJAM MODAL =================
function openPinjamModal() {
    let checked = document.querySelectorAll('.checkBuku:checked');

    // 🔥 CEK APAKAH ADA PINJAMAN YANG TERLAMBAT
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
        // 🔥 HANYA CEK TERLAMBAT, BUKAN CEK AKTIF SEMUA
        if (data.terlambat) {
            Swal.fire({
                icon: 'error',
                title: '❌ TIDAK BISA MEMINJAM!',
                html: `<strong>Kamu memiliki ${data.jumlah_terlambat} buku yang sudah TERLAMBAT dikembalikan!</strong><br><br>Silakan selesaikan pengembalian dan bayar denda terlebih dahulu.`,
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

// ================= LIMIT CHECKBOX MAX 3 =================
document.querySelectorAll('.checkBuku').forEach(cb => {
    cb.addEventListener('change', function() {
        let checked = document.querySelectorAll('.checkBuku:checked');
        if (checked.length > 3) {
            this.checked = false;
            Swal.fire({
                icon: 'warning',
                title: 'Maksimal 3 Buku',
                text: 'Anda hanya bisa memilih maksimal 3 buku untuk dipinjam!',
                confirmButtonColor: '#198754',
                confirmButtonText: 'OK',
                timer: 2000
            });
        }
    });
});

// ================= HAPUS DARI KERANJANG =================
document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        let url = this.getAttribute('data-url');
        let judul = this.getAttribute('data-judul');

        Swal.fire({
            title: 'Hapus Buku?',
            html: `Apakah anda yakin ingin menghapus <strong>${judul}</strong> dari wishlist?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
            cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});

// ================= SUBMIT FORM PINJAM =================
document.getElementById('formPinjam')?.addEventListener('submit', function(e) {
    e.preventDefault();

    let tanggalKembali = document.querySelector('input[name="tanggal_kembali"]').value;
    let tanggalPinjam = document.querySelector('input[name="tanggal_pinjam"]').value;

    if (new Date(tanggalKembali) < new Date(tanggalPinjam)) {
        Swal.fire({
            icon: 'error',
            title: 'Tanggal Tidak Valid',
            text: 'Tanggal kembali tidak boleh kurang dari tanggal pinjam!',
            confirmButtonColor: '#198754'
        });
        return;
    }

    Swal.fire({
        title: 'Konfirmasi Peminjaman',
        html: 'Apakah anda yakin ingin meminjam buku yang sudah dipilih?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Pinjam!',
        cancelButtonText: '<i class="fas fa-times me-1"></i> Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>

@endsection