<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login, redirect ke halaman PPDB
        if (!auth()->check()) {
            return redirect('/ppdb');
        }

        // Jika login sebagai admin/superadmin, redirect ke dashboard admin
        if (auth()->user()->isAdmin()) {
            return redirect('/admin/dashboard')->with('error', 'Akses ditolak. Halaman tersebut hanya dapat diakses oleh calon siswa.');
        }

        return $next($request);
    }
}
