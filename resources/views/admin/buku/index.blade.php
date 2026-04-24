@extends('layouts.admin')

@section('content')
<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-book text-success me-2"></i>Data Buku
            </h2>
            <p class="text-muted small mb-0">Kelola koleksi buku perpustakaan</p>
        </div>

        <div class="d-flex gap-2">
            <!-- Tombol Download Template -->
            <a href="{{ route('buku.template') }}" class="btn btn-outline-info">
                <i class="fas fa-download me-2"></i>Template
            </a>

            <!-- Tombol Import -->
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-upload me-2"></i>Import Excel
            </button>

            <!-- Export Excel -->
            <form method="GET" action="/admin/buku/export">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}">
                <input type="hidden" name="etalase_id" value="{{ request('etalase_id') }}">
                <button type="submit" class="btn btn-outline-success">
                    <i class="fas fa-download me-2"></i>Export Excel
                </button>
            </form>

            <button onclick="openModal()" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Tambah Buku
            </button>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/buku" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Cari Judul</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari judul buku..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Genre</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Semua Genre --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Etalase</label>
                    <select name="etalase_id" class="form-select">
                        <option value="">-- Semua Etalase --</option>
                        @foreach($etalase as $e)
                            <option value="{{ $e->id }}" {{ request('etalase_id') == $e->id ? 'selected' : '' }}>
                                {{ $e->nama_rak }} (Baris {{ $e->baris }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-search me-2"></i>Cari
                    </button>
                    <a href="/admin/buku" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-undo"></i> Reset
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('import_errors'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Import Warning:</strong> Beberapa baris gagal diimport
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <div class="mt-2 small">
                <ul class="mb-0">
                    @foreach(session('import_errors') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Tabel Buku -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 text-center" width="60">ID</th>
                            <th class="py-3">Cover</th>
                            <th class="py-3">Judul</th>
                            <th class="py-3">Genre</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Etalase</th>
                            <th class="py-3 text-center">Baris</th>
                            <th class="py-3 text-center">Total</th>
                            <th class="py-3 text-center">Tersedia</th>
                            <th class="py-3 text-center">Dipinjam</th>
                            <th class="py-3 text-center" width="170">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buku as $b)
                        <tr>
                            <td class="text-center fw-semibold text-muted">{{ $b->id }}</td>
                            <td>
                                @if($b->foto)
                                    <img src="{{ asset('cover/'.$b->foto) }}" width="50" class="rounded shadow-sm">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                        <i class="fas fa-book text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $b->judul }}</td>
                            <td>
                                @foreach($b->kategoris as $kat)
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-1 d-inline-block">
                                        {{ $kat->nama_kategori }}
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <span class="fw-bold text-primary">
                                    Rp {{ number_format($b->harga ?? 0, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>{{ $b->etalase->nama_rak ?? '-' }}</td>
                            <td class="text-center">{{ $b->etalase->baris ?? '-' }}</td>
                            <td class="text-center fw-semibold">{{ $b->total_stok }}</td>
                            <td class="text-center">
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">{{ $b->stok }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                    {{ $b->total_stok - $b->stok }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-info detail-btn"
                                        data-foto="{{ $b->foto ? asset('cover/'.$b->foto) : '' }}"
                                        data-judul="{{ htmlspecialchars($b->judul) }}"
                                        data-kategori_names="{{ $b->kategoris->pluck('nama_kategori')->implode(', ') }}"
                                        data-etalase="{{ htmlspecialchars($b->etalase->nama_rak ?? '-') }}"
                                        data-baris="{{ $b->etalase->baris ?? '-' }}"
                                        data-penulis="{{ htmlspecialchars($b->penulis ?? '') }}"
                                        data-penerbit="{{ htmlspecialchars($b->penerbit ?? '') }}"
                                        data-tahun="{{ $b->tahun_terbit }}"
                                        data-isbn="{{ $b->isbn }}"
                                        data-bahasa="{{ htmlspecialchars($b->bahasa ?? '') }}"
                                        data-negara="{{ htmlspecialchars($b->negara ?? '') }}"
                                        data-deskripsi="{{ htmlspecialchars($b->deskripsi ?? '') }}"
                                        data-harga="{{ $b->harga ?? 0 }}"
                                        data-stok="{{ $b->stok }}"
                                        data-total="{{ $b->total_stok }}">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <button class="btn btn-outline-warning edit-btn"
                                        data-id="{{ $b->id }}"
                                        data-judul="{{ htmlspecialchars($b->judul) }}"
                                        data-penulis="{{ htmlspecialchars($b->penulis) }}"
                                        data-penerbit="{{ htmlspecialchars($b->penerbit) }}"
                                        data-tahun="{{ $b->tahun_terbit }}"
                                        data-isbn="{{ $b->isbn }}"
                                        data-bahasa="{{ htmlspecialchars($b->bahasa) }}"
                                        data-negara="{{ htmlspecialchars($b->negara) }}"
                                        data-deskripsi="{{ htmlspecialchars($b->deskripsi) }}"
                                        data-harga="{{ $b->harga ?? 0 }}"
                                        data-stok="{{ $b->stok }}"
                                        data-kategori_ids="{{ $b->kategoris->pluck('id')->implode(',') }}"
                                        data-etalase_id="{{ $b->etalase_id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <button onclick="confirmDelete({{ $b->id }}, '{{ addslashes($b->judul) }}')"
                                        class="btn btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-5 text-muted">
                                <i class="fas fa-book fa-3x mb-3 d-block"></i>
                                Tidak ada data buku
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-end">
        {{ $buku->links() }}
    </div>

</div>

<!-- ================= MODAL TAMBAH ================= -->
<div id="modal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>Tambah Buku
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/admin/buku/store" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Genre (bisa pilih lebih dari satu)</label>
                        <select name="kategori_id[]" class="form-select" multiple size="5" required>
                            <option value="" disabled>-- Pilih Genre --</option>
                            @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Tekan Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu genre</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Etalase</label>
                        <select name="etalase_id" class="form-select" required>
                            <option value="">-- Pilih Etalase --</option>
                            @foreach($etalase as $e)
                            @php
                                $terisi = $e->buku ? $e->buku->sum('stok') : 0;
                                $sisa = $e->kapasitas - $terisi;
                            @endphp
                            <option value="{{ $e->id }}" {{ $sisa <= 0 ? 'disabled' : '' }}>
                                {{ $e->nama_rak }} (Baris {{ $e->baris }}) — Sisa: {{ max($sisa, 0) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cover</label>
                        <input type="file" name="foto" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Judul</label>
                            <input type="text" name="judul" class="form-control" placeholder="Judul Buku" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Penulis</label>
                            <input type="text" name="penulis" class="form-control" placeholder="Penulis" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" placeholder="Penerbit" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ISBN</label>
                            <input type="text" name="isbn" class="form-control" placeholder="ISBN" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Bahasa</label>
                            <input type="text" name="bahasa" class="form-control" placeholder="Bahasa" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Negara</label>
                            <input type="text" name="negara" class="form-control" placeholder="Negara" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Harga</label>
                            <input type="number" name="harga" class="form-control" placeholder="Harga Buku" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stok" class="form-control" placeholder="Stok" required>
                            @error('stok')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi buku..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL EDIT ================= -->
<div id="editModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Buku
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Genre (bisa pilih lebih dari satu)</label>
                        <select name="kategori_id[]" id="edit_kategori" class="form-select" multiple size="5" required>
                            @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Tekan Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu genre</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Etalase</label>
                        <select name="etalase_id" id="edit_etalase" class="form-select" required>
                            @foreach($etalase as $e)
                            @php
                                $terisi = $e->buku ? $e->buku->sum('stok') : 0;
                                $sisa = $e->kapasitas - $terisi;
                            @endphp
                            <option value="{{ $e->id }}">
                                {{ $e->nama_rak }} (Baris {{ $e->baris }}) — Sisa: {{ max($sisa, 0) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cover Baru (opsional)</label>
                        <input type="file" name="foto" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Judul</label>
                            <input type="text" name="judul" id="edit_judul" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Penulis</label>
                            <input type="text" name="penulis" id="edit_penulis" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Penerbit</label>
                            <input type="text" name="penerbit" id="edit_penerbit" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" id="edit_tahun" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ISBN</label>
                            <input type="text" name="isbn" id="edit_isbn" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Bahasa</label>
                            <input type="text" name="bahasa" id="edit_bahasa" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Negara</label>
                            <input type="text" name="negara" id="edit_negara" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Harga</label>
                            <input type="number" name="harga" id="edit_harga" class="form-control" step="1000" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stok" id="edit_stok" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL ================= -->
<div id="detailModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white border-0">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>Detail Buku
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <!-- Cover -->
                    <div class="col-md-4 text-center">
                        <img id="detail_foto" class="img-fluid rounded-3 shadow-sm" style="max-height: 280px; object-fit: cover; display: none;">
                        <div id="detail_no_foto" class="bg-light rounded align-items-center justify-content-center mx-auto" style="width: 200px; height: 200px; display: flex;">
                            <i class="fas fa-book fa-4x text-muted"></i>
                        </div>
                    </div>

                    <!-- Informasi Buku -->
                    <div class="col-md-8">
                        <h4 id="detail_judul" class="fw-bold mb-3"></h4>

                        <div class="row g-3">
                            <div class="col-6"><strong>Genre:</strong><br><span id="detail_kategori" class="text-muted"></span></div>
                            <div class="col-6"><strong>Etalase:</strong><br><span id="detail_etalase" class="text-muted"></span></div>
                            <div class="col-6"><strong>Baris:</strong><br><span id="detail_etalase_baris" class="text-muted"></span></div>
                            <div class="col-6"><strong>Penulis:</strong><br><span id="detail_penulis" class="text-muted"></span></div>
                            <div class="col-6"><strong>Penerbit:</strong><br><span id="detail_penerbit" class="text-muted"></span></div>
                            <div class="col-6"><strong>Tahun Terbit:</strong><br><span id="detail_tahun" class="text-muted"></span></div>
                            <div class="col-6"><strong>ISBN:</strong><br><span id="detail_isbn" class="text-muted"></span></div>
                            <div class="col-6"><strong>Bahasa:</strong><br><span id="detail_bahasa" class="text-muted"></span></div>
                            <div class="col-6"><strong>Negara:</strong><br><span id="detail_negara" class="text-muted"></span></div>
                            <div class="col-6"><strong>Harga:</strong><br><span id="detail_harga" class="text-muted fw-bold text-success"></span></div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <strong>Deskripsi:</strong>
                            <p id="detail_deskripsi" class="text-muted mt-2 text-wrap" style="word-break: break-word;"></p>
                        </div>
                    </div>
                </div>

                <!-- Status Stok -->
                <div class="row mt-4 bg-light rounded-3 py-3 text-center">
                    <div class="col-4">
                        <div class="fs-3 fw-bold text-success" id="detail_total"></div>
                        <small class="text-muted">Total Buku</small>
                    </div>
                    <div class="col-4">
                        <div class="fs-3 fw-bold text-info" id="detail_stok"></div>
                        <small class="text-muted">Tersedia</small>
                    </div>
                    <div class="col-4">
                        <div class="fs-3 fw-bold text-warning" id="detail_dipinjam"></div>
                        <small class="text-muted">Dipinjam</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL IMPORT EXCEL ================= -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-upload me-2"></i>Import Data Buku dari Excel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('buku.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info py-2">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Panduan Import:</strong>
                        <ol class="mb-1 mt-1 small">
                            <li>Download & isi template <strong>.xlsx</strong> (jangan ubah kolom)</li>
                            <li><strong>Kategori</strong> pisah koma: <code>Fiksi, Petualangan</code></li>
                            <li><strong>Etalase</strong> format: <code>Nama Rak (Baris 1)</code></li>
                            <li>ISBN sudah ada → stok akan <strong>bertambah otomatis</strong></li>
                        </ol>
                        <div class="border-top pt-1 mt-1 text-center">
                            <i class="fas fa-check-circle text-success"></i> <strong>Kesimpulan:</strong> Ikuti template, data akan terimport otomatis
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">File Excel (.xlsx atau .xls)</label>
                        <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls" required>
                        <div class="form-text">Maksimal ukuran file: 2MB</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const modalTambah = new bootstrap.Modal(document.getElementById('modal'));
    const modalEdit   = new bootstrap.Modal(document.getElementById('editModal'));
    const modalDetail = new bootstrap.Modal(document.getElementById('detailModal'));

    window.openModal = () => modalTambah.show();

    // Detail Button
    document.querySelectorAll('.detail-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const fotoElement = document.getElementById('detail_foto');
            const noFotoElement = document.getElementById('detail_no_foto');

            if (this.dataset.foto && this.dataset.foto !== '') {
                // ✅ ADA FOTO → tampilkan gambar, SEMBUNYIKAN icon
                fotoElement.src = this.dataset.foto;
                fotoElement.style.display = 'block';
                noFotoElement.style.display = 'none';
            } else {
                // ❌ TIDAK ADA FOTO → SEMBUNYIKAN gambar, tampilkan icon
                fotoElement.style.display = 'none';
                noFotoElement.style.display = 'flex';
            }

            document.getElementById('detail_judul').innerText = this.dataset.judul;

            // Tampilkan multiple genre
            let genreNames = this.dataset.kategori_names || '';
            let genreHtml = '';
            if (genreNames) {
                let genres = genreNames.split(',');
                genres.forEach(genre => {
                    genreHtml += `<span class="badge bg-success bg-opacity-10 text-success me-1">${genre.trim()}</span>`;
                });
            } else {
                genreHtml = '<span class="text-muted">-</span>';
            }
            document.getElementById('detail_kategori').innerHTML = genreHtml;

            document.getElementById('detail_etalase').innerText = this.dataset.etalase;
            document.getElementById('detail_etalase_baris').innerText = this.dataset.baris;
            document.getElementById('detail_penulis').innerText = this.dataset.penulis;
            document.getElementById('detail_penerbit').innerText = this.dataset.penerbit;
            document.getElementById('detail_tahun').innerText = this.dataset.tahun;
            document.getElementById('detail_isbn').innerText = this.dataset.isbn;
            document.getElementById('detail_bahasa').innerText = this.dataset.bahasa;
            document.getElementById('detail_negara').innerText = this.dataset.negara;
            document.getElementById('detail_deskripsi').innerText = this.dataset.deskripsi || '-';

            const harga = parseInt(this.dataset.harga) || 0;
            document.getElementById('detail_harga').innerHTML = 'Rp ' + harga.toLocaleString('id-ID');

            const stok = parseInt(this.dataset.stok) || 0;
            const total = parseInt(this.dataset.total) || 0;

            document.getElementById('detail_total').innerText = total;
            document.getElementById('detail_stok').innerText = stok;
            document.getElementById('detail_dipinjam').innerText = total - stok;

            modalDetail.show();
        });
    });

    // Edit Button
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_judul').value    = this.dataset.judul;
            document.getElementById('edit_penulis').value  = this.dataset.penulis;
            document.getElementById('edit_penerbit').value = this.dataset.penerbit;
            document.getElementById('edit_tahun').value    = this.dataset.tahun;
            document.getElementById('edit_isbn').value     = this.dataset.isbn;
            document.getElementById('edit_bahasa').value   = this.dataset.bahasa;
            document.getElementById('edit_negara').value   = this.dataset.negara;
            document.getElementById('edit_deskripsi').value= this.dataset.deskripsi;
            document.getElementById('edit_harga').value    = this.dataset.harga;
            document.getElementById('edit_stok').value     = this.dataset.stok;

            // Update untuk multiple select
            let kategoriIds = this.dataset.kategori_ids ? this.dataset.kategori_ids.split(',') : [];
            let selectElement = document.getElementById('edit_kategori');
            for(let i = 0; i < selectElement.options.length; i++) {
                selectElement.options[i].selected = kategoriIds.includes(selectElement.options[i].value);
            }

            document.getElementById('edit_etalase').value  = this.dataset.etalase_id;
            document.getElementById('editForm').action = '/admin/buku/update/' + this.dataset.id;
            modalEdit.show();
        });
    });

    // SweetAlert Konfirmasi Hapus
    window.confirmDelete = function(id, judul) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: `Buku "${judul}" akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/admin/buku/delete/${id}`;
            }
        });
    };

    // SweetAlert Sukses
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

    // Auto open edit modal jika ada error validasi
    @if($errors->any())
    document.addEventListener('DOMContentLoaded', () => modalEdit.show());
    @endif
</script>
@endsection