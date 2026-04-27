<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PenyewaAuthController extends Controller
{
    /* ===============================
     | FORM LOGIN
     |===============================*/
    public function login()
    {
        return view('auth.loginpenyewa');
    }

    /* ===============================
     | PROSES LOGIN
     |===============================*/
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = DB::table('penyewa')
            ->where('username', $request->username)
            ->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan');
        }

        if (!password_verify($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        // 🔐 REGENERATE DULU (AMAN)
        $request->session()->regenerate();

        // ✅ SESSION YANG AKAN DICEK MIDDLEWARE
        session([
            'id_user' => $user->id,
            'role'    => 'penyewa',
        ]);

        return redirect()->route('penyewa.dashboard');
    }

    /* ===============================
     | FORM REGISTER
     |===============================*/
    public function register()
    {
        return view('auth.registerpenyewa');
    }

    /* ===============================
     | LOGOUT
     |===============================*/
    public function logout()
    {
        Session::flush();
        return redirect()->route('auth.penyewa.login');
    }
}