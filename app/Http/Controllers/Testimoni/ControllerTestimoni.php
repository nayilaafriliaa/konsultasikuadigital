<?php

namespace App\Http\Controllers\Testimoni;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerTestimoni extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN - DAFTAR TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Testimoni::with('masyarakat');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('isi', 'like', "%{$cari}%")
                    ->orWhereHas('masyarakat', function ($subQuery) use ($cari) {
                        $subQuery->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        $testimonis = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.testimoni.index', compact('testimonis'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - TAMBAH TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('user.testimoni.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'masyarakatId' => [
                'required',
                'exists:masyarakat,id',
            ],
            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],
            'isi' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
            'status' => [
                'nullable',
                'in:menunggu,diterbitkan,ditolak',
            ],
        ]);

        Testimoni::create([
            'masyarakatId' => $validated['masyarakatId'],
            'rating' => $validated['rating'],
            'isi' => $validated['isi'],
            'status' => $validated['status'] ?? 'menunggu',
        ]);

        return redirect()
            ->route('testimoni.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - DETAIL TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $testimoni = Testimoni::with('masyarakat')->findOrFail($id);

        return view('user.testimoni.show', compact('testimoni'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - EDIT TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $testimoni = Testimoni::with('masyarakat')->findOrFail($id);

        return view('user.testimoni.edit', compact('testimoni'));
    }

    public function update(Request $request, $id)
    {
        $testimoni = Testimoni::findOrFail($id);

        $validated = $request->validate([
            'masyarakatId' => [
                'required',
                'exists:masyarakat,id',
            ],
            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],
            'isi' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
            'status' => [
                'required',
                'in:menunggu,diterbitkan,ditolak',
            ],
        ]);

        $testimoni->update($validated);

        return redirect()
            ->route('testimoni.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - HAPUS TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $testimoni = Testimoni::findOrFail($id);

        $testimoni->delete();

        return redirect()
            ->route('user.testimoni.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }
    /*
    |--------------------------------------------------------------------------
    | ADMIN - TERBITKAN TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function terbitkan($id)
    {
        $testimoni = Testimoni::findOrFail($id);

        $testimoni->update([
            'status' => 'diterbitkan',
        ]);

        return redirect()
            ->route('user.testimoni.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - TOLAK TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function tolak($id)
    {
        $testimoni = Testimoni::findOrFail($id);

        $testimoni->update([
            'status' => 'ditolak',
        ]);

        return back()->with(
            'success',
            'Testimoni berhasil ditolak.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - DAFTAR TESTIMONI MILIK SENDIRI
    |--------------------------------------------------------------------------
    */

    public function indexMasyarakat()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $testimonis = Testimoni::where(
            'masyarakatId',
            $masyarakat->id
        )
            ->latest()
            ->paginate(10);

        return view(
            'zonamasyarakat.testimoni.index',
            compact('masyarakat', 'testimonis')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - FORM TAMBAH TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function createMasyarakat()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        return view(
            'zonamasyarakat.testimoni.create',
            compact('masyarakat')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - SIMPAN TESTIMONI
    |--------------------------------------------------------------------------
    */

    public function storeMasyarakat(Request $request)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $validated = $request->validate(
            [
                'rating' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:5',
                ],
                'isi' => [
                    'required',
                    'string',
                    'min:10',
                    'max:1000',
                ],
            ],
            [
                'rating.required' => 'Silakan berikan penilaian.',
                'rating.integer' => 'Penilaian harus berupa angka.',
                'rating.min' => 'Penilaian minimal 1 bintang.',
                'rating.max' => 'Penilaian maksimal 5 bintang.',
                'isi.required' => 'Silakan tuliskan pengalaman Anda.',
                'isi.min' => 'Testimoni minimal 10 karakter.',
                'isi.max' => 'Testimoni maksimal 1000 karakter.',
            ]
        );

        Testimoni::create([
            'masyarakatId' => $masyarakat->id,
            'rating' => $validated['rating'],
            'isi' => $validated['isi'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('testimoni.masyarakat.index')
            ->with(
                'success',
                'Testimoni berhasil dikirim dan sedang menunggu persetujuan Admin.'
            );
    }
}
