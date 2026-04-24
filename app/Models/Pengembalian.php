<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'peminjaman_id',
        'total_denda',
        'metode_pembayaran',
        'bukti_pembayaran',
        'tanggal_kembali_real'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailPengembalian::class);
    }
}