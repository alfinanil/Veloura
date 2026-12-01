<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * WEEK 12 - Pengelolaan file gambar produk.
 *
 * Database hanya menyimpan path (products/abc123.jpg); file fisiknya ada di
 * storage/app/public/products. Karena itu, saat produk dihapus atau gambarnya
 * diganti, file lama juga harus dihapus supaya storage tidak penuh file yatim.
 */
final class ProductImage
{
    public const DIRECTORY = 'products';
    public const DISK      = 'public';

    /**
     * Hapus file hasil upload. Gambar bawaan seeder (public/images/...) dan path
     * di luar folder products/ sengaja tidak pernah disentuh.
     */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, self::DIRECTORY . '/')) {
            return;
        }

        Storage::disk(self::DISK)->delete($path);
    }
}
