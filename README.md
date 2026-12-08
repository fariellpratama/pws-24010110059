# REST API Wilayah — City dan District

**Mata kuliah:** Pemrograman Web Service  
**Nama repository:** `pws-24010110059`  
**NIM:** `24010110059`  
**Provinsi tugas:** Kalimantan Selatan (nomor 22, kode wilayah `63`)

Project ini melanjutkan project Laravel praktikum Pertemuan 9–10. API menggunakan prefix `/api`, JSON, Eloquent, Form Request, API Resource, pagination, dan soft delete.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- MySQL/MariaDB (XAMPP)
- Postman

## Menjalankan project

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database pada `.env` (contoh database MySQL bernama `webservice_laravel`), lalu jalankan:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

> `migrate:fresh` menghapus seluruh tabel dan data lama pada database yang dipilih. Gunakan hanya pada database pengembangan/tugas.

Seeder membuat data provinsi Kalimantan Selatan, empat kota/kabupaten, dan minimal dua kecamatan untuk setiap kota. `DatabaseSeeder` menjalankan `ProvinceSeeder`, `CitySeeder`, lalu `DistrictSeeder` secara berurutan.

## Format request

Gunakan header berikut pada Postman:

```http
Accept: application/json
Content-Type: application/json
```

## Endpoint Province (project praktikum)

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/provinces` | Daftar provinsi, paginasi 10 |
| GET | `/api/provinces/{province}` | Detail provinsi |
| POST | `/api/provinces` | Tambah provinsi |
| PUT/PATCH | `/api/provinces/{province}` | Ubah provinsi |
| DELETE | `/api/provinces/{province}` | Soft delete; 409 jika masih punya kota |

## Endpoint City

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/cities` | Daftar kota, paginasi 10 dan urut kode |
| GET | `/api/provinces/{province}/cities` | Daftar kota pada satu provinsi, paginasi dan urutan sama |
| GET | `/api/cities/{city}` | Detail kota beserta `province` |
| POST | `/api/cities` | Tambah kota |
| PUT/PATCH | `/api/cities/{city}` | Ubah kota; PUT wajib lengkap, PATCH boleh sebagian |
| DELETE | `/api/cities/{city}` | Soft delete; 409 jika masih punya kecamatan |

### Body POST/PUT City

```json
{
  "province_id": 1,
  "code": "63.99",
  "name": "Kota Uji"
}
```

`province_id` wajib berupa ID provinsi yang ada dan belum dihapus; `code` wajib, string maksimal 10 karakter dan unik; `name` wajib, string maksimal 100 karakter.

## Endpoint District

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/districts` | Daftar kecamatan, paginasi 10 dan urut kode |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota, paginasi dan urutan sama |
| GET | `/api/districts/{district}` | Detail kecamatan beserta `city` |
| POST | `/api/districts` | Tambah kecamatan |
| PUT/PATCH | `/api/districts/{district}` | Ubah kecamatan; PUT wajib lengkap, PATCH boleh sebagian |
| DELETE | `/api/districts/{district}` | Soft delete |

### Body POST/PUT District

```json
{
  "city_id": 1,
  "code": "63.71.99",
  "name": "Kecamatan Uji"
}
```

`city_id` wajib berupa ID kota yang ada dan belum dihapus; `code` wajib, string maksimal 10 karakter dan unik; `name` wajib, string maksimal 100 karakter.

## Validasi dan status HTTP

- `200`: GET dan update berhasil.
- `201`: data berhasil dibuat.
- `204`: soft delete berhasil, tanpa body.
- `404`: ID data tidak ditemukan (`Data not found`) atau URL tidak tersedia (`Endpoint not found`).
- `409`: penghapusan provinsi yang masih memiliki kota atau kota yang masih memiliki kecamatan.
- `422`: validasi gagal, misalnya field wajib kosong, kode duplikat, atau foreign key tidak valid.

PUT mewajibkan seluruh field; PATCH menerima field yang ingin diubah saja. Penghapusan memakai `SoftDeletes`, sehingga nilai `deleted_at` terisi dan data tidak dihapus permanen.

## Contoh pengujian Postman

1. `GET /api/cities`
2. `GET /api/provinces/1/cities` (sesuaikan ID provinsi)
3. `GET /api/cities/1`
4. `GET /api/cities/99999` — harapkan 404.
5. `POST /api/cities` dengan body City valid — harapkan 201.
6. Ulangi POST dengan `code` yang sama — harapkan 422.
7. POST dengan `province_id` yang tidak ada — harapkan 422.
8. `PUT /api/cities/{id}` dengan body tidak lengkap — harapkan 422.
9. `PATCH /api/cities/{id}` dengan `{"name":"Kota Uji Baru"}` — harapkan 200.
10. `DELETE /api/cities/{id}` yang masih memiliki district — harapkan 409.
11. Uji endpoint District dengan pola serupa, termasuk GET detail, 404, POST valid/invalid, PUT, PATCH, dan DELETE.

## Struktur implementasi

- `app/Models/City.php`, `District.php`, `Province.php`
- `app/Http/Requests/CityRequest.php`, `DistrictRequest.php`
- `app/Http/Resources/CityResource.php`, `DistrictResource.php`
- `app/Http/Controllers/Api/CityController.php`, `DistrictController.php`
- `database/migrations/*create_cities_table.php`, `*create_districts_table.php`
- `database/seeders/ProvinceSeeder.php`, `CitySeeder.php`, `DistrictSeeder.php`

## GitHub

Buat repository publik bernama `pws-24010110059`, lalu dari folder project jalankan:

```bash
git init
git add .
git commit -m "chore: lanjutkan project praktikum"
git branch -M main
git remote add origin https://github.com/USERNAME/pws-24010110059.git
git push -u origin main
```

Lakukan commit bertahap setiap menyelesaikan bagian. Pastikan `.env` tidak ikut terunggah; gunakan `.env.example` sebagai contoh konfigurasi.
