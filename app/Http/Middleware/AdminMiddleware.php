<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login, redirect ke login admin
        if (!auth()->check()) {
            return redirect('/login-admin');
        }

        // Jika login sebagai user biasa (calon siswa), redirect ke dashboard user
        if (!in_array(auth()->user()->role, ['admin', 'superadmin'])) {
            return redirect('/dashboard')->with('error', 'Akses ditolak. Halaman tersebut hanya dapat diakses oleh administrator.');
        }

        return $next($request);
    }
}
