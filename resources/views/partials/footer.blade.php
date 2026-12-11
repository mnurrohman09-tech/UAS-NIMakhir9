
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Grand Nusa Hotel</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* FOOTER GRAND NUSA HOTEL */
        .hotel-footer {
            background: linear-gradient(135deg, #101c2c, #1c3048);
            color: #ffffff;
            border-top: 4px solid #d4af6a;
            font-family: 'Poppins', sans-serif;
        }

        .footer-brand {
            color: #e3bd78;
            letter-spacing: 0.5px;
        }

        .footer-description {
            color: #b8c2ce;
            font-size: 14px;
            line-height: 1.9;
            max-width: 450px;
        }

        .footer-heading {
            color: #e3bd78;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .footer-info {
            color: #c5ced8;
            font-size: 13px;
            transition: 0.3s;
        }

        .footer-info i {
            color: #e3bd78;
        }

        .footer-info:hover {
            color: #ffffff;
            transform: translateX(-4px);
        }

        /* SOCIAL MEDIA */
        .footer-social {
            display: flex;
            gap: 12px;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #53647a;
            border-radius: 50%;
            color: #e3bd78;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-social a:hover {
            background: #d4af6a;
            color: #101c2c;
            border-color: #d4af6a;
            transform: translateY(-4px);
        }

        /* GARIS PEMBATAS */
        .footer-divider {
            border-color: #526176;
            opacity: 0.5;
        }

        /* COPYRIGHT */
        .footer-copy {
            color: #9daaba;
            font-size: 12px;
        }

        .footer-badge {
            color: #e3bd78;
            font-size: 12px;
            background: rgba(212, 175, 106, 0.1);
            padding: 7px 14px;
            border-radius: 20px;
            border: 1px solid rgba(212, 175, 106, 0.3);
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 767px) {
            .hotel-footer {
                text-align: center;
            }

            .footer-description {
                margin-left: auto;
                margin-right: auto;
            }

            .footer-social {
                justify-content: center;
            }

            .footer-info {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- FOOTER -->
    <footer class="hotel-footer mt-5">
        <div class="container py-5">

            <div class="row gy-4 align-items-center">

                <!-- IDENTITAS HOTEL -->
                <div class="col-md-6">

                    <h4 class="footer-brand fw-bold mb-3">
                        <i class="bi bi-building me-2"></i>
                        Grand Nusa Hotel
                    </h4>

                    <p class="footer-description mb-3">
                        Nikmati kenyamanan dan pelayanan terbaik bersama
                        Grand Nusa Hotel. Temukan informasi kamar, lakukan
                        pemesanan, dan baca panduan menginap dengan mudah.
                    </p>

                    <!-- SOCIAL MEDIA -->
                    
<div class="footer-social">

    <a href="#" aria-label="Instagram">
        <i class="bi bi-instagram"></i>
    </a>

    <a href="https://www.facebook.com/muhamad.nurrohman.585" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
        <i class="bi bi-facebook"></i>
    </a>

    <a href="https://wa.me/628997751315" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

</div>

                </div>

                <!-- INFORMASI WEBSITE -->
                <div class="col-md-6 text-md-end">

                    <h6 class="footer-heading mb-3">
                        Informasi Website
                    </h6>

                    <p class="footer-info mb-2">
                        <i class="bi bi-door-open me-2"></i>
                        Informasi & Pemesanan Kamar
                    </p>

                    <p class="footer-info mb-2">
                        <i class="bi bi-journal-text me-2"></i>
                        Artikel Panduan Menginap
                    </p>

                    <p class="footer-info mb-0">
                        <i class="bi bi-mortarboard me-2"></i>
                        UAS Rekayasa Web - Prodi Sistem Informasi
                    </p>

                </div>

            </div>

            <!-- GARIS PEMBATAS -->
            <hr class="footer-divider my-4">

            <!-- COPYRIGHT -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">

                <p class="footer-copy mb-0">
                    &copy; 2026 Grand Nusa Hotel. All Rights Reserved.
                </p>

                <span class="footer-badge">
                    <i class="bi bi-code-slash me-1"></i>
                    Data Kamar Hotel (NIM Akhir 9)
                </span>

            </div>

        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
