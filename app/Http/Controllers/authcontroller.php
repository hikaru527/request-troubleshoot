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
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login user/admin
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Jika user tidak ditemukan atau password salah
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah!');
        }

        // Simpan ke session manual (konsep kamu)
        session([
            'user_id' => $user->id,
            'role' => $user->role,
        ]);

        // ✅ Sinkronkan juga ke sistem Auth Laravel
        Auth::login($user);

        // Arahkan sesuai role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    /**
     * Logout user/admin
     */
    public function logout()
    {
        // Logout dari Auth Laravel dan hapus session manual
        Auth::logout();
        session()->flush();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
