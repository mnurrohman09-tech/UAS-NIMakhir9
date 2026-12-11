@extends('layouts.public')

@section('title', 'Beranda - Grand Nusa Hotel')

@section('content')

<style>
    /* GLOBAL */
    .home-page {
        font-family: 'Poppins', sans-serif;
        padding-bottom: 50px;
    }

    /* HERO SECTION */
    .home-hero {
        background: linear-gradient(120deg, #101c2c, #263e59);
        border-radius: 20px;
        padding: 55px 45px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 50px;
        box-shadow: 0 10px 30px rgba(16, 28, 44, 0.15);
    }

    .home-hero::before {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(212,175,106,0.10);
        right: -100px;
        top: -160px;
    }

    .home-hero::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: rgba(212,175,106,0.08);
        right: 150px;
        bottom: -190px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-label {
        display: inline-block;
        color: #e3bd78;
        border: 1px solid rgba(227,189,120,0.5);
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 11px;
        letter-spacing: 1px;
        margin-bottom: 20px;
    }

    .home-hero h1 {
        font-size: 38px;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 18px;
    }

    .home-hero h1 span {
        color: #e3bd78;
    }

    .home-hero p {
        color: #d0d9e3;
        font-size: 14px;
        line-height: 1.9;
        max-width: 570px;
    }

    .hero-icon {
        font-size: 120px;
        color: #e3bd78;
        opacity: 0.85;
        position: relative;
        z-index: 2;
    }

    /* HERO BUTTON */
    .btn-hero-primary {
        background: #d4af6a;
        color: #101c2c;
        border: 1px solid #d4af6a;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-hero-primary:hover {
        background: #bd9650;
        color: #101c2c;
        transform: translateY(-3px);
    }

    .btn-hero-light {
        background: white;
        color: #15283e;
        border: 1px solid white;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-hero-light:hover {
        background: transparent;
        color: white;
    }

    .btn-hero-outline {
        border: 1px solid #aab9c9;
        color: white;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-hero-outline:hover {
        background: rgba(255,255,255,0.12);
        color: #e3bd78;
        border-color: #e3bd78;
    }

    /* SECTION HEADING */
    .home-section {
        margin-bottom: 50px;
    }

    .section-heading {
        color: #15283e;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .section-heading span {
        color: #c69b52;
    }

    .section-subtitle {
        color: #87919c;
        font-size: 12px;
    }

    .btn-see-all {
        color: #15283e;
        border: 1px solid #15283e;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-see-all:hover {
        background: #15283e;
        color: white;
    }

    /* ROOM CARD */
    .room-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        background: white;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: all 0.35s ease;
    }

    .room-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    }

    .room-image-wrapper {
        height: 210px;
        overflow: hidden;
        background: #e9edf1;
    }

    .room-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .room-card:hover .room-image {
        transform: scale(1.07);
    }

    .room-no-image {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #aab4bf;
        font-size: 55px;
    }

    .room-card .card-body {
        padding: 20px;
    }

    .room-id {
        background: #edf1f5;
        color: #526477;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .room-status {
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .status-available {
        background: #d9f4e4;
        color: #198754;
    }

    .status-occupied {
        background: #fce0e0;
        color: #dc3545;
    }

    .status-other {
        background: #fff0ce;
        color: #997000;
    }

    .room-title {
        color: #15283e;
        font-size: 18px;
        font-weight: 700;
        margin: 15px 0 10px;
    }

    .room-price {
        color: #b58b43;
        font-size: 18px;
        font-weight: 700;
    }

    .room-price small {
        color: #89939e;
        font-size: 11px;
        font-weight: 400;
    }

    .room-capacity {
        color: #87919c;
        font-size: 12px;
    }

    .room-booking-btn {
        display: block;
        background: #15283e;
        color: white;
        border-radius: 8px;
        padding: 11px;
        text-align: center;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    .room-booking-btn:hover {
        background: #d4af6a;
        color: #15283e;
    }

    /* ARTICLE CARD */
    .home-article-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: 0.3s;
    }

    .home-article-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.10);
    }

    .article-image-wrapper {
        height: 190px;
        overflow: hidden;
        background: #e9edf1;
    }

    .article-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .home-article-card:hover .article-image {
        transform: scale(1.06);
    }

    .article-no-image {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #aab4bf;
        font-size: 50px;
    }

    .home-article-card .card-body {
        padding: 22px;
    }

    .article-category {
        background: rgba(212,175,106,0.17);
        color: #a77c35;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .article-date {
        font-size: 11px;
        color: #929ca7;
    }

    .article-title {
        color: #15283e;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.5;
        margin: 15px 0 10px;
    }

    .article-summary {
        color: #87919c;
        font-size: 12px;
        line-height: 1.8;
    }

    .article-read-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #15283e;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }

    .article-read-btn:hover {
        color: #b58b43;
        gap: 13px;
    }

    /* EMPTY STATE */
    .home-empty {
        background: #f8f9fb;
        border: 1px dashed #cbd3dc;
        border-radius: 14px;
        padding: 40px 20px;
        text-align: center;
        color: #87919c;
    }

    .home-empty i {
        font-size: 45px;
        color: #d4af6a;
    }

    .home-empty h5 {
        color: #15283e;
        font-weight: 700;
        margin-top: 12px;
    }

    .home-empty p {
        font-size: 13px;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .home-hero {
            padding: 35px 23px;
            margin-bottom: 35px;
        }

        .home-hero h1 {
            font-size: 27px;
        }

        .hero-icon {
            font-size: 65px;
            margin-top: 25px;
        }

        .section-heading {
            font-size: 19px;
        }

        .room-image-wrapper {
            height: 200px;
        }

        .home-section {
            margin-bottom: 35px;
        }
    }
</style>

<div class="container home-page">

    <!-- HERO SECTION -->
    <section class="home-hero">

        <div class="row align-items-center">

            <div class="col-lg-9 hero-content">

                <span class="hero-label">
                    <i class="bi bi-stars me-1"></i>
                    WELCOME TO GRAND NUSA HOTEL
                </span>

                <h1>
                    Selamat Datang di
                    <span>Grand Nusa Hotel</span>
                </h1>

                <p>
                    Nikmati pengalaman menginap yang nyaman,
                    pelayanan terbaik, dan fasilitas berkualitas.
                    Temukan kamar pilihan Anda dan pesan sekarang
                    untuk pengalaman menginap yang menyenangkan.
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4">

                    <a href="{{ route('kamar.publik') }}"
                       class="btn-hero-light">
                        <i class="bi bi-door-open me-1"></i>
                        Lihat Daftar Kamar
                    </a>

                    <a href="{{ route('pesan.create') }}"
                       class="btn-hero-primary">
                        <i class="bi bi-calendar-check me-1"></i>
                        Pesan Kamar Sekarang
                    </a>

                    <a href="{{ route('artikel.publik') }}"
                       class="btn-hero-outline">
                        <i class="bi bi-journal-text me-1"></i>
                        Baca Artikel
                    </a>

                </div>

            </div>

            <div class="col-lg-3 text-center">
                <i class="bi bi-buildings hero-icon"></i>
            </div>

        </div>

    </section>


    <!-- SECTION PILIHAN KAMAR -->
    <section class="home-section">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

            <div>
                <h4 class="section-heading">
                    Pilihan <span>Kamar</span>
                </h4>

                <p class="section-subtitle mb-0">
                    Temukan kamar terbaik untuk kenyamanan menginap Anda.
                </p>
            </div>

            <a href="{{ route('kamar.publik') }}"
               class="btn-see-all">
                Semua Kamar
                <i class="bi bi-arrow-right ms-1"></i>
            </a>

        </div>

        <div class="row g-4">

            @forelse($kamars as $kamar)

                @php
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

                <div class="col-lg-4 col-md-6">

                    <div class="card room-card">

                        <!-- GAMBAR KAMAR -->
                        <div class="room-image-wrapper">

                            @if($kamarImgUrl)

                                <img
                                    src="{{ $kamarImgUrl }}"
                                    class="room-image"
                                    alt="{{ $kamar->tipe_kamar }}"
                                >

                            @else

                                <div class="room-no-image">
                                    <i class="bi bi-image"></i>
                                </div>

                            @endif

                        </div>

                        <!-- DETAIL KAMAR -->
                        <div class="card-body d-flex flex-column">

                            <div class="d-flex justify-content-between align-items-center gap-2">

                                <span class="room-id">
                                    {{ $kamar->id_kamar }}
                                </span>

                                <span class="room-status
                                    {{ $kamar->status === 'Tersedia'
                                        ? 'status-available'
                                        : ($kamar->status === 'Terisi'
                                            ? 'status-occupied'
                                            : 'status-other') }}">

                                    <i class="bi bi-circle-fill me-1"
                                       style="font-size: 7px;"></i>

                                    {{ $kamar->status }}

                                </span>

                            </div>

                            <h5 class="room-title">
                                {{ $kamar->tipe_kamar }}
                            </h5>

                            <div class="room-price mb-2">
                                Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}
                                <small>/ malam</small>
                            </div>

                            <p class="room-capacity mb-3">
                                <i class="bi bi-people me-1"></i>
                                Kapasitas:
                                {{ $kamar->kapasitas_orang }} Orang
                            </p>

                            <a
                                href="{{ route('pesan.create', ['kamar_id' => $kamar->id]) }}"
                                class="room-booking-btn mt-auto"
                            >
                                <i class="bi bi-calendar-check me-1"></i>
                                Pesan Kamar Ini
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="home-empty">
                        <i class="bi bi-door-closed"></i>
                        <h5>Belum Ada Data Kamar</h5>
                        <p class="mb-0">
                            Informasi kamar hotel belum tersedia saat ini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </section>


    <!-- SECTION ARTIKEL TERBARU -->
    <section class="home-section">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

            <div>
                <h4 class="section-heading">
                    Artikel <span>Terbaru</span>
                </h4>

                <p class="section-subtitle mb-0">
                    Informasi dan tips menarik seputar pengalaman menginap.
                </p>
            </div>

            <a href="{{ route('artikel.publik') }}"
               class="btn-see-all">
                Semua Artikel
                <i class="bi bi-arrow-right ms-1"></i>
            </a>

        </div>

        <div class="row g-4">

            @forelse($artikels as $artikel)

                @php
                    $imgPath = trim((string) ($artikel->gambar ?? ''));
                    $artikelImgUrl = null;

                    if ($imgPath !== '') {
                        if (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])) {
                            $artikelImgUrl = $imgPath;
                        } elseif (\Illuminate\Support\Str::startsWith($imgPath, ['uploads/', '/uploads/', 'storage/', '/storage/'])) {
                            $artikelImgUrl = asset(ltrim($imgPath, '/'));
                        } else {
                            $artikelImgUrl = asset('storage/' . ltrim($imgPath, '/'));
                        }
                    }
                @endphp

                <div class="col-lg-6 col-md-6">

                    <div class="card home-article-card">

                        <!-- GAMBAR ARTIKEL -->
                        <div class="article-image-wrapper">

                            @if($artikelImgUrl)

                                <img
                                    src="{{ $artikelImgUrl }}"
                                    class="article-image"
                                    alt="{{ $artikel->judul }}"
                                >

                            @else

                                <div class="article-no-image">
                                    <i class="bi bi-journal-richtext"></i>
                                </div>

                            @endif

                        </div>

                        <!-- DETAIL ARTIKEL -->
                        <div class="card-body d-flex flex-column">

                            <div class="d-flex flex-wrap align-items-center gap-2">

                                <span class="article-category">
                                    <i class="bi bi-bookmark me-1"></i>
                                    {{ $artikel->kategori }}
                                </span>

                                <span class="article-date">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $artikel->tanggal_terbit->format('d M Y') }}
                                </span>

                            </div>

                            <h5 class="article-title">
                                {{ $artikel->judul }}
                            </h5>

                            <p class="article-summary flex-grow-1">
                                {{ $artikel->ringkasan }}
                            </p>

                            <div class="mt-3">

                                <a
                                    href="{{ route('artikel.detail', $artikel->slug) }}"
                                    class="article-read-btn"
                                >
                                    Baca Selengkapnya
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="home-empty">
                        <i class="bi bi-journal-x"></i>
                        <h5>Belum Ada Artikel</h5>
                        <p class="mb-0">
                            Artikel terbaru akan ditampilkan di sini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection