@extends('layouts.public')

@section('title', $artikel->judul . ' - Grand Nusa Hotel')

@section('content')

<style>
    /* HALAMAN DETAIL ARTIKEL */
    .detail-artikel-page {
        font-family: 'Poppins', sans-serif;
        padding-top: 30px;
        padding-bottom: 60px;
    }

    /* BREADCRUMB */
    .artikel-breadcrumb {
        font-size: 13px;
        margin-bottom: 25px;
        color: #8a96a3;
    }

    .artikel-breadcrumb a {
        color: #b38b49;
        text-decoration: none;
        font-weight: 500;
    }

    .artikel-breadcrumb a:hover {
        color: #15283e;
    }

    /* CARD UTAMA */
    .detail-artikel-card {
        background: #ffffff;
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0,0,0,0.07);
    }

    /* GAMBAR ARTIKEL */
    .detail-artikel-image-wrapper {
        height: 420px;
        overflow: hidden;
        background: #e9edf1;
    }

    .detail-artikel-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .detail-artikel-image:hover {
        transform: scale(1.03);
    }

    .detail-no-image {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #aab4bf;
        font-size: 70px;
    }

    /* BODY ARTIKEL */
    .detail-artikel-body {
        padding: 40px 45px;
    }

    /* KATEGORI */
    .detail-artikel-category {
        display: inline-block;
        background: rgba(212,175,106,0.17);
        color: #a77c35;
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* TANGGAL */
    .detail-artikel-date {
        font-size: 12px;
        color: #909ba7;
    }

    /* JUDUL */
    .detail-artikel-title {
        font-size: 32px;
        line-height: 1.4;
        color: #15283e;
        font-weight: 700;
        margin-top: 22px;
        margin-bottom: 18px;
    }

    /* RINGKASAN */
    .detail-artikel-summary {
        background: #f7f8fa;
        border-left: 4px solid #d4af6a;
        padding: 20px 22px;
        border-radius: 0 10px 10px 0;
        color: #697786;
        font-size: 14px;
        line-height: 1.9;
        margin-bottom: 25px;
    }

    .detail-artikel-summary strong {
        color: #15283e;
    }

    /* GARIS PEMBATAS */
    .detail-artikel-divider {
        border-color: #e5e9ee;
        opacity: 1;
        margin: 25px 0;
    }

    /* KONTEN ARTIKEL */
    .detail-artikel-content {
        color: #4e5b69;
        font-size: 14px;
        line-height: 2;
        text-align: justify;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* TOMBOL KEMBALI */
    .btn-back-artikel {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 20px;
        background: #15283e;
        color: #ffffff;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-back-artikel:hover {
        background: #d4af6a;
        color: #15283e;
        transform: translateX(-4px);
    }

    /* FOOTER KECIL ARTIKEL */
    .detail-artikel-footer {
        background: #f8f9fb;
        border-top: 1px solid #edf0f3;
        padding: 20px 45px;
        color: #8b96a2;
        font-size: 12px;
    }

    .detail-artikel-footer i {
        color: #c49b56;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .detail-artikel-page {
            padding-top: 20px;
        }

        .detail-artikel-image-wrapper {
            height: 240px;
        }

        .detail-artikel-body {
            padding: 25px 20px;
        }

        .detail-artikel-title {
            font-size: 23px;
        }

        .detail-artikel-content {
            font-size: 13px;
            text-align: left;
        }

        .detail-artikel-footer {
            padding: 18px 20px;
        }
    }
</style>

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

<div class="container detail-artikel-page">

    <!-- BREADCRUMB -->
    <div class="artikel-breadcrumb">
        <a href="{{ route('home') }}">
            <i class="bi bi-house-door me-1"></i>
            Beranda
        </a>

        <i class="bi bi-chevron-right mx-2"></i>

        <a href="{{ route('artikel.publik') }}">
            Artikel
        </a>

        <i class="bi bi-chevron-right mx-2"></i>

        <span>Detail Artikel</span>
    </div>

    <!-- ARTIKEL -->
    <div class="row justify-content-center">

        <div class="col-lg-10">

            <article class="detail-artikel-card">

                <!-- GAMBAR UTAMA -->
                <div class="detail-artikel-image-wrapper">

                    @if($artikelImgUrl)

                        <img
                            src="{{ $artikelImgUrl }}"
                            class="detail-artikel-image"
                            alt="{{ $artikel->judul }}"
                        >

                    @else

                        <div class="detail-no-image">
                            <i class="bi bi-image"></i>
                        </div>

                    @endif

                </div>

                <!-- ISI ARTIKEL -->
                <div class="detail-artikel-body">

                    <!-- KATEGORI DAN TANGGAL -->
                    <div class="d-flex flex-wrap align-items-center gap-3">

                        <span class="detail-artikel-category">
                            <i class="bi bi-bookmark me-1"></i>
                            {{ $artikel->kategori }}
                        </span>

                        <span class="detail-artikel-date">
                            <i class="bi bi-calendar3 me-1"></i>
                            Dipublikasikan
                            {{ $artikel->tanggal_terbit->format('d M Y') }}
                        </span>

                    </div>

                    <!-- JUDUL -->
                    <h1 class="detail-artikel-title">
                        {{ $artikel->judul }}
                    </h1>

                    <!-- RINGKASAN -->
                    <div class="detail-artikel-summary">

                        <strong>
                            <i class="bi bi-info-circle me-1"></i>
                            Ringkasan Artikel
                        </strong>

                        <div class="mt-2">
                            {{ $artikel->ringkasan }}
                        </div>

                    </div>

                    <hr class="detail-artikel-divider">

                    <!-- KONTEN ARTIKEL -->
                    <div class="detail-artikel-content">
                        {{ $artikel->konten }}
                    </div>

                    <hr class="detail-artikel-divider">

                    <!-- TOMBOL KEMBALI -->
                    <div class="mt-4">

                        <a
                            href="{{ route('artikel.publik') }}"
                            class="btn-back-artikel"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Kembali ke Daftar Artikel
                        </a>

                    </div>

                </div>

                <!-- FOOTER ARTIKEL -->
                <div class="detail-artikel-footer d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <span>
                        <i class="bi bi-building me-1"></i>
                        Grand Nusa Hotel
                    </span>

                    <span>
                        <i class="bi bi-stars me-1"></i>
                        Informasi & Panduan Menginap
                    </span>

                </div>

            </article>

        </div>

    </div>

</div>

@endsection