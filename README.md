REST API Wilayah — Province, City, dan District

Identitas Mahasiswa

* Nama: Fariell Prataama Saputra
* NIM: 24010110059
* Mata Kuliah: Pemrograman Web Service
* Framework: Laravel
* Database: MariaDB
* Repository: pws-24010110059

Informasi Provinsi Tugas

* NIM: 24010110059
* Nomor provinsi tugas: 22
* Provinsi: Kalimantan Selatan
* Kode wilayah: 63

Deskripsi Proyek

Project ini merupakan implementasi REST API menggunakan Laravel untuk pengelolaan data wilayah administratif Indonesia.

API menyediakan pengelolaan tiga jenis data:

1. Province — data provinsi.
2. City — data kabupaten/kota.
3. District — data kecamatan.

Project ini melanjutkan project Laravel praktikum Pertemuan 9–10. API menggunakan prefix /api, format JSON, Eloquent ORM, Form Request, API Resource, pagination, relasi antarmodel, dan Soft Delete.

Teknologi dan Persyaratan

* PHP 8.3 atau lebih baru
* Laravel
* Composer
* MariaDB
* XAMPP
* Postman

Menjalankan Project

1. Install dependency

composer install

2. Membuat file konfigurasi

Salin .env.example menjadi .env.

Untuk Windows PowerShell:

Copy-Item .env.example .env

3. Generate application key

php artisan key:generate

4. Konfigurasi database

Atur koneksi database pada file .env:

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webservice-laravel
DB_USERNAME=root
DB_PASSWORD=

Pastikan MariaDB aktif dan database webservice-laravel sudah dibuat.

5. Menjalankan migration dan seeder

php artisan migrate:fresh --seed

Perhatian: Perintah migrate:fresh akan menghapus seluruh tabel dan data lama pada database yang dipilih. Gunakan hanya pada database pengembangan atau tugas.

Seeder membuat data provinsi Kalimantan Selatan, empat kota/kabupaten, dan minimal dua kecamatan untuk setiap kota.

DatabaseSeeder menjalankan ProvinceSeeder, CitySeeder, lalu DistrictSeeder secara berurutan.

6. Menjalankan server

php artisan serve

Base URL API:

http://127.0.0.1:8000/api

Format Request

Gunakan header berikut pada Postman:

Accept: application/json
Content-Type: application/json

Endpoint Province

Method	URL	Keterangan
GET	/api/provinces	Daftar provinsi, paginasi 10
GET	/api/provinces/{province}	Detail provinsi
POST	/api/provinces	Tambah provinsi
PUT/PATCH	/api/provinces/{province}	Ubah provinsi
DELETE	/api/provinces/{province}	Soft delete; 409 jika masih punya kota

Endpoint City

Method	URL	Keterangan
GET	/api/cities	Daftar kota, paginasi 10 dan urut kode
GET	/api/provinces/{province}/cities	Daftar kota berdasarkan provinsi
GET	/api/cities/{city}	Detail kota beserta province
POST	/api/cities	Tambah kota
PUT/PATCH	/api/cities/{city}	Ubah kota
DELETE	/api/cities/{city}	Soft delete; 409 jika masih punya kecamatan

Body POST/PUT City

{
  "province_id": 1,
  "code": "63.99",
  "name": "Kota Uji"
}

Ketentuan validasi:

* province_id wajib berupa ID provinsi yang tersedia dan belum dihapus.
* code wajib, berupa string maksimal 10 karakter dan unik.
* name wajib, berupa string maksimal 100 karakter.

Endpoint District

Method	URL	Keterangan
GET	/api/districts	Daftar kecamatan, paginasi 10 dan urut kode
GET	/api/cities/{city}/districts	Daftar kecamatan berdasarkan kota
GET	/api/districts/{district}	Detail kecamatan beserta city
POST	/api/districts	Tambah kecamatan
PUT/PATCH	/api/districts/{district}	Ubah kecamatan
DELETE	/api/districts/{district}	Soft delete

Body POST/PUT District

{
  "city_id": 1,
  "code": "63.71.99",
  "name": "Kecamatan Uji"
}

Ketentuan validasi:

* city_id wajib berupa ID kota yang tersedia dan belum dihapus.
* code wajib, berupa string maksimal 10 karakter dan unik.
* name wajib, berupa string maksimal 100 karakter.

Validasi dan Status HTTP

Status	Keterangan
200	GET dan update berhasil
201	Data berhasil dibuat
204	Soft delete berhasil tanpa response body
404	Data atau endpoint tidak ditemukan
409	Penghapusan ditolak karena masih memiliki data relasi
422	Validasi request gagal

PUT mewajibkan seluruh field, sedangkan PATCH menerima field yang ingin diubah saja.

Penghapusan menggunakan fitur SoftDeletes, sehingga nilai deleted_at terisi dan data tidak langsung dihapus secara permanen dari database.

Contoh Pengujian Postman

1. GET /api/cities — menampilkan daftar kota.
2. GET /api/provinces/1/cities — menampilkan kota berdasarkan provinsi.
3. GET /api/cities/1 — menampilkan detail kota.
4. GET /api/cities/99999 — menguji respons 404.
5. POST /api/cities — menambahkan kota dengan data valid.
6. Mengulangi POST dengan kode yang sama — menguji validasi 422.
7. POST dengan province_id yang tidak tersedia — menguji validasi 422.
8. PUT /api/cities/{id} dengan body tidak lengkap — menguji validasi 422.
9. PATCH /api/cities/{id} — mengubah sebagian data.
10. DELETE /api/cities/{id} yang masih memiliki district — menguji respons 409.
11. Melakukan pengujian serupa pada endpoint District, termasuk GET, POST, PUT, PATCH, dan DELETE.

Struktur Implementasi

* app/Models/ — Model Province, City, dan District.
* app/Http/Controllers/Api/ — Controller API.
* app/Http/Requests/ — Validasi request.
* app/Http/Resources/ — Format response JSON.
* database/migrations/ — Struktur tabel database.
* database/seeders/ — Data awal.
* routes/api.php — Definisi endpoint API.

Repository GitHub

Source code project dapat diakses melalui repository berikut:

24010110059-fariell-pratama-saputra

Pengembang

Fariell Prataama Saputra
NIM: 24010110059
Mata Kuliah Pemrograman Web Service
