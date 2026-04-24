@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-0">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">
                    <i class="fas fa-store text-success me-2"></i>Data Etalase
                </h2>
                <p class="text-muted small mb-0">Kelola rak dan baris penyimpanan buku perpustakaan</p>
            </div>

            <!-- Tombol di sebelah kanan (dikelompokkan) -->
            <div class="d-flex gap-2">
                <form method="GET" action="/admin/etalase/export">
                    <button type="submit" class="btn btn-outline-success">
                        <i class="fas fa-download me-2"></i>Export Excel
                    </button>
                </form>

                <button onclick="openModal()" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Etalase
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body">
                <form method="GET" action="{{ url('/admin/etalase') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold text-secondary">
                            <i class="fas fa-search me-1 text-success"></i>Nama Rak
                        </label>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama rak..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">
                            <i class="fas fa-layer-group me-1 text-success"></i>Baris
                        </label>
                        <input type="number" name="baris" class="form-control" placeholder="Nomor baris"
                            value="{{ request('baris') }}">
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-grow-1">
                                <i class="fas fa-search me-2"></i>Cari
                            </button>
                            <a href="{{ url('/admin/etalase') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Tabel Etalase -->
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 py-3 text-center" width="60">ID</th>
                                <th class="border-0 py-3">Nama Rak</th>
                                <th class="border-0 py-3 text-center" width="80">Baris</th>
                                <th class="border-0 py-3 text-center" width="100">Kapasitas</th>
                                <th class="border-0 py-3 text-center" width="100">Terisi</th>
                                <th class="border-0 py-3 text-center" width="100">Sisa</th>
                                <th class="border-0 py-3 text-center" width="190">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($etalase as $e)
                                @php
                                    $terisi = $e->buku ? $e->buku->sum('stok') : 0;
                                    $sisa = $e->kapasitas - $terisi;
                                @endphp
                                <tr>
                                    <td class="text-center fw-semibold text-muted">{{ $e->id }}</td>

                                    <!-- Nama Rak -->
                                    <td class="fw-medium">
                                        <i class="fas fa-archive text-success me-2"></i>{{ $e->nama_rak }}
                                    </td>

                                    <!-- Baris -->
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                            Baris {{ $e->baris }}
                                        </span>
                                    </td>

                                    <!-- Kapasitas -->
                                    <td class="text-center fw-semibold">{{ $e->kapasitas }}</td>

                                    <!-- Terisi -->
                                    <td class="text-center">
                                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                            {{ $terisi }}
                                        </span>
                                    </td>

                                    <!-- Sisa -->
                                    <td class="text-center">
                                        @if ($sisa <= 0)
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                                                <i class="fas fa-times-circle me-1"></i>Penuh
                                            </span>
                                        @elseif($sisa <= 10)
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $sisa }}
                                            </span>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i>{{ $sisa }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Aksi -->
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button onclick="showDetail({{ $e->id }})" class="btn btn-outline-info"
                                                title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button
                                                onclick="openEditModal({{ $e->id }}, '{{ $e->nama_rak }}', {{ $e->baris }}, {{ $e->kapasitas }})"
                                                class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button
                                                onclick="confirmDelete({{ $e->id }}, '{{ addslashes($e->nama_rak) }}')"
                                                class="btn btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                                        Tidak ada data etalase yang ditemukan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if (method_exists($etalase, 'links'))
            <div class="mt-4 d-flex justify-content-end">
                {{ $etalase->links() }}
            </div>
        @endif

    </div>

    <!-- ==================== MODALS ==================== -->

    <!-- Modal Tambah -->
    <div id="modal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white border-0">
                    <h5 class="modal-title">
                        <i class="fas fa-plus me-2"></i>Tambah Etalase
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form method="POST" action="/admin/etalase/store">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Rak</label>
                            <input type="text" name="nama_rak" class="form-control" placeholder="Masukkan nama rak"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Baris</label>
                            <input type="number" name="baris" class="form-control" placeholder="Nomor baris"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kapasitas</label>
                            <input type="number" name="kapasitas" class="form-control" placeholder="Kapasitas maksimal"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark border-0">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Etalase
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="editForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Rak</label>
                            <input type="text" name="nama_rak" id="edit_nama_rak" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Baris</label>
                            <input type="number" name="baris" id="edit_baris" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kapasitas</label>
                            <input type="number" name="kapasitas" id="edit_kapasitas" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div id="detailModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white border-0">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle me-2"></i>Detail Etalase
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailContent">
                    <!-- Diisi oleh JavaScript -->
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Inisialisasi Modal Bootstrap
        const modal = new bootstrap.Modal(document.getElementById('modal'));
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));

        // Modal Tambah
        window.openModal = () => modal.show();

        // Modal Edit
        window.openEditModal = function(id, nama_rak, baris, kapasitas) {
            document.getElementById('edit_nama_rak').value = nama_rak;
            document.getElementById('edit_baris').value = baris;
            document.getElementById('edit_kapasitas').value = kapasitas;
            document.getElementById('editForm').action = '/admin/etalase/update/' + id;
            editModal.show();
        };

        // SweetAlert Konfirmasi Hapus
        window.confirmDelete = function(id, nama_rak) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Etalase "${nama_rak}" akan dihapus permanen beserta semua datanya.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `/admin/etalase/delete/${id}`;
                }
            });
        };

        // Modal Detail dengan AJAX (DENGAN MULTIPLE GENRE)
        window.showDetail = function(id) {
            fetch('/admin/etalase/detail/' + id)
                .then(res => res.json())
                .then(data => {
                    let total = data.buku.reduce((t, b) => t + (b.stok || 0), 0);
                    let sisa = data.kapasitas - total;

                    let html = `
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 bg-light">
                                <p class="mb-2"><strong><i class="fas fa-store me-2 text-success"></i>Nama Rak:</strong> ${data.nama_rak}</p>
                                <p class="mb-2"><strong><i class="fas fa-layer-group me-2 text-success"></i>Baris:</strong> ${data.baris}</p>
                                <p class="mb-2"><strong><i class="fas fa-database me-2 text-success"></i>Kapasitas:</strong> ${data.kapasitas}</p>
                                <p class="mb-0"><strong><i class="fas fa-chart-line me-2 text-success"></i>Sisa Kapasitas:</strong>
                                    <span class="badge ${sisa <= 0 ? 'bg-danger' : (sisa <= 10 ? 'bg-warning' : 'bg-success')}">
                                        ${sisa <= 0 ? 'Penuh' : sisa}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3"><i class="fas fa-book me-2 text-success"></i>Daftar Buku di Etalase Ini</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Judul Buku</th>
                                    <th>Genre</th>
                                    <th>Penulis</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                    if (data.buku.length === 0) {
                        html +=
                            `<tr><td colspan="5" class="text-center text-muted py-4">Belum ada buku di etalase ini</td></tr>`;
                    } else {
                        data.buku.forEach((b, i) => {
                            // 🔥 PERUBAHAN: Ambil multiple genre
                            let genreHtml = '-';
                            if (b.kategoris && b.kategoris.length > 0) {
                                genreHtml = b.kategoris.map(k => k.nama_kategori).join(', ');
                            }

                            html += `
                            <tr>
                                <td class="text-center">${i+1}</td>
                                <td class="fw-semibold">${b.judul}</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success">${genreHtml}</span></td>
                                <td>${b.penulis || '-'}</td>
                                <td><span class="badge bg-info bg-opacity-10 text-info">${b.stok}</span></td>
                            </tr>
                        `;
                        });
                    }

                    html += `</tbody>后者</div>`;

                    document.getElementById('detailContent').innerHTML = html;
                    detailModal.show();
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal memuat detail etalase'
                    });
                });
        };

        // SweetAlert Notifikasi Sukses
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif

        // Auto show edit modal jika ada error validasi
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', () => {
                editModal.show();
            });
        @endif
    </script>
@endsection