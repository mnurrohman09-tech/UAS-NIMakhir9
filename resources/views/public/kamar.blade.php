@extends('layouts.public')

@section('title', 'Daftar Kamar - Grand Nusa Hotel')

@section('content')
<style>
    .room-page {
        background: #f5f7fa;
        min-height: 100vh;
        padding-bottom: 60px;
        font-family: 'Poppins', sans-serif;
    }

    .room-hero {
        background: linear-gradient(120deg, #101c2c, #263e59);
        padding: 55px 0 75px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .room-hero::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        border: 1px solid rgba(212, 175, 106, .25);
        border-radius: 50%;
        right: -70px;
        top: -110px;
        box-shadow: 0 0 0 35px rgba(212, 175, 106, .04),
                    0 0 0 70px rgba(212, 175, 106, .03);
    }

    .room-hero .eyebrow {
        color: #e3bd78;
        font-size: 12px;
        letter-spacing: 3px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .room-hero h1 {
        font-size: clamp(30px, 5vw, 43px);
        font-weight: 700;
        margin: 12px 0;
    }

    .room-hero p {
        color: #d5deea;
        max-width: 600px;
        margin-bottom: 0;
        line-height: 1.8;
    }

    .room-content {
        margin-top: -35px;
        position: relative;
        z-index: 2;
    }

    .filter-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 10px 30px rgba(16, 28, 44, .08);
    }

    .filter-card .form-control,
    .filter-card .form-select {
        min-height: 46px;
        border-radius: 9px;
        border-color: #dce2e9;
        font-size: 13px;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #c49a50;
        box-shadow: 0 0 0 .2rem rgba(212, 175, 106, .15);
    }

    .btn-gold {
        background: linear-gradient(135deg, #d4af6a, #e8c98d);
        border: none;
        color: #172638;
        font-weight: 600;
        border-radius: 9px;
        min-height: 46px;
        transition: .3s;
    }

    .btn-gold:hover {
        background: #c49a50;
        color: #101c2c;
        transform: translateY(-2px);
    }

    .section-heading {
        color: #172638;
        font-weight: 700;
    }

    .section-subtitle {
        color: #7a8795;
        font-size: 13px;
    }

    .room-card {
        border: 1px solid #edf0f4;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 5px 20px rgba(16, 28, 44, .06);
        transition: .3s ease;
    }

    .room-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(16, 28, 44, .13);
    }

    .room-image {
        height: 220px;
        width: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .room-card:hover .room-image {
        transform: scale(1.04);
    }

    .room-image-wrap {
        height: 220px;
        overflow: hidden;
        position: relative;
        background: #e9edf2;
    }

    .room-placeholder {
        height: 220px;
        background: linear-gradient(135deg, #263e59, #101c2c);
        color: #e3bd78;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 10px;
    }

    .room-placeholder i {
        font-size: 38px;
    }

    .room-card .card-body {
        padding: 21px;
    }

    .room-id {
        background: #eef1f5;
        color: #34465a;
        font-size: 10px;
        letter-spacing: .5px;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: 600;
    }

    .status-badge {
        font-size: 10px;
        padding: 6px 10px;
        border-radius: 20px;
        font-weight: 600;
    }

    .status-tersedia {
        color: #167447;
        background: #e2f5eb;
    }

    .status-terisi {
        color: #b42332;
        background: #fde8ea;
    }

    .status-perbaikan {
        color: #946200;
        background: #fff2d1;
    }

    .status-lain {
        color: #526174;
        background: #edf0f4;
    }

    .room-title {
        color: #172638;
        font-size: 18px;
        font-weight: 700;
        margin: 15px 0 8px;
    }

    .room-price {
        color: #b58a42;
        font-size: 19px;
        font-weight: 700;
    }

    .room-price small {
        font-size: 11px;
        color: #8993a0;
        font-weight: 400;
    }

    .room-info {
        color: #657386;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .room-facility {
        border-top: 1px solid #edf0f4;
        padding-top: 13px;
        margin-top: 5px;
        color: #657386;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .btn-book {
        background: #172b42;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        transition: .3s;
    }

    .btn-book:hover {
        background: #d4af6a;
        color: #172638;
    }

    .empty-state {
        background: #fff;
        border: 1px dashed #cbd3dd;
        border-radius: 16px;
        padding: 55px 20px;
        color: #758296;
    }

    .empty-state i {
        font-size: 45px;
        color: #c5a05e;
    }

    .pagination {
        justify-content: center;
        gap: 5px;
    }

    .pagination .page-link {
        border: none;
        border-radius: 7px;
        color: #263e59;
        font-size: 13px;
    }

    .pagination .active .page-link {
        background: #172b42;
        color: #fff;
    }

    @media (max-width: 767px) {
        .room-hero {
            padding: 40px 0 65px;
        }

        .filter-card {
            padding: 17px;
        }

        .room-image,
        .room-image-wrap,
        .room-placeholder {
            height: 200px;
        }
    }
</style>

<div class="room-page">

    {{-- HERO --}}
    <section class="room-hero">
        <div class="container position-relative" style="z-index: 1;">
            <span class="eyebrow">
                <i class="bi bi-gem me-1"></i> Grand Nusa Hotel
            </span>
            <h1>Temukan Kamar Terbaik Anda</h1>
            <p>
                Nikmati kenyamanan dan pengalaman menginap istimewa
                dengan pilihan kamar yang dirancang untuk memenuhi kebutuhan Anda.
            </p>
        </div>
    </section>

    <div class="container room-content">

        {{-- FILTER --}}
        <div class="filter-card mb-5">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-search me-2" style="color:#b58a42;"></i>
                <h6 class="fw-bold mb-0" style="color:#172638;">
                    Cari Kamar Hotel
                </h6>
            </div>

            <form method="GET" action="{{ route('kamar.publik') }}"
                  class="row g-3">
                <div class="col-lg-6">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Cari ID kamar, tipe kamar, atau fasilitas..."
                    >
                </div>

                <div class="col-lg-4">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Tersedia" @selected(request('status') === 'Tersedia')>
                            Tersedia
                        </option>
                        <option value="Terisi" @selected(request('status') === 'Terisi')>
                            Terisi
                        </option>
                        <option value="Perbaikan" @selected(request('status') === 'Perbaikan')>
                            Perbaikan
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 d-grid">
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        {{-- ROOM LIST --}}
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="section-subtitle">PILIHAN AKOMODASI</span>
                <h3 class="section-heading mb-1">Daftar Kamar Hotel</h3>
                <p class="section-subtitle mb-0">
                    Pilih kamar yang sesuai dengan kebutuhan menginap Anda.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @forelse($kamars as $kamar)
                @php
                    $statusClass = match($kamar->status) {
                        'Tersedia' => 'status-tersedia',
                        'Terisi' => 'status-terisi',
                        'Perbaikan' => 'status-perbaikan',
                        default => 'status-lain',
                    };

                    $imgPath = trim((string) ($kamar->gambar ?? ''));
                    $kamarImgUrl = null;

                    if ($imgPath !== '') {
                        if (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])) {
                            $kamarImgUrl = $imgPath;
                        } elseif (\Illuminate\Support\Str::startsWith($imgPath, ['uploads/', '/uploads/', 'storage/', '/storage/'])) {
                            $kamarImgUrl = asset(ltrim($imgPath, '/'));
                        } else {
                            $kamarImgUrl = asset('storage/' . ltrim($imgPath, '/'));
                        }
                    }
                @endphp

                <div class="col-md-6 col-lg-4">
                    <div class="room-card h-100">

                        {{-- GAMBAR KAMAR --}}
                        <div class="room-image-wrap">
                            @if($kamarImgUrl)
                                <img
                                    src="{{ $kamarImgUrl }}"
                                    class="room-image"
                                    alt="{{ $kamar->tipe_kamar }}"
                                >
                            @else
                                <div class="room-placeholder">
                                    <i class="bi bi-image"></i>
                                    <span class="small">Gambar Belum Tersedia</span>
                                </div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column">

                            {{-- ID DAN STATUS --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="room-id">
                                    <i class="bi bi-door-closed me-1"></i>
                                    {{ $kamar->id_kamar }}
                                </span>

                                <span class="status-badge {{ $statusClass }}">
                                    {{ $kamar->status }}
                                </span>
                            </div>

                            {{-- INFORMASI KAMAR --}}
                            <h5 class="room-title">
                                {{ $kamar->tipe_kamar }}
                            </h5>

                            <div class="room-price mb-3">
                                Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}
                                <small>/ malam</small>
                            </div>

                            <div class="room-info">
                                <i class="bi bi-people me-2" style="color:#b58a42;"></i>
                                Kapasitas {{ $kamar->kapasitas_orang }} orang
                            </div>

                            <div class="room-facility flex-grow-1">
                                <div class="fw-bold mb-1" style="color:#263e59;">
                                    <i class="bi bi-stars me-1" style="color:#b58a42;"></i>
                                    Fasilitas Kamar
                                </div>
                                {{ $kamar->fasilitas ?: 'Informasi fasilitas belum tersedia.' }}
                            </div>

                            {{-- TOMBOL PESAN --}}
                            <div class="mt-3">
                                @if($kamar->status === 'Tersedia')
                                    <a
                                        href="{{ route('pesan.create', ['kamar_id' => $kamar->id]) }}"
                                        class="btn btn-book w-100"
                                    >
                                        <i class="bi bi-calendar-check me-2"></i>
                                        Pesan Kamar
                                    </a>
                                @else
                                    <button type="button"
                                            class="btn btn-secondary w-100"
                                            style="border-radius:8px; font-size:12px;"
                                            disabled>
                                        <i class="bi bi-lock me-2"></i>
                                        Kamar Tidak Tersedia
                                    </button>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state text-center">
                        <i class="bi bi-building-x d-block mb-3"></i>
                        <h5 class="fw-bold" style="color:#263e59;">
                            Kamar Tidak Ditemukan
                        </h5>
                        <p class="mb-3">
                            Belum ada data kamar yang sesuai dengan pencarian Anda.
                        </p>
                        <a href="{{ route('kamar.publik') }}" class="btn btn-gold px-4">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Tampilkan Semua Kamar
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if($kamars->hasPages())
            <div class="mt-5">
                {{ $kamars->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection