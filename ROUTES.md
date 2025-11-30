# 🛣️ Routes & Endpoints SI Prodi MI

Dokumentasi lengkap semua routes, HTTP methods, dan endpoint dari SI Prodi MI.

## 📋 Daftar Isi

1. [Public Routes](#public-routes)
2. [Authentication Routes](#authentication-routes)
3. [Admin Dashboard Routes](#admin-dashboard-routes)
4. [Dosen CRUD Routes](#dosen-crud-routes)
5. [Mahasiswa CRUD Routes](#mahasiswa-crud-routes)
6. [Mata Kuliah CRUD Routes](#mata-kuliah-crud-routes)
7. [Route Naming Convention](#route-naming-convention)
8. [Middleware](#middleware)

---

## 🌐 Public Routes

Routes yang dapat diakses oleh semua user (tidak perlu login):

### Landing Page

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/` | `landing` | LandingController@index | Halaman beranda utama |

**Response**: HTML page dengan daftar dosen, mahasiswa, mata kuliah

**Example**:
```
GET http://localhost:8000/
```

---

## 🔐 Authentication Routes

Routes untuk autentikasi admin:

### Login

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/login` | `login` | AuthController@showLogin | Tampilkan form login |
| POST | `/login` | `login.post` | AuthController@login | Process login credentials |
| POST | `/logout` | `logout` | AuthController@logout | Logout user |

**Login - GET Request**:
```
GET http://localhost:8000/login
```

**Response**: HTML login form

---

**Login - POST Request**:
```
POST http://localhost:8000/login
Content-Type: application/x-www-form-urlencoded

email=admin@example.com
password=password123
remember=on
```

**Request Body Parameters**:
| Parameter | Type | Required | Deskripsi |
|-----------|------|----------|-----------|
| `email` | string | Ya | Email admin |
| `password` | string | Ya | Password admin |
| `remember` | boolean | Tidak | Remember me checkbox |
| `_token` | string | Ya | CSRF token |

**Response** (Sukses):
```
Status: 302 Found
Location: /admin
Set-Cookie: XSRF-TOKEN=...; laravel_session=...;
```

**Response** (Gagal):
```
Status: 302 Found
Location: /login
Flash: errors.email = "Email atau password salah"
```

---

**Logout - POST Request**:
```
POST http://localhost:8000/logout
Content-Type: application/x-www-form-urlencoded

_token=xxxxx
```

**Response**:
```
Status: 302 Found
Location: /login
```

---

## 📊 Admin Dashboard Routes

Routes untuk admin dashboard (Protected by `auth:admin`):

### Dashboard

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin` | `admin.dashboard` | AdminController@dashboard | Admin dashboard |

**Request**:
```
GET http://localhost:8000/admin
Cookie: laravel_session=xxxxx
```

**Response**: HTML dashboard dengan statistik dan preview data

**Data yang ditampilkan**:
```json
{
  "dosens": [...],
  "mahasiswas": [...],
  "mataKuliah": [...]
}
```

---

## 👨‍🏫 Dosen CRUD Routes

Routes untuk manage dosen (Protected by `auth:admin`):

### List Dosen (Index)

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/dosens` | `admin.dosens.index` | DosenController@index | List semua dosen |

**Request**:
```
GET http://localhost:8000/admin/dosens
Cookie: laravel_session=xxxxx
```

**Response**: HTML table dengan daftar dosen

**Data Model**:
```json
{
  "id": 1,
  "nama": "Dr. John Doe",
  "nip": "123456789",
  "email": "john@example.com",
  "no_hp": "08123456789",
  "created_at": "2025-11-26T10:30:00Z",
  "updated_at": "2025-11-26T10:30:00Z"
}
```

---

### Create Dosen (Show Form)

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/dosens/create` | `admin.dosens.create` | DosenController@create | Tampilkan form tambah dosen |

**Request**:
```
GET http://localhost:8000/admin/dosens/create
Cookie: laravel_session=xxxxx
```

**Response**: HTML form untuk tambah dosen

---

### Store Dosen (Create)

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| POST | `/admin/dosens` | `admin.dosens.store` | DosenController@store | Simpan dosen baru |

**Request**:
```
POST http://localhost:8000/admin/dosens
Content-Type: application/x-www-form-urlencoded
Cookie: laravel_session=xxxxx

nama=Dr. John Doe
nip=123456789
email=john@example.com
no_hp=08123456789
_token=xxxxx
```

**Validation Rules**:
```php
[
    'nama' => 'required|string|max:255',
    'nip' => 'required|string|max:255|unique:dosens,nip',
    'email' => 'nullable|email|max:255',
    'no_hp' => 'nullable|string|max:50',
]
```

**Response** (Sukses):
```
Status: 302 Found
Location: /admin/dosens
Flash: success = "Dosen berhasil ditambahkan"
```

**Response** (Validation Error):
```
Status: 302 Found
Location: /admin/dosens/create
Flash: errors = {...}
```

---

### Edit Dosen (Show Form)

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/dosens/{id}/edit` | `admin.dosens.edit` | DosenController@edit | Tampilkan form edit dosen |

**Request**:
```
GET http://localhost:8000/admin/dosens/1/edit
Cookie: laravel_session=xxxxx
```

**Response**: HTML form dengan data dosen terisi

---

### Update Dosen

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| PUT | `/admin/dosens/{id}` | `admin.dosens.update` | DosenController@update | Update dosen |

**Request**:
```
PUT http://localhost:8000/admin/dosens/1
Content-Type: application/x-www-form-urlencoded
Cookie: laravel_session=xxxxx

nama=Dr. Jane Smith
nip=987654321
email=jane@example.com
no_hp=08987654321
_method=PUT
_token=xxxxx
```

**Note**: Form HTML biasanya menggunakan POST dengan hidden `_method=PUT`

**Response** (Sukses):
```
Status: 302 Found
Location: /admin/dosens
Flash: success = "Dosen berhasil diperbarui"
```

---

### Delete Dosen

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| DELETE | `/admin/dosens/{id}` | `admin.dosens.destroy` | DosenController@destroy | Hapus dosen |

**Request**:
```
DELETE http://localhost:8000/admin/dosens/1
Content-Type: application/x-www-form-urlencoded
Cookie: laravel_session=xxxxx

_method=DELETE
_token=xxxxx
```

**Response** (Sukses):
```
Status: 302 Found
Location: /admin/dosens
Flash: success = "Dosen berhasil dihapus"
```

---

## 👨‍🎓 Mahasiswa CRUD Routes

Routes untuk manage mahasiswa (Pattern sama seperti Dosen):

### List Mahasiswa

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/mahasiswas` | `admin.mahasiswas.index` | MahasiswaController@index | List semua mahasiswa |

---

### Create Mahasiswa

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/mahasiswas/create` | `admin.mahasiswas.create` | MahasiswaController@create | Form tambah mahasiswa |
| POST | `/admin/mahasiswas` | `admin.mahasiswas.store` | MahasiswaController@store | Simpan mahasiswa baru |

**Store Mahasiswa - Request Body**:
```
POST /admin/mahasiswas
nama=Budi Santoso
nim=20210001
email=budi@example.com
kelas_id=1
stambuk_id=1
_token=xxxxx
```

**Validation Rules**:
```php
[
    'nama' => 'required|string|max:255',
    'nim' => 'required|string|max:255|unique:mahasiswas,nim',
    'email' => 'nullable|email|max:255',
    'kelas_id' => 'required|exists:kelas,id',
    'stambuk_id' => 'required|exists:stambuks,id',
]
```

---

### Edit Mahasiswa

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/mahasiswas/{id}/edit` | `admin.mahasiswas.edit` | MahasiswaController@edit | Form edit mahasiswa |
| PUT | `/admin/mahasiswas/{id}` | `admin.mahasiswas.update` | MahasiswaController@update | Update mahasiswa |

---

### Delete Mahasiswa

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| DELETE | `/admin/mahasiswas/{id}` | `admin.mahasiswas.destroy` | MahasiswaController@destroy | Hapus mahasiswa |

---

## 📚 Mata Kuliah CRUD Routes

Routes untuk manage mata kuliah (Pattern sama seperti Dosen):

### List Mata Kuliah

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/mata-kuliahs` | `admin.mata-kuliahs.index` | MataKuliahController@index | List semua mata kuliah |

---

### Create Mata Kuliah

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/mata-kuliahs/create` | `admin.mata-kuliahs.create` | MataKuliahController@create | Form tambah mata kuliah |
| POST | `/admin/mata-kuliahs` | `admin.mata-kuliahs.store` | MataKuliahController@store | Simpan mata kuliah baru |

**Store Mata Kuliah - Request Body**:
```
POST /admin/mata-kuliahs
kode_mk=PRG101
nama_mk=Pemrograman Dasar
sks=3
dosen_id=1
_token=xxxxx
```

**Validation Rules**:
```php
[
    'kode_mk' => 'required|string|max:255|unique:mata_kuliahs,kode_mk',
    'nama_mk' => 'required|string|max:255',
    'sks' => 'required|integer|min:1|max:4',
    'dosen_id' => 'required|exists:dosens,id',
]
```

---

### Edit Mata Kuliah

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| GET | `/admin/mata-kuliahs/{id}/edit` | `admin.mata-kuliahs.edit` | MataKuliahController@edit | Form edit mata kuliah |
| PUT | `/admin/mata-kuliahs/{id}` | `admin.mata-kuliahs.update` | MataKuliahController@update | Update mata kuliah |

---

### Delete Mata Kuliah

| Method | Path | Name | Controller | Deskripsi |
|--------|------|------|-----------|-----------|
| DELETE | `/admin/mata-kuliahs/{id}` | `admin.mata-kuliahs.destroy` | MataKuliahController@destroy | Hapus mata kuliah |

---

## 📑 Route Naming Convention

Sistem menggunakan Laravel RESTful naming convention:

```
Prefix: admin
Resource: dosens

Routes:
- admin.dosens.index    → GET    /admin/dosens
- admin.dosens.create   → GET    /admin/dosens/create
- admin.dosens.store    → POST   /admin/dosens
- admin.dosens.edit     → GET    /admin/dosens/{id}/edit
- admin.dosens.update   → PUT    /admin/dosens/{id}
- admin.dosens.destroy  → DELETE /admin/dosens/{id}
```

**Usage dalam Blade**:
```blade
{{-- Link ke list dosen --}}
<a href="{{ route('admin.dosens.index') }}">Dosen</a>

{{-- Link ke create form --}}
<a href="{{ route('admin.dosens.create') }}">Tambah Dosen</a>

{{-- Link ke edit form --}}
<a href="{{ route('admin.dosens.edit', $dosen->id) }}">Edit</a>

{{-- Form action untuk store --}}
<form action="{{ route('admin.dosens.store') }}" method="POST">

{{-- Form action untuk update --}}
<form action="{{ route('admin.dosens.update', $dosen->id) }}" method="POST">
    @method('PUT')

{{-- Form action untuk delete --}}
<form action="{{ route('admin.dosens.destroy', $dosen->id) }}" method="POST">
    @method('DELETE')
```

---

## 🔧 Middleware

### Route Middleware

Semua admin routes dilindungi dengan middleware:

```php
Route::middleware('auth:admin')->group(function () {
    // protected routes
});
```

**Middleware yang Digunakan**:
| Middleware | Fungsi |
|-----------|--------|
| `auth:admin` | Verifikasi user login sebagai admin |
| `csrf` | Proteksi CSRF (automatic di middleware stack) |
| `web` | Web middleware stack (automatic) |

---

## 📤 Quick Reference

### Generate Route List

```bash
php artisan route:list
```

Output:
```
+--------+----------+----------------------------+------------------+--------+----------+
| Domain | Method   | URI                        | Name             | Action | Middleware |
+--------+----------+----------------------------+------------------+--------+----------+
|        | GET|HEAD | /                          | landing          | ...    | web        |
|        | GET|HEAD | /login                     | login            | ...    | web        |
|        | POST     | /login                     | login.post       | ...    | web        |
|        | POST     | /logout                    | logout           | ...    | web        |
|        | GET|HEAD | /admin                     | admin.dashboard  | ...    | web,auth:admin |
|        | GET|HEAD | /admin/dosens              | admin.dosens.... | ...    | web,auth:admin |
|        | POST     | /admin/dosens              | admin.dosens.... | ...    | web,auth:admin |
|        | GET|HEAD | /admin/dosens/create       | admin.dosens.... | ...    | web,auth:admin |
|        | GET|HEAD | /admin/dosens/{dosen}/edit | admin.dosens.... | ...    | web,auth:admin |
|        | PUT|PATCH| /admin/dosens/{dosen}      | admin.dosens.... | ...    | web,auth:admin |
|        | DELETE   | /admin/dosens/{dosen}      | admin.dosens.... | ...    | web,auth:admin |
...
+--------+----------+----------------------------+------------------+--------+----------+
```

---

## 🧪 Testing Routes dengan Postman

### Import to Postman

1. Set base URL: `http://localhost:8000`
2. Login terlebih dahulu:
   ```
   POST {{baseUrl}}/login
   Body:
   - email: admin@example.com
   - password: password123
   ```
3. Copy session cookie
4. Gunakan cookie di request berikutnya

---

**Last Updated**: November 2025  
**Version**: 1.0.0
