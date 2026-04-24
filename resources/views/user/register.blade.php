<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .btn-back-home {
            position: absolute;
            top: 20px;
            left: 20px;
        }
        @media (max-width: 768px) {
            .btn-back-home {
                position: static;
                margin-bottom: 20px;
                display: inline-block;
            }
        }
    </style>
</head>
<body class="bg-light">
    <a href="/" class="btn btn-outline-success btn-back-home">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Home
    </a>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5 col-lg-4">

                <!-- Card Register -->
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-white text-center border-0 pt-4 pb-0">
                        <div class="mb-3">
                            <i class="fas fa-book-open text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Register User</h4>
                        <p class="text-muted small">Buat akun baru perpustakaan digital</p>
                    </div>

                    <div class="card-body p-4">
                        <!-- Error Message (untuk validasi) -->
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Register Form -->
                        <form method="POST" action="/register">
                            @csrf

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user me-1 text-success"></i> Username
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                    <input type="text"
                                           name="username"
                                           class="form-control border-start-0"
                                           placeholder="Masukkan username"
                                           required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-1 text-success"></i> Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email"
                                           name="email"
                                           class="form-control border-start-0"
                                           placeholder="Masukkan email"
                                           required>
                                </div>
                            </div>

                            <!-- No Telepon -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-phone me-1 text-success"></i> No. Telepon
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-phone text-muted"></i>
                                    </span>
                                    <input type="text"
                                           name="no_tlpn"
                                           class="form-control border-start-0"
                                           placeholder="Masukkan nomor telepon"
                                           required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-lock me-1 text-success"></i> Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-key text-muted"></i>
                                    </span>
                                    <input type="password"
                                           name="password"
                                           class="form-control border-start-0"
                                           placeholder="Masukkan password"
                                           required>
                                </div>
                            </div>

                            <!-- Register Button -->
                            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                                <i class="fas fa-user-plus me-2"></i> Daftar
                            </button>
                        </form>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer bg-white border-0 text-center py-3">
                        <small class="text-muted">
                            Sudah punya akun?
                            <a href="/login" class="text-success fw-semibold text-decoration-none">Login</a>
                        </small>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="text-center mt-4">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i> Sistem Perpustakaan Digital
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>