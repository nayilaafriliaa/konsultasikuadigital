<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use App\Models\KategoriInformasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ControllerInformasi extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN - INDEX INFORMASI
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Informasi::with([
            'user',
            'kategoriInformasi'
        ])->latest();

        // Pencarian informasi
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('ringkasan', 'like', "%{$cari}%")
                    ->orWhere('isi', 'like', "%{$cari}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategoriInformasiId')) {
            $query->where(
                'kategoriInformasiId',
                $request->kategoriInformasiId
            );
        }

        // Filter status
        if (in_array($request->status, ['draft', 'diterbitkan'], true)) {
            $query->where('status', $request->status);
        }

        // Ambil data informasi
        $informasis = $query
            ->paginate(10)
            ->withQueryString();

        // Data kategori untuk dropdown
        $kategoriInformasi = KategoriInformasi::orderBy(
            'namaKategori'
        )->get();

        return view('user.informasi.index', compact(
            'informasis',
            'kategoriInformasi'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - FORM TAMBAH INFORMASI
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $kategoriInformasi = KategoriInformasi::where(
            'status',
            'aktif'
        )
            ->orderBy('namaKategori')
            ->get();

        return view('user.informasi.create', compact(
            'kategoriInformasi'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - SIMPAN INFORMASI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategoriInformasiId' => [
                'nullable',
                'exists:kategoriInformasi,id'
            ],

            'judul' => [
                'required',
                'string',
                'max:255'
            ],

            'ringkasan' => [
                'nullable',
                'string'
            ],

            'isi' => [
                'required',
                'string'
            ],

            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'diterbitkan'])
            ],
        ]);

        // Buat slug otomatis
        $slug = $this->buatSlug($validated['judul']);

        // Upload gambar
        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('informasi', 'public');
        }

        // Simpan informasi
        Informasi::create([
            'userId' => Auth::guard('user')->id(),

            'kategoriInformasiId' =>
                $validated['kategoriInformasiId'] ?? null,

            'judul' => $validated['judul'],

            'slug' => $slug,

            'ringkasan' =>
                $validated['ringkasan'] ?? null,

            'isi' => $validated['isi'],

            'gambar' => $gambar,

            'status' => $validated['status'],

            'diterbitkanAt' =>
                $validated['status'] === 'diterbitkan'
                    ? now()
                    : null,
        ]);

        return redirect()
            ->route('user.informasi.index')
            ->with('success', 'Informasi berhasil ditambahkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - DETAIL INFORMASI
    |--------------------------------------------------------------------------
    */

    public function show(Informasi $informasi)
    {
        $informasi->load([
            'user',
            'kategoriInformasi',
            'komentarInformasi.masyarakat'
        ]);

        return view('user.informasi.show', compact(
            'informasi'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - FORM EDIT INFORMASI
    |--------------------------------------------------------------------------
    */

    public function edit(Informasi $informasi)
    {
        // Kategori aktif dan kategori yang sedang digunakan
        $kategoriInformasi = KategoriInformasi::where(
            'status',
            'aktif'
        )
            ->orWhere('id', $informasi->kategoriInformasiId)
            ->orderBy('namaKategori')
            ->get();

        return view('user.informasi.edit', compact(
            'informasi',
            'kategoriInformasi'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - UPDATE INFORMASI
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Informasi $informasi)
    {
        $validated = $request->validate([
            'kategoriInformasiId' => [
                'nullable',
                'exists:kategoriInformasi,id'
            ],

            'judul' => [
                'required',
                'string',
                'max:255'
            ],

            'ringkasan' => [
                'nullable',
                'string'
            ],

            'isi' => [
                'required',
                'string'
            ],

            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'diterbitkan'])
            ],
        ]);

        // Slug diperbarui jika judul berubah
        $slug = $informasi->slug;

        if ($informasi->judul !== $validated['judul']) {
            $slug = $this->buatSlug(
                $validated['judul'],
                $informasi->id
            );
        }

        // Pertahankan gambar lama jika tidak ada gambar baru
        $gambar = $informasi->gambar;

        if ($request->hasFile('gambar')) {

            // Hapus gambar lama
            if ($informasi->gambar) {
                Storage::disk('public')->delete(
                    $informasi->gambar
                );
            }

            // Simpan gambar baru
            $gambar = $request->file('gambar')
                ->store('informasi', 'public');
        }

        // Atur waktu publikasi
        $diterbitkanAt = $informasi->diterbitkanAt;

        if ($validated['status'] === 'draft') {
            $diterbitkanAt = null;
        } elseif (!$diterbitkanAt) {
            $diterbitkanAt = now();
        }

        // Update data
        $informasi->update([
            'kategoriInformasiId' =>
                $validated['kategoriInformasiId'] ?? null,

            'judul' => $validated['judul'],

            'slug' => $slug,

            'ringkasan' =>
                $validated['ringkasan'] ?? null,

            'isi' => $validated['isi'],

            'gambar' => $gambar,

            'status' => $validated['status'],

            'diterbitkanAt' => $diterbitkanAt,
        ]);

        return redirect()
            ->route('user.informasi.index')
            ->with('success', 'Informasi berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - HAPUS INFORMASI
    |--------------------------------------------------------------------------
    */

    public function destroy(Informasi $informasi)
    {
        // Hapus gambar dari storage
        if ($informasi->gambar) {
            Storage::disk('public')->delete(
                $informasi->gambar
            );
        }

        // Hapus informasi
        $informasi->delete();

        return redirect()
            ->route('user.informasi.index')
            ->with('success', 'Informasi berhasil dihapus.');
    }


    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - DAFTAR INFORMASI
    |--------------------------------------------------------------------------
    */

    public function indexMasyarakat()
{
    $informasi = \App\Models\Informasi::where('status', 'diterbitkan')
        ->where(function ($query) {
            $query->whereNull('diterbitkanAt')
                  ->orWhere('diterbitkanAt', '<=', now());
        })
        ->orderByDesc('diterbitkanAt')
        ->orderByDesc('id')
        ->paginate(10);

    return view('zonamasyarakat.informasi.index', compact('informasi'));
}


    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT - DETAIL INFORMASI
    |--------------------------------------------------------------------------
    */

   public function detailMasyarakat($slug)
{
    $item = Informasi::where('slug', $slug)
        ->where('status', 'diterbitkan')
        ->firstOrFail();

    $item->increment('jumlahDilihat');

    return view('zonamasyarakat.informasi.detail', compact('item'));
}

    /*
    |--------------------------------------------------------------------------
    | HELPER - MEMBUAT SLUG UNIK
    |--------------------------------------------------------------------------
    */

    private function buatSlug(string $judul, ?int $id = null): string
    {
        $slugDasar = Str::slug($judul);

        if (empty($slugDasar)) {
            $slugDasar = 'informasi';
        }

        $slug = $slugDasar;
        $nomor = 1;

        while (
            Informasi::where('slug', $slug)
                ->when($id, function ($query) use ($id) {
                    $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }
}
