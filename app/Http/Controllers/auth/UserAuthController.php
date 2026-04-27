<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\ModelUser;

class UserAuthController extends Controller
{
    // ======================
    // HALAMAN LOGIN
    // ======================
    public function login()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.loginuser');
    }

    // ======================
    // PROSES LOGIN
    // ======================
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = ModelUser::where('username', $request->username)->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Username tidak ditemukan');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withInput()->with('error', 'Password salah');
        }

        Auth::login($user);

        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    // ======================
    // LOGOUT
    // ======================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.user.login');
    }

    // ======================
    // REDIRECT ROLE (FIXED)
    // ======================
    private function redirectByRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('user.dashboard.admin');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('user.dashboard.petugas');
        }

        return redirect()->route('home');
    }
}