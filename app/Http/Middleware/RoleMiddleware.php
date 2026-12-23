<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Jika role user tidak ada dalam daftar role yang diizinkan
        if (!in_array(Auth::user()->role, $roles)) {
            // Pimpinan mencoba masuk halaman Admin, kembalikan ke Dashboard
            if (Auth::user()->role === 'pimpinan') {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
            // Admin mencoba masuk halaman Pimpinan, kembalikan ke Data Pendaftar
            return redirect()->route('admin.registrations.index')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}