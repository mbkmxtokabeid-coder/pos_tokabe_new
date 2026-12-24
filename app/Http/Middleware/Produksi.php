<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class Produksi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {

        if (in_array(strtolower((string) auth()->user()->role), ['produksi', 'developer'], true)) {
            return $next($request);
        }
        Alert::error('Kamu tidak memiliki akses produksi');
        return redirect('/');
    }
}
