<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOBY RESTO MEDAN - Jagonya Rasa</title>
    <link href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Helvetica Neue', Arial, sans-serif; }
        .kfc-navbar { background: #fff; border-bottom: 1px solid #e5e5e5; position: sticky; top: 0; z-index: 1020; }

        /* BRANDING LOGO SESUAI IMAGE_9E0920.PNG */
        .navbar-brand-text { font-weight: 900; font-size: 26px; color: #800000; letter-spacing: -1px; }
        .brand-sub { font-size: 13px; font-weight: 400; color: #555; margin-left: 8px; letter-spacing: 1px; }

        .nav-link-kfc { color: #000 !important; font-weight: 700; font-size: 14px; text-transform: uppercase; padding: 0 15px !important; }
        .btn-cart-kfc { background-color: #800000; color: white; font-weight: 700; border-radius: 20px; padding: 8px 20px; border: none; position: relative; transition: transform 0.2s; }

        .hero-banner { background: linear-gradient(135deg, #400000 0%, #800000 100%); height: 320px; display: flex; align-items: center; color: white; }
        .kfc-stripes { display: flex; justify-content: center; gap: 4px; margin: 25px 0; }
        .stripe { width: 8px; height: 35px; background-color: #800000; }

        .btn-plus-kfc { background: #800000; color: white; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border: none; font-weight: bold; transition: 0.2s; }
        .btn-plus-kfc:hover { background: #600000; transform: scale(1.1); }

        .btn-detail-kfc { background: #f8f9fa; color: #800000; border: 1px solid #800000; font-size: 12px; font-weight: 700; border-radius: 20px; padding: 6px 15px; transition: 0.2s; }
        .btn-detail-kfc:hover { background: #800000; color: white; }

        .kfc-footer { background-color: #11141a; color: #ffffff; padding: 40px 0 20px 0; margin-top: 60px; }

        /* Efek Makanan Terbang */
        .flying-item {
            position: fixed;
            z-index: 9999;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: all 0.7s cubic-bezier(0.25, 1, 0.5, 1);
            pointer-events: none;
        }
        .hover-white:hover {
    color: #ffffff !important;
    transition: color 0.2s ease-in-out;
    }

        /* Animasi Guncang saat Keranjang Menerima Makanan */
        @keyframes shakeCart {
            0% { transform: scale(1); }
            50% { transform: scale(1.2) rotate(-5deg); }
            100% { transform: scale(1); }
        }
        .cart-shake {
            animation: shakeCart 0.4s ease-in-out;
        }
    </style>
</head>
<body>

   <!-- NAVBAR FIX (PASTIKAN DIGANTI DARI <nav> SAMPAI </nav>) -->
    <nav class="navbar navbar-expand-lg kfc-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand navbar-brand-text" href="#">BOBY<span class="brand-sub">RESTO MEDAN</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link nav-link-kfc" href="#">Menu</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-kfc" href="#">Promo</a></li>
                    <!-- Ubah kesini: Kita pakai onclick window.location agar dipaksa pindah halaman oleh browser -->
                    <li class="nav-item">
                        <a class="nav-link nav-link-kfc" href="/login" onclick="window.location.href='/login'; return true;" style="cursor: pointer;">Admin Login</a>
                    </li>
                </ul>
                <button class="btn btn-cart-kfc" data-bs-toggle="modal" data-bs-target="#cartModal">
                    <i class="fa-solid fa-cart-shopping me-2"></i> Keranjang
                    <span id="cart-count" class="badge bg-warning text-dark rounded-circle position-absolute top-0 start-100 translate-middle">0</span>
                </button>
            </div>
        </div>
    </nav>

    <div class="hero-banner">
        <div class="container ps-5">
            <span class="badge bg-warning text-dark fw-bold mb-2 px-3 py-1">ORDER NOW & PAY WITH QRIS</span>
            <h1 class="display-5 fw-black text-uppercase" style="font-weight:900;">JAGONYA RASA MEDAN ASLI</h1>
            <p class="lead small opacity-75">Sistem Pemesanan Online Praktis Terintegrasi Pembayaran Digital Cepat.</p>
        </div>
    </div>

    <div class="kfc-stripes"><div class="stripe"></div><div class="stripe"></div><div class="stripe"></div></div>

    <div class="container mt-4">
        <h3 class="fw-bold text-uppercase mb-4 text-dark" style="letter-spacing:-0.5px;">PILIH MENU FAVORITMU</h3>

        <div class="row g-4">
            @forelse($menus as $row)
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; background: #fff;">
                    <div style="height: 180px; width: 100%; background-color:#eee; position: relative;">
                        @if($row->gambar)
                            <img src="{{ asset('storage/' . $row->gambar) }}" class="w-100 h-100 menu-img" style="object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted small data-no-image">No Image</div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <div>
                            <span class="badge bg-light text-secondary border mb-1" style="font-size:10px;">{{ $row->kategori }}</span>
                            <h6 class="fw-bold text-dark mb-1">{{ $row->nama_menu }}</h6>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <span class="fw-bold text-dark">Rp {{ number_format($row->harga, 0, ',', '.') }}</span>
                            <div class="d-flex gap-2 align-items-center">
                                <button class="btn btn-detail-kfc" onclick="showDetail('{{ $row->nama_menu }}', '{{ $row->kategori }}', '{{ $row->harga }}', '{{ $row->deskripsi ?? 'Tidak ada deskripsi untuk menu spesial ini.' }}', '{{ $row->gambar ? asset('storage/' . $row->gambar) : '' }}')">Detail</button>
                                <button class="btn-plus-kfc" onclick="addToCart('{{ $row->nama_menu }}', {{ $row->harga }}, this)">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">Menu makanan belum tersedia di database. silakan login admin untuk mengisi.</div>
            @endforelse
        </div>
    </div>

    <div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-basket-shopping text-danger me-2"></i>Pesanan Anda</h5>
                    <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ul id="cart-list" class="list-group list-group-flush mb-3"></ul>
                    <div class="d-flex justify-content-between fw-bold border-top pt-3 fs-5">
                        <span>Total Bayar:</span>
                        <span id="cart-total" class="text-danger">Rp 0</span>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <form action="{{ route('customer.checkout') }}" method="POST" class="w-100">
                        @csrf
                        <input type="hidden" name="total_bayar" id="form-total-bayar" value="0">
                        <button type="submit" id="btn-checkout" class="btn w-100 fw-bold py-2 text-white" style="background:#800000; border-radius:8px;" disabled>LANJUTKAN KE PEMBAYARAN</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                <div class="position-relative" style="height: 250px; background-color: #eee;">
                    <img id="modal-detail-img" src="" class="w-100 h-100" style="object-fit: cover; display: none;">
                    <div id="modal-detail-noimg" class="d-flex align-items-center justify-content-center h-100 text-muted" style="display: none;">No Image Available</div>
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white p-2 rounded-circle shadow-sm" data-bs-dismiss="modal" aria-label="Close" style="font-size: 12px;"></button>
                </div>
                <div class="modal-body p-4">
                    <span id="modal-detail-kategori" class="badge bg-light text-secondary border mb-2"></span>
                    <h4 id="modal-detail-nama" class="fw-bold text-dark mb-2"></h4>
                    <h5 id="modal-detail-harga" class="fw-bold text-danger mb-3"></h5>
                    <hr>
                    <p class="text-muted small fw-bold mb-1">Deskripsi Hidangan:</p>
                    <p id="modal-detail-deskripsi" class="text-secondary" style="font-size: 14px; line-height: 1.6;"></p>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 14px;">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER ULTRA PREMIUM SESUAI IMAGE -->
    <footer class="kfc-footer text-white" style="background-color: #11141a; font-family: 'Helvetica Neue', Arial, sans-serif;">
        <div class="container py-5">
            <div class="row g-4 text-start">
                <!-- Kolom 1: Profil Perusahaan / Kampus -->
                <div class="col-12 col-md-4">
                    <h5 class="fw-bold mb-3 text-uppercase" style="color: #ff0000; font-size: 18px; letter-spacing: 0.5px;">PT FAST FOOD UNPAM TBK</h5>
                    <p class="text-secondary small mb-2" style="line-height: 1.6;">
                        Jl. Viktor Kampus Universitas Pamulang,<br>
                        South Tangerang, Banten, Indonesia.
                    </p>
                    <p class="text-secondary small mb-1">
                        <strong class="text-muted">NIM:</strong> 241011750202
                    </p>
                    <p class="text-secondary small">
                        <strong class="text-muted">Email:</strong> info@unpam.ac.id
                    </p>
                </div>

                <!-- Kolom 2: Layanan -->
                <div class="col-6 col-md-2 offset-md-1">
                    <h6 class="fw-bold text-white text-uppercase mb-3" style="font-size: 14px; letter-spacing: 1px;">LAYANAN</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small hover-white">Delivery Order</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small hover-white">Dine In</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small hover-white">Take Away</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Informasi -->
                <div class="col-6 col-md-2">
                    <h6 class="fw-bold text-white text-uppercase mb-3" style="font-size: 14px; letter-spacing: 1px;">INFO</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small hover-white">Terms & Conditions</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small hover-white">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none small hover-white">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Unduh Aplikasi (Badge Store) -->
                <div class="col-12 col-md-3 text-md-end">
                    <h6 class="fw-bold text-white text-uppercase mb-3" style="font-size: 14px; letter-spacing: 1px;">UNDUH APLIKASI</h6>
                    <div class="d-flex gap-2 justify-content-md-end">
                        <!-- Badge Google Play -->
                        <a href="#" class="btn btn-sm btn-secondary d-flex align-items-center justify-content-center px-3 py-2 border-0" style="background-color: #495057; border-radius: 6px; font-size: 12px; font-weight: bold; min-width: 110px;">
                            <i class="fa-brands fa-google-play me-2"></i> Google Play
                        </a>
                        <!-- Badge App Store -->
                        <a href="#" class="btn btn-sm btn-secondary d-flex align-items-center justify-content-center px-3 py-2 border-0" style="background-color: #495057; border-radius: 6px; font-size: 12px; font-weight: bold; min-width: 110px;">
                            <i class="fa-brands fa-apple me-2"></i> App Store
                        </a>
                    </div>
                </div>
            </div>

            <!-- Batas Hak Cipta Bawah -->
            <hr class="mt-5" style="border-color: rgba(255,255,255,0.1);">
            <div class="row pt-2">
                <div class="col-12 text-center">
                    <small class="text-muted" style="font-size: 11px;">© 2026 BOBY RESTO MEDAN | SISTEM INFORMASI UNIVERSITAS PAMULANG</small>
                </div>
            </div>
        </div>
    </footer>

    <script>
        let cart = [];
        let totalBayar = 0;

        function addToCart(nama, harga, buttonElement) {
            animateFly(buttonElement);
            cart.push({nama: nama, harga: harga});

            setTimeout(() => {
                updateCartUI();
                let cartBtn = document.querySelector('.btn-cart-kfc');
                cartBtn.classList.add('cart-shake');
                setTimeout(() => cartBtn.classList.remove('cart-shake'), 400);
            }, 550);
        }

        function animateFly(button) {
            let card = button.closest('.card');
            let imgToFly = card.querySelector('.menu-img');
            let cartBtn = document.querySelector('.btn-cart-kfc');

            let createCloneAndFly = (src, isFallback = false) => {
                let clone;
                if (!isFallback) {
                    clone = imgToFly.cloneNode(true);
                } else {
                    clone = document.createElement('div');
                    clone.style.backgroundColor = '#800000';
                    clone.style.borderRadius = '50%';
                }

                clone.classList.add('flying-item');
                document.body.appendChild(clone);

                let startCoords = isFallback ? button.getBoundingClientRect() : imgToFly.getBoundingClientRect();
                let cartCoords = cartBtn.getBoundingClientRect();

                clone.style.left = startCoords.left + 'px';
                clone.style.top = startCoords.top + 'px';
                clone.style.width = startCoords.width + 'px';
                clone.style.height = startCoords.height + 'px';

                requestAnimationFrame(() => {
                    clone.style.left = (cartCoords.left + 15) + 'px';
                    clone.style.top = (cartCoords.top + 10) + 'px';
                    clone.style.width = '20px';
                    clone.style.height = '20px';
                    clone.style.opacity = '0.2';
                });

                setTimeout(() => { clone.remove(); }, 700);
            };

            if (imgToFly) {
                createCloneAndFly(imgToFly.src, false);
            } else {
                createCloneAndFly(null, true);
            }
        }

        function updateCartUI() {
            document.getElementById('cart-count').innerText = cart.length;
            let list = document.getElementById('cart-list');
            list.innerHTML = "";
            totalBayar = 0;

            cart.forEach((item) => {
                totalBayar += item.harga;
                let li = document.createElement('li');
                li.className = "list-group-item d-flex justify-content-between align-items-center small py-2 px-0";
                li.innerHTML = `<span>${item.nama}</span><span class="fw-bold">Rp ${item.harga.toLocaleString('id-ID')}</span>`;
                list.appendChild(li);
            });

            document.getElementById('cart-total').innerText = "Rp " + totalBayar.toLocaleString('id-ID');
            document.getElementById('form-total-bayar').value = totalBayar;
            document.getElementById('btn-checkout').disabled = cart.length === 0;
        }

        function showDetail(nama, kategori, harga, deskripsi, gambarUrl) {
            document.getElementById('modal-detail-nama').innerText = nama;
            document.getElementById('modal-detail-kategori').innerText = kategori;
            document.getElementById('modal-detail-harga').innerText = "Rp " + parseInt(harga).toLocaleString('id-ID');
            document.getElementById('modal-detail-deskripsi').innerText = deskripsi;

            let imgElement = document.getElementById('modal-detail-img');
            let noImgElement = document.getElementById('modal-detail-noimg');

            if (gambarUrl) {
                imgElement.src = gambarUrl;
                imgElement.style.display = 'block';
                noImgElement.style.display = 'none';
            } else {
                imgElement.style.display = 'none';
                noImgElement.style.display = 'flex';
            }

            let myModal = new bootstrap.Modal(document.getElementById('detailModal'));
            myModal.show();
        }
    </script>
    <script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
