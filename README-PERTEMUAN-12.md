# Implementasi API - SouvenirParmad

Implementasi praktikum Pertemuan 12: Third Party API dan REST API dengan Laravel Eloquent.

## Fitur yang ditambahkan

1. REST API produk: `GET /api/products`, `GET /api/products/{id}`, `POST /api/products`, `PUT /api/products/{id}`, `DELETE /api/products/{id}`.
2. Format response JSON menggunakan `ProductResource` dan validasi request Laravel.
3. API wilayah Indonesia Emsifa untuk pilihan provinsi dan kabupaten/kota pada halaman `/integrasi-api`.
4. API cuaca Open-Meteo untuk banner cuaca Jakarta pada halaman Beranda.
5. Penanganan kegagalan API pihak ketiga dan validasi JSON.

## Cara menjalankan di Windows (XAMPP)

1. Ekstrak folder proyek dan buka folder `SouvenirParmad-main` di VS Code.
2. Pastikan PHP sesuai kebutuhan proyek (composer.json meminta PHP 8.3 atau lebih baru) dan Composer tersedia.
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database MySQL di `.env`.
5. Jalankan `php artisan key:generate`.
6. Buat database, misalnya `souvenirparmad`, melalui phpMyAdmin.
7. Jalankan `php artisan migrate --seed`.
8. Jalankan `php artisan serve`.
9. Buka `http://127.0.0.1:8000`.
10. Halaman integrasi pihak ketiga: `http://127.0.0.1:8000/integrasi-api`.

> Jangan unggah file `.env`, password database, atau API key ke GitHub. File `.env` sudah diabaikan oleh `.gitignore`.

## Pengujian REST API dengan Postman

Import `postman/SouvenirParmad-API.postman_collection.json` ke Postman. Pastikan server Laravel aktif. Jalankan request GET daftar, GET detail, POST, PUT, dan DELETE. Header wajib: `Accept: application/json`; untuk POST/PUT tambahkan `Content-Type: application/json` dan pilih Body > raw > JSON.

| Method | Endpoint | Hasil sukses |
|---|---|---|
| GET | `/api/products` | 200 |
| GET | `/api/products/{id}` | 200 |
| POST | `/api/products` | 201 |
| PUT | `/api/products/{id}` | 200 |
| DELETE | `/api/products/{id}` | 204 |

Validasi gagal akan mengembalikan 422, sedangkan ID produk yang tidak ditemukan mengembalikan 404.

## Bukti screenshot yang perlu dilampirkan

Ambil screenshot langsung dari komputer setelah aplikasi berhasil dijalankan. Simpan di folder `screenshots/` sebelum mengunggah repo.

1. `01-beranda-cuaca.png` - halaman Beranda yang menampilkan banner cuaca Jakarta.
2. `02-integrasi-wilayah.png` - halaman `/integrasi-api` dengan daftar provinsi dan kabupaten/kota terpilih.
3. `03-api-get-products.png` - Postman GET `/api/products`, tampilkan status 200 dan JSON.
4. `04-api-get-detail.png` - Postman GET `/api/products/{id}`, status 200.
5. `05-api-post.png` - Postman POST, status 201 dan data produk baru.
6. `06-api-put.png` - Postman PUT, status 200 dan data berubah.
7. `07-api-delete.png` - Postman DELETE, status 204.
8. `08-source-code.png` - VS Code menampilkan `routes/api.php` dan `ProductApiController.php`.
9. `09-source-resource.png` - VS Code menampilkan `ProductResource.php` dan model `Product.php`.

## Pengumpulan

Unggah seluruh source code (tanpa `.env`, `vendor`, dan `node_modules`) ke repository GitHub. Sertakan `README-PERTEMUAN-12.md`, Postman collection, serta screenshot bukti implementasi. Cantumkan URL repository GitHub pada kolom pengumpulan tugas.
