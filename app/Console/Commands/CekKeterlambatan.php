<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Peminjaman;
use Carbon\Carbon;

class CekKeterlambatan extends Command
{
    protected $signature = 'cek:keterlambatan';
    protected $description = 'Cek keterlambatan & kirim notifikasi WhatsApp (Batas Jam 17:00)';

    public function handle()
    {
        $now = Carbon::now(); // Dengan jam
        $batasJam = '17:00:00';

        $this->info("==========================================");
        $this->info("Waktu sekarang: " . $now->format('Y-m-d H:i:s'));
        $this->info("Batas pengembalian: Jam 17:00 WIB");
        $this->info("==========================================");

        // Ambil semua peminjaman aktif
        $data = Peminjaman::with(['user', 'detail.buku'])
            ->whereNotIn('status', ['menunggu', 'selesai'])
            ->get();

        $this->info("Total data diproses: " . $data->count());

        foreach ($data as $p) {
            if (!$p->user || !$p->user->no_tlpn) {
                $this->warn("Skip: User tidak punya nomor telepon - ID: {$p->id}");
                continue;
            }

            // Format nomor WA
            $nomor = $this->formatNomorWA($p->user->no_tlpn);

            // Batas waktu jatuh tempo (tanggal + jam 17:00)
            $jatuhTempoDateTime = Carbon::parse($p->tanggal_kembali . ' 17:00:00');

            // ================= H-1 (REMINDER) =================
            if ($now->copy()->addDay()->toDateString() == $p->tanggal_kembali) {
                $pesan = $this->templateReminder($p);
                $this->kirimWA($nomor, $pesan);
                $this->info("✅ Reminder terkirim ke {$p->user->username}");
            }

            // ================= TERLAMBAT =================
            if ($now->gt($jatuhTempoDateTime)) {
                if ($p->status != 'terlambat') {
                    $p->update(['status' => 'terlambat']);
                    $this->info("📝 Update status {$p->kode_peminjaman} menjadi TERLAMBAT");
                }

                // Hitung hari telat
                if ($now->toDateString() == $p->tanggal_kembali) {
                    $telatHari = 1;
                } else {
                    $telatHari = $now->diffInDays(Carbon::parse($p->tanggal_kembali));
                }

                $pesan = $this->templateTerlambat($p, $telatHari);
                $this->kirimWA($nomor, $pesan);
                $this->info("⚠️ Notif terlambat ke {$p->user->username} (telat {$telatHari} hari)");
            }
        }

        $this->info("==========================================");
        $this->info('Cek keterlambatan selesai');
        $this->info("==========================================");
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

    private function getListBuku($p)
    {
        $list = "";
        foreach ($p->detail as $i => $d) {
            $judul = $d->buku->judul ?? 'Buku tidak ditemukan';
            $list .= ($i + 1) . ". {$judul}\n";
        }
        return $list ?: '-';
    }

    private function templateReminder($p)
    {
        $listBuku = $this->getListBuku($p);

        return "📚 *Reminder Pengembalian Buku*\n\n"
            . "Halo *{$p->user->username}*,\n\n"
            . "Detail peminjaman:\n\n"
            . "📌 Kode : {$p->kode_peminjaman}\n"
            . "📅 Pinjam : {$p->tanggal_pinjam}\n"
            . "⏳ Jatuh Tempo : {$p->tanggal_kembali} (Jam 17:00 WIB)\n\n"
            . "📚 *Daftar Buku:*\n{$listBuku}\n"
            . "⚠️ *BESOK* jam 17:00 WIB adalah batas akhir pengembalian!\n\n"
            . "Harap segera dikembalikan agar tidak dikenakan denda.\n\n"
            . "Terima kasih 🙏";
    }

    private function templateTerlambat($p, $hari)
    {
        $listBuku = $this->getListBuku($p);
        $denda = $hari * 5000;

        return "⚠️ *PEMINJAMAN TERLAMBAT* ⚠️\n\n"
            . "Halo *{$p->user->username}*,\n\n"
            . "📌 Kode : {$p->kode_peminjaman}\n"
            . "📅 Jatuh Tempo : {$p->tanggal_kembali} (Jam 17:00 WIB)\n"
            . "⏱️ Terlambat : *{$hari} hari*\n\n"
            . "📚 *Daftar Buku:*\n{$listBuku}\n\n"
            . "💰 *Denda yang harus dibayar:*\n"
            . "   Rp " . number_format($denda, 0, ',', '.') . " (Rp 5.000/hari)\n\n"
            . "⚠️ Segera kembalikan buku ke perpustakaan!\n\n"
            . "Terima kasih 🙏";
    }

    private function kirimWA($nomor, $pesan)
    {
        $token = env('FONNTE_TOKEN');
        if (!$token) {
            $this->error('FONNTE_TOKEN tidak ditemukan!');
            return false;
        }

        try {
            $response = \Http::timeout(30)->withHeaders([
                'Authorization' => $token
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomor,
                'message' => $pesan,
            ]);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status'] == true) {
                return true;
            } else {
                $this->error('WA Error: ' . ($result['reason'] ?? $response->body()));
                return false;
            }
        } catch (\Exception $e) {
            $this->error('Exception: ' . $e->getMessage());
            return false;
        }
    }
}