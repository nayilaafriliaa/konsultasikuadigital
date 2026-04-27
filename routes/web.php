<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Landing\LandingController;

use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\PenyewaAuthController;

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Penyewa\PenyewaDashboardController;

use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\PenyewaController;
use App\Http\Controllers\Master\KategoriController;
use App\Http\Controllers\Master\MerkController;
use App\Http\Controllers\Master\KondisiController;
use App\Http\Controllers\Master\AlatController;

use App\Http\Controllers\Transaksi\PemesananController;
use App\Http\Controllers\Transaksi\PembayaranController;
use App\Http\Controllers\Transaksi\DendaController;
use App\Http\Controllers\Transaksi\ArtikelController;
use App\Http\Controllers\Transaksi\KomentarController;

/*
|--------------------------------------------------------------------------
| DEFAULT LOGIN REDIRECT (WAJIB ADA)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return redirect()->route('auth.user.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| LANDING PAGE (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::controller(LandingController::class)->group(function () {

    Route::get('/', 'home')->name('home');
    Route::get('/detailartikel/{id}', 'detailArtikel')->name('detailartikel');

    Route::get('/daftarkategori', 'daftarKategori')->name('daftarkategori');
    Route::get('/kategori/{id}', 'kategori')->name('kategori');

    Route::get('/tentang', 'tentang')->name('tentang');
    Route::get('/kontak', 'kontak')->name('kontak');
    Route::get('/daftarisi', 'daftarIsi')->name('daftarisi');
});

/*
|--------------------------------------------------------------------------
| AUTH USER (ADMIN & PETUGAS)
|--------------------------------------------------------------------------
*/
Route::prefix('auth/user')->name('auth.user.')->group(function () {

    Route::get('/login', [UserAuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [UserAuthController::class, 'prosesLogin'])
        ->name('proses');

    Route::post('/logout', [UserAuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| AUTH PENYEWA
|--------------------------------------------------------------------------
*/
Route::prefix('auth/penyewa')->name('auth.penyewa.')->group(function () {

    Route::get('/login', [\App\Http\Controllers\Auth\PenyewaAuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [\App\Http\Controllers\Auth\PenyewaAuthController::class, 'prosesLogin'])
        ->name('proses');

    Route::get('/register', [\App\Http\Controllers\Auth\PenyewaAuthController::class, 'register'])
        ->name('register');

    Route::post('/logout', [\App\Http\Controllers\Auth\PenyewaAuthController::class, 'logout'])
        ->name('logout');
});


/*
|--------------------------------------------------------------------------
| ZONA USER (ADMIN & PETUGAS)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,petugas'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        /*
        | DASHBOARD
        */
        Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
            ->name('dashboard.admin');

        Route::get('/dashboard/petugas', [DashboardController::class, 'petugas'])
            ->name('dashboard.petugas');

        /*
        | MASTER DATA
        */
        Route::prefix('master')->name('master.')->group(function () {

            Route::resource('user', UserController::class);
            Route::resource('penyewa', PenyewaController::class);
            Route::resource('kategori', KategoriController::class);
            Route::resource('merk', MerkController::class);
            Route::resource('kondisi', KondisiController::class);
            Route::resource('alat', AlatController::class);
        });

        /*
        | TRANSAKSI
        */
        Route::prefix('transaksi')->name('transaksi.')->group(function () {

            Route::resource('pemesanan', PemesananController::class);
            Route::resource('pembayaran', PembayaranController::class);
            Route::resource('denda', DendaController::class);
        });

        /*
        | ARTIKEL
        */
        Route::resource('artikel', ArtikelController::class);

        /*
        | KOMENTAR
        */
        Route::resource('komentar', KomentarController::class);
    });

/*
|--------------------------------------------------------------------------
| ZONA PENYEWA (SETELAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'penyewa'])
    ->prefix('penyewa')
    ->name('penyewa.')
    ->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\dashboard\PenyewaDashboardController::class, 'index'])
            ->name('dashboard');
    });