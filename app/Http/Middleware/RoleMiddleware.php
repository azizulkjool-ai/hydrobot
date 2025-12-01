<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Kalau user punya role yang sesuai, silakan lewat
        if (Auth::check() && Auth::user()->role === $role) {
            return $next($request);
        }
        // Kalau tidak, tendang keluar (403)
        abort(403, 'Akses Ditolak! Anda bukan ' . ucfirst($role));
    }
}