<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KamarHotel;
use App\Models\PesananKamar;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalKamar = KamarHotel::count();
        $kamarTersedia = KamarHotel::where('status', 'Tersedia')->count();
        $kamarTerisi = KamarHotel::where('status', 'Terisi')->count();

        $totalPesanan = PesananKamar::count();
        $estimasiPendapatan = PesananKamar::whereNotIn('status_pesanan', ['Dibatalkan', 'Batal', 'Cancelled'])
            ->sum('total_harga');

        $totalArtikel = Artikel::count();

        $pesananTerbaru = PesananKamar::with('kamar')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKamar',
            'kamarTersedia',
            'kamarTerisi',
            'totalPesanan',
            'estimasiPendapatan',
            'totalArtikel',
            'pesananTerbaru'
        ));
    }
}