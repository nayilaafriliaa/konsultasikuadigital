<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Models\Informasi;

class ControllerLanding extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN BERANDA
    |--------------------------------------------------------------------------
    */

    public function home()
    {
        $informasi = Informasi::query()
            ->where('status', 'diterbitkan')
            ->where(function ($query) {
                $query->whereNull('diterbitkanAt')
                    ->orWhere('diterbitkanAt', '<=', now());
            })
            ->latest('diterbitkanAt')
            ->latest('id')
            ->take(6)
            ->get();

        $faq = FAQ::query()
            ->where('status', 'aktif')
            ->orderBy('urutan')
            ->orderBy('id')
            ->take(10)
            ->get();

        return view('landing.home', compact('informasi', 'faq'));
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN UTAMA LAYANAN
    |--------------------------------------------------------------------------
    */

    public function layanan()
    {
        return view('landing.layanan');
    }


    /*
    |--------------------------------------------------------------------------
    | NAVIGASI KE BAGIAN KONSULTASI
    |--------------------------------------------------------------------------
    */

    public function konsultasi()
    {
        return redirect()->to(
            route('layanan') . '#detail-konsultasi'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | NAVIGASI KE BAGIAN VERIFIKASI IDENTITAS
    |--------------------------------------------------------------------------
    */

    public function verifikasiIdentitas()
    {
        return redirect()->to(
            route('layanan') . '#detail-verifikasi'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | NAVIGASI KE BAGIAN JANJI TEMU
    |--------------------------------------------------------------------------
    */

    public function janjiTemu()
    {
        return redirect()->to(
            route('layanan') . '#detail-janji'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN INFORMASI
    |--------------------------------------------------------------------------
    */

    public function informasi()
    {
        $informasi = Informasi::query()
            ->where('status', 'diterbitkan')
            ->where(function ($query) {
                $query->whereNull('diterbitkanAt')
                    ->orWhere('diterbitkanAt', '<=', now());
            })
            ->latest('diterbitkanAt')
            ->latest('id')
            ->paginate(9);

        return view('landing.informasi', compact('informasi'));
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL INFORMASI
    |--------------------------------------------------------------------------
    */

    public function detailInformasi($id)
    {
        $informasi = Informasi::query()
            ->where('status', 'diterbitkan')
            ->where(function ($query) {
                $query->whereNull('diterbitkanAt')
                    ->orWhere('diterbitkanAt', '<=', now());
            })
            ->findOrFail($id);

        return view('landing.detailinformasi', compact('informasi'));
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN TENTANG KAMI
    |--------------------------------------------------------------------------
    */

    public function tentang()
    {
        return view('landing.tentang');
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN KONTAK
    |--------------------------------------------------------------------------
    */

    public function kontak()
    {
        return view('landing.kontak');
    }
}
