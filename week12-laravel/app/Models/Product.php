<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    // WEEK 12 - TASK 01: 'image' harus ada di $fillable supaya path-nya bisa disimpan lewat create()/update().
    protected $fillable = [
        'category_id',
        'name',
        'subtitle',
        'description',
        'price',
        'discount',
        'stock',
        'image',
    ];

    // Ikut tampil di JSON API: URL gambar siap pakai.
    protected $appends = ['image_url'];

    // Relasi sederhana: setiap produk milik satu kategori.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Harga setelah diskon, dibulatkan ke ribuan (sama seperti backend Veloura sebelumnya).
    public function getFinalPriceAttribute(): int
    {
        return (int) (round($this->price * (1 - $this->discount / 100) / 1000) * 1000);
    }

    /**
     * WEEK 12 - TASK 04: bentuk URL publik dari path di database.
     *
     *  - Hasil upload   : products/abc123.jpg  -> asset('storage/products/abc123.jpg')
     *                     (file fisik di storage/app/public, diakses lewat symlink public/storage)
     *  - Gambar bawaan  : images/skincare.jpg  -> asset('images/skincare.jpg')
     *                     (data seeder dari minggu sebelumnya, file ada di public/images)
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/' . $this->image);
    }
}
