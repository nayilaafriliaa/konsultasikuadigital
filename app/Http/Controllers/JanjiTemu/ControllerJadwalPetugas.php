<?php

namespace App\Http\Controllers\JanjiTemu;

use App\Http\Controllers\Controller;
use App\Models\JadwalPetugas;
use App\Models\User;
use Illuminate\Http\Request;

class ControllerJadwalPetugas extends Controller
{
   public function index()
{
    $jadwalPetugas = JadwalPetugas::with('user')
        ->orderByRaw("
            CASE hari
                WHEN 'Senin' THEN 1
                WHEN 'Selasa' THEN 2
                WHEN 'Rabu' THEN 3
                WHEN 'Kamis' THEN 4
                WHEN 'Jumat' THEN 5
                WHEN 'Sabtu' THEN 6
                WHEN 'Minggu' THEN 7
                ELSE 8
            END
        ")
        ->orderBy('jamMulai')
        ->paginate(10);

    return view('user.jadwalpetugas.index', compact('jadwalPetugas'));
}

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    | Menampilkan form tambah jadwal petugas.
    */

    public function create()
    {
        $petugas = User::where('role', 'petugas')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view(
            'user.jadwalpetugas.create',
            compact('petugas')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    | Menyimpan jadwal petugas baru.
    */

    public function store(Request $request)
    {
        $request->validate([
            'userId' => [
                'required',
                'exists:user,id',
            ],

            'hari' => [
                'required',
                'string',
                'max:20',
            ],

            'jamMulai' => [
                'required',
                'date_format:H:i',
            ],

            'jamSelesai' => [
                'required',
                'date_format:H:i',
                'after:jamMulai',
            ],

            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
        ], [
            'userId.required' =>
                'Petugas wajib dipilih.',

            'userId.exists' =>
                'Petugas yang dipilih tidak ditemukan.',

            'hari.required' =>
                'Hari wajib dipilih.',

            'jamMulai.required' =>
                'Jam mulai wajib diisi.',

            'jamMulai.date_format' =>
                'Format jam mulai tidak valid.',

            'jamSelesai.required' =>
                'Jam selesai wajib diisi.',

            'jamSelesai.date_format' =>
                'Format jam selesai tidak valid.',

            'jamSelesai.after' =>
                'Jam selesai harus lebih besar dari jam mulai.',

            'status.required' =>
                'Status jadwal wajib dipilih.',

            'status.in' =>
                'Status jadwal tidak valid.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Cek jadwal yang bentrok
        |--------------------------------------------------------------------------
        */

        $bentrok = JadwalPetugas::where('userId', $request->userId)
            ->where('hari', $request->hari)
            ->where(function ($query) use ($request) {
                $query
                    ->where('jamMulai', '<', $request->jamSelesai)
                    ->where('jamSelesai', '>', $request->jamMulai);
            })
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Jadwal petugas pada hari dan waktu tersebut sudah digunakan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Simpan jadwal
        |--------------------------------------------------------------------------
        */

        JadwalPetugas::create([
            'userId' => $request->userId,
            'hari' => $request->hari,
            'jamMulai' => $request->jamMulai,
            'jamSelesai' => $request->jamSelesai,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('user.jadwalPetugas.index')
            ->with(
                'success',
                'Jadwal petugas berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    | Tidak digunakan karena struktur view kita hanya:
    | index, create, edit.
    */

    public function show($id)
    {
        return redirect()
            ->route('user.jadwalPetugas.index');
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    | Menampilkan form edit jadwal petugas.
    */

    public function edit($id)
    {
        $jadwalPetugas = JadwalPetugas::with('user')
            ->find($id);

        if (!$jadwalPetugas) {
            return redirect()
                ->route('user.jadwalPetugas.index')
                ->with(
                    'error',
                    'Jadwal petugas yang ingin diedit tidak ditemukan.'
                );
        }

        $petugas = User::where('role', 'petugas')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view(
            'user.jadwalpetugas.edit',
            compact(
                'jadwalPetugas',
                'petugas'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    | Memperbarui jadwal petugas.
    */

    public function update(Request $request, $id)
    {
        $jadwalPetugas = JadwalPetugas::find($id);

        if (!$jadwalPetugas) {
            return redirect()
                ->route('user.jadwalPetugas.index')
                ->with(
                    'error',
                    'Jadwal petugas yang ingin diperbarui tidak ditemukan.'
                );
        }


        $request->validate([
            'userId' => [
                'required',
                'exists:user,id',
            ],

            'hari' => [
                'required',
                'string',
                'max:20',
            ],

            'jamMulai' => [
                'required',
                'date_format:H:i',
            ],

            'jamSelesai' => [
                'required',
                'date_format:H:i',
                'after:jamMulai',
            ],

            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
        ], [
            'userId.required' =>
                'Petugas wajib dipilih.',

            'userId.exists' =>
                'Petugas yang dipilih tidak ditemukan.',

            'hari.required' =>
                'Hari wajib dipilih.',

            'jamMulai.required' =>
                'Jam mulai wajib diisi.',

            'jamMulai.date_format' =>
                'Format jam mulai tidak valid.',

            'jamSelesai.required' =>
                'Jam selesai wajib diisi.',

            'jamSelesai.date_format' =>
                'Format jam selesai tidak valid.',

            'jamSelesai.after' =>
                'Jam selesai harus lebih besar dari jam mulai.',

            'status.required' =>
                'Status jadwal wajib dipilih.',

            'status.in' =>
                'Status jadwal tidak valid.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Cek bentrok jadwal
        |--------------------------------------------------------------------------
        | Jadwal yang sedang diedit tidak dihitung sebagai bentrok.
        */

        $bentrok = JadwalPetugas::where('userId', $request->userId)
            ->where('hari', $request->hari)
            ->where('id', '!=', $jadwalPetugas->id)
            ->where(function ($query) use ($request) {
                $query
                    ->where('jamMulai', '<', $request->jamSelesai)
                    ->where('jamSelesai', '>', $request->jamMulai);
            })
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Jadwal petugas pada hari dan waktu tersebut sudah digunakan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Update data
        |--------------------------------------------------------------------------
        */

        $jadwalPetugas->update([
            'userId' => $request->userId,
            'hari' => $request->hari,
            'jamMulai' => $request->jamMulai,
            'jamSelesai' => $request->jamSelesai,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('user.jadwalPetugas.index')
            ->with(
                'success',
                'Jadwal petugas berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    | Menghapus jadwal petugas.
    */

    public function destroy($id)
    {
        $jadwalPetugas = JadwalPetugas::find($id);

        if (!$jadwalPetugas) {
            return redirect()
                ->route('user.jadwalPetugas.index')
                ->with(
                    'error',
                    'Jadwal petugas yang ingin dihapus tidak ditemukan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Cek apakah jadwal sudah digunakan untuk janji temu
        |--------------------------------------------------------------------------
        */

        if ($jadwalPetugas->janjiTemu()->exists()) {
            return redirect()
                ->route('user.jadwalPetugas.index')
                ->with(
                    'error',
                    'Jadwal tidak dapat dihapus karena sudah digunakan dalam janji temu.'
                );
        }


        $jadwalPetugas->delete();

        return redirect()
            ->route('user.jadwalPetugas.index')
            ->with(
                'success',
                'Jadwal petugas berhasil dihapus.'
            );
    }
}