<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class CekPinjamanAktif
{
    public function handle(Request $request, Closure $next)
    {
        // Hanya untuk user yang login
        if (auth()->check()) {
            $user = auth()->user();

            // Cek apakah user punya pinjaman aktif
            $hasActiveLoan = Peminjaman::where('user_id', $user->id)
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->exists();

            // Share ke semua view
            view()->share('hasActiveLoanGlobal', $hasActiveLoan);

            // Simpan di session agar bisa diakses
            session(['has_active_loan' => $hasActiveLoan]);
        }

        return $next($request);
    }
}