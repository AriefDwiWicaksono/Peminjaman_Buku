<?php

namespace App\Exports;

use App\Models\Kategori;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class KategoriExport implements FromView
{
    protected $search;

    // 🔍 OPTIONAL SEARCH (kalau nanti mau ditambah)
    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function view(): View
    {
        $query = Kategori::query();

        // 🔍 FILTER NAMA KATEGORI (optional)
        if ($this->search) {
            $query->where('nama_kategori', 'like', '%' . $this->search . '%');
        }

        return view('admin.kategori.export', [
            'kategori' => $query->get()
        ]);
    }
}