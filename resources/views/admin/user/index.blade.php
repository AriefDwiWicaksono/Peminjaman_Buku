@extends('layouts.admin')

@section('content')
<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-users text-success me-2"></i>Manajemen User
            </h2>
            <p class="text-muted small mb-0">Kelola data pengguna perpustakaan</p>
        </div>

        <!-- Tombol di kanan -->
        <div class="d-flex gap-2">
            <!-- Export Excel -->
            <form method="GET" action="/admin/user/export">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-success">
                    <i class="fas fa-download me-2"></i>Export Excel
                </button>
            </form>

            <!-- Tambah User -->
            <button onclick="openModal()" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Tambah User
            </button>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/user" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-secondary">
                        <i class="fas fa-search me-1 text-success"></i>Cari User
                    </label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari username atau email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="fas fa-search me-2"></i>Cari
                        </button>
                        <a href="/admin/user" class="btn btn-outline-secondary">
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

    <!-- Tabel User -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 py-3" width="60">ID</th>
                            <th class="border-0 py-3" width="70">Foto</th>
                            <th class="border-0 py-3">Username</th>
                            <th class="border-0 py-3">Email</th>
                            <th class="border-0 py-3">No Telp</th>
                            <th class="border-0 py-3 text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                        <tr>
                            <td class="small fw-semibold text-center">{{ $u->id }}</td>

                            <!-- Kolom Foto (disamakan dengan Testimoni) -->
                            <td class="text-center">
                                @php
                                    $username = $u->username;
                                    $inisial = '';
                                    $words = explode(' ', $username);
                                    if (count($words) >= 2) {
                                        $inisial = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                    } else {
                                        $inisial = strtoupper(substr($username, 0, 2));
                                    }

                                    // Warna background konsisten
                                    $colors = ['primary', 'success', 'danger', 'warning', 'info', 'dark'];
                                    $colorIndex = abs(crc32($username) % count($colors));
                                    $bgColor = $colors[$colorIndex];
                                @endphp

                                @if($u->image)
                                    <img src="{{ asset('uploads/users/'.$u->image) }}"
                                         class="rounded-circle shadow-sm"
                                         width="36" height="36"
                                         style="object-fit: cover; border: 2px solid #f8f9fa;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto"
                                         style="width: 36px; height: 36px;
                                                background-color: {{ $bgColor == 'warning' ? '#ffc107' :
                                                                    ($bgColor == 'info' ? '#0dcaf0' :
                                                                    ($bgColor == 'dark' ? '#212529' : '#198754')) }};
                                                font-size: 13px; border: 2px solid #f8f9fa;">
                                        {{ $inisial }}
                                    </div>
                                @endif
                            </td>

                            <td class="fw-semibold">{{ $u->username }}</td>
                            <td>
                                <i class="fas fa-envelope text-muted me-2"></i>{{ $u->email }}
                            </td>
                            <td>
                                <i class="fas fa-phone text-muted me-2"></i>{{ $u->no_tlpn ?? '-' }}
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button onclick="openEditModal({{ $u->id }}, '{{ $u->username }}', '{{ $u->email }}', '{{ $u->no_tlpn ?? '' }}')"
                                        class="btn btn-outline-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <button onclick="confirmDelete({{ $u->id }}, '{{ addslashes($u->username) }}')"
                                        class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                Tidak ada data user
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if(method_exists($users, 'links'))
        <div class="mt-4 d-flex justify-content-end">
            {{ $users->links() }}
        </div>
    @endif

</div>

<!-- Modal Tambah User -->
<div id="modal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>Tambah User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/admin/user/store" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user text-success"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-envelope text-success"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-phone text-success"></i></span>
                            <input type="text" name="no_tlpn" class="form-control" placeholder="Masukkan no telepon">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-lock text-success"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Profil</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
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

<!-- Modal Edit User -->
<div id="editModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark border-0">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit me-2"></i>Edit User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user text-warning"></i></span>
                            <input type="text" name="username" id="edit_username" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-envelope text-warning"></i></span>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-phone text-warning"></i></span>
                            <input type="text" name="no_tlpn" id="edit_tlpn" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Baru (opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-key text-warning"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Profil Baru (opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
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
    const modal = new bootstrap.Modal(document.getElementById('modal'));
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));

    window.openModal = () => modal.show();

    window.openEditModal = function(id, username, email, tlpn) {
        document.getElementById('edit_username').value = username;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_tlpn').value = tlpn || '';
        document.getElementById('editForm').action = '/admin/user/update/' + id;
        editModal.show();
    };

    window.confirmDelete = function(id, username) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: `User "${username}" akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/admin/user/delete/${id}`;
            }
        });
    };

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

    @if($errors->any())
    document.addEventListener('DOMContentLoaded', () => {
        editModal.show();
    });
    @endif
</script>
@endsection