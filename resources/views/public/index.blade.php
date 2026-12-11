
@extends('layouts.public')

@section('title', 'Daftar Kamar - Grand Nusa Hotel')

@section('content')

<style>
    /* GLOBAL */
    .kamar-page {
        font-family: 'Poppins', sans-serif;
        padding-bottom: 55px;
    }

    /* HERO BANNER */
    .kamar-hero {
        background: linear-gradient(120deg, #101c2c, #263e59);
        border-radius: 18px;
        padding: 45px 35px;
        color: white;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(16,28,44,0.12);
    }

    .kamar-hero::before {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(212,175,106,0.10);
        right: -80px;
        top: -150px;
    }

    .kamar-hero h1 {
        font-size: 31px;
        font-weight: 700;
        color: #e3bd78;
        position: relative;
        z-index: 1;
    }

    .kamar-hero p {
        font-size: 13px;
        color: #d0d9e3;
        line-height: 1.9;
        max-width: 650px;
        margin-bottom: 0;
        position: relative;
        z-index: 1;
    }

    .kamar-hero-icon {
        font-size: 75px;
        color: #e3bd78;
        position: relative;
        z-index: 1;
    }

    /* BREADCRUMB */
    .kamar-breadcrumb {
        font-size: 12px;
        color: #8b96a2;
        margin-bottom: 20px;
    }

    .kamar-breadcrumb a {
        color: #b58b43;
        text-decoration: none;
    }

    /* SEARCH FILTER */
    .kamar-filter {
        background: white;
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        margin-bottom: 30px;
    }

    .filter-label {
        font-size: 12px;
        font-weight: 600;
        color: #15283e;
        margin-bottom: 8px;
    }

    .kamar-filter .form-control,
    .kamar-filter .form-select {
        border: 1px solid #dce2e8;
        border-radius: 8px;
        font-size: 12px;
        padding: 12px;
    }

    .kamar-filter .form-control:focus,
    .kamar-filter .form-select:focus {
        border-color: #d4af6a;
        box-shadow: 0 0 0 3px rgba(212,175,106,0.15);
    }

    .btn-filter {
        background: #d4af6a;
        color: #15283e;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
        padding: 12px;
    }

    .btn-filter:hover {
        background: #bd9650;
        color: #101c2c;
        transform: translateY(-2px);
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #edf1f5;
        color: #526477;
        border-radius: 8px;
        padding: 10px 13px;
        text-decoration: none;
        font-size: 12px;
        transition: 0.3s;
    }

    .btn-reset:hover {
        background: #15283e;
        color: white;
    }

    /* SECTION HEADING */
    .kamar-section-title {
        font-size: 22px;
        color: #15283e;
        font-weight: 700;
    }

    .kamar-section-title span {
        color: #c69b52;
    }

    .kamar-section-subtitle {
        font-size: 12px;
        color: #87919c;
    }

    /* ROOM CARD */
    .kamar-card {
        height: 100%;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        background: white;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: all 0.35s ease;
    }

    .kamar-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    }

    .kamar-image-wrapper {
        height: 220px;
        overflow: hidden;
        background: #e9edf1;
    }

    .kamar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .kamar-card:hover .kamar-image {
        transform: scale(1.07);
    }

    .kamar-no-image {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #aab4bf;
        font-size: 55px;
    }

    .kamar-card .card-body {
        padding: 22px;
    }

    /* BADGE */
    .kamar-id {
        background: #edf1f5;
        color: #526477;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .kamar-status {
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .status-tersedia {
        background: #d9f4e4;
        color: #198754;
    }

    .status-terisi {
        background: #fce0e0;
        color: #dc3545;
    }

    .status-perbaikan {
        background: #fff0ce;
        color: #997000;
    }

    .status-lain {
        background: #edf1f5;
        color: #526477;
    }

    /* DETAIL KAMAR */
    .kamar-title {
        font-size: 18px;
        font-weight: 700;
        color: #15283e;
        margin-top: 17px;
        margin-bottom: 10px;
    }

    .kamar-price {
        font-size: 19px;
        color: #b58b43;
        font-weight: 700;
    }

    .kamar-price small {
        font-size: 11px;
        color: #89939e;
        font-weight: 400;
    }

    .kamar-capacity {
        color: #7e8a97;
        font-size: 12px;
    }

    .kamar-facility-title {
        color: #15283e;
        font-size: 12px;
        font-weight: 600;
    }

    .kamar-facility {
        font-size: 12px;
        line-height: 1.8;
        color: #87919c;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* EMPTY STATE */
    .kamar-empty {
        background: #f8f9fb;
        border: 1px dashed #cbd3dc;
        border-radius: 15px;
        padding: 50px 20px;
        text-align: center;
    }

    .kamar-empty i {
        font-size: 55px;
        color: #d4af6a;
    }

    .kamar-empty h5 {
        color: #15283e;
        font-weight: 700;
        margin-top: 15px;
    }

    .kamar-empty p {
        color: #87919c;
        font-size: 13px;
    }

    /* PAGINATION */
    .kamar-pagination {
        margin-top: 35px;
    }

    .kamar-pagination .page-link {
        color: #15283e;
        border-radius: 7px;
        margin: 0 3px;
        font-size: 13px;
    }

    .kamar-pagination .active .page-link {
        background: #15283e;
        border-color: #15283e;
        color: white;
    }

    /* FACILITY SECTION */
    .facility-section {
        background: linear-gradient(135deg, #101c2c, #263e59);
        border-radius: 17px;
        padding: 35px;
        color: white;
        margin-top: 55px;
        box-shadow: 0 8px 25px rgba(16,28,44,0.10);
    }

    .facility-heading {
        color: #e3bd78;
        font-weight: 700;
        font-size: 22px;
    }

    .facility-subtitle {
        color: #c2ceda;
        font-size: 12px;
    }

    .facility-item {
        height: 100%;
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 12px;
        padding: 20px;
        transition: 0.3s;
    }

    .facility-item:hover {
        background: rgba(212,175,106,0.13);
        transform: translateY(-5px);
    }

    .facility-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #d4af6a;
        color: #15283e;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .facility-item h6 {
        color: #e3bd78;
        font-size: 13px;
        font-weight: 600;
    }

    .facility-item p {
        color: #c2ceda;
        font-size: 11px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .kamar-hero {
            padding: 30px 22px;
        }

        .kamar-hero h1 {
            font-size: 24px;
        }

        .kamar-hero-icon {
            font-size: 45px;
            margin-top: 20px;
        }

        .kamar-image-wrapper {
            height: 200px;
        }

        .kamar-filter {
            padding: 16px;
        }

        .kamar-section-title {
            font-size: 19px;
        }

        .facility-section {
            padding: 25px 18px;
        }
    }
</style>

<div class="container kamar-page">

    <!-- BREADCRUMB -->
    <div class="kamar-breadcrumb">
        <a href="{{ route('home') }}">
            <i class="bi bi-house-door me-1"></i>
            Beranda
        </a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span>Daftar Kamar</span>
    </div>

    <!-- HERO BANNER -->
    <div class="kamar-hero">

        <div class="row align-items-center">

            <div class="col-md-9">

                <p class="mb-2" style="color:#e3bd78; font-size:11px; letter-spacing:1px;">
                    <i class="bi bi-stars me-1"></i>
                    GRAND NUSA HOTEL
                </p>

                <h1>Informasi Kamar Hotel</h1>

                <p>
                    Temukan kamar terbaik untuk pengalaman menginap
                    yang nyaman dan menyenangkan. Lihat tipe kamar,
                    fasilitas, kapasitas tamu, harga, dan ketersediaan
                    kamar secara langsung.
                </p>

            </div>

            <div class="col-md-3 text-md-end text-center">
                <i class="bi bi-building kamar-hero-icon"></i>
            </div>

        </div>

    </div>

    <!-- DAFTAR KAMAR -->
    <section id="daftar-kamar">

        <!-- FILTER -->
        <div class="kamar-filter">

            <div class="mb-3">
                <h6 class="fw-bold mb-1" style="color:#15283e;">
                    <i class="bi bi-funnel me-2" style="color:#c69b52;"></i>
                    Cari Kamar Hotel
                </h6>

                <small class="text-muted">
                    Gunakan pencarian dan filter untuk menemukan kamar yang sesuai.
                </small>
            </div>

            <form method="GET"
                  action="{{ route('home') }}#daftar-kamar"
                  class="row g-3 align-items-end">

                <div class="col-md-6">

                    <label class="filter-label">
                        Cari Kamar
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Cari ID kamar, tipe kamar, atau fasilitas..."
                        >

                    </div>

                </div>

                <div class="col-md-4">

                    <label class="filter-label">
                        Status Kamar
                    </label>

                    <select name="status" class="form-select">

                        <option value="">Semua Status</option>

                        <option value="Tersedia"
                            @selected(request('status') === 'Tersedia')>
                            Tersedia
                        </option>

                        <option value="Terisi"
                            @selected(request('status') === 'Terisi')>
                            Terisi
                        </option>

                        <option value="Perbaikan"
                            @selected(request('status') === 'Perbaikan')>
                            Perbaikan
                        </option>

                    </select>

                </div>

                <div class="col-md-2 d-grid">

                    <button type="submit" class="btn btn-filter">
                        <i class="bi bi-search me-1"></i>
                        Filter
                    </button>

                </div>

                @if(request()->filled('search') || request()->filled('status'))
                    <div class="col-12">
                        <a href="{{ route('home') }}#daftar-kamar"
                           class="btn-reset">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset Filter
                        </a>
                    </div>
                @endif

            </form>

        </div>

        <!-- JUDUL SECTION -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">

            <div>
                <h4 class="kamar-section-title mb-1">
                    Pilihan <span>Kamar</span>
                </h4>

                <p class="kamar-section-subtitle mb-0">
                    Pilih kamar yang sesuai dengan kebutuhan Anda.
                </p>
            </div>

            <span class="small text-muted">
                <i class="bi bi-door-open me-1"></i>
                {{ $kamars->total() }} Kamar Ditemukan
            </span>

        </div>

        <!-- KARTU KAMAR -->
        <div class="row g-4">

            @forelse($kamars as $kamar)

                <div class="col-lg-4 col-md-6">

                    <div class="card kamar-card">

                        <!-- GAMBAR -->
                        <div class="kamar-image-wrapper">

                            @if($kamar->gambar)

                                <img
                                    src="{{ asset('storage/' . $kamar->gambar) }}"
                                    class="kamar-image"
                                    alt="{{ $kamar->tipe_kamar }}"
                                >

                            @else

                                <div class="kamar-no-image">
                                    <i class="bi bi-image"></i>
                                </div>

                            @endif

                        </div>

                        <!-- DETAIL -->
                        <div class="card-body d-flex flex-column">

                            <div class="d-flex justify-content-between align-items-center gap-2">

                                <span class="kamar-id">
                                    {{ $kamar->id_kamar }}
                                </span>

                                <span class="kamar-status
                                    {{ $kamar->status === 'Tersedia'
                                        ? 'status-tersedia'
                                        : ($kamar->status === 'Terisi'
                                            ? 'status-terisi'
                                            : ($kamar->status === 'Perbaikan'
                                                ? 'status-perbaikan'
                                                : 'status-lain')) }}">

                                    <i class="bi bi-circle-fill me-1"
                                       style="font-size:7px;"></i>

                                    {{ $kamar->status }}

                                </span>

                            </div>

                            <h5 class="kamar-title">
                                {{ $kamar->tipe_kamar }}
                            </h5>

                            <div class="kamar-price mb-2">
                                Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}
                                <small>/ malam</small>
                            </div>

                            <p class="kamar-capacity mb-3">
                                <i class="bi bi-people me-1"></i>
                                Kapasitas:
                                {{ $kamar->kapasitas_orang }} Orang
                            </p>

                            <hr style="border-color:#edf0f3;">

                            <div class="mb-3">

                                <div class="kamar-facility-title mb-2">
                                    <i class="bi bi-stars me-1"
                                       style="color:#c69b52;"></i>
                                    Fasilitas Kamar
                                </div>

                                <div class="kamar-facility">
                                    {{ $kamar->fasilitas ?: 'Informasi fasilitas belum tersedia.' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="kamar-empty">

                        <i class="bi bi-search"></i>

                        <h5>Kamar Tidak Ditemukan</h5>

                        <p>
                            Belum ada data kamar hotel yang sesuai
                            dengan pencarian atau filter Anda.
                        </p>

                        @if(request()->filled('search') || request()->filled('status'))
                            <a href="{{ route('home') }}#daftar-kamar"
                               class="btn btn-filter mt-2">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Tampilkan Semua Kamar
                            </a>
                        @endif

                    </div>

                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        @if($kamars->hasPages())
            <div class="kamar-pagination d-flex justify-content-center">
                {{ $kamars->withQueryString()->links() }}
            </div>
        @endif

    </section>


    <!-- FASILITAS UNGGULAN -->
    <section id="fasilitas-unggulan" class="facility-section">

        <div class="text-center mb-4">

            <span style="color:#e3bd78; font-size:11px; letter-spacing:1px;">
                <i class="bi bi-stars me-1"></i>
                GRAND NUSA HOTEL
            </span>

            <h4 class="facility-heading mt-2">
                Fasilitas Unggulan Hotel
            </h4>

            <p class="facility-subtitle">
                Kenyamanan dan pelayanan terbaik untuk setiap tamu.
            </p>

        </div>

        <div class="row g-3">

            <!-- WIFI -->
            <div class="col-lg-4 col-md-6">

                <div class="facility-item">

                    <div class="facility-icon">
                        <i class="bi bi-wifi"></i>
                    </div>

                    <h6>Konektivitas Internet</h6>

                    <p>
                        Wi-Fi berkecepatan tinggi tersedia di area
                        kamar dan lobby untuk menunjang aktivitas Anda.
                    </p>

                </div>

            </div>

            <!-- KENYAMANAN -->
            <div class="col-lg-4 col-md-6">

                <div class="facility-item">

                    <div class="facility-icon">
                        <i class="bi bi-snow"></i>
                    </div>

                    <h6>Kenyamanan Kamar</h6>

                    <p>
                        Nikmati fasilitas pendingin ruangan (AC),
                        air panas, dan TV layar datar.
                    </p>

                </div>

            </div>

            <!-- LAYANAN -->
            <div class="col-lg-4 col-md-6">

                <div class="facility-item">

                    <div class="facility-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <h6>Layanan Tamu</h6>

                    <p>
                        Resepsionis 24 jam, kebersihan rutin,
                        dan pilihan sarapan untuk kenyamanan Anda.
                    </p>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
