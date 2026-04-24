@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-undo-alt text-success me-2"></i>Proses Pengembalian Buku
            </h2>
            <p class="text-muted small mb-0">Konfirmasi pengembalian buku dan hitung denda</p>
        </div>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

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

                <div class="col-md-9">
                    <div class="row g-4">
                        <div class="col-md-4">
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
                        <div class="col-md-4">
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
                        <div class="col-md-4">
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-barcode text-warning fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Kode Peminjaman</small>
                                    <span class="fw-semibold">{{ $p->kode_peminjaman }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-calendar-alt text-warning fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Jatuh Tempo</small>
                                    <span class="fw-semibold">{{ $p->tanggal_kembali }} <span class="text-danger">(Jam 17:00 WIB)</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-clock text-danger fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Status Peminjaman</small>
                                    @php
                                        $now = new DateTime();
                                        $jatuhTempo = new DateTime($p->tanggal_kembali . ' 17:00:00');
                                        $isLate = $now > $jatuhTempo;
                                    @endphp
                                    @if($isLate)
                                        <span class="badge bg-danger rounded-pill px-3 py-2">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Terlambat
                                        </span>
                                        @php
                                            $todayDate = new DateTime($p->tanggal_kembali);
                                            $nowDate = new DateTime();
                                            $telatHari = $nowDate->diff($todayDate)->days;
                                            if ($nowDate->format('Y-m-d') == $todayDate->format('Y-m-d')) {
                                                $telatHari = 1;
                                            }
                                        @endphp
                                        <small class="text-danger d-block mt-1">
                                            <i class="fas fa-calendar-times me-1"></i>Terlambat {{ $telatHari }} hari
                                        </small>
                                    @else
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i>Tepat Waktu
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Denda -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-info text-white border-0 rounded-top-4 py-3">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-info-circle me-2"></i>Informasi Denda & Ketentuan
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-clock text-warning fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-2">Denda Keterlambatan</h6>
                            <p class="text-muted small mb-1">
                                <strong>Rp 5.000 per HARI</strong> (Flat untuk seluruh peminjaman)<br>
                                <small class="text-info">💡 Dihitung sekali untuk semua buku yang dipinjam</small>
                            </p>
                            @php
                                $now2 = new DateTime();
                                $jatuhTempo2 = new DateTime($p->tanggal_kembali . ' 17:00:00');
                                $telatHari2 = 0;
                                $dendaTelat2 = 0;
                                if ($now2 > $jatuhTempo2) {
                                    if ($now2->format('Y-m-d') == $p->tanggal_kembali) {
                                        $telatHari2 = 1;
                                    } else {
                                        $todayDate2 = new DateTime($p->tanggal_kembali);
                                        $telatHari2 = $now2->diff($todayDate2)->days;
                                    }
                                    $dendaTelat2 = $telatHari2 * 5000;
                                }
                            @endphp
                            @if($telatHari2 > 0)
                                <span class="badge bg-danger">
                                    ⚠️ Terlambat {{ $telatHari2 }} hari × Rp 5.000 = Rp {{ number_format($dendaTelat2, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="badge bg-success">✅ Belum terlambat</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-book text-danger fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-2">Denda Kondisi Buku</h6>
                            <p class="text-muted small mb-1">
                                🟢 Baik: Rp 0 (0%)<br>
                                🟡 Rusak: 50% dari harga buku<br>
                                🔴 Hilang: 100% dari harga buku
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-money-bill-wave text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-2">Metode Pembayaran</h6>
                            <p class="text-muted small mb-1">
                                💵 Cash: Pembayaran tunai langsung ke petugas<br>
                                <small class="text-success">✅ Pemesanan akan langsung selesai</small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-warning mt-4 mb-0 rounded-3">
                <div class="d-flex gap-3 align-items-center">
                    <i class="fas fa-exclamation-triangle fs-3"></i>
                    <div>
                        <strong class="d-block mb-1">⚠️ Peringatan Penting!</strong>
                        <small>
                            • Setelah pengembalian diproses, data <strong>TIDAK DAPAT DIUBAH</strong><br>
                            • Pastikan kondisi buku sudah sesuai sebelum menyimpan<br>
                            • Denda kondisi dihitung berdasarkan <strong>HARGA BUKU</strong> (Rusak 50%, Hilang 100%)<br>
                            • Denda keterlambatan <strong>FLAT</strong> Rp 5.000/hari untuk SEMUA buku<br>
                            • Batas waktu pengembalian adalah <strong>JAM 17:00 SORE</strong><br>
                            • Pembayaran denda dilakukan secara <strong>CASH (TUNAI)</strong> kepada petugas perpustakaan
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pengembalian -->
    <form method="POST" action="/admin/pengembalian/proses/{{ $p->id }}">
        @csrf
        <input type="hidden" name="metode_pembayaran" value="cash">

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-book me-2 text-success"></i>Daftar Buku
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 py-3">Buku</th>
                                <th class="border-0 py-3 text-center" width="180">Harga Buku</th>
                                <th class="border-0 py-3 text-center" width="150">Kondisi</th>
                                <th class="border-0 py-3 text-center" width="200">Denda Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($p->detail as $d)
                            @php
                                $hargaBuku = $d->buku->harga ?? 0;
                                $genreNames = $d->buku->kategoris->pluck('nama_kategori')->implode(', ');
                                if (empty($genreNames)) $genreNames = '-';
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
                                                <div><i class="fas fa-store me-1"></i> Etalase: {{ $d->buku->etalase->nama_rak ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="fw-bold text-primary">
                                        Rp {{ number_format($hargaBuku, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <select name="kondisi[{{ $d->buku_id }}]"
                                            class="form-select form-select-sm kondisi rounded-pill"
                                            data-id="{{ $d->buku_id }}"
                                            data-harga="{{ $hargaBuku }}"
                                            style="width: 130px; margin: 0 auto;">
                                        <option value="baik">Baik (0%)</option>
                                        <option value="rusak">Rusak (50%)</option>
                                        <option value="hilang">Hilang (100%)</option>
                                    </select>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="fw-bold text-danger" id="kondisi-denda-{{ $d->buku_id }}">Rp 0</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Total Denda & Pembayaran Cash -->
        <div class="row g-4">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                                <i class="fas fa-money-bill-wave text-danger fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-1">Total Denda</h5>
                            <p class="text-muted small">Rincian denda yang harus dibayar</p>
                        </div>

                        <!-- Rincian Denda -->
                        <div class="border-top pt-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">
                                    <i class="fas fa-clock me-1"></i>Denda Keterlambatan
                                </span>
                                <span class="fw-semibold" id="dendaTelatDisplay">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">
                                    <i class="fas fa-book me-1"></i>Denda Kondisi Buku
                                </span>
                                <span class="fw-semibold" id="dendaKondisiDisplay">Rp 0</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">
                                    <i class="fas fa-total me-1"></i>TOTAL
                                </span>
                                <span class="fw-bold text-danger fs-4" id="totalDenda">Rp 0</span>
                            </div>
                        </div>

                        <!-- Info Tambahan -->
                        <div class="alert alert-light border rounded-3 mb-0" id="infoTelatBox">
                            <small class="text-muted" id="infoTelatText">
                                <i class="fas fa-info-circle me-1"></i>Menghitung denda...
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                                <i class="fas fa-hand-holding-usd text-success fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-1">Pembayaran Cash</h5>
                            <p class="text-muted small">Pembayaran tunai langsung ke petugas</p>
                        </div>

                        <!-- Alert Cash Payment -->
                        <div class="alert alert-success rounded-3 mb-4">
                            <div class="d-flex gap-3 align-items-center">
                                <i class="fas fa-money-bill-wave fs-3"></i>
                                <div>
                                    <strong class="d-block mb-1">💵 Metode Pembayaran: CASH</strong>
                                    <small class="d-block">
                                        User akan membayar denda secara tunai<br>
                                        langsung kepada petugas perpustakaan.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Tambahan -->
                        <div class="alert alert-info rounded-3">
                            <div class="d-flex gap-2">
                                <i class="fas fa-info-circle mt-1"></i>
                                <div>
                                    <strong>Petunjuk:</strong>
                                    <ul class="small mb-0 mt-2 ps-3">
                                        <li>Konfirmasi jumlah denda kepada user</li>
                                        <li>Terima pembayaran tunai sesuai total denda</li>
                                        <li>Setelah pembayaran diterima, klik tombol "Simpan Pengembalian"</li>
                                        <li>Sistem akan otomatis mencatat pengembalian sebagai LUNAS</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Status Pembayaran -->
                        <div class="alert alert-secondary rounded-3 mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-check-circle text-success me-1"></i>
                                    Status Pembayaran:
                                </span>
                                <span class="badge bg-success px-3 py-2">
                                    <i class="fas fa-check me-1"></i>AKAN DIBAYAR CASH
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Submit -->
        <div class="d-flex justify-content-end gap-3 mt-4">
            <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                <i class="fas fa-times me-2"></i>Batal
            </a>
            <button type="submit" class="btn btn-success rounded-pill px-5 py-2">
                <i class="fas fa-save me-2"></i>Proses Pengembalian & Catat Pembayaran Cash
            </button>
        </div>
    </form>
</div>

<script>
// ==================== DATA DARI SERVER ====================
// 🔥 PERBAIKAN: Gunakan batas waktu jam 17:00
let batasJam = "17:00:00";
let jatuhTempo = new Date("{{ $p->tanggal_kembali }} " + batasJam);
let today = new Date();

// 🔥 JANGAN setHours ke 0, biarkan dengan jam sekarang
// Hapus baris berikut:
// jatuhTempo.setHours(0, 0, 0, 0);
// today.setHours(0, 0, 0, 0);

let telatHari = 0;
let dendaTelat = 0;

// 🔥 Cek keterlambatan berdasarkan datetime (termasuk jam)
if (today > jatuhTempo) {
    let hariJatuhTempo = new Date(jatuhTempo);
    hariJatuhTempo.setHours(0, 0, 0, 0);

    let hariSekarang = new Date(today);
    hariSekarang.setHours(0, 0, 0, 0);

    // Jika masih di hari yang sama tapi lewat jam 17:00, telat 1 hari
    if (hariSekarang.getTime() === hariJatuhTempo.getTime()) {
        telatHari = 1;
    } else {
        telatHari = Math.floor((hariSekarang - hariJatuhTempo) / (1000 * 60 * 60 * 24));
    }
    dendaTelat = telatHari * 5000;
}

// ==================== FUNGSI HITUNG TOTAL ====================
function hitungTotal() {
    let totalDendaKondisi = 0;

    // Hitung semua denda kondisi dari setiap buku
    document.querySelectorAll('.kondisi').forEach(select => {
        let id = select.dataset.id;
        let kondisi = select.value;
        let hargaBuku = parseFloat(select.dataset.harga) || 0;

        let dendaKondisi = 0;

        if (kondisi === 'rusak') {
            dendaKondisi = hargaBuku * 0.5;
        } else if (kondisi === 'hilang') {
            dendaKondisi = hargaBuku;
        }

        // Tampilkan denda kondisi per buku
        document.getElementById('kondisi-denda-' + id).innerHTML = 'Rp ' + dendaKondisi.toLocaleString('id-ID');

        totalDendaKondisi += dendaKondisi;
    });

    // Total keseluruhan = denda telat (flat) + total denda kondisi
    let totalKeseluruhan = dendaTelat + totalDendaKondisi;

    // Update tampilan rincian
    document.getElementById('dendaTelatDisplay').innerHTML = 'Rp ' + dendaTelat.toLocaleString('id-ID');
    document.getElementById('dendaKondisiDisplay').innerHTML = 'Rp ' + totalDendaKondisi.toLocaleString('id-ID');
    document.getElementById('totalDenda').innerHTML = 'Rp ' + totalKeseluruhan.toLocaleString('id-ID');

    // Update info box
    let infoTelatBox = document.getElementById('infoTelatBox');
    if (telatHari > 0) {
        infoTelatBox.innerHTML = `
            <small class="text-warning">
                <i class="fas fa-exclamation-triangle me-1"></i>
                ⚠️ Terlambat ${telatHari} hari × Rp 5.000/hari = Rp ${dendaTelat.toLocaleString('id-ID')}
                <br><small class="text-muted">💡 Denda keterlambatan FLAT untuk seluruh peminjaman</small>
                <br><small class="text-danger">⚠️ Batas waktu pengembalian adalah Jam 17:00 WIB</small>
            </small>
        `;
    } else {
        infoTelatBox.innerHTML = `
            <small class="text-success">
                <i class="fas fa-check-circle me-1"></i>
                ✅ Tidak ada denda keterlambatan (tepat waktu atau belum melewati jam 17:00)
            </small>
        `;
    }

    // Animasi sedikit pada total
    let totalElement = document.getElementById('totalDenda');
    totalElement.style.transform = 'scale(1.05)';
    setTimeout(() => {
        totalElement.style.transform = 'scale(1)';
    }, 200);
}

// ==================== EVENT LISTENER ====================
document.querySelectorAll('.kondisi').forEach(select => {
    select.addEventListener('change', hitungTotal);
});

// Panggil pertama kali
hitungTotal();

// ==================== PREVENT DOUBLE SUBMIT ====================
document.querySelector('form').addEventListener('submit', function(e) {
    let submitBtn = this.querySelector('button[type="submit"]');

    // Validasi: Pastikan ada setidaknya satu buku yang dipilih kondisinya
    let kondisiSelected = document.querySelectorAll('.kondisi').length;
    if (kondisiSelected === 0) {
        e.preventDefault();
        alert('Silakan pilih kondisi untuk setiap buku!');
        submitBtn.disabled = false;
        return false;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses Pengembalian...';

    // Konfirmasi sebelum submit
    if (!confirm('Apakah Anda yakin?\n\nPastikan:\n1. Kondisi buku sudah benar\n2. Denda sudah dikonfirmasi ke user\n3. Pembayaran cash sudah diterima\n\nData TIDAK DAPAT DIUBAH setelah disimpan!')) {
        e.preventDefault();
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Proses Pengembalian & Catat Pembayaran Cash';
        return false;
    }
});
</script>

<style>
/* Animasi untuk total denda */
#totalDenda {
    transition: transform 0.2s ease;
    display: inline-block;
}

/* Hover effect untuk cards */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
}

/* Custom scroll untuk tabel */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Highlight total denda */
#totalDenda {
    font-size: 2rem;
    font-weight: bold;
}
</style>

@endsection