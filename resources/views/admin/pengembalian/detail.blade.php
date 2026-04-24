@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-receipt text-success me-2"></i>Detail Pengembalian Buku
            </h2>
            <p class="text-muted small mb-0">Informasi lengkap pengembalian buku</p>
        </div>
        <a href="/admin/pengembalian" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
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

    <!-- Info Peminjaman Card dengan Foto User -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-success text-white border-0 rounded-top-4 py-3">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-info-circle me-2"></i>Informasi Peminjaman
            </h5>
        </div>
        <div class="card-body p-4">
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

            <div class="row g-4 align-items-center">
                <!-- Foto User -->
                <div class="col-md-3 text-center">
                    @if($p->user && $p->user->image)
                        <img src="{{ asset('uploads/users/'.$p->user->image) }}"
                             class="rounded-circle shadow-lg border border-3 border-white"
                             style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="rounded-circle shadow-lg d-flex align-items-center justify-content-center mx-auto border border-3 border-white text-white fw-bold"
                             style="width: 100px; height: 100px; background-color: {{ $bgHex }}; font-size: 40px;">
                            {{ $inisial }}
                        </div>
                    @endif
                    <div class="mt-3">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                            <i class="fas fa-user-check me-1"></i>{{ $p->user->role ?? 'User' }}
                        </span>
                    </div>
                </div>

                <!-- Informasi User -->
                <div class="col-md-9">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-user text-success fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Nama User</small>
                                    <span class="fw-semibold">{{ $p->user->username ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-envelope text-success fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Email</small>
                                    <span class="fw-semibold">{{ $p->user->email ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-phone text-success fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">No Telepon</small>
                                    <span class="fw-semibold">{{ $p->user->no_tlpn ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-barcode text-success fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Kode Peminjaman</small>
                                    <span class="fw-semibold small">{{ $p->kode_peminjaman }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-calendar-plus text-info fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Tanggal Pinjam</small>
                                    <span class="fw-semibold">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-calendar-times text-warning fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Jatuh Tempo</small>
                                    <span class="fw-semibold">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-calendar-check text-success fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Dikembalikan</small>
                                    <span class="fw-semibold text-success">{{ \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali_real)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 justify-content-center">
                                <div class="bg-{{ $p->pengembalian->total_denda > 0 ? 'danger' : 'success' }} bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-clock text-{{ $p->pengembalian->total_denda > 0 ? 'danger' : 'success' }} fs-4"></i>
                                </div>
                                <div class="text-center">
                                    <small class="text-muted d-block">Status Pengembalian</small>
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i> Selesai
                                    </span>
                                    @if($p->pengembalian->total_denda > 0)
                                        <small class="text-danger d-block mt-1">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Denda dikenakan
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= TAMBAHAN INFORMASI DENDA & KETERLAMBATAN ================= -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-info text-white border-0 rounded-top-4 py-3">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-calculator me-2"></i>Rincian Perhitungan Denda
            </h5>
        </div>
        <div class="card-body p-4">
            @php
                $jatuhTempo = \Carbon\Carbon::parse($p->tanggal_kembali);
                $kembaliReal = \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali_real);
                $telatHari = 0;
                $dendaTelat = 0;

                if ($kembaliReal->gt($jatuhTempo)) {
                    $telatHari = $kembaliReal->diffInDays($jatuhTempo);
                    $dendaTelat = $telatHari * 5000;
                }

                $dendaKondisi = 0;
                $dendaManual = 0;

                foreach($p->pengembalian->detail as $d) {
                    if ($d->kondisi == 'rusak') $dendaKondisi += 5000;
                    if ($d->kondisi == 'hilang') $dendaKondisi += 50000;

                    $dendaManualPerBuku = $d->denda - ($dendaTelat / count($p->pengembalian->detail)) - ($d->kondisi == 'rusak' ? 5000 : ($d->kondisi == 'hilang' ? 50000 : 0));
                    if ($dendaManualPerBuku > 0) {
                        $dendaManual += $dendaManualPerBuku;
                    }
                }
            @endphp

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bg-light border-0 rounded-4 h-100">
                        <div class="card-body text-center p-4">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-clock text-warning fs-3"></i>
                            </div>
                            <h6 class="fw-bold mb-2">Denda Keterlambatan</h6>
                            <p class="small text-muted mb-2">Rp 5.000 per hari</p>
                            @if($telatHari > 0)
                                <span class="badge bg-danger mb-2">Terlambat {{ $telatHari }} hari</span>
                                <h4 class="fw-bold text-danger mb-0">Rp {{ number_format($dendaTelat, 0, ',', '.') }}</h4>
                                <small class="text-muted">{{ $telatHari }} × Rp 5.000</small>
                            @else
                                <span class="badge bg-success">Tepat waktu</span>
                                <h4 class="fw-bold text-success mb-0">Rp 0</h4>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light border-0 rounded-4 h-100">
                        <div class="card-body text-center p-4">
                            <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-book text-danger fs-3"></i>
                            </div>
                            <h6 class="fw-bold mb-2">Denda Kondisi Buku</h6>
                            <p class="small text-muted mb-2">Rusak: 50% Harga | Hilang: 100% Harga</p>
                            <h4 class="fw-bold text-danger mb-0">Rp {{ number_format($dendaKondisi, 0, ',', '.') }}</h4>
                            <small class="text-muted">Dari {{ $p->pengembalian->detail->count() }} buku</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light border-0 rounded-4 h-100">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-hand-holding-usd text-success fs-3"></i>
                            </div>
                            <h6 class="fw-bold mb-2">Total Denda</h6>
                            <p class="small text-muted mb-2">Keseluruhan denda</p>
                            <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($p->pengembalian->total_denda, 0, ',', '.') }}</h4>
                            <small class="text-muted">Total yang harus dibayar</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= END RINCIAN DENDA ================= -->

    <!-- Tabel Detail Buku -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-book me-2 text-success"></i>Daftar Buku yang Dikembalikan
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 py-3">Buku</th>
                            <th class="border-0 py-3 text-center" width="150">Kondisi</th>
                            <th class="border-0 py-3 text-center" width="150">Denda</th>
                            <th class="border-0 py-3 text-center" width="200">Keterangan Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($p->pengembalian->detail as $d)
                        @php
                            $cover = $d->buku->foto ? asset('cover/'.$d->buku->foto) : 'https://via.placeholder.com/60x80?text=No+Cover';

                            $genreNames = $d->buku->kategoris->pluck('nama_kategori')->implode(', ');
                            if (empty($genreNames)) $genreNames = '-';

                            if ($d->kondisi == 'baik') {
                                $badgeClass = 'bg-success bg-opacity-10 text-success';
                                $iconClass = 'fa-check-circle';
                                $label = 'Baik';
                            } elseif ($d->kondisi == 'rusak') {
                                $badgeClass = 'bg-warning bg-opacity-10 text-warning';
                                $iconClass = 'fa-exclamation-triangle';
                                $label = 'Rusak';
                            } else {
                                $badgeClass = 'bg-danger bg-opacity-10 text-danger';
                                $iconClass = 'fa-times-circle';
                                $label = 'Hilang';
                            }

                            $keterangan = [];
                            if ($d->kondisi == 'rusak') $keterangan[] = "Rusak (50% dari harga)";
                            if ($d->kondisi == 'hilang') $keterangan[] = "Hilang (100% dari harga)";
                            if (empty($keterangan)) $keterangan[] = "Tidak ada denda kondisi";
                        @endphp
                        <tr>
                            <td style="min-width: 300px;">
                                <div class="d-flex gap-3 align-items-start">
                                    @if($d->buku->foto)
                                        <img src="{{ asset('cover/'.$d->buku->foto) }}"
                                             class="rounded-3 shadow-sm"
                                             style="width: 60px; height: 80px; object-fit: cover; border: 1px solid #e0e0e0;">
                                    @else
                                        <div class="rounded-3 bg-light shadow-sm d-flex align-items-center justify-content-center flex-shrink-0"
                                             style="width: 60px; height: 80px; border: 1px solid #e0e0e0;">
                                            <i class="fas fa-book text-muted fs-4"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $d->buku->judul }}</h6>
                                        <div class="small text-muted">
                                            <div><i class="fas fa-tag me-1"></i> Genre: {{ $genreNames }}</div>
                                            <div><i class="fas fa-barcode me-1"></i> ISBN: {{ $d->buku->isbn ?? '-' }}</div>
                                            <div><i class="fas fa-store me-1"></i> Etalase: {{ $d->buku->etalase->nama_rak ?? '-' }} (Baris {{ $d->buku->etalase->baris ?? '-' }})</div>
                                            <div><i class="fas fa-money-bill-wave me-1"></i> Harga: Rp {{ number_format($d->buku->harga ?? 0, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill">
                                    <i class="fas {{ $iconClass }} me-1"></i>{{ $label }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold text-danger">
                                    Rp {{ number_format($d->denda, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <small class="text-muted">
                                    {{ implode(' + ', $keterangan) }}
                                </small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Ringkasan Pembayaran dengan Tombol Konfirmasi -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 text-center">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-money-bill-wave text-danger fs-2"></i>
                    </div>
                    <small class="text-muted">Total Denda</small>
                    <h2 class="fw-bold text-danger mb-0">
                        Rp {{ number_format($p->pengembalian->total_denda, 0, ',', '.') }}
                    </h2>
                    <small class="text-muted mt-2 d-block">
                        *Sudah termasuk semua jenis denda
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <span class="text-muted">Metode Pembayaran</span>
                        <span class="fw-bold">
                            @if($p->pengembalian->metode_pembayaran == 'cash')
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                    <i class="fas fa-money-bill me-1"></i> CASH (Tunai)
                                </span>
                            @else
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                    <i class="fas fa-qrcode me-1"></i> QRIS (Digital)
                                </span>
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <span class="text-muted">Tanggal Pengembalian</span>
                        <span class="fw-semibold">
                            {{ \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali_real)->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <span class="text-muted">Status Pembayaran</span>
                        <span>
                            @if($p->pengembalian->payment_status == 'paid')
                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    <i class="fas fa-check-circle me-1"></i> LUNAS
                                </span>
                            @elseif($p->pengembalian->payment_status == 'pending' && $p->pengembalian->total_denda > 0)
                                <span class="badge bg-warning rounded-pill px-3 py-2">
                                    <i class="fas fa-clock me-1"></i> BELUM BAYAR
                                </span>
                            @elseif($p->pengembalian->total_denda == 0)
                                <span class="badge bg-info rounded-pill px-3 py-2">
                                    <i class="fas fa-info-circle me-1"></i> GRATIS (Tidak Ada Denda)
                                </span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                    <i class="fas fa-minus-circle me-1"></i> -
                                </span>
                            @endif
                        </span>
                    </div>

                    <!-- 🔥 TOMBOL KONFIRMASI PEMBAYARAN CASH 🔥 -->
                    @if($p->pengembalian->payment_status != 'paid' && $p->pengembalian->total_denda > 0)
                    <div class="mt-3">
                        <form method="POST" action="{{ route('pengembalian.confirmPayment', $p->pengembalian->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 rounded-pill py-2"
                                    onclick="return confirm('Apakah Anda yakin user sudah membayar cash sebesar Rp {{ number_format($p->pengembalian->total_denda, 0, ',', '.') }}?\n\nPastikan pembayaran sudah diterima sebelum mengkonfirmasi!')">
                                <i class="fas fa-check-circle me-2"></i>Konfirmasi Pembayaran Cash
                            </button>
                        </form>
                        <small class="text-muted d-block text-center mt-2">
                            <i class="fas fa-info-circle me-1"></i> Klik tombol di atas setelah user membayar cash
                        </small>
                    </div>
                    @elseif($p->pengembalian->payment_status == 'paid')
                    <div class="mt-3">
                        <div class="alert alert-success rounded-3 mb-0 text-center">
                            <i class="fas fa-check-circle me-2"></i> Pembayaran sudah dikonfirmasi LUNAS
                            <br>
                            <small class="text-muted">Dikonfirmasi pada: {{ $p->pengembalian->updated_at->translatedFormat('d F Y H:i') }}</small>
                        </div>
                    </div>
                    @elseif($p->pengembalian->total_denda == 0)
                    <div class="mt-3">
                        <div class="alert alert-info rounded-3 mb-0 text-center">
                            <i class="fas fa-info-circle me-2"></i> Tidak ada denda, otomatis LUNAS
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bukti Pembayaran QRIS (tidak akan muncul karena cash) -->
    @if($p->pengembalian->bukti_pembayaran)
    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-image me-2 text-success"></i>Bukti Pembayaran QRIS
            </h5>
        </div>
        <div class="card-body p-4 text-center">
            <a href="{{ asset('uploads/bukti/'.$p->pengembalian->bukti_pembayaran) }}" target="_blank">
                <img src="{{ asset('uploads/bukti/'.$p->pengembalian->bukti_pembayaran) }}"
                     class="img-fluid rounded-3 shadow-sm"
                     style="max-width: 300px; max-height: 300px; object-fit: cover; border: 1px solid #e0e0e0;">
            </a>
            <p class="text-muted small mt-2">
                <i class="fas fa-info-circle me-1"></i> Klik gambar untuk memperbesar
            </p>
        </div>
    </div>
    @endif

</div>

@endsection