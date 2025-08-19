<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login dan rolenya adalah 'user'
        if (Auth::check() && Auth::user()->role === 'user') {
            return $next($request);
        }

        // Jika user adalah admin, arahkan ke dashboard admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Anda adalah Admin, silakan akses melalui dashboard Admin.');
        }

        // Jika belum login atau role bukan user/admin, arahkan ke halaman login
        return redirect('/login')->with('error', 'Akses ditolak!');
    }
}