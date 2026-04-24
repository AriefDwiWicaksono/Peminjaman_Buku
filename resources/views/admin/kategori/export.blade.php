<h3>Laporan Data Genre</h3>
<p>Tanggal Export: {{ date('d-m-Y') }}</p>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Genre</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori as $k)
        <tr>
            <td>{{ $k->id }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>{{ $k->keterangan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>