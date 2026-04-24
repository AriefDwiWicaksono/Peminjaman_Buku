<?php
// app/Http/Controllers/Admin/PengembalianController.php

namespace App\Http\Controllers\Admin;

use App\Exports\PengembalianExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\DetailPengembalian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'pengembalian']);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_peminjaman', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function ($userQuery) use ($request) {
                      $userQuery->where('username', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->status && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan status pembayaran
        if ($request->payment_status && $request->payment_status != '') {
            $query->whereHas('pengembalian', function ($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        if ($request->tanggal_mulai && $request->tanggal_mulai != '') {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->tanggal_selesai && $request->tanggal_selesai != '') {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        $data = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pengembalian.index', compact('data'));
    }

    public function form($id)
    {
        $p = Peminjaman::with([
            'detail.buku.kategoris',
            'detail.buku.etalase',
            'user'
        ])->findOrFail($id);

        if ($p->pengembalian) {
            return redirect('/admin/pengembalian')->with('error', 'Sudah dikembalikan');
        }

        if (!in_array($p->status, ['disetujui', 'pengajuan', 'terlambat'])) {
            return back()->with('error', 'Belum bisa diproses');
        }

        return view('admin.pengembalian.form', compact('p'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'kondisi' => 'required|array',
            'metode_pembayaran' => 'required|in:cash',
        ]);

        $p = Peminjaman::with([
            'detail.buku.kategoris',
            'detail.buku.etalase',
            'user'
        ])->findOrFail($id);

        if ($p->pengembalian) {
            return back()->with('error', 'Sudah diproses sebelumnya');
        }

        DB::beginTransaction();

        try {
            $today = Carbon::now(); // Dengan jam untuk cek telat

            // 🔥 PERUBAHAN: Batas waktu jam 17:00
            $batasJam = $p->batas_waktu ?? '17:00:00';
            $jatuhTempoDateTime = Carbon::parse($p->tanggal_kembali . ' ' . $batasJam);

            $telatHari = 0;
            $dendaTelat = 0;

            // Cek keterlambatan berdasarkan jam 17:00
            if ($today->gt($jatuhTempoDateTime)) {
                // Hitung hari telat
                if ($today->toDateString() == $p->tanggal_kembali) {
                    $telatHari = 1;
                } else {
                    $telatHari = $today->diffInDays(Carbon::parse($p->tanggal_kembali));
                }
                $dendaTelat = $telatHari * 5000;
            }

            // Status payment = pending (menunggu pembayaran cash)
            $pengembalian = Pengembalian::create([
                'peminjaman_id' => $p->id,
                'tanggal_kembali_real' => $today,
                'metode_pembayaran' => 'cash',
                'payment_status' => 'pending',
            ]);

            $totalDenda = $dendaTelat;

            foreach ($p->detail as $d) {
                $kondisi = $request->kondisi[$d->buku_id] ?? 'baik';
                $dendaKondisi = 0;
                $hargaBuku = $d->buku->harga ?? 0;

                if ($kondisi == 'rusak') {
                    $dendaKondisi = $hargaBuku * 0.5;
                }
                if ($kondisi == 'hilang') {
                    $dendaKondisi = $hargaBuku;
                }

                $totalDenda += $dendaKondisi;

                DetailPengembalian::create([
                    'pengembalian_id' => $pengembalian->id,
                    'buku_id' => $d->buku_id,
                    'kondisi' => $kondisi,
                    'denda' => $dendaKondisi,
                ]);

                if ($kondisi != 'hilang') {
                    $d->buku->increment('stok');
                }
            }

            $pengembalian->update([
                'total_denda' => $totalDenda,
                'bukti_pembayaran' => null
            ]);

            $p->update(['status' => 'selesai']);

            // Kirim WhatsApp
            $waSent = $this->kirimWA($p, $today, $telatHari, $dendaTelat, $totalDenda);

            DB::commit();

            $message = 'Pengembalian berhasil diproses! Silakan konfirmasi pembayaran setelah user membayar cash.';
            if (!$waSent) {
                $message .= ' (Notifikasi WhatsApp gagal dikirim)';
            }

            return redirect()->route('pengembalian.detail', $p->id)->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error store pengembalian: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function confirmPayment($id)
    {
        try {
            $pengembalian = Pengembalian::with('peminjaman.user')->findOrFail($id);

            if ($pengembalian->payment_status == 'paid') {
                return redirect()->back()->with('error', 'Pembayaran sudah dikonfirmasi sebelumnya');
            }

            $pengembalian->payment_status = 'paid';
            $pengembalian->save();

            $waSent = $this->kirimNotifikasiLunas($pengembalian);

            $message = 'Pembayaran telah dikonfirmasi. Status: LUNAS';
            if (!$waSent) {
                $message .= ' (Notifikasi WhatsApp gagal dikirim)';
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Error confirm payment: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengkonfirmasi pembayaran: ' . $e->getMessage());
        }
    }

    private function kirimNotifikasiLunas($pengembalian)
    {
        $user = $pengembalian->peminjaman->user;

        if (!$user || !$user->no_tlpn) {
            Log::warning('WA Gagal: Nomor telepon user tidak ditemukan');
            return false;
        }

        $nomor = $this->formatNomorWA($user->no_tlpn);
        $pesan = "✅ *Pembayaran Denda LUNAS*\n\n";
        $pesan .= "Kode: {$pengembalian->peminjaman->kode_peminjaman}\n";
        $pesan .= "Total Denda: Rp " . number_format($pengembalian->total_denda, 0, ',', '.') . "\n";
        $pesan .= "Status: LUNAS ✅\n\n";
        $pesan .= "Terima kasih telah melakukan pembayaran. 🙏";

        return $this->sendWa($nomor, $pesan);
    }

    private function kirimWA($p, $today, $telatHari, $dendaTelat, $totalDenda)
    {
        if (!$p->user || !$p->user->no_tlpn) {
            Log::warning('WA Gagal: Nomor telepon user tidak ditemukan');
            return false;
        }

        $nomor = $this->formatNomorWA($p->user->no_tlpn);
        $batasJam = $p->batas_waktu ?? '17:00';

        $pesan = "📚 *Pengembalian Buku*\n\n";
        $pesan .= "Kode: {$p->kode_peminjaman}\n";
        $pesan .= "Tanggal Pinjam: {$p->tanggal_pinjam}\n";
        $pesan .= "Jatuh Tempo: {$p->tanggal_kembali} (Jam {$batasJam} WIB)\n";
        $pesan .= "Dikembalikan: {$today->format('Y-m-d H:i:s')}\n\n";

        if ($telatHari > 0) {
            $pesan .= "⚠️ *Terlambat {$telatHari} hari*\n";
            $pesan .= "   Denda telat: Rp " . number_format($dendaTelat, 0, ',', '.') . "\n\n";
        }

        $pesan .= "💰 *Total Denda:* Rp " . number_format($totalDenda, 0, ',', '.') . "\n";
        $pesan .= "Metode Pembayaran: Cash (Tunai)\n\n";
        $pesan .= "Silakan lakukan pembayaran denda kepada petugas perpustakaan.\n\n";
        $pesan .= "Terima kasih telah menggunakan layanan perpustakaan kami 🙏";

        return $this->sendWa($nomor, $pesan);
    }

    private function formatNomorWA($nomor)
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);
        if (substr($nomor, 0, 1) == '0') {
            $nomor = '62' . substr($nomor, 1);
        }
        if (substr($nomor, 0, 1) == '8') {
            $nomor = '62' . $nomor;
        }
        return $nomor;
    }

    private function sendWa($nomor, $pesan)
    {
        $token = env('FONNTE_TOKEN');
        if (!$token) {
            Log::error('FONNTE_TOKEN tidak ditemukan');
            return false;
        }

        try {
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => $token
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomor,
                'message' => $pesan,
            ]);

            $result = $response->json();
            Log::info('Response Fonnte: ' . json_encode($result));

            return $response->successful() && isset($result['status']) && $result['status'] == true;

        } catch (\Exception $e) {
            Log::error('Error WA: ' . $e->getMessage());
            return false;
        }
    }

    public function detail($id)
    {
        $p = Peminjaman::with([
            'user',
            'pengembalian.detail.buku.kategoris',
            'pengembalian.detail.buku.etalase'
        ])->findOrFail($id);

        if (!$p->pengembalian) {
            return back()->with('error', 'Data belum ada');
        }

        return view('admin.pengembalian.detail', compact('p'));
    }

    public function export(Request $request)
    {
        return Excel::download(
            new PengembalianExport(
                $request->search,
                $request->status,
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ),
            'data_pengembalian_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    public function testWa($id)
    {
        $pengembalian = Pengembalian::with('peminjaman.user')->findOrFail($id);
        $result = $this->kirimNotifikasiLunas($pengembalian);

        if ($result) {
            return back()->with('success', 'Test WA berhasil dikirim');
        } else {
            return back()->with('error', 'Test WA gagal. Cek log untuk detail error.');
        }
    }
}