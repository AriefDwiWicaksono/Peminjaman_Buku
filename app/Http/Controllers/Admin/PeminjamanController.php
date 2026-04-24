<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Http;
use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'user',
            'detail.buku.kategoris',
            'detail.buku.etalase',
            'pengembalian'
        ]);

        // 🔍 FILTER NAMA USER ATAU KODE PEMINJAMAN (GABUNG JADI 1)
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('user', function ($userQuery) use ($request) {
                    $userQuery->where('username', 'like', '%' . $request->search . '%');
                })->orWhere('kode_peminjaman', 'like', '%' . $request->search . '%');
            });
        }

        // 🔥 FILTER STATUS
        if ($request->status && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 📅 FILTER RENTANG TANGGAL
        if ($request->tanggal_mulai && $request->tanggal_mulai != '') {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->tanggal_selesai && $request->tanggal_selesai != '') {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        // 🔥 URUTKAN DARI YANG TERBARU
        $query->orderBy('created_at', 'desc');

        // 🔥 PAGINATION
        $data = $query->paginate(10)->withQueryString();

        return view('admin.peminjaman.index', compact('data'));
    }

    public function approve($id)
    {
        // 🔥 PERUBAHAN: load relasi kategoris (many-to-many)
        $p = Peminjaman::with([
            'user',
            'detail.buku.kategoris',
            'detail.buku.etalase'
        ])->findOrFail($id);

        if ($p->status != 'menunggu') {
            return back()->with('error', 'Peminjaman sudah diproses sebelumnya');
        }

        $p->status = 'disetujui';
        $p->save();

        // 🔥 Kirim WA dengan penanganan error yang lebih baik
        $waSent = $this->kirimWhatsapp($p);

        if ($waSent) {
            return back()->with('success', 'Peminjaman berhasil disetujui dan notifikasi telah dikirim ke WhatsApp');
        } else {
            return back()->with('warning', 'Peminjaman berhasil disetujui tetapi notifikasi WhatsApp gagal terkirim. Periksa kembali nomor telepon user atau token Fonnte.');
        }
    }

    private function kirimWhatsapp($peminjaman)
    {
        // Cek apakah user memiliki nomor telepon
        if (!$peminjaman->user || !$peminjaman->user->no_tlpn) {
            \Log::error('WA Gagal: Nomor telepon user tidak ditemukan', [
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $peminjaman->user->id ?? null
            ]);
            return false;
        }

        // Format nomor telepon (hapus spasi, strip, dll)
        $nomor = $this->formatNomorWA($peminjaman->user->no_tlpn);

        // Format pesan
        $pesan = $this->formatPesanWA($peminjaman);

        // Ambil token dari env dengan fallback
        $token = env('FONNTE_TOKEN');

        // Log untuk debugging
        \Log::info('Mengirim WA ke: ' . $nomor);
        \Log::info('Token yang digunakan: ' . ($token ? substr($token, 0, 10) . '...' : 'TOKEN KOSONG'));

        if (!$token) {
            \Log::error('FONNTE_TOKEN tidak ditemukan di .env file');
            return false;
        }

        try {
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => $token
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomor,
                'message' => $pesan,
            ]);

            // Log response
            \Log::info('Response Fonnte: ' . $response->body());

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status']) {
                return true;
            } else {
                \Log::error('WA Gagal: ' . ($result['reason'] ?? $response->body()));
                return false;
            }

        } catch (\Exception $e) {
            \Log::error('Error saat mengirim WA: ' . $e->getMessage());
            return false;
        }
    }

    private function formatNomorWA($nomor)
    {
        // Hapus semua spasi, strip, kurung
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        // Jika diawali 0, ganti dengan 62
        if (substr($nomor, 0, 1) == '0') {
            $nomor = '62' . substr($nomor, 1);
        }

        // Jika diawali +, hapus
        $nomor = ltrim($nomor, '+');

        return $nomor;
    }

    private function formatPesanWA($peminjaman)
    {
        $pesan = "📚 *Peminjaman Disetujui*\n\n";
        $pesan .= "Kode: {$peminjaman->kode_peminjaman}\n";
        $pesan .= "Tanggal Pinjam: {$peminjaman->tanggal_pinjam}\n";
        $pesan .= "Tanggal Kembali: {$peminjaman->tanggal_kembali}\n\n";

        $pesan .= "📖 *Detail Buku:*\n";

        foreach ($peminjaman->detail as $d) {
            // Ambil multiple genre
            $genreNames = $d->buku->kategoris->pluck('nama_kategori')->implode(', ');
            if (empty($genreNames)) $genreNames = '-';

            $pesan .= "• *{$d->buku->judul}*\n";
            $pesan .= "   Genre: {$genreNames}\n";
            $pesan .= "   Rak: {$d->buku->etalase->nama_rak} (Baris {$d->buku->etalase->baris})\n\n";
        }

        $pesan .= "\nSilakan ambil buku di perpustakaan. Terima kasih 🙏";

        return $pesan;
    }

    public function export(Request $request)
    {
        return Excel::download(
            new PeminjamanExport(
                $request->search,
                $request->status,
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ),
            'data_peminjaman_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    // Optional: Method untuk test send WA
    public function testWa($id)
    {
        $p = Peminjaman::with(['user', 'detail.buku.kategoris', 'detail.buku.etalase'])->findOrFail($id);

        $result = $this->kirimWhatsapp($p);

        if ($result) {
            return back()->with('success', 'Test WA berhasil dikirim ke ' . $p->user->no_tlpn);
        } else {
            return back()->with('error', 'Test WA gagal. Cek log untuk detail error.');
        }
    }
}