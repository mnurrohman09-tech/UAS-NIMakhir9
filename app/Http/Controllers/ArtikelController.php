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

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $this->storeImageWithFallback($request->file('gambar'), 'artikel');
            if (!$gambarPath) {
                return back()
                    ->withInput()
                    ->withErrors(['gambar' => 'Gagal memproses file gambar.']);
            }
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
            $gambarPath = $this->storeImageWithFallback($request->file('gambar'), 'artikel');
            if (!$gambarPath) {
                return back()
                    ->withInput()
                    ->withErrors(['gambar' => 'Gagal memproses file gambar baru.']);
            }

            if ($artikel->gambar) {
                $this->deleteImage($artikel->gambar);
            }

            $validated['gambar'] = $gambarPath;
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

    private function storeImageWithFallback($file, string $folder): ?string
    {
        $folderClean = trim($folder, '/');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $fileName = now()->format('Ymd_His') . '_' . Str::random(10) . '.' . $ext;
        $objectPath = $folderClean . '/' . $fileName;

        $supabaseUrl = rtrim(trim((string) env('SUPABASE_URL')), '/');
        $supabaseKey = trim((string) env('SUPABASE_KEY'));
        $bucket = trim((string) env('SUPABASE_BUCKET'), '/');

        if ($supabaseUrl !== '' && $supabaseKey !== '' && $bucket !== '') {
            $mimeType = $file->getMimeType() ?: 'application/octet-stream';
            $endpoint = "{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

            try {
                $body = file_get_contents($file->getRealPath());
                if ($body !== false) {
                    $response = Http::timeout(10)
                        ->withHeaders([
                            'Authorization' => 'Bearer ' . $supabaseKey,
                            'apikey' => $supabaseKey,
                            'x-upsert' => 'true',
                        ])->withBody($body, $mimeType)
                        ->post($endpoint);

                    if ($response->successful()) {
                        return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Supabase upload artikel gagal, fallback ke public/uploads', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        $targetDir = public_path('uploads/' . $folderClean);
        if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return null;
        }

        $file->move($targetDir, $fileName);

        return 'uploads/' . $folderClean . '/' . $fileName;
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
                    Http::timeout(10)
                        ->withHeaders([
                            'Authorization' => 'Bearer ' . $supabaseKey,
                            'apikey' => $supabaseKey,
                        ])->delete("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
                } catch (\Throwable $e) {
                    Log::warning('Supabase delete artikel gagal', [
                        'message' => $e->getMessage(),
                    ]);
                }
            }
            return;
        }

        $cleanPath = ltrim($gambar, '/');
        $publicFile = public_path($cleanPath);
        if (is_file($publicFile)) {
            @unlink($publicFile);
            return;
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }
}