# REST API Katalog Peralatan Olahraga

## 1. Project Overview

Project ini merupakan implementasi REST API untuk studi kasus **Katalog Peralatan Olahraga**. API ini dikembangkan menggunakan Laravel dan Laravel Sanctum sebagai bagian dari tugas Implementasi REST API dan autentikasi token.

API menyediakan fitur pengelolaan data peralatan olahraga (CRUD) serta autentikasi pengguna (register, login, profile, logout) dengan mekanisme token berbasis Laravel Sanctum.

## 2. Project Description

**Nama project:** Katalog Peralatan Olahraga

**Deskripsi:**
Sebuah REST API untuk mengelola katalog peralatan olahraga. API memungkinkan pengguna melihat daftar peralatan olahraga, melihat detail peralatan, serta melakukan penambahan, perubahan, dan penghapusan data setelah melakukan autentikasi.

**Resource utama:** `sport-equipments`

**Atribut utama:**
- `id` : Primary key (otomatis).
- `name` : Nama peralatan olahraga.
- `sport_type` : Jenis/cabang olahraga.
- `stock` : Jumlah stok peralatan.

**Contoh data:**
- Bola Sepak, Football, 15
- Raket Badminton, Badminton, 20
- Bola Basket, Basketball, 12
- Raket Tenis, Tennis, 8
- Matras Yoga, Yoga, 10

## 3. Technology Stack

- PHP 8.2+
- Laravel 12
- Laravel Sanctum 4
- SQLite (default)
- Composer
- Postman (pengujian API)

## 4. Features

- Registrasi pengguna.
- Login pengguna dan pembuatan access token Sanctum.
- Menampilkan profil pengguna yang sedang login (protected).
- Logout dan pencabutan token aktif.
- Menampilkan seluruh data peralatan olahraga (public).
- Menampilkan detail peralatan olahraga berdasarkan ID (public).
- Menambah data peralatan olahraga (protected).
- Memperbarui seluruh data peralatan olahraga dengan PUT (protected).
- Memperbarui sebagian data peralatan olahraga dengan PATCH (protected).
- Menghapus data peralatan olahraga (protected).
- Validasi input menggunakan Form Request.
- Response JSON yang konsisten untuk data, validasi, dan error.

## 5. Database Structure

### Tabel `sport_equipments`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint (PK, auto increment) | Primary key |
| `name` | string (varchar) | Nama peralatan olahraga |
| `sport_type` | string (varchar) | Jenis/cabang olahraga |
| `stock` | unsigned integer | Jumlah stok (minimal 0) |
| `created_at` | timestamp | Waktu data dibuat |
| `updated_at` | timestamp | Waktu data diperbarui |

### Tabel `users` (untuk autentikasi)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint (PK) | Primary key |
| `name` | string | Nama pengguna |
| `email` | string (unique) | Email pengguna |
| `password` | string (hashed) | Password pengguna |
| `created_at` | timestamp | Waktu dibuat |
| `updated_at` | timestamp | Waktu diperbarui |

### Tabel `personal_access_tokens`

Tabel bawaan Laravel Sanctum untuk menyimpan token akses API.

## 6. Installation Guide

1. Pastikan PHP dan Composer sudah terpasang.
2. Masuk ke folder project:

   ```bash
   cd "PWL - REST API"
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file environment (jika belum ada):

   ```bash
   copy .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

## 7. Environment Configuration

Konfigurasi default project ini menggunakan SQLite. Pastikan pengaturan berikut ada di file `.env`:

```env
APP_NAME="Katalog Peralatan Olahraga"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
```

Catatan:
- Untuk SQLite, database default menggunakan file `database/database.sqlite`.
- Jangan menyertakan file `.env`, password, atau token asli saat pengumpulan.

## 8. Migration and Seeder

Jalankan migrasi dan seeder untuk membuat tabel serta mengisi 5 data awal peralatan olahraga:

```bash
php artisan migrate:fresh --seed
```

Seeder akan mengisi data awal berikut:

| name | sport_type | stock |
|---|---|---:|
| Bola Sepak | Football | 15 |
| Raket Badminton | Badminton | 20 |
| Bola Basket | Basketball | 12 |
| Raket Tenis | Tennis | 8 |
| Matras Yoga | Yoga | 10 |

Catatan:
- `SportEquipmentSeeder` dibuat idempotent (menggunakan `firstOrCreate`), sehingga tidak menghasilkan duplikat saat dijalankan ulang.
- Jika ingin reset total database project, gunakan `php artisan migrate:fresh --seed`.

## 9. How to Run the Project

Jalankan server Laravel:

```bash
php artisan serve
```

API dapat diakses pada:

```text
http://127.0.0.1:8000
```

Pastikan setiap request API menyertakan header:

```http
Accept: application/json
```

## 10. API Documentation

Base URL: `http://127.0.0.1:8000`

### Ringkasan Endpoint

| Method | Endpoint | Akses | Keterangan |
|---|---|---|---|
| POST | `/api/register` | Public | Registrasi user baru |
| POST | `/api/login` | Public | Login dan mendapatkan token |
| GET | `/api/profile` | Protected | Melihat profil user login |
| POST | `/api/logout` | Protected | Logout dan mencabut token aktif |
| GET | `/api/sport-equipments` | Public | Menampilkan semua data peralatan |
| GET | `/api/sport-equipments/{id}` | Public | Menampilkan detail peralatan |
| POST | `/api/sport-equipments` | Protected | Menambahkan data peralatan |
| PUT | `/api/sport-equipments/{id}` | Protected | Memperbarui seluruh data peralatan |
| PATCH | `/api/sport-equipments/{id}` | Protected | Memperbarui sebagian data peralatan |
| DELETE | `/api/sport-equipments/{id}` | Protected | Menghapus data peralatan |

---

### A. Authentication

#### 1) Register

- **Method:** `POST`
- **URL:** `/api/register`
- **Hak akses:** Public
- **Request body:**

```json
{
  "name": "Husnul Munawir",
  "email": "husnul@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

- **Response sukses (201):**

```json
{
  "message": "Registrasi berhasil.",
  "user": {
    "id": 1,
    "name": "Husnul Munawir",
    "email": "husnul@example.com",
    "created_at": "2026-12-19T00:00:00.000000Z",
    "updated_at": "2026-12-19T00:00:00.000000Z"
  },
  "token": "<token_sanctum>"
}
```

- **Response error validasi/email duplikat (422):**

```json
{
  "message": "The email has already been taken.",
  "errors": {
    "email": [
      "The email has already been taken."
    ]
  }
}
```

- **Status code:** `201`, `422`

#### 2) Login

- **Method:** `POST`
- **URL:** `/api/login`
- **Hak akses:** Public
- **Request body:**

```json
{
  "email": "husnul@example.com",
  "password": "password123"
}
```

- **Response sukses (200):**

```json
{
  "message": "Login berhasil.",
  "user": {
    "id": 1,
    "name": "Husnul Munawir",
    "email": "husnul@example.com",
    "email_verified_at": null,
    "created_at": "2026-12-19T00:00:00.000000Z",
    "updated_at": "2026-12-19T00:00:00.000000Z"
  },
  "token": "<token_sanctum>"
}
```

- **Response error kredensial salah (401):**

```json
{
  "message": "Email atau password salah."
}
```

- **Status code:** `200`, `401`, `422` (jika format input tidak valid)

#### 3) Profile

- **Method:** `GET`
- **URL:** `/api/profile`
- **Hak akses:** Protected (Bearer Token)
- **Request body:** tidak ada
- **Response sukses (200):**

```json
{
  "user": {
    "id": 1,
    "name": "Husnul Munawir",
    "email": "husnul@example.com",
    "email_verified_at": null,
    "created_at": "2026-12-19T00:00:00.000000Z",
    "updated_at": "2026-12-19T00:00:00.000000Z"
  }
}
```

- **Response error token tidak valid/tidak ada (401):**

```json
{
  "message": "Unauthenticated."
}
```

- **Status code:** `200`, `401`

#### 4) Logout

- **Method:** `POST`
- **URL:** `/api/logout`
- **Hak akses:** Protected (Bearer Token)
- **Request body:** tidak ada
- **Response sukses (200):**

```json
{
  "message": "Logout berhasil."
}
```

- **Response error token tidak valid/tidak ada (401):**

```json
{
  "message": "Unauthenticated."
}
```

- **Status code:** `200`, `401`

---

### B. Sport Equipments

#### 5) Get All Sport Equipments

- **Method:** `GET`
- **URL:** `/api/sport-equipments`
- **Hak akses:** Public
- **Request body:** tidak ada
- **Response sukses (200):**

```json
{
  "data": [
    {
      "id": 1,
      "name": "Bola Sepak",
      "sport_type": "Football",
      "stock": 15,
      "created_at": "2026-12-19T00:00:00.000000Z",
      "updated_at": "2026-12-19T00:00:00.000000Z"
    }
  ]
}
```

- **Response error:** umumnya tidak ada (endpoint public). Jika endpoint salah akan mengembalikan `404`.
- **Status code:** `200`

#### 6) Get Detail Sport Equipment

- **Method:** `GET`
- **URL:** `/api/sport-equipments/{id}`
- **Hak akses:** Public
- **Request body:** tidak ada
- **Response sukses (200):**

```json
{
  "data": {
    "id": 1,
    "name": "Bola Sepak",
    "sport_type": "Football",
    "stock": 15,
    "created_at": "2026-12-19T00:00:00.000000Z",
    "updated_at": "2026-12-19T00:00:00.000000Z"
  }
}
```

- **Response error data tidak ditemukan (404):**

```json
{
  "message": "SportEquipment tidak ditemukan."
}
```

- **Status code:** `200`, `404`

#### 7) Create Sport Equipment

- **Method:** `POST`
- **URL:** `/api/sport-equipments`
- **Hak akses:** Protected (Bearer Token)
- **Request body:**

```json
{
  "name": "Skipping Rope",
  "sport_type": "Fitness",
  "stock": 25
}
```

- **Response sukses (201):**

```json
{
  "data": {
    "id": 6,
    "name": "Skipping Rope",
    "sport_type": "Fitness",
    "stock": 25,
    "created_at": "2026-12-19T00:00:00.000000Z",
    "updated_at": "2026-12-19T00:00:00.000000Z"
  }
}
```

- **Response error validasi (422):**

```json
{
  "message": "The name field is required. (and 1 more error)",
  "errors": {
    "name": [
      "The name field is required."
    ],
    "stock": [
      "The stock field must be at least 0."
    ]
  }
}
```

- **Response error tanpa token (401):**

```json
{
  "message": "Unauthenticated."
}
```

- **Status code:** `201`, `401`, `422`

#### 8) Update Sport Equipment (PUT)

- **Method:** `PUT`
- **URL:** `/api/sport-equipments/{id}`
- **Hak akses:** Protected (Bearer Token)
- **Request body (seluruh field wajib):**

```json
{
  "name": "Skipping Rope Pro",
  "sport_type": "Fitness",
  "stock": 30
}
```

- **Response sukses (200):**

```json
{
  "data": {
    "id": 6,
    "name": "Skipping Rope Pro",
    "sport_type": "Fitness",
    "stock": 30,
    "created_at": "2026-12-19T00:00:00.000000Z",
    "updated_at": "2026-12-19T00:00:00.000000Z"
  }
}
```

- **Response error validasi (422):**

```json
{
  "message": "The stock field must be at least 0.",
  "errors": {
    "stock": [
      "The stock field must be at least 0."
    ]
  }
}
```

- **Response error tidak ditemukan (404):**

```json
{
  "message": "SportEquipment tidak ditemukan."
}
```

- **Status code:** `200`, `401`, `404`, `422`

#### 9) Update Partial Sport Equipment (PATCH)

- **Method:** `PATCH`
- **URL:** `/api/sport-equipments/{id}`
- **Hak akses:** Protected (Bearer Token)
- **Request body (hanya field yang diubah):**

```json
{
  "stock": 35
}
```

- **Response sukses (200):**

```json
{
  "data": {
    "id": 6,
    "name": "Skipping Rope Pro",
    "sport_type": "Fitness",
    "stock": 35,
    "created_at": "2026-12-19T00:00:00.000000Z",
    "updated_at": "2026-12-19T00:00:00.000000Z"
  }
}
```

- **Response error validasi (422):**

```json
{
  "message": "The stock field must be at least 0.",
  "errors": {
    "stock": [
      "The stock field must be at least 0."
    ]
  }
}
```

- **Response error tidak ditemukan (404):**

```json
{
  "message": "SportEquipment tidak ditemukan."
}
```

- **Status code:** `200`, `401`, `404`, `422`

#### 10) Delete Sport Equipment

- **Method:** `DELETE`
- **URL:** `/api/sport-equipments/{id}`
- **Hak akses:** Protected (Bearer Token)
- **Request body:** tidak ada
- **Response sukses (204):** tanpa body (No Content)
- **Response error tanpa token (401):**

```json
{
  "message": "Unauthenticated."
}
```

- **Response error data tidak ditemukan (404):**

```json
{
  "message": "SportEquipment tidak ditemukan."
}
```

- **Status code:** `204`, `401`, `404`

## 11. Authentication Guide

1. Lakukan **Register** (`POST /api/register`) atau **Login** (`POST /api/login`).
2. Ambil nilai `token` dari response.
3. Sertakan token pada endpoint protected dengan header:

```http
Authorization: Bearer <token>
Accept: application/json
```

4. Endpoint protected pada project ini:
   - `GET /api/profile`
   - `POST /api/logout`
   - `POST /api/sport-equipments`
   - `PUT /api/sport-equipments/{id}`
   - `PATCH /api/sport-equipments/{id}`
   - `DELETE /api/sport-equipments/{id}`

5. Saat logout, token aktif akan dicabut. Token yang sudah dicabut tidak dapat digunakan kembali (akan mengembalikan `401 Unauthenticated`).

## 12. Request and Response Examples

Contoh ringkas alur pengujian:

1. **Register** → simpan token.
2. **Login** → pastikan token baru diterima.
3. **GET /api/sport-equipments** → cek 5 data awal dari seeder.
4. **POST /api/sport-equipments** (dengan token) → buat data baru.
5. **PUT/PATCH /api/sport-equipments/{id}** (dengan token) → ubah data.
6. **DELETE /api/sport-equipments/{id}** (dengan token) → hapus data.
7. **GET /api/sport-equipments/{id}** (ID yang dihapus) → pastikan `404`.
8. **Logout** → lalu akses profile dengan token yang sama → pastikan `401`.

Contoh header untuk request protected:

```http
Accept: application/json
Content-Type: application/json
Authorization: Bearer <token>
```

## 13. HTTP Status Codes

| Status Code | Keterangan |
|---:|---|
| 200 | OK. Request berhasil diproses (GET/PUT/PATCH/login/profile/logout). |
| 201 | Created. Data berhasil dibuat (register/create). |
| 204 | No Content. Data berhasil dihapus (delete). |
| 401 | Unauthorized. Token tidak ada/tidak valid/sudah dicabut, atau kredensial login salah. |
| 404 | Not Found. Data/endpoint tidak ditemukan. |
| 422 | Unprocessable Entity. Validasi input gagal. |

## 14. Postman Testing

File Postman Collection tersedia di:

- `postman/REST API Katalog Peralatan Olahraga.postman_collection.json`

Langkah pengujian di Postman:

1. Import file collection ke Postman.
2. Atur collection variable:
   - `base_url` = `http://127.0.0.1:8000`
   - `token` = (kosongkan, akan terisi otomatis saat Login/Register)
   - `equipment_id` = `1` (akan diperbarui otomatis saat Create)
3. Jalankan server Laravel (`php artisan serve`).
4. Jalankan request sesuai skenario pengujian.

Skenario pengujian wajib:

| No. | Skenario | Expected Status |
|---:|---|---:|
| 1 | Registrasi berhasil | 201 |
| 2 | Registrasi email duplikat | 422 |
| 3 | Login berhasil | 200 |
| 4 | Login dengan password salah | 401 |
| 5 | Menampilkan seluruh data | 200 |
| 6 | Menampilkan detail data | 200 |
| 7 | Menambahkan data tanpa token | 401 |
| 8 | Menambahkan data dengan token | 201 |
| 9 | Menambahkan data tidak valid dengan token | 422 |
| 10 | Memperbarui seluruh data dengan token | 200 |
| 11 | Memperbarui sebagian data dengan token | 200 |
| 12 | Mengakses ID yang tidak tersedia | 404 |
| 13 | Menghapus data dengan token | 204 |
| 14 | Mengakses data yang telah dihapus | 404 |
| 15 | Mengakses profile dengan token valid | 200 |
| 16 | Mengakses profile dengan token palsu | 401 |
| 17 | Logout | 200 |
| 18 | Mengakses profile menggunakan token setelah logout | 401 |

Catatan:
- Jangan menyimpan token aktif/password asli pada file collection yang dikumpulkan.
- Jika database di-reset (`migrate:fresh --seed`), jalankan ulang Register/Login dan Create untuk mendapatkan token/ID baru.

## 15. Project Structure

Struktur file utama yang relevan dengan tugas:

```text
app/
  Http/
    Controllers/
      Api/
        AuthController.php
        SportEquipmentController.php
    Requests/
      StoreSportEquipmentRequest.php
      UpdateSportEquipmentRequest.php
    Resources/
      SportEquipmentResource.php
  Models/
    SportEquipment.php
    User.php
database/
  migrations/
    2026_12_19_024922_create_sport_equipments_table.php
  seeders/
    DatabaseSeeder.php
    SportEquipmentSeeder.php
postman/
  REST API Katalog Peralatan Olahraga.postman_collection.json
routes/
  api.php
tests/
  Feature/
    SportEquipmentApiTest.php
README.md
```
