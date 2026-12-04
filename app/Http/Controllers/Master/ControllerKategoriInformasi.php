<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriInformasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ControllerKategoriInformasi extends Controller
{
    /**
     * Menampilkan seluruh kategori informasi.
     */
    public function index(Request $request)
    {
        $query = KategoriInformasi::withCount('informasi')
            ->latest();

        // Pencarian kategori
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('namaKategori', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kategoriInformasis = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'user.kategoriInformasi.index',
            compact('kategoriInformasis')
        );
    }

    /**
     * Form tambah kategori.
     */
    public function create()
    {
        return view('user.kategoriInformasi.create');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaKategori' => [
                'required',
                'string',
                'max:255',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ], [
            'namaKategori.required' => 'Nama kategori wajib diisi.',
            'namaKategori.max' => 'Nama kategori maksimal 255 karakter.',
            'status.required' => 'Status kategori wajib dipilih.',
            'status.in' => 'Status kategori tidak valid.',
        ]);

        $slug = $this->buatSlug($request->namaKategori);

        KategoriInformasi::create([
            'namaKategori' => $request->namaKategori,
            'slug' => $slug,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('user.kategoriInformasi.index')
            ->with('success', 'Kategori informasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kategori.
     */
    
public function show($id)
{
    $kategoriInformasi = KategoriInformasi::findOrFail($id);

    $informasis = $kategoriInformasi
        ->informasi()
        ->with('user')
        ->latest()
        ->get();

    return view(
        'user.kategoriInformasi.show',
        compact('kategoriInformasi', 'informasis')
    );
}

    /**
     * Form edit kategori.
     */
    public function edit($id)
    {
        $kategoriInformasi = KategoriInformasi::findOrFail($id);

        return view(
            'user.kategoriInformasi.edit',
            compact('kategoriInformasi')
        );
    }

    /**
     * Memperbarui kategori.
     */
    public function update(Request $request, $id)
    {
        $kategoriInformasi = KategoriInformasi::findOrFail($id);

        $request->validate([
            'namaKategori' => [
                'required',
                'string',
                'max:255',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ], [
            'namaKategori.required' => 'Nama kategori wajib diisi.',
            'namaKategori.max' => 'Nama kategori maksimal 255 karakter.',
            'status.required' => 'Status kategori wajib dipilih.',
            'status.in' => 'Status kategori tidak valid.',
        ]);

        $data = [
            'namaKategori' => $request->namaKategori,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ];

        // Perbarui slug jika nama kategori berubah
        if ($kategoriInformasi->namaKategori !== $request->namaKategori) {
            $data['slug'] = $this->buatSlug(
                $request->namaKategori,
                $kategoriInformasi->id
            );
        }

        $kategoriInformasi->update($data);

        return redirect()
            ->route('user.kategoriInformasi.index')
            ->with('success', 'Kategori informasi berhasil diperbarui.');
    }

    /**
     * Menghapus kategori.
     */
    public function destroy($id)
    {
        $kategoriInformasi = KategoriInformasi::findOrFail($id);

        $namaKategori = $kategoriInformasi->namaKategori;

        $kategoriInformasi->delete();

        return redirect()
            ->route('user.kategoriInformasi.index')
            ->with(
                'success',
                "Kategori {$namaKategori} berhasil dihapus."
            );
    }

    /**
     * Membuat slug unik.
     */
    private function buatSlug($namaKategori, $ignoreId = null)
    {
        $slugDasar = Str::slug($namaKategori);
        $slug = $slugDasar;
        $nomor = 1;

        while (
            KategoriInformasi::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }
}
