<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeBase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ControllerKnowledgeBase extends Controller
{
    /**
     * Menampilkan seluruh data Knowledge Base.
     */
    public function index(Request $request)
    {
        $query = KnowledgeBase::with('user');

        // Pencarian judul dan isi
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('isi', 'like', "%{$cari}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $knowledgeBases = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Mengambil kategori yang tersedia di database
        $kategoris = KnowledgeBase::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Statistik
        $totalKnowledge = KnowledgeBase::count();

        $totalAktif = KnowledgeBase::where('status', 'aktif')->count();

        $totalNonaktif = KnowledgeBase::where('status', 'nonaktif')->count();

        return view('user.knowledgebase.index', compact(
            'knowledgeBases',
            'kategoris',
            'totalKnowledge',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /**
     * Menampilkan halaman tambah data.
     */
    public function create()
    {
        return view('user.knowledgebase.create');
    }

    /**
     * Menyimpan data Knowledge Base.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'isi' => 'required|string',
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ], [
            'judul.required' => 'Judul Knowledge Base wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'kategori.max' => 'Kategori maksimal 255 karakter.',
            'isi.required' => 'Isi pengetahuan wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        $validated['userId'] = Auth::guard('user')->id();

        KnowledgeBase::create($validated);

        return redirect()
            ->route('user.knowledgebase.index')
            ->with('success', 'Knowledge Base berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail Knowledge Base.
     */
    public function show($id)
    {
        $knowledgeBase = KnowledgeBase::with('user')
            ->findOrFail($id);

        return view('user.knowledgebase.show', compact('knowledgeBase'));
    }

    /**
     * Menampilkan halaman edit.
     */
    public function edit($id)
    {
        $knowledgeBase = KnowledgeBase::findOrFail($id);

        return view('user.knowledgebase.edit', compact('knowledgeBase'));
    }

    /**
     * Memperbarui data Knowledge Base.
     */
    public function update(Request $request, $id)
    {
        $knowledgeBase = KnowledgeBase::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'isi' => 'required|string',
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ], [
            'judul.required' => 'Judul Knowledge Base wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'kategori.max' => 'Kategori maksimal 255 karakter.',
            'isi.required' => 'Isi pengetahuan wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        // userId tetap mengikuti pembuat awal data
        $knowledgeBase->update($validated);

        return redirect()
            ->route('user.knowledgebase.index')
            ->with('success', 'Knowledge Base berhasil diperbarui.');
    }

    /**
     * Menghapus data Knowledge Base.
     */
    public function destroy($id)
    {
        $knowledgeBase = KnowledgeBase::findOrFail($id);

        $knowledgeBase->delete();

        return redirect()
            ->route('user.knowledgebase.index')
            ->with('success', 'Knowledge Base berhasil dihapus.');
    }
}
