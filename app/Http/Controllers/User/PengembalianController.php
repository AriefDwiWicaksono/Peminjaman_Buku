<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;

class PengembalianController extends Controller
{
    // ================= RIWAYAT PENGEMBALIAN =================
    public function index()
    {
        $userId = auth()->id();

        $data = Pengembalian::with([
            'peminjaman',
            'detail.buku.kategoris',
            'detail.buku.etalase'
        ])
        ->whereHas('peminjaman', function($q) use ($userId){
            $q->where('user_id', $userId);
        })
        ->latest()
        ->get();

        return view('user.pengembalian.index', compact('data'));
    }

    // ================= DETAIL PENGEMBALIAN =================
    public function show($id)
    {
        $data = Pengembalian::with([
            'peminjaman.detail.buku',
            'detail.buku.kategoris',
            'detail.buku.etalase'
        ])
        ->whereHas('peminjaman', function($q){
            $q->where('user_id', auth()->id());
        })
        ->findOrFail($id);

        return view('user.pengembalian.detail', compact('data'));
    }

    // ================= DETAIL PENGEMBALIAN UNTUK AJAX =================
    public function getDetail($id)
    {
        try {
            $pengembalian = Pengembalian::with([
                'detail.buku.kategoris',
                'detail.buku.etalase'
            ])
            ->whereHas('peminjaman', function($q) {
                $q->where('user_id', auth()->id());
            })
            ->findOrFail($id);

            // Cek apakah detail ada
            if (!$pengembalian->detail || $pengembalian->detail->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Detail pengembalian tidak ditemukan',
                    'data' => []
                ], 404);
            }

            // Format ulang data untuk memastikan semua field ada
            $formattedDetails = $pengembalian->detail->map(function($detail) {
                return [
                    'id' => $detail->id,
                    'kondisi' => $detail->kondisi,
                    'denda' => $detail->denda,
                    'buku' => [
                        'id' => $detail->buku->id ?? null,
                        'judul' => $detail->buku->judul ?? 'Tidak ada judul',
                        'isbn' => $detail->buku->isbn ?? '-',
                        'penulis' => $detail->buku->penulis ?? '-',
                        'penerbit' => $detail->buku->penerbit ?? '-',
                        'tahun_terbit' => $detail->buku->tahun_terbit ?? '-',
                        'bahasa' => $detail->buku->bahasa ?? '-',
                        'foto' => $detail->buku->foto ?? null,
                        'deskripsi' => $detail->buku->deskripsi ?? '',
                        'kategori' => [
                            'kategori' => $detail->buku->kategoris->pluck('nama_kategori')
                        ],
                        'etalase' => [
                            'nama_rak' => $detail->buku->etalase->nama_rak ?? '-',
                            'baris' => $detail->buku->etalase->baris ?? '-'
                        ]
                    ]
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedDetails
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengembalian tidak ditemukan',
                'data' => []
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    // ================= NOTIFIKASI PEMBAYARAN (Opsional) =================
    public function paymentNotification($id)
    {
        $pengembalian = Pengembalian::with('peminjaman')
            ->whereHas('peminjaman', function($q) {
                $q->where('user_id', auth()->id());
            })
            ->findOrFail($id);

        // Cek apakah ada denda
        if ($pengembalian->total_denda <= 0) {
            return redirect()->route('user.pengembalian.index')
                ->with('info', 'Tidak ada denda yang perlu dibayarkan.');
        }

        // Cek status pembayaran (harusnya sudah paid karena cash)
        if ($pengembalian->payment_status == 'paid') {
            return redirect()->route('user.pengembalian.index')
                ->with('success', 'Pembayaran denda sudah dilunasi.');
        }

        return view('user.pengembalian.payment-notification', compact('pengembalian'));
    }
}