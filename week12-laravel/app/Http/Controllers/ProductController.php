<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\ProductImage;
use App\Support\ProductRules;
use Illuminate\Http\Request;

/**
 * WEEK 12 - FILE UPLOAD & FILE STORAGE (Task 01-04)
 *
 * Alur: USER -> Form (multipart) -> Route -> Controller -> Validation
 *       -> Storage (file fisik) -> Model (path) -> Database -> View (tampilkan gambar)
 *
 * File fisik   : storage/app/public/products/abc123.jpg
 * Di database  : products/abc123.jpg   (kolom image = path, bukan isi gambar)
 * URL publik   : /storage/products/abc123.jpg   (lewat symlink public/storage)
 */
class ProductController extends Controller
{
    // READ - tampilkan semua produk
    public function index()
    {
        $products = Product::with('category')->orderBy('id')->get();

        return view('products.index', compact('products'));
    }

    // FORM - tambah produk
    public function create()
    {
        return view('products.create', [
            'product'    => new Product(['discount' => 0, 'stock' => 0]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // CREATE - terima Request, validasi (termasuk file), simpan file, simpan path
    public function store(Request $request)
    {
        // TASK 03: file ditolak (kembali ke form + pesan error) jika tidak sesuai aturan.
        // Validasi dijalankan SEBELUM file disimpan.
        $data = $request->validate(
            ProductRules::rules(imageRequired: true),
            ProductRules::messages(),
            ProductRules::attributes()
        );

        // TASK 02: ambil file dari request, simpan ke storage/app/public/products,
        // store() mengembalikan path relatif, mis. "products/abc123.jpg"
        $path = $request->file('image')->store('products', 'public');

        // Path (bukan file) yang dicatat di database
        $data['image'] = $path;

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // FORM EDIT - tampilkan data lama
    public function edit($id)
    {
        return view('products.edit', [
            'product'    => Product::findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // UPDATE - gambar opsional: tidak ada file baru = gambar lama dipertahankan
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate(
            ProductRules::rules(imageRequired: false),
            ProductRules::messages(),
            ProductRules::attributes()
        );

        $oldPath = $product->image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);   // jangan menimpa path lama dengan kosong
        }

        $product->update($data);

        // File lama dihapus SETELAH update berhasil, dan hanya jika memang diganti
        if ($request->hasFile('image')) {
            ProductImage::delete($oldPath);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE - hapus produk beserta file gambarnya di storage
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $path    = $product->image;

        $product->delete();
        ProductImage::delete($path);

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
