<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class Status
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user && $user->status === 'Aktif') {
            return $next($request);
        }

        // Izinkan akses akun Non Aktif khusus saat sedang di-impersonate oleh Developer yang aktif
        $impersonatorId = $request->session()->get('impersonator_id');
        if ($impersonatorId) {
            $impersonator = User::find($impersonatorId);
            if ($impersonator && $impersonator->isDeveloper() && $impersonator->status === 'Aktif') {
                return $next($request);
            }
        }

        $request->session()->forget([
            'impersonator_id',
            'impersonator_name',
            'impersonator_email',
            'impersonated_at',
        ]);
        Auth::logout();

        Session::flash('error', 'Kamu sudah tidak dapat mengakses');
        return redirect()->route('login');
    }
}
