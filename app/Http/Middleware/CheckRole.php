<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/')->with('message', 'Anda harus login terlebih dahulu.');
        }

        // Cek apakah posisi user sesuai dengan role yang dibutuhkan
        if (Auth::user()->posisi !== $role) {
            // Redirect ke dashboard sesuai posisi user
            $posisi = Auth::user()->posisi;
            
            if ($posisi === 'kepala perawat') {
                return redirect()->route('admin.dashboard');
            } elseif ($posisi === 'direktur') {
                return redirect()->route('direktur.dashboard');
            } elseif ($posisi === 'kepegawaian') {
                return redirect()->route('kepegawaian.dashboard');
            } else {
                return redirect()->route('perawat.dashboard');
            }
        }

        return $next($request);
    }
}