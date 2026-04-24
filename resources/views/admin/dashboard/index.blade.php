@extends('layouts.admin')

@section('content')

<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-chart-line text-success me-2"></i>Dashboard Admin
            </h2>
            <p class="text-muted small mb-0">Selamat datang, {{ Auth::guard('admin')->user()->username ?? 'Admin' }}!</p>
        </div>
        <div>
            <span class="badge bg-success rounded-pill px-3 py-2">
                <i class="fas fa-calendar-alt me-1"></i> {{ date('d F Y') }}
            </span>
        </div>
    </div>

    <!-- Statistik Cards - 4 kolom sejajar -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="bg-success bg-opacity-10 rounded-circle p-2 mb-2 d-inline-block">
                                <i class="fas fa-book text-success fs-6"></i>
                            </div>
                            <h6 class="text-muted mb-0 small">Total Buku</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($totalBuku) }}</h3>
                        </div>
                        <div class="text-end">
                            <small class="text-success">+{{ $totalBuku > 0 ? round(($totalBuku/100),1) : 0 }}%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="bg-info bg-opacity-10 rounded-circle p-2 mb-2 d-inline-block">
                                <i class="fas fa-users text-info fs-6"></i>
                            </div>
                            <h6 class="text-muted mb-0 small">Total User</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($totalUser) }}</h3>
                        </div>
                        <div class="text-end">
                            <small class="text-success">+12%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="bg-warning bg-opacity-10 rounded-circle p-2 mb-2 d-inline-block">
                                <i class="fas fa-hand-holding-heart text-warning fs-6"></i>
                            </div>
                            <h6 class="text-muted mb-0 small">Peminjaman</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($totalPeminjaman) }}</h3>
                        </div>
                        <div class="text-end">
                            <small class="text-warning">Menunggu: {{ $peminjamanMenunggu }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="bg-danger bg-opacity-10 rounded-circle p-2 mb-2 d-inline-block">
                                <i class="fas fa-money-bill-wave text-danger fs-6"></i>
                            </div>
                            <h6 class="text-muted mb-0 small">Pendapatan Denda</h6>
                            <h3 class="fw-bold mb-0 fs-6">Rp {{ number_format($totalPendapatanDenda, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik & Kapasitas Etalase - 50:50 SAMA LEBAR -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3 px-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-chart-line text-success me-1"></i>Grafik Peminjaman 6 Bulan Terakhir
                    </h6>
                </div>
                <div class="card-body p-3">
                    <canvas id="peminjamanChart" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3 px-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-store text-success me-1"></i>Kapasitas Etalase
                    </h6>
                </div>
                <div class="card-body p-3">
                    <!-- Progress Bar Utama -->
                    <div class="text-center mb-3">
                        <div class="progress" style="height: 25px; border-radius: 20px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                 style="width: {{ $persentaseKapasitas ?? 0 }}%; border-radius: 20px;">
                                {{ $persentaseKapasitas ?? 0 }}%
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Kapasitas -->
                    <div class="row text-center mb-3 g-2">
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-2">
                                <small class="text-muted">Total Kapasitas</small>
                                <h6 class="fw-bold mb-0">{{ number_format($totalKapasitas ?? 0) }}</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-2">
                                <small class="text-muted">Terisi</small>
                                <h6 class="fw-bold text-success mb-0">{{ number_format($totalTerisi ?? 0) }}</h6>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Setiap Etalase -->
                    <div class="mt-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>Nama Rak</th>
                                        <th class="text-center">Kapasitas</th>
                                        <th class="text-center">Terisi</th>
                                        <th class="text-center">Sisa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($etalaseDetails) && count($etalaseDetails) > 0)
                                        @foreach($etalaseDetails as $etalase)
                                        <tr>
                                            <td class="small">
                                                <i class="fas fa-archive text-success me-1"></i>
                                                {{ $etalase['nama_rak'] }} (Baris {{ $etalase['baris'] }})
                                            </td>
                                            <td class="text-center small">{{ number_format($etalase['kapasitas']) }}</td>
                                            <td class="text-center small">
                                                <span class="text-success">{{ number_format($etalase['terisi']) }}</span>
                                            </td>
                                            <td class="text-center small">
                                                @if($etalase['sisa'] <= 0)
                                                    <span class="text-danger">Penuh</span>
                                                @elseif($etalase['sisa'] <= 10)
                                                    <span class="text-warning">{{ number_format($etalase['sisa']) }}</span>
                                                @else
                                                    <span class="text-info">{{ number_format($etalase['sisa']) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4" class="text-center text-muted small py-2">
                                                <i class="fas fa-store me-1"></i>Belum ada data etalase
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                                @if(isset($etalaseDetails) && count($etalaseDetails) > 0)
                                <tfoot class="table-light">
                                    <tr>
                                        <th class="small">Total</th>
                                        <th class="text-center small">{{ number_format($totalKapasitas ?? 0) }}</th>
                                        <th class="text-center small text-success">{{ number_format($totalTerisi ?? 0) }}</th>
                                        <th class="text-center small">{{ number_format(($totalKapasitas ?? 0) - ($totalTerisi ?? 0)) }}</th>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Buku Populer & Stok Menipis -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-3 px-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-fire text-danger me-1"></i>Buku Terpopuler
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-2 small">Judul Buku</th>
                                    <th class="border-0 py-2 small">Genre</th>
                                    <th class="border-0 py-2 text-center" width="80">Like</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bukuTerpopuler as $b)
                                <tr>
                                    <td class="small">{{ \Illuminate\Support\Str::limit($b->judul, 30) }}</td>
                                    <td class="small">
                                        <!-- 🔥 PERUBAHAN: Tampilkan multiple genre -->
                                        @foreach($b->kategoris as $kat)
                                            <span class="badge bg-success bg-opacity-10 text-success me-1">{{ $kat->nama_kategori }}</span>
                                        @endforeach
                                        @if($b->kategoris->isEmpty())
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">
                                            <i class="fas fa-heart me-1 fa-xs"></i> {{ $b->likes_count }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-3 text-muted small">Belum ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-3 px-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-exclamation-triangle text-warning me-1"></i>Stok Buku Menipis
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-2 small">Judul Buku</th>
                                    <th class="border-0 py-2 small">Genre</th>
                                    <th class="border-0 py-2 text-center" width="80">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stokMenipis as $b)
                                <tr>
                                    <td class="small">{{ \Illuminate\Support\Str::limit($b->judul, 30) }}</td>
                                    <td class="small">
                                        <!-- 🔥 PERUBAHAN: Tampilkan multiple genre -->
                                        @foreach($b->kategoris as $kat)
                                            <span class="badge bg-success bg-opacity-10 text-success me-1">{{ $kat->nama_kategori }}</span>
                                        @endforeach
                                        @if($b->kategoris->isEmpty())
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">
                                            <i class="fas fa-database me-1 fa-xs"></i> {{ $b->stok }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted small">Semua stok aman</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peminjaman Terbaru & Testimoni -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-3 px-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-clock text-success me-1"></i>Peminjaman Terbaru
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-2 small">Kode</th>
                                    <th class="border-0 py-2 small">User</th>
                                    <th class="border-0 py-2 text-center" width="80">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjamanTerbaru as $p)
                                <tr>
                                    <td class="small fw-semibold">{{ $p->kode_peminjaman }}</td>
                                    <td class="small">{{ $p->user->username }}</td>
                                    <td class="text-center">
                                        @if($p->status == 'menunggu')
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">Menunggu</span>
                                        @elseif($p->status == 'disetujui')
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">Disetujui</span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">{{ $p->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted small">Belum ada peminjaman</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-3 px-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-star text-warning me-1"></i>Testimoni Terbaru
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-2 small">User</th>
                                    <th class="border-0 py-2 text-center" width="80">Rating</th>
                                    <th class="border-0 py-2 small">Pesan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($testimoniTerbaru as $t)
                                <tr>
                                    <td class="small">{{ $t->user->username }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-0">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $t->rating)
                                                    <i class="fas fa-star text-warning fa-xs"></i>
                                                @else
                                                    <i class="far fa-star text-muted fa-xs"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="small text-muted">{{ \Illuminate\Support\Str::limit($t->message, 25) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted small">Belum ada testimoni</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Grafik Peminjaman
    const ctx = document.getElementById('peminjamanChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($bulanLabels ?? []) !!},
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: {!! json_encode($peminjamanPerBulan ?? []) !!},
                borderColor: '#2D6A4F',
                backgroundColor: 'rgba(45, 106, 79, 0.05)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#2D6A4F',
                pointBorderColor: '#fff',
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top', labels: { boxWidth: 10, font: { size: 10 } } }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 9 } } },
                x: { ticks: { font: { size: 9 } } }
            }
        }
    });
</script>

@endsection