<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DendaController extends Controller
{
    public function index()
    {
        $denda = DB::table('denda')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.denda.index', compact('denda'));
    }
}