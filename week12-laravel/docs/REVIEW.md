# Review Week 12 - File Storage & File Upload

Draft jawaban, silakan diedit dengan bahasamu sendiri.

**1. Apa itu file upload?**
Proses mengirim file (gambar, PDF, dokumen) dari client/browser ke server melalui HTTP request. Memilih file di browser belum berarti tersimpan;
file baru ada di server setelah request diterima dan proses penyimpanan berhasil.

**2. Apa fungsi file storage?**
Mengelola lokasi dan penyimpanan file fisik. Di Laravel, file disimpan pada *disk* (mis. `public` -> `storage/app/public`), sehingga file terpisah dari kode dan data program.

**3. Bagaimana Laravel menerima file?**
Melalui HTTP request dari form yang memakai `enctype="multipart/form-data"`. File lalu dibaca di controller lewat objek `Request`.

**4. Apa fungsi `file()`?**
`$request->file('image')` mengambil file dari input bernama `image` pada request dan mengembalikannya sebagai objek `UploadedFile` yang bisa divalidasi dan disimpan.

**5. Apa fungsi `store()`?**
Menyimpan file ke disk tertentu dalam folder tertentu dengan nama acak unik, lalu mengembalikan path relatifnya.
Contoh: `$request->file('image')->store('products', 'public')` menghasilkan `products/abc123.jpg`.

**6. Mengapa file harus divalidasi?**
Agar hanya file yang sesuai yang diterima: ada, jenisnya benar, ukurannya wajar. Ini melindungi aplikasi dari file yang tidak sesuai (mis. PDF atau file berbahaya yang menyamar),
mengurangi error, dan menjaga penggunaan storage. Validasi dilakukan **sebelum** file disimpan.

**7. Apa fungsi rule `image`?**
Memastikan file yang dikirim dikenali sebagai gambar (JPG, PNG, GIF, WEBP, dll.). Jika yang dikirim PDF atau dokumen lain, request ditolak.

**8. Apa fungsi `max:2048`?**
Membatasi ukuran file maksimal 2048 KB (2 MB). Untuk file, angka pada `max` dihitung dalam kilobyte, bukan jumlah karakter.

**9. Mengapa file tidak disimpan langsung di database?**
Database cocok untuk data terstruktur (id, nama, harga, deskripsi). Menyimpan isi gambar di tabel membuat database cepat membesar dan lambat dibackup/di-query,
sementara file lebih efisien dikelola oleh filesystem/storage. Jadi database hanya menyimpan metadata dan path, file fisiknya ada di storage.

**10. Apa hubungan path dan storage?**
Path adalah alamat relatif yang menunjukkan lokasi file di dalam storage disk. Contoh: file fisik `storage/app/public/products/abc123.jpg`, nilai di database `products/abc123.jpg`.
Aplikasi memakai path itu untuk menemukan file dan membentuk URL (`asset('storage/' . $path)`). Path bukan file itu sendiri; jika file dihapus, path di database menjadi rujukan yang rusak.

**Pertanyaan pengantar: mengapa foto produk tidak ideal disimpan sebagai data biasa di tabel?**
Foto berukuran besar dan berbentuk binary, bukan data teks/angka seperti kolom lain. Menyimpannya di tabel membuat database membengkak dan lambat,
sulit ditampilkan langsung sebagai URL, dan tidak memanfaatkan kemampuan storage untuk mengelola file. Lebih baik file fisik di storage, database hanya mencatat path.
