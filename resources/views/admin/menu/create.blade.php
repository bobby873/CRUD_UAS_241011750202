<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Baru - Restoran UAS</title>
    <link href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            <div class="ms-auto">
                <a href="{{ route('menu.index') }}" class="btn btn-secondary btn-sm fw-bold">Kembali ke Tabel</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold m-0">Tambah Menu Baru</h2>
                        <p class="text-muted small m-0">Masukkan detail informasi menu restoran</p>
                    </div>
                </div>

                <div class="card shadow-sm border-0 p-4">
                    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_menu" class="form-label small fw-bold">Nama Menu Makanan / Minuman</label>
                            <input type="text" name="nama_menu" id="nama_menu" class="form-control @error('nama_menu') is-invalid @enderror" value="{{ old('nama_menu') }}" placeholder="Contoh: Nasi Goreng Spesial">
                            @error('nama_menu')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label small fw-bold">Kategori</label>
                                <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Makanan" {{ old('kategori') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="Minuman" {{ old('kategori') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                    <option value="Cemilan" {{ old('kategori') == 'Cemilan' ? 'selected' : '' }}>Cemilan</option>
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label small fw-bold">Harga (Rupiah)</label>
                                <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" placeholder="Contoh: 25000">
                                @error('harga')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label small fw-bold">Deskripsi Menu (Opsional)</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control" placeholder="Tuliskan deskripsi singkat menu di sini...">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="form-label small fw-bold">Foto / Gambar Menu</label>
                            <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror">
                            <div class="form-text small text-muted">Format: jpeg, png, jpg, webp (Maks. 2MB)</div>
                            @error('gambar')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('menu.index') }}" class="btn btn-light fw-bold px-4">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Menu ➔</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
