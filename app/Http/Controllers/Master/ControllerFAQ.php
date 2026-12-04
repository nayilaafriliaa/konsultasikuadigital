<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ControllerFAQ extends Controller
{
    /**
     * Menampilkan seluruh FAQ.
     */
    public function index(Request $request)
    {
        $query = FAQ::with('user');

        // Pencarian pertanyaan dan jawaban
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('pertanyaan', 'like', "%{$cari}%")
                  ->orWhere('jawaban', 'like', "%{$cari}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $faqs = $query
            ->orderBy('urutan', 'asc')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('user.faq.index', compact('faqs'));
    }

    /**
     * Menampilkan halaman tambah FAQ.
     */
    public function create()
    {
        return view('user.faq.create');
    }

    /**
     * Menyimpan FAQ baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
            'urutan'     => 'nullable|integer|min:0',
            'status'     => 'required|in:aktif,nonaktif',
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'jawaban.required'    => 'Jawaban wajib diisi.',
            'urutan.integer'      => 'Urutan harus berupa angka.',
            'urutan.min'          => 'Urutan minimal 0.',
            'status.required'     => 'Status wajib dipilih.',
            'status.in'           => 'Status tidak valid.',
        ]);

        $validated['userId'] = auth()->guard('user')->id();
        $validated['urutan'] = $validated['urutan'] ?? 0;

        FAQ::create($validated);

        return redirect()
            ->route('user.faq.index')
            ->with('success', 'FAQ berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail FAQ.
     */
    public function show($id)
    {
        $faq = FAQ::with('user')->findOrFail($id);

        return view('user.faq.show', compact('faq'));
    }

    /**
     * Menampilkan halaman edit FAQ.
     */
    public function edit($id)
    {
        $faq = FAQ::findOrFail($id);

        return view('user.faq.edit', compact('faq'));
    }

    /**
     * Memperbarui FAQ.
     */
    public function update(Request $request, $id)
    {
        $faq = FAQ::findOrFail($id);

        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
            'urutan'     => 'nullable|integer|min:0',
            'status'     => 'required|in:aktif,nonaktif',
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'jawaban.required'    => 'Jawaban wajib diisi.',
            'urutan.integer'      => 'Urutan harus berupa angka.',
            'urutan.min'          => 'Urutan minimal 0.',
            'status.required'     => 'Status wajib dipilih.',
            'status.in'           => 'Status tidak valid.',
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;

        $faq->update($validated);

        return redirect()
            ->route('user.faq.index')
            ->with('success', 'FAQ berhasil diperbarui.');
    }

    /**
     * Menghapus FAQ.
     */
    public function destroy($id)
    {
        $faq = FAQ::findOrFail($id);

        $faq->delete();

        return redirect()
            ->route('user.faq.index')
            ->with('success', 'FAQ berhasil dihapus.');
    }
}
