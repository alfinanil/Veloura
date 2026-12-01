# Veloura - Week 12: File Storage & File Upload dengan Laravel

Lanjutan Week 11. Setiap produk Veloura sekarang punya **gambar hasil upload**: file dikirim lewat form,
divalidasi, disimpan di storage, path-nya dicatat di database, lalu ditampilkan kembali di halaman produk.

```
USER -> Form (multipart) -> Route -> Controller -> Validation -> Storage (file fisik)
     -> Model (path) -> Database -> View (tampilkan gambar via /storage/...)
```
Pemetaan dari materi: *Program PresidentKu* -> **Product Veloura** (folder `programs` -> `products`).
JWT dari Week 11 tetap berjalan; halaman web `/products` tidak dilindungi JWT (sama seperti Week 11).

## Cara menjalankan
1. Letakkan folder `week12-laravel` ini di `D:\INFORMATIC\laragon\www\veloura\` (sejajar dengan `week9`-`week11`).
2. Laragon -> **Start All** (MySQL harus hidup).
3. Laragon Terminal (disarankan **Run as administrator**, supaya symbolic link bisa dibuat):
   ```bat
   cd D:\INFORMATIC\laragon\www\veloura\week12-laravel
   setup.bat
   php artisan serve
   ```
4. Web: http://127.0.0.1:8000/products  |  API: http://127.0.0.1:8000/api

`setup.bat` memakai kerangka Laravel dari `week11-laravel` (atau week10 / week9) tanpa download, membuat `.env`,
menjalankan `migrate --seed`, lalu `php artisan storage:link`.

**Akun uji API:** `admin@veloura.test` / `password123`

> Jika gambar hasil upload tersimpan tetapi **tidak tampil**, hampir pasti `public/storage` belum ada.
> Buka terminal sebagai Administrator, lalu jalankan `php artisan storage:link`.

## Isi Week 12
| Tugas | Di mana |
|---|---|
| Task 01 - Add Image Field | `database/migrations/2026_12_01_000003_add_image_to_products_table.php`, `'image'` di `$fillable` pada `app/Models/Product.php` |
| Task 02 - Build File Upload | `resources/views/products/_form.blade.php` (input `image`, `enctype="multipart/form-data"` di `create`/`edit`), `$request->file('image')->store('products', 'public')` di `ProductController` |
| Task 03 - File Validation | `app/Support/ProductRules.php` -> `required\|image\|max:2048` + pesan error Bahasa Indonesia |
| Task 04 - Display Image | `Product::getImageUrlAttribute()` (`asset('storage/' . $product->image)`), dipakai di `products/index.blade.php` |
| Jawaban review | `docs/REVIEW.md` |
| Uji API (Postman) | `docs/Veloura-Week12.postman_collection.json` |

### Catatan penting
- **Kolom `image` sudah ada** sejak Week 9. Migration Week 12 memakai `Schema::hasColumn()` sehingga aman dijalankan di database lama
  (tidak error) maupun database baru (menambahkan kolom bila belum ada).
- **Dua jenis path** di kolom `image`:
  `images/skincare.jpg` = gambar bawaan seeder (file di `public/images`), `products/xxxx.jpg` = hasil upload (file di `storage/app/public/products`).
  Accessor `image_url` menangani keduanya, jadi **8 produk lama tetap tampil** dan CRUD lama tetap berjalan.
- **Tambah produk**: gambar **wajib**. **Edit produk**: gambar **opsional** (kosong = gambar lama dipertahankan; ada file baru = file lama dihapus dari storage).
- **Hapus produk** ikut menghapus file gambarnya. Gambar bawaan seeder tidak pernah ikut terhapus.
- File upload di `storage/app/public/` tidak ikut di-commit (di-ignore oleh Laravel), begitu juga symlink `public/storage`.

## Lokasi file
| Apa | Nilai |
|---|---|
| File fisik | `storage/app/public/products/abc123.jpg` |
| Nilai di database (kolom `image`) | `products/abc123.jpg` |
| URL di browser | `http://127.0.0.1:8000/storage/products/abc123.jpg` |

## Uji manual (skenario validasi dari slide)
Buka http://127.0.0.1:8000/products/create, isi data lain dengan benar, lalu coba:

| Skenario | Hasil yang diharapkan |
|---|---|
| Gambar JPG/PNG 1,2 MB | Valid -> tersimpan, kembali ke daftar, gambar tampil |
| Tidak memilih file | Ditolak: "Gambar wajib diunggah..." |
| File PDF | Ditolak: "File harus berupa gambar..." |
| Gambar 3 MB | Ditolak: "Ukuran gambar terlalu besar. Maksimal 2 MB (2048 KB)." |
| Edit produk tanpa pilih file | Berhasil, gambar lama tetap |
| Edit produk dengan file baru | Berhasil, gambar berganti, file lama terhapus dari `storage/app/public/products` |
| Hapus produk hasil upload | Baris hilang, file di `storage/app/public/products` ikut terhapus |

> Untuk skenario 3 MB, `upload_max_filesize` dan `post_max_size` di `php.ini` harus lebih besar dari 3 MB.
> (Jika file melebihi batas PHP, Laravel menampilkan pesan "Gambar gagal diunggah...".)

## Uji API (Postman)
Import `docs/Veloura-Week12.postman_collection.json`. Request 01 login otomatis menyimpan token.
Request yang memakai file (03-05, 07) punya field `image` bertipe **File**: **klik "Select Files" dulu** lalu Send
(Postman tidak bisa menyimpan path file di dalam collection). Karena itu jalankan satu per satu, bukan Run collection sekaligus.

Penting untuk upload lewat API:
- Pakai **Body -> form-data** (bukan raw JSON), field `image` bertipe File.
- PHP tidak membaca `multipart/form-data` pada method PUT. Untuk mengganti gambar, kirim **POST** `/api/products/{id}` dengan field tambahan `_method` = `PUT`.

| # | Request | Status |
|---|---|---|
| 01 | Login | 200 |
| 02 | POST /products tanpa image | 422 |
| 03 | POST /products dengan image (JPG/PNG < 2 MB) | 201 |
| 04 | POST /products file PDF | 422 |
| 05 | POST /products gambar > 2 MB | 422 |
| 06 | GET /products/{id} (ada `image_url`) | 200 |
| 07 | POST /products/{id} + `_method=PUT` + image baru | 200 |
| 08 | DELETE /products/{id} | 200 |
| 09 | POST /products tanpa token | 401 |

## Checklist Sprint 10
- [ ] Migration image tersedia
- [ ] Form menerima input file
- [ ] File divalidasi
- [ ] File tersimpan di storage
- [ ] Path tersimpan di database
- [ ] Image tampil di halaman
- [ ] CRUD lama tetap berjalan
- [ ] Commit dan push dilakukan

## Commit & Push
Dari root repo (`veloura`). `.gitignore` sudah mengecualikan `vendor/`, `.env`, dan `public/storage`.
```bat
cd D:\INFORMATIC\laragon\www\veloura
git add week12-laravel
git commit -m "Week 12: file upload dan file storage untuk gambar produk"
git push origin main
```
