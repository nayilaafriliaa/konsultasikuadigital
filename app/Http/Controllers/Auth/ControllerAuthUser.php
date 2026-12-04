<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerAuthUser extends Controller
{
    // Menampilkan halaman login Admin dan Petugas
    public function showLogin()
    {
        return view('auth.loginuser');
    }

    // Proses login Admin dan Petugas
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        // Gunakan guard user, bukan web
        if (!Auth::guard('user')->attempt($credentials)) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ])
                ->onlyInput('username');
        }

        $user = Auth::guard('user')->user();

        // Periksa status akun
        if ($user->status !== 'aktif') {
            Auth::guard('user')->logout();

            return back()->withErrors([
                'username' => 'Akun Anda sedang tidak aktif.',
            ]);
        }

        // Periksa hak akses
        if (!in_array($user->role, ['admin', 'petugas'])) {
            Auth::guard('user')->logout();

            return back()->withErrors([
                'username' => 'Role akun tidak memiliki akses.',
            ]);
        }

        // Regenerasi session setelah login
        $request->session()->regenerate();

        // Arahkan sesuai role pengguna
        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('dashboard.petugas');
        }

        return redirect()->route('login.user');
    }

    // Logout Admin dan Petugas
    public function logout(Request $request)
    {
        Auth::guard('user')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.user')
            ->with('success', 'Anda berhasil logout.');
    }
}
