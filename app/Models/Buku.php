<?php

namespace App\Models;
use App\Models\Kategori;
use App\Models\Etalase;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'etalase_id',
        'foto',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'bahasa',
        'negara',
        'deskripsi',
        'stok',
        'total_stok',
        'harga',
    ];

    public function kategoris()
    {
        return $this->belongsToMany(Kategori::class, 'buku_kategori');
    }

    public function etalase()
    {
        return $this->belongsTo(Etalase::class);
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
