<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // 1. Menampilkan halaman daftar kategori
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // 2. Menampilkan form tambah kategori saat tombol biru diklik
    public function create()
    {
        return view('categories.create');
    }

    // 3. Menyimpan kategori baru dari website langsung ke database
    public function store(Request $request)
    {
        // Validasi agar inputan tidak boleh kosong
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ]);

        // Menyimpan data ke tabel categories
        Category::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        // Setelah sukses, kembalikan ke halaman daftar kategori
        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}