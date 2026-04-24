<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin Panel - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- Sidebar FIXED -->
    <div class="bg-success bg-gradient text-white position-fixed top-0 start-0" style="width: 280px; height: 100vh; overflow-y: auto; z-index: 1000;">
        <div class="p-3 d-flex flex-column" style="min-height: 100vh;">
            <!-- Header -->
            <div class="text-center border-bottom border-white border-opacity-25 pb-3 mb-3">
                <i class="fas fa-book-open fs-1 mb-2"></i>
                <h3 class="fw-bold mb-0">Perpus<span class="text-white-50">Digital</span></h3>
                <small class="text-white-50">Sistem Manajemen Perpustakaan</small>
            </div>

            <!-- User Info -->
            <div class="bg-white bg-opacity-10 rounded-3 p-2 mb-3 d-flex align-items-center gap-2">
                <div class="bg-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fas fa-user-shield fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-semibold text-white">Admin Perpustakaan</h6>
                    <small class="text-white-50">Administrator</small>
                </div>
            </div>

            <!-- Navigation Menu -->
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="/admin/dashboard" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('admin.dashboard') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-chart-line me-2" style="width: 22px;"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/buku" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('buku.*') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-book me-2" style="width: 22px;"></i>
                        <span>Buku</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/kategori" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('kategori.*') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-tags me-2" style="width: 22px;"></i>
                        <span>Genre</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/etalase" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('etalase.*') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-store me-2" style="width: 22px;"></i>
                        <span>Etalase</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/user" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('user.*') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-users me-2" style="width: 22px;"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/testimoni" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('testimoni.*') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-star me-2" style="width: 22px;"></i>
                        <span>Testimoni</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/peminjaman" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('peminjaman.*') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-hand-holding-heart me-2" style="width: 22px;"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/pengembalian" class="nav-link text-white rounded-3 py-2 px-3 {{ request()->routeIs('pengembalian.*') ? 'bg-success bg-opacity-75' : '' }}">
                        <i class="fas fa-undo-alt me-2" style="width: 22px;"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
            </ul>

            <!-- Divider -->
            <hr class="border-white border-opacity-25 my-3">

<!-- Logout -->
<div class="mt-auto">
    <div class="bg-danger bg-opacity-25 rounded-3 p-2 mb-2">
        <small class="text-white-50 d-block mb-1 px-2">Keluar Sistem</small>
        <!-- ✅ Ubah method POST menjadi GET -->
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="button" class="nav-link text-white bg-danger rounded-3 py-2 px-3 w-100 border-0 text-start"
                onclick="confirmLogout(event)">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>
    <!-- Hapus form POST karena tidak diperlukan -->
</div>
        </div>
    </div>

    <!-- Main Content - Diberi margin left agar tidak tertutup sidebar -->
    <div class="flex-grow-1" style="margin-left: 280px;">
        <!-- Topbar -->
        <div class="bg-white shadow-sm p-3 border-bottom position-sticky top-0" style="z-index: 999;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <h5 class="mb-0 fw-semibold text-dark">
                            <i class="fas fa-user-shield me-2 text-success"></i>
                            Halo, {{ Auth::guard('admin')->user()->username ?? 'Admin' }}
                        </h5>
                        <div class="d-flex gap-3 mt-1">
                            <small class="text-muted">
                                <i class="fas fa-chart-line me-1"></i> Panel Administrasi
                            </small>
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt me-1"></i> {{ now()->format('l, d F Y') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="d-flex align-items-center gap-2">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

<!-- Hover effect minimal -->
<style>
    /* Hanya untuk hover effect - minimal */
    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.15) !important;
        transform: translateX(5px);
        transition: all 0.3s;
    }
    .nav-link {
        transition: all 0.3s;
    }

    /* Custom scrollbar untuk sidebar */
    .bg-success.bg-gradient::-webkit-scrollbar {
        width: 4px;
    }
    .bg-success.bg-gradient::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
    .bg-success.bg-gradient::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Fix modal backdrop
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = 'auto';
    });

    function confirmLogout(event) {
        event.preventDefault();

        Swal.fire({
            title: '<span class="text-danger">Yakin ingin logout?</span>',
            text: 'Anda akan keluar dari panel admin',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-sign-out-alt me-1"></i> Ya, Logout!',
            cancelButtonText: '<i class="fas fa-times me-1"></i> Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Loading effect
                Swal.fire({
                    title: 'Sedang logout...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Redirect ke logout (GET method)
                document.getElementById('logout-form').submit();
            }
        });

        return false;
    }

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')

</body>
</html>