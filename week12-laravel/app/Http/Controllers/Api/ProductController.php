<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ProductImage;
use App\Support\ProductRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * WEEK 10 - TASK 03: RESTful Product API (response JSON + HTTP status code)
 * WEEK 12 - Upload gambar lewat API (multipart/form-data, field "image")
 *
 * GET    /api/products        -> 200  semua produk
 * POST   /api/products        -> 201  buat produk + upload gambar (422 jika tidak valid / gambar salah)
 * GET    /api/products/{id}   -> 200  detail        (404 jika tidak ada)
 * PUT    /api/products/{id}   -> 200  ubah produk   (404 / 422), gambar opsional
 * DELETE /api/products/{id}   -> 200  hapus produk + file gambarnya (404 jika tidak ada)
 *
 * Catatan: PHP tidak membaca multipart/form-data pada method PUT. Untuk mengganti gambar
 * kirim POST /api/products/{id} dengan field tambahan _method=PUT (method spoofing Laravel).
 */
class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Product::with('category')->orderBy('id')->get(),
        ], 200);
    }

    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (! $product) {
            return $this->notFound();
        }

        return response()->json(['data' => $product], 200);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request, imageRequired: true);

        if ($validator->fails()) {
            return $this->invalid($validator);
        }

        $data = $validator->validated();
        $data['image'] = $request->file('image')->store('products', 'public');

        $product = Product::create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $product->load('category'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (! $product) {
            return $this->notFound();
        }

        $validator = $this->validator($request, imageRequired: false);

        if ($validator->fails()) {
            return $this->invalid($validator);
        }

        $data    = $validator->validated();
        $oldPath = $product->image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        $product->update($data);

        if ($request->hasFile('image')) {
            ProductImage::delete($oldPath);
        }

        return response()->json([
            'message' => 'Produk berhasil diperbarui',
            'data'    => $product->fresh()->load('category'),
        ], 200);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (! $product) {
            return $this->notFound();
        }

        $path = $product->image;

        $product->delete();
        ProductImage::delete($path);

        return response()->json(['message' => 'Produk berhasil dihapus'], 200);
    }

    private function validator(Request $request, bool $imageRequired)
    {
        return Validator::make(
            $request->all(),
            ProductRules::rules($imageRequired),
            ProductRules::messages(),
            ProductRules::attributes()
        );
    }

    // HTTP 422 - data tidak memenuhi aturan validasi
    private function invalid($validator)
    {
        return response()->json([
            'message' => $validator->errors()->first(),
            'errors'  => $validator->errors()->toArray(),
        ], 422);
    }

    // HTTP 404 - data tidak ditemukan
    private function notFound()
    {
        return response()->json(['message' => 'Produk tidak ditemukan'], 404);
    }
}
