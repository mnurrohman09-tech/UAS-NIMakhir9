<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KamarHotel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            $validated['gambar'] = $request->file('gambar')->store('kamar', 'public');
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
            if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
                Storage::disk('public')->delete($kamar->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('kamar', 'public');
        }

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar hotel berhasil diperbarui.');
    }

    // Backend: Hapus Data
    public function destroy(KamarHotel $kamar)
    {
        if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
            Storage::disk('public')->delete($kamar->gambar);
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
}