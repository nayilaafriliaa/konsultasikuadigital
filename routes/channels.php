<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Channel User
|--------------------------------------------------------------------------
|
| Channel realtime untuk Admin/Petugas.
|
*/

Broadcast::channel('notifikasi.user.{id}', function ($user, $id) {
    $userLogin = auth()->guard('user')->user();

    if (!$userLogin) {
        return false;
    }

    return (int) $userLogin->id === (int) $id;
});

/*
|--------------------------------------------------------------------------
| Channel Masyarakat
|--------------------------------------------------------------------------
|
| Channel realtime untuk Masyarakat.
|
*/

Broadcast::channel('notifikasi.masyarakat.{id}', function ($user, $id) {
    $masyarakatLogin = auth()->guard('masyarakat')->user();

    if (!$masyarakatLogin) {
        return false;
    }

    return (int) $masyarakatLogin->id === (int) $id;
});