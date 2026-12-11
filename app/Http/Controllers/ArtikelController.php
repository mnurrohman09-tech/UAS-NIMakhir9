<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

        $gambarUrl = null;
        if ($request->hasFile('gambar')) {
            $gambarUrl = $this->uploadToSupabase($request->file('gambar'), 'artikel');
            if (!$gambarUrl) {
                return back()
                    ->withInput()
                    ->withErrors(['gambar' => 'Gagal mengunggah gambar ke Supabase Storage. Periksa koneksi jaringan/DNS server.']);
            }
        }

        Artikel::create([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'gambar' => $gambarUrl,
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
            $gambarUrl = $this->uploadToSupabase($request->file('gambar'), 'artikel');
            if (!$gambarUrl) {
                return back()
                    ->withInput()
                    ->withErrors(['gambar' => 'Gagal mengunggah gambar baru ke Supabase Storage. Periksa koneksi jaringan/DNS server.']);
            }

            if ($artikel->gambar) {
                $this->deleteImage($artikel->gambar);
            }

            $validated['gambar'] = $gambarUrl;
        } else {
            unset($validated['gambar']);
        }

        $artikel->update($validated);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    // Admin: Hapus Artikel
    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar) {
            $this->deleteImage($artikel->gambar);
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function uploadToSupabase($file, string $folder): ?string
    {
        $supabaseUrl = rtrim(trim((string) env('SUPABASE_URL')), '/');
        $supabaseKey = trim((string) env('SUPABASE_KEY'));
        $bucket = trim((string) env('SUPABASE_BUCKET'), '/');

        if ($supabaseUrl === '' || $supabaseKey === '' || $bucket === '') {
            return null;
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $objectPath = trim($folder, '/') . '/' . now()->format('Ymd_His') . '_' . Str::random(10) . '.' . $ext;
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';

        $endpoint = "{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

        try {
            $body = file_get_contents($file->getRealPath());
            if ($body === false) {
                return null;
            }

            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $supabaseKey,
                    'apikey' => $supabaseKey,
                    'x-upsert' => 'true',
                ])->withBody($body, $mimeType)
                ->post($endpoint);

            if (!$response->successful()) {
                Log::warning('Supabase upload gagal', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return null;
            }

            return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
        } catch (\Throwable $e) {
            Log::error('Supabase upload exception', [
                'message' => $e->getMessage(),
            ]);
            return null;
        }
    }

    private function deleteImage(string $gambar): void
    {
        if (Str::startsWith($gambar, ['http://', 'https://'])) {
            $supabaseUrl = rtrim(trim((string) env('SUPABASE_URL')), '/');
            $supabaseKey = trim((string) env('SUPABASE_KEY'));
            $bucket = trim((string) env('SUPABASE_BUCKET'), '/');
            $publicPrefix = "{$supabaseUrl}/storage/v1/object/public/{$bucket}/";

            if ($supabaseUrl !== '' && $supabaseKey !== '' && $bucket !== '' && Str::startsWith($gambar, $publicPrefix)) {
                $objectPath = ltrim(Str::after($gambar, $publicPrefix), '/');
                try {
                    Http::timeout(15)
                        ->withHeaders([
                            'Authorization' => 'Bearer ' . $supabaseKey,
                            'apikey' => $supabaseKey,
                        ])->delete("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
                } catch (\Throwable $e) {
                    Log::warning('Supabase delete exception', [
                        'message' => $e->getMessage(),
                    ]);
                }
            }
            return;
        }

        if (Storage::disk('public')->exists($gambar)) {
            Storage::disk('public')->delete($gambar);
        }
    }
}