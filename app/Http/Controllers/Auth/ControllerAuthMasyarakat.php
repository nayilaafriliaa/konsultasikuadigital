<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ControllerAuthMasyarakat extends Controller
{
    // Menampilkan halaman login masyarakat
    public function showLogin()
    {
        return view('auth.loginmasyarakat');
    }

    // Menampilkan halaman registrasi masyarakat
    public function showRegister()
    {
        return view('auth.registermasyarakat');
    }

    // Proses registrasi masyarakat

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:masyarakat,username',
            'email' => 'nullable|email|max:255|unique:masyarakat,email',
            'noHp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        Masyarakat::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'noHp' => $validated['noHp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'password' => $validated['password'],
            'status' => 'pending',
        ]);

        return redirect()->route('login.masyarakat')
            ->with(
                'success',
                'Pendaftaran berhasil! Akun Anda sedang menunggu persetujuan admin.'
            );
    }

    // Proses login masyarakat
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        if (!Auth::guard('masyarakat')->attempt($credentials)) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ])
                ->onlyInput('username');
        }

        $masyarakat = Auth::guard('masyarakat')->user();

        // Periksa status persetujuan akun
        if ($masyarakat->status !== 'disetujui') {
            Auth::guard('masyarakat')->logout();

            $pesan = $masyarakat->status === 'pending'
                ? 'Akun Anda masih menunggu persetujuan admin.'
                : 'Pendaftaran akun Anda ditolak. Silakan hubungi admin KUA.';

            return back()->withErrors([
                'username' => $pesan,
            ])->onlyInput('username');
        }

        // Regenerasi session setelah berhasil login
        $request->session()->regenerate();

        return redirect()->route('dashboard.masyarakat');
    }

    // Logout masyarakat
    public function logout(Request $request)
    {
        Auth::guard('masyarakat')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.masyarakat')
            ->with('success', 'Anda berhasil logout.');
    }
}
