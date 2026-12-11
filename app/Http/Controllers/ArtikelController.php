<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    // Publik: Daftar Artikel
    public function publicIndex(Request $request)
    {
        $query = Artikel::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('ringkasan', 'like', "%{$search}%");
            });
        }

        $artikels = $query->latest('tanggal_terbit')->latest()->paginate(6)->withQueryString();

        return view('public.artikel', compact('artikels'));
    }

    // Publik: Detail Artikel
    public function showPublic(string $slug)
    {
        $artikel = Artikel::where('slug', $slug)->firstOrFail();
        $lainnya = Artikel::where('id', '!=', $artikel->id)->latest('tanggal_terbit')->take(3)->get();

        return view('public.artikel_detail', compact('artikel', 'lainnya'));
    }

    // Admin: Daftar Artikel
    public function index()
    {
        $artikels = Artikel::latest('tanggal_terbit')->latest()->get();
        return view('admin.artikel.index', compact('artikels'));
    }

    // Admin: Form Tambah Artikel
    public function create()
    {
        return view('admin.artikel.create');
    }

    // Admin: Simpan Artikel
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'max:80'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ringkasan' => ['required', 'string'],
            'konten' => ['required', 'string'],
            'tanggal_terbit' => ['required', 'date'],
        ], [
            'judul.required' => 'Judul artikel wajib diisi.',
            'kategori.required' => 'Kategori artikel wajib diisi.',
            'ringkasan.required' => 'Ringkasan artikel wajib diisi.',
            'konten.required' => 'Konten artikel wajib diisi.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
        ]);

        $slugBase = Str::slug($validated['judul']);
        $slug = $slugBase;
        $counter = 1;
        while (Artikel::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $counter++;
        }

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('artikel', 'public');
        }

        Artikel::create([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'gambar' => $gambarPath,
            'ringkasan' => $validated['ringkasan'],
            'konten' => $validated['konten'],
            'tanggal_terbit' => $validated['tanggal_terbit'],
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    // Admin: Form Edit Artikel
    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    // Admin: Update Artikel
    public function update(Request $request, Artikel $artikel)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'max:80'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ringkasan' => ['required', 'string'],
            'konten' => ['required', 'string'],
            'tanggal_terbit' => ['required', 'date'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar && Storage::disk('public')->exists($artikel->gambar)) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        $artikel->update($validated);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    // Admin: Hapus Artikel
    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar && Storage::disk('public')->exists($artikel->gambar)) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}