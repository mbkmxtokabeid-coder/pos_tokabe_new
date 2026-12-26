<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class Developer
{
    /**
     * Hanya mengizinkan pengguna dengan role Developer.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->isDeveloper()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Akses ditolak. Khusus Developer.'], 403);
        }

        Alert::error('Akses Ditolak', 'Halaman ini hanya dapat diakses oleh Developer.');
        return redirect('/welcomeTKB');
    }
}
