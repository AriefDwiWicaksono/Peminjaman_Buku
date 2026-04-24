<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // ================= ADMIN =================
        if ($role == 'admin') {

            if (!Auth::guard('admin')->check()) {
                return redirect('/admin/login');
            }

            if (Auth::guard('admin')->user()->role != 'admin') {
                abort(403, 'Akses ditolak');
            }
        }

        // ================= USER =================
        if ($role == 'user') {

            if (!Auth::check()) {
                return redirect('/login');
            }

            if (auth()->user()->role != 'user') {
                abort(403, 'Akses ditolak');
            }
        }

        return $next($request);
    }
}