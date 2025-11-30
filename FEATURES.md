# ✨ Fitur-Fitur SI Prodi MI

Dokumentasi lengkap semua fitur aplikasi SI Prodi MI dengan use cases dan contoh.

## 📋 Daftar Isi

1. [Landing Page](#landing-page)
2. [Admin Login](#admin-login)
3. [Admin Dashboard](#admin-dashboard)
4. [Kelola Dosen](#kelola-dosen)
5. [Kelola Mahasiswa](#kelola-mahasiswa)
6. [Kelola Mata Kuliah](#kelola-mata-kuliah)
7. [UI/UX Features](#uiux-features)
8. [Error Handling](#error-handling)

---

## 🏠 Landing Page

### Overview

Landing page adalah halaman utama yang dapat diakses oleh semua orang tanpa perlu login. Halaman ini menampilkan informasi publik tentang Program Studi Manajemen Informatika.

**URL**: `http://localhost:8000/`

**Fitur**:
- ✅ Responsif di semua perangkat
- ✅ Menampilkan daftar dosen aktif
- ✅ Menampilkan daftar mahasiswa dengan informasi kelas
- ✅ Menampilkan daftar mata kuliah dengan nama dosen pengajar
- ✅ Navbar dengan link home dan login
- ✅ Animasi smooth saat halaman dimuat

### Konten yang Ditampilkan

#### 1. Header & Navbar
```html
┌─────────────────────────────────────┐
│ [Logo] Home    [Login Button]       │
└─────────────────────────────────────┘
```

**Navbar Menu**:
- Logo/Brand (link ke home)
- "Home" link
- "Login" button (untuk guest)
- "Dashboard" link (untuk admin yang login)
- "Logout" button (untuk admin yang login)

#### 2. Hero Section
```
┌──────────────────────────────────────┐
│ Sistem Informasi Program Studi       │
│ Manajemen Informatika                │
│                                      │
│ Menampilkan daftar dosen aktif,      │
│ mahasiswa, dan mata kuliah.          │
└──────────────────────────────────────┘
```

#### 3. Daftar Dosen Aktif
```
┌─────────────────────────────────────┐
│ Daftar Dosen Aktif                  │
├─────────────────────────────────────┤
│ No | Nama | NIP | Email | No. HP    │
├─────────────────────────────────────┤
│ 1  | Dr. John Doe | 123456... │... │
│ 2  | Dr. Jane Smith | 987654... │..│
└─────────────────────────────────────┘
```

**Data yang ditampilkan**:
- Nomor urut
- Nama dosen
- NIP (Nomor Induk Pegawai)
- Email
- Nomor HP

#### 4. Daftar Mata Kuliah
```
┌─────────────────────────────────────────┐
│ Daftar Mata Kuliah                      │
├─────────────────────────────────────────┤
│ Kode | Nama | SKS | Dosen Pengajar     │
├─────────────────────────────────────────┤
│ PRG101 | Pemr. Dasar | 3 | Dr. John... │
│ DBS101 | Database | 3 | Dr. Jane...    │
└─────────────────────────────────────────┘
```

**Data yang ditampilkan**:
- Kode mata kuliah
- Nama mata kuliah
- SKS (Satuan Kredit Semester)
- Nama dosen pengajar

#### 5. Daftar Mahasiswa
```
┌──────────────────────────────────────────┐
│ Daftar Mahasiswa                         │
├──────────────────────────────────────────┤
│ No | Nama | NIM | Email | Kelas | Stambuk│
├──────────────────────────────────────────┤
│ 1 | Budi Santoso | 20210001 │...│ 1A │ 2021│
└──────────────────────────────────────────┘
```

**Data yang ditampilkan**:
- Nomor urut
- Nama mahasiswa
- NIM (Nomor Induk Mahasiswa)
- Email
- Nama kelas
- Tahun stambuk

### Use Case: Melihat Data Publik

**Aktor**: Publik (siapa saja)

**Langkah**:
1. Buka browser
2. Akses `http://localhost:8000`
3. Lihat semua data dosen, mahasiswa, dan mata kuliah
4. Scroll untuk melihat semua tabel
5. Klik "Login" di navbar untuk login sebagai admin (opsional)

---

## 🔐 Admin Login

### Overview

Fitur login untuk administrator. Admin dapat login menggunakan email dan password yang terdaftar di database.

**URL**: `http://localhost:8000/login`

### Login Form

```
┌─────────────────────────────────┐
│    Sistem Informasi Prodi MI    │
│                                 │
│     Admin Login Form             │
├─────────────────────────────────┤
│ Email:                          │
│ [____________________________]   │
│                                 │
│ Password:                       │
│ [____________________________]   │
│                                 │
│ ☐ Remember Me                  │
│                                 │
│          [Login Button]         │
└─────────────────────────────────┘
```

### Fitur Login

**Input Fields**:
- `Email` - Email address admin
- `Password` - Password admin
- `Remember Me` - Checkbox untuk "ingat saya"

**Validasi**:
- Email harus valid format
- Password tidak boleh kosong
- Email harus terdaftar di tabel `admins`
- Password harus sesuai dengan password di database

### Use Case: Login Sebagai Admin

**Aktor**: Admin

**Langkah**:
1. Akses `http://localhost:8000/login`
2. Masukkan email: `admin@example.com`
3. Masukkan password: `password123`
4. Klik checkbox "Remember Me" (opsional)
5. Klik tombol "Login"
6. Jika berhasil, redirect ke dashboard
7. Jika gagal, tampilkan error message

**Sukses Response**:
```
Status: 302 Redirect
Location: /admin
Message: "Login berhasil"
```

**Error Response**:
```
Status: 200 (refresh login page)
Message: "Email atau password salah"
```

### Password Hashing

Sistem mendukung password hashing:
- **Bcrypt** (recommended) - Modern, secure
- **MD5, SHA1** (legacy) - Auto-rehash ke Bcrypt setelah login

**Contoh Password Hashing**:
```php
// Saat membuat admin baru
$password = bcrypt('password123');

// Saat verify password
Hash::check('password123', $hashedPassword); // true/false
```

---

## 📊 Admin Dashboard

### Overview

Dashboard admin menampilkan overview aplikasi dengan statistik dan preview data. Hanya accessible untuk admin yang sudah login.

**URL**: `http://localhost:8000/admin` (Protected by `auth:admin`)

### Dashboard Layout

```
┌──────────────────────────────────────────────┐
│          Admin Dashboard                     │
├──────────────────────────────────────────────┤
│                                              │
│ ┌──────────┐ ┌──────────┐ ┌──────────┐      │
│ │ Dosen    │ │ Mahasiswa│ │ Mata K.  │      │
│ │    12    │ │   245    │ │   35     │      │
│ └──────────┘ └──────────┘ └──────────┘      │
│                                              │
│ Daftar Dosen                                 │
│ [Kelola] [Tambah]                            │
│ ┌────────────────────────────────────────┐  │
│ │ Nama | NIP | Email                     │  │
│ ├────────────────────────────────────────┤  │
│ │ Dr. John Doe | 123456 | john@...      │  │
│ └────────────────────────────────────────┘  │
│                                              │
│ Daftar Mahasiswa                             │
│ [Kelola] [Tambah]                            │
│ ┌────────────────────────────────────────┐  │
│ │ Nama | NIM | Kelas | Stambuk          │  │
│ ├────────────────────────────────────────┤  │
│ │ Budi Santoso | 20210001 | 1A | 2021   │  │
│ └────────────────────────────────────────┘  │
│                                              │
│ Daftar Mata Kuliah                           │
│ [Kelola] [Tambah]                            │
│ ┌────────────────────────────────────────┐  │
│ │ Kode | Nama | SKS | Dosen             │  │
│ ├────────────────────────────────────────┤  │
│ │ PRG101 | Pemr. Dasar | 3 | Dr. John  │  │
│ └────────────────────────────────────────┘  │
│                                              │
│          [Home]                              │
└──────────────────────────────────────────────┘
```

### Fitur Dashboard

1. **Statistik Cards**
   - Total dosen
   - Total mahasiswa
   - Total mata kuliah

2. **Preview Tables**
   - Daftar 5 dosen terakhir
   - Daftar 5 mahasiswa terakhir
   - Daftar 5 mata kuliah terakhir

3. **Action Buttons**
   - **[Kelola]** - Link ke halaman daftar lengkap
   - **[Tambah]** - Link ke form tambah data baru

4. **Responsive Design**
   - Optimal untuk desktop, tablet, mobile

---

## 👨‍🏫 Kelola Dosen

### Overview

Fitur CRUD lengkap untuk mengelola data dosen (Baca, Buat, Edit, Hapus).

### Halaman Daftar Dosen

**URL**: `http://localhost:8000/admin/dosens`

```
┌──────────────────────────────────────────┐
│ Daftar Dosen Aktif                       │
│                                          │
│ [+ Tambah Dosen] [🔄 Refresh]            │
├──────────────────────────────────────────┤
│ No | Nama | NIP | Email | No. HP | Aksi │
├──────────────────────────────────────────┤
│ 1 │ Dr. John Doe │ 123456 │ john@.. │.. │
│   │              │        │ [Edit] [Hapus]│
│ 2 │ Dr. Jane Smith│ 987654 │ jane@.. │.. │
│   │              │        │ [Edit] [Hapus]│
└──────────────────────────────────────────┘
```

**Fitur**:
- List semua dosen dengan informasi lengkap
- Sorting berdasarkan nama (ascending)
- Tombol "Tambah Dosen" untuk create
- Tombol "Edit" untuk setiap dosen
- Tombol "Hapus" untuk setiap dosen
- Responsive table

### Tambah Dosen

**URL**: `http://localhost:8000/admin/dosens/create`

```
┌──────────────────────────────────────────┐
│ Tambah Dosen Baru                        │
├──────────────────────────────────────────┤
│                                          │
│ Nama Lengkap:                            │
│ [____________________________]            │
│                                          │
│ NIP (Nomor Induk Pegawai):               │
│ [____________________________]            │
│                                          │
│ Email (Opsional):                        │
│ [____________________________]            │
│                                          │
│ No. Telepon (Opsional):                  │
│ [____________________________]            │
│                                          │
│      [Simpan]  [Batal]                   │
│                                          │
└──────────────────────────────────────────┘
```

**Validation Rules**:
- `nama`: required, string, max 255 karakter
- `nip`: required, string, max 255, unique di tabel dosens
- `email`: optional, email format, max 255
- `no_hp`: optional, string, max 50

**Success Flow**:
```
POST /admin/dosens
├─ Validate input
├─ Create record: Dosen::create($data)
└─ Redirect to /admin/dosens dengan flash message "Dosen berhasil ditambahkan"
```

### Edit Dosen

**URL**: `http://localhost:8000/admin/dosens/{id}/edit`

Form sama seperti tambah dosen, tapi field sudah terisi dengan data lama.

**Use Case**:
1. Dari daftar dosen, klik tombol [Edit] pada dosen yang ingin diedit
2. Form akan menampilkan data dosen saat ini
3. Edit field yang diperlukan
4. Klik [Simpan]
5. Data akan diupdate dan redirect ke daftar dosen

### Hapus Dosen

**URL**: `DELETE /admin/dosens/{id}`

**Use Case**:
1. Dari daftar dosen, klik tombol [Hapus] pada dosen yang ingin dihapus
2. Akan ada konfirmasi (opsional: tambahkan modal)
3. Jika dikonfirmasi, data dosen akan dihapus dari database
4. Redirect ke daftar dosen dengan flash message "Dosen berhasil dihapus"

**Kascade Delete**:
- Jika dosen memiliki mata kuliah, mata kuliah akan di-set `dosen_id = NULL`

---

## 👨‍🎓 Kelola Mahasiswa

### Overview

Fitur CRUD lengkap untuk mengelola data mahasiswa dengan relasi ke kelas dan stambuk.

### Halaman Daftar Mahasiswa

**URL**: `http://localhost:8000/admin/mahasiswas`

```
┌────────────────────────────────────────────┐
│ Daftar Mahasiswa                           │
│                                            │
│ [+ Tambah Mahasiswa]                       │
├────────────────────────────────────────────┤
│ No │ Nama │ NIM │ Kelas │ Stambuk │ Aksi │
├────────────────────────────────────────────┤
│ 1 │ Budi Santoso │ 20210001│ 1A │ 2021│... │
│   │              │         │    │     │[Edit][Hapus]│
└────────────────────────────────────────────┘
```

### Tambah Mahasiswa

**URL**: `http://localhost:8000/admin/mahasiswas/create`

```
┌──────────────────────────────────────────┐
│ Tambah Mahasiswa Baru                    │
├──────────────────────────────────────────┤
│                                          │
│ Nama Lengkap:                            │
│ [____________________________]            │
│                                          │
│ NIM (Nomor Induk Mahasiswa):             │
│ [____________________________]            │
│                                          │
│ Email (Opsional):                        │
│ [____________________________]            │
│                                          │
│ Kelas:                                   │
│ [Select Dropdown ▼]                      │
│   - Pilih Kelas -                        │
│   - 1A                                   │
│   - 1B                                   │
│   - 2A                                   │
│                                          │
│ Stambuk (Tahun Masuk):                   │
│ [Select Dropdown ▼]                      │
│   - Pilih Stambuk -                      │
│   - 2021                                 │
│   - 2022                                 │
│   - 2023                                 │
│                                          │
│      [Simpan]  [Batal]                   │
│                                          │
└──────────────────────────────────────────┘
```

**Validation Rules**:
- `nama`: required, string, max 255
- `nim`: required, string, max 255, unique di tabel mahasiswas
- `email`: optional, email format
- `kelas_id`: required, exists di tabel kelas
- `stambuk_id`: required, exists di tabel stambuks

### Edit Mahasiswa

Sama seperti tambah, form terisi dengan data mahasiswa saat ini.

### Hapus Mahasiswa

Delete mahasiswa dari database dan cascade delete relasi jika ada.

---

## 📚 Kelola Mata Kuliah

### Overview

Fitur CRUD untuk mengelola data mata kuliah dengan relasi ke dosen pengajar.

### Halaman Daftar Mata Kuliah

**URL**: `http://localhost:8000/admin/mata-kuliahs`

```
┌──────────────────────────────────────────────┐
│ Daftar Mata Kuliah                           │
│                                              │
│ [+ Tambah Mata Kuliah]                       │
├──────────────────────────────────────────────┤
│ No│ Kode │ Nama │ SKS │ Dosen Pengajar│ Aksi│
├──────────────────────────────────────────────┤
│ 1 │PRG101│Pemr.│ 3 │ Dr. John Doe     │... │
│   │      │Dasar│   │                  │[Edit][Hapus]│
└──────────────────────────────────────────────┘
```

### Tambah Mata Kuliah

**URL**: `http://localhost:8000/admin/mata-kuliahs/create`

```
┌──────────────────────────────────────────┐
│ Tambah Mata Kuliah Baru                  │
├──────────────────────────────────────────┤
│                                          │
│ Kode Mata Kuliah:                        │
│ [____________________________]            │
│                                          │
│ Nama Mata Kuliah:                        │
│ [____________________________]            │
│                                          │
│ SKS (Satuan Kredit Semester):            │
│ [____] (1-4)                             │
│                                          │
│ Dosen Pengajar:                          │
│ [Select Dropdown ▼]                      │
│   - Pilih Dosen -                        │
│   - Dr. John Doe                         │
│   - Dr. Jane Smith                       │
│                                          │
│      [Simpan]  [Batal]                   │
│                                          │
└──────────────────────────────────────────┘
```

**Validation Rules**:
- `kode_mk`: required, string, max 255, unique di tabel mata_kuliahs
- `nama_mk`: required, string, max 255
- `sks`: required, integer, min 1, max 4
- `dosen_id`: required, exists di tabel dosens

### Edit & Hapus Mata Kuliah

Sama seperti dosen dan mahasiswa.

---

## 🎨 UI/UX Features

### Animasi

#### Card Animation
Cards di halaman landing dan dashboard muncul dengan animasi smooth:
```css
.card-animate {
    transform: translateY(8px);
    opacity: 0;
    transition: all 0.45s cubic-bezier(0.2, 0.9, 0.2, 1);
}

.card-animate.show {
    transform: none;
    opacity: 1;
}
```

#### Counter Animation
Statistik count di dashboard memiliki animasi counter yang smooth:
```javascript
const target = parseInt(el.getAttribute('data-target'), 10);
let current = 0;
const step = Math.ceil(target / 60);
const timer = setInterval(function(){
    current += step;
    if (current >= target) { 
        el.textContent = target; 
        clearInterval(timer); 
    }
    else { 
        el.textContent = current; 
    }
}, 12);
```

### Responsive Design

- **Mobile-first** approach menggunakan Bootstrap 5 grid
- **Breakpoints**:
  - xs: < 576px
  - sm: ≥ 576px
  - md: ≥ 768px
  - lg: ≥ 992px
  - xl: ≥ 1200px
  - xxl: ≥ 1400px

### Flash Messages

Setiap operasi (create, update, delete) menampilkan flash message:

```blade
@if ($message = Session::get('success'))
    <div class="alert alert-success">
        {{ $message }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
```

### Form Validation

**Server-side Validation**:
```php
$request->validate([
    'nama' => 'required|string|max:255',
    'nip' => 'required|unique:dosens,nip,' . $id,
]);
```

**Error Display**:
```blade
@error('nama')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror
```

### Navigation

**Navbar Links**:
- Logo/Brand (home)
- Home
- Dashboard (jika login)
- Login/Logout

**Breadcrumbs** (opsional untuk ditambahkan):
- Landing → Admin → Dosens → Create

### Accessibility

- Semantic HTML (`<header>`, `<nav>`, `<main>`, `<footer>`)
- `alt` text pada gambar
- ARIA labels pada form inputs
- Keyboard navigation support

---

## ❌ Error Handling

### Validation Errors

Jika input tidak valid, halaman di-reload dengan error message:

```
┌──────────────────────────────────┐
│ ⚠️ Terjadi kesalahan              │
├──────────────────────────────────┤
│ - Nama harus diisi                │
│ - NIP sudah terdaftar             │
│ - Email format tidak valid        │
└──────────────────────────────────┘
```

### 404 Not Found

Jika resource tidak ditemukan (e.g., dosen dengan ID tertentu):

```
Status: 404
Message: "Dosen tidak ditemukan"
```

### 403 Unauthorized

Jika user coba akses protected route tanpa login:

```
Status: 302 Redirect
Location: /login
```

### 500 Server Error

Jika ada error di server:

```
Status: 500
Message: "Terjadi kesalahan pada server"
```

---

## 🎯 Use Case Scenarios

### Scenario 1: Admin Menambah Dosen Baru

1. Login dengan email dan password
2. Dari dashboard, klik "Tambah" di section Dosen
3. Isi form dengan nama, NIP, email, no. HP
4. Klik "Simpan"
5. Redirect ke daftar dosen dengan pesan sukses
6. Dosen baru muncul di list dan di landing page

### Scenario 2: Admin Edit Data Mahasiswa

1. Dari dashboard, klik "Kelola" di section Mahasiswa
2. Cari mahasiswa yang ingin diedit
3. Klik "Edit" di row mahasiswa
4. Edit nama, nim, kelas, atau stambuk
5. Klik "Simpan"
6. Data mahasiswa terupdate

### Scenario 3: Admin Hapus Mata Kuliah

1. Dari dashboard, klik "Kelola" di section Mata Kuliah
2. Cari mata kuliah yang ingin dihapus
3. Klik "Hapus"
4. Confirm deletion
5. Mata kuliah dihapus dari database
6. Dosen pengajar no longer linked ke mata kuliah ini

---

**Last Updated**: November 2025  
**Version**: 1.0.0
