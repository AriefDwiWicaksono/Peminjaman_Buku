<h3>Laporan Data Pengembalian</h3>
<p>Tanggal Export: {{ date('d-m-Y') }}</p>

<table border="1">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama User</th>
            <th>No HP</th>
            <th>Tanggal Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Tanggal Kembali</th>
            <th>Denda</th>
            <th>Status</th>
            <th>Detail Buku</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $p)
        <tr>
            <td>{{ $p->kode_peminjaman }}</td>
            <td>{{ $p->user->username ?? '-' }}</td>
            <td>{{ $p->user->no_tlpn ?? '-' }}</td>
            <td>{{ $p->tanggal_pinjam }}</td>
            <td>{{ $p->tanggal_kembali }}</td>
            <td>{{ optional($p->pengembalian)->tanggal_kembali_real ?? '-' }}</td>
            <td>Rp {{ number_format(optional($p->pengembalian)->total_denda ?? 0, 0, ',', '.') }}</td>
            <td>{{ $p->status }}</td>

            <td>
                @foreach($p->detail as $d)
                    - {{ $d->buku->judul }} <br>

                    <!-- 🔥 PERUBAHAN: Tampilkan multiple genre -->
                    @php
                        $genreNames = $d->buku->kategoris->pluck('nama_kategori')->implode(', ');
                        if (empty($genreNames)) $genreNames = '-';
                    @endphp

                    (Genre: {{ $genreNames }} |
                    Rak: {{ $d->buku->etalase->nama_rak ?? '-' }}
                    Baris {{ $d->buku->etalase->baris ?? '-' }})<br><br>
                @endforeach
            </td>
        </tr>
        @endforeach
    </tbody>
</table>