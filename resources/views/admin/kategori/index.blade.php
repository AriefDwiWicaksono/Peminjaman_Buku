@extends('layouts.admin')

@section('content')
<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-tags text-success me-2"></i>Data Genre
            </h2>
            <p class="text-muted small mb-0">Kelola genre buku perpustakaan</p>
        </div>

        <div class="d-flex gap-2">
            <form method="GET" action="/admin/kategori/export">
                <button type="submit" class="btn btn-outline-success">
                    <i class="fas fa-download me-2"></i>Export Excel
                </button>
            </form>

            <button onclick="openModal()" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Tambah Genre
            </button>
        </div>
    </div>

    <!-- Filter Section (sudah disamakan dengan Etalase) -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/kategori" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-secondary">
                        <i class="fas fa-search me-1 text-success"></i>Cari Genre
                    </label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama genre..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="fas fa-search me-2"></i>Cari
                        </button>
                        <a href="{{ url('/admin/kategori') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel Kategori -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 py-3 text-center" width="80">ID</th>
                            <th class="border-0 py-3">Nama Genre</th>
                            <th class="border-0 py-3">Keterangan</th>
                            <th class="border-0 py-3 text-center" width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategori as $k)
                        <tr>
                            <td class="text-center fw-semibold text-muted">
                                {{ $k->id }}
                            </td>

                            <!-- Nama Kategori -->
                            <td class="fw-medium">
                                <i class="fas fa-tag text-success me-2"></i>
                                {{ $k->nama_kategori }}
                            </td>

                            <!-- Keterangan -->
                            <td class="text-muted">
                                {{ $k->keterangan ?? '<span class="text-secondary fst-italic">Tidak ada keterangan</span>' }}
                            </td>

                            <!-- Aksi -->
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button onclick="openEditModal({{ $k->id }}, '{{ $k->nama_kategori }}', '{{ addslashes($k->keterangan ?? '') }}')"
                                        class="btn btn-outline-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <button onclick="confirmDelete({{ $k->id }}, '{{ $k->nama_kategori }}')"
                                        class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 d-block text-secondary"></i>
                                <p class="mb-0">Tidak ada data genre</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if(method_exists($kategori, 'links'))
        <div class="mt-4 d-flex justify-content-end">
            {{ $kategori->links() }}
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
                    <i class="fas fa-plus me-2"></i>Tambah Genre
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/admin/kategori/store">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Genre</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Masukkan nama genre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan (opsional)"></textarea>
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
                    <i class="fas fa-edit me-2"></i>Edit Genre
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Genre</label>
                        <input type="text" name="nama_kategori" id="edit_nama_kategori" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3"></textarea>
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

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modalEl = document.getElementById('modal');
    const editModalEl = document.getElementById('editModal');

    const modal = new bootstrap.Modal(modalEl);
    const editModal = new bootstrap.Modal(editModalEl);

    window.openModal = function () {
        modal.show();
    }

    window.openEditModal = function (id, nama_kategori, keterangan) {
        document.getElementById('edit_nama_kategori').value = nama_kategori;
        document.getElementById('edit_keterangan').value = keterangan;
        document.getElementById('editForm').action = '/admin/kategori/update/' + id;
        editModal.show();
    }

    // SweetAlert Confirm Delete
    window.confirmDelete = function (id, nama) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: `Genre "${nama}" akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/admin/kategori/delete/${id}`;
            }
        });
    }

    // SweetAlert Sukses
    @if(session('success'))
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

    // Jika ada error validasi saat edit
    @if($errors->any())
        editModal.show();
    @endif

});
</script>
@endsection