<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class Pemilik
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (in_array(strtolower((string) auth()->user()->role), ['pemilik', 'developer'], true)) {
            return $next($request);
        }
        Alert::error('Kamu tidak memiliki akses Pemilik');
        return redirect('/');
    }
}
