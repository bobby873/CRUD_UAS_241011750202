<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // 1. READ: Menampilkan semua data menu di dashboard admin
    public function index()
    {
        $menus = Menu::all();
        return view('admin.menu.index', compact('menus'));
    }

    // 2. CREATE: Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menu.create');
    }

    // 3. STORE: Menyimpan data menu baru ke database beserta upload gambar
    public function store(Request $request)
    {
        // Validasi input ketat sesuai permintaan dosen
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori'  => 'required|string',
            'harga'     => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Maksimal 2MB
        ], [
            'nama_menu.required' => 'Nama menu tidak boleh kosong, Bob!',
            'kategori.required'  => 'Pilih kategori menunya dulu!',
            'harga.required'     => 'Harga wajib diisi!',
            'harga.integer'      => 'Harga harus berupa angka ya!',
            'gambar.image'       => 'File yang diupload harus berupa gambar/foto!',
        ]);

        $data = $request->all();

        // Logika upload gambar jika ada file yang diunggah
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('menu_images', 'public');
            $data['gambar'] = $path;
        }

        Menu::create($data);

        return redirect()->route('menu.index')->with('success', 'Menu baru berhasil ditambahkan, Bob!');
    }

    // 4. EDIT: Menampilkan form edit data menu berdasarkan ID
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menu.edit', compact('menu'));
    }

    // 5. UPDATE: Memperbarui data menu di database
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori'  => 'required|string',
            'harga'     => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        // Jika ada upload gambar baru, hapus gambar lama agar hemat storage
        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $path = $request->file('gambar')->store('menu_images', 'public');
            $data['gambar'] = $path;
        }

        $menu->update($data);

        return redirect()->route('menu.index')->with('success', 'Data menu berhasil diperbarui!');
    }

    // 6. DESTROY: Menghapus data menu dari database
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // Hapus file gambarnya dari folder public storage jika ada
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus!');
    }
    // FUNGSI UNTUK MENAMPILKAN HALAMAN KATALOG PEMBELI / CUSTOMER
     public function customerIndex()
   {
    // Mengambil semua data menu dari database
    $menus = \App\Models\Menu::all();

    // Melempar data ke folder views/customer/index.blade.php
    return view('customer.index', compact('menus'));
    }
    public function cetakPdf()
    {
    // Ambil semua data menu restoran dari database
    $menus = \App\Models\Menu::all();

    // Load view khusus yang akan di-convert jadi PDF, sekalian lempar data $menus
    $pdf = Pdf::loadView('admin.menu.pdf', compact('menus'));

    // Download otomatis file PDF-nya dengan nama laporan-menu-boby-resto.pdf
    return $pdf->download('laporan-menu-boby-resto.pdf');
    }
}
