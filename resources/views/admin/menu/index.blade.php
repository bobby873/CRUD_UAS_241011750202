@extends('admin.layouts.app')

@section('title', 'Katalog Menu Restoran')

@section('content')

<!-- SUB NAVBAR PROMOTION KATEGORI (image_73afd7.jpg) -->
<div class="bg-white py-2 shadow-sm border-bottom">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="d-flex gap-4 scroll-x py-1" style="overflow-x: auto; white-space: nowrap;">
            <span class="fw-bold text-uppercase border-bottom border-danger border-3 pb-2 text-dark" style="cursor:pointer; font-size:14px;">PROMOTION</span>
            <span class="fw-bold text-uppercase text-muted" style="cursor:pointer; font-size:14px;">CHICKEN</span>
            <span class="fw-bold text-uppercase text-muted" style="cursor:pointer; font-size:14px;">BOX</span>
            <span class="fw-bold text-uppercase text-muted" style="cursor:pointer; font-size:14px;">SHARING</span>
        </div>
        <div class="d-flex gap-2">
            <!-- TOMBOL CETAK PDF (Ditambahkan Sesuai Request Admin) -->
            <a href="{{ route('menu.cetak') }}" class="btn btn-sm btn-danger fw-bold px-3 py-2" style="border-radius: 4px; background-color: #800000; border: none;">
                <i class="fa-solid fa-file-pdf me-1"></i> CETAK PDF
            </a>
            <!-- TOMBOL TAMBAH DATA -->
            <a href="{{ route('menu.create') }}" class="btn btn-sm btn-dark fw-bold px-3 py-2" style="border-radius: 4px;">+ ADD DATA BARU</a>
        </div>
    </div>
</div>

<div class="container mt-4">
    <h3 class="fw-black text-uppercase mb-4 mt-2 text-dark" style="font-weight: 800; letter-spacing: -0.5px;">PROMOTION</h3>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm small py-2 fw-semibold mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- GRID KATALOG MENU KFC STYLE (image_73afd7.jpg) -->
    <div class="row g-4">
        @forelse($menus as $row)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm position-relative" style="border-radius: 12px; overflow: hidden; background: #ffffff;">

                <!-- Gambar Menu -->
                <div style="height: 200px; width: 100%; overflow: hidden; background-color: #f1f1f1;">
                    @if($row->gambar)
                        <img src="{{ asset('storage/' . $row->gambar) }}" alt="Img" class="w-100 h-100" style="object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted small">No Image</div>
                    @endif
                </div>

                <!-- Detail Isian Card -->
                <div class="card-body d-flex flex-column justify-content-between p-3">
                    <div>
                        <span class="badge bg-light text-secondary border mb-2" style="font-size: 10px;">{{ $row->kategori }}</span>
                        <h5 class="card-title fw-bold text-dark mb-1" style="font-size: 17px;">{{ $row->nama_menu }}</h5>
                        <p class="text-muted small mb-3">{{ $row->deskripsi ?? 'Pilihan menu terbaik kualitas terjamin sistem informasi rekayasa web.' }}</p>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <div>
                            <span class="text-muted text-decoration-line-through d-block" style="font-size: 11px;">Rp {{ number_format($row->harga * 1.2, 0, ',', '.') }}</span>
                            <span class="fw-bold text-dark fs-5">Rp {{ number_format($row->harga, 0, ',', '.') }}</span>
                        </div>

                        <!-- Lingkaran Tombol Plus Merah Maroon Khas KFC -->
                        <div class="d-flex gap-2">
                            <a href="{{ route('menu.edit', $row->id) }}" class="btn btn-sm btn-outline-success px-2 py-1" style="font-size: 11px; font-weight:700;">EDIT</a>
                            <form action="{{ route('menu.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?');" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11px; font-weight:700;">DEL</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card p-5 text-center text-muted border-0 shadow-sm">
                Belum ada item produk menu terdaftar. Silakan klik "+ ADD DATA BARU" di atas.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
