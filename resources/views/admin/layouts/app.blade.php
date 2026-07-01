<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - KFC Style Maroon</title>
    <link href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }

        /* NAVBAR ALA KFC (image_735d5f.jpg) */
        .kfc-navbar {
            background-color: #ffffff;
            padding: 15px 0;
            border-bottom: 1px solid #e5e5e5;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .navbar-brand-text {
            font-weight: 900;
            font-size: 26px;
            color: #800000; /* Ganti merah KFC jadi Maroon */
            letter-spacing: -1px;
        }
        .nav-link-kfc {
            color: #000000 !important;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            padding: 0 15px !important;
        }
        .nav-link-kfc:hover { color: #800000 !important; }
        .btn-sign-in {
            background-color: #800000;
            color: white !important;
            font-weight: 700;
            border-radius: 20px;
            padding: 8px 25px;
            font-size: 13px;
            border: none;
        }
        .btn-sign-in:hover { background-color: #600000; }

        /* TIGA GARIS MERAH CIRI KHAS KFC (image_735d9c.png) */
        .kfc-stripes {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin: 25px 0;
        }
        .stripe {
            width: 8px;
            height: 35px;
            background-color: #800000; /* Maroon stripes */
        }

        /* FOOTER GELAP ALA KFC (image_735dff.png) */
        .kfc-footer {
            background-color: #11141a;
            color: #ffffff;
            padding: 60px 0 30px 0;
            margin-top: 80px;
        }
        .footer-heading { font-weight: 700; font-size: 14px; text-transform: uppercase; margin-bottom: 20px; color: #ffffff; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 12px; }
        .footer-links li a { color: #a3a7b3; text-decoration: none; font-size: 13px; }
        .footer-links li a:hover { color: #ffffff; }
    </style>
</head>
<body>

    <!-- NAVBAR KFC STYLE -->
    <nav class="navbar navbar-expand-lg kfc-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand navbar-brand-text" href="{{ route('admin.dashboard') }}">MEDAN<span style="font-size:12px; font-weight:400; color:#555; margin-left:5px;">JAGONYA RESTO</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link nav-link-kfc" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-kfc" href="{{ route('menu.index') }}">Menu Restoran</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-kfc" href="#">Corporate</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-kfc" href="#">Karir</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span class="small fw-bold text-secondary">Hi, Boby Ginting</span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sign-in">Sign Out</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT UTAMA -->
    @yield('content')

    <!-- FOOTER KFC STYLE -->
    <footer class="kfc-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold text-uppercase mb-3" style="color: #800000;">PT Fast Food UNPAM Tbk</h5>
                    <p class="small text-muted" style="line-height: 1.8;">
                        Jl. Viktor Kampus Universitas Pamulang,<br>
                        South Tangerang, Banten, Indonesia.<br>
                        <strong>NIM:</strong> 241011750202<br>
                        <strong>Email:</strong> info@unpam.ac.id
                    </p>
                </div>
                <div class="col-md-2 col-6 mb-4">
                    <h6 class="footer-heading">Layanan</h6>
                    <ul class="footer-links">
                        <li><a href="#">Delivery Order</a></li>
                        <li><a href="#">Dine In</a></li>
                        <li><a href="#">Take Away</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-6 mb-4">
                    <h6 class="footer-heading">Info</h6>
                    <ul class="footer-links">
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-md-end">
                    <h6 class="footer-heading">Unduh Aplikasi</h6>
                    <div class="d-flex gap-2 justify-content-md-end">
                        <span class="badge bg-secondary p-2">Google Play</span>
                        <span class="badge bg-secondary p-2">App Store</span>
                    </div>
                </div>
            </div>
            <hr style="border-color: #2c313c;">
            <div class="row pt-2">
                <div class="col-md-6 small text-muted text-center text-md-start">
                    © 2026 Universitas Pamulang | All rights reserved.
                </div>
            </div>
        </div>
    </footer>

<script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
