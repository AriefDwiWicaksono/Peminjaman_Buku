<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'buku_id',
        'kode_peminjaman',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }



    public function getStatusLabelAttribute()
    {
        $today = Carbon::today();
        $pinjam = Carbon::parse($this->tanggal_pinjam);
        $kembali = Carbon::parse($this->tanggal_kembali);

        // kalau belum di-approve admin
        if ($this->status == 'menunggu') {
            return 'menunggu';
        }

        // kalau sudah lewat tanggal kembali
        if ($today->gt($kembali)) {
            return 'terlambat';
        }

        // selain itu (TERMASUK 1 HARI)
        return 'dipinjam';
    }
}