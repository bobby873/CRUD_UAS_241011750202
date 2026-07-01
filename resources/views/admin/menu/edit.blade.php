<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Restoran UAS</title>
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
                        <h2 class="fw-bold m-0">Edit Data Menu</h2>
                        <p class="text-muted small m-0">Perbarui informasi menu: {{ $menu->nama_menu }}</p>
                    </div>
                </div>

                <div class="card shadow-sm border-0 p-4">
                    <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_menu" class="form-label small fw-bold">Nama Menu Makanan / Minuman</label>
                            <input type="text" name="nama_menu" id="nama_menu" class="form-control @error('nama_menu') is-invalid @enderror" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                            @error('nama_menu')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label small fw-bold">Kategori</label>
                                <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                    <option value="Makanan" {{ old('kategori', $menu->kategori) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="Minuman" {{ old('kategori', $menu->kategori) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                    <option value="Cemilan" {{ old('kategori', $menu->kategori) == 'Cemilan' ? 'selected' : '' }}>Cemilan</option>
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label small fw-bold">Harga (Rupiah)</label>
                                <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $menu->harga) }}" required>
                                @error('harga')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label small fw-bold">Deskripsi Menu (Opsional)</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="form-label small fw-bold d-block">Foto / Gambar Menu</label>

                            @if($menu->gambar)
                                <div class="mb-2">
                                    <small class="text-muted d-block mb-1">Foto saat ini:</small>
                                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="Foto Menu" class="img-thumbnail" style="width: 120px; height: 90px; object-fit: cover;">
                                </div>
                            @endif

                            <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror">
                            <div class="form-text small text-muted">Kosongkan jika tidak ingin mengubah gambar menu.</div>
                            @error('gambar')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('menu.index') }}" class="btn btn-light fw-bold px-4">Batal</a>
                            <button type="submit" class="btn btn-warning fw-bold px-4">Update Menu ➔</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
