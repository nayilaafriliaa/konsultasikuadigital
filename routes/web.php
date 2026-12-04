<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// AUTH
use App\Http\Controllers\Auth\ControllerAuthUser;
use App\Http\Controllers\Auth\ControllerAuthMasyarakat;

// LANDING
use App\Http\Controllers\Landing\ControllerLanding;

// DASHBOARD
use App\Http\Controllers\Dashboard\ControllerDashboardAdmin;
use App\Http\Controllers\Dashboard\ControllerDashboardPetugas;
use App\Http\Controllers\Dashboard\ControllerDashboardMasyarakat;

// MASTER
use App\Http\Controllers\Master\ControllerUser;
use App\Http\Controllers\Master\ControllerMasyarakat;
use App\Http\Controllers\Master\ControllerInformasi;
use App\Http\Controllers\Master\ControllerFAQ;
use App\Http\Controllers\Master\ControllerKnowledgeBase;
use App\Http\Controllers\Master\ControllerProfilUser;

// KONSULTASI
use App\Http\Controllers\Konsultasi\ControllerKonsultasi;
use App\Http\Controllers\Konsultasi\ControllerPesanKonsultasi;

// JANJI TEMU
use App\Http\Controllers\JanjiTemu\ControllerJanjiTemu;
use App\Http\Controllers\JanjiTemu\ControllerJadwalPetugas;

// IDENTITAS
use App\Http\Controllers\Identitas\ControllerVerifikasiIdentitas;

// NOTIFIKASI
use App\Http\Controllers\Notifikasi\ControllerNotifikasi;

// TESTIMONI
use App\Http\Controllers\Testimoni\ControllerTestimoni;

// CHATBOT
use App\Http\Controllers\Chatbot\ControllerChatbot;

// KATEGORI INFORMASI
use App\Http\Controllers\Master\ControllerKategoriInformasi;

// KOMENTAR INFORMASI
use App\Http\Controllers\Master\ControllerKomentarInformasi;

// PENGATURAN
use App\Http\Controllers\Master\ControllerPengaturan;

// LAPORAN RIWAYAT LOGIN
use App\Http\Controllers\Laporan\ControllerLaporanLoginHistory;

// ZONA MASYARAKAT
use App\Http\Controllers\ZonaMasyarakat\ControllerZonaMasyarakat;

// LAPORAN
use App\Http\Controllers\Laporan\ControllerLaporanKonsultasi;
use App\Http\Controllers\Laporan\ControllerLaporanJanjiTemu;
use App\Http\Controllers\Laporan\ControllerLaporanMasyarakat;
use App\Http\Controllers\Laporan\ControllerLaporanIdentitas;



/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
|
| Public
| Tidak membutuhkan login.
|
*/

Route::controller(ControllerLanding::class)->group(function () {

    // LANDING PAGE
    Route::get('/', 'home')->name('home');

    // LAYANAN
    Route::get('/layanan', 'layanan')->name('layanan');
    Route::get('/layanan/konsultasi', 'konsultasi')->name('layanan.konsultasi');
    Route::get('/layanan/verifikasi-identitas', 'verifikasiIdentitas')->name('layanan.verifikasi');
    Route::get('/layanan/janji-temu', 'janjiTemu')->name('layanan.janjiTemu');

    // INFORMASI PUBLIK
    Route::get('/informasi', 'informasi')->name('informasi');
    Route::get('/informasi/detail/{id}', 'detailInformasi')->name('informasi.detail');
    
    /*
|--------------------------------------------------------------------------
| FAQ PUBLIK
|--------------------------------------------------------------------------
*/

    Route::get('/faq', [
        ControllerFAQ::class,
        'indexPublik'
    ])->name('faq.publik');

    // TENTANG DAN KONTAK
    Route::get('/tentang', 'tentang')->name('tentang');
    Route::get('/kontak', 'kontak')->name('kontak');
});


/*
|--------------------------------------------------------------------------
| AUTH ADMIN & PETUGAS
|--------------------------------------------------------------------------
|
| Guard : user
|
*/

Route::controller(ControllerAuthUser::class)->group(function () {

    /*
    | LOGIN
    */

    Route::get('/loginuser', 'showLogin')
        ->name('login.user');

    Route::post('/loginuser', 'login')
        ->name('login.user.process');


    /*
    | LOGOUT
    */

    Route::post('/logoutuser', 'logout')
        ->name('logout.user');
});

Route::middleware(['auth:user'])->group(function () {

    Route::get('/profileuser', [ControllerProfilUser::class, 'index'])
        ->name('profile.user');

    Route::put('/profileuser', [ControllerProfilUser::class, 'update'])
        ->name('profile.user.update');
});

/*
|--------------------------------------------------------------------------
| AUTH MASYARAKAT
|--------------------------------------------------------------------------
|
| Guard : masyarakat
|
*/

Route::controller(ControllerAuthMasyarakat::class)->group(function () {

    /*
    | LOGIN
    */

    Route::get('/loginmasyarakat', 'showLogin')
        ->name('login.masyarakat');

    Route::post('/loginmasyarakat', 'login')
        ->name('login.masyarakat.process');

    /*
    | REGISTER
    */

    Route::get('/registermasyarakat', 'showRegister')
        ->name('register.masyarakat');

    Route::post('/registermasyarakat', 'register')
        ->name('register.masyarakat.process');

    /*
    | LOGOUT
    */

    Route::post('/logoutmasyarakat', 'logout')
        ->name('logout.masyarakat');
});


/*
|--------------------------------------------------------------------------
| AREA ADMIN & PETUGAS
|--------------------------------------------------------------------------
|
| Guard : user
|
*/

Route::middleware('auth:user')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {


        Route::resource(
            'kategoriInformasi',
            ControllerKategoriInformasi::class
        );

        Route::resource(
            'komentarInformasi',
            ControllerKomentarInformasi::class
        )->only([
            'index',
            'show',
            'update',
            'destroy'
        ]);


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboardadmin', [
            ControllerDashboardAdmin::class,
            'index'
        ])->name('dashboard.admin');


        /*
        |--------------------------------------------------------------------------
        | MASTER USER
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'user/user',
            ControllerUser::class
        )->names('user.user');


        /*
        |--------------------------------------------------------------------------
        | MASTER MASYARAKAT
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'user/masyarakat',
            ControllerMasyarakat::class
        )->names('user.masyarakat');


        /*
        |--------------------------------------------------------------------------
        | APPROVAL MASYARAKAT
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/user/masyarakat/{id}/setujui',
            [ControllerMasyarakat::class, 'setujui']
        )->name('user.masyarakat.setujui');

        Route::post(
            '/user/masyarakat/{id}/tolak',
            [ControllerMasyarakat::class, 'tolak']
        )->name('user.masyarakat.tolak');

        Route::post(
            '/user/masyarakat/{id}/pending',
            [ControllerMasyarakat::class, 'pending']
        )->name('user.masyarakat.pending');


        /*
        |--------------------------------------------------------------------------
        | MASTER INFORMASI
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'user/informasi',
            ControllerInformasi::class
        )->names('user.informasi');


        /*
        |--------------------------------------------------------------------------
        | MASTER FAQ
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'user/faq',
            ControllerFAQ::class
        )->names('user.faq');


        /*
        |--------------------------------------------------------------------------
        | KNOWLEDGE BASE
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'user/knowledgebase',
            ControllerKnowledgeBase::class
        )->names('user.knowledgebase');

        /*
|--------------------------------------------------------------------------
| KATEGORI INFORMASI
|--------------------------------------------------------------------------
*/

        Route::resource(
            'user/kategori-informasi',
            ControllerKategoriInformasi::class
        )->names('user.kategoriInformasi');


        /*
|--------------------------------------------------------------------------
| KOMENTAR INFORMASI
|--------------------------------------------------------------------------
*/

        Route::prefix('user/komentar-informasi')
            ->name('user.komentarInformasi.')
            ->controller(ControllerKomentarInformasi::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/{id}', 'show')->name('show');

                Route::post('/{id}/terbitkan', 'terbitkan')
                    ->name('terbitkan');

                Route::post('/{id}/tolak', 'tolak')
                    ->name('tolak');

                Route::delete('/{id}', 'destroy')
                    ->name('destroy');
            });


        /**
         * |--------------------------------------------------------------------------
         * | KONSULTASI ADMIN
         * |--------------------------------------------------------------------------
         */

        Route::get(
            '/user/konsultasi',
            [ControllerKonsultasi::class, 'adminIndex']
        )->name('user.konsultasi.index');

        Route::get(
            '/user/konsultasi/{konsultasi}',
            [ControllerKonsultasi::class, 'adminShow']
        )->name('user.konsultasi.show');
        Route::post('/{konsultasi}/tugaskan', [ControllerKonsultasi::class, 'tugaskanPetugas'])
            ->name('tugaskan');


        /**
         * |--------------------------------------------------------------------------
         * | STATUS KONSULTASI ADMIN
         * |--------------------------------------------------------------------------
         */

        Route::post(
            '/user/konsultasi/{konsultasi}/proses',
            [ControllerKonsultasi::class, 'proses']
        )->name('user.konsultasi.proses');

        Route::post(
            '/user/konsultasi/{konsultasi}/selesai',
            [ControllerKonsultasi::class, 'selesai']
        )->name('user.konsultasi.selesai');

        Route::post(
            '/user/konsultasi/{konsultasi}/batalkan',
            [ControllerKonsultasi::class, 'batalkan']
        )->name('user.konsultasi.batalkan');

        Route::put(
            '/user/konsultasi/{konsultasi}/status',
            [ControllerKonsultasi::class, 'updateStatus']
        )->name('user.konsultasi.updateStatus');


        /*
|--------------------------------------------------------------------------
| JANJI TEMU ADMIN
|--------------------------------------------------------------------------
*/

        Route::prefix('user/janji-temu')
            ->name('user.janjitemu.')
            ->controller(ControllerJanjiTemu::class)
            ->group(function () {
                Route::get('/', 'adminIndex')->name('index');
                Route::get('/{id}', 'adminShow')->name('show');

                Route::post('/{id}/setujui', 'setujui')->name('setujui');
                Route::post('/{id}/tolak', 'tolak')->name('tolak');
                Route::post('/{id}/selesai', 'selesai')->name('selesai');
                Route::post('/{id}/batalkan', 'batalkan')->name('batalkan');
            });


        /*
|--------------------------------------------------------------------------
| JADWAL PETUGAS
|--------------------------------------------------------------------------
*/

        Route::resource(
            'user/jadwal-petugas',
            ControllerJadwalPetugas::class
        )->names('user.jadwalPetugas');

        /*
|--------------------------------------------------------------------------
| VERIFIKASI IDENTITAS ADMIN
|--------------------------------------------------------------------------
*/

        Route::get('/user/verifikasi', [
            ControllerVerifikasiIdentitas::class,
            'index'
        ])->name('user.verifikasi.index');

        Route::get('/user/verifikasi/{id}', [
            ControllerVerifikasiIdentitas::class,
            'show'
        ])->name('user.verifikasi.show');

        Route::post('/user/verifikasi/{id}/setujui', [
            ControllerVerifikasiIdentitas::class,
            'setujui'
        ])->name('user.verifikasi.setujui');

        Route::post('/user/verifikasi/{id}/tolak', [
            ControllerVerifikasiIdentitas::class,
            'tolak'
        ])->name('user.verifikasi.tolak');


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        Route::prefix('user/notifikasi')
            ->name('user.notifikasi.')
            ->group(function () {

                Route::get('/', [
                    ControllerNotifikasi::class,
                    'index'
                ])->name('index');

                Route::get('/poll', [
                    ControllerNotifikasi::class,
                    'pollUser'
                ])->name('poll');

                Route::post('/baca-semua', [
                    ControllerNotifikasi::class,
                    'bacaSemua'
                ])->name('bacaSemua');

                Route::post('/{notifikasi}/dibaca', [
                    ControllerNotifikasi::class,
                    'dibaca'
                ])->name('dibaca');

                Route::get('/{notifikasi}', [
                    ControllerNotifikasi::class,
                    'show'
                ])->name('show');
            });


        /*
|--------------------------------------------------------------------------
| TESTIMONI ADMIN
|--------------------------------------------------------------------------
*/

        Route::prefix('user')->name('user.')->group(function () {

            Route::resource(
                'testimoni',
                ControllerTestimoni::class
            );

            Route::post(
                'testimoni/{testimoni}/terbitkan',
                [ControllerTestimoni::class, 'terbitkan']
            )->name('testimoni.terbitkan');

            Route::post(
                'testimoni/{testimoni}/tolak',
                [ControllerTestimoni::class, 'tolak']
            )->name('testimoni.tolak');
        });
        /*
|--------------------------------------------------------------------------
| PENGATURAN APLIKASI
|--------------------------------------------------------------------------
*/

        Route::get('user/pengaturan', [ControllerPengaturan::class, 'index'])
            ->name('user.pengaturan.index');

        Route::get('user/pengaturan/{kategori}', [ControllerPengaturan::class, 'editKategori'])
            ->name('user.pengaturan.edit');

        Route::put('user/pengaturan/{kategori}', [ControllerPengaturan::class, 'updateKategori'])
            ->name('user.pengaturan.update');


        /*
|--------------------------------------------------------------------------
| RIWAYAT LOGIN
|--------------------------------------------------------------------------
*/

        Route::prefix('user/riwayat-login')
            ->name('user.riwayatLogin.')
            ->controller(ControllerLaporanLoginHistory::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/{id}', 'show')->name('show');
            });


        /*
        |--------------------------------------------------------------------------
        | LAPORAN ADMIN
        |--------------------------------------------------------------------------
        */

        Route::prefix('user/laporan')
            ->name('user.laporan.')
            ->group(function () {

                /*
                | LAPORAN KONSULTASI
                */
                Route::get('/konsultasi', [
                    ControllerLaporanKonsultasi::class,
                    'index'
                ])->name('konsultasi');

                Route::get('/konsultasi/pdf', [
                    ControllerLaporanKonsultasi::class,
                    'cetak'
                ])->name('konsultasi.pdf');

                Route::get('/konsultasi/excel', [
                    ControllerLaporanKonsultasi::class,
                    'excel'
                ])->name('konsultasi.excel');


                /*
                | LAPORAN JANJI TEMU
                */

                Route::get('/janji-temu', [
                    ControllerLaporanJanjiTemu::class,
                    'index'
                ])->name('janjiTemu');

                Route::get('/janji-temu/pdf', [
                    ControllerLaporanJanjiTemu::class,
                    'cetak'
                ])->name('janjiTemu.cetak');

                Route::get('/janji-temu/excel', [
                    ControllerLaporanJanjiTemu::class,
                    'excel'
                ])->name('janjiTemu.excel');


                /*
                | LAPORAN MASYARAKAT
                */

                Route::get('/masyarakat', [
                    ControllerLaporanMasyarakat::class,
                    'index'
                ])->name('masyarakat');

                Route::get('/masyarakat/cetak', [
                    ControllerLaporanMasyarakat::class,
                    'cetak'
                ])->name('masyarakat.cetak');

                /*
                | LAPORAN MASYARAKAT
                */

                Route::get('/masyarakat', [ControllerLaporanMasyarakat::class, 'index'])
                    ->name('masyarakat');

                Route::get('/masyarakat/pdf', [ControllerLaporanMasyarakat::class, 'cetak'])
                    ->name('masyarakat.cetak');

                Route::get('/masyarakat/excel', [ControllerLaporanMasyarakat::class, 'excel'])
                    ->name('masyarakat.excel');
                /*
                | LAPORAN IDENTITAS
                */

                Route::get('/identitas', [ControllerLaporanIdentitas::class, 'index'])
                    ->name('identitas');

                Route::get('/identitas/pdf', [ControllerLaporanIdentitas::class, 'cetak'])
                    ->name('identitas.cetak');

                Route::get('/identitas/excel', [ControllerLaporanIdentitas::class, 'excel'])
                    ->name('identitas.excel');


                Route::get('/login-history', [ControllerLaporanLoginHistory::class, 'index'])
                    ->name('loginHistory');

                Route::get('/login-history/pdf', [ControllerLaporanLoginHistory::class, 'cetak'])
                    ->name('loginHistory.cetak');

                Route::get('/login-history/excel', [ControllerLaporanLoginHistory::class, 'excel'])
                    ->name('loginHistory.excel');
            });
    });


    /*
    |--------------------------------------------------------------------------
    | PETUGAS
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:petugas')->group(function () {


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboardpetugas', [
            ControllerDashboardPetugas::class,
            'index'
        ])->name('dashboard.petugas');


        /*
        |--------------------------------------------------------------------------
        | KONSULTASI PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::get('/petugas/konsultasi', [
            ControllerKonsultasi::class,
            'indexPetugas'
        ])->name('petugas.konsultasi.index');

        Route::get('/petugas/konsultasi/{id}', [
            ControllerKonsultasi::class,
            'showPetugas'
        ])->name('petugas.konsultasi.show');

        Route::post('/petugas/konsultasi/{id}/proses', [
            ControllerKonsultasi::class,
            'proses'
        ])->name('petugas.konsultasi.proses');

        Route::post('/petugas/konsultasi/{id}/selesai', [
            ControllerKonsultasi::class,
            'selesai'
        ])->name('petugas.konsultasi.selesai');

        Route::post('/petugas/konsultasi/{id}/batalkan', [
            ControllerKonsultasi::class,
            'batalkan'
        ])->name('petugas.konsultasi.batalkan');
        // EDIT PESAN PETUGAS
        Route::put(
            '/petugas/konsultasi/{id}/pesan/{pesan}',
            [ControllerPesanKonsultasi::class, 'update']
        )->name('petugas.konsultasi.pesan.update');

        // HAPUS PESAN PETUGAS
        Route::delete(
            '/petugas/konsultasi/{id}/pesan/{pesan}',
            [ControllerPesanKonsultasi::class, 'destroy']
        )->name('petugas.konsultasi.pesan.destroy');


        /*
|--------------------------------------------------------------------------
| PESAN KONSULTASI PETUGAS
|--------------------------------------------------------------------------
*/

        Route::post(
            '/petugas/konsultasi/{id}/pesan',
            [ControllerPesanKonsultasi::class, 'store']
        )->name('petugas.konsultasi.pesan.store');

        /*
        |--------------------------------------------------------------------------
        | JANJI TEMU PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::get('/petugas/janji-temu', [
            ControllerJanjiTemu::class,
            'indexPetugas'
        ])->name('petugas.janjiTemu.index');

        Route::get('/petugas/janji-temu/{id}', [
            ControllerJanjiTemu::class,
            'showPetugas'
        ])->name('petugas.janjiTemu.show');

        Route::post('/petugas/janji-temu/{id}/setujui', [
            ControllerJanjiTemu::class,
            'setujui'
        ])->name('petugas.janjiTemu.setujui');

        Route::post('/petugas/janji-temu/{id}/tolak', [
            ControllerJanjiTemu::class,
            'tolak'
        ])->name('petugas.janjiTemu.tolak');

        Route::post('/petugas/janji-temu/{id}/selesai', [
            ControllerJanjiTemu::class,
            'selesai'
        ])->name('petugas.janjiTemu.selesai');


        /*
        |--------------------------------------------------------------------------
        | JADWAL PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'petugas/jadwal-petugas',
            ControllerJadwalPetugas::class
        )
            ->only(['index'])
            ->names('petugas.jadwalPetugas');


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::prefix('petugas/notifikasi')
            ->name('petugas.notifikasi.')
            ->group(function () {

                Route::get('/', [
                    ControllerNotifikasi::class,
                    'index'
                ])->name('index');

                Route::get('/poll', [
                    ControllerNotifikasi::class,
                    'pollUser'
                ])->name('poll');

                Route::post('/baca-semua', [
                    ControllerNotifikasi::class,
                    'bacaSemua'
                ])->name('bacaSemua');

                Route::post('/{notifikasi}/dibaca', [
                    ControllerNotifikasi::class,
                    'dibaca'
                ])->name('dibaca');

                Route::get('/{notifikasi}', [
                    ControllerNotifikasi::class,
                    'show'
                ])->name('show');
            });
    });
});


/*
|--------------------------------------------------------------------------
| AREA MASYARAKAT
|--------------------------------------------------------------------------
|
| Guard : masyarakat
|
*/

Route::middleware([
    'auth:masyarakat',
    'masyarakat',
    'status.masyarakat'
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboardmasyarakat', [
        ControllerDashboardMasyarakat::class,
        'index'
    ])->name('dashboard.masyarakat');

    /*
|--------------------------------------------------------------------------
| INFORMASI KUA MASYARAKAT
|--------------------------------------------------------------------------
*/

    Route::prefix('masyarakat/informasi')
        ->name('informasi.masyarakat.')
        ->controller(ControllerInformasi::class)
        ->group(function () {

            Route::get('/', 'indexMasyarakat')
                ->name('index');

            Route::get('/{slug}', 'detailMasyarakat')
                ->name('detail');
        });


    /*
|--------------------------------------------------------------------------
| KOMENTAR INFORMASI MASYARAKAT
|--------------------------------------------------------------------------
*/

    Route::post('/informasi/{informasi}/komentar', [
        ControllerKomentarInformasi::class,
        'store'
    ])->name('informasi.komentar.store');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profilemasyarakat',
    [ControllerZonaMasyarakat::class, 'profile']
)->name('profil.masyarakat');

Route::get('/profilemasyarakat/edit',
    [ControllerZonaMasyarakat::class, 'editProfile']
)->name('profil.masyarakat.edit');

Route::put('/profilemasyarakat',
    [ControllerZonaMasyarakat::class, 'updateProfile']
)->name('profil.masyarakat.update');

    /*
|--------------------------------------------------------------------------
| TESTIMONI MASYARAKAT
|--------------------------------------------------------------------------
*/

    Route::middleware('auth:masyarakat')->group(function () {

        Route::get('/testimoni', [
            ControllerTestimoni::class,
            'indexMasyarakat'
        ])->name('testimoni.masyarakat.index');

        Route::get('/testimoni/create', [
            ControllerTestimoni::class,
            'createMasyarakat'
        ])->name('testimoni.masyarakat.create');

        Route::post('/testimoni', [
            ControllerTestimoni::class,
            'storeMasyarakat'
        ])->name('testimoni.masyarakat.store');
    });

    /*
    |--------------------------------------------------------------------------
    | KONSULTASI
    |--------------------------------------------------------------------------
    */

    Route::get('/konsultasi', [
        ControllerKonsultasi::class,
        'indexMasyarakat'
    ])->name('konsultasi.masyarakat.index');

    Route::get('/konsultasi/create', [
        ControllerKonsultasi::class,
        'create'
    ])->name('konsultasi.masyarakat.create');

    Route::post('/konsultasi', [
        ControllerKonsultasi::class,
        'store'
    ])->name('konsultasi.masyarakat.store');

    Route::get('/konsultasi/{id}', [
        ControllerKonsultasi::class,
        'showMasyarakat'
    ])->name('konsultasi.masyarakat.show');


    /*
    |--------------------------------------------------------------------------
    | PESAN KONSULTASI
    |--------------------------------------------------------------------------
    */

    Route::post('/konsultasi/{id}/pesan', [
        ControllerPesanKonsultasi::class,
        'store'
    ])->name('konsultasi.masyarakat.pesan.store');
    // EDIT PESAN KONSULTASI
    Route::put('/konsultasi/{id}/pesan/{pesan}', [
        ControllerPesanKonsultasi::class,
        'update'
    ])->name('konsultasi.masyarakat.pesan.update');

    // HAPUS PESAN KONSULTASI
    Route::delete('/konsultasi/{id}/pesan/{pesan}', [
        ControllerPesanKonsultasi::class,
        'destroy'
    ])->name('konsultasi.masyarakat.pesan.destroy');

    /*
    |--------------------------------------------------------------------------
    | JANJI TEMU
    |--------------------------------------------------------------------------
    */

    Route::get('/janji-temu', [
        ControllerJanjiTemu::class,
        'indexMasyarakat'
    ])->name('janjiTemu.masyarakat.index');

    Route::get('/janji-temu/create', [
        ControllerJanjiTemu::class,
        'create'
    ])->name('janjiTemu.masyarakat.create');

    Route::post('/janji-temu', [
        ControllerJanjiTemu::class,
        'store'
    ])->name('janjiTemu.masyarakat.store');

    Route::get('/janji-temu/{id}', [
        ControllerJanjiTemu::class,
        'showMasyarakat'
    ])->name('janjiTemu.masyarakat.show');

    Route::post('/janji-temu/{id}/batalkan', [
        ControllerJanjiTemu::class,
        'batalkan'
    ])->name('janjiTemu.masyarakat.batalkan');

    /*
|--------------------------------------------------------------------------
| VERIFIKASI IDENTITAS MASYARAKAT
|--------------------------------------------------------------------------
*/

    Route::get('/verifikasi-identitas', [
        ControllerVerifikasiIdentitas::class,
        'indexMasyarakat'
    ])->name('verifikasi.masyarakat.index');

    Route::get('/verifikasi-identitas/create', [
        ControllerVerifikasiIdentitas::class,
        'create'
    ])->name('verifikasi.masyarakat.create');

    Route::post('/verifikasi-identitas', [
        ControllerVerifikasiIdentitas::class,
        'store'
    ])->name('verifikasi.masyarakat.store');

    Route::get('/verifikasi-identitas/{id}', [
        ControllerVerifikasiIdentitas::class,
        'showMasyarakat'
    ])->name('verifikasi.masyarakat.show');

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    Route::prefix('notifikasi')
        ->name('masyarakat.notifikasi.')
        ->group(function () {

            Route::get('/', [
                ControllerNotifikasi::class,
                'index'
            ])->name('index');

            Route::get('/poll', [
                ControllerNotifikasi::class,
                'pollMasyarakat'
            ])->name('poll');

            Route::post('/baca-semua', [
                ControllerNotifikasi::class,
                'bacaSemua'
            ])->name('bacaSemua');

            Route::post('/{notifikasi}/dibaca', [
                ControllerNotifikasi::class,
                'dibaca'
            ])->name('dibaca');

            Route::get('/{notifikasi}', [
                ControllerNotifikasi::class,
                'show'
            ])->name('show');
        });

    /*
    |--------------------------------------------------------------------------
    | CHATBOT
    |--------------------------------------------------------------------------
    */

    Route::get('/chatbot', [
        ControllerChatbot::class,
        'index'
    ])->name('chatbot');

    Route::post('/chatbot', [
        ControllerChatbot::class,
        'chat'
    ])->name('chatbot.chat');
});


/*
|--------------------------------------------------------------------------
| ERROR TEST
|--------------------------------------------------------------------------
*/

Route::get('/403', fn() => abort(403));
Route::get('/404', fn() => abort(404));
Route::get('/500', fn() => abort(500));
