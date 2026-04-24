<?php

namespace App\Models;
use App\Models\Buku;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = [
        'nama_kategori',
        'keterangan'
    ];

    public function bukus()
    {
        return $this->belongsToMany(Buku::class, 'buku_kategori');
    }

    public function getNamaAttribute()
    {
        return $this->nama_kategori;
    }
}