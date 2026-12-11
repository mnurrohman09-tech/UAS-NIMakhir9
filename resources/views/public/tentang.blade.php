
@extends('layouts.public')

@section('title', 'Tentang Hotel - Grand Nusa Hotel')

@section('content')
<style>
    .about-page {
        background: #f5f7fa;
        padding-bottom: 65px;
        font-family: 'Poppins', sans-serif;
    }

    .about-hero {
        background: linear-gradient(120deg, #101c2c, #263e59);
        color: #fff;
        padding: 65px 0 95px;
        position: relative;
        overflow: hidden;
    }

    .about-hero::before,
    .about-hero::after {
        content: '';
        position: absolute;
        border: 1px solid rgba(212,175,106,.2);
        border-radius: 50%;
    }

    .about-hero::before {
        width: 300px;
        height: 300px;
        right: -90px;
        top: -130px;
        box-shadow: 0 0 0 35px rgba(212,175,106,.035),
                    0 0 0 70px rgba(212,175,106,.025);
    }

    .about-hero::after {
        width: 180px;
        height: 180px;
        left: -100px;
        bottom: -110px;
    }

    .about-eyebrow {
        color: #e3bd78;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .about-hero h1 {
        font-size: clamp(30px, 5vw, 45px);
        font-weight: 700;
        margin: 15px 0;
    }

    .about-hero p {
        max-width: 680px;
        color: #d5deea;
        font-size: 14px;
        line-height: 1.9;
        margin-bottom: 0;
    }

    .about-content {
        margin-top: -45px;
        position: relative;
        z-index: 2;
    }

    .about-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 17px;
        box-shadow: 0 10px 30px rgba(16,28,44,.07);
    }

    .about-main {
        padding: 35px;
    }

    .section-label {
        color: #b58a42;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .section-title {
        color: #172638;
        font-size: 25px;
        font-weight: 700;
        margin: 10px 0 15px;
    }

    .about-description {
        color: #6e7c8d;
        font-size: 13px;
        line-height: 2;
        margin-bottom: 15px;
    }

    .gold-line {
        width: 55px;
        height: 3px;
        background: linear-gradient(90deg, #b58a42, #e8c98d);
        border-radius: 5px;
        margin: 18px 0;
    }

    .feature-section {
        margin-top: 45px;
    }

    .feature-card {
        height: 100%;
        padding: 25px 22px;
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(16,28,44,.045);
        transition: .3s ease;
    }

    .feature-card:hover {
        transform: translateY(-6px);
        border-color: #d4af6a;
        box-shadow: 0 12px 25px rgba(16,28,44,.09);
    }

    .feature-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #f8f1e5;
        color: #b58a42;
        font-size: 23px;
        margin-bottom: 18px;
    }

    .feature-card h5 {
        color: #172638;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .feature-card p {
        color: #788596;
        font-size: 12px;
        line-height: 1.9;
        margin-bottom: 0;
    }

    .commitment-card {
        margin-top: 35px;
        background: linear-gradient(120deg, #172638, #263e59);
        color: #fff;
        border-radius: 16px;
        padding: 30px;
        position: relative;
        overflow: hidden;
    }

    .commitment-card::after {
        content: '\f3e7';
        font-family: 'bootstrap-icons';
        position: absolute;
        right: 25px;
        bottom: -35px;
        font-size: 150px;
        color: rgba(255,255,255,.035);
    }

    .commitment-card h4 {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .commitment-card p {
        color: #d5deea;
        font-size: 12px;
        line-height: 1.9;
        max-width: 750px;
        margin-bottom: 0;
    }

    .commitment-icon {
        color: #e3bd78;
        font-size: 28px;
        margin-bottom: 12px;
    }

    .about-cta {
        margin-top: 30px;
        text-align: center;
    }

    .btn-about {
        display: inline-block;
        background: linear-gradient(135deg, #d4af6a, #e8c98d);
        color: #172638;
        text-decoration: none;
        border-radius: 9px;
        padding: 12px 23px;
        font-size: 12px;
        font-weight: 700;
        transition: .3s;
    }

    .btn-about:hover {
        background: #c49a50;
        color: #101c2c;
        transform: translateY(-2px);
    }

    @media(max-width: 767px) {
        .about-hero {
            padding: 45px 0 75px;
        }

        .about-main {
            padding: 23px;
        }

        .section-title {
            font-size: 21px;
        }

        .commitment-card {
            padding: 24px;
        }
    }
</style>

<div class="about-page">

    {{-- HERO SECTION --}}
    <section class="about-hero">
        <div class="container position-relative" style="z-index:1;">
            <span class="about-eyebrow">
                <i class="bi bi-gem me-1"></i> Welcome to Grand Nusa Hotel
            </span>

            <h1>Tentang Grand Nusa Hotel</h1>

            <p>
                Menghadirkan kenyamanan, kemudahan, dan pengalaman menginap
                yang menyenangkan melalui pelayanan yang ramah serta
                fasilitas kamar yang mendukung kebutuhan setiap tamu.
            </p>
        </div>
    </section>

    <div class="container about-content">

        {{-- PROFIL HOTEL --}}
        <div class="about-card about-main">
            <span class="section-label">Profil Hotel</span>

            <h2 class="section-title">
                Kenyamanan Anda Adalah Prioritas Kami
            </h2>

            <div class="gold-line"></div>

            <p class="about-description">
                Grand Nusa Hotel merupakan hotel yang menyediakan informasi
                transparan mengenai tipe kamar, fasilitas, kapasitas tamu,
                harga per malam, serta layanan pemesanan kamar.
            </p>

            <p class="about-description mb-0">
                Kami berkomitmen memberikan kemudahan bagi tamu dalam
                memperoleh informasi dan melakukan pemesanan kamar,
                baik untuk kebutuhan perjalanan bisnis maupun liburan
                bersama keluarga. Dengan informasi yang jelas dan sistem
                pemesanan yang terstruktur, kami berharap setiap tamu
                dapat merencanakan pengalaman menginap dengan lebih nyaman.
            </p>
        </div>

        {{-- KEUNGGULAN HOTEL --}}
        <section class="feature-section">
            <div class="text-center mb-4">
                <span class="section-label">Fasilitas & Pelayanan</span>
                <h2 class="section-title">Mengapa Memilih Kami?</h2>
                <p class="about-description">
                    Berbagai fasilitas dan layanan untuk mendukung kenyamanan Anda.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-wifi"></i>
                        </div>

                        <h5>Konektivitas & Kerja</h5>

                        <p>
                            Wi-Fi berkecepatan tinggi dan area yang nyaman
                            untuk mendukung aktivitas bekerja maupun
                            beristirahat selama menginap.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-house-heart"></i>
                        </div>

                        <h5>Kenyamanan Kamar</h5>

                        <p>
                            Fasilitas kamar seperti AC, air panas, televisi,
                            dan perlengkapan kamar yang terawat untuk
                            memberikan pengalaman menginap yang nyaman.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-headset"></i>
                        </div>

                        <h5>Layanan Resepsionis</h5>

                        <p>
                            Bantuan informasi kamar dan pemesanan yang
                            cepat serta terstruktur untuk membantu
                            memenuhi kebutuhan para tamu.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- KOMITMEN HOTEL --}}
        <section class="commitment-card">
            <div class="commitment-icon">
                <i class="bi bi-stars"></i>
            </div>

            <h4>Komitmen Kami untuk Setiap Tamu</h4>

            <p>
                Grand Nusa Hotel berupaya memberikan informasi yang jelas,
                proses pemesanan yang mudah, serta pelayanan yang ramah.
                Kepuasan dan kenyamanan tamu menjadi bagian penting dalam
                setiap layanan yang kami hadirkan.
            </p>
        </section>

        {{-- TOMBOL CTA --}}
        <div class="about-cta">
            <h5 class="fw-bold mb-2" style="color:#172638;">
                Siap Merencanakan Pengalaman Menginap Anda?
            </h5>

            <p class="about-description">
                Temukan pilihan kamar yang sesuai dengan kebutuhan Anda.
            </p>

            <a href="{{ route('kamar.publik') }}" class="btn-about">
                <i class="bi bi-door-open me-2"></i>
                Lihat Daftar Kamar
            </a>
        </div>

    </div>
</div>
@endsection
