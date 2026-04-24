<?php

namespace App\Models;
use App\Models\Buku;
use Illuminate\Database\Eloquent\Model;

class Etalase extends Model
{
    protected $fillable = [
        'nama_rak',
        'baris',
        'kapasitas'
    ];

    public function buku()
    {
        return $this->hasMany(Buku::class);
    }
}
