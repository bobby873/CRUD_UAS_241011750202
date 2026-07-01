<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - BOBY RESTO MEDAN</title>
    <link href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f5f8; font-family: 'Segoe UI', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .qris-card { background: #fff; border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 420px; overflow: hidden; }
        .qris-header { background: #800000; color: white; text-align: center; padding: 25px; }
        .qris-logo-box { background: white; padding: 6px 15px; border-radius: 6px; display: inline-block; font-weight: 900; font-size: 20px; color: #000; letter-spacing: 1px; }
    </style>
</head>
<body>

<div class="qris-card mx-3">
    <div class="qris-header">
        <div class="qris-logo-box mb-2">QRIS</div>
        <h5 class="m-0 fw-bold">BOBY RESTO MEDAN</h5>
        <small class="text-white-50">Sistem Informasi Rekayasa Web UNPAM</small>
    </div>

    <div class="card-body p-4 text-center">
        <p class="text-muted small mb-1">Total Tagihan Anda</p>
        <h2 class="fw-extrabold text-dark mb-4">Rp {{ number_format($total, 0, ',', '.') }}</h2>

        <div class="bg-light p-3 rounded-3 d-inline-block border mb-3 shadow-inner">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=https://boby-resto-medan/pay?total={{ $total }}" alt="QRIS Code" class="img-fluid" style="width: 220px; height:220px;">
        </div>

        <div class="alert alert-warning py-2 small border-0 text-center mb-4" style="font-size:12px;">
            <i class="fa-solid fa-circle-info me-1"></i> Silakan scan QRIS di atas melalui E-Wallet atau Mobile Banking Anda untuk menyelesaikan simulasi pembayaran.
        </div>

        <a href="{{ route('customer.home') }}" class="btn btn-dark w-100 fw-bold py-2 shadow-sm" style="border-radius: 8px;">SELESAI & KEMBALI</a>
    </div>
</div>

</body>
</html>
