@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Dashboard Grand Nusa Hotel</h4>
        <small class="text-muted">Ringkasan data kamar, pesanan tamu, dan artikel</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary btn-sm">+ Tambah Kamar</a>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-success btn-sm">+ Tambah Artikel</a>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-dark btn-sm">Kelola Pesanan</a>
    </div>
</div>

{{-- Kartu Statistik Utama --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Kamar</div>
                <div class="fs-3 fw-bold">{{ $totalKamar }}</div>
                <div class="small mt-2">
                    <span class="text-success fw-semibold">{{ $kamarTersedia }} Tersedia</span>
                    <span class="text-muted">•</span>
                    <span class="text-danger fw-semibold">{{ $kamarTerisi }} Terisi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Kamar Tersedia</div>
                <div class="fs-3 fw-bold text-success">{{ $kamarTersedia }}</div>
                <div class="small text-muted mt-2">Siap dipesan tamu</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pesanan</div>
                <div class="fs-3 fw-bold text-primary">{{ $totalPesanan }}</div>
                <div class="small text-muted mt-2">
                    Estimasi: Rp {{ number_format($estimasiPendapatan, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Artikel</div>
                <div class="fs-3 fw-bold">{{ $totalArtikel }}</div>
                <div class="small text-muted mt-2">Konten informasi & tips</div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Pesanan Terbaru --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Pesanan Kamar Terbaru</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pesanan.pdf') }}" class="btn btn-danger btn-sm" target="_blank">Export PDF</a>
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>Nama Tamu</th>
                        <th>Kamar</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananTerbaru as $index => $pesanan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $pesanan->kode_booking }}</strong></td>
                            <td>{{ $pesanan->nama_tamu }}</td>
                            <td>{{ $pesanan->kamar->tipe_kamar ?? $pesanan->kamar->id_kamar ?? '-' }}</td>
                            <td>{{ optional($pesanan->tanggal_checkin)->format('d/m/Y') }}</td>
                            <td>{{ optional($pesanan->tanggal_checkout)->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $pesanan->status_pesanan }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada pesanan kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection