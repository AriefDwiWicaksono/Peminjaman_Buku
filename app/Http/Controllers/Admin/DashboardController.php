<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Etalase;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Testimonial;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==================== STATISTIK UTAMA ====================
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'user')->count();
        $totalKategori = Kategori::count();
        $totalEtalase = Etalase::count();

        // ==================== STATISTIK PEMINJAMAN ====================
        $totalPeminjaman = Peminjaman::count();
        $peminjamanMenunggu = Peminjaman::where('status', 'menunggu')->count();
        $peminjamanDisetujui = Peminjaman::where('status', 'disetujui')->count();
        $peminjamanSelesai = Peminjaman::where('status', 'selesai')->count();

        // ==================== STATISTIK PENGEMBALIAN ====================
        $totalPengembalian = Pengembalian::count();
        $totalDenda = Pengembalian::sum('total_denda');

        // ==================== BUKU TERPOPULER (DENGAN MULTIPLE GENRE) ====================
        // 🔥 PERUBAHAN: load relasi kategoris (many-to-many)
        $bukuTerpopuler = Buku::with('kategoris')  // <-- PERUBAHAN: 'kategori' -> 'kategoris'
            ->withCount('likes')
            ->orderBy('likes_count', 'desc')
            ->take(5)
            ->get();

        // ==================== PEMINJAMAN PER BULAN ====================
        $peminjamanPerBulan = [];
        $bulanLabels = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $bulanLabels[] = $bulan->format('M Y');

            $jumlah = Peminjaman::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->count();

            $peminjamanPerBulan[] = $jumlah;
        }

        // ==================== TESTIMONI TERBARU ====================
        $testimoniTerbaru = Testimonial::with('user')
            ->latest()
            ->take(5)
            ->get();

        // ==================== PEMINJAMAN TERBARU ====================
        $peminjamanTerbaru = Peminjaman::with('user')
            ->latest()
            ->take(5)
            ->get();

        // ==================== TOTAL PENDAPATAN ====================
        $totalPendapatanDenda = Pengembalian::sum('total_denda');

        // ==================== STOK BUKU ====================
        // 🔥 PERUBAHAN: load relasi kategoris untuk stok menipis
        $stokMenipis = Buku::with('kategoris')  // <-- PERUBAHAN: 'kategori' -> 'kategoris'
            ->where('stok', '<=', 5)
            ->where('stok', '>', 0)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        $stokHabis = Buku::where('stok', 0)->count();

        // ==================== DETAIL ETALASE (UNTUK MENGISI KOSONG) ====================
        $etalaseList = Etalase::with('buku')->get();
        $totalKapasitas = $etalaseList->sum('kapasitas');
        $totalTerisi = 0;
        $etalaseDetails = [];

        foreach ($etalaseList as $e) {
            $terisi = $e->buku->sum('stok');
            $totalTerisi += $terisi;

            $etalaseDetails[] = [
                'nama_rak' => $e->nama_rak,
                'baris' => $e->baris,
                'kapasitas' => $e->kapasitas,
                'terisi' => $terisi,
                'sisa' => $e->kapasitas - $terisi,
                'persentase' => $e->kapasitas > 0 ? round(($terisi / $e->kapasitas) * 100, 1) : 0
            ];
        }

        $persentaseKapasitas = $totalKapasitas > 0
            ? round(($totalTerisi / $totalKapasitas) * 100, 1)
            : 0;

        // ==================== KATEGORI TERPOPULER (BUKU TERBANYAK) ====================
        // 🔥 TAMBAHAN: Kategori dengan jumlah buku terbanyak (many-to-many)
        $kategoriTerpopuler = Kategori::withCount('bukus')  // menggunakan relasi many-to-many
            ->orderBy('bukus_count', 'desc')
            ->take(5)
            ->get();

        // 🔥 KIRIM SEMUA VARIABLE KE VIEW
        return view('admin.dashboard.index', compact(
            'totalBuku',
            'totalUser',
            'totalKategori',
            'totalEtalase',
            'totalPeminjaman',
            'peminjamanMenunggu',
            'peminjamanDisetujui',
            'peminjamanSelesai',
            'totalPengembalian',
            'totalDenda',
            'bukuTerpopuler',
            'bulanLabels',
            'peminjamanPerBulan',
            'testimoniTerbaru',
            'peminjamanTerbaru',
            'totalPendapatanDenda',
            'stokMenipis',
            'stokHabis',
            'etalaseDetails',
            'totalKapasitas',
            'totalTerisi',
            'persentaseKapasitas',
            'kategoriTerpopuler'  // 🔥 TAMBAHAN
        ));
    }
}