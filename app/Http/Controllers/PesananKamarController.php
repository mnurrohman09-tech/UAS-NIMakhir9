<?php

namespace App\Http\Controllers;

use App\Models\KamarHotel;
use App\Models\PesananKamar;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PesananKamarController extends Controller
{
    // Publik: Halaman Form Pesan Kamar
    public function create(Request $request)
    {
        $kamars = KamarHotel::orderBy('id_kamar')->get();
        $selectedKamarId = $request->query('kamar_id');

        return view('public.pesan_kamar', compact('kamars', 'selectedKamarId'));
    }

    // Publik: Simpan Pesanan Kamar Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kamar_hotel_id' => ['required', 'exists:kamar_hotels,id'],
            'nama_tamu' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'tanggal_checkin' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_checkout' => ['required', 'date', 'after:tanggal_checkin'],
            'jumlah_tamu' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string'],
        ], [
            'kamar_hotel_id.required' => 'Pilih kamar terlebih dahulu.',
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'tanggal_checkin.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'tanggal_checkout.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'jumlah_tamu.min' => 'Jumlah tamu minimal 1 orang.',
        ]);

        $kamar = KamarHotel::findOrFail($validated['kamar_hotel_id']);

        if ($validated['jumlah_tamu'] > $kamar->kapasitas_orang) {
            return back()->withErrors([
                'jumlah_tamu' => "Jumlah tamu melebihi kapasitas kamar ({$kamar->kapasitas_orang} orang).",
            ])->withInput();
        }

        $malam = max(1, Carbon::parse($validated['tanggal_checkin'])->diffInDays(Carbon::parse($validated['tanggal_checkout'])));
        $totalHarga = $malam * $kamar->harga_per_malam;

        $pesanan = PesananKamar::create([
            'kode_booking' => 'BK-' . strtoupper(Str::random(6)),
            'kamar_hotel_id' => $kamar->id,
            'nama_tamu' => $validated['nama_tamu'],
            'no_hp' => $validated['no_hp'],
            'email' => $validated['email'] ?? null,
            'tanggal_checkin' => $validated['tanggal_checkin'],
            'tanggal_checkout' => $validated['tanggal_checkout'],
            'jumlah_tamu' => $validated['jumlah_tamu'],
            'total_harga' => $totalHarga,
            'status_pesanan' => 'Menunggu',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('pesan.create', ['kamar_id' => $kamar->id])
            ->with('success', "Pesanan kamar berhasil dikirim! Kode booking Anda: {$pesanan->kode_booking}");
    }

    // Admin: Tabel Daftar Pesanan Kamar
    public function index()
    {
        $pesanans = PesananKamar::with('kamar')->latest()->get();
        return view('admin.pesanan.index', compact('pesanans'));
    }

    // Admin: Update Status Pesanan
    public function updateStatus(Request $request, PesananKamar $pesanan)
    {
        $validated = $request->validate([
            'status_pesanan' => ['required', 'in:Menunggu,Dikonfirmasi,Selesai,Dibatalkan'],
        ]);

        $pesanan->update($validated);

        return redirect()->route('admin.pesanan.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // Admin: Hapus Pesanan
    public function destroy(PesananKamar $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('admin.pesanan.index')->with('success', 'Data pesanan berhasil dihapus.');
    }

    // Admin: Export PDF Data Pesanan Kamar
    public function exportPdf()
    {
        $pesanans = PesananKamar::with('kamar')->latest()->get();
        $pdf = Pdf::loadView('admin.pesanan.pdf', compact('pesanans'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-pesanan-kamar-hotel-nim9.pdf');
    }
}