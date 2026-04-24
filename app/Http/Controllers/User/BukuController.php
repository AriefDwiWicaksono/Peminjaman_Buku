<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Keranjang;

class BukuController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();

        $buku = Buku::with('kategoris')
            ->withCount('likes')
            ->where('stok', '>', 0)
            ->get();

        // 🔥 Pilih view berdasarkan status login
        if (auth()->check()) {
            // User sudah login - pakai layout user (ada keranjang, profile, logout)
            return view('user.buku.index', compact('kategori', 'buku'));
        } else {
            // Guest belum login - pakai layout guest (ada login/register)
            return view('user.buku.index-guest', compact('kategori', 'buku'));
        }
    }

    public function kategori($id)
    {
        $kategori = Kategori::all();

        $buku = Buku::whereHas('kategoris', function($q) use ($id) {
                $q->where('kategori_id', $id);
            })
            ->with('kategoris')
            ->withCount('likes')
            ->where('stok', '>', 0)
            ->get();

        // 🔥 Pilih view berdasarkan status login
        if (auth()->check()) {
            return view('user.buku.index', compact('kategori', 'buku'));
        } else {
            return view('user.buku.index-guest', compact('kategori', 'buku'));
        }
    }

    public function detail($id)
    {
        $buku = Buku::with([
            'kategoris',
            'etalase',
            'comments' => function ($q) {
                $q->whereNull('parent_id')
                  ->with([
                      'user',
                      'replies.user',
                      'replies.likes',
                      'likes'
                  ]);
            }
        ])
        ->withCount('likes')
        ->findOrFail($id);

        // Cek apakah user sudah login
        $sudahDiKeranjang = false;
        if (auth()->check()) {
            $sudahDiKeranjang = Keranjang::where('user_id', auth()->id())
                ->where('buku_id', $id)
                ->exists();
        }

        // 🔥 Pilih view berdasarkan status login
        if (auth()->check()) {
            // User sudah login - tampilkan semua fitur (like, comment, keranjang)
            return view('user.buku.detail', compact('buku', 'sudahDiKeranjang'));
        } else {
            // Guest belum login - tampilkan hanya info buku (tanpa interaksi)
            return view('user.buku.detail-guest', compact('buku'));
        }
    }

    public function rekomendasi()
    {
        $bukuRekomendasi = Buku::with('kategoris')
            ->withCount('likes')
            ->where('stok', '>', 0)
            ->orderBy('likes_count', 'desc')
            ->take(4)
            ->get();

        return response()->json($bukuRekomendasi);
    }
}