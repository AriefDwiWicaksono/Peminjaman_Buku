{{-- @extends('layouts.admin')

@section('content')

<h2>Detail Buku</h2>

@if($buku->foto)
<img src="{{ asset('cover/'.$buku->foto) }}" width="150">
@endif

<p><b>Judul:</b> {{ $buku->judul }}</p>
<p><b>Kategori:</b> {{ $buku->kategori->nama_kategori }}</p>
<p><b>Etalase:</b> {{ $buku->etalase->nama_rak }}</p>
<p><b>Penulis:</b> {{ $buku->penulis }}</p>
<p><b>Penerbit:</b> {{ $buku->penerbit }}</p>
<p><b>Tahun:</b> {{ $buku->tahun_terbit }}</p>
<p><b>ISBN:</b> {{ $buku->isbn }}</p>
<p><b>Bahasa:</b> {{ $buku->bahasa }}</p>
<p><b>Negara:</b> {{ $buku->negara }}</p>
<p><b>Deskripsi:</b> {{ $buku->deskripsi }}</p>
<p><b>Stok:</b> {{ $buku->stok }}</p>

<a href="/admin/buku">Kembali</a>

@endsection --}}