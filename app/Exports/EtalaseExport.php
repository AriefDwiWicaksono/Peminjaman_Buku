<?php

namespace App\Exports;

use App\Models\Etalase;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class EtalaseExport implements FromView
{
    protected $search;
    protected $baris;

    public function __construct($search = null, $baris = null)
    {
        $this->search = $search;
        $this->baris = $baris;
    }

    public function view(): View
    {
        // 🔥 PERUBAHAN: 'buku.kategori' -> 'buku.kategoris' (many-to-many)
        $query = Etalase::with('buku.kategoris'); // <-- PERUBAHAN

        // 🔍 Filter nama rak
        if ($this->search) {
            $query->where('nama_rak', 'like', '%' . $this->search . '%');
        }

        // 📍 Filter baris
        if ($this->baris) {
            $query->where('baris', $this->baris);
        }

        return view('admin.etalase.export', [
            'etalase' => $query->get()
        ]);
    }
}