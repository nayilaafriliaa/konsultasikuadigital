<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Artikel;

class LandingController extends Controller
{
    // HOME
    public function home()
    {
        $artikel = Artikel::latest()->get();

        return view('landing.home', compact('artikel'));
    }

    // DETAIL ARTIKEL
    public function detailArtikel($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('landing.detailartikel', compact('artikel'));
    }
}