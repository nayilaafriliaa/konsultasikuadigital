<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Masyarakat;
use App\Models\Konsultasi;
use App\Models\JanjiTemu;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class ControllerDashboardAdmin extends Controller
{
    /**
     * Dashboard Admin
     */
    public function index()
    {
        // Pastikan sudah login menggunakan guard user
        abort_unless(
            Auth::guard('user')->check(),
            403
        );

        $admin = Auth::guard('user')->user();

        // Pastikan yang mengakses adalah Admin
        abort_unless(
            $admin->role === 'admin',
            403
        );


        /*
        |--------------------------------------------------------------------------
        | STATISTIK USER
        |--------------------------------------------------------------------------
        */

        $totalUser = User::count();

        $totalAdmin = User::where(
            'role',
            'admin'
        )->count();

        $totalPetugas = User::where(
            'role',
            'petugas'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK MASYARAKAT
        |--------------------------------------------------------------------------
        */

        $totalMasyarakat = Masyarakat::count();

        $masyarakatMenunggu = Masyarakat::where(
            'status',
            'menunggu'
        )->count();

        $masyarakatDisetujui = Masyarakat::where(
            'status',
            'disetujui'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK KONSULTASI
        |--------------------------------------------------------------------------
        */

        $totalKonsultasi = Konsultasi::count();

        $konsultasiMenunggu = Konsultasi::where(
            'status',
            'menunggu'
        )->count();

        $konsultasiDiproses = Konsultasi::where(
            'status',
            'diproses'
        )->count();

        $konsultasiSelesai = Konsultasi::where(
            'status',
            'selesai'
        )->count();

        $konsultasiDibatalkan = Konsultasi::where(
            'status',
            'dibatalkan'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK JANJI TEMU
        |--------------------------------------------------------------------------
        */

        $totalJanjiTemu = JanjiTemu::count();

        $janjiTemuMenunggu = JanjiTemu::where(
            'status',
            'menunggu'
        )->count();

        $janjiTemuDiproses = JanjiTemu::where(
            'status',
            'diproses'
        )->count();

        $janjiTemuSelesai = JanjiTemu::where(
            'status',
            'selesai'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | KONSULTASI TERBARU
        |--------------------------------------------------------------------------
        */

        $konsultasiTerbaru = Konsultasi::with([
            'masyarakat',
            'petugas',
        ])
            ->latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | MASYARAKAT TERBARU
        |--------------------------------------------------------------------------
        */

        $masyarakatTerbaru = Masyarakat::latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | JANJI TEMU TERBARU
        |--------------------------------------------------------------------------
        */

        $janjiTemuTerbaru = JanjiTemu::with([
            'masyarakat',
            'petugas',
        ])
            ->latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        $notifikasi = Notifikasi::where(
            'userId',
            $admin->id
        )
            ->whereNull('dibacaAt')
            ->latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view(
            'user.dashboard.dashboardadmin',
            compact(
                'admin',

                // User
                'totalUser',
                'totalAdmin',
                'totalPetugas',

                // Masyarakat
                'totalMasyarakat',
                'masyarakatMenunggu',
                'masyarakatDisetujui',

                // Konsultasi
                'totalKonsultasi',
                'konsultasiMenunggu',
                'konsultasiDiproses',
                'konsultasiSelesai',
                'konsultasiDibatalkan',

                // Janji Temu
                'totalJanjiTemu',
                'janjiTemuMenunggu',
                'janjiTemuDiproses',
                'janjiTemuSelesai',

                // Data terbaru
                'konsultasiTerbaru',
                'masyarakatTerbaru',
                'janjiTemuTerbaru',

                // Notifikasi
                'notifikasi'
            )
        );
    }
}