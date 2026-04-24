<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // ================= GENERATE KODE =================
    private function generateKode()
    {
        $tahun = date('Y');

        $last = Peminjaman::whereYear('created_at', $tahun)
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->kode_peminjaman, -3);
            $nomor = $lastNumber + 1;
        } else {
            $nomor = 1;
        }

        return 'PJ-' . $tahun . '-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
    }

    // ================= CEK APAKAH ADA PINJAMAN YANG TERLAMBAT =================
    private function cekPinjamanTerlambat($userId)
    {
        $now = Carbon::now();
        $todayDate = $now->toDateString();
        $currentTime = $now->format('H:i:s');
        return Peminjaman::where('user_id', $userId)
            ->where('status', '!=', 'selesai')
            ->where(function($q) use ($todayDate, $currentTime) {
                // Kasus 1: Tanggal kembali sudah lewat dari hari ini
                $q->whereDate('tanggal_kembali', '<', $todayDate)
                  // Kasus 2: Tanggal kembali = hari ini DAN sudah lewat jam 17:00
                  ->orWhere(function($sub) use ($todayDate, $currentTime) {
                      $sub->whereDate('tanggal_kembali', $todayDate)
                          ->whereTime('tanggal_kembali', '<=', '17:00:00')
                          ->whereRaw('? > "17:00:00"', [$currentTime]);
                  });
            })
            ->exists();
    }

    // ================= CEK JUMLAH PINJAMAN YANG TERLAMBAT =================
    private function getJumlahPinjamanTerlambat($userId)
    {
        $now = Carbon::now();
        $todayDate = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        return Peminjaman::where('user_id', $userId)
            ->where('status', '!=', 'selesai')
            ->where(function($q) use ($todayDate, $currentTime) {
                $q->whereDate('tanggal_kembali', '<', $todayDate)
                  ->orWhere(function($sub) use ($todayDate, $currentTime) {
                      $sub->whereDate('tanggal_kembali', $todayDate)
                          ->whereRaw('? > "17:00:00"', [$currentTime]);
                  });
            })
            ->count();
    }

    // ================= SINGLE PINJAM =================
    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam'
        ]);

        $userId = Auth::id();

        // 🔥 HANYA CEK PINJAMAN YANG TERLAMBAT SAJA
        // User tetap bisa pinjam meskipun masih ada buku yang dipinjam (asalkan belum terlambat)
        if ($this->cekPinjamanTerlambat($userId)) {
            $jumlah = $this->getJumlahPinjamanTerlambat($userId);
            return back()->with('error', "❌ Kamu memiliki {$jumlah} buku yang sudah TERLAMBAT dikembalikan! Selesaikan pengembalian dan bayar denda terlebih dahulu.");
        }

        $buku = Buku::findOrFail($id);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis');
        }

        $kode = $this->generateKode();

        $peminjaman = Peminjaman::create([
            'user_id' => $userId,
            'kode_peminjaman' => $kode,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu'
        ]);

        DetailPeminjaman::create([
            'peminjaman_id' => $peminjaman->id,
            'buku_id' => $id
        ]);

        $buku->decrement('stok');

        return back()->with('success', 'Peminjaman berhasil, tunggu approval admin');
    }

    // ================= MULTI PINJAM DARI KERANJANG =================
    public function pinjamDariKeranjang(Request $request)
    {
        $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'buku_ids' => 'required'
        ]);

        $userId = auth()->id();

        // 🔥 HANYA CEK PINJAMAN YANG TERLAMBAT SAJA
        if ($this->cekPinjamanTerlambat($userId)) {
            $jumlah = $this->getJumlahPinjamanTerlambat($userId);
            return back()->with('error', "❌ Kamu memiliki {$jumlah} buku yang sudah TERLAMBAT dikembalikan! Selesaikan pengembalian dan bayar denda terlebih dahulu.");
        }

        $ids = explode(',', $request->buku_ids);

        if (count($ids) > 3) {
            return back()->with('error', 'Maksimal 3 buku dalam satu waktu');
        }

        $kode = $this->generateKode();

        $peminjaman = Peminjaman::create([
            'user_id' => $userId,
            'kode_peminjaman' => $kode,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu'
        ]);

        foreach ($ids as $buku_id) {

            $buku = Buku::find($buku_id);

            if (!$buku || $buku->stok <= 0) {
                continue;
            }

            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'buku_id' => $buku_id
            ]);

            $buku->decrement('stok');

            // hapus dari keranjang
            \App\Models\Keranjang::where('user_id', $userId)
                ->where('buku_id', $buku_id)
                ->delete();
        }

        return redirect('/profile')->with('success', 'Peminjaman berhasil');
    }

    // ================= CEK PINJAMAN TERLAMBAT VIA AJAX =================
    public function cekPinjamanAktifAjax()
    {
        $userId = auth()->id();

        $terlambat = $this->cekPinjamanTerlambat($userId);
        $jumlahTerlambat = $this->getJumlahPinjamanTerlambat($userId);

        return response()->json([
            'terlambat' => $terlambat,
            'jumlah_terlambat' => $jumlahTerlambat
        ]);
    }
}