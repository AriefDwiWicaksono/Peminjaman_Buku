<?php

namespace App\Exports;

use App\Models\Buku;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BukuExport implements FromView
{
    protected $search;
    protected $kategori_id;
    protected $etalase_id;

    // 🔥 TERIMA FILTER DARI CONTROLLER
    public function __construct($search = null, $kategori_id = null, $etalase_id = null)
    {
        $this->search = $search;
        $this->kategori_id = $kategori_id;
        $this->etalase_id = $etalase_id;
    }

    // 🔥 QUERY DATA SESUAI FILTER
    public function view(): View
    {
        $query = Buku::with('kategori', 'etalase');

        // 🔍 FILTER SEARCH JUDUL
        if ($this->search) {
            $query->where('judul', 'like', '%' . $this->search . '%');
        }

        // 📂 FILTER KATEGORI
        if ($this->kategori_id) {
            $query->where('kategori_id', $this->kategori_id);
        }

        // 🗄 FILTER ETALASE
        if ($this->etalase_id) {
            $query->where('etalase_id', $this->etalase_id);
        }

        // 🔥 KIRIM KE VIEW EXPORT
        return view('admin.buku.export', [
            'buku' => $query->get()
        ]);
    }
}