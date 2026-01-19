<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }

        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'posisi' => 'required|in:kepala perawat,perawat,kepegawaian,direktur', // ✅ Tambahkan direktur
        ]);

        $username = $request->username;
        $password = $request->password;
        $posisi = $request->posisi;

        // Cari user berdasarkan username dan posisi
        $user = User::where('username', $username)
                    ->where('posisi', $posisi)
                    ->first();

        // Debug: Uncomment untuk cek data user
        // dd([
        //     'user_found' => $user ? 'Yes' : 'No',
        //     'username' => $username,
        //     'posisi' => $posisi,
        //     'user_data' => $user
        // ]);

        // Cek apakah user ditemukan
        if (!$user) {
            return redirect()->back()
                ->with('message', 'Username atau posisi tidak ditemukan!')
                ->withInput($request->only('username'));
        }

        // Cek password
        if (!Hash::check($password, $user->password)) {
            return redirect()->back()
                ->with('message', 'Password salah!')
                ->withInput($request->only('username'));
        }

        // Login user
        Auth::login($user);

        // Redirect ke dashboard sesuai posisi
        return $this->redirectToDashboard();
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('message', 'Anda telah berhasil logout.');
    }

    /**
     * Redirect ke dashboard sesuai role
     */
    private function redirectToDashboard()
    {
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
}