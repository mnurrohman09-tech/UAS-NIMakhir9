<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KamarHotel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KamarHotelController extends Controller
{
    // Halaman Beranda Publik (tanpa login)
    public function beranda()
    {
        $kamars = KamarHotel::latest()->take(3)->get();
        $artikels = Artikel::latest('tanggal_terbit')->latest()->take(3)->get();

        return view('public.home', compact('kamars', 'artikels'));
    }

    // Halaman Daftar Kamar Publik (/kamar, tanpa login)
    public function publicIndex(Request $request)
    {
        $query = KamarHotel::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_kamar', 'like', "%{$search}%")
                  ->orWhere('tipe_kamar', 'like', "%{$search}%")
                  ->orWhere('fasilitas', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['Tersedia', 'Terisi', 'Perbaikan'])) {
            $query->where('status', $request->status);
        }

        $kamars = $query->latest()->paginate(6)->withQueryString();

        return view('public.kamar', compact('kamars'));
    }

    // Halaman Tentang Hotel (/tentang, tanpa login)
    public function tentang()
    {
        return view('public.tentang');
    }

    // Backend: Daftar Data
    public function index()
    {
        $kamars = KamarHotel::latest()->get();
        return view('admin.kamar.index', compact('kamars'));
    }

    // Backend: Form Tambah
    public function create()
    {
        return view('admin.kamar.create');
    }

    // Backend: Simpan Data Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kamar' => ['required', 'string', 'max:30', 'unique:kamar_hotels,id_kamar'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tipe_kamar' => ['required', 'string', 'max:100'],
            'harga_per_malam' => ['required', 'numeric', 'min:0'],
            'fasilitas' => ['required', 'string'],
            'status' => ['required', 'in:Tersedia,Terisi,Perbaikan'],
            'kapasitas_orang' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'id_kamar.required' => 'ID Kamar wajib diisi.',
            'id_kamar.unique' => 'ID Kamar sudah terdaftar.',
            'gambar.image' => 'File gambar harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'tipe_kamar.required' => 'Tipe Kamar wajib diisi.',
            'harga_per_malam.required' => 'Harga per Malam wajib diisi.',
            'harga_per_malam.numeric' => 'Harga per Malam harus berupa angka.',
            'fasilitas.required' => 'Fasilitas wajib diisi.',
            'status.required' => 'Status kamar wajib dipilih.',
            'kapasitas_orang.required' => 'Kapasitas Orang wajib diisi.',
            'kapasitas_orang.min' => 'Kapasitas minimal 1 orang.',
        ]);

        if ($request->hasFile('gambar')) {
            $gambarPath = $this->storeImageWithFallback($request->file('gambar'), 'kamar');
            if (!$gambarPath) {
                return back()
                    ->withInput()
                    ->withErrors(['gambar' => 'Gagal memproses file gambar.']);
            }
            $validated['gambar'] = $gambarPath;
        }

        KamarHotel::create($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar hotel berhasil ditambahkan.');
    }

    // Backend: Detail Data
    public function show(KamarHotel $kamar)
    {
        return view('admin.kamar.show', compact('kamar'));
    }

    // Backend: Form Edit
    public function edit(KamarHotel $kamar)
    {
        return view('admin.kamar.edit', compact('kamar'));
    }

    // Backend: Update Data
    public function update(Request $request, KamarHotel $kamar)
    {
        $validated = $request->validate([
            'id_kamar' => ['required', 'string', 'max:30', 'unique:kamar_hotels,id_kamar,' . $kamar->id],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tipe_kamar' => ['required', 'string', 'max:100'],
            'harga_per_malam' => ['required', 'numeric', 'min:0'],
            'fasilitas' => ['required', 'string'],
            'status' => ['required', 'in:Tersedia,Terisi,Perbaikan'],
            'kapasitas_orang' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'id_kamar.required' => 'ID Kamar wajib diisi.',
            'id_kamar.unique' => 'ID Kamar sudah digunakan data lain.',
            'gambar.image' => 'File gambar harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'tipe_kamar.required' => 'Tipe Kamar wajib diisi.',
            'harga_per_malam.required' => 'Harga per Malam wajib diisi.',
            'harga_per_malam.numeric' => 'Harga per Malam harus berupa angka.',
            'fasilitas.required' => 'Fasilitas wajib diisi.',
            'status.required' => 'Status kamar wajib dipilih.',
            'kapasitas_orang.required' => 'Kapasitas Orang wajib diisi.',
            'kapasitas_orang.min' => 'Kapasitas minimal 1 orang.',
        ]);

        if ($request->hasFile('gambar')) {
            $gambarPath = $this->storeImageWithFallback($request->file('gambar'), 'kamar');
            if (!$gambarPath) {
                return back()
                    ->withInput()
                    ->withErrors(['gambar' => 'Gagal memproses file gambar baru.']);
            }

            if ($kamar->gambar) {
                $this->deleteImage($kamar->gambar);
            }

            $validated['gambar'] = $gambarPath;
        } else {
            unset($validated['gambar']);
        }

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar hotel berhasil diperbarui.');
    }

    // Backend: Hapus Data
    public function destroy(KamarHotel $kamar)
    {
        if ($kamar->gambar) {
            $this->deleteImage($kamar->gambar);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar hotel berhasil dihapus.');
    }

    // Backend: Export PDF
    public function exportPdf()
    {
        $kamars = KamarHotel::orderBy('id_kamar')->get();
        $pdf = Pdf::loadView('admin.pdf.laporan_kamar', compact('kamars'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-kamar-hotel-nim9.pdf');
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
                Log::warning('Supabase upload kamar gagal, fallback ke public/uploads', [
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
                    Log::warning('Supabase delete kamar gagal', [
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