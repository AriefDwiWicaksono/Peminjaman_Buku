@extends('layouts.admin')

@section('content')
<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-undo-alt text-success me-2"></i>Manajemen Pengembalian Buku
            </h2>
            <p class="text-muted small mb-0">Kelola pengembalian buku perpustakaan</p>
        </div>

        <div class="d-flex gap-2">
            <!-- Export Excel -->
            <form method="GET" action="{{ route('pengembalian.export') }}">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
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
            <form method="GET" action="/admin/pengembalian" class="row g-3 align-items-end">
                <div class="col-md-3">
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
                        <i class="fas fa-credit-card me-1 text-success"></i>Status Bayar
                    </label>
                    <select name="payment_status" class="form-select">
                        <option value="">Semua</option>
                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Lunas</option>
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
                <div class="col-md-1 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="/admin/pengembalian" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-undo"></i>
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

    <!-- Tabel Pengembalian -->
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
                            <th class="border-0 py-3 text-center">Tanggal Pinjam</th>
                            <th class="border-0 py-3 text-center">Jatuh Tempo</th>
                            <th class="border-0 py-3 text-center">Tanggal Dikembalikan</th>
                            <th class="border-0 py-3 text-center">Status</th>
                            <th class="border-0 py-3 text-center">Status Bayar</th>
                            <th class="border-0 py-3 text-center" width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $i => $p)
                        @php
                            $today = now()->startOfDay();
                            $jatuhTempo = \Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay();

                            $isLate = $today->gt($jatuhTempo) && $p->status != 'selesai';
                            $isHMinus1 = $today->copy()->addDay()->equalTo($jatuhTempo);
                            $isToday = $today->equalTo($jatuhTempo);

                            $statusMap = [
                                'menunggu' => ['label' => 'Menunggu', 'color' => 'secondary', 'icon' => 'fa-clock'],
                                'disetujui' => ['label' => 'Dipinjam', 'color' => 'primary', 'icon' => 'fa-book'],
                                'pengajuan' => ['label' => 'Menunggu Konfirmasi', 'color' => 'warning', 'icon' => 'fa-hourglass-half'],
                                'terlambat' => ['label' => 'Terlambat', 'color' => 'danger', 'icon' => 'fa-exclamation-triangle'],
                                'selesai' => ['label' => 'Selesai', 'color' => 'success', 'icon' => 'fa-check-circle'],
                            ];

                            $status = $statusMap[$p->status] ?? ['label' => ucfirst($p->status), 'color' => 'secondary', 'icon' => 'fa-question-circle'];
                            $rowClass = '';

                            // Persiapan untuk foto inisial
                            $username = $p->user->username ?? '-';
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

                            // Mapping warna Bootstrap ke HEX
                            $bgHex = '#198754'; // default success
                            if ($bgColor == 'primary') $bgHex = '#0d6efd';
                            if ($bgColor == 'danger') $bgHex = '#dc3545';
                            if ($bgColor == 'warning') $bgHex = '#ffc107';
                            if ($bgColor == 'info') $bgHex = '#0dcaf0';
                            if ($bgColor == 'dark') $bgHex = '#212529';

                            // Format tanggal dikembalikan
                            $tanggalDikembalikan = $p->pengembalian ? \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali_real)->format('d/m/Y') : '-';

                            // Status Pembayaran
                            $paymentStatus = $p->pengembalian ? $p->pengembalian->payment_status : null;
                            $paymentLabel = '';
                            $paymentColor = '';
                            $paymentIcon = '';

                            if ($paymentStatus == 'paid') {
                                $paymentLabel = 'LUNAS';
                                $paymentColor = 'success';
                                $paymentIcon = 'fa-check-circle';
                            } elseif ($paymentStatus == 'pending' && $p->pengembalian && $p->pengembalian->total_denda > 0) {
                                $paymentLabel = 'BELUM BAYAR';
                                $paymentColor = 'warning';
                                $paymentIcon = 'fa-clock';
                            } elseif ($p->pengembalian && $p->pengembalian->total_denda == 0) {
                                $paymentLabel = 'GRATIS';
                                $paymentColor = 'info';
                                $paymentIcon = 'fa-info-circle';
                            } else {
                                $paymentLabel = '-';
                                $paymentColor = 'secondary';
                                $paymentIcon = 'fa-minus-circle';
                            }
                        @endphp

                        <tr class="{{ $rowClass }}">
                            <td class="text-center fw-semibold">{{ $i + $data->firstItem() }}</td>

                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                    <i class="fas fa-barcode me-1"></i>{{ $p->kode_peminjaman }}
                                </span>
                            </td>

                            <!-- Foto User -->
                            <td class="text-center">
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

                            <!-- Tanggal Pinjam -->
                            <td class="text-center">
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                    <i class="fas fa-calendar-plus me-1"></i>
                                    {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}
                                </span>
                            </td>

                            <!-- Jatuh Tempo -->
                            <td class="text-center">
                                @php
                                    $jatuhTempoCarbon = \Carbon\Carbon::parse($p->tanggal_kembali);
                                    $isOverdue = $today->gt($jatuhTempoCarbon) && $p->status != 'selesai';
                                @endphp
                                <span class="badge {{ $isOverdue ? 'bg-danger' : 'bg-warning' }} bg-opacity-10 {{ $isOverdue ? 'text-danger' : 'text-warning' }} px-3 py-2">
                                    <i class="fas fa-calendar-times me-1"></i>
                                    {{ $jatuhTempoCarbon->format('d/m/Y') }}
                                </span>
                                @if($isOverdue && $p->status != 'selesai')
                                    <br><small class="text-danger fw-semibold">
                                        Terlambat {{ $today->diffInDays($jatuhTempoCarbon) }} hari
                                    </small>
                                @endif
                            </td>

                            <!-- Tanggal Dikembalikan -->
                            <td class="text-center">
                                @if($p->pengembalian)
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                        <i class="fas fa-calendar-check me-1"></i>
                                        {{ $tanggalDikembalikan }}
                                    </span>
                                    @php
                                        $kembaliReal = \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali_real);
                                        if ($kembaliReal->gt($jatuhTempoCarbon)) {
                                            $telatHari = $kembaliReal->diffInDays($jatuhTempoCarbon);
                                            echo "<br><small class='text-danger'>Telat {$telatHari} hari</small>";
                                        } elseif ($kembaliReal->eq($jatuhTempoCarbon)) {
                                            echo "<br><small class='text-success'>Tepat waktu</small>";
                                        }
                                    @endphp
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                        <i class="fas fa-minus-circle me-1"></i>
                                        Belum dikembalikan
                                    </span>
                                @endif
                            </td>

                            <!-- Status Peminjaman -->
                            <td class="text-center">
                                <span class="badge bg-{{ $status['color'] }} bg-opacity-10 text-{{ $status['color'] }} px-3 py-2">
                                    <i class="fas {{ $status['icon'] }} me-1"></i>{{ $status['label'] }}
                                </span>

                                @if($p->status != 'selesai')
                                    @if($isHMinus1)
                                        <br><small class="text-purple mt-1 d-block"><i class="fas fa-bell me-1"></i>H-1 Reminder</small>
                                    @endif
                                    @if($isToday)
                                        <br><small class="text-warning mt-1 d-block"><i class="fas fa-hourglass-half me-1"></i>Jatuh Tempo Hari Ini</small>
                                    @endif
                                    @if($isLate)
                                        <br><small class="text-danger mt-1 d-block"><i class="fas fa-exclamation-circle me-1"></i>Terlambat</small>
                                    @endif
                                @endif
                            </td>

                            <!-- Status Pembayaran (BARU) -->
                            <td class="text-center">
                                @if($p->pengembalian)
                                    <span class="badge bg-{{ $paymentColor }} bg-opacity-10 text-{{ $paymentColor }} px-3 py-2">
                                        <i class="fas {{ $paymentIcon }} me-1"></i>{{ $paymentLabel }}
                                    </span>
                                    @if($paymentStatus == 'pending' && $p->pengembalian->total_denda > 0)
                                        <br><small class="text-warning mt-1 d-block">
                                            <i class="fas fa-money-bill-wave me-1"></i>Menunggu pembayaran cash
                                        </small>
                                    @endif
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                        <i class="fas fa-minus-circle me-1"></i>-
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    @if(!$p->pengembalian)
                                        <a href="{{ route('pengembalian.form', $p->id) }}"
                                           class="btn btn-success btn-sm rounded-pill px-3">
                                            <i class="fas fa-tools me-1"></i>Proses
                                        </a>
                                    @else
                                        <a href="{{ route('pengembalian.detail', $p->id) }}"
                                           class="btn btn-info btn-sm rounded-pill px-3 text-white">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="fas fa-undo-alt fa-3x mb-3 d-block"></i>
                                Tidak ada data pengembalian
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
        <!-- Info -->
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

        <!-- Pagination -->
        @if($data->hasPages())
            <div class="d-flex gap-1">
                {{-- Previous --}}
                <a href="{{ $data->previousPageUrl() }}"
                   class="btn btn-sm rounded-pill px-3 {{ $data->onFirstPage() ? 'btn-light text-muted disabled' : 'btn-outline-success' }}"
                   {{ $data->onFirstPage() ? 'disabled' : '' }}>
                    <i class="fas fa-arrow-left me-1"></i>
                    <span class="d-none d-sm-inline">Prev</span>
                </a>

                {{-- Pages (only on desktop) --}}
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

                {{-- Current page info (mobile) --}}
                <div class="d-md-none px-2">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                        {{ $data->currentPage() }} / {{ $data->lastPage() }}
                    </span>
                </div>

                {{-- Next --}}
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
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // SweetAlert Sukses
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 4000,
            toast: true,
            position: 'top-end',
            showConfirmButton: false
        });
    @endif

    // SweetAlert Error
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: "{{ session('error') }}",
            timer: 4000,
            toast: true,
            position: 'top-end',
            showConfirmButton: false
        });
    @endif
</script>
@endsection