@extends('layouts.public')

@section('title', 'Artikel - Grand Nusa Hotel')

@section('content')

<style>
    /* GLOBAL ARTIKEL */
    .artikel-page {
        font-family: 'Poppins', sans-serif;
        padding-bottom: 50px;
    }

    /* HERO SECTION */
    .artikel-hero {
        background: linear-gradient(135deg, #101c2c, #263e59);
        border-radius: 18px;
        padding: 45px 35px;
        color: white;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
    }

    .artikel-hero::before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        background: rgba(212, 175, 106, 0.10);
        border-radius: 50%;
        right: -60px;
        top: -100px;
    }

    .artikel-hero::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        background: rgba(212, 175, 106, 0.08);
        border-radius: 50%;
        right: 100px;
        bottom: -120px;
    }

    .artikel-hero h2 {
        color: #e3bd78;
        font-weight: 700;
        font-size: 30px;
        position: relative;
        z-index: 1;
    }

    .artikel-hero p {
        color: #d0d9e3;
        font-size: 14px;
        margin-bottom: 0;
        position: relative;
        z-index: 1;
    }

    .artikel-hero .hero-icon {
        font-size: 55px;
        color: #e3bd78;
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }

    /* SEARCH BOX */
    .artikel-search {
        background: white;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        margin-bottom: 35px;
    }

    .artikel-search .form-control {
        border: 1px solid #dce2e8;
        border-radius: 9px;
        padding: 12px 15px;
        font-size: 13px;
    }

    .artikel-search .form-control:focus {
        border-color: #d4af6a;
        box-shadow: 0 0 0 3px rgba(212,175,106,0.15);
    }

    .btn-gold {
        background: #d4af6a;
        color: #101c2c;
        border: none;
        border-radius: 9px;
        font-weight: 600;
        padding: 12px 20px;
        transition: 0.3s;
    }

    .btn-gold:hover {
        background: #bd9650;
        color: #101c2c;
        transform: translateY(-2px);
    }

    /* SECTION TITLE */
    .artikel-section-title {
        font-size: 21px;
        font-weight: 700;
        color: #182b40;
        margin-bottom: 22px;
    }

    .artikel-section-title span {
        color: #c69b52;
    }

    /* CARD ARTIKEL */
    .artikel-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        background: white;
        height: 100%;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: all 0.35s ease;
    }

    .artikel-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    }

    .artikel-image-wrapper {
        height: 210px;
        overflow: hidden;
        position: relative;
        background: #e9edf1;
    }

    .artikel-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .artikel-card:hover .artikel-image {
        transform: scale(1.07);
    }

    .artikel-no-image {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #a4adb8;
        font-size: 50px;
    }

    .artikel-card .card-body {
        padding: 22px;
    }

    /* KATEGORI */
    .artikel-category {
        display: inline-block;
        background: rgba(212,175,106,0.16);
        color: #a77c35;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .artikel-date {
        font-size: 11px;
        color: #909ba7;
        margin-bottom: 10px;
    }

    .artikel-title {
        color: #182b40;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.5;
        margin-bottom: 12px;
    }

    .artikel-description {
        color: #7c8793;
        font-size: 12px;
        line-height: 1.8;
    }

    /* BUTTON BACA */
    .btn-artikel {
        background: #15283e;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.3s;
    }

    .btn-artikel:hover {
        background: #d4af6a;
        color: #101c2c;
    }

    /* EMPTY STATE */
    .artikel-empty {
        padding: 55px 20px;
        background: #f8f9fb;
        border-radius: 15px;
        border: 1px dashed #cbd3dc;
        text-align: center;
    }

    .artikel-empty i {
        font-size: 55px;
        color: #d4af6a;
    }

    .artikel-empty h5 {
        color: #182b40;
        font-weight: 700;
        margin-top: 15px;
    }

    .artikel-empty p {
        color: #87919c;
        font-size: 13px;
    }

    /* PAGINATION */
    .artikel-pagination {
        margin-top: 40px;
    }

    .artikel-pagination .page-link {
        color: #182b40;
        border-radius: 7px;
        margin: 0 3px;
        border: 1px solid #e0e5eb;
    }

    .artikel-pagination .active .page-link {
        background: #15283e;
        border-color: #15283e;
        color: white;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .artikel-hero {
            padding: 30px 22px;
        }

        .artikel-hero h2 {
            font-size: 23px;
        }

        .artikel-hero .hero-icon {
            font-size: 35px;
            margin-top: 15px;
        }

        .artikel-image-wrapper {
            height: 200px;
        }

        .artikel-search {
            padding: 15px;
        }
    }
</style>

<div class="container artikel-page">

    <!-- HERO / HEADER ARTIKEL -->
    <div class="artikel-hero">
        <div class="row align-items-center">

            <div class="col-md-9">
                <p class="mb-2">
                    <i class="bi bi-house-door me-1"></i>
                    Grand Nusa Hotel / Artikel
                </p>

                <h2>
                    Artikel & Informasi Menginap
                </h2>

                <p class="mt-2">
                    Temukan berbagai informasi, tips, dan panduan
                    menarik untuk pengalaman menginap yang lebih nyaman.
                </p>
            </div>

            <div class="col-md-3 text-md-end text-center">
                <i class="bi bi-journal-richtext hero-icon"></i>
            </div>

        </div>
    </div>

    <!-- FORM PENCARIAN -->
    <div class="artikel-search">

        <form method="GET"
              action="{{ route('artikel.publik') }}"
              class="row g-2 align-items-center">

            <div class="col-md-9">
                <div class="input-group">

                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control border-start-0"
                        placeholder="Cari judul, kategori, atau topik artikel..."
                    >

                </div>
            </div>

            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-search me-1"></i>
                    Cari Artikel
                </button>
            </div>

        </form>

    </div>

    <!-- DAFTAR ARTIKEL -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="artikel-section-title mb-0">
            <span>Artikel</span> Terbaru
        </h4>

        <span class="small text-muted">
            <i class="bi bi-file-earmark-text me-1"></i>
            {{ $artikels->total() }} Artikel
        </span>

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

            <div class="col-lg-4 col-md-6">

                <div class="card artikel-card">

                    <!-- GAMBAR ARTIKEL -->
                    <div class="artikel-image-wrapper">

                        @if($artikelImgUrl)

                            <img
                                src="{{ $artikelImgUrl }}"
                                class="artikel-image"
                                alt="{{ $artikel->judul }}"
                            >

                        @else

                            <div class="artikel-no-image">
                                <i class="bi bi-image"></i>
                            </div>

                        @endif

                    </div>

                    <!-- ISI ARTIKEL -->
                    <div class="card-body d-flex flex-column">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                            <span class="artikel-category">
                                <i class="bi bi-bookmark me-1"></i>
                                {{ $artikel->kategori }}
                            </span>

                            <span class="artikel-date">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $artikel->tanggal_terbit->format('d M Y') }}
                            </span>

                        </div>

                        <h5 class="artikel-title">
                            {{ $artikel->judul }}
                        </h5>

                        <p class="artikel-description flex-grow-1">
                            {{ $artikel->ringkasan }}
                        </p>

                        <!-- TOMBOL BACA -->
                        <div class="mt-3">

                            <a
                                href="{{ route('artikel.detail', $artikel->slug) }}"
                                class="btn-artikel w-100"
                            >
                                Baca Selengkapnya
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <!-- JIKA ARTIKEL KOSONG -->
            <div class="col-12">

                <div class="artikel-empty">

                    <i class="bi bi-journal-x"></i>

                    <h5>Artikel Belum Tersedia</h5>

                    <p>
                        Maaf, belum ada artikel yang dapat ditampilkan.
                        Silakan coba kembali nanti.
                    </p>

                    @if(request('search'))
                        <a href="{{ route('artikel.publik') }}"
                           class="btn btn-gold btn-sm mt-2">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Tampilkan Semua Artikel
                        </a>
                    @endif

                </div>

            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    @if($artikels->hasPages())
        <div class="artikel-pagination d-flex justify-content-center">
            {{ $artikels->withQueryString()->links() }}
        </div>
    @endif

</div>

@endsection