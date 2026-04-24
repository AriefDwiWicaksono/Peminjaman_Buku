<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Buku;

class KeranjangController extends Controller
{
    public function index()
    {
        // 🔥 PERUBAHAN: load relasi kategoris (many-to-many)
        $keranjang = Keranjang::with(['buku.kategoris', 'buku.etalase'])
            ->where('user_id', auth()->id())
            ->get();

        return view('user.keranjang.index', compact('keranjang'));
    }

    public function tambah($id)
    {
        $buku = Buku::findOrFail($id);

        // cek sudah ada di keranjang
        $sudahAda = Keranjang::where('user_id', auth()->id())
            ->where('buku_id', $id)
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Buku sudah ada di keranjang');
        }

        Keranjang::create([
            'user_id' => auth()->id(),
            'buku_id' => $buku->id
        ]);

        return back()->with('success', 'Buku masuk ke keranjang');
    }

    public function hapus($id)
    {
        Keranjang::findOrFail($id)->delete();

        return back()->with('success', 'Dihapus dari keranjang');
    }
}