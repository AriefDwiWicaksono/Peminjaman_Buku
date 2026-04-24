<?php
// app/Http/Controllers/User/PaymentController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengembalian;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // Tampilkan halaman pembayaran
    public function showPayment($pengembalianId)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'detail.buku'])
            ->findOrFail($pengembalianId);

        if ($pengembalian->peminjaman->user_id != auth()->id()) {
            abort(403);
        }

        if ($pengembalian->payment_status == 'paid') {
            return redirect('/profile')->with('success', 'Pembayaran sudah lunas');
        }

        return view('user.payment.index', compact('pengembalian'));
    }

    // Buat transaksi Midtrans
    public function createTransaction($pengembalianId)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user'])
            ->findOrFail($pengembalianId);

        if ($pengembalian->peminjaman->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($pengembalian->total_denda <= 0) {
            return response()->json(['error' => 'Tidak ada denda yang harus dibayar'], 400);
        }

        $user = auth()->user();
        $orderId = 'RET-' . $pengembalian->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $pengembalian->total_denda,
            ],
            'customer_details' => [
                'first_name' => $user->username,
                'email' => $user->email,
                'phone' => $user->no_tlpn ?? '08123456789',
            ],
            'item_details' => [
                [
                    'id' => 'denda_' . $pengembalian->id,
                    'price' => (int) $pengembalian->total_denda,
                    'quantity' => 1,
                    'name' => 'Denda Pengembalian Buku',
                ]
            ],
            'custom_field1' => (string) $pengembalian->id,
            'custom_field2' => (string) auth()->id(),
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $pengembalian->update([
                'snap_token' => $snapToken,
                'order_id' => $orderId,
            ]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'order_id' => $orderId,
            ]);

        } catch (\Exception $e) {
            \Log::error('Midtrans Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Cek status pembayaran
    public function checkStatus($pengembalianId)
    {
        $pengembalian = Pengembalian::findOrFail($pengembalianId);

        if ($pengembalian->peminjaman->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'status' => $pengembalian->payment_status,
            'total_denda' => $pengembalian->total_denda,
            'metode_pembayaran' => $pengembalian->metode_pembayaran,
        ]);
    }

    // Webhook dari Midtrans
    public function handleNotification(Request $request)
    {
        try {
            $notification = new Notification();

            $orderId = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $paymentType = $notification->payment_type;

            $pengembalian = Pengembalian::where('order_id', $orderId)->first();

            if (!$pengembalian) {
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            DB::beginTransaction();

            if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
                $pengembalian->update([
                    'payment_status' => 'paid',
                    'payment_type' => $paymentType,
                    'paid_at' => Carbon::now(),
                ]);
            } elseif ($transactionStatus == 'pending') {
                $pengembalian->update([
                    'payment_status' => 'pending',
                    'payment_type' => $paymentType,
                ]);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $pengembalian->update([
                    'payment_status' => 'failed',
                ]);
            }

            DB::commit();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function manualSuccess(Request $request, $id)
    {
        try {
            $pengembalian = Pengembalian::with(['peminjaman'])->findOrFail($id);

            // Pastikan milik user yang login
            if ($pengembalian->peminjaman->user_id != auth()->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Update status
            $pengembalian->update([
                'payment_status' => 'paid',
                'paid_at' => now(),  // Gunakan now() bukan Carbon::now() langsung
                'payment_type' => 'credit_card'
            ]);

            // Log untuk debugging
            \Log::info('Manual success called', [
                'id' => $id,
                'payment_status' => $pengembalian->payment_status,
                'paid_at' => $pengembalian->paid_at
            ]);

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            \Log::error('Manual success error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}