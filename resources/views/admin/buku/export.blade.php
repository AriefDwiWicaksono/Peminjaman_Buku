<h3>Laporan Data Buku</h3>
<p>Tanggal Export: {{ date('d-m-Y') }}</p>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Genre</th>
            <th>Etalase</th>
            <th>Baris</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>ISBN</th>
            <th>Bahasa</th>
            <th>Negara</th>
            <th>Deskripsi</th>
            <th>Total Buku</th>
            <th>Tersedia</th>
            <th>Dipinjam</th>
        </tr>
    </thead>
    <tbody>
        @foreach($buku as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->judul }}</td>
            <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $b->etalase->nama_rak ?? '-' }}</td>
            <td>{{ $b->etalase->baris ?? '-' }}</td>
            <td>{{ $b->penulis }}</td>
            <td>{{ $b->penerbit }}</td>
            <td>{{ $b->tahun_terbit }}</td>
            <td>{{ $b->isbn }}</td>
            <td>{{ $b->bahasa }}</td>
            <td>{{ $b->negara }}</td>
            <td>{{ $b->deskripsi }}</td>
            <td>{{ $b->total_stok }}</td>
            <td>{{ $b->stok }}</td>
            <td>{{ $b->total_stok - $b->stok }}</td>
        </tr>
        @endforeach
    </tbody>
</table>