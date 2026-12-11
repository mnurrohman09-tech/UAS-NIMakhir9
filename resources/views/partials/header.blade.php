
<!-- HEADER / NAVBAR GRAND NUSA HOTEL -->
<nav class="navbar navbar-expand-lg navbar-dark hotel-navbar sticky-top">
    <div class="container">

        <!-- LOGO / BRAND -->
        <a class="navbar-brand fw-bold d-flex align-items-center"
           href="{{ route('home') }}">

            <span class="brand-icon me-2">
                <i class="bi bi-buildings"></i>
            </span>

            <span class="brand-text">
                Grand Nusa <span>Hotel</span>
                <small class="d-block brand-subtitle">
                    COMFORT & ELEGANCE
                </small>
            </span>
        </a>

        <!-- TOGGLER MOBILE -->
        <button class="navbar-toggler shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarPublik"
                aria-controls="navbarPublik"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU NAVBAR -->
        <div class="collapse navbar-collapse" id="navbarPublik">

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>
                        Beranda
                    </a>
                </li>

                <!-- DAFTAR KAMAR -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kamar.publik') ? 'active' : '' }}"
                       href="{{ route('kamar.publik') }}">
                        <i class="bi bi-door-open me-1"></i>
                        Daftar Kamar
                    </a>
                </li>

                <!-- ARTIKEL -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}"
                       href="{{ route('artikel.publik') }}">
                        <i class="bi bi-journal-text me-1"></i>
                        Artikel
                    </a>
                </li>

                <!-- PESAN KAMAR -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pesan.*') ? 'active' : '' }}"
                       href="{{ route('pesan.create') }}">
                        <i class="bi bi-calendar-check me-1"></i>
                        Pesan Kamar
                    </a>
                </li>

                <!-- TENTANG HOTEL -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                       href="{{ route('tentang') }}">
                        <i class="bi bi-info-circle me-1"></i>
                        Tentang Hotel
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- CSS HEADER -->
<style>
    /* NAVBAR UTAMA */
    .hotel-navbar {
        background: linear-gradient(135deg, #101c2c, #1c3048);
        border-bottom: 3px solid #d4af6a;
        padding: 12px 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        font-family: 'Poppins', sans-serif;
    }

    /* BRAND */
    .navbar-brand {
        color: #ffffff !important;
        transition: 0.3s;
    }

    .navbar-brand:hover {
        opacity: 0.85;
    }

    .brand-icon {
        width: 43px;
        height: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #d4af6a;
        color: #101c2c;
        border-radius: 10px;
        font-size: 23px;
    }

    .brand-text {
        font-size: 19px;
        line-height: 1.2;
        letter-spacing: 0.5px;
    }

    .brand-text span {
        color: #e3bd78;
    }

    .brand-subtitle {
        font-size: 8px;
        letter-spacing: 2px;
        color: #b8c2ce;
        font-weight: 400;
        margin-top: 3px;
    }

    /* MENU NAVBAR */
    .hotel-navbar .nav-link {
        color: #d1d9e2 !important;
        font-size: 13px;
        font-weight: 500;
        padding: 10px 13px !important;
        border-radius: 6px;
        transition: all 0.3s ease;
        position: relative;
    }

    .hotel-navbar .nav-link:hover {
        color: #e3bd78 !important;
        background: rgba(212, 175, 106, 0.10);
    }

    /* MENU AKTIF */
    .hotel-navbar .nav-link.active {
        color: #e3bd78 !important;
        background: rgba(212, 175, 106, 0.13);
        font-weight: 600;
    }

    .hotel-navbar .nav-link.active::after {
        content: "";
        position: absolute;
        bottom: 3px;
        left: 13px;
        right: 13px;
        height: 2px;
        background: #d4af6a;
        border-radius: 5px;
    }

    /* TOGGLER */
    .hotel-navbar .navbar-toggler {
        border: 1px solid #d4af6a;
        padding: 6px 10px;
    }

    .hotel-navbar .navbar-toggler:focus {
        box-shadow: 0 0 0 3px rgba(212, 175, 106, 0.2);
    }

    /* RESPONSIVE MOBILE */
    @media (max-width: 991px) {
        .hotel-navbar .navbar-collapse {
            padding-top: 15px;
        }

        .hotel-navbar .nav-link {
            padding: 12px 15px !important;
        }

        .hotel-navbar .nav-link.active::after {
            display: none;
        }

        .hotel-navbar .nav-item {
            width: 100%;
        }
    }
</style>
