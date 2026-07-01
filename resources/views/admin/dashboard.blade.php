@extends('admin.layouts.app')

@section('title', 'Dashboard - KFC Style')

@section('content')

<!-- BANNER BESAR ALA KFC (image_735d5f.jpg) -->
<div class="container-fluid p-0 mb-4 position-relative" style="background: linear-gradient(135deg, #400000 0%, #800000 100%); height: 380px; display: flex; align-items: center; color: white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 ps-4">
                <span class="badge bg-warning text-dark fw-bold mb-2 px-3 py-1 text-uppercase" style="font-size:12px; letter-spacing:1px;">JAGONYA SAMBAL Merah</span>
                <h1 class="display-4 fw-black text-uppercase" style="font-weight: 900; line-height: 1.1;">NYAMBELIN YUK<br><span class="text-warning">SOLUSI SEMUA RASA PEDAS</span></h1>
                <p class="lead small opacity-75 mt-2">Apapun Makanannya Harus di Nyambelinn.</p>
            </div>
        </div>
    </div>
</div>

<!-- TIGA GARIS MERAH KHAS KFC (image_735d9c.png) -->
<div class="kfc-stripes">
    <div class="stripe"></div>
    <div class="stripe"></div>
    <div class="stripe"></div>
</div>

<div class="container">
    <div class="row g-4">
        <!-- DETAIL MAHASISWA CARD -->
        <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 12px; background: white;">
                <h4 class="fw-bold text-dark mb-1">Boby Regielma Ginting</h4>
                <p class="text-muted small">NIM : 241011750202 | Kelas Karyawan (Reguler C)</p>
                <hr>
                <div class="d-flex justify-content-around text-secondary small pt-2">
                    <div>
                        <i class="fa-solid fa-code d-block fs-4 text-danger mb-2"></i>
                        <span>PHP Laravel 10</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-database d-block fs-4 text-danger mb-2"></i>
                        <span>MySQL DB</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-palette d-block fs-4 text-danger mb-2"></i>
                        <span>KFC UI/UX Style</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
