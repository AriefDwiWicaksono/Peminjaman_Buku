<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PeminjamanExport implements FromView
{
    protected $search;
    protected $status;
    protected $tanggal_mulai;
    protected $tanggal_selesai;

    public function __construct($search = null, $status = null, $tanggal_mulai = null, $tanggal_selesai = null)
    {
        $this->search = $search;
        $this->status = $status;
        $this->tanggal_mulai = $tanggal_mulai;
        $this->tanggal_selesai = $tanggal_selesai;
    }

    public function view(): View
    {
        // 🔥 PERUBAHAN: 'kategori' -> 'kategoris' (many-to-many)
        $query = Peminjaman::with([
            'user',
            'detail.buku.kategoris',  // <-- PERUBAHAN
            'detail.buku.etalase',
            'pengembalian'
        ]);

        // 🔍 FILTER NAMA USER ATAU KODE PEMINJAMAN
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('user', function ($userQuery) {
                    $userQuery->where('username', 'like', '%' . $this->search . '%');
                })->orWhere('kode_peminjaman', 'like', '%' . $this->search . '%');
            });
        }

        // 🔥 FILTER STATUS
        if ($this->status && $this->status != '') {
            $query->where('status', $this->status);
        }

        // 📅 FILTER RENTANG TANGGAL
        if ($this->tanggal_mulai && $this->tanggal_mulai != '') {
            $query->whereDate('created_at', '>=', $this->tanggal_mulai);
        }

        if ($this->tanggal_selesai && $this->tanggal_selesai != '') {
            $query->whereDate('created_at', '<=', $this->tanggal_selesai);
        }

        // 🔥 URUTKAN TERBARU
        $query->orderBy('created_at', 'desc');

        $data = $query->get();

        return view('admin.peminjaman.export', compact('data'));
    }
}