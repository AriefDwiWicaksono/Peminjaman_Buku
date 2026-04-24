<h3>Laporan Data Etalase</h3>
<p>Tanggal Export: {{ date('d-m-Y') }}</p>

<table border="1">
    <thead>
        <tr>
            <th>Nama Rak</th>
            <th>Baris</th>
            <th>Kapasitas</th>
            <th>Terisi</th>
            <th>Sisa</th>
            <th>Jumlah Buku</th>
        </tr>
    </thead>
    <tbody>
        @foreach($etalase as $e)
        @php
            $terisi = $e->buku->sum('stok');
            $sisa = $e->kapasitas - $terisi;
        @endphp
        <tr>
            <td>{{ $e->nama_rak }}</td>
            <td class="text-center">{{ $e->baris }}</td>
            <td class="text-center">{{ $e->kapasitas }}</td>
            <td class="text-center">{{ $terisi }}</td>
            <td class="text-center">{{ $sisa }}</td>
            <td class="text-center">{{ $e->buku->count() }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

<h4>Detail Buku di Setiap Etalase</h4>

@foreach($etalase as $e)
    <h5>{{ $e->nama_rak }} (Baris {{ $e->baris }})</h5>

    <table border="1">
        <tr>
            <th>Judul</th>
            <th>Genre</th>
            <th>Penulis</th>
            <th>Stok</th>
        </tr>

        @foreach($e->buku as $b)
        @php
            // 🔥 PERUBAHAN: Ambil multiple genre
            $genreNames = $b->kategoris->pluck('nama_kategori')->implode(', ');
            if (empty($genreNames)) $genreNames = '-';
        @endphp
        <tr>
            <td>{{ $b->judul }}</td>
            <td>{{ $genreNames }}</td>
            <td>{{ $b->penulis ?? '-' }}</td>
            <td class="text-center">{{ $b->stok }}</td>
        </tr>
        @endforeach

        @if($e->buku->isEmpty())
        <tr>
            <td colspan="4" class="text-center text-muted">Tidak ada buku di etalase ini</td>
        </tr>
        @endif

    </table>

    <br>
@endforeach