<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Cek apakah user memiliki role yang dibutuhkan
        if (!$request->user()->hasRole($role)) {
            // Jika tidak, tolak akses (Error 403 Forbidden)
            abort(403, 'ANDA TIDAK MEMILIKI AKSES.');
        }

        // 3. Jika user memiliki role yang benar, lanjutkan request
        return $next($request);
    }
}