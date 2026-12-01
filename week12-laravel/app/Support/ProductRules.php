<?php

namespace App\Support;

/**
 * WEEK 10 - Aturan validasi produk Veloura.
 * WEEK 12 - Ditambah validasi file gambar (required|image|max:2048).
 *
 * Dipakai bersama oleh ProductController (web) dan Api\ProductController (REST API),
 * supaya aturan & pesan error-nya selalu sama.
 */
class ProductRules
{
    /**
     * @param bool $imageRequired true  = tambah produk (gambar wajib diunggah)
     *                            false = ubah produk (gambar boleh kosong = pakai gambar lama)
     */
    public static function rules(bool $imageRequired = true): array
    {
        return [
            'name'        => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'subtitle'    => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'price'       => ['required', 'integer', 'min:0'],
            'discount'    => ['required', 'integer', 'between:0,100'],
            'stock'       => ['required', 'integer', 'min:0'],

            // WEEK 12 - TASK 03: file wajib ada, harus gambar, maksimal 2048 KB (2 MB)
            'image'       => [$imageRequired ? 'required' : 'nullable', 'image', 'max:2048'],
        ];
    }

    public static function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute minimal :min.',
            'max'      => ':attribute maksimal :max karakter.',
            'between'  => ':attribute harus di antara :min dan :max.',
            'exists'   => ':attribute tidak valid.',

            // Pesan khusus file (rule "max" pada file dihitung dalam KB, bukan karakter)
            'image.required' => 'Gambar wajib diunggah. Pilih sebuah file gambar.',
            'image.image'    => 'File harus berupa gambar (JPG, PNG, GIF, atau WEBP), bukan PDF atau dokumen lain.',
            'image.max'      => 'Ukuran gambar terlalu besar. Maksimal 2 MB (2048 KB).',
            'image.uploaded' => 'Gambar gagal diunggah. Ukuran file mungkin melebihi batas upload server.',
        ];
    }

    public static function attributes(): array
    {
        return [
            'name'        => 'Nama produk',
            'category_id' => 'Kategori',
            'subtitle'    => 'Subjudul',
            'description' => 'Deskripsi',
            'price'       => 'Harga',
            'discount'    => 'Diskon',
            'stock'       => 'Stok',
            'image'       => 'Gambar',
        ];
    }
}
